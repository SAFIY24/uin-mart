# Panduan pengguna UIN Mart

UIN Mart menyediakan katalog dan transaksi produk dengan akun customer,
penjual dan administrator. Panduan ini mengikuti route pada `routes/web.php`.

## Customer

1. Buka halaman `/daftar`. Isi username, NIM, email dan kata sandi.
2. NIM harus terdiri dari 6–20 angka. Gunakan kata sandi minimal delapan karakter.
3. Masuk melalui `/masuk` menggunakan email atau NIM.
4. Pada beranda, cari produk menggunakan nama atau pilih kategori.
5. Buka detail produk untuk melihat harga, stok dan informasi produk.
6. Tambahkan produk ke keranjang atau gunakan alur beli sekarang.
7. Pada `/keranjang`, ubah jumlah sesuai stok atau hapus produk.
8. Lanjutkan ke checkout dan lengkapi informasi pesanan.
9. Gunakan voucher jika tersedia dan memenuhi syarat.
10. Ikuti petunjuk pembayaran yang ditampilkan. Jangan membayar ulang hanya karena status belum diperbarui.
11. Buka pengaturan `/profil-saya` untuk mengelola profil atau kata sandi.
12. Keluar dari akun setelah menggunakan perangkat bersama.

## Seller

- Ajukan pendaftaran melalui `/daftar-penjual` dan tunggu persetujuan admin.
- Buka dashboard `/toko-saya` untuk mengelola toko.
- Tambahkan produk melalui `/toko-saya/produk/tambah`.
- Isi informasi produk dan stok secara benar; tunggu persetujuan produk jika diperlukan.
- Perbarui data produk melalui halaman edit produk.
- Kelola pesanan sesuai status dan petunjuk sistem.
- Seller tidak dapat membeli produk miliknya sendiri.

## Administrator

- Masuk dengan akun admin untuk membuka `/admin`.
- Tinjau pengajuan penjual dan persetujuan produk.
- Kelola produk, pengguna, diskon serta voucher sesuai kewenangan.
- Periksa laporan pada `/admin/laporan`; tersedia route ekspor CSV dan PDF.
- Periksa informasi keuangan pada `/admin/keuangan`.
- Akun admin dibatasi pada area admin oleh middleware.

## Penanganan kendala

| Masalah | Langkah pemeriksaan |
|---|---|
| Login ditolak | Periksa email/NIM dan kata sandi |
| Produk tidak ditemukan | Produk mungkin tidak aktif atau belum disetujui |
| Jumlah ditolak | Sesuaikan jumlah dengan stok |
| Diskon belum aktif | Periksa periode dan status diskon |
| Pembayaran belum tercatat | Periksa status transaksi sebelum mencoba kembali |

Jangan membagikan kata sandi, token pembayaran atau informasi rekening.
