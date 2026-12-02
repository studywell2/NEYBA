<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MyReportsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:all,pending,verified,disputed,rejected,expired',
            ],
            'q' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $selectedStatus = $validated['status'] ?? 'all';
        $search = trim($validated['q'] ?? '');

        // All statistics belong to the authenticated user.
        $reports = $user->reports();

        $stats = [
            'total' => (clone $reports)->count(),

            'pending' => (clone $reports)
                ->where('status', 'pending')
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->count(),

            'verified' => (clone $reports)
                ->where(
                    'verification_status',
                    'community_verified'
                )
                ->count(),

            'disputed' => (clone $reports)
                ->where('verification_status', 'disputed')
                ->count(),

            'rejected' => (clone $reports)
                ->where('status', 'rejected')
                ->count(),

            'expired' => (clone $reports)
                ->where(function ($query) {
                    $query->where('status', 'expired')
                        ->orWhere(function ($subQuery) {
                            $subQuery->whereNotNull('expires_at')
                                ->where('expires_at', '<=', now());
                        });
                })
                ->count(),
        ];

        // Retrieve only this user's reports.
        $query = $user->reports()
            ->with([
                'category',
                'neighbourhood.lga',
            ])
            ->withCount('confirmations')
            ->latest('reported_at')
            ->latest('id');

        // Search report titles and descriptions.
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply the selected filter.
        switch ($selectedStatus) {
            case 'pending':
                $query->where('status', 'pending')
                    ->where(function ($subQuery) {
                        $subQuery->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    });
                break;

            case 'verified':
                $query->where(
                    'verification_status',
                    'community_verified'
                );
                break;

            case 'disputed':
                $query->where(
                    'verification_status',
                    'disputed'
                );
                break;

            case 'rejected':
                $query->where('status', 'rejected');
                break;

            case 'expired':
                $query->where(function ($subQuery) {
                    $subQuery->where('status', 'expired')
                        ->orWhere(function ($nestedQuery) {
                            $nestedQuery->whereNotNull('expires_at')
                                ->where('expires_at', '<=', now());
                        });
                });
                break;
        }

        $myReports = $query
            ->paginate(10)
            ->withQueryString();

        return view('pages.reports.my-reports', compact(
            'user',
            'stats',
            'myReports',
            'selectedStatus',
            'search'
        ));
    }
}