<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgramState extends Model
{
    protected $fillable = [
        'user_id',
        'program_id',
        'current_day',
        'last_completed_at',
    ];
}
