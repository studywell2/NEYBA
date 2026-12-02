<?php

namespace App\Services;

use App\Models\Neighbourhood;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AskNeybaService
{
    /**
     * Generate an answer using NEYBA's public community reports.
     */
    public function answer(string $question, ?int $activeNeighbourhoodId = null): array
    {
        $question = trim($question);

        $neighbourhood = $this->findNeighbourhood(
            $question,
            $activeNeighbourhoodId
        );

        if (!$neighbourhood) {
            return [
                'answer' => 'Please select a neighbourhood first so I can provide information relevant to your area.',
                'reports' => [],
                'neighbourhood' => null,
            ];
        }

        $category = $this->findCategory($question);

        $reports = Report::query()
            ->publiclyVisible()
            ->where('neighbourhood_id', $neighbourhood->id)
            ->when($category, function ($query) use ($category) {
                $query->where('report_category_id', $category->id);
            })
            ->with(['category', 'neighbourhood'])
            ->latest('reported_at')
            ->limit(5)
            ->get();

        $answer = $this->buildAnswer(
            $reports,
            $neighbourhood,
            $category
        );

        return [
            'answer' => $answer,
            'neighbourhood' => $neighbourhood->name,
            'category' => $category?->name,
            'reports' => $reports->map(fn($report) => [
                'id' => $report->id,
                'title' => $report->title,
                'description' => $report->description,
                'category' => $report->category?->name,
                'condition' => $report->condition,
                'verification_status' => $report->verification_status,
                'confirmation_count' => $report->confirmation_count,
                'reported_at' => $report->reported_at,
            ])->values(),
        ];
    }

    /**
     * Identify a neighbourhood mentioned in the question.
     * Otherwise, use the user's active neighbourhood.
     */
    private function findNeighbourhood(
        string $question,
        ?int $activeNeighbourhoodId
    ): ?Neighbourhood {
        $neighbourhoods = Neighbourhood::query()
            ->where('is_active', true)
            ->get();

        $matched = $neighbourhoods
            ->filter(function ($item) use ($question) {
                return Str::contains(
                    Str::lower($question),
                    Str::lower($item->name)
                );
            })
            ->sortByDesc(fn($item) => mb_strlen($item->name))
            ->first();

        if ($matched) {
            return $matched;
        }

        if ($activeNeighbourhoodId) {
            return $neighbourhoods->firstWhere(
                'id',
                $activeNeighbourhoodId
            );
        }

        return null;
    }

    /**
     * Identify a report category mentioned in the question.
     */
    private function findCategory(string $question): ?ReportCategory
    {
        $categories = ReportCategory::query()
            ->where('is_active', true)
            ->get();

        return $categories
            ->filter(function ($category) use ($question) {
                $nameMatches = Str::contains(
                    Str::lower($question),
                    Str::lower($category->name)
                );

                $slugWords = str_replace(
                    ['-', '_'],
                    ' ',
                    $category->slug
                );

                $slugMatches = Str::contains(
                    Str::lower($question),
                    Str::lower($slugWords)
                );

                return $nameMatches || $slugMatches;
            })
            ->sortByDesc(fn($category) => mb_strlen($category->name))
            ->first();
    }

    /**
     * Turn retrieved reports into a clear response.
     */
    private function buildAnswer(
        Collection $reports,
        Neighbourhood $neighbourhood,
        ?ReportCategory $category
    ): string {
        $area = $neighbourhood->name;

        if ($reports->isEmpty()) {
            $subject = $category
                ? strtolower($category->name . ' reports')
                : 'public community reports';

            return "I couldn't find any current {$subject} for {$area} in NEYBA's database. This doesn't necessarily mean nothing is happening there. It means no matching public reports were found.";
        }

        $verifiedCount = $reports->where(
            'verification_status',
            'community_verified'
        )->count();

        $unverifiedCount = $reports->where(
            'verification_status',
            'unverified'
        )->count();

        $subject = $category
            ? strtolower($category->name . ' reports')
            : 'recent public reports';

        $answer = "Here is what NEYBA currently has recorded for {$area}.\n\n";

        $answer .= "I found " . $reports->count() . " {$subject}";

        if ($verifiedCount > 0) {
            $answer .= ", including {$verifiedCount} community-verified";
        }

        if ($unverifiedCount > 0) {
            $answer .= " and {$unverifiedCount} unverified";
        }

        $answer .= ".\n\n";

        foreach ($reports as $index => $report) {
            $answer .= ($index + 1) . ". " . $report->title . "\n";

            if ($report->category) {
                $answer .= "Category: {$report->category->name}\n";
            }

            if ($report->description) {
                $answer .= Str::limit($report->description, 250) . "\n";
            }

            if ($report->condition) {
                $answer .= "Condition: " . str_replace(
                    ['_', '-'],
                    ' ',
                    $report->condition
                ) . "\n";
            }

            $answer .= $report->verification_status === 'community_verified'
                ? "Verification: Community verified\n"
                : "Verification: Not yet community verified\n";

            $answer .= "Community confirmations: {$report->confirmation_count}\n\n";
        }

        $answer .= "Please remember that community reports can change. Check the report details and latest confirmations before making decisions.";

        return $answer;
    }
}
