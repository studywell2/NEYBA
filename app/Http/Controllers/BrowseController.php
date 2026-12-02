<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\Neighbourhood;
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
        $report->load([
            'category',
            'neighbourhood.lga',
            'user',
            'images',
        ]);

        abort_unless(
            $report->visibility === 'public'
            && $report->status !== 'rejected'
            && (
                !$report->expires_at
                || $report->expires_at->isFuture()
            ),
            404
        );

        $userResponse = null;

        if (auth()->check()) {
            $userResponse = $report->confirmations()
                ->where('user_id', auth()->id())
                ->first();
        }

        return view('pages.browse.report', compact(
            'report',
            'userResponse'
        ));
    }

    /**
     * Show reports belonging to an individual neighbourhood.
     */
    public function neighbourhood(
        Lga $lga,
        Neighbourhood $neighbourhood
    ): View {

        abort_unless($lga->is_active, 404);

        abort_unless(
            $neighbourhood->is_active
            && $neighbourhood->lga_id === $lga->id,
            404
        );

        $reports = Report::publiclyVisible()
            ->where('neighbourhood_id', $neighbourhood->id)
            ->with([
                'category',
                'neighbourhood.lga',
                'images',
            ])
            ->latest('reported_at')
            ->paginate(15);

        return view('pages.browse.neighbourhood', compact(
            'lga',
            'neighbourhood',
            'reports'
        ));
    }
}
