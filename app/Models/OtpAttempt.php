<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpAttempt extends Model
{
    protected $fillable = [
        'email', 'purpose', 'attempts', 'window_start', 'banned_until',
        'otp_code', 'otp_expires_at', 'verified', 'pending_data',
    ];

    protected $casts = [
        'window_start' => 'datetime',
        'banned_until' => 'datetime',
        'otp_expires_at' => 'datetime',
        'verified' => 'boolean',
        'pending_data' => 'array',
    ];
}
