<?php

namespace App\Services;

use App\Models\User;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::create($data);

        $token = auth('api')->login($user);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function login(array $credentials): ?array
    {
        $token = auth('api')->attempt($credentials);

        if (! $token) {
            return null;
        }

        return [
            'user' => auth('api')->user(),
            'token' => $token,
        ];
    }

    public function refresh(): ?string
    {
        try {
            return auth('api')->refresh();
        } catch (JWTException) {
            return null;
        }
    }

    public function logout(): void
    {
        auth('api')->logout();
    }
}
