<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportConfirmation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReportConfirmationController extends Controller
{
    /**
     * Confirm or dispute a community report.
     */
    public function store(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:confirm,dispute'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        // Users cannot vote on their own reports.
        if ($report->user_id === $user->id) {
            throw ValidationException::withMessages([
                'type' => 'You cannot confirm or dispute your own report.',
            ]);
        }

        DB::transaction(function () use ($report, $user, $validated) {

            // Lock the report while processing the vote.
            $lockedReport = Report::whereKey($report->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Do not accept votes on rejected or expired reports.
            if (
                $lockedReport->status === 'rejected' ||
                $lockedReport->verification_status === 'disputed' ||
                (
                    $lockedReport->expires_at &&
                    $lockedReport->expires_at->isPast()
                )
            ) {
                throw ValidationException::withMessages([
                    'type' => 'This report is not currently accepting community votes.',
                ]);
            }

            // Check whether this user has already voted.
            $existingVote = ReportConfirmation::where(
                'report_id',
                $lockedReport->id
            )->where('user_id', $user->id)->exists();

            if ($existingVote) {
                throw ValidationException::withMessages([
                    'type' => 'You have already responded to this report.',
                ]);
            }

            // Save the community vote.
            ReportConfirmation::create([
                'report_id' => $lockedReport->id,
                'user_id' => $user->id,
                'type' => $validated['type'],
                'comment' => $validated['comment'] ?? null,
            ]);

            // Update the appropriate counter.
            if ($validated['type'] === 'confirm') {
                $lockedReport->confirmation_count++;

                $lockedReport->last_confirmed_at = now();
            } else {
                $lockedReport->dispute_count++;
            }

            $lockedReport->save();
        });

        return back()->with(
            'status',
            $validated['type'] === 'confirm'
            ? 'Thank you! Your confirmation has been recorded.'
            : 'Thank you! Your dispute has been recorded for community review.'
        );
    }
}
