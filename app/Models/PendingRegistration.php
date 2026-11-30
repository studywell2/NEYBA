<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingRegistration extends Model
{
    protected $fillable = [
        'name',
        'email',
        'verification_token_hash',
        'verification_expires_at',
        'password_setup_token_hash',
        'password_setup_expires_at',
        'email_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'verification_expires_at' => 'datetime',
            'password_setup_expires_at' => 'datetime',
            'email_verified_at' => 'datetime',
        ];
    }
}
