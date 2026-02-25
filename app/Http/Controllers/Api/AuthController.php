<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserLoginRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(UserLoginRequest $request) {

        $credentials = [
            'email' => $request["email"],
            'password' => $request["password"],
        ];

        if (! $token = auth("api")->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'success' => true,
            'token' => $token
        ]);

    }
}
