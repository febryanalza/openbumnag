# Panduan Lengkap Hosting Proyek OpenBUMNag di Rumahweb Menggunakan Terminal (Sampai Online & Diakses Publik)

Dokumen ini adalah **satu panduan utuh dari awal hingga akhir** untuk meng-online-kan proyek **OpenBUMNag** (Laravel 10, PHP 8.1/8.2+, MySQL, Tailwind/Vite, Intervention Image, Spatie Permission, & Midtrans) di penyedia layanan **Rumahweb** menggunakan **Terminal (SSH / cPanel Terminal)** sampai dapat diakses oleh publik menggunakan domain resmi dan HTTPS.

---

## Daftar Isi

1. [Ringkasan Spesifikasi Proyek & Persiapan Awal](#1-ringkasan-spesifikasi-proyek--persiapan-awal)
2. [Pilih Jalur Sesuai Paket Rumahweb Anda](#2-pilih-jalur-sesuai-paket-rumahweb-anda)
3. [Persiapan Kode di Laptop Lokal (Sebelum Masuk Server)](#3-persiapan-kode-di-laptop-lokal-sebelum-masuk-server)
4. [JALUR A: Hosting di Shared / Cloud Hosting Rumahweb (cPanel via Terminal / SSH)](#4-jalur-a-hosting-di-shared--cloud-hosting-rumahweb-cpanel-via-terminal--ssh)
   - [A.1. Pengaturan Awal PHP 8.2 & Database di cPanel](#a1-pengaturan-awal-php-82--database-di-cpanel)
   - [A.2. Masuk ke Terminal Server Rumahweb](#a2-masuk-ke-terminal-server-rumahweb)
   - [A.3. Upload / Clone Proyek ke Folder Aman (Di Luar `public_html`)](#a3-upload--clone-proyek-ke-folder-aman-di-luar-public_html)
   - [A.4. Instalasi Dependency Composer via Terminal](#a4-instalasi-dependency-composer-via-terminal)
   - [A.5. Konfigurasi File `.env` Production](#a5-konfigurasi-file-env-production)
   - [A.6. Migrasi Database, Seeder, & Pembuatan Akun Super Admin](#a6-migrasi-database-seeder--pembuatan-akun-super-admin)
   - [A.7. Menghubungkan Folder `public` ke `public_html` Agar Terbuka ke Publik](#a7-menghubungkan-folder-public-ke-public_html-agar-terbuka-ke-publik)
   - [A.8. Setup Folder Gambar (`storage`) & Permission di Rumahweb](#a8-setup-folder-gambar-storage--permission-di-rumahweb)
   - [A.9. Optimasi Cache Production & Cron Job di Terminal](#a9-optimasi-cache-production--cron-job-di-terminal)
   - [A.10. Aktivasi SSL (HTTPS Gratis) & Force HTTPS](#a10-aktivasi-ssl-https-gratis--force-https)
5. [JALUR B: Hosting di VPS Rumahweb (Ubuntu Linux via SSH Terminal)](#5-jalur-b-hosting-di-vps-rumahweb-ubuntu-linux-via-ssh-terminal)
   - [B.1. Pointing DNS Domain di Clientzone Rumahweb ke IP VPS](#b1-pointing-dns-domain-di-clientzone-rumahweb-ke-ip-vps)
   - [B.2. Login SSH & Instalasi Stack Server (Nginx, PHP 8.2, MySQL, Composer, Node.js)](#b2-login-ssh--instalasi-stack-server-nginx-php-82-mysql-composer-nodejs)
   - [B.3. Membuat Database & User MySQL via Terminal](#b3-membuat-database--user-mysql-via-terminal)
   - [B.4. Clone Proyek, Install Dependency, & Build Asset](#b4-clone-proyek-install-dependency--build-asset)
   - [B.5. Konfigurasi `.env`, Migrasi, Seeder, Storage Link, & Permission](#b5-konfigurasi-env-migrasi-seeder-storage-link--permission)
   - [B.6. Konfigurasi Web Server Nginx & Firewall UFW](#b6-konfigurasi-web-server-nginx--firewall-ufw)
   - [B.7. Pasang SSL HTTPS Gratis (Let's Encrypt Certbot)](#b7-pasang-ssl-https-gratis-lets-encrypt-certbot)
   - [B.8. Setup Queue Worker & Crontab](#b8-setup-queue-worker--crontab)
6. [Konfigurasi Production Midtrans Webhook (Penting Jika Memakai Pembayaran Online)](#6-konfigurasi-production-midtrans-webhook-penting-jika-memakai-pembayaran-online)
7. [Verifikasi Akhir: Checklist Website Siap Dibuka Publik](#7-verifikasi-akhir-checklist-website-siap-dibuka-publik)
8. [Panduan Update Proyek di Kemudian Hari via Terminal](#8-panduan-update-proyek-di-kemudian-hari-via-terminal)
9. [Troubleshooting Masalah Umum di Rumahweb](#9-troubleshooting-masalah-umum-di-rumahweb)

---

## 1. Ringkasan Spesifikasi Proyek & Persiapan Awal

Sebelum melakukan deployment, pastikan lingkungan hosting Rumahweb memenuhi kebutuhan teknis proyek **OpenBUMNag**:

| Komponen | Kebutuhan Proyek OpenBUMNag |
| :--- | :--- |
| **Framework** | Laravel `^10.0` |
| **Versi PHP** | Minimal **PHP 8.1** (Sangat disarankan **PHP 8.2**) |
| **Ekstensi PHP Wajib** | `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd` *(wajib untuk Intervention Image v3)*, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip` |
| **Database** | MySQL 8.0+ atau MariaDB 10.4+ |
| **Driver Session & Cache** | `database` (tabel `sessions`, `cache`, dan `jobs` otomatis dibuat lewat migrasi) |
| **Document Root Publik** | Folder `public/` milik Laravel |

---

## 2. Pilih Jalur Sesuai Paket Rumahweb Anda

Rumahweb memiliki dua jenis layanan utama yang diakses menggunakan terminal:

1. **Shared Hosting / Cloud Hosting Rumahweb (Berbasis cPanel)**
   - Contoh paket: *Shared Hosting (Pro/Unlimited)* atau *Cloud Hosting Rumahweb*.
   - Akses terminal melalui **SSH dari laptop** (jika fitur SSH aktif di paket Anda) atau melalui menu **Terminal** langsung di dalam dashboard cPanel Rumahweb.
   - **Ikuti [Bagian 3](#3-persiapan-kode-di-laptop-lokal-sebelum-masuk-server) lalu lanjut ke [JALUR A (Bagian 4)](#4-jalur-a-hosting-di-shared--cloud-hosting-rumahweb-cpanel-via-terminal--ssh).**

2. **VPS Rumahweb (VPS Linux KVM / Cloud VPS Tanpa cPanel)**
   - Contoh paket: *VPS Linux Ubuntu 22.04 / 24.04 LTS* dengan akses penuh `root` dan IP Publik.
   - Akses terminal penuh menggunakan `ssh root@IP_VPS` dari terminal laptop Anda.
   - **Ikuti [Bagian 3](#3-persiapan-kode-di-laptop-lokal-sebelum-masuk-server) lalu lanjut ke [JALUR B (Bagian 5)](#5-jalur-b-hosting-di-vps-rumahweb-ubuntu-linux-via-ssh-terminal).**

---

## 3. Persiapan Kode di Laptop Lokal (Sebelum Masuk Server)

Lakukan langkah singkat ini di **terminal laptop lokal Anda** terlebih dahulu agar proses di server Rumahweb bebas kendala (terutama untuk build aset frontend & pengecekan webhook Midtrans):

### 3.1. Pastikan Webhook Midtrans Tidak Terblokir CSRF di Production
Pada proyek ini, route `POST /api/payment/midtrans-notification` berada di `routes/orders.php` yang memakai middleware `web`. Agar notifikasi pembayaran otomatis dari server Midtrans tidak ditolak dengan error `419 Page Expired` saat online, pastikan `api/payment/midtrans-notification` dikecualikan pada `app/Http/Middleware/VerifyCsrfToken.php`:

```php
protected $except = [
    'api/payment/midtrans-notification',
];
```

### 3.2. Build Asset Frontend & Push ke Git (Atau Siapkan Arsip `.tar.gz`)
Di Shared Hosting Rumahweb, terkadang `npm` tidak terinstal atau dibatasi penggunaan RAM-nya oleh CloudLinux. Oleh karena itu, bangun aset Vite di laptop lokal Anda:

```bash
# Jalankan di terminal laptop (di folder proyek openbumnag)
npm install
npm run build
```

Setelah selesai, pilih **salah satu** metode pengiriman kode ke server:

* **Opsi 1 — Menggunakan Git (Direkomendasikan):**
  Pastikan perubahan terbaru sudah di-commit dan di-push ke GitHub:
  ```bash
  git status
  git add .
  git commit -m "chore: prepare production deployment"
  git push origin main
  ```
* **Opsi 2 — Kirim Langsung dari Terminal Laptop via `scp` (Tanpa Git / Jika Repo Private):**
  Kemas proyek tanpa folder `node_modules` dan `vendor` agar ukuran file kecil (hanya beberapa MB):
  ```bash
  tar --exclude='./vendor' \
      --exclude='./node_modules' \
      --exclude='./.git' \
      --exclude='./.env' \
      -czf openbumnag-deploy.tar.gz .
  ```

---

## 4. JALUR A: Hosting di Shared / Cloud Hosting Rumahweb (cPanel via Terminal / SSH)

> Gunakan jalur ini apabila paket Rumahweb Anda menggunakan **cPanel**.
> Dalam contoh di bawah:
> - Username cPanel: `usercpanel` *(ganti dengan username cPanel Rumahweb Anda)*
> - Nama Domain: `namadomain.com` *(ganti dengan domain Anda, misal `bumnagbatuhampar.id`)*

### A.1. Pengaturan Awal PHP 8.2 & Database di cPanel

Sebelum mengeksekusi perintah artisan di terminal, siapkan 3 hal ini di cPanel Rumahweb (`https://namadomain.com/cpanel` atau login dari **Clientzone Rumahweb**):

1. **Atur Versi PHP ke 8.2 & Aktifkan Ekstensi:**
   - Buka menu **Select PHP Version** (atau **MultiPHP Manager**).
   - Ubah versi PHP domain Anda menjadi **PHP 8.2** (atau **8.1**) lalu klik **Apply / Set as current**.
   - Masuk ke tab **Extensions**, pastikan ekstensi berikut tercentang:
     `gd`, `intl`, `mbstring`, `pdo_mysql`, `mysqli`, `zip`, `bcmath`, `fileinfo`, `curl`, `openssl`, `xml`.
2. **Aktifkan Akses SSH / Terminal (Jika Belum Aktif):**
   - Paket *Cloud Hosting* dan paket *Shared/Unlimited* tertentu di Rumahweb memiliki menu **Terminal** di cPanel dan fitur **SSH Access**. Jika menu Terminal / SSH belum muncul, Anda bisa meminta aktivasi SSH gratis melalui Livechat / Tiket Support di Clientzone Rumahweb.
3. **Buat Database MySQL:**
   - Anda bisa membuatnya dari menu **MySQL® Database Wizard** di cPanel, **ATAU** langsung lewat terminal pada langkah A.2 menggunakan perintah `uapi` cPanel!
   - Catat 3 informasi ini:
     - `DB_DATABASE` (contoh: `usercpanel_bumnag`)
     - `DB_USERNAME` (contoh: `usercpanel_bumnaguser`)
     - `DB_PASSWORD` (gunakan password kuat minimal 16 karakter)

---

### A.2. Masuk ke Terminal Server Rumahweb

* **Cara 1 — Dari Aplikasi Terminal Laptop (via SSH):**
  *(Cek port SSH Rumahweb Anda di Clientzone/cPanel; umumnya menggunakan port `22` atau port khusus seperti `2222` / `65002` tergantung node server Rumahweb).*
  ```bash
  ssh usercpanel@namadomain.com -p 22
  ```
  *(Masukkan password cPanel Anda saat diminta).*

* **Cara 2 — Dari Menu Terminal cPanel:**
  Login ke cPanel Rumahweb → cari dan klik menu **Terminal** → klik *I understand and want to proceed*.

Setelah masuk ke terminal server, pastikan posisi Anda berada di home directory dan cek versi PHP CLI:

```bash
cd ~
pwd
# Output contoh: /home/usercpanel

php -v
```

> **Catatan Penting PHP CLI di Rumahweb:**
> Jika `php -v` sudah menampilkan `PHP 8.1.x` atau `PHP 8.2.x`, Anda bisa langsung memakai perintah `php` dan `composer`.
> Namun jika `php -v` masih menampilkan PHP 7.4 atau 8.0, gunakan path binary PHP 8.2 milik CloudLinux/cPanel Rumahweb dengan membuat alias di `~/.bashrc`:
> ```bash
> # Cek lokasi PHP 8.2 yang tersedia di server Rumahweb:
> ls -d /opt/alt/php82/usr/bin/php /opt/cpanel/ea-php82/root/usr/bin/php 2>/dev/null
>
> # Tambahkan alias ke ~/.bashrc (gunakan path yang ditemukan di atas, contoh /opt/alt/php82/usr/bin/php):
> echo 'alias php="/opt/alt/php82/usr/bin/php"' >> ~/.bashrc
> echo 'alias composer="/opt/alt/php82/usr/bin/php $(which composer)"' >> ~/.bashrc
> source ~/.bashrc
>
> # Verifikasi ulang:
> php -v
> ```

*(Opsional) Jika Anda ingin membuat Database & User MySQL langsung dari terminal cPanel menggunakan `uapi`:*
```bash
uapi Mysql create_database name=usercpanel_bumnag
uapi Mysql create_user name=usercpanel_bumnaguser password='PasswordKuatAnda123!'
uapi Mysql set_privileges_on_database user=usercpanel_bumnaguser database=usercpanel_bumnag privileges='ALL PRIVILEGES'
```

---

### A.3. Upload / Clone Proyek ke Folder Aman (Di Luar `public_html`)

**PENTING (Keamanan):** Jangan pernah meletakkan seluruh folder aplikasi Laravel di dalam `public_html` karena file `.env` yang berisi password database dan Midtrans Server Key dapat dibaca publik. Letakkan kode utama di `~/openbumnag` (sejajar dengan `public_html`).

* **Jika Menggunakan Git (Opsi 1):**
  ```bash
  cd ~
  git clone https://github.com/febryanalza/openbumnag.git openbumnag
  cd ~/openbumnag
  ```

* **Jika Mengirim File `openbumnag-deploy.tar.gz` dari Laptop via `scp` (Opsi 2):**
  ```bash
  # 1. Jalankan perintah ini di TERMINAL LAPTOP LOKAL Anda:
  scp -P 22 openbumnag-deploy.tar.gz usercpanel@namadomain.com:~/

  # 2. Jalankan perintah ini di TERMINAL SERVER RUMAHWEB:
  cd ~
  mkdir -p ~/openbumnag
  tar -xzf ~/openbumnag-deploy.tar.gz -C ~/openbumnag
  rm ~/openbumnag-deploy.tar.gz
  cd ~/openbumnag
  ```

* *(Catatan Tambahan)* Jika Anda menggunakan `git clone` (Opsi 1) tetapi di server Rumahweb tidak tersedia perintah `npm`, kirimkan folder hasil build `public/build` dari laptop lokal Anda ke server dengan perintah ini di terminal laptop:
  ```bash
  # Jalankan di terminal laptop lokal jika server tidak punya npm:
  scp -P 22 -r public/build usercpanel@namadomain.com:~/openbumnag/public/
  ```
  *(Jika `npm` tersedia di terminal Rumahweb, Anda cukup menjalankan `npm install && npm run build` di dalam `~/openbumnag`).*

---

### A.4. Instalasi Dependency Composer via Terminal

Masuk ke direktori proyek di server Rumahweb, lalu instal seluruh package PHP untuk mode production:

```bash
cd ~/openbumnag

# Install package production tanpa package dev (lebih ringan & aman)
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
```

> **Tips jika terkena batas memori RAM di Shared Hosting:**
> Jalankan dengan flag `COMPOSER_MEMORY_LIMIT=-1`:
> ```bash
> COMPOSER_MEMORY_LIMIT=-1 php -d memory_limit=-1 $(which composer) install --no-dev --prefer-dist --optimize-autoloader --no-interaction
> ```

---

### A.5. Konfigurasi File `.env` Production

Salin template `.env.production.example` menjadi `.env` lalu sesuaikan nilainya:

```bash
cd ~/openbumnag
cp .env.production.example .env
chmod 600 .env
nano .env
```

Isi dan sesuaikan file `.env` seperti berikut (ganti bagian domain, database, email Rumahweb, dan Midtrans Anda):

```env
APP_NAME="BUMNag Batu Hampar"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://namadomain.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

# DATABASE MYSQL RUMAHWEB
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=usercpanel_bumnag
DB_USERNAME=usercpanel_bumnaguser
DB_PASSWORD="PasswordKuatAnda123!"

# SESSION, CACHE, & QUEUE (Proyek ini memakai tabel database)
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
CACHE_STORE=database

# EMAIL SMTP RUMAHWEB (Buat akun email di menu Email Accounts cPanel)
MAIL_MAILER=smtp
MAIL_HOST=mail.namadomain.com
MAIL_PORT=465
MAIL_USERNAME=info@namadomain.com
MAIL_PASSWORD="PasswordEmailAnda"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="info@namadomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# EDITOR & ASSET
VITE_APP_NAME="${APP_NAME}"
TINYMCE_API_KEY=ylbsulndv6mfl8xnudiga1ug958igkugns2l4s4vann3ivam

# MIDTRANS PAYMENT GATEWAY (Ubah ke production jika sudah siap transaksi asli)
MIDTRANS_ENVIRONMENT=production
MIDTRANS_MERCHANT_ID=Gxxxxxxxxx
MIDTRANS_CLIENT_KEY=Mid-client-xxxxxxxxxxxxxxxx
MIDTRANS_SERVER_KEY=Mid-server-xxxxxxxxxxxxxxxx
MIDTRANS_SANITIZER=true
MIDTRANS_FINISH_URL=https://namadomain.com/order/finish
MIDTRANS_UNFINISH_URL=https://namadomain.com/order/unfinish
MIDTRANS_ERROR_URL=https://namadomain.com/order/error
MIDTRANS_GOPAY_REDIRECT_URL=https://namadomain.com/
```

Simpan di `nano` dengan menekan `Ctrl + O`, `Enter`, lalu keluar dengan `Ctrl + X`.

> **Catatan `DB_HOST` di Rumahweb:** Jika `DB_HOST=127.0.0.1` menghasilkan error socket koneksi MySQL pada node shared hosting tertentu, ubah menjadi `DB_HOST=localhost`.

---

### A.6. Migrasi Database, Seeder, & Pembuatan Akun Super Admin

Masih di dalam `~/openbumnag`, jalankan langkah inisialisasi aplikasi dan database:

```bash
cd ~/openbumnag

# 1. Generate APP_KEY unik untuk enkripsi aplikasi
php artisan key:generate --force

# 2. Jalankan migrasi seluruh tabel (users, sessions, cache, jobs, permissions, umkms, catalogs, orders, dll.)
php artisan migrate --force
```

Selanjutnya, pilih **salah satu** metode pengisian data awal (Seeder):

* **Pilihan 1 — Production Bersih (Tanpa Data UMKM Dummy, Direkomendasikan untuk Live Resmi):**
  Hanya mengisi role & permission wajib, kategori dasar, dan pengaturan website:
  ```bash
  php artisan db:seed --class=RolePermissionSeeder --force
  php artisan db:seed --class=CategorySeeder --force
  php artisan db:seed --class=SettingSeeder --force
  ```
  Kemudian buat akun **Super Admin** Anda sendiri (edit email & password terlebih dahulu di `create-admin.php`, lalu jalankan, dan hapus file skripnya demi keamanan):
  ```bash
  nano create-admin.php
  # Ubah 'email' dan 'password' di bagian $adminData, lalu simpan (Ctrl+O, Enter, Ctrl+X)

  php create-admin.php
  # Setelah muncul pesan "✅ Admin user created successfully!", hapus skrip atau pindahkan:
  chmod 600 create-admin.php
  ```

* **Pilihan 2 — Lengkap Beserta Data Awal (`DatabaseSeeder`):**
  *(Membuat kategori, contoh UMKM awal, role/permission, setting, serta akun default `admin@bumnag.com` dengan password `password123` — **wajib langsung ganti password setelah login!**)*
  ```bash
  php artisan db:seed --force
  ```

---

### A.7. Menghubungkan Folder `public` ke `public_html` Agar Terbuka ke Publik

Di Rumahweb cPanel, pengunjung internet mengakses folder `~/public_html`. Pilih **Metode 1 (Symlink — Paling Bersih & Direkomendasikan)** atau **Metode 2** jika `public_html` Anda juga menampung folder addon domain lain.

#### Metode 1: Symlink `public_html` ke `~/openbumnag/public` (Direkomendasikan)
Cara ini paling mudah dirawat karena setiap pembaruan di `~/openbumnag/public` (seperti build CSS/JS atau gambar) langsung terbaca otomatis tanpa menyalin file `index.php`.

```bash
cd ~

# 1. Cadangkan public_html bawaan Rumahweb (jika masih kosong / hanya berisi default page)
mv ~/public_html ~/public_html_backup

# 2. Buat symbolic link dari public_html ke ~/openbumnag/public
ln -s ~/openbumnag/public ~/public_html

# 3. Pastikan permission folder dapat diakses web server LiteSpeed/Apache Rumahweb
chmod 755 ~/openbumnag
chmod 755 ~/openbumnag/public
```

*(Jika terdapat folder `.well-known` di `~/public_html_backup` untuk validasi SSL cPanel, salin kembali ke `~/openbumnag/public/`):*
```bash
cp -rn ~/public_html_backup/.well-known ~/openbumnag/public/ 2>/dev/null || true
```

#### Metode 2: Menggunakan Folder `public_html` Fisik (Alternatif jika Memiliki Subdomain/Addon Domain di Dalam `public_html`)
Gunakan metode ini **hanya jika** Anda tidak bisa mengganti folder `public_html` secara utuh:

```bash
# 1. Salin seluruh isi ~/openbumnag/public (termasuk .htaccess) ke ~/public_html
cp -rf ~/openbumnag/public/. ~/public_html/

# 2. Sesuaikan lokasi autoload.php dan bootstrap/app.php di ~/public_html/index.php
nano ~/public_html/index.php
```

Pada `~/public_html/index.php`, ubah 3 baris path `../` menjadi `../openbumnag/` seperti berikut:

```php
if (file_exists($maintenance = __DIR__.'/../openbumnag/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../openbumnag/vendor/autoload.php';

$app = require_once __DIR__.'/../openbumnag/bootstrap/app.php';
```

---

### A.8. Setup Folder Gambar (`storage`) & Permission di Rumahweb

Agar upload logo BUMNag, foto berita, galeri, dan foto produk katalog UMKM tampil sempurna dan tidak error `404` atau `500 Permission Denied`:

```bash
cd ~/openbumnag

# 1. Atur permission folder storage dan bootstrap/cache
chmod -R 775 storage bootstrap/cache
find storage -type d -exec chmod 775 {} \;
find storage -type f -exec chmod 664 {} \;

# 2. Buat storage symlink standar Laravel
php artisan storage:link
```

> **Catatan Penting Shared Hosting Rumahweb (Jika Gambar Upload Masih 404):**
> Beberapa server shared hosting membatasi *nested symlink* (`public/storage` → `storage/app/public`).
> Jika setelah `php artisan storage:link` gambar di `https://namadomain.com/storage/...` masih `404` atau `403`, ganti symlink `public/storage` dengan folder fisik tersinkronisasi (proyek ini sudah menyediakan mekanismenya):
> ```bash
> cd ~/openbumnag
> rm -f public/storage
> mkdir -p public/storage
> rsync -av storage/app/public/ public/storage/
> chmod -R 755 public/storage
> ```
> *(Jika Anda menggunakan Metode 2 pada langkah A.7 di mana `public_html` terpisah, arahkan target `rsync` ke `~/public_html/storage/`).*

---

### A.9. Optimasi Cache Production & Cron Job di Terminal

1. **Aktifkan Cache Konfigurasi, Route, & View untuk Performa Maksimal:**
   ```bash
   cd ~/openbumnag
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan permission:cache-reset
   ```

2. **Pasang Cron Job Laravel via Terminal (`crontab -e`):**
   Agar antrean email/notifikasi (`QUEUE_CONNECTION=database`), penjadwalan sistem, dan sinkronisasi storage (jika memakai folder fisik) berjalan otomatis di latar belakang:
   ```bash
   crontab -e
   ```
   Tambahkan baris berikut di bagian paling bawah (ganti `usercpanel` dengan username cPanel Anda dan pastikan path `php` sesuai dengan langkah A.2):
   ```cron
   # Jalankan Laravel Scheduler & Queue Worker setiap menit (berhenti otomatis setelah antrean habis)
   * * * * * cd /home/usercpanel/openbumnag && php artisan schedule:run >> /dev/null 2>&1
   * * * * * cd /home/usercpanel/openbumnag && php artisan queue:work --stop-when-empty --max-time=50 >> /dev/null 2>&1

   # (Opsional: aktifkan baris di bawah HANYA jika Anda memakai physical folder public/storage, bukan symlink)
   # */2 * * * * rsync -aq /home/usercpanel/openbumnag/storage/app/public/ /home/usercpanel/public_html/storage/ >> /dev/null 2>&1
   ```

---

### A.10. Aktivasi SSL (HTTPS Gratis) & Force HTTPS

1. **Aktifkan AutoSSL (Let's Encrypt / Sectigo Gratis) di Rumahweb:**
   - Buka cPanel Rumahweb → menu **SSL/TLS Status**.
   - Centang `namadomain.com` dan `www.namadomain.com`, lalu klik **Run AutoSSL**.
   - Tunggu 1–3 menit hingga ikon gembok berubah menjadi **hijau (AutoSSL Domain Validated)**.

2. **Paksa Redirect HTTP ke HTTPS di `.htaccess`:**
   Buka file `.htaccess` di folder publik (`~/openbumnag/public/.htaccess` atau `~/public_html/.htaccess`) melalui terminal:
   ```bash
   nano ~/openbumnag/public/.htaccess
   ```
   Tambahkan aturan redirect HTTPS tepat di bawah baris `RewriteEngine On`:
   ```apache
   RewriteEngine On

   # Force Redirect HTTP ke HTTPS
   RewriteCond %{HTTPS} !=on
   RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

Sampai di titik ini, untuk pengguna **Shared / Cloud Hosting Rumahweb**, website Anda **sudah online dan dapat diakses publik di `https://namadomain.com`!** Lanjutkan ke [Bagian 6](#6-konfigurasi-production-midtrans-webhook-penting-jika-memakai-pembayaran-online) dan [Bagian 7](#7-verifikasi-akhir-checklist-website-siap-dibuka-publik) untuk pengujian akhir.

---

## 5. JALUR B: Hosting di VPS Rumahweb (Ubuntu Linux via SSH Terminal)

> Gunakan jalur ini apabila Anda menyewa **VPS Rumahweb (Ubuntu 22.04 LTS / 24.04 LTS)** tanpa cPanel dan mengoperasikan semuanya murni lewat SSH Terminal.
> Dalam contoh di bawah:
> - IP Publik VPS: `203.0.113.10` *(ganti dengan IP VPS Rumahweb Anda)*
> - Nama Domain: `namadomain.com` *(ganti dengan domain Anda)*

### B.1. Pointing DNS Domain di Clientzone Rumahweb ke IP VPS

Login ke **Clientzone Rumahweb** (`https://clientzone.rumahweb.com`) → menu **Domains** → pilih domain Anda → **DNS Management**, lalu arahkan record berikut ke IP Publik VPS Anda:

| Type | Host / Name | Value / Target | TTL |
| :--- | :--- | :--- | :--- |
| **A** | `@` (atau kosong) | `203.0.113.10` *(IP VPS Anda)* | `3600` |
| **A** | `www` | `203.0.113.10` *(IP VPS Anda)* | `3600` |

*(Cek propagasi DNS dari terminal laptop Anda dengan `ping -c 3 namadomain.com` atau `nslookup namadomain.com` hingga mengarah ke IP VPS).*

---

### B.2. Login SSH & Instalasi Stack Server (Nginx, PHP 8.2, MySQL, Composer, Node.js)

Buka terminal laptop Anda dan masuk ke VPS Rumahweb:

```bash
ssh root@203.0.113.10
```

Jalankan perintah berikut secara berurutan di terminal VPS untuk memasang seluruh kebutuhan server:

```bash
# 1. Update paket sistem Ubuntu & pasang utilitas dasar
apt update && apt upgrade -y
apt install -y software-properties-common curl wget git unzip ufw acl rsync

# 2. Pasang Web Server Nginx & Database MySQL Server
apt install -y nginx mysql-server

# 3. Tambahkan repository PHP Ondrej & pasang PHP 8.2 beserta seluruh ekstensi wajib OpenBUMNag
add-apt-repository ppa:ondrej/php -y
apt update
apt install -y php8.2-fpm php8.2-cli php8.2-common php8.2-mysql \
    php8.2-zip php8.2-gd php8.2-mbstring php8.2-curl php8.2-xml \
    php8.2-bcmath php8.2-intl php8.2-imagick

# 4. Sesuaikan batas ukuran upload foto/dokumen laporan di PHP 8.2 (misal 20MB)
sed -i 's/upload_max_filesize = .*/upload_max_filesize = 20M/' /etc/php/8.2/fpm/php.ini
sed -i 's/post_max_size = .*/post_max_size = 25M/' /etc/php/8.2/fpm/php.ini
systemctl restart php8.2-fpm

# 5. Pasang Composer secara global
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# 6. Pasang Node.js 20 LTS & NPM (untuk build aset Vite)
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt install -y nodejs

# 7. Verifikasi semua versi terpasang
php -v
composer --version
node -v
npm -v
nginx -v
mysql --version
```

---

### B.3. Membuat Database & User MySQL via Terminal

Buat database khusus `openbumnag` beserta user database yang aman:

```bash
mysql -u root << 'EOF'
CREATE DATABASE openbumnag CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'bumnag_user'@'localhost' IDENTIFIED BY 'GantiDenganPasswordKuatMinimal16Karakter!';
GRANT ALL PRIVILEGES ON openbumnag.* TO 'bumnag_user'@'localhost';
FLUSH PRIVILEGES;
EOF
```
*(Pastikan Anda mengganti `GantiDenganPasswordKuatMinimal16Karakter!` dengan password pilihan Anda dan catat untuk file `.env`).*

---

### B.4. Clone Proyek, Install Dependency, & Build Asset

```bash
# 1. Buat direktori web dan clone proyek
mkdir -p /var/www
cd /var/www
git clone https://github.com/febryanalza/openbumnag.git openbumnag
cd /var/www/openbumnag

# 2. Install dependency PHP (Composer) untuk production
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

# 3. Install dependency frontend & build aset Vite
npm ci || npm install
npm run build
```

---

### B.5. Konfigurasi `.env`, Migrasi, Seeder, Storage Link, & Permission

```bash
cd /var/www/openbumnag

# 1. Buat file .env dari template production
cp .env.production.example .env
nano .env
```

Sesuaikan parameter utama di `/var/www/openbumnag/.env` (gunakan struktur `.env` yang sama seperti pada [Langkah A.5](#a5-konfigurasi-file-env-production), dengan `DB_HOST=127.0.0.1`, `DB_DATABASE=openbumnag`, `DB_USERNAME=bumnag_user`, dan `DB_PASSWORD` sesuai yang dibuat pada Langkah B.3).

Setelah `.env` disimpan, jalankan migrasi, seeder, symlink storage, cache production, dan atur kepemilikan file untuk user web server `www-data`:

```bash
cd /var/www/openbumnag

# 1. Generate APP_KEY
php artisan key:generate --force

# 2. Jalankan migrasi database
php artisan migrate --force

# 3. Jalankan seeder wajib (Production bersih tanpa data dummy)
php artisan db:seed --class=RolePermissionSeeder --force
php artisan db:seed --class=CategorySeeder --force
php artisan db:seed --class=SettingSeeder --force

# 4. Buat akun Super Admin (edit email & password dulu di create-admin.php)
nano create-admin.php
php create-admin.php
chmod 600 create-admin.php

# 5. Buat symbolic link storage (public/storage -> storage/app/public)
php artisan storage:link

# 6. Optimasi cache production
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Atur kepemilikan (ownership) & permission agar aman dan dapat ditulis oleh Nginx/PHP-FPM
chown -R www-data:www-data /var/www/openbumnag
find /var/www/openbumnag -type f -exec chmod 644 {} \;
find /var/www/openbumnag -type d -exec chmod 755 {} \;
chmod -R ug+rwx /var/www/openbumnag/storage /var/www/openbumnag/bootstrap/cache
chmod 600 /var/www/openbumnag/.env
```

---

### B.6. Konfigurasi Web Server Nginx & Firewall UFW

Buat konfigurasi Virtual Host Nginx untuk domain Anda:

```bash
cat > /etc/nginx/sites-available/openbumnag << 'EOF'
server {
    listen 80;
    listen [::]:80;
    server_name namadomain.com www.namadomain.com;
    root /var/www/openbumnag/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;
    client_max_body_size 25M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

# Ganti placeholder namadomain.com jika belum diganti manual:
nano /etc/nginx/sites-available/openbumnag

# Aktifkan konfigurasi & matikan site default Nginx
ln -sf /etc/nginx/sites-available/openbumnag /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default

# Uji sintaks Nginx & reload
nginx -t
systemctl reload nginx

# Buka port SSH, HTTP (80), dan HTTPS (443) pada Firewall UFW
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable
ufw status
```

---

### B.7. Pasang SSL HTTPS Gratis (Let's Encrypt Certbot)

Setelah DNS domain Anda sudah mengarah ke IP VPS (Langkah B.1), pasang sertifikat SSL HTTPS resmi dan auto-redirect dengan satu perintah:

```bash
apt install -y certbot python3-certbot-nginx

certbot --nginx -d namadomain.com -d www.namadomain.com --redirect --agree-tos -m admin@namadomain.com

# Uji perpanjangan otomatis (auto-renewal) SSL:
certbot renew --dry-run
```

---

### B.8. Setup Queue Worker & Crontab

Agar antrean job (`jobs` table) dan scheduler berjalan otomatis setiap saat di VPS:

```bash
# 1. Buat systemd service untuk Laravel Queue Worker
cat > /etc/systemd/system/openbumnag-worker.service << 'EOF'
[Unit]
Description=OpenBUMNag Laravel Queue Worker
After=network.target mysql.service

[Service]
User=www-data
Group=www-data
Restart=always
RestartSec=5
WorkingDirectory=/var/www/openbumnag
ExecStart=/usr/bin/php /var/www/openbumnag/artisan queue:work database --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
EOF

systemctl daemon-reload
systemctl enable --now openbumnag-worker.service
systemctl status openbumnag-worker.service --no-pager

# 2. Pasang Cron Scheduler Laravel untuk user www-data
(crontab -u www-data -l 2>/dev/null; echo "* * * * * cd /var/www/openbumnag && /usr/bin/php artisan schedule:run >> /dev/null 2>&1") | crontab -u www-data -
```

---

## 6. Konfigurasi Production Midtrans Webhook (Penting Jika Memakai Pembayaran Online)

Jika fitur pembayaran online katalog UMKM diaktifkan menggunakan **Midtrans**, lakukan pengaturan ini di Dashboard Midtrans (`https://dashboard.midtrans.com`):

1. Pastikan mode di pojok kiri atas Dashboard Midtrans berada pada **Production** (atau **Sandbox** jika masih tahap uji coba, sesuaikan dengan `MIDTRANS_ENVIRONMENT` di `.env`).
2. Buka menu **Settings → Access Keys**, salin **Merchant ID**, **Client Key**, dan **Server Key** ke dalam file `.env` di server, lalu jalankan `php artisan config:cache` di terminal server.
3. Buka menu **Settings → Configuration**, isi URL berikut (ganti `namadomain.com` dengan domain Anda):
   - **Payment Notification URL:** `https://namadomain.com/api/payment/midtrans-notification`
   - **Finish Redirect URL:** `https://namadomain.com/order/finish`
   - **Unfinish Redirect URL:** `https://namadomain.com/order/unfinish`
   - **Error Redirect URL:** `https://namadomain.com/order/error`
4. Pastikan pengecualian CSRF `'api/payment/midtrans-notification'` pada `app/Http/Middleware/VerifyCsrfToken.php` (seperti dijelaskan di [Bagian 3.1](#31-pastikan-webhook-midtrans-tidak-terblokir-csrf-di-production)) sudah terpasang agar webhook Midtrans merespons `200 OK`.

---

## 7. Verifikasi Akhir: Checklist Website Siap Dibuka Publik

Jalankan pengecekan berikut dari terminal dan browser untuk memastikan seluruh fitur proyek sudah berjalan 100% normal bagi publik:

1. **Cek Respons HTTP & SSL dari Terminal:**
   ```bash
   curl -I https://namadomain.com
   # Pastikan status: HTTP/2 200 (atau HTTP/1.1 200 OK)
   ```
2. **Buka Halaman Publik di Browser (Mode Incognito / HP dengan jaringan seluler):**
   - Beranda: `https://namadomain.com`
   - Katalog UMKM: `https://namadomain.com/katalog`
   - Berita: `https://namadomain.com/berita`
   - Laporan Transparansi: `https://namadomain.com/laporan`
   - Galeri & Kontak: `https://namadomain.com/galeri` & `https://namadomain.com/kontak`
3. **Login ke Panel Admin:**
   - Buka: `https://namadomain.com/admin/login`
   - Masuk menggunakan email & password Super Admin yang dibuat pada langkah seeder / `create-admin.php`.
   - **Segera ubah password default** jika Anda tadi menggunakan `DatabaseSeeder` (`admin@bumnag.com`).
4. **Uji Upload Gambar:**
   - Masuk ke Panel Admin → Pengaturan / Berita / Galeri → unggah 1 gambar uji coba.
   - Buka halaman depan dan pastikan gambar langsung tampil (bukan ikon gambar pecah / `404` dan URL gambar diawali `https://namadomain.com/storage/...`, bukan `http://localhost`).
5. **Uji Registrasi / Login Pengguna & Pendaftaran UMKM:**
   - Buka `https://namadomain.com/login` dan `https://namadomain.com/register`.
6. **Pastikan Keamanan `.env` Tidak Bocor ke Publik:**
   ```bash
   curl -I https://namadomain.com/.env
   # WAJIB menghasilkan: 404 Not Found atau 403 Forbidden (TIDAK BOLEH 200 OK!)
   ```

---

## 8. Panduan Update Proyek di Kemudian Hari via Terminal

Setiap kali Anda memperbaiki bug atau menambah fitur di laptop lokal dan sudah melakukan `git push`, Anda hanya perlu masuk ke terminal Rumahweb dan menjalankan rangkaian perintah singkat ini:

```bash
# Masuk ke folder proyek (~/openbumnag di Shared/Cloud Hosting, atau /var/www/openbumnag di VPS)
cd ~/openbumnag

# 1. Aktifkan mode maintenance sementara (opsional, pengunjung melihat halaman pemeliharaan rapi)
php artisan down

# 2. Tarik kode terbaru dari Git
git pull origin main

# 3. Update dependency PHP & jalankan migrasi baru (jika ada)
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
php artisan migrate --force

# 4. Bersihkan dan bangun ulang cache production
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart

# 5. Buka kembali website untuk publik
php artisan up
```

---

## 9. Troubleshooting Masalah Umum di Rumahweb

### 1. Muncul `500 Internal Server Error` Saat Membuka Domain
- **Cek log error asli Laravel di terminal:**
  ```bash
  tail -n 50 storage/logs/laravel.log
  ```
- **Penyebab paling sering & solusinya:**
  - `APP_KEY` belum terisi → jalankan `php artisan key:generate --force && php artisan config:cache`.
  - Folder `storage` atau `bootstrap/cache` tidak bisa ditulis → jalankan:
    - Di Shared/Cloud Hosting cPanel: `chmod -R 775 storage bootstrap/cache`
    - Di VPS Ubuntu: `chown -R www-data:www-data storage bootstrap/cache && chmod -R 775 storage bootstrap/cache`
  - Permission folder di cPanel Rumahweb diset `777` → LiteSpeed/SuPHP di Rumahweb **menolak** permission `777` demi keamanan! Gunakan maksimal `755` untuk folder publik dan `644` untuk file PHP (`chmod 755 ~/openbumnag/public && chmod 644 ~/openbumnag/public/index.php`).

### 2. Muncul `403 Forbidden` Saat Membuka Domain di Shared Hosting Rumahweb
- Pastikan `~/public_html` mengarah ke folder `public` milik Laravel yang memiliki file `index.php` dan `.htaccess`.
- Pastikan folder home user tidak tertutup untuk web server dan folder proyek memiliki permission `755`:
  ```bash
  chmod 755 ~/openbumnag ~/openbumnag/public
  chmod 644 ~/openbumnag/public/index.php ~/openbumnag/public/.htaccess
  ```

### 3. Error `SQLSTATE[HY000] [1045] Access denied` atau `[2002] No such file or directory`
- Di Shared Hosting Rumahweb, pastikan nama database **dan** username database di `.env` menyertakan awalan username cPanel Anda (contoh: `usercpanel_bumnag`, bukan hanya `bumnag`).
- Pastikan user MySQL sudah dihubungkan (*Add User to Database* dengan *ALL PRIVILEGES*) ke database tersebut di menu **MySQL® Databases** cPanel.
- Jika `DB_HOST=127.0.0.1` gagal, ganti menjadi `DB_HOST=localhost` (atau sebaliknya), lalu wajib jalankan `php artisan config:cache`.

### 4. Muncul `419 Page Expired` Saat Login Admin atau Pengguna
- Pastikan `APP_URL=https://namadomain.com` di `.env` sudah memakai `https://` yang sama persis dengan yang dibuka di browser.
- Pastikan tabel `sessions` sudah terbentuk (`php artisan migrate --force`).
- Jika domain diakses lewat HTTP (belum pasang SSL), ubah sementara `SESSION_SECURE_COOKIE=false` di `.env`, lalu jalankan `php artisan config:cache`. Setelah SSL aktif, kembalikan ke `true`.

### 5. Gambar yang Diupload Tidak Muncul (`404 Not Found`)
- Pastikan `APP_URL` di `.env` adalah `https://namadomain.com` (bukan `http://localhost`), lalu jalankan `php artisan config:cache`.
- Cek apakah `public/storage` adalah symlink yang valid (`ls -la public/storage`). Jika server shared hosting memblokir symlink lintas direktori, gunakan metode folder fisik `rsync -av storage/app/public/ public/storage/` seperti pada [Langkah A.8](#a8-setup-folder-gambar-storage--permission-di-rumahweb).
