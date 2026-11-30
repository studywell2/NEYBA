<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $reports = $user->reports();

        $stats = [
            'total_reports' => (clone $reports)->count(),

            'pending_reports' => (clone $reports)
                ->where('status', 'pending')
                ->count(),

            'verified_reports' => (clone $reports)
                ->where('verification_status', 'community_verified')
                ->count(),

            'confirmations_received' => (clone $reports)
                ->sum('confirmation_count'),

            'disputes_received' => (clone $reports)
                ->sum('dispute_count'),

            'community_responses' => $user->confirmations()->count(),
        ];

        $recentReports = $user->reports()
            ->with([
                'category',
                'neighbourhood.lga',
            ])
            ->latest('reported_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('pages.dashboard.index', compact(
            'user',
            'stats',
            'recentReports'
        ));
    }
}
