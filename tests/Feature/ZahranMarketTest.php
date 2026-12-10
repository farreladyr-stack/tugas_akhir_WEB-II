<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ZahranMarketTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        $category = Category::create([
            'name' => 'Kuliner Lampung',
            'slug' => 'kuliner-lampung',
            'description' => 'Camilan khas Lampung',
            'icon' => 'bi-basket2-fill',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Keripik Pisang Cokelat',
            'slug' => 'keripik-pisang-cokelat',
            'description' => 'Keripik pisang renyah khas Bandar Lampung.',
            'price' => 25000,
            'stock' => 20,
            'is_featured' => true,
        ]);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('@zahranmarket')
            ->assertSee($product->name);

        $this->get(route('products.index'))
            ->assertStatus(200)
            ->assertSee($product->name);

        $this->get(route('products.show', $product->slug))
            ->assertStatus(200)
            ->assertSee($product->name)
            ->assertSee('Hubungi Penjual via WhatsApp');

        $this->get(route('categories.index'))
            ->assertStatus(200)
            ->assertSee($category->name);

        $this->get(route('categories.show', $category->slug))
            ->assertStatus(200)
            ->assertSee($product->name);

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('Visi Kami');

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('zahran_nibras_niri_azmi@teknokrat.ac.id')
            ->assertSee('081272456943');
    }

    public function test_contact_form_validation_and_submission(): void
    {
        $this->post(route('contact.send'), [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->post(route('contact.send'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Tanya Produk UMKM',
            'message' => 'Halo, saya ingin memesan keripik pisang dalam jumlah banyak.',
        ])->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'budi@example.com',
        ]);
    }

    public function test_admin_authentication_and_crud_workflows(): void
    {
        Storage::fake('public');

        // Guest redirected to login
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@zahranmarket.id',
            'password' => Hash::make('password123'),
        ]);

        // Login
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@zahranmarket.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertStatus(200);

        // Create Category
        $this->post(route('admin.categories.store'), [
            'name' => 'Kopi Nusantara',
            'description' => 'Kopi pilihan dari UMKM.',
            'icon' => 'bi-cup-hot-fill',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'kopi-nusantara')->firstOrFail();

        // Create Product with image upload
        $image1 = UploadedFile::fake()->image('kopi.jpg', 600, 400);
        $this->post(route('admin.products.store'), [
            'name' => 'Kopi Robusta Lampung',
            'category_id' => $category->id,
            'price' => 45000,
            'stock' => 15,
            'description' => 'Kopi robusta sangrai segar.',
            'image' => $image1,
            'is_featured' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'kopi-robusta-lampung')->firstOrFail();
        $oldImagePath = $product->image;
        Storage::disk('public')->assertExists($oldImagePath);

        // Update Product with new image (old image deleted)
        $image2 = UploadedFile::fake()->image('kopi-baru.png', 600, 400);
        $this->put(route('admin.products.update', $product), [
            'name' => 'Kopi Robusta Lampung Spesial',
            'category_id' => $category->id,
            'price' => 50000,
            'stock' => 25,
            'description' => 'Kopi robusta sangrai segar edisi spesial.',
            'image' => $image2,
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($product->image);

        // Delete Product (image deleted)
        $currentImage = $product->image;
        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        Storage::disk('public')->assertMissing($currentImage);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        // Logout
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
    }
}
