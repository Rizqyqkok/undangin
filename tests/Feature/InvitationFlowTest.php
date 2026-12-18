<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Services\Payment\MidtransGateway;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['services.midtrans.server_key' => 'SB-Mid-server-TEST', 'services.midtrans.simulator' => true]);
        $this->app->forgetInstance(MidtransGateway::class);
        $this->seed(DatabaseSeeder::class);
    }

    private function client(): User
    {
        return User::where('email', 'client@undangin.test')->first();
    }

    private function draft(): Invitation
    {
        $this->actingAs($this->client());
        $this->get('/templates');
        $template = \App\Models\Template::where('component', 'minimalis')->first();

        return app(\App\Support\InvitationFactory::class)->create($this->client(), $template);
    }

    private function notify(Order $order, string $status, string $code = '200', ?string $signature = null, ?string $amount = null)
    {
        $gross = $amount ?? number_format($order->total, 2, '.', '');
        $gateway = app(MidtransGateway::class);

        return $this->postJson('/webhooks/midtrans', [
            'order_id' => $order->number,
            'status_code' => $code,
            'gross_amount' => $gross,
            'transaction_status' => $status,
            'transaction_id' => 'trx-1',
            'payment_type' => 'qris',
            'fraud_status' => 'accept',
            'signature_key' => $signature ?? $gateway->signature($order->number, $code, $gross),
        ]);
    }

    public function test_public_page_has_og_noindex_and_is_cacheable(): void
    {
        $inv = Invitation::where('slug', 'rina-dimas')->first();
        $guest = $inv->guests()->first();

        $res = $this->get('/rina-dimas?to='.$guest->token);
        $res->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow, noarchive">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee($guest->name)
            ->assertHeader('X-Robots-Tag');
        $this->assertStringContainsString('s-maxage', $res->headers->get('Cache-Control'));
        $this->assertEmpty($res->headers->getCookies(), 'Public page must not set cookies');
    }

    public function test_preview_requires_signature_and_owner(): void
    {
        $inv = Invitation::where('slug', 'rina-dimas')->first();
        $this->actingAs($this->client())->get('/preview/'.$inv->id)->assertForbidden();

        $signed = \Illuminate\Support\Facades\URL::temporarySignedRoute('invitations.preview', now()->addHour(), $inv);
        $this->actingAs($this->client())->get($signed)->assertOk();

        $other = User::factory()->create();
        $this->actingAs($other)->get($signed)->assertForbidden();
    }

    public function test_webhook_rejects_bad_signature(): void
    {
        $inv = $this->draft();
        $order = app(\App\Services\Payment\CheckoutService::class)->createOrder($this->client(), $inv, Plan::where('slug', 'basic')->first(), null);

        $this->notify($order, 'settlement', signature: str_repeat('a', 128))->assertStatus(403);
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_webhook_is_idempotent_and_activates_plan(): void
    {
        $inv = $this->draft();
        $order = app(\App\Services\Payment\CheckoutService::class)->createOrder($this->client(), $inv, Plan::where('slug', 'basic')->first(), 'HEMAT20');
        $this->assertSame(99000 - 19800, $order->total);

        $this->notify($order, 'pending', '201')->assertOk();
        $this->notify($order, 'settlement')->assertOk()->assertJson(['result' => 'paid']);
        $this->notify($order, 'settlement')->assertOk()->assertJson(['result' => 'duplicate']);
        $this->notify($order, 'expire', '407')->assertOk()->assertJson(['result' => 'ignored_after_paid']);

        $order->refresh();
        $inv->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->activated_at);
        $this->assertTrue($inv->hasActivePlan());
        $this->assertEqualsWithDelta(now()->addDays(90)->timestamp, $inv->active_until->timestamp, 60);
        $this->assertSame(1, \App\Models\Voucher::where('code', 'HEMAT20')->value('used_count'));
    }

    public function test_webhook_rejects_amount_mismatch(): void
    {
        $inv = $this->draft();
        $order = app(\App\Services\Payment\CheckoutService::class)->createOrder($this->client(), $inv, Plan::where('slug', 'basic')->first(), null);
        $this->notify($order, 'settlement', amount: '1000.00')->assertStatus(422);
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_schema_validation_strips_unknown_keys_and_enforces_strict_rules(): void
    {
        $inv = $this->draft();
        $validator = app(\App\Support\SchemaValidator::class);
        $clean = $validator->validate($inv->template, ['type' => 'event', 'evil' => '<script>', 'host' => ['title' => 'X']], false, $inv);
        $this->assertArrayNotHasKey('evil', $clean);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $validator->validate($inv->template, ['type' => 'event', 'events' => []], true, $inv);
    }

    public function test_wishes_are_rate_limited(): void
    {
        $this->get('/csrf-token');
        for ($i = 1; $i <= 3; $i++) {
            $this->postJson('/rina-dimas/wishes', ['name' => 'A', 'message' => "Pesan $i"])->assertCreated();
        }
        $this->postJson('/rina-dimas/wishes', ['name' => 'A', 'message' => 'Spam'])->assertStatus(429);
    }

    public function test_other_users_cannot_edit_invitation(): void
    {
        $inv = Invitation::where('slug', 'rina-dimas')->first();
        $other = User::factory()->create();
        $this->actingAs($other)->get(route('invitations.edit', $inv))->assertForbidden();
        $this->actingAs($other)->get(route('invitations.rsvps.export', $inv))->assertForbidden();
    }

    public function test_rsvp_export_and_ics(): void
    {
        $inv = Invitation::where('slug', 'rina-dimas')->first();
        $this->actingAs($this->client())->get(route('invitations.rsvps.export', $inv))->assertOk()->assertHeader('content-type', 'text/csv; charset=utf-8');
        $this->get('/rina-dimas/calendar/0.ics')->assertOk()->assertSee('BEGIN:VEVENT');
    }
}
