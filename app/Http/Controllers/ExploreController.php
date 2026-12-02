<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\Neighbourhood;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExploreController extends Controller
{
    /**
     * Explore reports, categories and neighbourhoods.
     */
    public function index(Request $request): View
    {
        $selectedNeighbourhoodId = session('neyba_neighbourhood_id');

        // ACTIVE CATEGORIES
        $categories = ReportCategory::query()
            ->where('is_active', true)
            ->withCount([
                'reports' => function ($query) {
                    $query->publiclyVisible();
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // NEIGHBOURHOOD DISCOVERY SEARCH
        $neighbourhoodsQuery = Neighbourhood::query()
            ->where('is_active', true)
            ->whereHas('lga', function ($query) {
                $query->where('is_active', true);
            })
            ->with('lga')
            ->withCount([
                'reports' => function ($query) {
                    $query->publiclyVisible();
                },
            ]);

        if ($request->filled('location')) {
            $locationSearch = trim($request->input('location'));

            $neighbourhoodsQuery->where(function ($query) use ($locationSearch) {
                $query->where('name', 'like', "%{$locationSearch}%")
                    ->orWhereHas('lga', function ($lgaQuery) use ($locationSearch) {
                        $lgaQuery->where('name', 'like', "%{$locationSearch}%");
                    });
            });
        }

        $neighbourhoods = $neighbourhoodsQuery
            ->orderBy('name')
            ->get();

        // ALL ACTIVE NEIGHBOURHOODS FOR REPORT FILTER
        $filterNeighbourhoods = Neighbourhood::query()
            ->where('is_active', true)
            ->whereHas('lga', function ($query) {
                $query->where('is_active', true);
            })
            ->with('lga')
            ->orderBy('name')
            ->get();

        // ACTIVE LGAS
        $lgas = Lga::query()
            ->where('is_active', true)
            ->with('state')
            ->orderBy('name')
            ->get();

        // PUBLIC REPORTS
        $reportsQuery = Report::publiclyVisible()
            ->with([
                'category',
                'neighbourhood.lga',
                'images',
            ]);

        // KEYWORD SEARCH
        if ($request->filled('q')) {
            $search = trim($request->input('q'));

            $reportsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('neighbourhood', function ($locationQuery) use ($search) {
                        $locationQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // CATEGORY FILTER
        if ($request->filled('category')) {
            $reportsQuery->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->input('category'))
                    ->where('is_active', true);
            });
        }

        // LGA FILTER
        if ($request->filled('lga')) {
            $reportsQuery->whereHas('neighbourhood.lga', function ($query) use ($request) {
                $query->where('slug', $request->input('lga'))
                    ->where('is_active', true);
            });
        }

        // NEIGHBOURHOOD FILTER
        if ($request->filled('neighbourhood')) {
            $reportsQuery->whereHas('neighbourhood', function ($query) use ($request) {
                $query->whereKey($request->input('neighbourhood'))
                    ->where('is_active', true);
            });
        }

        
        // PAGINATED REPORTS
        $reports = $reportsQuery
            ->latest('reported_at')
            ->paginate(12)
            ->withQueryString();

        return view('pages.explore.index', compact(
            'categories',
            'neighbourhoods',
            'filterNeighbourhoods',
            'lgas',
            'reports',
            'selectedNeighbourhoodId'
        ));
    }

    /**
     * Show community reports and verification activity.
     */
    public function community(): View
    {
        $reports = Report::publiclyVisible()
            ->with([
                'category',
                'neighbourhood.lga',
                'images',
                'user',
            ])
            ->latest('reported_at')
            ->paginate(15);

        $verifiedReportsCount = Report::publiclyVisible()
            ->communityVerified()
            ->count();

        $confirmationCount = Report::publiclyVisible()
            ->sum('confirmation_count');

        $disputeCount = Report::publiclyVisible()
            ->sum('dispute_count');

        $recentVerifiedReports = Report::publiclyVisible()
            ->communityVerified()
            ->with([
                'category',
                'neighbourhood.lga',
            ])
            ->latest('reported_at')
            ->take(5)
            ->get();

        return view('pages.community.index', compact(
            'reports',
            'verifiedReportsCount',
            'confirmationCount',
            'disputeCount',
            'recentVerifiedReports'
        ));
    }
}
