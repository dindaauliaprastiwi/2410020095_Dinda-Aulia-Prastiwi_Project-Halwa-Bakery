# Formulir Pelaksanaan Pengujian

**PENTING:** semua hasil aktual dan status di file CSV sengaja dibiarkan `Belum diuji`. Jangan mengubahnya menjadi Lulus sebelum skenario benar-benar dijalankan dan bukti disimpan.

## A. Pengujian non-fungsional

| ID | Langkah | Data/alat yang perlu dicatat | Hasil yang diharapkan | Hasil aktual |
|---|---|---|---|---|
| NT-01 | Jalankan load test pada 5 pengguna bersamaan; transaksi, tambah item, simpan, laporan; 1.000 transaksi; 20 pengulangan. | Alat (JMeter/k6), spesifikasi server, jumlah permintaan, persentil ke-95. | 95% permintaan < 3 detik. | Diisi setelah pengujian. |
| NT-02a | Periksa nilai password pada tabel users. | Screenshot/hasil query; pastikan bukan teks asli. | Nilai berupa hash. | Diisi setelah pengujian. |
| NT-02b | Jalankan akses antarperan seperti BB-11 s.d. BB-14. | URL, akun, status HTTP. | Seluruh akses terlarang ditolak. | Diisi setelah pengujian. |
| NT-02c | Kirim POST tanpa token CSRF. | Request dan status HTTP. | Ditolak dengan status 419. | Diisi setelah pengujian. |
| NT-02d | Masukkan `' OR '1'='1` dan `<script>alert(1)</script>` pada kolom pencarian/nama. | Screenshot input dan hasil. | Teks biasa; tidak terjadi injection/eksekusi skrip. | Diisi setelah pengujian. |
| NT-02e | Picu kesalahan dan periksa halaman yang tampil. | Screenshot halaman; APP_DEBUG. | Tidak ada stack trace atau konfigurasi sensitif. | Diisi setelah pengujian. |
| NT-03 | Kasir menyelesaikan transaksi sederhana tanpa bantuan setelah pelatihan singkat. Periksa Tab, Enter, Esc, fokus, target sentuh. | Peran peserta, waktu, kesalahan, skor UAT yang disepakati. | Seluruh kasir peserta menyelesaikan tanpa bantuan; skor minimum disepakati pemilik. | Diisi setelah UAT. |
| NT-04a | Paksa pengecualian setelah item pertama tersimpan. | Kondisi tabel transactions, transaction_items, dan stok sebelum/sesudah. | Tidak ada data parsial; stok tidak berubah. | Diisi setelah pengujian. |
| NT-04b | Dua sesi membayar produk dengan stok terakhir 1 secara bersamaan. | Dua sesi, transaksi berhasil/gagal, stok akhir. | Satu berhasil, satu ditolak; stok tidak negatif. | Diisi setelah pengujian. |
| NT-04c | Hentikan MySQL lalu buka halaman transaksi. | Screenshot dan log. | Halaman kesalahan umum; tidak ada data tersimpan. | Diisi setelah pengujian. |
| NT-04d | Jalankan query pemeriksaan integritas setelah NT-04a/b. | Query dan hasil. | Tidak ada baris yang menunjukkan data parsial/stok tidak konsisten. | Diisi setelah pengujian. |
| NT-05 | Uji login, transaksi tunai, cetak struk, laporan pada Chrome, Edge, Firefox dan komputer/tablet/ponsel. | Versi browser, tipe perangkat, ukuran layar, screenshot. | Fungsi inti berjalan; tidak ada elemen terpotong/tumpang tindih. | Diisi setelah pengujian. |

## B. UAT – tujuh tugas

| ID | Tugas | Peran | Selesai tanpa bantuan | Waktu (detik) | Kesalahan | Catatan peserta |
|---|---|---|---|---|---|---|
| T-01 | Login dan membuka halaman transaksi | Kasir | | | | |
| T-02 | Memproses transaksi tunai tiga produk dan menyebutkan kembalian | Kasir | | | | |
| T-03 | Mencetak ulang struk transaksi | Kasir | | | | |
| T-04 | Mencari transaksi berdasarkan nomor atau tanggal | Pemilik/kasir | | | | |
| T-05 | Menambah produk dan mengubah harga | Pemilik | | | | |
| T-06 | Menyesuaikan stok dengan alasan | Pemilik | | | | |
| T-07 | Membuat laporan dengan rentang tanggal dan mengunduh PDF | Pemilik | | | | |

## C. Berita acara UAT

- Nama usaha: Halwa Bakery
- Tanggal pelaksanaan:
- Versi aplikasi / commit Git:
- Nama pemilik / tanda tangan:
- Nama kasir / tanda tangan:
- Jumlah peserta:
- Hasil yang diterima:
- Catatan/perbaikan yang diminta:
- Keputusan: Diterima / Diterima dengan perbaikan / Belum diterima

## D. Daftar cacat

| ID cacat | ID skenario | Langkah pemicu | Hasil aktual | Keparahan (Kritis/Tinggi/Sedang/Rendah) | Perbaikan | Uji ulang | Status |
|---|---|---|---|---|---|---|---|
| BUG-001 | | | | | | | Terbuka |

## E. Kriteria penyelesaian pengujian

- Tidak ada cacat kritis atau tinggi yang belum diperbaiki.
- Semua kebutuhan prioritas Must (FR-01, FR-02, FR-04, FR-05, FR-06, FR-07, FR-09, FR-13) lulus.
- Skenario Should/Could yang gagal dicatat dan disetujui pemilik sebagai keterbatasan jika tidak berdampak pada uang, stok, atau hak akses.
- NT-01 sampai NT-05 diuji dan hasilnya dicatat.
- UAT selesai dan berita acara ditandatangani pemilik.
