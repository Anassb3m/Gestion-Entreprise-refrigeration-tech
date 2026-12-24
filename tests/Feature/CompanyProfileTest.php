<?php

namespace Tests\Feature;

use App\Models\Facture;
use App\Models\Trimestre;
use App\Models\User;
use Database\Seeders\ServiceDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_issues_and_credits_a_demo_invoice(): void
    {
        $this->withoutVite();
        $this->seed(ServiceDemoSeeder::class);
        $this->actingAs(User::where('username', 'demo.salma')->firstOrFail())->get(route('company.edit'))->assertForbidden();
        $user = User::where('username', 'demo.manager')->firstOrFail();
        $this->actingAs($user)->get(route('company.edit'))->assertOk()->assertSee('ICE-DEMO-001');
        $profile = $user->organization->issuer();
        $this->put(route('company.update'), ['vat' => '101'] + $profile)->assertSessionHasErrors('vat');
        $this->put(route('company.update'), ['vat' => '20'] + $profile)->assertSessionHasNoErrors();
        $user->refresh();
        $this->post(route('factures.store'), ['trimestre_id' => Trimestre::firstOrFail()->id, 'date' => '2026-12-16', 'nom_client' => 'Client test', 'adresse_client' => 'Casa', 'ice_client' => 'DEMO', 'discount' => '10', 'products' => [['designation' => 'Valve', 'unite' => 'pièce', 'quantite' => 2, 'prix_unitaire' => '100']]])->assertSessionHasNoErrors()->assertRedirect();
        $bill = Facture::latest('id')->firstOrFail();
        $this->assertSame('draft', $bill->stage);
        $this->assertEquals(216, $bill->total);
        $url = route('factures.transition', $bill);
        $this->post($url, ['action' => 'confirm'])->assertRedirect();
        $this->assertStringStartsWith('FAC-2026-', $bill->refresh()->numero);
        $this->get(route('factures.edit', $bill))->assertForbidden();
        $this->put(route('company.update'), ['name' => 'Autre société'] + $profile)->assertSessionHasNoErrors();
        $this->assertSame('Azur Froid Démo', $bill->refresh()->issuer['name']);
        $this->post($url, ['action' => 'credit', 'reason' => 'Erreur'])->assertRedirect();
        $credit = Facture::where('original_id', $bill->id)->firstOrFail();
        $this->assertEquals(-216, $credit->total);
        $this->assertCount(1, $credit->products);
        $this->post($url, ['action' => 'credit', 'reason' => 'Erreur'])->assertStatus(409);
    }
}
