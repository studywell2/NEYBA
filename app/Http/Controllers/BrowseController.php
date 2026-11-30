<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\View\View;

class BrowseController extends Controller
{
    /**
     * Show community reports across an LGA.
     */
    public function lga(Lga $lga): View
    {
        abort_unless($lga->is_active, 404);

        $reports = Report::publiclyVisible()
            ->whereHas('neighbourhood', function ($query) use ($lga) {
                $query->where('lga_id', $lga->id);
            })
            ->with([
                'category',
                'neighbourhood.lga',
                'images',
            ])
            ->latest('reported_at')
            ->paginate(15);

        return view('pages.browse.lga', compact(
            'lga',
            'reports'
        ));
    }

    /**
     * Show reports belonging to a category.
     */
    public function category(ReportCategory $category): View
    {
        abort_unless($category->is_active, 404);

        $reports = Report::publiclyVisible()
            ->where('report_category_id', $category->id)
            ->with([
                'category',
                'neighbourhood.lga',
                'images',
            ])
            ->latest('reported_at')
            ->paginate(15);

        return view('pages.browse.category', compact(
            'category',
            'reports'
        ));
    }

    /**
     * Show an individual community report.
     */
    public function report(Report $report): View
    {
        // Load report relationships.
        $report->load([
            'category',
            'neighbourhood.lga',
            'user',
            'images',
        ]);

        // Only display public, non-rejected and unexpired reports.
        abort_unless(
            $report->visibility === 'public'
            && $report->status !== 'rejected'
            && (
                !$report->expires_at
                || $report->expires_at->isFuture()
            ),
            404
        );

        // Retrieve the currently signed-in user's previous response.
        $userResponse = null;

        if (auth()->check()) {

            $userResponse = $report->confirmations()
                ->where('user_id', auth()->id())
                ->first();

        }

        // Pass report and voting history to the Blade view.
        return view('pages.browse.report', compact(
            'report',
            'userResponse'
        ));
    }
}
