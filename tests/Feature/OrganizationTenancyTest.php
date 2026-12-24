<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Client;
use App\Models\Employe;
use App\Models\Fournisseur;
use App\Models\Organization;
use App\Models\Rapport;
use App\Models\User;
use App\Support\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use LogicException;
use Tests\TestCase;

class OrganizationTenancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_defaults_are_available_before_and_after_refresh(): void
    {
        $organization = Organization::create(['name' => 'Synthetic organization', 'slug' => 'synthetic-timezone']);
        $this->assertSame('Africa/Casablanca', $organization->timezone);
        $this->assertSame('MAD', $organization->currency);
        $this->assertSame('Africa/Casablanca', $organization->fresh()->timezone);
        $custom = Organization::create(['name' => 'Synthetic UTC organization', 'slug' => 'synthetic-utc', 'timezone' => 'UTC']);
        $this->assertSame('UTC', $custom->fresh()->timezone);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_registration_creates_an_organization_and_manager_account(): void
    {
        $this->get(route('organizations.register'))->assertOk();

        $syntheticPassword = \Illuminate\Support\Str::random(32);
        $response = $this->post(route('organizations.register.store'), [
            'organization_name' => 'Froid Atlas',
            'username' => 'owner-atlas',
            'password' => $syntheticPassword,
            'password_confirmation' => $syntheticPassword,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('organizations', [
            'name' => 'Froid Atlas',
            'country_code' => 'MA',
            'currency' => 'MAD',
        ]);
        $this->assertDatabaseHas('users', [
            'username' => 'owner-atlas',
            'role' => 'manager',
        ]);

        $user = User::where('username', 'owner-atlas')->firstOrFail();
        $this->assertNotNull($user->organization_id);
    }

    public function test_tenant_models_fail_closed_without_an_organization_context(): void
    {
        $this->app->forgetScopedInstances();

        $this->assertSame(0, Article::query()->count());

        $this->expectException(LogicException::class);
        Article::create([
            'reference' => 'PART-001',
            'designation' => 'Compressor',
            'unite' => 'piece',
            'prix_achat' => 100,
            'prix_vente' => 150,
            'quantite' => 1,
        ]);
    }

    public function test_an_organization_cannot_load_another_organizations_article(): void
    {
        $firstOrganization = $this->organization('first-company');
        $firstArticle = $this->articleFor($firstOrganization, 'Private first-company stock');
        $secondOrganization = $this->organization('second-company');
        $secondArticle = $this->articleFor($secondOrganization, 'Second-company stock');
        $secondManager = $this->managerFor($secondOrganization, 'second-manager');

        $this->actingAs($secondManager)
            ->get(route('articles.edit', $firstArticle))
            ->assertNotFound();

        $this->actingAs($secondManager)
            ->get(route('articles.index'))
            ->assertOk()
            ->assertSee($secondArticle->designation)
            ->assertDontSee($firstArticle->designation);
    }

    public function test_foreign_organization_references_are_rejected(): void
    {
        $firstOrganization = $this->organization('first-company');
        app(CurrentOrganization::class)->set($firstOrganization);
        $foreignSupplier = Fournisseur::create(['nom' => 'Private supplier']);

        $secondOrganization = $this->organization('second-company');
        $secondManager = $this->managerFor($secondOrganization, 'second-manager');

        $response = $this->actingAs($secondManager)
            ->from(route('articles.create'))
            ->post(route('articles.store'), [
                'reference' => 'PART-002',
                'designation' => 'Compressor',
                'unite' => 'piece',
                'prix_achat' => 100,
                'prix_vente' => 150,
                'quantite' => 1,
                'fournisseur_id' => $foreignSupplier->id,
            ]);

        $response->assertRedirect(route('articles.create'));
        $response->assertSessionHasErrors('fournisseur_id');
        $this->assertDatabaseMissing('articles', ['reference' => 'PART-002']);
    }

    public function test_report_photo_download_is_scoped_to_its_organization(): void
    {
        Storage::fake('local');

        $organization = $this->organization('first-company');
        app(CurrentOrganization::class)->set($organization);
        $client = Client::create(['nom' => 'Customer']);
        $employee = Employe::create(['nom' => 'Technician']);
        $photoPath = "organizations/{$organization->id}/reports/photo.jpg";
        Storage::disk('local')->put($photoPath, 'private photo');
        $report = Rapport::create([
            'client_id' => $client->id,
            'created_by' => $employee->id,
            'photo' => $photoPath,
        ]);
        $owner = $this->managerFor($organization, 'first-manager');
        $otherManager = $this->managerFor($this->organization('second-company'), 'second-manager');

        $this->actingAs($otherManager)
            ->get(route('rapport.photo', $report))
            ->assertNotFound();

        $this->actingAs($owner)
            ->get(route('rapport.photo', $report))
            ->assertOk();
    }

    private function organization(string $slug): Organization
    {
        return Organization::create([
            'name' => ucfirst(str_replace('-', ' ', $slug)),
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

    private function articleFor(Organization $organization, string $designation): Article
    {
        app(CurrentOrganization::class)->set($organization);

        return Article::create([
            'reference' => 'PART-'.str_replace(' ', '-', $designation),
            'designation' => $designation,
            'unite' => 'piece',
            'prix_achat' => 100,
            'prix_vente' => 150,
            'quantite' => 1,
        ]);
    }
}
