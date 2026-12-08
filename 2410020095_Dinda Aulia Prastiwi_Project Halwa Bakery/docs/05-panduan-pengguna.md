# Panduan Pengguna Halwa Bakery

## 1. Memulai aplikasi
1. Pastikan server Laragon (Apache/Nginx dan MySQL) berjalan.
2. Buka alamat lokal aplikasi sesuai konfigurasi, misalnya `http://127.0.0.1:8000`.
3. Masuk menggunakan akun yang diberikan administrator.
4. Jangan membagikan password dan segera ganti password bawaan sebelum penggunaan nyata.

## 2. Pemilik
- **Dashboard:** melihat ringkasan penjualan dan transaksi terbaru.
- **Produk:** menambah, mengubah harga, dan menonaktifkan produk. Produk yang pernah terjual sebaiknya dinonaktifkan, bukan dihapus.
- **Kategori:** membuat dan mengelola kategori.
- **Pengguna:** membuat akun pemilik/kasir, mengubah data, dan menonaktifkan akun.
- **Stok:** memilih produk, memasukkan jumlah selisih positif/negatif, dan mengisi alasan. Stok tidak boleh menjadi negatif.
- **Riwayat:** menelusuri transaksi berdasarkan tanggal atau nomor invoice.
- **Laporan:** pilih tanggal awal dan akhir, periksa jumlah transaksi dan total penjualan, lalu ekspor PDF bila diperlukan.

## 3. Kasir
1. Login dengan akun kasir.
2. Buka halaman Transaksi.
3. Pilih produk dan jumlah; sistem harus menolak jumlah melebihi stok.
4. Periksa daftar keranjang dan total.
5. Pilih metode pembayaran:
   - Tunai: masukkan nominal yang diterima; nominal harus sama dengan atau lebih besar dari total.
   - QRIS/transfer: periksa notifikasi pada aplikasi pembayaran di luar sistem terlebih dahulu. Sistem hanya mencatat metode yang dipilih dan tidak memverifikasi dana.
6. Tekan Bayar setelah memeriksa rincian.
7. Periksa struk dan cetak melalui peramban.
8. Buka Riwayat untuk mencari transaksi yang telah tersimpan.

## 4. Pemecahan masalah
- **Tidak bisa login:** periksa username, password, status akun, dan koneksi server.
- **Stok tidak cukup:** minta pemilik memeriksa stok atau membuat penyesuaian dengan alasan yang benar.
- **PDF tidak terunduh:** periksa instalasi dependensi Composer dan ulangi ekspor.
- **Halaman error / server tidak terhubung:** pastikan MySQL dan server aplikasi berjalan; jangan mengaktifkan `APP_DEBUG=true` pada lingkungan penggunaan.
- **Transaksi gagal:** jangan mengulang pembayaran non-tunai sebelum memeriksa notifikasi dan riwayat agar tidak terjadi pencatatan ganda.

## 5. Batasan
Aplikasi tidak bekerja offline dan tidak terintegrasi dengan payment gateway. Backup basis data harus dilakukan berkala oleh pengelola teknis.
