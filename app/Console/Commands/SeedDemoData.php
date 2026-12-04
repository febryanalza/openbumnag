<?php

namespace App\Console\Commands;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promotion;
use App\Models\Report;
use App\Models\Review;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Umkm;
use Database\Seeders\MarketplaceDemoSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SeedDemoData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:seed-demo
                            {--fresh : Bersihkan data konten lama terlebih dahulu sebelum mengisi data dummy}
                            {--force : Jalankan tanpa konfirmasi interaktif}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengisi data dummy lengkap Marketplace Nagari untuk memperagakan seluruh fitur website';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if ($this->option('fresh')) {
            if (!$this->option('force') && !$this->confirm('Opsi --fresh akan menghapus data konten lama (UMKM, produk, pesanan, berita, laporan, promo, galeri, ulasan, kontak, tim, pengaturan). Lanjutkan?')) {
                $this->warn('Proses dibatalkan.');
                return Command::SUCCESS;
            }

            $this->info('Membersihkan data konten lama...');
            $this->truncateContentTables();
        }

        $this->info('Menjalankan MarketplaceDemoSeeder...');

        $seeder = new MarketplaceDemoSeeder();
        $seeder->setContainer($this->laravel);
        $seeder->setCommand($this);
        $seeder->run();

        $this->newLine();
        $this->info('✓ Data dummy Marketplace Nagari berhasil dimasukkan!');
        $this->newLine();

        // Tampilkan ringkasan data
        $summaryRows = [];
        foreach (MarketplaceDemoSeeder::$summary as $label => $count) {
            $summaryRows[] = [$label, $count];
        }
        $this->table(['Modul / Data', 'Jumlah'], $summaryRows);

        // Tampilkan akun demo
        $this->newLine();
        $this->info('Akun Demo untuk Pengujian Semua Role:');
        $this->table(
            ['Role', 'Nama', 'Email', 'Password'],
            MarketplaceDemoSeeder::$demoAccounts
        );

        // Tampilkan nomor pesanan demo
        $this->newLine();
        $this->info('Nomor Pesanan Demo (untuk uji /lacak-pesanan & Seller Portal):');
        $this->table(
            ['Order Number', 'Pembayaran', 'Status Tracking', 'Total'],
            MarketplaceDemoSeeder::$demoOrders
        );

        return Command::SUCCESS;
    }

    /**
     * Kosongkan tabel konten sebelum re-seed jika menggunakan --fresh.
     */
    protected function truncateContentTables(): void
    {
        Schema::disableForeignKeyConstraints();

        $models = [
            OrderItem::class,
            Order::class,
            Review::class,
            Catalog::class,
            Umkm::class,
            Promotion::class,
            News::class,
            Report::class,
            Gallery::class,
            TeamMember::class,
            Contact::class,
            Category::class,
            Setting::class,
        ];

        foreach ($models as $model) {
            DB::table((new $model())->getTable())->truncate();
        }

        Schema::enableForeignKeyConstraints();
    }
}
