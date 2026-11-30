<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $selectedNeighbourhoodId = session('neyba_neighbourhood_id');

        $pulseCategories = [
            ['name' => 'Electricity', 'icon' => 'lightning-charge-fill'],
            ['name' => 'Internet', 'icon' => 'wifi'],
            ['name' => 'Water', 'icon' => 'droplet-fill'],
        ];

        $pulseItems = collect($pulseCategories)->map(
            function ($item) use ($selectedNeighbourhoodId) {

                $category = ReportCategory::where('name', $item['name'])
                    ->where('is_active', true)
                    ->first();

                $report = null;

                if ($category && $selectedNeighbourhoodId) {
                    $report = Report::publiclyVisible()
                        ->with(['category', 'neighbourhood.lga'])
                        ->where('report_category_id', $category->id)
                        ->where('neighbourhood_id', $selectedNeighbourhoodId)
                        ->latest('reported_at')
                        ->first();
                }

                return [
                    'name' => $item['name'],
                    'icon' => $item['icon'],
                    'report' => $report,
                    'condition' => $report
                        ? $this->conditionLabel($report->condition)
                        : 'No recent update',
                    'condition_class' => $report
                        ? $this->conditionClass($report->condition)
                        : 'text-muted',
                    'verification' => $report
                        ? $this->verificationLabel($report->verification_status)
                        : null,
                ];
            }
        );

        // RECENT REPORTS FOR THE SELECTED NEIGHBOURHOOD
        $recentReports = collect();

        if ($selectedNeighbourhoodId) {
            $recentReports = Report::publiclyVisible()
                ->with(['category', 'neighbourhood.lga'])
                ->where('neighbourhood_id', $selectedNeighbourhoodId)
                ->latest('reported_at')
                ->take(5)
                ->get();
        }

        return view('pages.home', compact(
            'pulseItems',
            'recentReports'
        ));
    }

    private function conditionLabel(?string $condition): string
    {
        return match ($condition) {
            'available' => 'Available',
            'unavailable' => 'Unavailable',
            'disrupted' => 'Disrupted',
            'restored' => 'Restored',
            'busy' => 'Busy',
            default => 'Update reported',
        };
    }

    private function conditionClass(?string $condition): string
    {
        return match ($condition) {
            'available', 'restored' => 'text-success',
            'unavailable' => 'text-danger',
            'disrupted', 'busy' => 'text-warning',
            default => 'text-muted',
        };
    }

    private function verificationLabel(?string $status): string
    {
        return match ($status) {
            'community_verified' => 'Community verified',
            'disputed' => 'Disputed',
            default => 'Unverified',
        };
    }
}
