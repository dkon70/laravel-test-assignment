<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\AuthRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(AuthRequest $request, AuthService $authService): JsonResponse
    {
        $data = $request->validated();

        $authService->login($data);

        return response()->json(null);
    }

    public function logout(Request $request, AuthService $authService): JsonResponse
    {
        $authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(null);
    }
}
