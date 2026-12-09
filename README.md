# UIN Mart

UIN Mart merupakan aplikasi marketplace berbasis web yang dirancang untuk mendukung kegiatan jual beli di lingkungan UIN Imam Bonjol Padang. Mahasiswa dapat mencari produk, melakukan pemesanan, dan mengajukan pendaftaran sebagai penjual.

## Fitur Utama

- **Pembeli:** pencarian dan kategori produk, keranjang, checkout, riwayat pesanan, dan profil.
- **Penjual:** pengajuan akun penjual, pengelolaan produk dan foto, pesanan masuk, serta menu keuangan sesuai konfigurasi aplikasi.
- **Admin:** pengelolaan produk, persetujuan penjual dan produk, pesanan, diskon, voucher, dan laporan.

## Teknologi

Laravel (PHP), MySQL, Blade, CSS, JavaScript, Vite, dan Swup. Integrasi pembayaran menggunakan Midtrans sesuai konfigurasi lingkungan.

## Persyaratan Instalasi

- PHP dengan versi dan ekstensi yang sesuai dengan `composer.json`.
- Composer, Node.js, npm, dan Git.
- MySQL atau MariaDB yang kompatibel dengan skema aplikasi (misalnya melalui XAMPP).

## Panduan Instalasi Lokal

1. Clone repository dan masuk ke direktori proyek:

   ```bash
   git clone https://github.com/SAFIY24/uin-mart.git
   cd uin-mart
   composer install
   npm ci
   ```

2. Salin `.env.example` menjadi `.env` (PowerShell):

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Jalankan MySQL melalui XAMPP, lalu buat database kosong bernama `uin_mart` di phpMyAdmin.

4. Sesuaikan konfigurasi `.env` lokal:

   ```env
   APP_ENV=local
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uin_mart
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan username dan password dengan konfigurasi MySQL masing-masing. Jangan unggah `.env` ke GitHub.

5. Siapkan database menggunakan salah satu cara berikut:

   - **Migrasi:** jalankan `php artisan migrate`. Jika proyek menyediakan seeder yang sesuai, jalankan `php artisan db:seed`.
   - **Impor SQL:** apabila tersedia `database/uin_mart.sql` yang sudah disanitasi, pilih database kosong melalui phpMyAdmin, buka tab Import, pilih file SQL, lalu jalankan impor. Periksa status migrasi dengan `php artisan migrate:status` sebelum menjalankan migrasi tambahan.

   Jangan mengimpor database produksi berisi data pribadi atau menjalankan `migrate:fresh` pada database yang berisi data penting.

6. Siapkan aset dan jalankan aplikasi:

   ```bash
   php artisan storage:link
   npm run build
   php artisan serve
   ```

7. Buka http://127.0.0.1:8000 di browser. Untuk pengembangan frontend, `npm run dev` dapat dijalankan pada terminal terpisah.

## Penggunaan Singkat

Pembeli memilih produk, menambahkannya ke keranjang, melakukan checkout, dan memeriksa riwayat pesanan. Calon penjual mengajukan pendaftaran, kemudian mengelola produk setelah disetujui admin. Admin mengelola persetujuan, promosi, dan laporan melalui panel admin.

## Konfigurasi Pembayaran dan Gambar

- Gunakan kredensial Midtrans sandbox milik pengembang sendiri untuk pengujian. Jangan menyimpan server key dalam repository.
- Foto produk yang disimpan pada storage tidak otomatis ikut terunduh dari Git apabila dikecualikan melalui `.gitignore`. Unggah foto contoh melalui aplikasi untuk pengujian.
- Konfigurasi hosting dapat berbeda dari konfigurasi lokal. File yang diubah langsung pada hosting perlu disinkronkan kembali dengan source code sebelum rilis berikutnya.

## Pemeriksaan Setelah Instalasi

- [ ] Halaman Beranda dapat dibuka.
- [ ] Registrasi dan login dapat digunakan.
- [ ] Produk dan foto dapat ditampilkan.
- [ ] Keranjang dan checkout dapat diuji dengan data contoh.
- [ ] Penjual dapat mengelola produk sesuai hak akses.
- [ ] Admin dapat mengelola persetujuan dan promosi.
- [ ] Navigasi antarhalaman tidak kehilangan tampilan CSS.

## Akses Website

- Repository: https://github.com/SAFIY24/uin-mart
- Website: https://uinmart.site.je/

## Keamanan Data

Gunakan data sintetis untuk demonstrasi dan pengujian. Jangan memasukkan password, token sesi, API key, informasi rekening, atau data transaksi dan pelanggan nyata ke repository publik. Simpan backup database produksi di lokasi privat dengan akses terbatas.

---

Proyek kelompok UIN Mart — UIN Imam Bonjol Padang.
