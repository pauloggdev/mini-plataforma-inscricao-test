<?php

namespace App\Http\Controllers;

use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return ApiResponse::error('Credenciais inválidas', 401);
        }

        $user = $request->user();

        // Criar token para API
        $token = $user->createToken('api-token')->plainTextToken;
        return ApiResponse::success([
            // 'user'  => $user,
            'token' => $token,
        ], 'Login efetuado com sucesso');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout efetuado com sucesso']);
    }
}
