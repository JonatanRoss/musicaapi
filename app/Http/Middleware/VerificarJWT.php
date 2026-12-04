<?php

namespace App\Http\Middleware;

use App\Models\Token;
use App\Models\User;
use App\Services\JwtService;
use Closure;
use Firebase\JWT\ExpiredException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class VerificarJWT
{
    public function __construct(private JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $jwt = $request->bearerToken();

        if (! $jwt) {
            return $this->noAutorizado('Token no proporcionado.');
        }

        try {
            $payload = $this->jwt->decodificar($jwt);
        } catch (ExpiredException) {
            return $this->noAutorizado('El token ha expirado, inicia sesión de nuevo.');
        } catch (Throwable) {
            return $this->noAutorizado('Token inválido.');
        }

        $registro = Token::where('jti', $payload->jti ?? null)->first();

        if (! $registro || ! $registro->esValido()) {
            return $this->noAutorizado('El token fue revocado o no está registrado.');
        }

        $user = User::find($payload->sub ?? null);

        if (! $user) {
            return $this->noAutorizado('El usuario del token no existe.');
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);
        $request->attributes->set('jwt_jti', $payload->jti);

        return $next($request);
    }

    private function noAutorizado(string $mensaje): Response
    {
        return response()->json(['mensaje' => $mensaje], 401);
    }
}
