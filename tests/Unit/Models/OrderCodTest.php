<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use PHPUnit\Framework\TestCase;

class OrderCodTest extends TestCase
{
    /**
     * Test: isCod returns true for COD orders
     */
    public function test_is_cod_returns_true_for_cod_orders(): void
    {
        $order = new Order(['payment_method' => 'cod']);
        $this->assertTrue($order->isCod());

        $orderUppercase = new Order(['payment_method' => 'COD']);
        $this->assertTrue($orderUppercase->isCod());
    }

    /**
     * Test: isCod returns false for non-COD orders
     */
    public function test_is_cod_returns_false_for_non_cod_orders(): void
    {
        $order1 = new Order(['payment_method' => 'midtrans']);
        $this->assertFalse($order1->isCod());

        $order2 = new Order(['payment_method' => null]);
        $this->assertFalse($order2->isCod());

        $order3 = new Order(['payment_method' => 'bank_transfer']);
        $this->assertFalse($order3->isCod());
    }

    /**
     * Test: canBePaid returns false for pending COD orders
     */
    public function test_can_be_paid_returns_false_for_pending_cod_orders(): void
    {
        $order = new Order([
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        $this->assertFalse($order->canBePaid());
    }

    /**
     * Test: canBePaid returns true for pending Midtrans orders
     */
    public function test_can_be_paid_returns_true_for_pending_midtrans_orders(): void
    {
        $order = new Order([
            'status' => 'pending',
            'payment_method' => 'midtrans',
        ]);

        $this->assertTrue($order->canBePaid());
    }

    /**
     * Test: status badge displays COD label for pending COD orders
     */
    public function test_status_badge_displays_cod_for_pending_cod_orders(): void
    {
        $order = new Order([
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        $badge = $order->status_badge;
        $this->assertEquals('COD (Menunggu Pengiriman)', $badge['label']);
        $this->assertEquals('warning', $badge['color']);
    }

    /**
     * Test: status badge displays regular label for paid COD orders
     */
    public function test_status_badge_displays_paid_for_settled_cod_orders(): void
    {
        $order = new Order([
            'status' => 'paid',
            'payment_method' => 'cod',
        ]);

        $badge = $order->status_badge;
        $this->assertEquals('Dibayar', $badge['label']);
        $this->assertEquals('success', $badge['color']);
    }
}

