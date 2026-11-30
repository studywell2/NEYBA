<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportConfirmation extends Model
{
    protected $fillable = [
        'report_id',
        'user_id',
        'type',
        'comment',
    ];

    /**
     * The report this confirmation belongs to.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * The user who submitted this confirmation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check whether this is a confirmation.
     */
    public function isConfirmation(): bool
    {
        return $this->type === 'confirm';
    }

    /**
     * Check whether this is a dispute.
     */
    public function isDispute(): bool
    {
        return $this->type === 'dispute';
    }
}
