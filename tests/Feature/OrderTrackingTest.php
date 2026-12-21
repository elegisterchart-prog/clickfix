<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_sees_order_status_timeline(): void
    {
        $customer = User::factory()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'items' => [],
            'total' => 8000,
            'status' => 'awaiting_test',
        ]);
        $order->statusUpdates()->create([
            'status' => 'new',
            'label' => 'รอชำระเงิน',
            'note' => 'สร้างคำสั่งซื้อ',
            'updated_by' => $customer->id,
        ]);
        $order->statusUpdates()->create([
            'status' => 'awaiting_test',
            'label' => 'กำลังทดสอบ/ตรวจสอบ',
            'note' => 'ช่างกำลังทดสอบสินค้า',
            'updated_by' => $customer->id,
        ]);

        $this->actingAs($customer)
            ->get(route('orders.show', ['id' => $order->id]))
            ->assertOk()
            ->assertSee('ติดตามสถานะคำสั่งซื้อ')
            ->assertSee('กำลังทดสอบ/ตรวจสอบ')
            ->assertSee('ช่างกำลังทดสอบสินค้า')
            ->assertSee('จัดส่งแล้ว');
    }

    public function test_admin_can_update_order_status_and_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'items' => [],
            'total' => 5000,
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.status', ['id' => $order->id]), [
                'status' => 'dispatched',
                'note' => 'จัดส่งเลขพัสดุ TH123456',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('dispatched', $order->status);
        $this->assertSame('จัดส่งแล้ว', $order->status_label);
        $this->assertDatabaseHas('order_status_updates', [
            'order_id' => $order->id,
            'status' => 'dispatched',
            'label' => 'จัดส่งแล้ว',
            'note' => 'จัดส่งเลขพัสดุ TH123456',
            'updated_by' => $admin->id,
        ]);
    }

    public function test_customer_status_label_is_shown_in_order_list(): void
    {
        $customer = User::factory()->create();
        Order::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'items' => [],
            'total' => 3000,
            'status' => 'completed',
        ]);

        $this->actingAs($customer)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee('สำเร็จ');
    }
}
