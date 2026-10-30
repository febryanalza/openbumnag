<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Catalog;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Whitebox Test untuk Model Order
 * Fokus: Order creation, relationships, status handling, order number generation
 */
class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $catalog;
    protected $umkm;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->umkm = Umkm::factory()->create();
        $this->catalog = Catalog::factory()->for($this->umkm)->create();
    }

    /**
     * Test: Order dapat dibuat dengan atribut yang valid
     * Path: Order creation dengan relationship
     */
    public function test_order_can_be_created_with_valid_attributes()
    {
        $data = [
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $this->user->id,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Merdeka No. 123',
            'customer_city' => 'Padang',
            'customer_postal_code' => '25000',
            'subtotal' => 150000,
            'tax' => 15000,
            'shipping_cost' => 10000,
            'discount_amount' => 5000,
            'total_amount' => 170000,
            'status' => 'pending',
            'payment_method' => 'midtrans',
        ];

        $order = Order::create($data);

        $this->assertDatabaseHas('orders', [
            'order_number' => $data['order_number'],
            'customer_email' => 'john@example.com',
        ]);

        $this->assertInstanceOf(Order::class, $order);
    }

    /**
     * Test: Order number di-generate unik
     * Path: generateOrderNumber static method
     */
    public function test_order_number_is_generated_uniquely()
    {
        $orderNum1 = Order::generateOrderNumber();
        $orderNum2 = Order::generateOrderNumber();

        $this->assertNotEquals($orderNum1, $orderNum2);
        $this->assertStringStartsWith('ORD-', $orderNum1);
        $this->assertStringStartsWith('ORD-', $orderNum2);
    }

    /**
     * Test: Order dapat memiliki multiple OrderItems
     * Path: HasMany relationship
     */
    public function test_order_has_many_order_items()
    {
        $order = Order::factory()->for($this->user)->create();

        OrderItem::factory(3)->for($order)->for($this->catalog)->create();

        $this->assertEquals(3, $order->items()->count());
        $this->assertInstanceOf(OrderItem::class, $order->items()->first());
    }

    /**
     * Test: Order related dengan User
     * Path: belongsTo relationship
     */
    public function test_order_belongs_to_user()
    {
        $order = Order::factory()->for($this->user)->create();

        $this->assertInstanceOf(User::class, $order->user);
        $this->assertEquals($this->user->id, $order->user->id);
    }

    /**
     * Test: Casts tipe data untuk payment_details (json) dan paid_at (datetime)
     * Path: $casts property
     */
    public function test_order_casts_data_types_correctly()
    {
        $paymentDetails = [
            'transaction_id' => '12345',
            'payment_method' => 'cc',
            'bank' => 'BCA',
        ];

        $order = Order::factory()->for($this->user)->create([
            'payment_details' => json_encode($paymentDetails),
            'paid_at' => now(),
        ]);

        $order->refresh();

        $this->assertIsArray($order->payment_details);
        $this->assertEquals('12345', $order->payment_details['transaction_id']);
        $this->assertInstanceOf(\Carbon\Carbon::class, $order->paid_at);
    }

    /**
     * Test: Status badge accessor
     * Path: getStatusBadgeAttribute accessor
     */
    public function test_order_status_badge_accessor_returns_correct_values()
    {
        $order = Order::factory()->for($this->user)->create(['status' => 'paid']);

        $badge = $order->status_badge;

        $this->assertIsArray($badge);
        $this->assertArrayHasKey('label', $badge);
        $this->assertArrayHasKey('color', $badge);
    }

    /**
     * Test: Kalkulasi total order
     * Path: Order amount calculations
     */
    public function test_order_total_calculation_is_correct()
    {
        $order = Order::factory()->for($this->user)->create([
            'subtotal' => 150000,
            'tax' => 15000,
            'shipping_cost' => 10000,
            'discount_amount' => 5000,
        ]);

        $expectedTotal = 150000 + 15000 + 10000 - 5000;
        $this->assertEquals($expectedTotal, $order->total_amount);
    }

    /**
     * Test: Order dengan status 'pending'
     * Path: Order status validation
     */
    public function test_order_can_be_created_with_pending_status()
    {
        $order = Order::factory()->for($this->user)->create(['status' => 'pending']);

        $this->assertEquals('pending', $order->status);
    }

    /**
     * Test: Order dapat diupdate status menjadi 'paid'
     * Path: Status transition
     */
    public function test_order_status_can_be_updated_to_paid()
    {
        $order = Order::factory()->for($this->user)->create(['status' => 'pending']);

        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $this->assertEquals('paid', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);
    }

    /**
     * Test: Order dengan multiple status transitions
     * Path: Status workflow validation
     */
    public function test_order_status_workflow()
    {
        $order = Order::factory()->for($this->user)->create(['status' => 'pending']);
        $this->assertEquals('pending', $order->status);

        $order->update(['status' => 'paid']);
        $this->assertEquals('paid', $order->fresh()->status);

        $order->update(['status' => 'success']);
        $this->assertEquals('success', $order->fresh()->status);
    }

    /**
     * Test: Order dapat memiliki transaction_id dari Midtrans
     * Path: Payment integration data
     */
    public function test_order_can_store_midtrans_transaction_id()
    {
        $order = Order::factory()->for($this->user)->create([
            'transaction_id' => 'midtrans-12345-67890',
        ]);

        $this->assertEquals('midtrans-12345-67890', $order->transaction_id);
    }

    /**
     * Test: Order dengan snap_token
     * Path: Midtrans integration
     */
    public function test_order_can_store_snap_token()
    {
        $token = 'snap-token-long-string-here';

        $order = Order::factory()->for($this->user)->create([
            'snap_token' => $token,
        ]);

        $this->assertEquals($token, $order->snap_token);
    }

    /**
     * Test: Filter order berdasarkan status
     * Path: Query scoping
     */
    public function test_orders_can_be_filtered_by_status()
    {
        Order::factory(3)->for($this->user)->create(['status' => 'pending']);
        Order::factory(2)->for($this->user)->create(['status' => 'paid']);

        $pendingOrders = Order::where('status', 'pending')->get();

        $this->assertEquals(3, $pendingOrders->count());
    }
}
