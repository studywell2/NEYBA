<?php

namespace App\Models;

use App\Models\SavedLocation;
use App\Models\AskNeybaConversation;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo_path',
    ];

    /**
     * Attributes hidden from arrays and JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_last_used_at' => 'integer',
        ];
    }

    /**
     * Reports submitted by this user.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Community confirmations and disputes.
     */
    public function confirmations(): HasMany
    {
        return $this->hasMany(ReportConfirmation::class);
    }

    /**
     * Determine whether two-factor authentication is enabled.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_confirmed_at !== null
            && filled($this->two_factor_secret);
    }

    /**
     * Locations saved by this user.
     */
    public function savedLocations(): HasMany
    {
        return $this->hasMany(SavedLocation::class);
    }

    /**
     * Ask NEYBA conversations belonging to this user.
     */
    public function askNeybaConversations(): HasMany
    {
        return $this->hasMany(AskNeybaConversation::class);
    }

    /**
     * Get the user's profile photo URL.
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path
            ? \Illuminate\Support\Facades\Storage::disk('public')
                ->url($this->profile_photo_path)
            : null;
    }

    public function firebaseDevices(): HasMany
    {
        return $this->hasMany(FirebaseDevice::class);
    }
}
