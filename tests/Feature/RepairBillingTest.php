<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Models\WorkOrder;
use Database\Seeders\ServiceDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RepairBillingTest extends TestCase
{
    use RefreshDatabase;

    public function test_second_company_cannot_read_or_modify_jobs_or_invoices(): void
    {
        $this->seed(ServiceDemoSeeder::class);
        $job = WorkOrder::firstOrFail();
        $invoice = \App\Models\Facture::firstOrFail();
        $company = \App\Models\Organization::create(['slug' => 'separate-team', 'name' => 'Separate']);
        $outsider = new User(['username' => 'separate', 'role' => 'manager', 'password' => bcrypt(\Illuminate\Support\Str::random(32))]);
        $outsider->organization()->associate($company);
        $outsider->save();
        $this->actingAs($outsider);
        $this->get(route('work-orders.show', $job))->assertNotFound();
        $this->post(route('jobs.parts', $job), [])->assertNotFound();
        $this->post(route('jobs.draft', $job), [])->assertNotFound();
        $this->post(route('jobs.payment', $invoice), [])->assertNotFound();
        $this->get(route('factures.download', $invoice))->assertNotFound();
    }

    public function test_repair_to_cash_is_scoped_and_retry_safe(): void
    {
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(ServiceDemoSeeder::class);
        $manager = User::where('username', 'demo.manager')->firstOrFail();
        $tech = User::where('username', 'demo.salma')->firstOrFail();
        $other = User::where('username', 'demo.yassine')->firstOrFail();
        $job = WorkOrder::where('status', 'new')->firstOrFail();
        $item = Article::where('reference', 'SON-10')->firstOrFail();
        $this->actingAs($manager)->post(route('work-orders.schedule', $job), [
            'assigned_employee_id' => $tech->employe_id,
            'scheduled_at' => now('Africa/Casablanca')->addHour()->toDateTimeString(),
        ])->assertSessionHasNoErrors();
        $this->actingAs($tech)->patch(route('work-orders.status', $job), ['status' => 'in_progress'])->assertSessionHasNoErrors();
        $url = route('jobs.parts', $job);
        $part = ['article_id' => $item->id, 'quantity' => 1];
        $this->actingAs($other)->post($url, $part)->assertForbidden();
        $this->actingAs($tech)->post($url, ['quantity' => 9] + $part)->assertSessionHasErrors('article_id');
        $this->assertSame(8, $item->fresh()->quantite);
        $this->post($url, $part)->assertSessionHasNoErrors();
        $this->post($url, $part)->assertSessionHasNoErrors();
        $this->assertSame(7, $item->fresh()->quantite);
        $this->get(route('work-orders.show', $job))->assertOk()->assertSee('Sonde de température');
        $this->patch(route('work-orders.status', $job), ['status' => 'completed'])->assertSessionHasNoErrors();
        $draft = ['labor' => '350.50', 'ice' => 'DEMO-01'];
        $this->post(route('jobs.draft', $job), $draft)->assertForbidden();
        $this->actingAs($manager)->post(route('jobs.draft', $job), $draft)->assertSessionHasErrors('labor');
        $this->actingAs($tech)->post(route('rapport.store'), [
            'client_id' => $job->site->client_id, 'work_order_id' => $job->id, 'start_date' => now()->toDateTimeString(),
            'end_time' => '16:30', 'reason' => 'Panne', 'work_report' => 'Sonde remplacée', 'acknowledged_by' => 'Client Démo',
            'photo' => UploadedFile::fake()->createWithContent('visit.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+kK0sAAAAASUVORK5CYII=')),
        ])->assertSessionHasNoErrors();
        $report = $job->rapports()->firstOrFail();
        $this->get(route('rapport.photo', $report))->assertOk();
        $this->actingAs($other)->get(route('rapport.photo', $report))->assertForbidden();
        $this->actingAs($manager)->post(route('jobs.draft', $job), $draft)->assertSessionHasNoErrors();
        $this->get(route('work-orders.show', $job))->assertOk()->assertSee('485.50');
        $issue = ['expected' => 48550, 'ice' => 'DEMO-01'];
        $this->post(route('jobs.issue', $job), $issue)->assertSessionHasNoErrors();
        $this->post(route('jobs.issue', $job), $issue)->assertSessionHasNoErrors();
        $bill = $job->invoice()->sole();
        $this->assertSame(48550, $bill->balance());
        $this->assertCount(2, $bill->products);
        $this->get(route('factures.download', $bill))->assertOk();
        $pay = route('jobs.payment', $bill);
        $data = ['balance' => 48550, 'amount' => '200'];
        $this->actingAs($tech)->post($pay, $data)->assertForbidden();
        $this->actingAs($manager)->post($pay, $data)->assertSessionHasNoErrors();
        $this->post($pay, $data)->assertSessionHasErrors('amount');
        $this->post($pay, ['balance' => 28550, 'amount' => '285.51'])->assertSessionHasErrors('amount');
        $this->get(route('factures.show', $bill))->assertOk()->assertSee('285.50');
        $this->post($pay, ['balance' => 28550, 'amount' => '285.50'])->assertSessionHasNoErrors();
        $this->assertSame(0, $bill->fresh()->balance());
        $this->get(route('factures.show', $bill))->assertSee('Facture réglée');
        $this->delete(route('factures.destroy', $bill))->assertForbidden();
        $this->delete(route('encaissement_clients.destroy', $bill->payments()->first()))->assertForbidden();
    }
}
