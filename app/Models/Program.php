<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'type',
        'title',
        'description',
        'max_days',
        'is_active',
        'created_by_admin_id',
    ];
}