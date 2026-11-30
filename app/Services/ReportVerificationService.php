<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Facades\DB;

class ReportVerificationService
{
    /**
     * Evaluate community responses for a report.
     */
    public function evaluate(Report $report): void
    {
        DB::transaction(function () use ($report) {

            $lockedReport = Report::whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Count actual community responses.
            $confirmations = $lockedReport->confirmations()
                ->where('type', 'confirm')
                ->count();

            $disputes = $lockedReport->confirmations()
                ->where('type', 'dispute')
                ->count();

            // Synchronize report counters.
            $lockedReport->confirmation_count = $confirmations;
            $lockedReport->dispute_count = $disputes;

            // Three or more disputes require investigation.
            $lockedReport->needs_investigation = $disputes >= 3;

            if ($disputes >= 3) {

                // Significant conflicting feedback.
                $lockedReport->verification_status = 'disputed';

            } elseif ($disputes > 0) {

                // Conflicting feedback: return to monitoring.
                $lockedReport->verification_status = 'unverified';

            } elseif ($confirmations >= 3) {

                // Three confirmations and no disputes.
                $lockedReport->verification_status = 'community_verified';

            } else {

                // Insufficient community evidence.
                $lockedReport->verification_status = 'unverified';
            }

            $lockedReport->save();
        });
    }
}
