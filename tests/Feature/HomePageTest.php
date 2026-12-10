<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_the_storefront_homepage(): void
    {
        $this->get('/')
            ->assertRedirect(route('home'));
    }

    public function test_guest_sees_in_stock_products_and_login_prompts(): void
    {
        Product::create([
            'name' => 'ClickFix Test CPU',
            'sku' => 'CF-CPU-TEST',
            'category' => 'cpu',
            'price' => 5900,
            'stock' => 2,
            'details' => 'Test product details',
        ]);
        Product::create([
            'name' => 'Out of stock GPU',
            'sku' => 'CF-GPU-EMPTY',
            'category' => 'gpu',
            'price' => 12000,
            'stock' => 0,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('ClickFix Test CPU')
            ->assertDontSee('Out of stock GPU')
            ->assertSee(route('login'))
            ->assertSee('เปิดแชตผู้ช่วย')
            ->assertSee('data-endpoint="' . route('ai.chat.message') . '"', false)
            ->assertDontSee('id="home-ai-form"', false);
    }

    public function test_authenticated_customer_can_use_homepage_ai_chat(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('class="ai-chat-launcher"', false)
            ->assertSee(route('ai.chat.message'), false)
            ->assertSee('name="csrf-token"', false);
    }

    public function test_logout_returns_the_user_to_the_new_homepage(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('home'));
    }

    public function test_admin_and_technician_home_navigation_keeps_role_specific_destinations(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'))
            ->assertSee(route('admin.products'));

        $this->actingAs(User::factory()->create(['role' => 'technician']))
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('technician.dashboard'));
    }

    public function test_product_category_cards_include_rotating_local_images(): void
    {
        $categoryImageSets = config('category_images');
        $response = $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('animation-delay: 4s', false)
            ->assertSee('เครดิตภาพถ่ายและใบอนุญาต');

        $categoryCards = substr_count($response->getContent(), 'category-service-card');
        $categoryImages = substr_count($response->getContent(), 'class="category-visual-image"');

        $this->assertGreaterThan(0, $categoryCards);
        $this->assertSame($categoryCards * 2, $categoryImages);

        foreach ($categoryImageSets as $key => $imageSet) {
            if ($key === 'prebuilt') {
                continue;
            }

            foreach ($imageSet['images'] as $image) {
                $this->assertFileExists(public_path($image['path']));
                $response->assertSee(asset($image['path']));
                $response->assertSee($image['source']);
                $response->assertSee($image['license']);
            }
        }
    }
}
