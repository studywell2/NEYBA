<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportConfirmation;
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

        DB::transaction(function () use ($report, $user, $validated, $verificationService) {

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
        });

        return back()->with(
            'status',
            $validated['type'] === 'confirm'
            ? 'Thank you! Your confirmation has been recorded.'
            : 'Thank you! Your dispute has been recorded for community review.'
        );
    }
}
