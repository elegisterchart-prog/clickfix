<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_and_view_a_product_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.products'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false)
            ->assertSee('ไม่เกิน 10 MB');

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC', true);
        $png = str_pad($png, 6 * 1024 * 1024, "\0");
        $this->post(route('admin.products.add'), [
            'name' => 'Uploaded Image CPU',
            'sku' => 'UPLOAD-IMAGE-CPU',
            'category' => 'cpu',
            'price' => 1000,
            'stock' => 2,
            'image' => UploadedFile::fake()->createWithContent('cpu.png', $png),
        ])->assertRedirect();

        $product = Product::where('sku', 'UPLOAD-IMAGE-CPU')->firstOrFail();
        $this->assertStringStartsWith('products/', $product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
        $imageUrl = Storage::disk('public')->url($product->image_path);

        $this->get(route('admin.products'))
            ->assertOk()
            ->assertSee($imageUrl)
            ->assertSee('admin-product-image', false);

        $this->get(route('products.category', ['section' => 'cpu']))
            ->assertOk()
            ->assertSee($imageUrl)
            ->assertSee('category-product-image', false);

        $this->get(route('products.item', ['id' => $product->id]))
            ->assertOk()
            ->assertSee($imageUrl)
            ->assertSee('product-detail-image', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($imageUrl)
            ->assertSee('product-art-image', false);

        $this->post(route('admin.products.remove', ['id' => $product->id]))
            ->assertRedirect();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($product->image_path);
    }

    public function test_product_image_upload_rejects_images_over_10_mb(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC', true);
        $png = str_pad($png, 10 * 1024 * 1024 + 1, "\0");
        $this->from(route('admin.products'))
            ->post(route('admin.products.add'), [
                'name' => 'Oversized Image Product',
                'category' => 'cpu',
                'image' => UploadedFile::fake()->createWithContent('image.png', $png),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('products', ['name' => 'Oversized Image Product']);
        $this->assertSame([], Storage::disk('public')->allFiles('products'));
    }

    public function test_admin_can_upload_a_3_mb_jpeg_product_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $jpeg = file_get_contents(public_path('images/categories/cpu-ryzen-9950x-front.jpg'));
        $jpeg = str_pad($jpeg, 3 * 1024 * 1024, "\0");

        $this->post(route('admin.products.add'), [
            'name' => 'Uploaded Image JPEG',
            'category' => 'cpu',
            'image' => UploadedFile::fake()->createWithContent('cpu.jpg', $jpeg),
        ])->assertRedirect();

        $product = Product::where('name', 'Uploaded Image JPEG')->firstOrFail();
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_product_image_upload_rejects_svg_files(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->from(route('admin.products'))
            ->post(route('admin.products.add'), [
                'name' => 'Invalid Image Product',
                'category' => 'cpu',
                'image' => UploadedFile::fake()->createWithContent('image.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('products', ['name' => 'Invalid Image Product']);
        $this->assertSame([], Storage::disk('public')->allFiles('products'));
    }
}
