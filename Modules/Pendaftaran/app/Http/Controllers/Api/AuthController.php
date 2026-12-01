<?php

namespace Modules\Pendaftaran\Http\Controllers\Api;

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController
{
    public function register(Request $request, CreateNewUser $register): JsonResponse
    {
        $user = $register->create($request->only(['name', 'email', 'password', 'password_confirmation']));

        return response()->json($user->only(['id', 'name', 'email']), 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = User::query()->where('email', $data['email'])->first();

        abort_unless($user && Hash::check($data['password'], $user->password), 401, 'Email atau kata sandi salah.');
        abort_if($user->two_factor_secret, 403, 'Akun dengan autentikasi dua faktor menggunakan login web.');

        return response()->json([
            'access_token' => $user->createToken('pendaftaran-api', ['pendaftaran'], now()->addDay())->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user->only(['id', 'name', 'email']),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user()->only(['id', 'name', 'email']));
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 401);
        $token->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }
}
