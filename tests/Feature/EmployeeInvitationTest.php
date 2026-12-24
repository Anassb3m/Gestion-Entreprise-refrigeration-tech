<?php

namespace Tests\Feature;

use App\Mail\EmployeeInvitationMail;
use App\Models\Employe;
use App\Models\Organization;
use App\Models\StaffInvitation;
use App\Models\User;
use App\Services\WorkOrderService;
use App\Support\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmployeeInvitationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_manager_can_invite_a_technician_to_activate_a_tenant_scoped_account_once(): void
    {
        Mail::fake();
        $organization = $this->organization('invite-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'invite-manager');
        $employee = Employe::create(['nom' => 'Field technician']);

        $this->actingAs($manager)
            ->post(route('employes.invite', $employee), ['email' => 'tech@example.com'])
            ->assertRedirect(route('employes.index'))
            ->assertSessionHas('success');

        $user = User::query()->where('email', 'tech@example.com')->firstOrFail();
        $invitation = StaffInvitation::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame('technicien', $user->role);
        $this->assertSame($organization->id, $user->organization_id);
        $this->assertSame($employee->id, $user->employe_id);
        $this->assertNull($user->password_set_at);
        $this->assertNotSame('tech@example.com', $user->username);
        $this->assertSame(64, strlen($invitation->token_hash));
        $this->assertNull($invitation->accepted_at);

        $mail = null;
        Mail::assertSent(EmployeeInvitationMail::class, function (EmployeeInvitationMail $sent) use (&$mail): bool {
            $mail = $sent;

            return $sent->hasTo('tech@example.com');
        });
        $this->assertStringContainsString('Activer votre compte', $mail->render());
        $token = basename((string) parse_url($mail->acceptanceUrl, PHP_URL_PATH));

        $this->get(route('staff-invitations.show', ['token' => $token]))
            ->assertOk()
            ->assertSee($user->username)
            ->assertSee($organization->name);

        $syntheticPassword = \Illuminate\Support\Str::random(32);
        $this->post(route('staff-invitations.accept', ['token' => $token]), [
            'password' => $syntheticPassword,
            'password_confirmation' => $syntheticPassword,
        ])->assertRedirect(route('login'))
            ->assertSessionHas('username', $user->username);

        $user->refresh();
        $invitation->refresh();
        $this->assertTrue(Hash::check($syntheticPassword, $user->password));
        $this->assertNotNull($user->password_set_at);
        $this->assertNotNull($user->email_verified_at);
        $this->assertNotNull($invitation->accepted_at);

        $this->get(route('staff-invitations.show', ['token' => $token]))
            ->assertStatus(410);
    }

    public function test_employee_creation_can_issue_an_invitation_and_show_its_status(): void
    {
        Mail::fake();
        $organization = $this->organization('invite-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'invite-manager');

        $this->actingAs($manager)
            ->post(route('employes.store'), [
                'nom' => 'New technician',
                'email' => 'new-tech@example.com',
                'fonction' => 'Technicien froid',
            ])
            ->assertRedirect(route('employes.index'))
            ->assertSessionHas('success', 'Employé ajouté et invitation envoyée.');

        $this->get(route('employes.index'))
            ->assertOk()
            ->assertSee('Invitation en attente')
            ->assertSee('new-tech@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'new-tech@example.com',
            'role' => 'technicien',
        ]);
        Mail::assertSent(EmployeeInvitationMail::class, fn (EmployeeInvitationMail $mail): bool => $mail->hasTo('new-tech@example.com'));
    }

    public function test_invitation_links_expire_and_technicians_cannot_issue_invites(): void
    {
        Mail::fake();
        $organization = $this->organization('invite-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'invite-manager');
        $employee = Employe::create(['nom' => 'Field technician']);

        $this->actingAs($manager)
            ->post(route('employes.invite', $employee), ['email' => 'tech@example.com']);

        $mail = null;
        Mail::assertSent(EmployeeInvitationMail::class, function (EmployeeInvitationMail $sent) use (&$mail): bool {
            $mail = $sent;

            return true;
        });
        $token = basename((string) parse_url($mail->acceptanceUrl, PHP_URL_PATH));
        StaffInvitation::query()->update(['expires_at' => now()->subSecond()]);

        $this->get(route('staff-invitations.show', ['token' => $token]))
            ->assertStatus(410);

        $foreignOrganization = $this->organization('foreign-company');
        app(CurrentOrganization::class)->set($foreignOrganization);
        $foreignEmployee = Employe::create(['nom' => 'Foreign technician']);
        app(CurrentOrganization::class)->set($organization);
        $this->actingAs($manager)
            ->post(route('employes.invite', $foreignEmployee), ['email' => 'foreign@example.com'])
            ->assertNotFound();

        $otherEmployee = Employe::create(['nom' => 'Second technician']);
        $technician = new User([
            'username' => 'existing-tech',
            'password' => Hash::make(\Illuminate\Support\Str::random(32)),
            'role' => 'technicien',
        ]);
        $technician->organization()->associate($organization);
        $technician->employe()->associate($otherEmployee);
        $technician->save();

        $this->actingAs($technician)
            ->post(route('employes.invite', $employee), ['email' => 'other@example.com'])
            ->assertForbidden();
    }

    public function test_employee_with_active_work_cannot_be_deleted_and_deletion_revokes_access(): void
    {
        Mail::fake();
        $organization = $this->organization('invite-company');
        app(CurrentOrganization::class)->set($organization);
        $manager = $this->managerFor($organization, 'invite-manager');
        $employee = Employe::create(['nom' => 'Field technician']);
        $workOrder = app(WorkOrderService::class)->create([
            'customer_site_id' => $this->siteForOrganization(),
            'category' => 'maintenance',
            'priority' => 'normal',
            'title' => 'Quarterly service',
        ], $manager);
        $workOrder = app(WorkOrderService::class)->schedule(
            $workOrder,
            $employee->id,
            now()->addDay()->toDateTimeString(),
            $manager
        );
        $this->actingAs($manager)
            ->post(route('employes.invite', $employee), ['email' => 'tech@example.com']);
        $user = User::query()->where('email', 'tech@example.com')->firstOrFail();

        $this->from(route('employes.index'))
            ->delete(route('employes.destroy', $employee))
            ->assertRedirect(route('employes.index'))
            ->assertSessionHasErrors('employee');
        $this->assertFalse($user->fresh()->trashed());

        app(WorkOrderService::class)->changeStatus($workOrder, 'canceled', $manager, null);
        $this->delete(route('employes.destroy', $employee))
            ->assertRedirect(route('employes.index'));

        $this->assertTrue($user->fresh()->trashed());
        $this->assertLessThanOrEqual(now()->timestamp, StaffInvitation::query()->firstOrFail()->expires_at->timestamp);
    }

    private function siteForOrganization(): int
    {
        $client = \App\Models\Client::create(['nom' => 'Atlas Market']);
        $site = \App\Models\CustomerSite::create([
            'client_id' => $client->id,
            'name' => 'Cold store',
        ]);

        return $site->id;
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
}
