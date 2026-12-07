<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($request->name) . '&background=1DB954&color=fff',
        ]);

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Throwable $e) {
            Log::warning('Falha ao enviar e-mail de boas-vindas: ' . $e->getMessage());
        }

        $token = $user->createToken('fiecfy-token')->plainTextToken;

        return response()->json([
            'mensagem' => 'Usuário registrado com sucesso!',
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Credenciais inválidas, verifique e-mail e senha.',
            ], 401);
        }

        $token = $user->createToken('fiecfy-token')->plainTextToken;

        return response()->json([
            'mensagem' => 'Login realizado com sucesso!',
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'mensagem' => 'Logout realizado com sucesso',
        ]);
    }
}
