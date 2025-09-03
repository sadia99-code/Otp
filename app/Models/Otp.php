<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Otp extends Model
{
    use HasFactory;
    protected $fillable = [
        'email',
        'code_hash',
        'expires_at',
        'used',
        'attempts',
        'ip',
        'user_agent',
    ];
    protected $dates = ['expires_at'];
}
