<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\AuthRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(AuthRequest $request, AuthService $authService): JsonResponse
    {
        $data = $request->validated();

        try {
            $authService->login($data);

            return response()->json(null);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Authentication failed',
                'errors' => $e->errors(),
            ], 401);
        }
    }

    public function logout(AuthService $authService): JsonResponse
    {
        $authService->logout();

        return response()->json(null);
    }
}
