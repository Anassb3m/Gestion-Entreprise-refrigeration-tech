<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ServiceOperationsDashboard;
use Database\Seeders\ServiceDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_lists_and_creation_forms_render(): void
    {
        $this->withoutVite();
        $this->seed(ServiceDemoSeeder::class);
        $this->actingAs(User::where('username', 'demo.manager')->firstOrFail());
        foreach ([
            'work-orders', 'employes', 'articles', 'fournisseurs', 'cheques',
            'factures', 'devis', 'bon_commandes', 'bon_livraisons', 'encaissement_clients',
            'gazoils', 'mouvement_stocks', 'operation_caisses', 'reparations', 'tache_plannings', 'rapport',
        ] as $module) {
            $this->get(route($module.'.index'))->assertOk();
            $this->get(route($module.'.create'))->assertOk();
        }
    }

    public function test_manager_can_open_populated_lists_and_edit_forms(): void
    {
        $this->withoutVite();
        $this->seed(ServiceDemoSeeder::class);
        $manager = User::where('username', 'demo.manager')->firstOrFail();
        $this->actingAs($manager);
        $company = ['organization_id' => $manager->organization_id];
        $employee = ['employe_id' => \App\Models\Employe::firstOrFail()->id];
        $supplier = \Illuminate\Support\Facades\DB::table('fournisseurs')->insertGetId($company + ['nom' => 'Demo']);
        foreach ([
            'cheques' => ['numero' => 'CH-123'],
            'gazoils' => $employee,
            'reparations' => $employee,
            'tache_plannings' => $employee,
            'operation_caisses' => ['type' => 'encaissement'],
            'mouvement_stocks' => [
                'fournisseur_id' => $supplier, 'client_id' => \App\Models\Client::firstOrFail()->id,
                'ville' => 'Casablanca', 'type_operation' => 'entree',
            ],
        ] as $module => $fields) {
            \Illuminate\Support\Facades\DB::table($module)->insert($company + $fields + ['date' => '2026-12-16']);
        }
        foreach ([
            'articles', 'employes', 'fournisseurs', 'cheques', 'gazoils', 'reparations',
            'tache_plannings', 'operation_caisses', 'mouvement_stocks', 'encaissement_clients',
        ] as $module) {
            $id = \Illuminate\Support\Facades\DB::table($module)->value('id');
            $this->get(route($module.'.index'))->assertOk();
            $this->get(route($module.'.edit', $id))->assertOk();
        }
    }

    public function test_demo_is_repeatable_and_technicians_land_on_assigned_jobs(): void
    {
        $this->withoutVite();
        $password = \Illuminate\Support\Str::random(32);
        config(['demo.seed_password' => $password]);
        $this->seed(ServiceDemoSeeder::class);
        $this->seed(ServiceDemoSeeder::class);
        foreach (['organizations' => 1, 'users' => 3, 'clients' => 4, 'equipment_assets' => 4, 'work_orders' => 7, 'rapports' => 1, 'articles' => 3] as $table => $count) {
            $this->assertDatabaseCount($table, $count);
        }
        $manager = User::where('username', 'demo.manager')->firstOrFail();
        $this->assertDatabaseCount('factures', 6);
        $this->assertDatabaseCount('devis', 2);
        $this->assertDatabaseCount('encaissement_clients', 5);
        $this->actingAs($manager);
        foreach (['dashboard', 'factures', 'devis', 'articles', 'service-catalog'] as $page) {
            $this->get('/'.$page)->assertOk();
        }
        $this->get(route('devis.download', \App\Models\Devis::firstOrFail()))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get('/dashboard')->assertSee('Réglage de la porte')->assertSee('Facturation mensuelle');
        $counts = app(ServiceOperationsDashboard::class)->forManager($manager)['counts'];
        $this->assertSame(1, $counts['completed_without_report']);
        $this->assertSame(1, $counts['emergency_open']);
        $this->assertGreaterThanOrEqual(1, $counts['overdue']);
        $this->post('/login', ['username' => 'demo.salma', 'password' => $password])->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertRedirect(route('work-orders.index'));
        $this->get('/work-orders')->assertOk()->assertSee('Entretien de la vitrine')->assertDontSee('Givre sur');
    }
}
