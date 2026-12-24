<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CustomerSite;
use App\Models\Employe;
use App\Models\EquipmentAsset;
use App\Models\Organization;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use App\Support\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WorkOrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_manager_can_create_schedule_start_and_complete_a_work_order_with_an_audit_trail(): void
    {
        $organization = $this->organization('service-company');
        $manager = $this->managerFor($organization, 'service-manager');
        $this->actingAs($manager);

        $this->post(route('service-catalog.customers.store'), [
            'nom' => 'Atlas Market',
            'adresse' => '10 Rue Exemple',
            'telephone' => '+212 5 XX XX XX XX',
        ])->assertRedirect(route('service-catalog.index'));
        $client = Client::query()->firstOrFail();

        $this->post(route('service-catalog.sites.store'), [
            'client_id' => $client->id,
            'name' => 'Entrepôt principal',
            'address' => 'Zone industrielle',
            'city' => 'Casablanca',
        ])->assertRedirect(route('service-catalog.index'));
        $site = CustomerSite::query()->firstOrFail();

        $this->post(route('service-catalog.assets.store'), [
            'customer_site_id' => $site->id,
            'asset_type' => 'Chambre froide positive',
            'manufacturer' => 'Example Cooling',
            'model' => 'EC-500',
            'serial_number' => 'SN-500',
            'refrigerant' => 'R448A',
        ])->assertRedirect(route('service-catalog.index'));
        $asset = EquipmentAsset::query()->firstOrFail();
        $employee = Employe::create(['nom' => 'Technicien Atlas']);

        $this->post(route('work-orders.store'), [
            'customer_site_id' => $site->id,
            'equipment_asset_id' => $asset->id,
            'category' => 'corrective',
            'priority' => 'high',
            'title' => 'Température trop élevée',
            'description' => 'Le client signale une hausse de température.',
        ])->assertRedirect();

        $workOrder = WorkOrder::query()->firstOrFail();
        $this->assertSame('new', $workOrder->status);
        $this->assertStringStartsWith('WO-', $workOrder->reference);

        $this->from(route('work-orders.show', $workOrder))
            ->patch(route('work-orders.status', $workOrder), [
                'status' => 'completed',
            ])
            ->assertRedirect(route('work-orders.show', $workOrder))
            ->assertSessionHasErrors('status');
        $this->assertSame('new', $workOrder->fresh()->status);

        $this->post(route('work-orders.schedule', $workOrder), [
            'assigned_employee_id' => $employee->id,
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('work-orders.show', $workOrder));

        $this->patch(route('work-orders.status', $workOrder), [
            'status' => 'in_progress',
            'notes' => 'Technicien sur place.',
        ])->assertRedirect(route('work-orders.show', $workOrder));

        $this->patch(route('work-orders.status', $workOrder), [
            'status' => 'completed',
            'notes' => 'Intervention terminée.',
        ])->assertRedirect(route('work-orders.show', $workOrder));

        $workOrder->refresh();
        $this->assertSame('completed', $workOrder->status);
        $this->assertNotNull($workOrder->completed_at);
        $this->assertDatabaseCount('work_order_events', 4);

        $this->get(route('work-orders.show', $workOrder))
            ->assertOk()
            ->assertSee($workOrder->reference)
            ->assertSee('Historique')
            ->assertSee('Intervention terminée.');
    }

    public function test_work_order_rejects_equipment_from_a_different_site(): void
    {
        $organization = $this->organization('service-company');
        $manager = $this->managerFor($organization, 'service-manager');
        app(CurrentOrganization::class)->set($organization);
        $client = Client::create(['nom' => 'Atlas Market']);
        $firstSite = CustomerSite::create(['client_id' => $client->id, 'name' => 'Site A']);
        $secondSite = CustomerSite::create(['client_id' => $client->id, 'name' => 'Site B']);
        $asset = EquipmentAsset::create([
            'customer_site_id' => $secondSite->id,
            'asset_type' => 'Climatiseur',
        ]);

        $this->actingAs($manager)
            ->from(route('work-orders.create'))
            ->post(route('work-orders.store'), [
                'customer_site_id' => $firstSite->id,
                'equipment_asset_id' => $asset->id,
                'category' => 'corrective',
                'priority' => 'normal',
                'title' => 'Panne',
            ])
            ->assertRedirect(route('work-orders.create'))
            ->assertSessionHasErrors('equipment_asset_id');

        $this->assertDatabaseCount('work_orders', 0);
    }

    public function test_technicians_only_see_work_orders_assigned_to_their_employee_record(): void
    {
        $organization = $this->organization('service-company');
        app(CurrentOrganization::class)->set($organization);
        $client = Client::create(['nom' => 'Atlas Market']);
        $site = CustomerSite::create(['client_id' => $client->id, 'name' => 'Entrepôt']);
        $assignedEmployee = Employe::create(['nom' => 'Assigned technician']);
        $otherEmployee = Employe::create(['nom' => 'Other technician']);
        $manager = $this->managerFor($organization, 'service-manager');
        $workOrder = app(WorkOrderService::class)->create([
            'customer_site_id' => $site->id,
            'category' => 'maintenance',
            'priority' => 'normal',
            'title' => 'Quarterly inspection',
        ], $manager);
        app(WorkOrderService::class)->schedule(
            $workOrder,
            $assignedEmployee->id,
            now()->addDay()->format('Y-m-d H:i:s'),
            $manager
        );
        $assignedUser = $this->technicianFor($organization, $assignedEmployee, 'assigned-tech');
        $otherUser = $this->technicianFor($organization, $otherEmployee, 'other-tech');

        $this->actingAs($otherUser)
            ->get(route('work-orders.show', $workOrder))
            ->assertForbidden();
        $this->actingAs($otherUser)
            ->get(route('work-orders.index'))
            ->assertOk()
            ->assertDontSee($workOrder->reference);
        $this->actingAs($assignedUser)
            ->get(route('work-orders.show', $workOrder))
            ->assertOk()
            ->assertSee($workOrder->reference);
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
