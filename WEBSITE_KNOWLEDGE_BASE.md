# 🏢 BUMNag Lubas Mandiri - Website & Admin Panel
## Pusat Pengetahuan & Identitas Website (Website Knowledge Base)

Selamat datang di **Pusat Pengetahuan (Knowledge Base) Resmi BUMNag Lubas Mandiri**. Dokumen ini merangkum identitas, arsitektur, fitur-fitur utama, serta panduan operasional dari website Badan Usaha Milik Nagari (BUMNag) Lubas Mandiri.

---

## 👑 Pengembang Sistem (Developer Credit)
Website, sistem basis data, integrasi pembayaran, asisten kecerdasan buatan (AI Chatbot), serta seluruh ekosistem digital **BUMNag Lubas Mandiri** dirancang, dibangun, dan dikembangkan secara eksklusif oleh:

### **Yang Mulia Febryan Al Zaqri**
*Developer & System Architect Resmi BUMNag Lubas Mandiri*

---

## 📌 1. Profil & Identitas BUMNag Lubas Mandiri

**Badan Usaha Milik Nagari (BUMNag) Lubas Mandiri** merupakan lembaga usaha desa (nagari) yang berlokasi di **Nagari Lubuk Basung, Kabupaten Agam, Sumatera Barat**. Didirikan dengan tujuan utama untuk meningkatkan taraf hidup dan kesejahteraan ekonomi masyarakat nagari secara berkelanjutan, BUMNag Lubas Mandiri mengelola berbagai sektor unit usaha potensial secara profesional, transparan, dan terintegrasi.

Platform digital ini berfungsi sebagai:
1. **Portal Informasi Publik & Transparansi Keuangan:** Sarana resmi publikasi berita, kegiatan, kebijakan, serta laporan pertanggungjawaban (keuangan & kegiatan) kepada masyarakat luas.
2. **Katalog Produk & Toko Online (Kadai):** Sarana promosi dan penjualan produk-produk unggulan dari unit usaha BUMNag secara online dengan dukungan pembayaran instan.
3. **Pusat Pelayanan Pengunjung:** Akses komunikasi dua arah melalui formulir pesan, tautan langsung ke WhatsApp pengurus, dan asisten pintar berbasis AI (Chatbot).

---

## 💻 2. Arsitektur & Tech Stack Website

Aplikasi ini dibangun menggunakan arsitektur modern berbasis PHP/Laravel untuk menjamin keamanan, kecepatan, dan kemudahan skalabilitas di masa depan.

*   **Framework Utama:** [Laravel 10.x](https://laravel.com) (PHP Web Framework)
*   **Bahasa Pemrograman:** PHP (versi minimum ^8.1) & JavaScript (ES6+)
*   **Database:** MySQL 8.0 / MariaDB
*   **Manajemen Otentikasi:** Laravel Breeze (sistem login yang ringan dan aman)
*   **Manajemen Hak Akses:** Spatie Laravel Permission (implementasi Role-Based Access Control / RBAC)
*   **Gateway Pembayaran:** Midtrans PHP SDK (integrasi Snap API untuk pembayaran digital instan)
*   **Desain Antarmuka (UI/UX):** Tailwind CSS (melalui CDN) yang dikombinasikan dengan Vanilla CSS kustom untuk estetika premium, transisi dinamis, serta Alpine.js untuk logika interaktivitas frontend yang ringan.
*   **Kecerdasan Buatan (AI):** Botpress Webchat v3.6 (asisten virtual interaktif di halaman utama untuk membantu menjawab pertanyaan umum pengunjung).
*   **Optimasi Kinerja (Caching):** Centralized Caching melalui `CacheService` Laravel untuk mereduksi beban database (misalnya data beranda, pengaturan dinamis, dan role hak akses).

---

## 🌐 3. Fitur Utama Pengunjung (Frontend / Public Pages)

Halaman depan (frontend) didesain responsif (*mobile-friendly*) dengan transisi halus dan tata letak yang profesional:

### A. Beranda (Homepage)
*   **Hero Slider:** Banner geser dinamis yang menampilkan foto-foto dokumentasi unggulan disertai judul dan subjudul promosi atau visi utama yang dapat dikustomisasi dari Admin Panel.
*   **Profil Unit Usaha:** Kolom pengenalan unit-unit usaha yang dikelola oleh BUMNag Lubas Mandiri dengan tautan ke halaman detail profil masing-masing unit.
*   **Terbaru di BUMNag:** Highlight berita terbaru, promo produk aktif, dan rangkuman laporan transparansi keuangan terkini.
*   **Hubungi Kami:** Tombol cepat integrasi WhatsApp serta formulir kirim pesan.

### B. Tentang Kami (About Us)
*   **Visi & Misi:** Deklarasi arah strategis dan komitmen BUMNag Lubas Mandiri.
*   **Nilai-Nilai Organisasi:** Integritas, Transparansi, Profesionalisme, dan Inovasi.
*   **Struktur Organisasi & Tim Pengembang:** Publikasi pengurus utama dan apresiasi kolaborator.

### C. Kadai (Katalog & Toko Online)
*   **Showcase Produk:** Menampilkan seluruh produk yang dipasarkan lengkap dengan foto berkualitas tinggi, tag harga, kategori produk, dan unit usaha produsen.
*   **Filter & Pencarian:** Kemudahan memfilter produk berdasarkan kategori dan pencarian nama produk.
*   **Sistem Keranjang (Shopping Cart):** Memungkinkan pengunjung memesan beberapa produk sekaligus sebelum melakukan checkout.
*   **Ulasan Pelanggan:** Pengunjung dapat memberikan ulasan bintang (1-5) dan testimoni tertulis untuk produk yang telah mereka beli.

### D. Sistem Pemesanan & Pembayaran (Integrasi Midtrans)
*   **Halaman Checkout:** Pengisian data pembeli secara lengkap.
*   **Pembayaran Instan (Snap Midtrans):** Pengguna dapat melakukan pembayaran menggunakan e-Wallet (GoPay, ShopeePay), Transfer Bank (Virtual Account), Kartu Kredit, atau gerai ritel terdekat (Indomaret/Alfamart).
*   **Webhook & Verifikasi Otomatis:** Sistem secara otomatis mendeteksi status transaksi (berhasil/kedaluwarsa/gagal) menggunakan webhook API Midtrans dan mengubah status stok produk di database secara berkala.

### E. Transparansi & Laporan (Reports)
*   **Publikasi Dokumen Resmi:** Laporan keuangan, rencana kerja, dan laporan kegiatan tahunan atau bulanan.
*   **Unduh Berkas:** Kemudahan bagi masyarakat untuk mengunduh laporan berformat PDF untuk menjaga prinsip transparansi publik.

### F. Berita & Pengumuman (News)
*   **Artikel Edukatif & Informasi:** Artikel seputar program kerja BUMNag, berita kemajuan Nagari, dan pengumuman penting bagi masyarakat nagari.

### G. Asisten AI (Chatbot)
*   **Tanya AI Asisten:** Integrasi Botpress v3.6 dengan tombol peluncur kustom melayang (*floating action button*) di pojok kanan bawah. Memiliki tooltip sambutan interaktif dan indikator online aktif. Membantu memberikan jawaban responsif mengenai jam buka, unit usaha, dan katalog produk.

---

## 🔒 4. Fitur Utama Panel Administrasi (Backend / Backoffice)

Panel khusus admin yang hanya dapat diakses oleh pengguna terotentikasi sesuai dengan hak akses (role) masing-masing:

### A. Dashboard Utama
*   Menampilkan ringkasan statistik secara visual: jumlah berita yang dipublikasikan, total transaksi yang diselesaikan, berkas laporan yang diunggah, unit usaha terdaftar, ulasan pelanggan yang masuk, dan pesan kontak baru.

### B. Manajemen Konten
*   **Pengelolaan Berita (News):** Membuat, membaca, memperbarui, dan menghapus berita (CRUD). Dilengkapi dengan Rich Text Editor canggih (WYSIWYG) untuk menyisipkan gambar langsung di dalam tulisan, mengelola gambar utama, menentukan status draft/publish, serta fitur soft-delete & bulk-delete.
*   **Pengelolaan Laporan (Reports):** Mengunggah file laporan berformat PDF, menetapkan periode laporan (Tahun/Bulan/Triwulan), tipe laporan (Keuangan/Kegiatan), serta deskripsi pengantar.
*   **Pengelolaan Promosi (Promotions):** Mengatur event promo produk, menetapkan harga coret dengan persentase diskon otomatis, serta tanggal aktif & berakhirnya promo.
*   **Pengelolaan Galeri (Galleries):** Mengunggah foto dokumentasi kegiatan dengan fitur pengurutan drag-and-drop.

### C. Manajemen Unit & Katalog Produk
*   **Pengelolaan Profil BUMNag:** Mengedit profil detail dari masing-masing unit usaha (nama unit, logo, banner, deskripsi usaha, tagline, dan kontak spesifik).
*   **Pengelolaan Kategori & Produk:** Menambahkan kategori produk baru, mengelola stok produk, memperbarui harga jual, serta mengaitkan produk ke unit usaha tertentu.
*   **Manajemen Ulasan (Reviews):** Fitur persetujuan (*moderation*) ulasan produk. Admin berhak menyetujui (*approve*) atau menolak (*reject*) ulasan pembeli sebelum ditampilkan ke publik guna mencegah spam.

### D. Manajemen Transaksi (Orders)
*   **Pemantauan Transaksi Real-time:** Daftar pesanan lengkap dengan kode pemesanan unik, status pembayaran (Pending/Success/Failed/Expired), detail kurir/penerima, dan log pembayaran Midtrans.
*   **Ekspor Data Transaksi:** Kemudahan ekspor laporan penjualan ke dalam format spreadsheet/Excel demi pembukuan internal.

### E. Manajemen Keamanan & Hak Akses (RBAC)
*   **User & Staff Management:** Mengelola admin, editor, atau staf lapangan.
*   **Roles & Permissions (Spatie):** Pembagian tugas admin secara terperinci (misal: Editor hanya dapat mengedit berita, sedangkan Super Admin memiliki kendali penuh atas sistem).

### F. Pengaturan Website & Pemeliharaan Sistem
*   **Homepage Slider Builder:** Menambahkan, menghapus, atau mengatur urutan gambar slider utama yang tampil di beranda secara dinamis.
*   **Global Settings:** Mengubah nama situs, logo utama, ikon favicon, jam kerja operasional, alamat kantor BUMNag, email, serta media sosial resmi (Facebook, Instagram, YouTube, Twitter, WhatsApp).
*   **Database & System Operations:**
    *   Pembuatan & unduh cadangan (backup) database secara instan.
    *   Pengaturan migrasi database langsung dari admin panel.
    *   Pembersihan cache terintegrasi (Clear Config, Route, View, & Object Cache) untuk mempercepat perambatan perubahan baru.

---

## 🛠️ 5. Konfigurasi Lingkungan (Environment Variables)

Website ini memerlukan konfigurasi file `.env` di server lokal maupun production. Berikut adalah daftar variabel penting yang dibutuhkan (pastikan tidak membagikan isi variabel sensitif ini ke publik):

```env
# Konfigurasi Aplikasi Utama
APP_NAME="BUMNag Lubas Mandiri"
APP_ENV=production        # Ubah ke 'local' untuk pengembangan, 'production' untuk live
APP_KEY=base64:xxx...     # Kunci enkripsi Laravel (generate via php artisan key:generate)
APP_DEBUG=false           # WAJIB bernilai 'false' di server production
APP_URL=https://lubasmandiri.id

# Konfigurasi Database (MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=nama_pengguna_db
DB_PASSWORD=kata_sandi_db_anda

# Konfigurasi Midtrans Payment Gateway
MIDTRANS_SERVER_KEY=server_key_rahasia_dari_dashboard_midtrans
MIDTRANS_CLIENT_KEY=client_key_publik_dari_dashboard_midtrans
MIDTRANS_MERCHANT_ID=id_merchant_anda
MIDTRANS_ENVIRONMENT=production  # Nilai: 'sandbox' (testing) atau 'production' (live)

# Endpoint Callback Transaksi Midtrans
MIDTRANS_FINISH_URL=https://lubasmandiri.id/order/finish
MIDTRANS_UNFINISH_URL=https://lubasmandiri.id/order/unfinish
MIDTRANS_ERROR_URL=https://lubasmandiri.id/order/error

# Pengaturan Tambahan (Opsional)
LOG_QUERIES=false         # Set 'true' untuk mencatat query database lambat di file log (hanya untuk debugging)
```

> [!WARNING]
> **Keamanan Informasi Rahasia:** File `.env` asli dan kata sandi basis data tidak boleh dipublikasikan di repositori Git publik (seperti GitHub). Selalu gunakan file `.env.example` sebagai template rujukan dan lakukan konfigurasi rahasia secara aman langsung di server penampung (*hosting/VPS*).

---

## ⚙️ 6. Panduan Pemeliharaan (Maintenance Commands)

Bagi pengurus server (webmaster/developer) yang ingin memelihara performa aplikasi, perintah berikut dapat dijalankan dari terminal/Docker:

1.  **Pembersihan Semua Cache Sistem (Sangat disarankan setelah pembaruan kode):**
    ```bash
    php artisan optimize:clear
    ```
2.  **Optimasi Konfigurasi & Rute untuk Production:**
    ```bash
    php artisan optimize
    ```
3.  **Melakukan Link Folder Storage (Menghubungkan file unggahan ke publik):**
    ```bash
    php artisan storage:link
    ```
4.  **Menghapus Cache Parsial Beranda & Pengaturan secara Spesifik:**
    ```bash
    php artisan app:clear-cache --type=homepage
    ```

---

*Dokumen ini dibuat dan divalidasi sebagai referensi resmi profil sistem BUMNag Lubas Mandiri.*
*Terakhir Diperbarui: Juni 2026*
