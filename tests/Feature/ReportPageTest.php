<?php

namespace Tests\Feature;

use App\Models\Lga;
use App\Models\Neighbourhood;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPageTest extends TestCase
{
    use RefreshDatabase;

    protected User $reportOwner;
    protected ReportCategory $category;
    protected Neighbourhood $neighbourhood;

    protected function setUp(): void
    {
        parent::setUp();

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

        $this->neighbourhood = Neighbourhood::create([
            'lga_id' => $lga->id,
            'name' => 'Ikeja GRA',
            'slug' => 'ikeja-gra',
            'is_active' => true,
        ]);

        $this->category = ReportCategory::create([
            'name' => 'Electricity',
            'slug' => 'electricity',
            'icon' => 'lightning',
            'description' => 'Electricity supply reports',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    /**
     * Create a report with a specified verification state.
     */
    private function createReport(
        string $verificationStatus = 'unverified',
        int $confirmations = 0,
        int $disputes = 0,
        bool $needsInvestigation = false
    ): Report {
        return Report::create([
            'user_id' => $this->reportOwner->id,
            'report_category_id' => $this->category->id,
            'neighbourhood_id' => $this->neighbourhood->id,
            'title' => 'Electricity outage in Ikeja GRA',
            'description' => 'Electricity supply is unavailable.',
            'status' => 'pending',
            'verification_status' => $verificationStatus,
            'needs_investigation' => $needsInvestigation,
            'visibility' => 'public',
            'condition' => 'unavailable',
            'confirmation_count' => $confirmations,
            'dispute_count' => $disputes,
            'reported_at' => now(),
            'expires_at' => now()->addDay(),
        ]);
    }

    /**
     * An unverified report displays the correct message.
     */
    public function test_unverified_report_displays_correctly(): void
    {
        $report = $this->createReport();

        $response = $this->get(route('reports.show', $report));

        $response->assertOk();

        $response->assertSee('Awaiting community verification');
        $response->assertSee('Electricity outage in Ikeja GRA');
        $response->assertSee('Confirmations');
        $response->assertSee('Disputes');

        $response->assertDontSee('Community investigation in progress');
    }

    /**
     * A community-verified report displays its verified status.
     */
    public function test_community_verified_report_displays_correctly(): void
    {
        $report = $this->createReport(
            verificationStatus: 'community_verified',
            confirmations: 3
        );

        $response = $this->get(route('reports.show', $report));

        $response->assertOk();

        $response->assertSee('Community verified');
        $response->assertSee('Confirmations');
        $response->assertDontSee('Community investigation in progress');
    }

    /**
     * A disputed report displays its investigation warning.
     */
    public function test_disputed_report_displays_investigation_warning(): void
    {
        $report = $this->createReport(
            verificationStatus: 'disputed',
            confirmations: 5,
            disputes: 3,
            needsInvestigation: true
        );

        $response = $this->get(route('reports.show', $report));

        $response->assertOk();

        $response->assertSee('Community disputed');
        $response->assertSee('Community investigation in progress');
        $response->assertSee('three or more disputes');
        $response->assertSee('Additional community responses are still welcome.');
    }
}
