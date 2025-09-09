<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where(['email' => $data['email']])->first();

        if (!$user) {
            $user = User::create([
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
        } else if (!Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['Credentials are incorrect']);
        }

        if (!Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['Credentials are incorrect']);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['token' => $token]);
    }

    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
