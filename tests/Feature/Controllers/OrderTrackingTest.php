<?php

namespace Tests\Feature\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\OrderTracking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_access_tracking_page_publicly()
    {
        $response = $this->get(route('orders.track'));
        $response->assertStatus(200);
        $response->assertSee('Lacak Pesanan');
    }

    public function test_can_search_order_by_order_number()
    {
        $order = Order::create([
            'order_number'         => 'ORD-TRACK-TEST-1',
            'customer_name'        => 'Ahmad Test',
            'customer_email'       => 'ahmad@example.com',
            'customer_phone'       => '08123456789',
            'customer_address'     => 'Jl. Test No. 12',
            'customer_city'        => 'Padang',
            'customer_postal_code' => '25000',
            'subtotal'             => 50000,
            'tax'                  => 5000,
            'shipping_cost'        => 10000,
            'total_amount'         => 65000,
            'status'               => 'paid',
            'payment_method'       => 'midtrans',
            'tracking_status'      => 'shipped',
            'courier_name'         => 'J&T Express',
            'tracking_number'      => 'JNT12345678',
        ]);

        $order->addTrackingEvent(
            status: 'shipped',
            title: 'Paket Diserahkan ke J&T Express',
            description: 'Paket telah dibawa kurir ke gudang transit Padang',
            location: 'Padang'
        );

        // Akses via detail route
        $response = $this->get(route('orders.track.detail', 'ORD-TRACK-TEST-1'));
        $response->assertStatus(200);
        $response->assertSee('ORD-TRACK-TEST-1');
        $response->assertSee('JNT12345678');
        $response->assertSee('Paket Diserahkan ke J&T Express');

        // Akses via form search POST
        $postResponse = $this->post(route('orders.track.search'), [
            'search' => 'ORD-TRACK-TEST-1',
        ]);
        $postResponse->assertRedirect(route('orders.track.detail', 'ORD-TRACK-TEST-1'));

        // Akses via resi search POST
        $resiResponse = $this->post(route('orders.track.search'), [
            'search' => 'JNT12345678',
        ]);
        $resiResponse->assertRedirect(route('orders.track.detail', 'ORD-TRACK-TEST-1'));
    }

    public function test_customer_can_confirm_order_received()
    {
        $user = User::factory()->create();

        $order = Order::create([
            'order_number'         => 'ORD-CONFIRM-01',
            'user_id'              => $user->id,
            'customer_name'        => $user->name,
            'customer_email'       => $user->email,
            'customer_phone'       => '08123456789',
            'customer_address'     => 'Jl. Ranah',
            'customer_city'        => 'Batu Hampar',
            'customer_postal_code' => '26251',
            'subtotal'             => 30000,
            'tax'                  => 3000,
            'shipping_cost'        => 5000,
            'total_amount'         => 38000,
            'status'               => 'paid',
            'payment_method'       => 'midtrans',
            'tracking_status'      => 'shipped',
            'courier_name'         => 'Kurir BUMNag',
        ]);

        $this->actingAs($user);

        $response = $this->post(route('orders.confirm-received', $order->id));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('delivered', $order->tracking_status);
        $this->assertNotNull($order->delivered_at);
    }

    public function test_admin_can_update_shipping_tracking_and_add_checkpoint()
    {
        $admin = User::factory()->create();
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super_admin']);
        $permission1 = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'order.view-any']);
        $permission2 = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'order.update-status']);
        $role->givePermissionTo([$permission1, $permission2]);
        $admin->assignRole($role);

        $order = Order::create([
            'order_number'         => 'ORD-ADMIN-TRACK-01',
            'customer_name'        => 'Pembeli Setia',
            'customer_email'       => 'pembeli@example.com',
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
            'tracking_status'      => 'processing',
        ]);

        $this->actingAs($admin);

        // Update tracking status kurir
        $response = $this->patch(route('admin.orders.update-tracking', $order), [
            'tracking_status' => 'shipped',
            'courier_name'    => 'J&T Express',
            'tracking_number' => 'JNT889900',
            'title'           => 'Paket Diserahkan ke J&T Express',
            'description'     => 'Kurir telah mengambil paket dari toko BUMNag',
            'location'        => 'Gudang BUMNag',
        ]);

        $response->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertEquals('shipped', $order->tracking_status);
        $this->assertEquals('J&T Express', $order->courier_name);
        $this->assertEquals('JNT889900', $order->tracking_number);
        $this->assertNotNull($order->shipped_at);

        // Tambah checkpoint perjalanan manual
        $eventResponse = $this->post(route('admin.orders.add-tracking-event', $order), [
            'title'       => 'Paket Tiba di Hub Transit Bukittinggi',
            'description' => 'Paket sedang disortir',
            'location'    => 'Hub Bukittinggi',
        ]);

        $eventResponse->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('order_trackings', [
            'order_id' => $order->id,
            'title'    => 'Paket Tiba di Hub Transit Bukittinggi',
            'location' => 'Hub Bukittinggi',
        ]);
    }

    public function test_authenticated_user_sees_active_order_automatically_without_typing()
    {
        $user = User::factory()->create();

        $order = Order::create([
            'order_number'         => 'ORD-AUTO-TRACK-01',
            'user_id'              => $user->id,
            'customer_name'        => $user->name,
            'customer_email'       => $user->email,
            'customer_phone'       => '08123456789',
            'customer_address'     => 'Jl. Ranah Minang',
            'customer_city'        => 'Batu Hampar',
            'customer_postal_code' => '26251',
            'subtotal'             => 50000,
            'tax'                  => 5000,
            'shipping_cost'        => 10000,
            'total_amount'         => 65000,
            'status'               => 'paid',
            'payment_method'       => 'midtrans',
            'tracking_status'      => 'shipped',
            'courier_name'         => 'J&T Express',
            'tracking_number'      => 'JNT-AUTO-999',
        ]);

        $order->addTrackingEvent(
            status: 'shipped',
            title: 'Pesanan Telah Dikirim Kurir J&T',
            description: 'Kurir sedang dalam perjalanan',
            location: 'Padang'
        );

        $this->actingAs($user);

        // Langsung akses halaman /order/track tanpa parameter apapun
        $response = $this->get(route('orders.track'));
        $response->assertStatus(200);

        // Memastikan langsung muncul data pesanan & resi tanpa harus ketik nomor pesanan
        $response->assertSee('ORD-AUTO-TRACK-01');
        $response->assertSee('JNT-AUTO-999');
        $response->assertSee('Pesanan Telah Dikirim Kurir J&T');
        $response->assertSee('Pesanan Akun Anda');
    }
}
