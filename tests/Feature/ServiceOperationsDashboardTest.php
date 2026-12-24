<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CustomerSite;
use App\Models\Employe;
use App\Models\Organization;
use App\Models\User;
use App\Services\ServiceOperationsDashboard;
use App\Services\WorkOrderService;
use App\Support\CurrentOrganization;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ServiceOperationsDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Carbon::setTestNow(Carbon::parse('2026-12-13 09:00:00', 'UTC'));
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-13 09:00:00', 'UTC'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_manager_dashboard_surfaces_service_priorities_in_the_organization_timezone(): void
    {
        $organization = Organization::create([
            'name' => 'Service Company',
            'slug' => 'service-dashboard',
            'timezone' => 'Africa/Casablanca',
        ]);
        app(CurrentOrganization::class)->set($organization);
        $manager = new User([
            'username' => 'dashboard-manager',
            'password' => Hash::make(\Illuminate\Support\Str::random(32)),
            'role' => 'manager',
        ]);
        $manager->organization()->associate($organization);
        $manager->save();

        $client = Client::create(['nom' => 'Atlas Market']);
        $site = CustomerSite::create([
            'client_id' => $client->id,
            'name' => 'Cold store',
        ]);
        $employee = Employe::create(['nom' => 'Field technician']);

        $this->createWorkOrder($site->id, $manager, 'Emergency breakdown', 'emergency');

        $overdue = $this->createWorkOrder($site->id, $manager, 'Overdue visit');
        $this->schedule($overdue, $employee, $manager, CarbonImmutable::now('Africa/Casablanca')->subDay());

        $today = $this->createWorkOrder($site->id, $manager, 'Visit today');
        $this->schedule(
            $today,
            $employee,
            $manager,
            CarbonImmutable::now('Africa/Casablanca')->startOfDay()->addHours(12)
        );

        $inProgress = $this->createWorkOrder($site->id, $manager, 'Work in progress');
        $this->schedule(
            $inProgress,
            $employee,
            $manager,
            CarbonImmutable::now('Africa/Casablanca')->startOfDay()->addHours(10)
        );
        app(WorkOrderService::class)->changeStatus(
            $inProgress,
            'in_progress',
            $manager,
            'Technician on site'
        );

        $completed = $this->createWorkOrder($site->id, $manager, 'Completed without report');
        $this->schedule($completed, $employee, $manager, CarbonImmutable::now('Africa/Casablanca'));
        app(WorkOrderService::class)->changeStatus($completed, 'in_progress', $manager, null);
        app(WorkOrderService::class)->changeStatus($completed, 'completed', $manager, null);

        $this->actingAs($manager)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Centre de pilotage')
            ->assertSee('À affecter')
            ->assertSee('À traiter en priorité')
            ->assertSee('Rapports manquants')
            ->assertSee('Emergency breakdown')
            ->assertSee('Overdue visit')
            ->assertSee('Visit today')
            ->assertSee('Work in progress');

        $overview = app(ServiceOperationsDashboard::class)->forManager($manager);
        $this->assertSame(1, $overview['counts']['unassigned']);
        $this->assertSame(2, $overview['counts']['scheduled_today']);
        $this->assertSame(1, $overview['counts']['overdue']);
        $this->assertSame(1, $overview['counts']['in_progress']);
        $this->assertSame(1, $overview['counts']['completed_without_report']);
        $this->assertSame(1, $overview['counts']['emergency_open']);
        $this->assertSame('Africa/Casablanca', $overview['timezone']);
        $this->assertSame(
            'Emergency breakdown',
            $overview['priority_work_orders']->first()->title
        );
        $this->assertSame(2, $overview['today_work_orders']->count());

        $this->get(route('work-orders.index', ['date' => 'overdue']))
            ->assertOk()
            ->assertSee('Overdue visit')
            ->assertDontSee('Visit today');
        $this->get(route('work-orders.index', ['date' => 'today']))
            ->assertOk()
            ->assertSee('Visit today')
            ->assertSee('Work in progress')
            ->assertDontSee('Overdue visit');
        $this->get(route('work-orders.index', ['report' => 'missing']))
            ->assertOk()
            ->assertSee('Completed without report')
            ->assertDontSee('Visit today');
        $this->get(route('work-orders.index', ['priority' => 'emergency', 'active' => '1']))
            ->assertOk()
            ->assertSee('Emergency breakdown')
            ->assertDontSee('Overdue visit');
    }

    private function createWorkOrder(
        int $siteId,
        User $manager,
        string $title,
        string $priority = 'normal'
    ) {
        return app(WorkOrderService::class)->create([
            'customer_site_id' => $siteId,
            'category' => 'corrective',
            'priority' => $priority,
            'title' => $title,
        ], $manager);
    }

    private function schedule(
        $workOrder,
        Employe $employee,
        User $manager,
        CarbonImmutable $localDateTime
    ): void {
        app(WorkOrderService::class)->schedule(
            $workOrder,
            $employee->id,
            $localDateTime->format('Y-m-d H:i:s'),
            $manager
        );
    }
}
