<?php

namespace App\Http\Controllers;

use App\Models\Neighbourhood;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    /**
     * Update the user's active NEYBA neighbourhood.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'neighbourhood_id' => [
                'required',
                'integer',
                'exists:neighbourhoods,id',
            ],
        ]);

        $neighbourhood = Neighbourhood::with('lga')
            ->where('id', $validated['neighbourhood_id'])
            ->where('is_active', true)
            ->whereHas('lga', function ($query) {
                $query->where('is_active', true);
            })
            ->firstOrFail();

        $user = $request->user();

        // Check whether this neighbourhood is already saved.
        if ($user) {
            $savedLocation = $user->savedLocations()
                ->where('neighbourhood_id', $neighbourhood->id)
                ->first();

            // If saved, synchronize the preferred location.
            if ($savedLocation) {
                DB::transaction(function () use ($user, $savedLocation) {
                    // Lock the user's saved locations.
                    $user->savedLocations()
                        ->lockForUpdate()
                        ->get();

                    // Remove the previous preferred location.
                    $user->savedLocations()
                        ->update(['is_default' => false]);

                    // Set the selected location as preferred.
                    $savedLocation->update([
                        'is_default' => true,
                    ]);
                });
            }
        }

        // Always update the active session location.
        $request->session()->put(
            'neyba_neighbourhood_id',
            $neighbourhood->id
        );

        return redirect()->back()->with(
            'status',
            'Your NEYBA location has been updated to ' .
            $neighbourhood->name . ', ' .
            $neighbourhood->lga->name . '.'
        );
    }
}
