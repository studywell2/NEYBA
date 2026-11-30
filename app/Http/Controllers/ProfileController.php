<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_reports' => $user->reports()->count(),

            'community_responses' => $user->confirmations()->count(),

            'verified_reports' => $user->reports()
                ->where('verification_status', 'community_verified')
                ->count(),
        ];

        return view('pages.profile.show', compact(
            'user',
            'stats'
        ));
    }

    /**
     * Update the user's personal information.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
        ]);

        $request->user()->update($validated);

        return redirect()
            ->route('profile.show')
            ->with('status', 'Your profile has been updated successfully.');
    }
}
