# Panduan deployment UIN Mart

## Persiapan lokal

- Pasang PHP dan Composer sesuai `composer.lock`, Node.js dan npm sesuai kebutuhan Vite.
- Gunakan MySQL lokal yang terpisah dari database produksi.
- Salin `.env.example` menjadi `.env` bila belum ada. Jangan menimpa konfigurasi yang valid.
- Atur DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME dan DB_PASSWORD.

```powershell
composer install
php artisan key:generate
npm ci
npm run build
```

Jalankan `key:generate` hanya pada instalasi baru, bukan saat memperbarui aplikasi produksi.
Pilih migration pada database baru atau impor SQL yang sudah disanitasi; jangan
menjalankan migration secara membabi buta setelah mengimpor dump lengkap.

```powershell
php artisan migrate:status
php artisan serve
```

## Hosting

- Arahkan document root ke direktori public Laravel apabila hosting mendukungnya.
- Jika menggunakan konfigurasi khusus shared hosting, pastikan `.env`, vendor,
  database dump dan source aplikasi tidak dapat diunduh dari URL publik.
- Gunakan APP_ENV=production dan APP_DEBUG=false.
- Pastikan APP_URL sesuai domain HTTPS dan konfigurasi asset sesuai struktur hosting.
- Unggah hasil `public/build` bersama manifest yang berasal dari build yang sama.
- Pastikan storage dan bootstrap/cache dapat ditulis oleh aplikasi.
- Periksa URL gambar produk dan lakukan smoke test setelah deployment.
- Jika hosting tidak mendukung symbolic link, gunakan mekanisme penyajian gambar
  yang tervalidasi dan tidak membuka akses ke file sensitif.

## Pembayaran dan database

Gunakan kredensial Midtrans sandbox untuk pengujian. Jangan menyimpan server key,
password database, data pelanggan atau transaksi produksi dalam Git.
Simpan backup database secara privat sebelum melakukan perubahan schema.
Jangan mengganti APP_KEY produksi sebagai langkah troubleshooting biasa.

## Pemeriksaan akhir

- Login dan logout berhasil.
- Katalog, gambar, CSS dan navigasi berfungsi.
- Keranjang terisolasi per akun dan jumlah sesuai stok.
- Admin dan customer memiliki batas akses yang benar.
- Checkout diuji dengan sandbox; status pembayaran diverifikasi.
- Halaman kesalahan tidak menampilkan stack trace atau konfigurasi rahasia.

## Rollback

Catat commit dan backup yang digunakan sebelum deployment. Jika terjadi masalah,
kembalikan source dan asset ke versi yang cocok. Perubahan database memerlukan
rencana pemulihan tersendiri; jangan menghapus database produksi secara otomatis.
