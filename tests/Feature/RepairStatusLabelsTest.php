<?php

namespace Tests\Feature;

use App\Models\RepairRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RepairStatusLabelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_repair_list_displays_customer_friendly_status_labels(): void
    {
        $customer = User::factory()->create();

        $this->createRepair($customer, 'pending_quote');
        $this->createRepair($customer, 'open');
        $this->createRepair($customer, 'in_progress');
        $this->createRepair($customer, 'closed');

        $this->actingAs($customer)
            ->get(route('repairs.index'))
            ->assertOk()
            ->assertSee('ระหว่างรอคิว')
            ->assertSee('กำลังดำเนินการ')
            ->assertSee('เสร็จสิ้น')
            ->assertDontSee('pending_quote')
            ->assertDontSee('In Progress')
            ->assertDontSee('Closed');
    }

    public function test_waiting_filter_includes_quotes_and_open_repairs(): void
    {
        $customer = User::factory()->create();
        $waitingForQuote = $this->createRepair($customer, 'pending_quote');
        $open = $this->createRepair($customer, 'open');
        $inProgress = $this->createRepair($customer, 'in_progress');

        $this->actingAs($customer)
            ->get(route('repairs.index', ['status' => 'waiting']))
            ->assertOk()
            ->assertSee("แจ้งซ่อม #{$waitingForQuote->id}")
            ->assertSee("แจ้งซ่อม #{$open->id}")
            ->assertDontSee("แจ้งซ่อม #{$inProgress->id}");
    }

    public function test_completed_filter_returns_closed_repairs(): void
    {
        $customer = User::factory()->create();
        $completed = $this->createRepair($customer, 'closed');
        $waiting = $this->createRepair($customer, 'open');

        $this->actingAs($customer)
            ->get(route('repairs.index', ['status' => 'completed']))
            ->assertOk()
            ->assertSee("แจ้งซ่อม #{$completed->id}")
            ->assertDontSee("แจ้งซ่อม #{$waiting->id}");
    }

    private function createRepair(User $customer, string $status): RepairRequest
    {
        return RepairRequest::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => '0000000000',
            'details' => 'Test repair request',
            'priority' => 'normal',
            'status' => $status,
        ]);
    }
}
