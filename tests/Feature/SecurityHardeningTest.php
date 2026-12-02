<?php

namespace Tests\Feature;

use App\Models\RepairRequest;
use App\Models\RepairUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_added_to_web_responses(): void
    {
        $this->get('/welcome')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => 'rate-limit@example.test',
                'password' => 'incorrect-password',
            ])->assertRedirect();
        }

        $this->post('/login', [
            'email' => 'rate-limit@example.test',
            'password' => 'incorrect-password',
        ])->assertStatus(429);
    }

    public function test_technician_cannot_update_a_repair_not_assigned_to_them(): void
    {
        $owner = User::factory()->create();
        $technician = User::factory()->create(['role' => 'technician']);
        $repair = $this->createRepair($owner, 'someone-else@example.test');

        $this->actingAs($technician)
            ->post(route('technician.repair.update', $repair), [
                'status' => 'in_progress',
                'message' => 'Unauthorized update',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('repair_updates', 0);
    }

    public function test_assigned_technician_can_update_their_repair(): void
    {
        $owner = User::factory()->create();
        $technician = User::factory()->create(['role' => 'technician']);
        $repair = $this->createRepair($owner, $technician->email);

        $this->actingAs($technician)
            ->post(route('technician.repair.update', $repair), [
                'status' => 'in_progress',
                'message' => 'Repair started',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('repair_updates', [
            'repair_request_id' => $repair->id,
            'user_id' => $technician->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_technician_confirmation_maps_to_a_supported_repair_status(): void
    {
        $owner = User::factory()->create();
        $technician = User::factory()->create(['role' => 'technician']);
        $repair = $this->createRepair($owner, $technician->email);

        $this->actingAs($technician)
            ->post(route('technician.repair.update', $repair), [
                'status' => 'confirmed',
                'message' => 'Customer-approved repair confirmed',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('repair_requests', [
            'id' => $repair->id,
            'status' => 'open',
        ]);
        $this->assertDatabaseHas('repair_updates', [
            'repair_request_id' => $repair->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_customer_can_download_an_update_attachment_for_their_repair(): void
    {
        Storage::fake();

        $owner = User::factory()->create();
        $technician = User::factory()->create(['role' => 'technician']);
        $repair = $this->createRepair($owner, $technician->email);
        $path = "repairs/{$repair->id}/updates/update.txt";
        Storage::put($path, 'repair update');

        $update = RepairUpdate::create([
            'repair_request_id' => $repair->id,
            'user_id' => $technician->id,
            'status' => 'in_progress',
            'message' => 'Work started',
            'attachments' => [$path],
        ]);

        $this->actingAs($owner)
            ->get(route('repairs.update.download', [
                'repairId' => $repair->id,
                'updateId' => $update->id,
                'index' => 0,
            ]))
            ->assertOk();
    }

    public function test_unrelated_customer_cannot_download_a_repair_update_attachment(): void
    {
        Storage::fake();

        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $technician = User::factory()->create(['role' => 'technician']);
        $repair = $this->createRepair($owner, $technician->email);
        $path = "repairs/{$repair->id}/updates/update.txt";
        Storage::put($path, 'repair update');

        $update = RepairUpdate::create([
            'repair_request_id' => $repair->id,
            'user_id' => $technician->id,
            'status' => 'in_progress',
            'message' => 'Work started',
            'attachments' => [$path],
        ]);

        $this->actingAs($otherCustomer)
            ->get(route('repairs.update.download', [
                'repairId' => $repair->id,
                'updateId' => $update->id,
                'index' => 0,
            ]))
            ->assertForbidden();
    }

    public function test_ai_provider_failure_uses_a_gateway_error_status(): void
    {
        Http::fake([
            '*' => Http::response(['error' => ['message' => 'provider unavailable']], 503),
        ]);

        config([
            'app.llm_api_url' => 'https://llm.example/v1/chat/completions',
            'app.llm_model' => 'test-model',
            'app.llm_api_key' => '',
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('ai.chat.message'), ['message' => 'Hello'])
            ->assertStatus(502)
            ->assertJsonPath('status', 'error');
    }

    private function createRepair(User $owner, string $assignedTo): RepairRequest
    {
        return RepairRequest::create([
            'user_id' => $owner->id,
            'name' => $owner->name,
            'email' => $owner->email,
            'phone' => '0000000000',
            'details' => 'Test repair request',
            'priority' => 'normal',
            'status' => 'pending_quote',
            'assigned_to' => $assignedTo,
        ]);
    }
}
