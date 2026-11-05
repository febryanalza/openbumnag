<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_status')->default('menunggu konfirmasi')->index()->after('status');
            $table->string('shipping_courier')->nullable()->after('tracking_status');
            $table->string('tracking_number')->nullable()->after('shipping_courier');
            $table->text('tracking_notes')->nullable()->after('tracking_number');
            $table->json('status_history')->nullable()->after('tracking_notes');
            $table->timestamp('confirmed_at')->nullable()->after('paid_at');
            $table->timestamp('prepared_at')->nullable()->after('confirmed_at');
            $table->timestamp('shipped_at')->nullable()->after('prepared_at');
            $table->timestamp('completed_at')->nullable()->after('shipped_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'tracking_status',
                'shipping_courier',
                'tracking_number',
                'tracking_notes',
                'status_history',
                'confirmed_at',
                'prepared_at',
                'shipped_at',
                'completed_at',
            ]);
        });
    }
};
