<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ServiceDemoSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_recovery_link_is_single_use(): void
    {
        $this->withoutVite();
        Notification::fake();
        $this->seed(ServiceDemoSeeder::class);
        $user = User::where('username', 'demo.manager')->firstOrFail();
        $user->update(['email' => 'manager@example.test']);
        $this->get('/forgot-password')->assertOk();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
        $token = Notification::sent($user, ResetPassword::class)->first()->token;
        $this->get('/reset-password/'.$token)->assertOk();
        $syntheticPassword = \Illuminate\Support\Str::random(32);
        $data = ['email' => $user->email, 'token' => $token, 'password' => $syntheticPassword, 'password_confirmation' => $syntheticPassword];
        $this->post('/reset-password', $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check($data['password'], $user->fresh()->password));
        $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    }
}
