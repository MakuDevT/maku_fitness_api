<?php

namespace App\Services;

use App\Models\User;
use App\Models\Program;
use App\Models\UserProgramState;
use Illuminate\Support\Facades\Hash;

class RegisterUserService
{
    public function execute(array $data): array
    {
        // Create user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Get active global program
        $globalProgram = Program::where('type', 'GLOBAL')
            ->where('is_active', true)
            ->firstOrFail();

        // Create user program state
        UserProgramState::create([
            'user_id' => $user->id,
            'program_id' => $globalProgram->id,
            'current_day' => 1,
        ]);

        // Generate token
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}