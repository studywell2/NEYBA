<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'report_category_id',
        'neighbourhood_id',
        'title',
        'description',
        'status',
        'verification_status',
        'needs_investigation',
        'visibility',
        'condition',
        'latitude',
        'longitude',
        'confirmation_count',
        'dispute_count',
        'last_confirmed_at',
        'reviewed_by',
        'reviewed_at',
        'reported_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'confirmation_count' => 'integer',
            'dispute_count' => 'integer',
            'last_confirmed_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'reported_at' => 'datetime',
            'expires_at' => 'datetime',
            'needs_investigation' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            ReportCategory::class,
            'report_category_id'
        );
    }

    public function neighbourhood(): BelongsTo
    {
        return $this->belongsTo(Neighbourhood::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function confirmations(): HasMany
    {
        return $this->hasMany(ReportConfirmation::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ReportImage::class);
    }

    /**
     * Reports that are eligible for public display.
     */
    public function scopePubliclyVisible($query)
    {
        return $query
            ->where('visibility', 'public')
            ->where('status', '!=', 'rejected')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Reports that have achieved community verification.
     */
    public function scopeCommunityVerified($query)
    {
        return $query->where(
            'verification_status',
            'community_verified'
        );
    }
}
