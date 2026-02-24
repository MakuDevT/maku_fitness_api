<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\RegisterUserService;

class AuthController extends Controller
{
    public function register(Request $request, RegisterUserService $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $result = $service->execute($validated);

        return response()->json($result, 201);
    }
}
