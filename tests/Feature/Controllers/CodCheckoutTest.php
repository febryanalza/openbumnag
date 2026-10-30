<?php

namespace Tests\Feature\Controllers;

use App\Models\Catalog;
use App\Models\Order;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $umkm;
    protected $catalog;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->umkm = Umkm::factory()->create();

        $this->catalog = Catalog::create([
            'umkm_id' => $this->umkm->id,
            'name' => 'Kopi Robusta Alami',
            'slug' => 'kopi-robusta-alami',
            'price' => 50000,
            'stock' => 20,
            'unit' => 'pack',
            'is_available' => true,
        ]);
    }

    /**
     * Test: User dapat membuat pesanan COD
     */
    public function test_user_can_place_cod_order(): void
    {
        $this->actingAs($this->user);

        // Siapkan session cart
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'catalog_id'    => $this->catalog->id,
                'product_name'  => $this->catalog->name,
                'product_price' => $this->catalog->price,
                'quantity'      => 3,
                'subtotal'      => 150000,
            ]
        ]);

        $postData = [
            'customer_name'        => 'Ahmad Dani',
            'customer_email'       => 'ahmad@example.com',
            'customer_phone'       => '081298765432',
            'customer_address'     => 'Jl. Raya Nagari No. 10',
            'customer_city'        => 'Batu Hampar',
            'customer_postal_code' => '25611',
            'payment_method'       => 'cod',
            'notes'                => 'Tolong kirim sebelum jam 3 sore',
        ];

        $response = $this->postJson(route('orders.create'), $postData);

        $response->assertStatus(200)
            ->assertJson([
                'success'        => true,
                'payment_method' => 'cod',
            ]);

        // Cek order tersimpan di DB dengan benar
        $order = Order::where('customer_email', 'ahmad@example.com')->first();
        $this->assertNotNull($order);
        $this->assertEquals('cod', $order->payment_method);
        $this->assertEquals('pending', $order->status);
        $this->assertNull($order->snap_token);
        $this->assertTrue($order->isCod());
        $this->assertFalse($order->canBePaid());

        // Cek order item tersimpan
        $this->assertEquals(1, $order->items()->count());
        $this->assertEquals(3, $order->items()->first()->quantity);

        // Cek stok produk berkurang langsung saat pesanan COD dibuat (20 - 3 = 17)
        $this->assertEquals(17, $this->catalog->fresh()->stock);

        // Cek cart di session telah dibersihkan
        $this->assertNull(session('cart'));
    }

    /**
     * Test: Halaman finish untuk COD menampilkan info COD dengan benar tanpa error Midtrans
     */
    public function test_cod_order_finish_page_renders_properly(): void
    {
        $this->withoutExceptionHandling();

        $order = Order::create([
            'order_number'         => Order::generateOrderNumber(),
            'user_id'              => $this->user->id,
            'customer_name'        => 'Siti Rahma',
            'customer_email'       => 'siti@example.com',
            'customer_phone'       => '081234567890',
            'customer_address'     => 'Jl. Durian No. 5',
            'customer_city'        => 'Padang',
            'customer_postal_code' => '25000',
            'subtotal'             => 100000,
            'tax'                  => 10000,
            'shipping_cost'        => 25000,
            'total_amount'         => 135000,
            'status'               => 'pending',
            'payment_method'       => 'cod',
        ]);

        $response = $this->get(route('orders.finish', $order->id));

        $response->assertStatus(200)
            ->assertViewIs('orders.finish')
            ->assertViewHas('order')
            ->assertSee('Pesanan COD Berhasil Dibuat')
            ->assertSee('Cash on Delivery (COD)');
    }

    /**
     * Test: Endpoint API checkStatus mengembalikan status COD tanpa memanggil Midtrans
     */
    public function test_api_check_status_returns_cod_info(): void
    {
        $order = Order::create([
            'order_number'         => Order::generateOrderNumber(),
            'user_id'              => $this->user->id,
            'customer_name'        => 'Bambang',
            'customer_email'       => 'bambang@example.com',
            'customer_phone'       => '081234567890',
            'customer_address'     => 'Jl. Melati No. 1',
            'customer_city'        => 'Padang',
            'customer_postal_code' => '25000',
            'subtotal'             => 50000,
            'tax'                  => 5000,
            'shipping_cost'        => 25000,
            'total_amount'         => 80000,
            'status'               => 'pending',
            'payment_method'       => 'cod',
        ]);

        $response = $this->postJson(route('api.payment.check-status', $order->id));

        $response->assertStatus(200)
            ->assertJson([
                'success'        => true,
                'payment_method' => 'cod',
                'order_status'   => 'pending',
            ]);
    }

    /**
     * Test: Membatalkan pesanan COD mengembalikan stok produk (restore)
     */
    public function test_cancelling_cod_order_restores_stock(): void
    {
        $this->actingAs($this->user);

        // Set cart
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'catalog_id'    => $this->catalog->id,
                'product_name'  => $this->catalog->name,
                'product_price' => $this->catalog->price,
                'quantity'      => 4,
                'subtotal'      => 200000,
            ]
        ]);

        // Stok awal adalah 20
        $this->assertEquals(20, $this->catalog->fresh()->stock);

        // Buat pesanan COD
        $response = $this->postJson(route('orders.create'), [
            'customer_name'        => 'Rudi',
            'customer_email'       => 'rudi@example.com',
            'customer_phone'       => '081234567890',
            'customer_address'     => 'Jl. Mawar No. 3',
            'customer_city'        => 'Padang',
            'customer_postal_code' => '25000',
            'payment_method'       => 'cod',
        ]);

        $response->assertStatus(200);

        // Stok berkurang menjadi 16
        $this->assertEquals(16, $this->catalog->fresh()->stock);

        $order = Order::where('customer_email', 'rudi@example.com')->first();

        // Admin atau sistem membatalkan pesanan
        $order->updateStatus('cancelled');

        // Stok dikembalikan kembali menjadi 20
        $this->assertEquals(20, $this->catalog->fresh()->stock);
    }
}
