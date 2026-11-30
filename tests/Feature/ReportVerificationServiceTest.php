<?php

namespace Tests\Feature;

use App\Models\Lga;
use App\Models\Neighbourhood;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportConfirmation;
use App\Models\State;
use App\Models\User;
use App\Services\ReportVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportVerificationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected User $reportOwner;
    protected Report $report;
    protected ReportVerificationService $verificationService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->verificationService = app(ReportVerificationService::class);

        $this->reportOwner = User::factory()->create();

        $state = State::create([
            'country_code' => 'NG',
            'name' => 'Lagos',
            'code' => 'LA',
            'is_active' => true,
        ]);

        $lga = Lga::create([
            'state_id' => $state->id,
            'name' => 'Ikeja',
            'slug' => 'ikeja',
            'is_active' => true,
        ]);

        $neighbourhood = Neighbourhood::create([
            'lga_id' => $lga->id,
            'name' => 'Ikeja GRA',
            'slug' => 'ikeja-gra',
            'is_active' => true,
        ]);

        $category = ReportCategory::create([
            'name' => 'Electricity',
            'slug' => 'electricity',
            'icon' => 'zap',
            'description' => 'Electricity supply reports',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->report = Report::create([
            'user_id' => $this->reportOwner->id,
            'report_category_id' => $category->id,
            'neighbourhood_id' => $neighbourhood->id,
            'title' => 'Electricity outage in Ikeja GRA',
            'description' => 'Electricity supply is unavailable.',
            'status' => 'pending',
            'verification_status' => 'unverified',
            'needs_investigation' => false,
            'visibility' => 'public',
            'condition' => 'unavailable',
            'confirmation_count' => 0,
            'dispute_count' => 0,
            'reported_at' => now(),
            'expires_at' => now()->addDay(),
        ]);
    }

    /**
     * Add community responses to the report.
     */
    private function addResponses(int $confirmations, int $disputes): void
    {
        foreach (range(1, $confirmations + $disputes) as $index) {

            $type = $index <= $confirmations
                ? 'confirm'
                : 'dispute';

            ReportConfirmation::create([
                'report_id' => $this->report->id,
                'user_id' => User::factory()->create()->id,
                'type' => $type,
                'comment' => null,
            ]);
        }
    }

    public function test_report_remains_unverified_with_fewer_than_three_confirmations(): void
    {
        $this->addResponses(2, 0);

        $this->verificationService->evaluate($this->report);

        $this->report->refresh();

        $this->assertSame('unverified', $this->report->verification_status);
        $this->assertFalse($this->report->needs_investigation);
        $this->assertSame(2, $this->report->confirmation_count);
        $this->assertSame(0, $this->report->dispute_count);
    }

    public function test_three_confirmations_without_disputes_verify_the_report(): void
    {
        $this->addResponses(3, 0);

        $this->verificationService->evaluate($this->report);

        $this->report->refresh();

        $this->assertSame('community_verified', $this->report->verification_status);
        $this->assertFalse($this->report->needs_investigation);
        $this->assertSame(3, $this->report->confirmation_count);
        $this->assertSame(0, $this->report->dispute_count);
    }

    public function test_one_dispute_keeps_report_under_monitoring(): void
    {
        $this->addResponses(5, 1);

        $this->verificationService->evaluate($this->report);

        $this->report->refresh();

        $this->assertSame('unverified', $this->report->verification_status);
        $this->assertFalse($this->report->needs_investigation);
        $this->assertSame(5, $this->report->confirmation_count);
        $this->assertSame(1, $this->report->dispute_count);
    }

    public function test_three_disputes_flag_report_for_investigation(): void
    {
        $this->addResponses(5, 3);

        $this->verificationService->evaluate($this->report);

        $this->report->refresh();

        $this->assertSame('disputed', $this->report->verification_status);
        $this->assertTrue($this->report->needs_investigation);
        $this->assertSame(5, $this->report->confirmation_count);
        $this->assertSame(3, $this->report->dispute_count);
    }

    public function test_counters_are_recalculated_from_actual_responses(): void
    {
        $this->addResponses(3, 0);

        // Deliberately set incorrect counters.
        $this->report->update([
            'confirmation_count' => 99,
            'dispute_count' => 99,
        ]);

        $this->verificationService->evaluate($this->report);

        $this->report->refresh();

        $this->assertSame(3, $this->report->confirmation_count);
        $this->assertSame(0, $this->report->dispute_count);
        $this->assertSame('community_verified', $this->report->verification_status);
    }
}
