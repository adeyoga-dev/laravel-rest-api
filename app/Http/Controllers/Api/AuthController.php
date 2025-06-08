<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request) {
        // Validate request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|max:20'
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();

        // Check if password is correct
        if(!Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Bad credentials'
            ], 401);
        }

        // Generate token
        $token = $user->createToken('token')->plainTextToken;

        // Return response
        return response()->json([
            // 'message' => 'Login success',
            // 'user' => $user,
            'token' => $token
        ], 200);
    }

    public function register(Request $request) {

    }

    public function logout(Request $request) {

    }


}
