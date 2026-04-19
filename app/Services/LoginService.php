<?php

namespace App\Services;

use App\Models\User;
use App\Services\Contracts\LoginServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginService implements LoginServiceInterface
{
    public function login(array $data): array
    {
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            abort(401, 'Invalid credentials');
        }
        $user->tokens()->delete();
        $token = $user->createToken($user->email)->plainTextToken;

        return [
            'error' => false,
            'user' => $user,
            'token' => $token,
        ];
    }
}

