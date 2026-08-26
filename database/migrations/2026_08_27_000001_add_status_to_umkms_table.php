<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menambahkan kolom status, rejection_reason, dan submitted_by
     * untuk mendukung alur pendaftaran UMKM oleh pengguna publik
     * dengan verifikasi dari admin.
     */
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            // Status pendaftaran UMKM
            // pending: menunggu verifikasi admin
            // active: sudah diverifikasi & aktif
            // rejected: ditolak admin
            $table->enum('status', ['pending', 'active', 'rejected'])
                ->default('active')
                ->after('is_active');

            // Alasan penolakan dari admin
            $table->text('rejection_reason')
                ->nullable()
                ->after('status');

            // User yang mendaftarkan UMKM (untuk pendaftaran via frontend)
            // Berbeda dari manager_id yang bisa diubah admin
            $table->foreignId('submitted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('rejection_reason');

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropForeign(['submitted_by']);
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'rejection_reason', 'submitted_by']);
        });
    }
};
