<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HostedDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_demo_hides_registration_and_fails_closed_with_external_mail(): void
    {
        $this->withoutVite();
        config(['demo.hosted' => true, 'app.debug' => false, 'mail.default' => 'array']);
        $this->get('/login')->assertOk()->assertSee('Démonstration privée')->assertDontSee('/register')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->post('/register')->assertNotFound();
        $this->post('/forgot-password')->assertNotFound();
        $this->get('/staff-invitations/example')->assertNotFound();
        config(['mail.default' => 'smtp']);
        $this->get('/login')->assertStatus(503);
    }

    public function test_invited_visitors_can_only_choose_demo_roles(): void
    {
        $this->withoutVite();
        $this->seed(\Database\Seeders\ServiceDemoSeeder::class);
        config(['demo.hosted' => true, 'app.debug' => false, 'mail.default' => 'array']);
        $this->withHeader('AZUR-INVITED', '1')->post('/visite', ['role' => 'manager'])->assertForbidden();
        $this->withServerVariables(['AZUR_INVITED' => '1']);
        $this->get('/login')->assertOk()->assertSee('Responsable')->assertDontSee('type="password"', false);
        $this->post('/visite', ['role' => 'admin'])->assertSessionHasErrors('role');
        foreach (['manager', 'salma'] as $role) {
            $this->post('/visite', ['role' => $role])->assertRedirect(route('dashboard'));
            $this->assertSame('demo.'.$role, auth()->user()->username);
        }
    }

    public function test_readiness_fails_if_required_schema_is_missing(): void
    {
        $this->get('/ready')->assertOk()->assertExactJson(['ready' => true]);
        Schema::drop('job_parts');
        $this->get('/ready')->assertStatus(503)->assertExactJson(['ready' => false]);
    }
}
