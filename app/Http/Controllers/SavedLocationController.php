<?php

namespace App\Http\Controllers;

use App\Models\Neighbourhood;
use App\Models\SavedLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SavedLocationController extends Controller
{
    /**
     * Display the authenticated user's saved locations.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Get the user's saved locations.
        $savedLocations = $user->savedLocations()
            ->with('neighbourhood.lga')
            ->latest()
            ->paginate(12);

        // Get IDs of neighbourhoods already saved.
        $savedNeighbourhoodIds = $user->savedLocations()
            ->pluck('neighbourhood_id')
            ->toArray();

        // Get active neighbourhoods, excluding saved ones.
        $availableNeighbourhoods = Neighbourhood::with('lga')
            ->where('is_active', true)
            ->whereHas('lga', function ($query) {
                $query->where('is_active', true);
            })
            ->whereNotIn('id', $savedNeighbourhoodIds)
            ->orderBy('name')
            ->get();

        // Group neighbourhoods under their respective LGAs.
        $groupedNeighbourhoods = $availableNeighbourhoods->groupBy(
            fn($neighbourhood) => $neighbourhood->lga->name
        );

        return view('pages.locations.saved', compact(
            'savedLocations',
            'availableNeighbourhoods',
            'groupedNeighbourhoods'
        ));
    }

    /**
     * Save a neighbourhood.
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
            ->whereKey($validated['neighbourhood_id'])
            ->where('is_active', true)
            ->whereHas('lga', function ($query) {
                $query->where('is_active', true);
            })
            ->firstOrFail();

        $user = $request->user();

        $alreadySaved = $user->savedLocations()
            ->where('neighbourhood_id', $neighbourhood->id)
            ->exists();

        if ($alreadySaved) {
            return back()->with(
                'status',
                'This location is already in your saved locations.'
            );
        }

        DB::transaction(function () use ($user, $neighbourhood) {

            $isFirstLocation = !$user->savedLocations()->exists();

            $user->savedLocations()->create([
                'neighbourhood_id' => $neighbourhood->id,
                'is_default' => $isFirstLocation,
            ]);

            // Automatically select the first saved location.
            if ($isFirstLocation) {
                session([
                    'neyba_neighbourhood_id' => $neighbourhood->id,
                ]);
            }
        });

        return back()->with(
            'status',
            $neighbourhood->name . ', ' .
            $neighbourhood->lga->name .
            ' has been added to your saved locations.'
        );
    }

    /**
     * Set a saved neighbourhood as the preferred location.
     */
    public function setDefault(
        Request $request,
        SavedLocation $savedLocation
    ): RedirectResponse {
        abort_unless(
            $savedLocation->user_id === $request->user()->id,
            404
        );

        DB::transaction(function () use ($request, $savedLocation) {

            $user = $request->user();

            // Lock this user's saved-location records.
            $user->savedLocations()
                ->lockForUpdate()
                ->get();

            // Remove the previous default.
            $user->savedLocations()
                ->update(['is_default' => false]);

            // Set the selected location as default.
            $savedLocation->update([
                'is_default' => true,
            ]);

            // Update NEYBA's active session location.
            session([
                'neyba_neighbourhood_id' =>
                    $savedLocation->neighbourhood_id,
            ]);
        });

        return back()->with(
            'status',
            'Your preferred NEYBA location has been updated.'
        );
    }

    /**
     * Remove a saved neighbourhood.
     */
    public function destroy(
        Request $request,
        SavedLocation $savedLocation
    ): RedirectResponse {
        abort_unless(
            $savedLocation->user_id === $request->user()->id,
            404
        );

        $wasDefault = $savedLocation->is_default;

        DB::transaction(function () use ($request, $savedLocation, $wasDefault) {

            $user = $request->user();

            $savedLocation->delete();

            if ($wasDefault) {

                // Select the next available saved location.
                $nextLocation = $user->savedLocations()
                    ->with('neighbourhood.lga')
                    ->oldest()
                    ->first();

                if ($nextLocation) {

                    $nextLocation->update([
                        'is_default' => true,
                    ]);

                    session([
                        'neyba_neighbourhood_id' =>
                            $nextLocation->neighbourhood_id,
                    ]);

                } else {

                    session()->forget('neyba_neighbourhood_id');

                }
            }
        });

        return back()->with(
            'status',
            'The saved location has been removed.'
        );
    }
}
