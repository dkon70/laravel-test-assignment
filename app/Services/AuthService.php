<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(array $credentials): string
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            $user = $this->register($credentials);
        } else if (!Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email|password' => ['The provided credentials are incorrect.'],
            ]);
        }

        return $user->createToken('auth_token')->plainTextToken;
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    private function register(array $credentials): User
    {
        return User::create([
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
        ]);
    }
}
