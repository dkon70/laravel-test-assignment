<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest as AuthRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function login(AuthRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $token = $this->authService->login($data);

            return response()->json(['token' => $token]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Authentication failed',
                'errors' => $e->errors(),
            ], 401);
        }
    }

    public function logout(Request $request): Response
    {
        $user = $request->user();
        $this->authService->logout($user);

        return response()->noContent();
    }
}
