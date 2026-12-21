<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_detail_renders_store_gallery_and_quantity_controls(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'AMD Ryzen 5 7600',
            'sku' => 'AMD-7600',
            'category' => 'cpu',
            'price' => 8000,
            'stock' => 3,
            'details' => 'CPU 6 cores',
        ]);

        $this->actingAs($customer)
            ->get(route('products.item', ['id' => $product->id]))
            ->assertOk()
            ->assertSee('product-detail-page', false)
            ->assertSee('product-gallery', false)
            ->assertSee('name="quantity"', false)
            ->assertSee('ซื้อเลย')
            ->assertSee('AMD Ryzen 5 7600');
    }

    public function test_cart_accepts_quantity_and_calculates_total(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'AMD Ryzen 5 7600',
            'sku' => 'AMD-7600',
            'category' => 'cpu',
            'price' => 8000,
            'stock' => 3,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.add.product'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect();

        $items = session('cart.items');
        $this->assertCount(1, $items);
        $this->assertSame(2, $items[0]['quantity']);
        $this->assertSame(16000.0, (float) $items[0]['total']);
        $this->assertCount(2, $items[0]['components']);
    }

    public function test_wishlist_and_compare_actions_store_selected_products(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'AMD Ryzen 5 7600',
            'sku' => 'AMD-7600',
            'category' => 'cpu',
            'price' => 8000,
            'stock' => 3,
        ]);

        $this->actingAs($customer)
            ->post(route('products.wishlist', ['id' => $product->id]))
            ->assertRedirect()
            ->assertSessionHas('wishlist.product_ids', [(string) $product->id]);

        $this->actingAs($customer)
            ->post(route('products.compare', ['id' => $product->id]))
            ->assertRedirect()
            ->assertSessionHas('compare.product_ids', [(string) $product->id]);

        $this->actingAs($customer)
            ->get(route('products.item', ['id' => $product->id]))
            ->assertOk()
            ->assertSee('ในรายการโปรด')
            ->assertSee('ในรายการเปรียบเทียบ');
    }

    public function test_cart_and_order_detail_render_promptpay_qr(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'AMD Ryzen 5 7600',
            'sku' => 'AMD-7600',
            'category' => 'cpu',
            'price' => 8000,
            'stock' => 3,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.add.product'), [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertRedirect();

        $this->actingAs($customer)
            ->get(route('cart'))
            ->assertOk()
            ->assertSee('payment-qr-panel', false)
            ->assertSee('data:image/svg+xml;base64,', false)
            ->assertSee('8,000.00');

        $order = \App\Models\Order::create([
            'user_id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone ?? null,
            'items' => session('cart.items', []),
            'total' => 8000,
            'status' => 'new',
        ]);

        $this->actingAs($customer)
            ->get(route('orders.show', ['id' => $order->id]))
            ->assertOk()
            ->assertSee('สแกนชำระเงิน PromptPay')
            ->assertSee('8,000.00')
            ->assertSee('0649398847');
    }

    public function test_cart_rejects_quantity_above_stock(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'name' => 'Low stock CPU',
            'category' => 'cpu',
            'price' => 5000,
            'stock' => 1,
        ]);

        $this->actingAs($customer)
            ->from(route('products.item', ['id' => $product->id]))
            ->post(route('cart.add.product'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('products.item', ['id' => $product->id]))
            ->assertSessionHas('status', 'จำนวนที่เลือกเกินสินค้าคงเหลือ');
    }
}
