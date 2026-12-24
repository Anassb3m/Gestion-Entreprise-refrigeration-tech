<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CustomerSite;
use App\Models\Employe;
use App\Models\Organization;
use App\Models\Rapport;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use App\Support\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RapportWorkOrderLinkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_manager_can_create_a_report_linked_to_the_matching_work_order(): void
    {
        $organization = $this->organization('report-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'report-manager');
        $client = Client::create(['nom' => 'Atlas Market']);
        $site = CustomerSite::create(['client_id' => $client->id, 'name' => 'Cold store']);
        $employee = Employe::create(['nom' => 'Field technician']);
        $workOrder = $this->workOrder($site, $employee, $manager);

        $this->actingAs($manager)
            ->get(route('rapport.create', ['work_order_id' => $workOrder->id]))
            ->assertOk()
            ->assertSee($workOrder->reference)
            ->assertSee('Intervention liée')
            ->assertSee('Client');

        $this->actingAs($manager)
            ->post(route('rapport.store'), $this->reportData($client, $employee, $workOrder))
            ->assertRedirect(route('work-orders.show', $workOrder))
            ->assertSessionHas('success');

        $rapport = Rapport::query()->firstOrFail();
        $this->assertSame($workOrder->id, $rapport->work_order_id);
        $this->assertSame($manager->id, $rapport->created_by_user_id);
        $this->assertSame($employee->id, $rapport->created_by);
        $this->assertDatabaseHas('rapport_technician', [
            'rapport_id' => $rapport->id,
            'technician_id' => $employee->id,
            'organization_id' => $organization->id,
        ]);

        $this->get(route('work-orders.show', $workOrder))
            ->assertOk()
            ->assertSee($rapport->reason);
    }

    public function test_report_cannot_link_a_work_order_to_a_different_customer(): void
    {
        $organization = $this->organization('report-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'report-manager');
        $client = Client::create(['nom' => 'Atlas Market']);
        $otherClient = Client::create(['nom' => 'Other Market']);
        $site = CustomerSite::create(['client_id' => $client->id, 'name' => 'Cold store']);
        $employee = Employe::create(['nom' => 'Field technician']);
        $workOrder = $this->workOrder($site, $employee, $manager);

        $this->actingAs($manager)
            ->from(route('rapport.create'))
            ->post(route('rapport.store'), $this->reportData($otherClient, $employee, $workOrder))
            ->assertRedirect(route('rapport.create'))
            ->assertSessionHasErrors('work_order_id');

        $this->assertDatabaseCount('rapports', 0);
    }

    public function test_canceled_work_orders_cannot_receive_a_report(): void
    {
        $organization = $this->organization('report-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'report-manager');
        $client = Client::create(['nom' => 'Atlas Market']);
        $site = CustomerSite::create(['client_id' => $client->id, 'name' => 'Cold store']);
        $employee = Employe::create(['nom' => 'Field technician']);
        $workOrder = $this->workOrder($site, $employee, $manager);
        app(WorkOrderService::class)->changeStatus($workOrder, 'canceled', $manager, null);

        $this->actingAs($manager)
            ->from(route('rapport.create'))
            ->post(route('rapport.store'), $this->reportData($client, $employee, $workOrder))
            ->assertRedirect(route('rapport.create'))
            ->assertSessionHasErrors('work_order_id');

        $this->assertDatabaseCount('rapports', 0);
    }

    public function test_technician_can_only_report_on_assigned_work_and_cannot_spoof_the_technician_list(): void
    {
        $organization = $this->organization('report-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'report-manager');
        $client = Client::create(['nom' => 'Atlas Market']);
        $site = CustomerSite::create(['client_id' => $client->id, 'name' => 'Cold store']);
        $assignedEmployee = Employe::create(['nom' => 'Assigned technician']);
        $otherEmployee = Employe::create(['nom' => 'Other technician']);
        $assignedWorkOrder = $this->workOrder($site, $assignedEmployee, $manager);
        $otherWorkOrder = $this->workOrder($site, $otherEmployee, $manager);
        $technician = $this->technicianFor(
            $organization,
            $assignedEmployee,
            'assigned-technician'
        );
        $otherTechnician = $this->technicianFor(
            $organization,
            $otherEmployee,
            'other-technician'
        );

        $this->actingAs($technician)
            ->get(route('rapport.create'))
            ->assertOk()
            ->assertSee($assignedWorkOrder->reference)
            ->assertDontSee($otherWorkOrder->reference);

        $this->actingAs($technician)
            ->post(route('rapport.store'), $this->reportData(
                $client,
                $otherEmployee,
                $otherWorkOrder
            ))
            ->assertForbidden();
        $this->assertDatabaseCount('rapports', 0);

        $this->post(route('rapport.store'), [
            ...$this->reportData($client, $otherEmployee, $assignedWorkOrder),
            'technicians' => [$otherEmployee->id],
        ])->assertRedirect(route('work-orders.show', $assignedWorkOrder));

        $rapport = Rapport::query()->firstOrFail();
        $this->assertSame($technician->id, $rapport->created_by_user_id);
        $this->assertSame($assignedEmployee->id, $rapport->created_by);
        $this->assertDatabaseHas('rapport_technician', [
            'rapport_id' => $rapport->id,
            'technician_id' => $assignedEmployee->id,
            'organization_id' => $organization->id,
        ]);
        $this->assertDatabaseMissing('rapport_technician', [
            'rapport_id' => $rapport->id,
            'technician_id' => $otherEmployee->id,
        ]);

        $this->get(route('rapport.show', $rapport))->assertOk();
        $this->actingAs($otherTechnician)
            ->get(route('rapport.show', $rapport))
            ->assertForbidden();
    }

    private function reportData(Client $client, Employe $employee, WorkOrder $workOrder): array
    {
        return [
            'client_id' => $client->id,
            'work_order_id' => $workOrder->id,
            'start_date' => now()->format('Y-m-d H:i:s'),
            'end_time' => now()->format('H:i'),
            'reason' => 'Corrective maintenance',
            'work_report' => 'Replaced the failed sensor.',
            'technicians' => [$employee->id],
        ];
    }

    private function workOrder(
        CustomerSite $site,
        Employe $employee,
        User $manager
    ): WorkOrder {
        $workOrder = app(WorkOrderService::class)->create([
            'customer_site_id' => $site->id,
            'category' => 'corrective',
            'priority' => 'normal',
            'title' => 'Cold room temperature alarm',
        ], $manager);

        return app(WorkOrderService::class)->schedule(
            $workOrder,
            $employee->id,
            now()->addDay()->toDateTimeString(),
            $manager
        );
    }

    private function organization(string $slug): Organization
    {
        return Organization::create([
            'name' => 'Service Company',
            'slug' => $slug,
        ]);
    }

    private function managerFor(Organization $organization, string $username): User
    {
        $manager = new User([
            'username' => $username,
            'password' => Hash::make(\Illuminate\Support\Str::random(32)),
            'role' => 'manager',
        ]);
        $manager->organization()->associate($organization);
        $manager->save();

        return $manager;
    }

    private function technicianFor(
        Organization $organization,
        Employe $employee,
        string $username
    ): User {
        $technician = new User([
            'username' => $username,
            'password' => Hash::make(\Illuminate\Support\Str::random(32)),
            'role' => 'technicien',
        ]);
        $technician->employe()->associate($employee);
        $technician->organization()->associate($organization);
        $technician->save();

        return $technician;
    }
}
