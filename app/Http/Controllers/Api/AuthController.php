<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);

        if (! Auth::once($data)) {
            return response()->json(['message' => 'Wrong email or password.'], 401);
        }

        $token = Str::random(60);
        User::whereKey(Auth::id())->update(['api_token_hash' => hash('sha256', $token)]);

        return response()->json(['token' => $token, 'type' => 'Bearer']);
    }

    public function logout(Request $request)
    {
        User::whereKey($request->user()->id)->update(['api_token_hash' => null]);

        return response()->noContent();
    }
}
