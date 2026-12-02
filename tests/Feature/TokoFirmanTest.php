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

    public function test_public_and_login_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
    }

    public function test_pos_cashier_transaction_updates_stock_automatically(): void
    {
        $admin = User::where('email', 'admin@tokofirman.id')->firstOrFail();
        $product = Product::where('slug', 'beras-premium-pulen-5-kg')->firstOrFail();
        $initialStock = $product->stock;
        $qty = $product->wholesale_min_qty;
        $expectedTotal = $product->wholesale_price * $qty;

        $response = $this->actingAs($admin)->post('/admin/kasir', [
            'customer_name' => 'Pelanggan Kasir Uji',
            'payment_received' => $expectedTotal + 10000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Pelanggan Kasir Uji',
            'total_amount' => $expectedTotal,
            'status' => 'completed',
        ]);

        $product->refresh();
        $this->assertSame($initialStock - $qty, $product->stock);
    }

    public function test_admin_pages_require_auth_and_work_when_logged_in(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $admin = User::where('email', 'admin@tokofirman.id')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/kasir')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/produk')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/kategori')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/pesanan')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/laporan')->assertStatus(200);
    }
}
