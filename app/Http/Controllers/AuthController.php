<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Nette\Schema\ValidationException;

class AuthController extends Controller
{
    public function register
    (
        Request $request
    )
    {
            $validation = $request->validate([
                'name' => 'required',
                'phone' => 'required|string|max:20|unique:users',
                'email' => 'required|string|email|unique:users',
                'password' => 'required|string|confirmed',
            ]);

            $validation['password'] = Hash::make($validation['password']);

            $user = User::create($validation);

            event(new Registered($user));

            return response()->json([
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'token' => $user->createToken('authToken')->plainTextToken
            ],201);

    }

    public function login
    (
        Request $request
    )
    {
        if (!Auth::attempt($request->only(['email', 'password']))) {
            return response()->json([
                'error' => 'Неверная почта или пароль'
            ],401);
        }

        $user = Auth::user();

        return response()->json([
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'is_admin' => (bool) $user->is_admin,
            'token' => $user->createToken('authToken')->plainTextToken
        ],201);
    }

    public function logout
    (
        Request $request
    )
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Вы вышли']);
    }

    public function user
    (
        Request $request
    )
    {
        $user = $request->user()->currentAccessToken()->toArray();

        return response()->json([
            'name' => $user['tokenable']['name'],
            'phone' => $user['tokenable']['phone'],
            'email' => $user['tokenable']['email'],
            'email_verified_at' => $user['tokenable']['email_verified_at'],
        ]);
    }
}
