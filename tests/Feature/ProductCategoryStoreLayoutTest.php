<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCategoryStoreLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cpu_category_renders_store_layout_filters_and_search(): void
    {
        $customer = User::factory()->create();

        Product::create([
            'name' => 'AMD Ryzen 5 7600',
            'category' => 'cpu',
            'price' => 7000,
            'stock' => 5,
        ]);
        Product::create([
            'name' => 'Intel Core i5-14600',
            'category' => 'cpu',
            'price' => 9000,
            'stock' => 0,
        ]);

        $this->actingAs($customer)
            ->get(route('products.category', [
                'section' => 'cpu',
                'brands' => ['AMD'],
                'in_stock' => '1',
                'sort' => 'price_low',
            ]))
            ->assertOk()
            ->assertSee('store-category-layout', false)
            ->assertSee('store-grid', false)
            ->assertSee('AMD Ryzen 5 7600')
            ->assertDontSee('Intel Core i5-14600');
    }

    public function test_category_layout_supports_text_search_and_price_range(): void
    {
        $customer = User::factory()->create();

        Product::create([
            'name' => 'AMD Ryzen 7 7800X3D',
            'category' => 'cpu',
            'price' => 14500,
            'stock' => 3,
        ]);
        Product::create([
            'name' => 'Intel Core i3-14100',
            'category' => 'cpu',
            'price' => 4200,
            'stock' => 4,
        ]);

        $this->actingAs($customer)
            ->get(route('products.category', [
                'section' => 'cpu',
                'search' => 'Ryzen',
                'min_price' => 10000,
                'max_price' => 15000,
            ]))
            ->assertOk()
            ->assertSee('AMD Ryzen 7 7800X3D')
            ->assertDontSee('Intel Core i3-14100');
    }
}
