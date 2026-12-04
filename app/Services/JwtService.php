<?php

namespace App\Services;

use App\Models\Token;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Str;

class JwtService
{
    public function generarToken(User $user): array
    {
        $ahora = now();
        $expira = $ahora->copy()->addMinutes(config('jwt.ttl'));
        $jti = (string) Str::uuid();

        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->id,
            'iat' => $ahora->timestamp,
            'exp' => $expira->timestamp,
            'jti' => $jti,
        ];

        $jwt = JWT::encode($payload, config('jwt.secret'), config('jwt.algoritmo'));

        Token::create([
            'user_id' => $user->id,
            'jti' => $jti,
            'expira_en' => $expira,
            'revocado' => false,
        ]);

        return [
            'access_token' => $jwt,
            'token_type' => 'Bearer',
            'expires_in' => config('jwt.ttl') * 60,
        ];
    }

    public function decodificar(string $jwt): object
    {
        return JWT::decode($jwt, new Key(config('jwt.secret'), config('jwt.algoritmo')));
    }
}
