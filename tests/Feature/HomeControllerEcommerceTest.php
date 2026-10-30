<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerEcommerceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_ecommerce_storefront_and_filters()
    {
        $umkm = Umkm::factory()->create(['name' => 'Kopi Nagari', 'is_active' => true]);

        $catalog1 = Catalog::create([
            'umkm_id'      => $umkm->id,
            'name'         => 'Kopi Robusta Asli',
            'slug'         => 'kopi-robusta-asli',
            'category'     => 'Minuman',
            'price'        => 45000,
            'stock'        => 20,
            'unit'         => 'pack',
            'is_available' => true,
            'is_featured'  => true,
        ]);

        $catalog2 = Catalog::create([
            'umkm_id'      => $umkm->id,
            'name'         => 'Keripik Sanjai Balado',
            'slug'         => 'keripik-sanjai-balado',
            'category'     => 'Kuliner',
            'price'        => 25000,
            'stock'        => 15,
            'unit'         => 'bungkus',
            'is_available' => true,
            'is_featured'  => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Kadai Belanja Nagari');
        $response->assertSee('Kopi Robusta Asli');
        $response->assertSee('Keripik Sanjai Balado');
        $response->assertSee('Beli');
        $response->assertSee(route('catalogs.show', $catalog1->slug));
        $response->assertSee(route('catalogs.show', $catalog2->slug));
    }

    public function test_can_direct_checkout_from_product_card()
    {
        $user = User::factory()->create();
        $umkm = Umkm::factory()->create(['name' => 'Kopi Nagari', 'is_active' => true]);

        $catalog = Catalog::create([
            'umkm_id'      => $umkm->id,
            'name'         => 'Kopi Robusta Super',
            'slug'         => 'kopi-robusta-super',
            'category'     => 'Minuman',
            'price'        => 50000,
            'stock'        => 10,
            'unit'         => 'pack',
            'is_available' => true,
        ]);

        $this->actingAs($user);

        // Klik tombol "Beli Langsung" dari home yang mengirim redirect_checkout = 1
        $response = $this->post(route('orders.add-to-cart', $catalog->id), [
            'quantity'          => 1,
            'redirect_checkout' => 1,
        ]);

        $response->assertRedirect(route('orders.checkout'));
        $this->assertNotEmpty(session('cart'));
    }

    public function test_home_page_displays_active_order_card_for_authenticated_user()
    {
        $user = User::factory()->create();

        $order = \App\Models\Order::create([
            'order_number'         => 'ORD-HOME-TRACK-01',
            'user_id'              => $user->id,
            'customer_name'        => $user->name,
            'customer_email'       => $user->email,
            'customer_phone'       => '08123456789',
            'customer_address'     => 'Jl. Nagari Batu Hampar',
            'customer_city'        => 'Limapuluh Kota',
            'customer_postal_code' => '26251',
            'subtotal'             => 40000,
            'tax'                  => 4000,
            'shipping_cost'        => 6000,
            'total_amount'         => 50000,
            'status'               => 'paid',
            'payment_method'       => 'midtrans',
            'tracking_status'      => 'shipped',
            'courier_name'         => 'Kurir Nagari',
            'tracking_number'      => 'KNR-998877',
        ]);

        $order->addTrackingEvent(
            status: 'shipped',
            title: 'Paket Sedang Diantar Kurir Nagari',
            description: 'Kurir menuju alamat pengantaran',
            location: 'Batu Hampar'
        );

        $this->actingAs($user);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Status Pesanan Anda');
        $response->assertSee('ORD-HOME-TRACK-01');
        $response->assertSee('Paket Sedang Diantar Kurir Nagari');
        $response->assertSee('Lacak Status Paket');
        $response->assertSee(route('orders.track.detail', 'ORD-HOME-TRACK-01'));
    }
}

