<?php

namespace Tests\Feature\Controllers;

use App\Models\Catalog;
use App\Models\BumnagProfile;
use App\Models\Order;
use App\Models\OrderItem;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Whitebox Test untuk OrderController
 * Fokus: Cart management, checkout process, order creation, payment flow
 */
class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $bumnagProfile;
    protected $catalog;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bumnagProfile = BumnagProfile::factory()->create();
        $this->catalog = Catalog::factory()
            ->for($this->bumnagProfile)
            ->create([
                'name' => 'Produk Test',
                'price' => 150000,
                'stock' => 100,
                'is_available' => true,
            ]);
    }

    /**
     * Test: Display cart page - empty cart
     * Path: OrderController::cart
     */
    public function test_cart_page_displays_empty_cart()
    {
        $response = $this->get(route('orders.cart'));

        $response->assertStatus(200);
        $response->assertViewIs('orders.cart');
        $response->assertViewHas('cartItems');
        $response->assertViewHas('total');
    }

    /**
     * Test: Add product to cart
     * Path: OrderController::addToCart
     */
    public function test_add_product_to_cart()
    {
        $response = $this->post(route('orders.add-to-cart', $this->catalog), [
            'quantity' => 2,
        ]);

        $response->assertRedirect(route('orders.cart'));
        $response->assertSessionHas('success');

        // Verify cart in session
        $cart = session('cart');
        $this->assertArrayHasKey("catalog_{$this->catalog->id}", $cart);
        $this->assertEquals(2, $cart["catalog_{$this->catalog->id}"]['quantity']);
    }

    /**
     * Test: Add to cart with quantity validation
     * Path: OrderController::addToCart - quantity handling
     */
    public function test_add_to_cart_quantity_defaults_to_one()
    {
        $response = $this->post(route('orders.add-to-cart', $this->catalog), [
            // No quantity provided
        ]);

        $cart = session('cart');
        $this->assertEquals(1, $cart["catalog_{$this->catalog->id}"]['quantity']);
    }

    /**
     * Test: Add same product multiple times increases quantity
     * Path: OrderController::addToCart - duplicate handling
     */
    public function test_add_same_product_multiple_times_increases_quantity()
    {
        // First add
        $this->post(route('orders.add-to-cart', $this->catalog), [
            'quantity' => 2,
        ]);

        // Second add
        $this->post(route('orders.add-to-cart', $this->catalog), [
            'quantity' => 3,
        ]);

        $cart = session('cart');
        $this->assertEquals(5, $cart["catalog_{$this->catalog->id}"]['quantity']);
    }

    /**
     * Test: Add to cart with redirect to checkout
     * Path: OrderController::addToCart - redirect logic
     */
    public function test_add_to_cart_with_redirect_to_checkout()
    {
        $response = $this->post(route('orders.add-to-cart', $this->catalog), [
            'quantity' => 1,
            'redirect_checkout' => true,
        ]);

        $response->assertRedirect(route('orders.checkout'));
    }

    /**
     * Test: Update cart quantity
     * Path: OrderController::updateCart
     */
    public function test_update_cart_quantity()
    {
        // Add to cart first
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'catalog_id' => $this->catalog->id,
                'product_name' => 'Test Product',
                'product_price' => 150000,
                'quantity' => 2,
                'subtotal' => 300000,
            ]
        ]);

        $response = $this->post(route('orders.update-cart'), [
            'cart_key' => "catalog_{$this->catalog->id}",
            'quantity' => 5,
        ]);

        $cart = session('cart');
        $this->assertEquals(5, $cart["catalog_{$this->catalog->id}"]['quantity']);
    }

    /**
     * Test: Update cart quantity with minimum 1
     * Path: OrderController::updateCart - quantity validation
     */
    public function test_update_cart_quantity_minimum_is_one()
    {
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'quantity' => 5,
            ]
        ]);

        $this->post(route('orders.update-cart'), [
            'cart_key' => "catalog_{$this->catalog->id}",
            'quantity' => 0,
        ]);

        $cart = session('cart');
        $this->assertEquals(1, $cart["catalog_{$this->catalog->id}"]['quantity']);
    }

    /**
     * Test: Remove product from cart
     * Path: OrderController::removeFromCart
     */
    public function test_remove_product_from_cart()
    {
        // Add to cart first
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'quantity' => 2,
            ]
        ]);

        $response = $this->post(route('orders.remove-from-cart'), [
            'cart_key' => "catalog_{$this->catalog->id}",
        ]);

        $cart = session('cart');
        $this->assertArrayNotHasKey("catalog_{$this->catalog->id}", $cart);
    }

    /**
     * Test: Cart total calculation
     * Path: OrderController::cart - total calculation
     */
    public function test_cart_total_calculation()
    {
        session()->put('cart', [
            "catalog_1" => [
                'product_price' => 100000,
                'quantity' => 2,
                'subtotal' => 200000,
            ],
            "catalog_2" => [
                'product_price' => 150000,
                'quantity' => 1,
                'subtotal' => 150000,
            ],
        ]);

        $response = $this->get(route('orders.cart'));

        $response->assertStatus(200);
        $response->assertViewHas('total', 350000);
    }

    /**
     * Test: Checkout page display
     * Path: OrderController::checkout
     */
    public function test_checkout_page_displays()
    {
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'product_name' => 'Test Product',
                'product_price' => 150000,
                'quantity' => 1,
                'subtotal' => 150000,
            ]
        ]);

        $response = $this->get(route('orders.checkout'));

        $response->assertStatus(200);
        $response->assertViewIs('orders.checkout');
    }

    /**
     * Test: Create order from checkout
     * Path: OrderController::createOrder
     */
    public function test_create_order_from_checkout()
    {
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'catalog_id' => $this->catalog->id,
                'product_name' => 'Test Product',
                'product_price' => 150000,
                'quantity' => 1,
                'subtotal' => 150000,
            ]
        ]);

        $response = $this->post(route('orders.create-order'), [
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Test No. 123',
            'customer_city' => 'Padang',
            'customer_postal_code' => '25000',
        ]);

        $this->assertDatabaseHas('orders', [
            'customer_email' => 'john@example.com',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_name' => 'Test Product',
        ]);
    }

    /**
     * Test: Create order validation - required fields
     * Path: OrderController::createOrder - validation
     */
    public function test_create_order_requires_customer_details()
    {
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'quantity' => 1,
                'subtotal' => 150000,
            ]
        ]);

        $response = $this->post(route('orders.create-order'), [
            // Missing required fields
        ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test: Create order generates unique order number
     * Path: OrderController::createOrder - order number generation
     */
    public function test_create_order_generates_unique_order_number()
    {
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'quantity' => 1,
                'subtotal' => 150000,
            ]
        ]);

        $response = $this->post(route('orders.create-order'), [
            'customer_name' => 'Customer 1',
            'customer_email' => 'cust1@example.com',
            'customer_phone' => '081111111111',
            'customer_address' => 'Address 1',
            'customer_city' => 'City 1',
            'customer_postal_code' => '12345',
        ]);

        $order1 = Order::where('customer_email', 'cust1@example.com')->first();

        // Create second order
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'quantity' => 1,
                'subtotal' => 150000,
            ]
        ]);

        $this->post(route('orders.create-order'), [
            'customer_name' => 'Customer 2',
            'customer_email' => 'cust2@example.com',
            'customer_phone' => '082222222222',
            'customer_address' => 'Address 2',
            'customer_city' => 'City 2',
            'customer_postal_code' => '54321',
        ]);

        $order2 = Order::where('customer_email', 'cust2@example.com')->first();

        $this->assertNotEquals($order1->order_number, $order2->order_number);
    }

    /**
     * Test: Order details page display
     * Path: OrderController::show
     */
    public function test_order_details_page_displays()
    {
        $order = Order::factory()->create();
        OrderItem::factory(2)->for($order)->for($this->catalog)->create();

        $response = $this->get(route('orders.show', $order));

        $response->assertStatus(200);
        $response->assertViewIs('orders.show');
        $response->assertViewHas('order');
    }

    /**
     * Test: Clear cart after order creation
     * Path: OrderController::createOrder - cart clearing
     */
    public function test_cart_is_cleared_after_order_creation()
    {
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'quantity' => 1,
                'subtotal' => 150000,
            ]
        ]);

        $this->post(route('orders.create-order'), [
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Test',
            'customer_city' => 'Padang',
            'customer_postal_code' => '25000',
        ]);

        $this->assertNull(session('cart'));
    }

    /**
     * Test: Order items relationship after creation
     * Path: Order::items relationship
     */
    public function test_order_items_are_created_correctly()
    {
        session()->put('cart', [
            "catalog_{$this->catalog->id}" => [
                'catalog_id' => $this->catalog->id,
                'product_name' => 'Test Product',
                'product_price' => 150000,
                'quantity' => 2,
                'subtotal' => 300000,
            ]
        ]);

        $this->post(route('orders.create-order'), [
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '081234567890',
            'customer_address' => 'Jl. Test',
            'customer_city' => 'Padang',
            'customer_postal_code' => '25000',
        ]);

        $order = Order::where('customer_email', 'john@example.com')->first();

        $this->assertEquals(1, $order->items()->count());
        $this->assertEquals(2, $order->items()->first()->quantity);
        $this->assertEquals(300000, $order->items()->first()->subtotal);
    }
}
