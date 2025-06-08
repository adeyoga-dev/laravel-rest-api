<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\LoginResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(LoginRequest $request) {
        // Check if password is correct
        $credentials = $request->only('email', 'password'); //only untuk membuat array

        if (Auth::attempt($credentials)) {
            $user = User::where('email', $request->email)->first();

            // Generate token
            $token = $user->createToken('token')->plainTextToken;

            // Return resource
            return new LoginResource([
                'user' => $user,
                'token' => $token
            ]);
        } else {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }


    }

    public function register(Request $request) {

    }

    public function logout(Request $request) {

    }


}
