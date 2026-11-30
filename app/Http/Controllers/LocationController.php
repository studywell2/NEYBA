<?php

namespace App\Http\Controllers;

use App\Models\Neighbourhood;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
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

        $request->session()->put(
            'neyba_neighbourhood_id',
            $neighbourhood->id
        );

        return redirect()->back()->with(
            'status',
            'Your NEYBA location has been updated to ' .
            $neighbourhood->name . ', ' . $neighbourhood->lga->name . '.'
        );
    }
}
