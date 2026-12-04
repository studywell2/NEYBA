<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\Neighbourhood;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\SavedLocation;
use App\Notifications\NewNeighbourhoodReportNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ReportController extends Controller
{
    /**
     * Display the report submission page.
     */
    public function create(): View
    {
        $categories = ReportCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $lgas = Lga::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pages.reports.create', compact(
            'categories',
            'lgas'
        ));
    }

    /**
     * Store a new community report.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_category_id' => [
                'required',
                'integer',
                Rule::exists('report_categories', 'id')
                    ->where('is_active', true),
            ],

            'lga_id' => [
                'required',
                'integer',
                Rule::exists('lgas', 'id')
                    ->where('is_active', true),
            ],

            'neighbourhood_id' => [
                'required',
                'integer',
                Rule::exists('neighbourhoods', 'id')
                    ->where('is_active', true)
                    ->where('lga_id', $request->input('lga_id')),
            ],

            'title' => ['required', 'string', 'max:150'],

            'condition' => [
                'required',
                Rule::in([
                    'available',
                    'unavailable',
                    'disrupted',
                    'restored',
                    'busy',
                ]),
            ],

            'description' => ['nullable', 'string', 'max:2000'],

            'images' => ['nullable', 'array', 'max:5'],

            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $storedPaths = [];

        try {
            $report = DB::transaction(function () use (
                $request,
                $validated,
                &$storedPaths
            ) {
                $report = Report::create([
                    'user_id' => $request->user()->id,
                    'report_category_id' => $validated['report_category_id'],
                    'neighbourhood_id' => $validated['neighbourhood_id'],
                    'title' => trim($validated['title']),
                    'description' => $validated['description'] ?? null,
                    'status' => 'pending',
                    'verification_status' => 'unverified',
                    'visibility' => 'public',
                    'condition' => $validated['condition'],
                    'confirmation_count' => 0,
                    'dispute_count' => 0,
                    'reported_at' => now(),
                    'expires_at' => now()->addHours(24),
                ]);

                foreach ($request->file('images', []) as $image) {
                    $path = $image->store('reports', 'public');

                    if (!$path) {
                        throw new \RuntimeException(
                            'A report image could not be stored.'
                        );
                    }

                    $storedPaths[] = $path;

                    $report->images()->create([
                        'image_path' => $path,
                        'original_name' => $image->getClientOriginalName(),
                        'mime_type' => $image->getMimeType(),
                        'file_size' => $image->getSize(),
                    ]);
                }

                return $report;
            });
        } catch (Throwable $exception) {
            // Remove uploaded files if the database transaction fails.
            if (!empty($storedPaths)) {
                Storage::disk('public')->delete($storedPaths);
            }

            report($exception);

            return back()
                ->withInput($request->except('images'))
                ->withErrors([
                    'report' => 'We could not submit your report. Please try again.',
                ]);
        }

        /*
         * Notify users who saved this neighbourhood.
         *
         * Notifications are sent after the report transaction
         * succeeds. The report owner is excluded.
         */
        $savedLocations = SavedLocation::with('user')
            ->where('neighbourhood_id', $report->neighbourhood_id)
            ->where('user_id', '!=', $request->user()->id)
            ->get()
            ->unique('user_id');

        $report->load([
            'category',
            'neighbourhood',
        ]);

        foreach ($savedLocations as $savedLocation) {
            if (!$savedLocation->user) {
                continue;
            }

            $notification = new NewNeighbourhoodReportNotification($report);

            // Existing in-app database notification.
            try {
                $savedLocation->user->notify($notification);
            } catch (Throwable $exception) {
                report($exception);
            }

            // New Firebase browser push notification.
            // A push failure must not affect report submission.
            try {
                $notification->sendPushNotification($savedLocation->user);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('home')
            ->with(
                'status',
                'Your report has been submitted successfully and is awaiting community verification.'
            );
    }

    /**
     * Return neighbourhoods belonging to a selected LGA.
     */
    public function neighbourhoods(Lga $lga): JsonResponse
    {
        $neighbourhoods = Neighbourhood::where('lga_id', $lga->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($neighbourhoods);
    }
}
