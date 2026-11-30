<?php

namespace App\Providers;

use App\Models\Neighbourhood;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
{
    View::composer('layouts.app', function ($view) {

        $neighbourhoods = Neighbourhood::with('lga')
            ->where('is_active', true)
            ->whereHas('lga', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        $selectedNeighbourhood = $neighbourhoods->firstWhere(
            'id',
            session('neyba_neighbourhood_id')
        );

        $view->with([
            'neybaNeighbourhoods' => $neighbourhoods,
            'selectedNeighbourhood' => $selectedNeighbourhood,
        ]);
    });
}
}
