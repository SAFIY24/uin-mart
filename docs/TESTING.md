# Panduan pengujian UIN Mart

## Lingkungan

Gunakan lingkungan lokal, bukan hosting produksi. PHPUnit pada `phpunit.xml`
menggunakan SQLite in-memory. Pastikan konfigurasi tidak di-cache dan tidak
ada variabel lingkungan eksternal yang mengarahkan pengujian ke database produksi.
Aktifkan ekstensi PHP yang diminta Composer, termasuk pdo_sqlite, sqlite3,
mbstring, DOM dan XML. Gunakan versi PHP yang memenuhi composer.lock.

```powershell
php artisan config:clear
php artisan test --filter=Mart
```

## Cakupan

| Kelas | Skenario |
|---|---|
| MartAuthenticationTest | Email, NIM, kata sandi salah, input kosong, registrasi, NIM salah, akses admin, login admin, logout |
| MartCartTest | Akses tamu, tambah, gabung jumlah, stok kurang, jumlah nol, ubah/hapus, isolasi akun, produk sendiri |
| MartProductVisibilityTest | Produk tidak aktif, menunggu persetujuan, penjual belum disetujui, penolakan tambah produk tidak aktif |
| MartProductPricingTest | Harga normal, diskon aktif, diskon mendatang, kedaluwarsa, persentase tidak valid, diskon nonaktif |

Data uji dibuat secara otomatis; tidak perlu mengimpor SQL produksi.
`RefreshDatabase` menjalankan migration pada koneksi pengujian.

## Verifikasi manual

1. Login sebagai customer uji dan buka katalog.
2. Cari produk dengan nama dan gunakan filter kategori.
3. Tambahkan produk yang tersedia ke keranjang.
4. Coba jumlah melebihi stok; pastikan ditolak.
5. Login sebagai akun lain dan periksa bahwa keranjang terpisah.
6. Buka `/produk/999999999` sebagai customer; pastikan respons 404.
7. Periksa halaman 500 hanya di lingkungan pengembangan dengan simulasi error terkendali.
8. Uji checkout dan metode pembayaran di lingkungan sandbox, bukan dengan uang nyata.

## Pencatatan hasil

Catat tanggal, commit hash, lingkungan, perintah, hasil aktual dan bukti.
Status awal seluruh skenario: belum diverifikasi melalui eksekusi PHPUnit.
Jangan mengubah hasil menjadi PASS jika belum dijalankan atau terjadi kegagalan.
