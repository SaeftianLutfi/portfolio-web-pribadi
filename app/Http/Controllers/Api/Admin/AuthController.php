<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $adminEmail = Str::lower(
            (string) config('admin.email')
        );

        $emailMatches = $adminEmail !== ''
            && hash_equals($adminEmail, $credentials['email']);

        $authenticated = $emailMatches
            && Auth::guard('web')->attempt([
                'email' => $adminEmail,
                'password' => $credentials['password'],
            ]);

        if (!$authenticated) {
            Log::notice('Admin login attempt failed', [
                'ip' => $request->ip(),
                'email_hash' => hash(
                    'sha256',
                    $credentials['email']
                ),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Email atau password tidak valid.',
            ], 401);
        }

        $request->session()->regenerate();

        $user = Auth::guard('web')->user();

        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->name,
                ],
            ],
        ]);
    }
}
