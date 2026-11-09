<?php

namespace App\Services;

use App\Models\User;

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
}
