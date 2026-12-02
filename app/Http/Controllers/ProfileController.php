<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

    /**
     * Upload or replace the user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $user = $request->user();

        // Store the new image before removing the previous one.
        $newPath = $request->file('profile_photo')
            ->store('profile-photos', 'public');

        if (!$newPath) {
            return back()->withErrors([
                'profile_photo' => 'Unable to upload your photo. Please try again.',
            ]);
        }

        $oldPath = $user->profile_photo_path;

        $user->profile_photo_path = $newPath;
        $user->save();

        // Remove the previous image only after the new path is saved.
        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()
            ->route('profile.show')
            ->with('status', 'Your profile picture has been updated successfully.');
    }

    /**
     * Remove the user's profile photo.
     */
    public function removePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);

            $user->profile_photo_path = null;
            $user->save();
        }

        return redirect()
            ->route('profile.show')
            ->with('status', 'Your profile picture has been removed.');
    }
}
