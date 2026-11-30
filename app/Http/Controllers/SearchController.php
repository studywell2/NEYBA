<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\Neighbourhood;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function suggestions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $term = trim($validated['q']);
        $like = '%' . $term . '%';

        // CURRENT SELECTED LOCATION
        $selectedNeighbourhoodId = $request->session()->get(
            'neyba_neighbourhood_id'
        );

        $selectedNeighbourhood = $selectedNeighbourhoodId
            ? Neighbourhood::with('lga')->find($selectedNeighbourhoodId)
            : null;

        $selectedLgaId = $selectedNeighbourhood?->lga_id;

        // NEIGHBOURHOODS
        $neighbourhoods = Neighbourhood::with('lga')
            ->where('is_active', true)
            ->whereHas('lga', function ($query) {
                $query->where('is_active', true);
            })
            ->where('name', 'like', $like)
            ->get()
            ->sortBy(function ($neighbourhood) use (
                $selectedNeighbourhoodId,
                $selectedLgaId
            ) {
                if ($neighbourhood->id == $selectedNeighbourhoodId) {
                    return 0;
                }

                if ($neighbourhood->lga_id == $selectedLgaId) {
                    return 1;
                }

                return 2;
            })
            ->take(5)
            ->values()
            ->map(function ($neighbourhood) {
                return [
                    'type' => 'neighbourhood',
                    'id' => $neighbourhood->id,
                    'title' => $neighbourhood->name,
                    'subtitle' => $neighbourhood->lga->name . ', Lagos',
                ];
            });

        // LGAS
        $lgas = Lga::where('is_active', true)
            ->where('name', 'like', $like)
            ->orderBy('name')
            ->limit(5)
            ->get()
            ->map(function ($lga) {
                return [
                    'type' => 'lga',
                    'id' => $lga->id,
                    'title' => $lga->name,
                    'subtitle' => 'Local Government Area, Lagos',
                    'url' => route('lgas.show', $lga->slug),
                ];
            });

        // REPORT CATEGORIES
        $categories = ReportCategory::where('is_active', true)
            ->where('name', 'like', $like)
            ->orderBy('sort_order')
            ->limit(5)
            ->get()
            ->map(function ($category) {
                return [
                    'type' => 'category',
                    'id' => $category->id,
                    'title' => $category->name,
                    'subtitle' => 'Local information category',
                    'icon' => $category->icon,
                    'url' => route('categories.show', $category->slug),
                ];
            });

        // COMMUNITY REPORTS
        $reportsQuery = Report::publiclyVisible()
            ->with(['category', 'neighbourhood.lga'])
            ->where(function ($query) use ($like) {
                $query->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('condition', 'like', $like)
                    ->orWhereHas('category', function ($categoryQuery) use ($like) {
                        $categoryQuery->where('name', 'like', $like);
                    });
            });

        if ($selectedNeighbourhoodId && $selectedLgaId) {
            $reportsQuery->orderByRaw(
                'CASE
                    WHEN neighbourhood_id = ? THEN 0
                    WHEN neighbourhood_id IN (
                        SELECT id FROM neighbourhoods WHERE lga_id = ?
                    ) THEN 1
                    ELSE 2
                END',
                [$selectedNeighbourhoodId, $selectedLgaId]
            );
        }

        $reports = $reportsQuery
            ->latest('reported_at')
            ->limit(8)
            ->get()
            ->map(function ($report) {
                return [
                    'type' => 'report',
                    'id' => $report->id,
                    'title' => $report->title,
                    'subtitle' => trim(
                        ($report->category?->name ?? 'Community report') .
                        ' • ' .
                        ($report->neighbourhood?->name ?? 'Unknown area') .
                        ', ' .
                        ($report->neighbourhood?->lga?->name ?? 'Lagos')
                    ),
                    'verification' => $report->verification_status,
                    'url' => route('reports.show', $report),
                ];
            });

        return response()->json([
            'query' => $term,
            'results' => [
                'neighbourhoods' => $neighbourhoods,
                'lgas' => $lgas,
                'categories' => $categories,
                'reports' => $reports,
            ],
        ]);
    }
}
