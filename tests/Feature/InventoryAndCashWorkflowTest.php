<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\MouvementStock;
use App\Models\OperationCaisse;
use App\Models\Organization;
use App\Models\User;
use App\Support\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InventoryAndCashWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_quantity_stays_consistent_when_a_movement_is_created_updated_and_deleted(): void
    {
        $this->actingAs($this->manager());
        $article = $this->article(10);
        $relatedRecords = $this->movementRelations();

        $response = $this->post(route('mouvement_stocks.store'), $this->movementData($article, $relatedRecords, [
            'type_operation' => 'entree',
            'entree' => 5,
        ]));

        $response->assertRedirect(route('mouvement_stocks.index'));
        $this->assertSame(15, $article->fresh()->quantite);

        $movement = MouvementStock::query()->firstOrFail();
        $response = $this->put(route('mouvement_stocks.update', $movement), $this->movementData($article, $relatedRecords, [
            'type_operation' => 'entree',
            'entree' => 8,
        ]));

        $response->assertRedirect(route('mouvement_stocks.index'));
        $this->assertSame(18, $article->fresh()->quantite);

        $response = $this->delete(route('mouvement_stocks.destroy', $movement));

        $response->assertRedirect(route('mouvement_stocks.index'));
        $this->assertSame(10, $article->fresh()->quantite);
        $this->assertDatabaseMissing('mouvement_stocks', ['id' => $movement->id]);
    }

    public function test_stock_movement_cannot_reduce_inventory_below_zero(): void
    {
        $this->actingAs($this->manager());
        $article = $this->article(3);
        $relatedRecords = $this->movementRelations();

        $response = $this->from(route('mouvement_stocks.create'))
            ->post(route('mouvement_stocks.store'), $this->movementData($article, $relatedRecords, [
                'type_operation' => 'sortie',
                'entree' => null,
                'sortie' => 4,
            ]));

        $response->assertRedirect(route('mouvement_stocks.create'));
        $response->assertSessionHasErrors('article_id');
        $this->assertSame(3, $article->fresh()->quantite);
        $this->assertDatabaseCount('mouvement_stocks', 0);
    }

    public function test_cash_operation_can_be_created_with_the_available_form_fields(): void
    {
        $this->actingAs($this->manager());

        $response = $this->post(route('operation_caisses.store'), [
            'date' => '2026-01-15',
            'description' => 'Achat de fournitures',
            'type' => 'decaissement',
            'montant' => 120.50,
        ]);

        $response->assertRedirect(route('operation_caisses.index'));
        $this->assertDatabaseHas('operation_caisses', [
            'type' => 'decaissement',
            'montant' => 120.50,
        ]);
        $this->assertSame(120.50, (float) OperationCaisse::query()->value('montant'));
    }

    public function test_legacy_accented_cash_type_is_normalized_when_saved(): void
    {
        $this->actingAs($this->manager());

        $this->post(route('operation_caisses.store'), [
            'date' => '2026-01-15',
            'description' => 'Ancienne valeur de caisse',
            'type' => 'décaissement',
            'montant' => 80,
        ])->assertRedirect(route('operation_caisses.index'));

        $this->assertDatabaseHas('operation_caisses', [
            'type' => 'decaissement',
            'montant' => 80,
        ]);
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

    private function article(int $quantity): Article
    {
        return Article::create([
            'reference' => 'PART-001',
            'designation' => 'Compresseur',
            'unite' => 'pièce',
            'prix_achat' => 100,
            'prix_vente' => 150,
            'quantite' => $quantity,
        ]);
    }

    private function movementRelations(): array
    {
        return [
            'fournisseur_id' => Fournisseur::create(['nom' => 'Fournisseur'])->id,
            'client_id' => Client::create(['nom' => 'Client'])->id,
        ];
    }

    private function movementData(Article $article, array $relatedRecords, array $overrides = []): array
    {
        return array_merge([
            'date' => '2026-01-15',
            'type_operation' => 'entree',
            'article_id' => $article->id,
            'entree' => 5,
            'sortie' => null,
            'ville' => 'Casablanca',
        ], $relatedRecords, $overrides);
    }
}
