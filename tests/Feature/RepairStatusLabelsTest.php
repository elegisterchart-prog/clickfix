<?php

namespace Tests\Feature;

use App\Models\RepairRequest;
use App\Models\RepairUpdate;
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
            ->assertSee('repair-progress', false)
            ->assertSee('role="progressbar"', false)
            ->assertSee('--progress:', false)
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

    public function test_status_labels_are_consistent_on_customer_admin_and_technician_pages(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $technician = User::factory()->create(['role' => 'technician']);
        $repair = $this->createRepair($customer, 'in_progress');
        $repair->assigned_to = $technician->email;
        $repair->quote_status = 'sent_to_customer';
        $repair->save();

        RepairUpdate::create([
            'repair_request_id' => $repair->id,
            'user_id' => $technician->id,
            'status' => 'closed',
            'message' => 'Repair complete',
        ]);

        $this->actingAs($customer)
            ->get(route('repairs.show', ['id' => $repair->id]))
            ->assertOk()
            ->assertSee('กำลังดำเนินการ')
            ->assertSee('เสร็จสิ้น')
            ->assertSee('รอลูกค้ายืนยันใบเสนอราคา')
            ->assertDontSee('in_progress')
            ->assertDontSee('sent_to_customer');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('กำลังดำเนินการ')
            ->assertSee('รอลูกค้ายืนยันใบเสนอราคา')
            ->assertDontSee('in_progress')
            ->assertDontSee('sent_to_customer');

        $this->actingAs($admin)
            ->get(route('admin.repairs.show', ['id' => $repair->id]))
            ->assertOk()
            ->assertSee('กำลังดำเนินการ')
            ->assertSee('เสร็จสิ้น')
            ->assertDontSee('closed');

        $this->actingAs($technician)
            ->get(route('technician.dashboard'))
            ->assertOk()
            ->assertSee('กำลังดำเนินการ')
            ->assertDontSee('>in_progress<', false);

        $this->actingAs($technician)
            ->get(route('technician.repair.show', ['id' => $repair->id]))
            ->assertOk()
            ->assertSee('กำลังดำเนินการ')
            ->assertSee('เสร็จสิ้น')
            ->assertDontSee('>in_progress<', false)
            ->assertDontSee('>closed<', false);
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
