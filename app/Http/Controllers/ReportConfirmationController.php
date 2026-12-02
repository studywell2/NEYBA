<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportConfirmation;
use App\Notifications\ReportConfirmedNotification;
use App\Notifications\ReportDisputedNotification;
use App\Notifications\ReportVerifiedNotification;
use App\Services\ReportVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReportConfirmationController extends Controller
{
    /**
     * Confirm or dispute a community report.
     */
    public function store(
        Request $request,
        Report $report,
        ReportVerificationService $verificationService
    ): RedirectResponse {

        $validated = $request->validate([
            'type' => ['required', 'in:confirm,dispute'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        $result = DB::transaction(function () use ($report, $user, $validated, $verificationService) {

            // Lock the report while processing the response.
            $lockedReport = Report::whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent voting on your own report.
            if ($lockedReport->user_id === $user->id) {
                throw ValidationException::withMessages([
                    'type' => 'You cannot confirm or dispute your own report.',
                ]);
            }

            // Only public, non-rejected and unexpired reports
            // can receive community responses.
            if (
                $lockedReport->visibility !== 'public' ||
                $lockedReport->status === 'rejected' ||
                (
                    $lockedReport->expires_at &&
                    $lockedReport->expires_at->isPast()
                )
            ) {
                throw ValidationException::withMessages([
                    'type' => 'This report is not currently accepting community votes.',
                ]);
            }

            // First response is permanent.
            $existingVote = ReportConfirmation::where(
                'report_id',
                $lockedReport->id
            )
                ->where('user_id', $user->id)
                ->exists();

            if ($existingVote) {
                throw ValidationException::withMessages([
                    'type' => 'You have already responded to this report. Your first response is permanent.',
                ]);
            }

            // Remember the previous verification status.
            $previousVerificationStatus =
                $lockedReport->verification_status;

            // Record the community response.
            ReportConfirmation::create([
                'report_id' => $lockedReport->id,
                'user_id' => $user->id,
                'type' => $validated['type'],
                'comment' => $validated['comment'] ?? null,
            ]);

            // Update the latest confirmation timestamp.
            if ($validated['type'] === 'confirm') {
                $lockedReport->last_confirmed_at = now();
                $lockedReport->save();
            }

            // Recalculate counters and evaluate community verification.
            $verificationService->evaluate($lockedReport);

            // Retrieve the updated report.
            $updatedReport = $lockedReport->fresh([
                'user',
                'category',
                'neighbourhood',
            ]);

            return [
                'report' => $updatedReport,
                'previous_status' => $previousVerificationStatus,
                'new_status' => $updatedReport->verification_status,
            ];
        });

        // Notify the report owner only after the transaction succeeds.
        $reportOwner = $result['report']->user;

        if ($reportOwner) {

            if ($validated['type'] === 'confirm') {
                $reportOwner->notify(
                    new ReportConfirmedNotification($result['report'])
                );
            } else {
                $reportOwner->notify(
                    new ReportDisputedNotification($result['report'])
                );
            }

            // Notify when the report first reaches community verification.
            if (
                $result['previous_status'] !== 'community_verified' &&
                $result['new_status'] === 'community_verified'
            ) {
                $reportOwner->notify(
                    new ReportVerifiedNotification($result['report'])
                );
            }
        }

        return back()->with(
            'status',
            $validated['type'] === 'confirm'
            ? 'Thank you! Your confirmation has been recorded.'
            : 'Thank you! Your dispute has been recorded for community review.'
        );
    }
}
