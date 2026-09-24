# BUKU PANDUAN PENGGUNA
# Sistem Informasi & E-Commerce BUMNag Lubas Mandiri

---

**BADAN USAHA MILIK NAGARI LUBAS MANDIRI**
Nagari Lubuk Basung, Kabupaten Agam, Sumatera Barat

**Versi Dokumen:** 1.0
**Tanggal:** September 2026
**Status:** Final

---

## TENTANG PANDUAN INI

Dokumen ini merupakan **Buku Panduan Pengguna Resmi** untuk Sistem Informasi dan E-Commerce BUMNag Lubas Mandiri. Panduan ini ditulis dalam Bahasa Indonesia dan dirancang untuk membantu seluruh pengguna dalam menggunakan fitur-fitur yang tersedia pada platform digital BUMNag Lubas Mandiri secara optimal.

**Audiens Panduan Ini:**
- Pengunjung umum yang ingin melihat informasi dan berbelanja produk BUMNag
- Pengelola UMKM (Mitra) yang mendaftarkan usahanya dan mengelola produk
- Administrator dan staf yang mengelola konten dan operasional sistem

---

## DAFTAR ISI

1. [PENDAHULUAN](#1-pendahuluan)
   - 1.1 Tujuan Pembuatan Dokumen
   - 1.2 Deskripsi Umum Sistem
   - 1.3 Deskripsi Dokumen
2. [KEBUTUHAN SUMBER DAYA](#2-kebutuhan-sumber-daya)
   - 2.1 Perangkat Lunak Pendukung (Software Requirement)
   - 2.2 Perangkat Keras Pendukung (Hardware Requirement)
   - 2.3 Jaringan Internet (Internet Network)
   - 2.4 Sumber Daya Manusia
3. [MEMULAI APLIKASI](#3-memulai-aplikasi)
   - 3.1 Login Aplikasi
   - 3.2 Daftar Aplikasi
   - 3.3 Lupa Password
4. [PANDUAN WEBSITE PUBLIK](#4-panduan-website-publik)
5. [PANDUAN HALAMAN ADMIN](#5-panduan-halaman-admin)
   - 5.1 Membuat Mitra Baru
   - 5.2 Membuat User Baru
   - 5.3 Membuat Berita
   - 5.4 Membuat Katalog Produk
   - 5.5 Panduan Membuat Promosi
6. [PANDUAN PEMBELIAN PRODUK](#6-panduan-pembelian-produk)
7. [PANDUAN MENERIMA PESANAN](#7-panduan-menerima-pesanan)
8. [TANYA JAWAB DAN PEMECAHAN MASALAH](#8-tanya-jawab-dan-pemecahan-masalah-pengguna)
9. [KEAMANAN AKUN DAN PRAKTIK BAIK PENGGUNA](#9-keamanan-akun-dan-praktik-baik-pengguna)
- Lampiran A - Daftar URL Aplikasi
- Lampiran B - Akun Default dan Peran Pengguna
- Informasi Perubahan Dokumen

---

## 1. PENDAHULUAN

### 1.1 Tujuan Pembuatan Dokumen

Dokumen ini dibuat dengan tujuan:

1. **Memberikan panduan teknis** yang jelas dan terstruktur kepada seluruh pengguna sistem dalam mengoperasikan platform digital BUMNag Lubas Mandiri.
2. **Meminimalkan kesalahan operasional** yang disebabkan oleh ketidakpahaman terhadap alur kerja dan fitur sistem.
3. **Menjadi referensi standar** bagi pelatihan staf baru, orientasi mitra usaha baru, serta pemecahan masalah sehari-hari.
4. **Mendokumentasikan prosedur operasional baku (SOP)** terkait pengelolaan konten, transaksi, dan administrasi sistem secara resmi.

### 1.2 Deskripsi Umum Sistem

**BUMNag Lubas Mandiri** adalah Badan Usaha Milik Nagari yang berkedudukan di Nagari Lubuk Basung, Kabupaten Agam, Sumatera Barat. Platform digital terintegrasi ini berfungsi sebagai:

| Fungsi | Deskripsi |
|---|---|
| **Portal Informasi Publik** | Publikasi berita, pengumuman, laporan keuangan, dan kegiatan BUMNag kepada masyarakat |
| **Katalog & Toko Online (Kadai)** | Showcase dan penjualan produk-produk dari unit usaha BUMNag secara online |
| **Panel Administrasi** | Pengelolaan seluruh konten, transaksi, pengguna, dan pengaturan sistem oleh admin |
| **Pusat Pelayanan** | Formulir kontak, integrasi WhatsApp, dan asisten AI (chatbot) |

**Fitur Unggulan Sistem:**
- Manajemen berita dan artikel dengan editor teks kaya (WYSIWYG / TinyMCE)
- Katalog produk multi-UMKM dengan sistem keranjang belanja
- Pembayaran digital terintegrasi melalui **Midtrans** (GoPay, ShopeePay, Virtual Account, Kartu Kredit, QRIS)
- Laporan transparansi keuangan yang dapat diunduh publik (PDF)
- Galeri foto dan video kegiatan
- Sistem pendaftaran mitra UMKM mandiri dengan proses verifikasi admin
- Role-Based Access Control (RBAC) untuk keamanan multi-level pengguna
- Asisten AI (Chatbot) berbasis Botpress Webchat v3.6
- Desain responsif yang ramah perangkat mobile

**Tech Stack Sistem:**
- Framework: Laravel 12.x (PHP 8.5+)
- Database: MySQL 8.0
- Payment Gateway: Midtrans Snap API
- Frontend: Tailwind CSS, Alpine.js
- Manajemen Hak Akses: Spatie Laravel Permission (RBAC)
- AI Chatbot: Botpress Webchat v3.6

### 1.3 Deskripsi Dokumen

| Atribut | Detail |
|---|---|
| **Nama Dokumen** | Buku Panduan Pengguna Sistem BUMNag Lubas Mandiri |
| **Nomor Versi** | 1.0 |
| **Tanggal Rilis** | September 2026 |
| **Bahasa** | Bahasa Indonesia |
| **Format** | Markdown (.md) |
| **Penyusun** | Tim Pengembang BUMNag Lubas Mandiri |
| **Lingkup** | Seluruh modul sistem: Frontend publik, Panel Admin, dan Sistem Pemesanan |

> **Catatan:** Dokumen ini BUKAN panduan instalasi atau pengembangan teknis. Untuk dokumentasi teknis, rujuk ke file `README.md` di repositori proyek.

---

## 2. KEBUTUHAN SUMBER DAYA

### 2.1 Perangkat Lunak Pendukung (Software Requirement)

Tidak ada perangkat lunak khusus yang perlu dipasang di perangkat pengguna akhir. Sistem sepenuhnya berbasis web dan hanya memerlukan browser modern.

#### Browser Web yang Didukung

| Browser | Versi Minimum | Status |
|---|---|---|
| Google Chrome | 90+ | **Sangat Direkomendasikan** |
| Mozilla Firefox | 88+ | Direkomendasikan |
| Microsoft Edge | 90+ | Direkomendasikan |
| Apple Safari | 14+ | Direkomendasikan |
| Opera | 76+ | Didukung |
| Internet Explorer | Semua versi | **TIDAK Didukung** |

> **Catatan:** Pastikan JavaScript **diaktifkan** pada browser. Fitur-fitur interaktif seperti editor konten, sistem pembayaran, dan chatbot tidak akan berfungsi tanpa JavaScript.

#### Perangkat Lunak Tambahan (Opsional)

| Perangkat Lunak | Kegunaan |
|---|---|
| Adobe Acrobat Reader / PDF Viewer | Membuka laporan keuangan yang diunduh dalam format PDF |
| Microsoft Excel / Google Sheets | Membuka ekspor data pesanan dalam format CSV |

### 2.2 Perangkat Keras Pendukung (Hardware Requirement)

#### Komputer / Laptop (Diutamakan untuk Admin Panel)

| Komponen | Spesifikasi Minimum | Rekomendasi |
|---|---|---|
| Prosesor | Intel Core i3 / AMD Ryzen 3 | Intel Core i5 / AMD Ryzen 5 ke atas |
| RAM | 4 GB | 8 GB ke atas |
| Resolusi Layar | 1280 x 768 px | 1920 x 1080 px (Full HD) |
| Koneksi Internet | Stabil (minimal 5 Mbps) | 10 Mbps ke atas |

> **Rekomendasi untuk Admin:** Gunakan komputer atau laptop dengan layar minimal 13 inci. Beberapa fitur seperti editor WYSIWYG dan upload gambar kurang optimal pada layar ponsel kecil.

#### Smartphone / Tablet (Untuk Pengunjung Publik)

| Komponen | Spesifikasi |
|---|---|
| Sistem Operasi | Android 8.0+ / iOS 13+ |
| RAM | 2 GB ke atas |
| Browser | Chrome Mobile / Safari Mobile versi terbaru |
| Koneksi | 4G/LTE atau Wi-Fi stabil |

### 2.3 Jaringan Internet (Internet Network)

| Jenis Aktivitas | Kecepatan Minimum | Keterangan |
|---|---|---|
| Browsing halaman publik | 1 Mbps | Halaman dapat dimuat dengan nyaman |
| Mengunduh laporan PDF | 2 Mbps | Tergantung ukuran file |
| Mengunggah gambar (Admin) | 5 Mbps (Upload) | Untuk upload gambar produk, berita, banner |
| Proses pembayaran Midtrans | 3 Mbps stabil | Koneksi tidak stabil dapat menyebabkan kegagalan transaksi |

> **PERINGATAN:** Proses pembayaran melalui Midtrans Snap memerlukan koneksi internet yang **stabil dan tidak terputus**. Jangan menutup jendela browser atau mematikan perangkat selama proses pembayaran berlangsung.

### 2.4 Sumber Daya Manusia

| Peran | Kode Peran | Tanggung Jawab Utama |
|---|---|---|
| **Super Admin** | `super_admin` | Akses penuh ke seluruh sistem, manajemen user, role, dan pengaturan sistem |
| **Admin** | `admin` | Mengelola konten, memverifikasi UMKM, dan memantau transaksi |
| **Content Manager** | `content_manager` | Membuat dan mengedit berita, laporan, promosi, dan galeri |
| **Manager (Mitra)** | `manager` | Mengelola katalog produk dan promosi untuk UMKM yang dikelolanya |
| **User (Pelanggan)** | `user` | Mendaftar akun, berbelanja produk, dan mendaftarkan UMKM |
| **Pengunjung Publik** | - | Melihat informasi, membaca berita, dan berbelanja tanpa login |

---

## 3. MEMULAI APLIKASI

### 3.1 Login Aplikasi

**Langkah-langkah Login:**

1. Buka browser dan navigasikan ke URL login:
   - **Untuk Admin:** `https://lubasmandiri.id/admin/login`
   - **Untuk Pengguna Umum:** `https://lubasmandiri.id/login`

2. Masukkan:
   - **Email:** Alamat email terdaftar di sistem
   - **Password:** Kata sandi akun Anda

3. Klik tombol **"Masuk"** atau **"Login"**.

4. Jika berhasil:
   - **Admin** akan diarahkan ke **Dashboard Admin**
   - **Pengguna biasa** akan diarahkan ke **Halaman Utama**

**Tips Keamanan Login:**
- Password bersifat *case-sensitive* (huruf besar/kecil dibedakan).
- Jangan login dari komputer publik. Jika terpaksa, pastikan **logout** setelah selesai.
- Jangan simpan password di browser pada perangkat yang digunakan bersama.

### 3.2 Daftar Aplikasi

**Langkah Mendaftar Akun Pengguna Baru:**

1. Buka: `https://lubasmandiri.id/register`

2. Isi formulir pendaftaran:

   | Field | Keterangan |
   |---|---|
   | **Nama Lengkap** | Nama asli Anda |
   | **Email** | Alamat email aktif dan valid |
   | **Password** | Minimal 8 karakter (kombinasi huruf dan angka) |
   | **Konfirmasi Password** | Ulangi password yang sama persis |

3. Klik **"Daftar"**. Akun langsung aktif dan dapat digunakan untuk login.

**Mendaftarkan UMKM / Mitra Usaha (Setelah Login):**

1. Akses: `https://lubasmandiri.id/merchant/daftar-umkm`

2. Isi formulir pendaftaran UMKM, meliputi:
   - Nama UMKM dan Nama Nagari
   - Deskripsi, Visi, dan Misi usaha
   - Nomor badan hukum (opsional)
   - Logo dan banner usaha
   - Informasi kontak (telepon, email, alamat)
   - Tautan media sosial (opsional)

3. Klik **"Kirim Pendaftaran"**. Status akan menjadi **"Menunggu Verifikasi"**.

4. Admin akan meninjau permohonan. Setelah disetujui, akun Anda ditingkatkan ke peran **Manager** dan UMKM Anda tampil di platform.

5. Pantau status: `https://lubasmandiri.id/merchant/status-umkm`

### 3.3 Lupa Password

1. Pada halaman login, klik **"Lupa Password?"**.
2. Masukkan **email** terdaftar di sistem lalu klik **"Kirim Tautan Reset"**.
3. Buka email Anda, cari email dari sistem BUMNag, klik tautan **"Reset Password"**.

   > **PERHATIAN:** Tautan hanya berlaku **60 menit**. Jika kedaluwarsa, ulangi prosesnya.

4. Masukkan **password baru** (min. 8 karakter) dan konfirmasinya, lalu klik **"Simpan Password Baru"**.
5. Login kembali menggunakan password baru.

**Jika email reset tidak masuk:**
- Periksa folder **Spam** atau **Junk Mail**.
- Pastikan alamat email yang dimasukkan sudah benar.
- Hubungi administrator sistem jika masalah berlanjut.

---

## 4. PANDUAN WEBSITE PUBLIK

Website publik dapat diakses oleh siapa saja tanpa perlu mendaftar atau login di `https://lubasmandiri.id/`.

### 4.1 Halaman Beranda (Homepage)

Halaman utama menampilkan:
- **Hero Slider:** Banner geser dengan foto kegiatan dan kampanye unggulan BUMNag.
- **Profil Unit Usaha:** Daftar unit usaha BUMNag; klik untuk melihat detail masing-masing.
- **Berita Terbaru:** Cuplikan artikel berita terkini.
- **Promosi Aktif:** Promo produk yang sedang berlangsung.
- **Laporan Terbaru:** Ringkasan laporan transparansi terbaru.
- **Asisten AI (Chatbot):** Tombol chat mengambang di pojok kanan bawah untuk jawaban cepat.

### 4.2 Halaman Tentang Kami

URL: `https://lubasmandiri.id/tentang`

Berisi: Visi dan Misi BUMNag, nilai-nilai organisasi, dan profil pengurus serta struktur organisasi.

### 4.3 Halaman Berita

URL: `https://lubasmandiri.id/berita`

1. Artikel tersedia dalam format kartu dengan gambar, judul, dan kutipan singkat.
2. Klik pada judul atau gambar untuk membaca isi lengkap.
3. Gunakan fitur **pencarian** dan **filter kategori** untuk menemukan berita yang relevan.
4. Setiap artikel menampilkan tanggal publikasi dan nama penulis.

### 4.4 Halaman Laporan Transparansi

URL: `https://lubasmandiri.id/laporan`

1. Daftar laporan ditampilkan dengan judul, periode, dan jenis laporan.
2. Klik pada laporan untuk membuka halaman detailnya.
3. Klik tombol **"Unduh PDF"** untuk mengunduh dokumen laporan.

### 4.5 Halaman Katalog Produk (Kadai)

URL: `https://lubasmandiri.id/katalog`

1. Semua produk dari seluruh unit usaha BUMNag tampil dalam format grid.
2. Gunakan **filter kategori** atau **kotak pencarian** untuk menemukan produk.
3. Klik pada produk untuk melihat detail: deskripsi, harga, stok, dan unit usaha produsen.
4. Pada halaman detail produk:
   - Tentukan **jumlah** yang ingin dipesan
   - Klik **"Tambah ke Keranjang"** untuk menyimpan ke keranjang belanja
   - Klik **"Beli Sekarang"** untuk langsung ke halaman checkout
5. Gulir ke bawah untuk membaca ulasan pelanggan.

### 4.6 Halaman Promosi

URL: `https://lubasmandiri.id/promo`

Menampilkan semua program promosi aktif. Setiap promo menampilkan: harga asli, harga promo, persentase diskon, dan tanggal berakhir. Klik promo untuk melihat detail dan syarat ketentuan.

### 4.7 Halaman Galeri

URL: `https://lubasmandiri.id/galeri`

Koleksi foto dan video dokumentasi kegiatan BUMNag. Klik foto untuk memperbesar tampilan.

### 4.8 Halaman Kontak

URL: `https://lubasmandiri.id/kontak`

1. Isi **nama**, **email**, **nomor telepon** (opsional), dan **pesan**.
2. Klik **"Kirim Pesan"**. Pesan akan ditindaklanjuti sesuai jam kerja.

Atau gunakan tautan **WhatsApp** yang tersedia untuk komunikasi langsung yang lebih cepat.

### 4.9 Halaman Profil Unit Usaha (UMKM)

URL: `https://lubasmandiri.id/umkm/{nama-umkm}`

Menampilkan profil lengkap sebuah unit usaha: visi, misi, sejarah, kontak, dan daftar produk-produknya.

---

## 5. PANDUAN HALAMAN ADMIN

Panel admin hanya dapat diakses oleh pengguna dengan peran: `super_admin`, `admin`, `content_manager`, atau `manager`.

**URL Admin:** `https://lubasmandiri.id/admin`

Setelah login berhasil, Anda masuk ke **Dashboard Admin** yang menampilkan ringkasan statistik sistem. Navigasi utama tersedia di **sidebar** sebelah kiri layar.

### 5.1 Membuat Mitra Baru

> **Peran yang Diperlukan:** `super_admin` atau `admin`

Mitra baru (UMKM) dapat dibuat langsung oleh admin melalui panel admin, atau admin dapat memverifikasi pendaftaran mandiri dari pengguna.

**Navigasi:** Panel Admin > Sidebar > "UMKM" > "Tambah UMKM Baru"
**URL Langsung:** `https://lubasmandiri.id/admin/umkms/create`

**Detail Formulir Mitra Baru:**

**A. Informasi Dasar**

| Field | Wajib | Keterangan |
|---|---|---|
| Nama UMKM | **Ya** | Nama resmi unit usaha |
| Nama Nagari | **Ya** | Nama Nagari tempat usaha berada |
| Tagline | Tidak | Slogan singkat unit usaha (maks. 500 karakter) |
| Status Aktif | Tidak | Centang untuk mengaktifkan UMKM agar tampil di publik |

**B. Deskripsi Usaha**

| Field | Keterangan |
|---|---|
| Tentang Kami | Deskripsi lengkap unit usaha |
| Visi | Pernyataan visi unit usaha |
| Misi | Pernyataan misi unit usaha |
| Nilai-Nilai | Nilai-nilai yang dipegang teguh |
| Sejarah | Latar belakang berdirinya unit usaha |

**C. Informasi Legal**

| Field | Keterangan |
|---|---|
| Nomor Badan Hukum | Nomor SK atau izin resmi (opsional) |
| Tanggal Berdiri | Tanggal pendirian unit usaha |
| Nama Notaris | Nama notaris akta pendirian (opsional) |
| Nomor Akta | Nomor akta notaris (opsional) |

**D. Media / Gambar**

| Field | Format yang Diterima | Ukuran Maks. |
|---|---|---|
| Logo | JPEG, PNG, JPG, SVG, WEBP | 2 MB |
| Banner | JPEG, PNG, JPG, WEBP | 4 MB |

**E. Informasi Kontak**

| Field | Keterangan |
|---|---|
| Alamat | Alamat lengkap kantor/tempat usaha |
| Kode Pos | Kode pos lokasi usaha |
| Telepon | Nomor telepon yang bisa dihubungi |
| Fax | Nomor faks (opsional) |
| Email | Email resmi unit usaha |
| Website | URL website unit usaha (opsional) |

**F. Media Sosial** (semua opsional)

Facebook, Instagram, Twitter/X, YouTube, TikTok, WhatsApp (format: nomor internasional, contoh: 62812xxxxxxx)

**G. Penugasan Manajer**

Pilih **Pengelola (Manager)** dari dropdown. Daftar menampilkan pengguna yang belum menjadi manajer UMKM lain. Setelah UMKM disimpan, pengguna yang dipilih otomatis mendapatkan peran **Manager**.

Klik **"Simpan UMKM"** untuk menyimpan data mitra baru.

---

**Memverifikasi Pendaftaran UMKM Mandiri:**

Navigasi: Panel Admin > "UMKM" > "Pendaftaran Menunggu"
URL Langsung: `https://lubasmandiri.id/admin/umkms/pending`

1. Tersedia daftar UMKM berstatus "Menunggu Verifikasi" yang diurutkan dari yang paling lama menunggu.
2. Klik **"Tinjau"** pada UMKM yang ingin diverifikasi.
3. Periksa semua informasi yang diajukan dengan teliti.
4. Pilih tindakan:
   - **"Setujui"**: UMKM diaktifkan, pengguna yang mendaftar otomatis mendapat peran Manager.
   - **"Tolak"**: Isi alasan penolakan yang jelas, lalu klik "Kirim Penolakan". Pengguna dapat membaca alasan penolakan dan mendaftar ulang dengan perbaikan.

### 5.2 Membuat User Baru

> **Peran yang Diperlukan:** `super_admin` atau `admin`

**Navigasi:** Panel Admin > Sidebar > "Pengguna" > "Tambah User Baru"
**URL Langsung:** `https://lubasmandiri.id/admin/users/create`

**Detail Formulir User Baru:**

| Field | Wajib | Keterangan |
|---|---|---|
| **Nama Lengkap** | **Ya** | Nama lengkap pengguna |
| **Email** | **Ya** | Alamat email unik (belum pernah digunakan di sistem) |
| **Password** | **Ya** | Minimal 8 karakter |
| **Konfirmasi Password** | **Ya** | Harus sama persis dengan password |
| **Peran (Role)** | **Ya** (min. 1) | Pilih satu atau lebih peran dari daftar yang tersedia |
| **Email Terverifikasi** | Tidak | Centang agar email langsung dianggap terverifikasi |

**Pilihan Peran yang Tersedia:**

| Nama Peran | Deskripsi |
|---|---|
| `super_admin` | Akses penuh tanpa batasan ke seluruh sistem |
| `admin` | Mengelola konten dan memverifikasi pendaftaran UMKM |
| `content_manager` | Membuat dan mengedit konten (berita, laporan, promosi, galeri) |
| `manager` | Mengelola katalog produk dan promosi milik UMKM yang dikelolanya |
| `user` | Pengguna biasa / pelanggan |

Klik **"Simpan User"**. User baru langsung dapat login menggunakan email dan password yang ditetapkan.

**Mengelola User yang Sudah Ada:**

Navigasi: Panel Admin > "Pengguna"

Tersedia fitur:
- **Pencarian** berdasarkan nama atau email
- **Filter** berdasarkan peran atau status (aktif / terhapus)
- **Edit** data pengguna (klik tombol Edit / ikon pensil)
- **Hapus** (Soft Delete): Pengguna dapat dipulihkan dari daftar Sampah
- **Hapus Permanen** (Force Delete): Dari daftar Sampah, tidak dapat dipulihkan
- **Bulk Action**: Pilih beberapa pengguna sekaligus untuk dihapus atau dipulihkan

> **Catatan Keamanan:**
> - Admin tidak dapat menghapus akun dirinya sendiri.
> - Super Admin tidak dapat dihapus oleh admin biasa (hanya Super Admin lain yang bisa).

### 5.3 Membuat Berita

> **Peran yang Diperlukan:** `super_admin`, `admin`, atau `content_manager`

**Navigasi:** Panel Admin > Sidebar > "Berita" > "Tambah Berita"
**URL Langsung:** `https://lubasmandiri.id/admin/news/create`

**Detail Formulir Berita:**

**A. Konten Utama**

| Field | Wajib | Keterangan |
|---|---|---|
| **Judul** | **Ya** | Judul berita (maks. 255 karakter). Slug URL dibuat otomatis dari judul. |
| **Kategori** | Tidak | Pilih kategori berita dari dropdown |
| **Kutipan (Excerpt)** | Tidak | Ringkasan singkat yang tampil di daftar berita (maks. 500 karakter) |
| **Konten** | **Ya** | Isi lengkap berita menggunakan editor WYSIWYG TinyMCE |

**B. Menggunakan Editor WYSIWYG (TinyMCE)**

Editor ini memungkinkan pembuatan konten berita yang kaya format:
- Gunakan toolbar untuk memformat teks: **Tebal**, *Miring*, Garis Bawah, Heading (H1-H6), Daftar Berpoin, Daftar Bernomor, Tabel, dll.
- **Menyisipkan Gambar ke Dalam Konten:** Klik ikon gambar di toolbar > Pilih tab "Upload" > Pilih file gambar dari komputer (format: JPG/PNG/WEBP/GIF, maks. 5 MB per gambar). Gambar akan otomatis tersimpan di server.
- **Menyisipkan Tautan:** Sorot teks > Klik ikon tautan > Masukkan URL tujuan.

**C. Gambar Utama (Featured Image)**

- Klik area upload atau seret-lepas file gambar ke area tersebut.
- Format yang didukung: JPEG, PNG, JPG, GIF, WEBP (maks. 2 MB).
- Gambar ini tampil sebagai thumbnail di daftar berita dan header halaman detail berita.

**D. Pengaturan Penerbitan**

| Field | Wajib | Keterangan |
|---|---|---|
| **Status** | **Ya** | `Draft`: Tersimpan, tidak tampil publik. `Published`: Tampil publik. `Archived`: Diarsipkan. |
| **Tanggal Terbit** | Tidak | Diisi otomatis saat status diubah ke Published. Dapat diatur manual untuk penjadwalan. |
| **Berita Unggulan** | Tidak | Centang untuk menandai sebagai berita unggulan (tampil di seksi khusus beranda). |

**E. Pengaturan SEO (Opsional)**

| Field | Keterangan |
|---|---|
| Meta Title | Judul untuk mesin pencari (dapat berbeda dari judul berita) |
| Meta Description | Deskripsi singkat untuk hasil pencarian Google (maks. 500 karakter) |
| Meta Keywords | Kata kunci yang relevan, dipisah koma |

Klik **"Simpan Berita"** untuk menyimpan.

**Tips Penulisan Berita yang Baik:**
- Judul harus menarik, informatif, dan mengandung kata kunci utama.
- Kutipan (excerpt) harus merangkum isi artikel dengan jelas dalam 1-2 kalimat.
- Gunakan Heading 2 (H2) dan Heading 3 (H3) untuk membagi artikel panjang agar mudah dibaca.
- Selalu sertakan gambar utama yang berkualitas baik dan relevan.
- Pastikan informasi yang ditulis akurat dan telah diverifikasi sebelum dipublikasikan.

**Mengelola Berita yang Sudah Ada:**

Navigasi: Panel Admin > "Berita"

Tersedia fitur filter (status, kategori, berita unggulan), pencarian, edit, hapus (soft delete), pulihkan, hapus permanen, dan bulk action untuk beberapa berita sekaligus.

### 5.4 Membuat Katalog Produk

> **Peran yang Diperlukan:** `super_admin`, `admin`, atau `manager` (hanya untuk UMKM miliknya)

**Navigasi:** Panel Admin > Sidebar > "Katalog" > "Tambah Produk"
**URL Langsung:** `https://lubasmandiri.id/admin/catalogs/create`

**Detail Formulir Produk:**

**A. Informasi Dasar Produk**

| Field | Wajib | Keterangan |
|---|---|---|
| **UMKM / Unit Usaha** | **Ya** | Pilih unit usaha produsen. Manager hanya bisa memilih UMKM yang dikelolanya. |
| **Nama Produk** | **Ya** | Nama produk yang tampil di katalog (maks. 255 karakter) |
| **Deskripsi** | Tidak | Deskripsi lengkap: bahan, manfaat, cara penggunaan, dll. |
| **Harga** | Tidak | Harga jual produk dalam Rupiah (kosongkan jika harga fleksibel/negosiasi) |
| **Satuan (Unit)** | Tidak | Satuan produk: Pcs, Kg, Gram, Liter, mL, Pack, Box, Lusin, Unit, Paket |
| **Stok** | **Ya** | Jumlah stok yang tersedia saat ini (minimal 0) |
| **SKU** | Tidak | Kode unik produk untuk inventaris (diisi manual atau otomatis) |

**B. Kategori Produk**

Pilih kategori yang paling sesuai:
- Pertanian | Peternakan | Perikanan | Kerajinan | Kuliner | Jasa | Pariwisata | Lainnya

**C. Gambar Produk**

| Field | Format Diterima | Ukuran Maks. | Keterangan |
|---|---|---|---|
| **Gambar Utama (Featured)** | JPEG, PNG, JPG, WEBP | 2 MB per gambar | Gambar utama yang tampil di daftar katalog dan halaman detail |
| **Galeri Gambar Tambahan** | JPEG, PNG, JPG, WEBP | 2 MB per gambar | Foto produk dari berbagai sudut atau varian (maks. 10 gambar) |

**D. Status Produk**

| Field | Keterangan |
|---|---|
| **Tersedia (Available)** | Centang agar produk dapat dipesan oleh pembeli. Kosongkan untuk menyembunyikan sementara (misal: stok habis, perbaikan data). |
| **Produk Unggulan (Featured)** | Centang untuk menampilkan produk di seksi unggulan di halaman beranda. |

**E. Spesifikasi Teknis (Opsional)**

Masukkan spesifikasi detail produk jika diperlukan (ukuran, berat, material, dll.).

Klik **"Simpan Produk"** untuk menyimpan.

**Memperbarui Stok Secara Cepat:**

Dari halaman daftar katalog, klik tombol **"Update Stok"** (ikon gudang/stok) pada baris produk yang diinginkan untuk memperbarui angka stok tanpa perlu membuka halaman edit produk secara penuh.

**Tindakan Massal (Bulk Action):**

Pilih beberapa produk menggunakan checkbox, lalu pilih aksi:
- Hapus produk terpilih
- Aktifkan / Nonaktifkan ketersediaan
- Tandai / Hapus dari unggulan

### 5.5 Panduan Membuat Promosi

> **Peran yang Diperlukan:** `super_admin`, `admin`, `content_manager`, atau `manager`

**Navigasi:** Panel Admin > Sidebar > "Promosi" > "Tambah Promosi"
**URL Langsung:** `https://lubasmandiri.id/admin/promotions/create`

> **Catatan untuk Manager:** Manager hanya dapat melihat, membuat, dan mengedit promosi yang dibuat oleh dirinya sendiri (terkait UMKM miliknya).

**Detail Formulir Promosi:**

**A. Informasi Utama**

| Field | Wajib | Keterangan |
|---|---|---|
| **Judul Promosi** | **Ya** | Nama event atau judul promosi (maks. 255 karakter) |
| **Jenis Promosi** | **Ya** | Pilih salah satu: Produk / Jasa / Event / Paket |
| **Kategori** | Tidak | Kategori promosi dari daftar yang ada |
| **Kutipan (Excerpt)** | Tidak | Ringkasan singkat promosi (tampil di daftar promo, maks. 500 karakter) |
| **Deskripsi Lengkap** | **Ya** | Penjelasan detail: apa yang ditawarkan, keuntungan, cara memperoleh, dll. |
| **Syarat & Ketentuan** | Tidak | S&K yang berlaku untuk promosi ini |

**B. Informasi Harga & Diskon**

| Field | Keterangan |
|---|---|
| **Harga Asli** | Harga normal sebelum ada diskon (dalam Rupiah) |
| **Harga Promo** | Harga yang harus dibayar pembeli setelah diskon (dalam Rupiah) |
| **Persentase Diskon** | **Dihitung otomatis** berdasarkan Harga Asli dan Harga Promo |

> **TIP PENTING:** Cukup isi **Harga Asli** dan **Harga Promo** - sistem akan **menghitung persentase diskon secara otomatis**.
> Contoh: Harga Asli Rp 200.000, Harga Promo Rp 150.000 → Diskon **25%** terisi otomatis.

**C. Informasi Kontak Promosi (Opsional)**

| Field | Keterangan |
|---|---|
| Nama Kontak / PIC | Nama penanggung jawab yang bisa dihubungi |
| Nomor Telepon | Nomor telepon kontak |
| Email Kontak | Email untuk pertanyaan lebih lanjut |
| Lokasi | Lokasi event atau tempat berlakunya promosi |

**D. Periode Berlaku**

| Field | Keterangan |
|---|---|
| **Tanggal Mulai** | Tanggal promosi mulai berlaku dan tampil ke publik |
| **Tanggal Berakhir** | Tanggal promosi berakhir (harus sama atau setelah tanggal mulai) |

> Promosi yang sudah melewati Tanggal Berakhir akan otomatis tidak tampil di halaman publik, meskipun statusnya masih "Aktif".

**E. Gambar Promosi**

| Field | Format | Ukuran Maks. | Jumlah |
|---|---|---|---|
| Gambar Utama | JPEG, PNG, JPG, GIF, WEBP | 2 MB | 1 gambar |
| Galeri Gambar Tambahan | JPEG, PNG, JPG, GIF, WEBP | 2 MB per gambar | Maks. 10 gambar |

**F. Status Promosi**

| Status | Arti & Kapan Digunakan |
|---|---|
| **Draft** | Promosi disimpan tetapi BELUM tampil ke publik. Gunakan untuk promosi yang sedang disiapkan. |
| **Aktif** | Promosi TAMPIL di halaman publik. Gunakan saat promosi sudah siap ditayangkan. |
| **Kadaluarsa** | Promosi sudah lewat masa berlakunya. Dapat diisi manual atau berubah otomatis. |
| **Diarsipkan** | Promosi disimpan sebagai arsip referensi. Tidak tampil di publik. |

**G. Promosi Unggulan**

Centang **"Promosi Unggulan"** untuk menampilkan promosi ini di seksi khusus di halaman beranda.

Klik **"Simpan Promosi"** untuk menyimpan.

---

## 6. PANDUAN PEMBELIAN PRODUK

Panduan lengkap proses pembelian produk dari awal hingga pembayaran berhasil.

### Langkah 1 - Temukan Produk yang Diinginkan

1. Buka halaman Katalog: `https://lubasmandiri.id/katalog`
2. Gunakan fitur **pencarian** (ketik nama produk) atau **filter kategori** (klik tab kategori yang diinginkan).
3. Klik pada produk untuk membuka halaman detail.

### Langkah 2 - Tambahkan ke Keranjang

1. Pada halaman detail produk, pastikan produk dalam status **"Tersedia"** dan stok mencukupi.
2. Tentukan **jumlah** yang ingin dibeli menggunakan input angka atau tombol +/-.
3. Pilih salah satu:
   - Klik **"Tambah ke Keranjang"** → Produk ditambahkan, Anda dapat melanjutkan berbelanja.
   - Klik **"Beli Sekarang"** → Produk ditambahkan dan langsung diarahkan ke halaman Checkout.
4. Anda dapat menambahkan produk dari **UMKM yang berbeda** ke dalam satu keranjang.

### Langkah 3 - Tinjau Keranjang Belanja

1. Akses keranjang: `https://lubasmandiri.id/orders/cart` atau klik ikon keranjang di navbar.
2. Halaman keranjang menampilkan:
   - Semua produk yang dipilih dengan nama, harga satuan, jumlah, dan subtotal.
   - Total keseluruhan semua produk.
3. Anda dapat:
   - **Mengubah jumlah**: Edit angka pada kolom jumlah lalu klik "Update Keranjang".
   - **Menghapus produk**: Klik ikon hapus (tempat sampah) pada baris produk.
4. Jika sudah sesuai, klik **"Lanjut ke Checkout"**.

### Langkah 4 - Isi Data Pengiriman (Halaman Checkout)

Isi semua field berikut dengan data yang **benar dan lengkap**:

| Field | Wajib | Contoh Isian |
|---|---|---|
| **Nama Lengkap** | **Ya** | Budi Santoso |
| **Email** | **Ya** | budi@gmail.com |
| **Nomor Telepon** | **Ya** | 0812-3456-7890 |
| **Alamat Lengkap** | **Ya** | Jl. Merdeka No. 10, RT 01/RW 02 |
| **Kota** | **Ya** | Padang |
| **Kode Pos** | **Ya** | 25118 |
| **Catatan untuk Penjual** | Tidak | Tolong dibungkus rapi |

**Ringkasan Biaya yang Akan Ditampilkan:**

| Komponen Biaya | Keterangan |
|---|---|
| Subtotal Produk | Total harga semua produk dalam keranjang |
| Pajak (PPN 10%) | 10% dari nilai subtotal produk |
| Ongkos Kirim | Biaya pengiriman tetap **Rp 25.000** |
| **TOTAL PEMBAYARAN** | **Subtotal + Pajak + Ongkos Kirim** |

Setelah semua data terisi, klik **"Lanjut ke Pembayaran"** untuk melanjutkan ke tahap pembayaran.

### Langkah 5 - Pembayaran via Midtrans Snap

1. Jendela/popup pembayaran **Midtrans Snap** akan muncul secara otomatis.
2. Pilih **metode pembayaran** yang tersedia:

   | Kategori | Metode Pembayaran |
   |---|---|
   | **E-Wallet** | GoPay, ShopeePay, OVO, Dana |
   | **Transfer Bank (Virtual Account)** | BCA, BNI, BRI, Mandiri, Permata, dll. |
   | **Kartu Kredit / Debit** | Visa, Mastercard, JCB |
   | **QRIS** | Scan dari aplikasi dompet digital apapun |
   | **Gerai Ritel** | Indomaret, Alfamart |

3. Ikuti instruksi pembayaran yang ditampilkan sesuai metode yang dipilih.
4. Setelah pembayaran **dikonfirmasi berhasil**, Anda akan diarahkan ke halaman konfirmasi pesanan.

> **PERINGATAN PENTING:**
> - **JANGAN** menutup browser, tab, atau mematikan perangkat selama proses pembayaran berlangsung.
> - **JANGAN** menekan tombol Back/Kembali browser saat pembayaran sedang diproses.
> - Sistem memiliki mekanisme keamanan untuk mencegah pembayaran ganda. Jika koneksi terputus dan Anda membuka kembali halaman checkout, sistem akan menggunakan token pembayaran yang sama (tidak membuat pesanan baru) jika keranjang belum berubah.

### Langkah 6 - Konfirmasi Pesanan

Setelah pembayaran berhasil:
- Anda akan diarahkan ke **halaman konfirmasi** yang menampilkan nomor pesanan dan status pembayaran **"Berhasil"**.
- **Email konfirmasi** akan dikirimkan ke alamat email yang Anda masukkan saat checkout. Periksa juga folder Spam jika tidak masuk ke kotak utama.
- **Catat nomor pesanan Anda** untuk keperluan komunikasi dengan penjual terkait pengiriman.

**Jika Pembayaran Gagal atau Kedaluwarsa:**
- Anda akan diarahkan ke halaman notifikasi kegagalan.
- Hubungi admin BUMNag melalui WhatsApp atau halaman Kontak dengan menyertakan nomor pesanan Anda untuk mendapatkan bantuan lebih lanjut.

---

## 7. PANDUAN MENERIMA PESANAN

Panduan ini untuk **Admin** dan **Manager UMKM** dalam memantau dan mengelola pesanan yang masuk.

### 7.1 Mengakses Daftar Pesanan

**Navigasi:** Panel Admin > Sidebar > "Pesanan"
**URL Langsung:** `https://lubasmandiri.id/admin/orders`

**Penting - Batasan Akses berdasarkan Peran:**
- **Super Admin / Admin:** Dapat melihat dan mengelola **semua** pesanan dari semua UMKM.
- **Manager:** Hanya dapat melihat pesanan yang mengandung **minimal satu produk dari UMKM miliknya**.

### 7.2 Dashboard Statistik Pesanan

Bagian atas halaman menampilkan kartu statistik ringkasan:
- **Total Pesanan:** Jumlah semua pesanan yang pernah masuk
- **Pesanan Pending:** Jumlah pesanan yang menunggu pembayaran
- **Pesanan Sukses:** Jumlah pesanan yang pembayarannya berhasil (status: paid/success)
- **Pesanan Gagal/Batal:** Jumlah pesanan yang gagal atau dibatalkan
- **Total Pendapatan:** Akumulasi nilai pesanan yang berhasil dibayar

### 7.3 Mencari dan Memfilter Pesanan

Gunakan panel filter yang tersedia untuk menemukan pesanan spesifik:

| Filter | Cara Penggunaan |
|---|---|
| **Pencarian** | Ketik nomor pesanan, nama pelanggan, atau email pelanggan |
| **Filter Status** | Pilih dari dropdown: Semua / Pending / Paid / Success / Failed / Cancelled / Refunded |
| **Filter Tanggal Dari** | Tanggal awal rentang pencarian pesanan |
| **Filter Tanggal Sampai** | Tanggal akhir rentang pencarian pesanan |

### 7.4 Memahami Status Pesanan

| Status | Warna Indikator | Penjelasan | Tindakan yang Disarankan |
|---|---|---|---|
| **pending** | Kuning | Pesanan dibuat, menunggu pembayaran pelanggan | Tunggu konfirmasi dari Midtrans atau hubungi pelanggan |
| **paid / success** | Hijau | Pembayaran telah dikonfirmasi berhasil | Siapkan produk untuk pengiriman |
| **failed** | Merah | Pembayaran gagal diproses | Hubungi pelanggan jika diperlukan |
| **cancelled** | Abu-abu | Pesanan dibatalkan atau kadaluarsa | Tidak perlu tindakan lebih lanjut |
| **refunded** | Biru | Pembayaran dikembalikan ke pelanggan | Pastikan proses refund selesai |

### 7.5 Melihat Detail Pesanan

1. Klik pada **nomor pesanan** atau tombol **"Lihat Detail"** pada baris pesanan yang diinginkan.
2. Halaman detail menampilkan informasi lengkap:
   - **Data Pelanggan:** Nama, email, telepon, dan alamat pengiriman lengkap.
   - **Item Pesanan:** Tabel daftar produk yang dipesan, lengkap dengan harga satuan, jumlah, dan subtotal masing-masing item.
   - **Rincian Biaya:** Subtotal produk, pajak 10%, ongkos kirim, dan total pembayaran.
   - **Status Pembayaran Midtrans:** Jika pesanan masih berstatus "pending", sistem akan secara otomatis memeriksa status terkini dari Midtrans API dan menampilkannya di halaman ini.
   - **Catatan Pesanan:** Catatan dari pelanggan dan catatan admin yang telah dimasukkan sebelumnya.
   - **Nomor Transaksi Midtrans:** ID transaksi dari gateway pembayaran (setelah pembayaran berhasil).

### 7.6 Memperbarui Status Pesanan Secara Manual

Admin dan Manager terkait dapat memperbarui status pesanan secara manual jika diperlukan (misalnya: setelah verifikasi pembayaran manual, atau pembatalan atas permintaan pelanggan).

**Langkah-langkah:**

1. Buka halaman **detail pesanan** yang ingin diperbarui.
2. Cari bagian **"Update Status Pesanan"**.
3. Pilih **status baru** dari dropdown yang tersedia:
   - `pending` → `paid` → `success` → `failed` → `cancelled` → `refunded`
4. Isi **catatan admin** (opsional namun sangat disarankan) untuk menjelaskan alasan perubahan status. Contoh: "Pembayaran dikonfirmasi melalui transfer manual BCA oleh pelanggan."
5. Klik **"Perbarui Status"**.
6. Sistem akan menyimpan log perubahan: status lama → status baru, waktu perubahan, dan identitas admin yang melakukan perubahan.

> **PERINGATAN:** Perubahan status pesanan bersifat permanen dan tidak dapat diundur secara otomatis. Selalu pastikan perubahan status sesuai kondisi aktual sebelum menekan tombol konfirmasi.

### 7.7 Mengekspor Data Pesanan (Format CSV)

Fitur ekspor sangat berguna untuk keperluan pembukuan, audit, atau analisis penjualan.

**Langkah-langkah:**

1. Buka halaman daftar pesanan: `https://lubasmandiri.id/admin/orders`
2. Terapkan filter yang diinginkan (status, rentang tanggal, atau pencarian) terlebih dahulu.
3. Klik tombol **"Ekspor CSV"** di bagian atas halaman.
4. File CSV akan langsung diunduh ke perangkat Anda. Nama file mencerminkan filter yang aktif dan waktu ekspor. Contoh: `orders_success_from2026-01-01_to2026-09-30_20260924_153022.csv`

**Isi File CSV yang Diekspor:**

Setiap baris mewakili satu pesanan, dengan kolom:
- Nomor Pesanan | Nama Pelanggan | Email | Telepon | Kota | Subtotal | Pajak | Ongkir | Total | Status | Tanggal

Buka file menggunakan **Microsoft Excel** atau **Google Sheets** untuk analisis lebih lanjut.

---

## 8. TANYA JAWAB DAN PEMECAHAN MASALAH PENGGUNA

### 8.1 FAQ untuk Pengunjung & Pelanggan

**T: Apakah saya harus membuat akun untuk bisa berbelanja?**
J: Tidak wajib. Anda dapat menelusuri katalog dan melihat produk tanpa akun. Namun, untuk melakukan pembelian, disarankan memiliki akun agar konfirmasi pesanan terkirim dengan baik dan riwayat transaksi tersimpan untuk referensi Anda.

---

**T: Bagaimana cara mengetahui status pesanan saya?**
J: Setelah pembayaran berhasil, email konfirmasi dikirim ke alamat email yang Anda masukkan saat checkout. Email ini berisi nomor pesanan dan status awal. Simpan nomor pesanan Anda dan hubungi admin via WhatsApp atau halaman Kontak untuk update status pengiriman, dengan menyertakan nomor pesanan.

---

**T: Saya sudah membayar tetapi status pesanan masih "Pending". Apa yang harus dilakukan?**
J: Jangan panik. Ini bisa terjadi karena:
1. **Pemrosesan masih berlangsung:** Beberapa metode pembayaran (terutama Virtual Account/transfer bank) memerlukan waktu 1x24 jam untuk konfirmasi. Tunggu dan periksa ulang.
2. **Koneksi terputus:** Konfirmasi pembayaran belum diterima server. Biasanya teratasi otomatis dalam 1 jam.
3. **Jika lebih dari 24 jam masih Pending:** Hubungi admin BUMNag melalui WhatsApp atau halaman Kontak. Sertakan: Nomor Pesanan, Metode Pembayaran, dan Bukti Pembayaran (screenshot).

---

**T: Bisakah saya membatalkan atau mengubah pesanan setelah membayar?**
J: Pembatalan atau perubahan pesanan setelah pembayaran berhasil harus diajukan langsung kepada admin BUMNag melalui kontak resmi. Kebijakan pembatalan dan pengembalian dana (refund) tergantung pada kondisi produk dan kesepakatan dengan unit usaha terkait.

---

**T: Produk yang ingin saya beli stoknya habis. Apa yang bisa dilakukan?**
J: Anda dapat menghubungi admin atau unit usaha terkait melalui halaman Kontak atau WhatsApp untuk menanyakan ketersediaan stok berikutnya.

---

**T: Apakah produk yang dijual di platform ini asli dan terpercaya?**
J: Ya. Semua produk berasal dari unit-unit usaha yang telah diverifikasi oleh tim admin BUMNag Lubas Mandiri. Setiap UMKM melalui proses validasi data dan kelayakan sebelum produknya ditampilkan di katalog.

---

### 8.2 FAQ untuk Admin & Manager

**T: Saya tidak bisa login ke panel admin walaupun sudah coba beberapa kali.**
J: Periksa secara berurutan:
1. Pastikan URL yang diakses: `https://lubasmandiri.id/admin/login` (bukan URL login pengguna biasa).
2. Periksa kembali email dan password. Password bersifat case-sensitive (huruf besar/kecil dibedakan).
3. Coba gunakan fitur **"Lupa Password"** untuk mereset password melalui email.
4. Kosongkan cache dan cookie browser, lalu coba login kembali.
5. Jika masih gagal, hubungi Super Admin — akun Anda mungkin telah dinonaktifkan.

---

**T: Gambar yang saya unggah tidak muncul di website publik.**
J: Cek hal berikut:
1. Pastikan format file yang diunggah adalah JPG, PNG, atau WEBP.
2. Pastikan ukuran file tidak melebihi batas maksimum yang tertera di formulir (biasanya 2-4 MB).
3. Pastikan koneksi internet stabil saat proses upload. Jika upload gagal di tengah jalan, coba ulangi.
4. Jika gambar berhasil disimpan tapi tidak tampil, hubungi Super Admin untuk memeriksa konfigurasi `storage:link` di server.

---

**T: Perubahan konten yang saya simpan tidak langsung muncul di website publik. Kenapa?**
J: Sistem menggunakan mekanisme **caching** untuk meningkatkan kecepatan loading halaman. Data di-cache selama 5-60 menit. Tunggu beberapa menit dan refresh halaman. Jika lebih dari 30 menit belum berubah, minta Super Admin untuk membersihkan cache melalui panel admin (Settings > System > Clear Cache) atau menjalankan perintah `php artisan optimize:clear` di server.

---

**T: Sebagai Manager, saya tidak bisa melihat semua pesanan — hanya sebagian yang tampil.**
J: Ini adalah perilaku yang benar dan disengaja. Sebagai Manager, Anda hanya memiliki hak akses untuk melihat pesanan yang mengandung produk dari UMKM yang Anda kelola. Hal ini untuk menjaga privasi data antar unit usaha. Jika Anda perlu mengakses data pesanan dari UMKM lain, hubungi Admin.

---

**T: Bagaimana cara mengubah status berita dari Draft menjadi Published?**
J: Ada dua cara:
1. **Cara cepat dari daftar:** Di halaman daftar berita, klik tombol "Edit" pada berita yang diinginkan > Ubah dropdown "Status" dari "Draft" menjadi "Published" > Klik "Simpan Berita".
2. **Bulk action:** Centang beberapa berita sekaligus di halaman daftar > Pilih aksi "Publikasikan" dari dropdown bulk action > Klik "Jalankan".

---

**T: Bagaimana cara menghapus gambar dari galeri produk tanpa menghapus produknya?**
J: Buka halaman **Edit Produk** (Admin > Katalog > klik "Edit" pada produk). Di bagian galeri gambar, setiap thumbnail gambar memiliki tombol "Hapus" (ikon X atau tong sampah). Klik tombol hapus pada gambar yang ingin dihapus, lalu klik "Simpan Produk". Gambar yang dipilih akan dihapus dari server secara permanen.

---

## 9. KEAMANAN AKUN DAN PRAKTIK BAIK PENGGUNA

### 9.1 Panduan Membuat Password yang Kuat

Password yang baik adalah garis pertahanan pertama keamanan akun Anda. Ikuti panduan berikut:

| Kriteria | Contoh Baik | Contoh Buruk |
|---|---|---|
| Panjang minimal 8 karakter | `BuMnAg@2026!` | `bumnag` |
| Kombinasi huruf besar + kecil | `BuMnAg` | `bumnag` |
| Mengandung angka | `BuMnAg2026` | `BuMnAg` |
| Mengandung simbol/karakter khusus | `BuMnAg@2026!` | `BuMnAg2026` |
| Tidak mudah ditebak | `Lb@M4nd1r1!` | `123456` atau `password` |

**Aturan Password:**
- Ganti password secara berkala, minimal setiap **3 bulan** untuk akun admin.
- **Jangan gunakan password yang sama** untuk beberapa akun/layanan berbeda.
- **Jangan pernah membagikan password** kepada siapapun, termasuk sesama staf atau admin lain.
- Setiap pengguna harus memiliki akun dan password **masing-masing yang unik**.
- Segera ganti password jika Anda curiga akun telah diakses pihak tidak berwenang.

### 9.2 Keamanan Sesi Login

- Selalu klik tombol **"Logout"** setelah selesai menggunakan sistem, terutama:
  - Pada komputer yang digunakan bersama (kantor, warnet, dsb.)
  - Pada perangkat milik orang lain
  - Setelah selesai sesi panjang di luar jam kerja
- **Jangan simpan password** di browser pada perangkat yang digunakan bersama atau yang tidak Anda percaya.
- Jika Anda mencurigai sesi Anda dibajak, segera ganti password dan hubungi Super Admin.

### 9.3 Keamanan Transaksi Pembayaran

- **Selalu bertransaksi hanya melalui halaman resmi** sistem BUMNag Lubas Mandiri (`lubasmandiri.id`).
- Perhatikan bahwa URL halaman pembayaran berasal dari domain **midtrans.com** atau subdomain resminya — ini adalah gateway pembayaran yang sah dan aman.
- **WASPADA PENIPUAN:** BUMNag Lubas Mandiri **TIDAK PERNAH** meminta pembayaran melalui:
  - Transfer langsung ke nomor rekening pribadi admin/penjual
  - Aplikasi chat (WhatsApp, Telegram, dll.) tanpa konfirmasi dari sistem
  - Nomor rekening yang dikirimkan melalui SMS atau media sosial
- Simpan **bukti pembayaran** (screenshot halaman konfirmasi dan email) hingga produk diterima dalam kondisi baik.

### 9.4 Praktik Baik Pengelolaan Sistem (untuk Admin)

**Prinsip Hak Akses Minimal (Least Privilege):**
Berikan peran (role) kepada pengguna sesuai dengan kebutuhan kerjanya saja. Jangan memberikan peran Super Admin atau Admin kepada pengguna yang hanya perlu mengelola konten — berikan peran Content Manager saja.

**Audit Akun Pengguna Secara Berkala:**
Minimal setiap 3 bulan, Super Admin perlu meninjau daftar pengguna aktif dan:
- Nonaktifkan/hapus akun karyawan yang sudah tidak bekerja.
- Verifikasi apakah peran setiap pengguna masih sesuai dengan tanggung jawabnya.

**Backup Data Rutin:**
Super Admin bertanggung jawab untuk melakukan backup database secara rutin melalui menu **Panel Admin > Database > Buat Backup**. Unduh dan simpan file backup di tempat yang aman di luar server (external drive, cloud storage).

**Pengunggahan File yang Aman:**
- Hanya unggah gambar dari sumber yang terpercaya dan telah diperiksa (bukan gambar asing dari internet).
- Sistem hanya menerima format gambar (JPG, PNG, WEBP) dan PDF — jangan mencoba mengunggah format lain.

**Jangan Sembunyikan Kesalahan:**
Jika terjadi kesalahan input data (misalnya salah mengubah status pesanan), jangan mencoba menutupinya. Segera laporkan ke Super Admin atau atasan Anda disertai penjelasan kejadian dan tindakan koreksi yang diperlukan. Semua perubahan penting tercatat di log sistem.

### 9.5 Prosedur Pelaporan Insiden Keamanan

Jika Anda menemukan atau mencurigai adanya insiden keamanan (akun diretas, akses tidak sah, data bocor, dll.), lakukan langkah berikut **secepat mungkin**:

1. **Ganti password akun Anda** sesegera mungkin.
2. **Hubungi Super Admin** secara langsung (telepon/tatap muka) - jangan melalui email atau aplikasi chat yang mungkin sudah dikompromikan.
3. **Dokumentasikan** semua gejala dan bukti yang Anda temukan: waktu kejadian, tangkapan layar, aktivitas mencurigakan, dll.
4. **Jangan coba-coba "memperbaiki"** insiden keamanan sendiri tanpa arahan dari tim teknis yang berwenang.
5. Tunggu instruksi dari Super Admin atau tim teknis sebelum mengambil tindakan lebih lanjut.

---

## Lampiran A - Daftar URL Aplikasi

### A.1 URL Frontend (Publik - Dapat Diakses Tanpa Login)

| Halaman | URL |
|---|---|
| Beranda Utama | `https://lubasmandiri.id/` |
| Tentang Kami | `https://lubasmandiri.id/tentang` |
| Daftar Berita | `https://lubasmandiri.id/berita` |
| Detail Berita | `https://lubasmandiri.id/berita/{slug-berita}` |
| Laporan Transparansi | `https://lubasmandiri.id/laporan` |
| Detail Laporan | `https://lubasmandiri.id/laporan/{slug-laporan}` |
| Katalog Produk (Kadai) | `https://lubasmandiri.id/katalog` |
| Detail Produk | `https://lubasmandiri.id/katalog/{slug-produk}` |
| Halaman Promosi | `https://lubasmandiri.id/promo` |
| Detail Promosi | `https://lubasmandiri.id/promo/{slug-promosi}` |
| Galeri Foto & Video | `https://lubasmandiri.id/galeri` |
| Profil UMKM | `https://lubasmandiri.id/umkm/{slug-umkm}` |
| Kontak | `https://lubasmandiri.id/kontak` |

### A.2 URL Autentikasi

| Halaman | URL |
|---|---|
| Login Pengguna Umum | `https://lubasmandiri.id/login` |
| Daftar Akun Baru | `https://lubasmandiri.id/register` |
| Lupa Password | `https://lubasmandiri.id/forgot-password` |
| Daftar UMKM / Mitra | `https://lubasmandiri.id/merchant/daftar-umkm` |
| Status Pendaftaran UMKM | `https://lubasmandiri.id/merchant/status-umkm` |

### A.3 URL Keranjang & Pemesanan (Pengguna Login)

| Halaman | URL |
|---|---|
| Keranjang Belanja | `https://lubasmandiri.id/orders/cart` |
| Checkout | `https://lubasmandiri.id/orders/checkout` |
| Detail Pesanan | `https://lubasmandiri.id/orders/{id-pesanan}` |

### A.4 URL Panel Admin (Perlu Login Sebagai Admin)

| Modul | URL Admin |
|---|---|
| Login Admin | `https://lubasmandiri.id/admin/login` |
| Dashboard Utama | `https://lubasmandiri.id/admin` |
| Manajemen Berita | `https://lubasmandiri.id/admin/news` |
| Buat Berita Baru | `https://lubasmandiri.id/admin/news/create` |
| Manajemen Laporan | `https://lubasmandiri.id/admin/reports` |
| Manajemen Promosi | `https://lubasmandiri.id/admin/promotions` |
| Manajemen Galeri | `https://lubasmandiri.id/admin/galleries` |
| Manajemen Katalog Produk | `https://lubasmandiri.id/admin/catalogs` |
| Buat Produk Baru | `https://lubasmandiri.id/admin/catalogs/create` |
| Manajemen UMKM | `https://lubasmandiri.id/admin/umkms` |
| Buat UMKM Baru | `https://lubasmandiri.id/admin/umkms/create` |
| UMKM Menunggu Verifikasi | `https://lubasmandiri.id/admin/umkms/pending` |
| Manajemen Pesanan | `https://lubasmandiri.id/admin/orders` |
| Manajemen Pengguna | `https://lubasmandiri.id/admin/users` |
| Buat Pengguna Baru | `https://lubasmandiri.id/admin/users/create` |
| Manajemen Role | `https://lubasmandiri.id/admin/roles` |
| Manajemen Permission | `https://lubasmandiri.id/admin/permissions` |
| Manajemen Kategori | `https://lubasmandiri.id/admin/categories` |
| Ulasan Produk | `https://lubasmandiri.id/admin/reviews` |
| Pesan Kontak Masuk | `https://lubasmandiri.id/admin/contacts` |
| Pengaturan Website | `https://lubasmandiri.id/admin/settings` |
| Pengaturan Beranda/Slider | `https://lubasmandiri.id/admin/homepage-settings` |
| Database & Backup | `https://lubasmandiri.id/admin/database` |

> **Catatan Pengembang:** Untuk lingkungan lokal/development, ganti `https://lubasmandiri.id` dengan `http://localhost:8000`.

---

## Lampiran B - Akun Default dan Peran Pengguna

### B.1 Akun Default Sistem

> **!!! PERINGATAN KEAMANAN KRITIS !!!**
> Akun default di bawah ini hanya disediakan untuk kebutuhan **pertama kali setup sistem** dan **lingkungan pengembangan (development)**. **WAJIB segera mengganti password** setelah berhasil login pertama kali di lingkungan production (server live). Kegagalan mengganti password default merupakan risiko keamanan yang serius.

| Peran | Email Default | Password Default |
|---|---|---|
| **Super Admin** | `admin@example.com` | `password` |

### B.2 Penjelasan Lengkap Setiap Peran

**super_admin (Super Administrator)**
- Memiliki akses **penuh dan tanpa batasan** ke seluruh modul sistem.
- Satu-satunya peran yang dapat mengelola Roles & Permissions (menambah/mengubah/menghapus definisi peran dan izin).
- Dapat mengakses pengaturan sistem tingkat lanjut (Settings, Database, Backup).
- Dapat menghapus akun admin lain termasuk sesama Super Admin.

**admin (Administrator)**
- Akses ke hampir semua modul kecuali manajemen Role & Permission dan pengaturan sistem lanjutan.
- Dapat memverifikasi/menolak pendaftaran UMKM dari pengguna mandiri.
- Dapat melihat dan mengelola semua pesanan dari semua UMKM.
- Dapat mengelola semua pengguna kecuali Super Admin.

**content_manager (Manajer Konten)**
- Fokus pada pengelolaan konten: Berita, Laporan, Promosi, Galeri, dan Kategori.
- Tidak memiliki akses ke modul Pesanan, UMKM, atau Pengguna.
- Cocok untuk staf editorial atau tim komunikasi BUMNag.

**manager (Manajer UMKM/Mitra)**
- Hanya memiliki akses ke data yang berkaitan dengan UMKM yang mereka kelola.
- Dapat membuat dan mengedit katalog produk UMKM miliknya.
- Dapat membuat dan mengedit promosi yang berkaitan dengan UMKM miliknya.
- Hanya dapat melihat pesanan yang mengandung produk dari UMKM miliknya.
- Diberikan secara otomatis saat UMKM disetujui oleh admin.

**user (Pengguna Umum/Pelanggan)**
- Peran default untuk semua pengguna yang mendaftar mandiri.
- Dapat mengakses fitur publik website dan melakukan pembelian produk.
- Dapat mendaftarkan UMKM (akan diverifikasi oleh admin terlebih dahulu).
- Tidak memiliki akses ke panel admin.

### B.3 Matriks Akses Lengkap

| Modul / Fitur | super_admin | admin | content_manager | manager | user |
|---|---|---|---|---|---|
| **Dashboard Admin** | Penuh | Penuh | Terbatas | Terbatas | Tidak |
| **Berita** (CRUD) | Penuh | Penuh | Penuh | Tidak | Tidak |
| **Laporan** (CRUD) | Penuh | Penuh | Penuh | Tidak | Tidak |
| **Promosi** (CRUD) | Penuh | Penuh | Penuh | Miliknya | Tidak |
| **Galeri** (CRUD) | Penuh | Penuh | Penuh | Tidak | Tidak |
| **Katalog Produk** (CRUD) | Penuh | Penuh | Tidak | Miliknya | Tidak |
| **UMKM** (CRUD + Verifikasi) | Penuh | Penuh | Tidak | Tidak | Tidak |
| **Pesanan** (Lihat + Kelola) | Semua | Semua | Tidak | Miliknya | Tidak |
| **Ekspor CSV Pesanan** | Ya | Ya | Tidak | Miliknya | Tidak |
| **Pengguna** (CRUD) | Penuh | Penuh (kecuali SA) | Tidak | Tidak | Tidak |
| **Role & Permission** | Penuh | Tidak | Tidak | Tidak | Tidak |
| **Kategori** (CRUD) | Penuh | Penuh | Penuh | Tidak | Tidak |
| **Ulasan Produk** (Moderasi) | Penuh | Penuh | Tidak | Miliknya | Tidak |
| **Pesan Kontak** | Penuh | Penuh | Tidak | Tidak | Tidak |
| **Pengaturan Website** | Penuh | Tidak | Tidak | Tidak | Tidak |
| **Database & Backup** | Penuh | Tidak | Tidak | Tidak | Tidak |
| **Berbelanja (Frontend)** | Ya | Ya | Ya | Ya | Ya |
| **Daftar UMKM (Frontend)** | Ya | Ya | Ya | Ya | Ya |

*Keterangan: "Penuh" = Create, Read, Update, Delete. "Miliknya" = Hanya data yang berkaitan dengan UMKM yang dikelola. "Tidak" = Tidak ada akses.*

---

## Informasi Perubahan Dokumen

| Versi | Tanggal Rilis | Penulis | Ringkasan Perubahan |
|---|---|---|---|
| **1.0** | September 2026 | Tim Pengembang BUMNag | Rilis perdana dokumen panduan pengguna. Mencakup panduan lengkap seluruh modul: website publik, panel admin, sistem pemesanan dan pembayaran, FAQ & troubleshooting, panduan keamanan, dan lampiran referensi lengkap. |

---

*Dokumen ini adalah milik resmi BUMNag Lubas Mandiri.*
*Dilarang mendistribusikan atau memodifikasi tanpa izin tertulis dari pihak yang berwenang.*

**Kontak Dukungan:**
- Email: admin@lubasmandiri.id
- Website: https://lubasmandiri.id

*Dikembangkan oleh: Febryan Al Zaqri - Developer & System Architect BUMNag Lubas Mandiri*
