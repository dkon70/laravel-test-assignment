<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(array $credentials): void
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            $user = $this->register($credentials);
        } else if (!Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email|password' => ['The provided credentials are incorrect.'],
            ]);
        }

        auth()->login($user);
    }

    public function logout(): void
    {
        Auth::guard('web')->logout();
    }

    private function register(array $credentials): User
    {
        return User::create([
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
        ]);
    }
}
