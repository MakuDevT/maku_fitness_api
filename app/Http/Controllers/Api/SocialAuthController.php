<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use App\Models\UserProgramState;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function socialLogin(Request $request)
    {
        $request->validate([
            'provider' => 'required|in:google,apple',
            'token' => 'required|string',
        ]);

        $provider = $request->provider;
        $token = $request->token;

        // Only Google for now
        if ($provider !== 'google') {
            return response()->json([
                'message' => 'Provider not supported yet.'
            ], 400);
        }

        try {
            $socialUser = Socialite::driver('google')
                ->stateless()
                ->userFromToken($token);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Invalid social token',
            ], 401);
        }

        // Find existing user
        $user = User::where('provider', 'google')
            ->where('provider_id', $socialUser->getId())
            ->first();

        $isNewUser = false;

        if (!$user) {
            $isNewUser = true;

            $user = User::create([
                'name' => $socialUser->getName() ?? 'User',
                'email' => $socialUser->getEmail(),
                'provider' => 'google',
                'provider_id' => $socialUser->getId(),
                'password' => null,
            ]);

            // Assign GLOBAL program
            $globalProgram = Program::where('type', 'GLOBAL')
                ->where('is_active', true)
                ->firstOrFail();

            UserProgramState::create([
                'user_id' => $user->id,
                'program_id' => $globalProgram->id,
                'current_day' => 1,
            ]);
        }

        // Create Sanctum token
        $sanctumToken = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $sanctumToken,
            'is_new_user' => $isNewUser,
        ]);
    }
}