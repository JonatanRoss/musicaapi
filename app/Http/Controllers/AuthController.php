<?php

namespace App\Http\Controllers;

use App\Models\Token;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private JwtService $jwt)
    {
    }

    public function registro(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'nombre' => $datos['nombre'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
        ]);

        return response()->json([
            'mensaje' => 'Usuario registrado correctamente.',
            'usuario' => $user,
            'token' => $this->jwt->generarToken($user),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $datos['email'])->first();

        if (! $user || ! Hash::check($datos['password'], $user->password)) {
            return response()->json(['mensaje' => 'Credenciales incorrectas.'], 401);
        }

        return response()->json([
            'mensaje' => 'Inicio de sesión exitoso.',
            'usuario' => $user,
            'token' => $this->jwt->generarToken($user),
        ]);
    }

    public function perfil(Request $request): JsonResponse
    {
        return response()->json(['usuario' => $request->user()]);
    }

    public function logout(Request $request): JsonResponse
    {
        Token::where('jti', $request->attributes->get('jwt_jti'))
            ->update(['revocado' => true]);

        return response()->json(['mensaje' => 'Sesión cerrada correctamente.']);
    }
}
