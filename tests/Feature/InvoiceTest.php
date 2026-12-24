<?php

namespace Tests\Feature;

use App\Models\Facture;
use App\Models\FactureProduct;
use App\Models\Organization;
use App\Models\Trimestre;
use App\Models\User;
use App\Support\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    private array $data;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->manager());
        $quarter = Trimestre::create(['nom' => 'T1', 'annee' => 2026, 'numero' => 1]);
        $this->data = [
            'trimestre_id' => $quarter->id, 'date' => '2026-01-01', 'nom_client' => 'Demo',
            'adresse_client' => 'Casa', 'ice_client' => '123', 'total' => '999',
            'products' => [
                ['reference' => 'A', 'designation' => 'Valve', 'unite' => 'pc', 'quantite' => 3, 'prix_unitaire' => '0.10'],
                ['reference' => 'B', 'designation' => 'Tube', 'unite' => 'm', 'quantite' => 2, 'prix_unitaire' => '12.34'],
            ],
        ];
    }

    public function test_references_are_optional_on_commercial_forms(): void
    {
        $this->withoutVite();
        unset($this->data['products'][0]['reference']);
        $this->data['products'][1]['reference'] = null;
        $this->data['total'] = '24.98';
        foreach (['factures', 'devis', 'bon_commandes', 'bon_livraisons'] as $resource) {
            $this->post(route($resource.'.store'), $this->data)->assertSessionHasNoErrors()->assertRedirect();
            $id = \Illuminate\Support\Facades\DB::table($resource)->value('id');
            $this->get(route($resource.'.show', $id))->assertOk()->assertSee('Valve');
            $this->get(route($resource.'.edit', $id))->assertOk()->assertSee('Tube');
            $this->get(route($resource.'.download', $id))->assertOk()->assertHeader('content-type', 'application/pdf');
        }
    }

    public function test_stock_reference_is_generated_and_preserved_when_omitted(): void
    {
        $data = ['designation' => 'Sonde', 'unite' => 'pièce', 'prix_achat' => 30, 'prix_vente' => 45, 'quantite' => 1];
        $this->post(route('articles.store'), $data)->assertSessionHasNoErrors();
        $article = \App\Models\Article::firstOrFail();
        $this->assertStringStartsWith('ART-', $article->reference);
        $this->put(route('articles.update', $article), $data)->assertSessionHasNoErrors();
        $this->assertSame($article->reference, $article->fresh()->reference);
    }

    public function test_forms_and_saved_totals_follow_the_lines(): void
    {
        $this->withoutVite();
        $this->get(route('factures.create'))->assertOk()->assertSee('products[0]');
        $this->post(route('factures.store'), $this->data)->assertSessionHasNoErrors();
        $invoice = Facture::firstOrFail();
        $this->assertSame(24.98, $invoice->total);
        $this->view('facture.pdf', ['facture' => $invoice])->assertSee('24.98 MAD')->assertSee('Test Refrigeration');
        $this->get(route('factures.download', $invoice))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('factures.edit', $invoice))->assertOk()->assertSee('Valve');
        unset($this->data['products'][1]);
        $this->put(route('factures.update', $invoice), $this->data)->assertSessionHasNoErrors();
        $this->assertSame(0.30, $invoice->fresh()->total);
        $this->assertSame(1, $invoice->products()->count());
        $this->assertSame($invoice->numero, $invoice->fresh()->numero);
        $this->post(route('factures.store'), $this->data)->assertSessionHasNoErrors();
        $this->assertCount(2, Facture::pluck('numero')->unique());
    }

    public function test_invalid_lines_are_rejected_before_writing(): void
    {
        foreach ([['quantite' => 0], ['prix_unitaire' => '0.123'], ['prix_unitaire' => '9999999999999.99'], ['facture_id' => 2]] as $invalid) {
            $data = $this->data;
            $data['products'][0] = $invalid + $data['products'][0];
            $this->post(route('factures.store'), $data)->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('factures', 0);
    }

    public function test_failed_replacement_restores_header_and_original_lines(): void
    {
        $this->post(route('factures.store'), $this->data);
        $invoice = Facture::firstOrFail();
        $ids = $invoice->products()->pluck('id')->all();
        FactureProduct::creating(function ($product) {
            if ($product->reference === 'B') {
                throw new \RuntimeException('Simulated failure');
            }
        });
        $this->withoutExceptionHandling();
        $this->data['nom_client'] = 'Changed';
        try {
            $this->put(route('factures.update', $invoice), $this->data);
            $this->fail('Expected line write failure');
        } catch (\RuntimeException $error) {
            $this->assertSame('Simulated failure', $error->getMessage());
        }
        $this->assertSame('Demo', $invoice->fresh()->nom_client);
        $this->assertSame($ids, $invoice->products()->pluck('id')->all());
    }

    private function manager(): User
    {
        $organization = Organization::create([
            'name' => 'Test Refrigeration',
            'slug' => 'test-refrigeration',
        ]);
        app(CurrentOrganization::class)->set($organization);

        $manager = new User([
            'username' => 'manager',
            'password' => Hash::make(\Illuminate\Support\Str::random(32)),
            'role' => 'manager',
        ]);
        $manager->organization()->associate($organization);
        $manager->save();

        return $manager;
    }
}
