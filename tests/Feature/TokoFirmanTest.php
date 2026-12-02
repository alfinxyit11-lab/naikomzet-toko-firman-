<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokoFirmanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/produk/beras-premium-pulen-5-kg')->assertStatus(200);
        $this->get('/lacak-pesanan?q=TF-20261202-001')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
    }

    public function test_customer_can_place_order_with_automatic_wholesale_price(): void
    {
        $product = Product::where('slug', 'beras-premium-pulen-5-kg')->firstOrFail();
        $initialStock = $product->stock;

        $response = $this->post('/pesanan', [
            'customer_name' => 'Warung Uji Coba',
            'customer_phone' => '081234567899',
            'delivery_method' => 'pickup',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => $product->wholesale_min_qty,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Warung Uji Coba',
            'total_amount' => $product->wholesale_price * $product->wholesale_min_qty,
        ]);

        $product->refresh();
        $this->assertSame($initialStock - $product->wholesale_min_qty, $product->stock);
    }

    public function test_admin_pages_require_auth_and_work_when_logged_in(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $admin = User::where('email', 'admin@tokofirman.id')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/produk')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/kategori')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pesanan')->assertStatus(200);
    }
}
