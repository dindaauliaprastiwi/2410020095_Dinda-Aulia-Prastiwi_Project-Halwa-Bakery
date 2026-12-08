# Ruang Lingkup dan Kebutuhan Sistem

Dokumen ini diturunkan dari FX.docx, khususnya Tabel 3.7, Tabel 3.8, Tabel 3.24, serta Tabel 4.17–4.20 dan Tabel 4.22. Istilah peran pada source code adalah `pemilik` dan `kasir`.

## 1. Kebutuhan fungsional

| ID | Kebutuhan | Aktor | Prioritas | Kriteria penerimaan |
|---|---|---|---|---|
| FR-01 | Login dan logout pengguna | Pemilik, kasir | Must | Kredensial valid masuk ke menu sesuai peran; kredensial salah ditolak. |
| FR-02 | Pembatasan akses berdasarkan peran | Pemilik, kasir | Must | Kasir ditolak saat membuka laporan atau pengelolaan harga; pemilik ditolak dari halaman transaksi kasir. |
| FR-03 | Tambah, ubah, dan nonaktifkan akun | Pemilik | Should | Akun baru dapat login; akun nonaktif tidak dapat login. |
| FR-04 | Kelola produk, kategori, dan harga | Pemilik | Must | Perubahan tampil di daftar; harga baru dipakai pada transaksi berikutnya. |
| FR-05 | Keranjang dan perhitungan total otomatis | Kasir | Must | Total = harga × jumlah; ubah/hapus item memperbarui total. |
| FR-06 | Pemeriksaan ketersediaan stok saat produk ditambahkan | Kasir | Must | Jumlah melebihi stok ditolak dengan pesan stok tidak cukup. |
| FR-07 | Pembayaran tunai dan perhitungan kembalian | Kasir | Must | Kembalian = bayar − total; pembayaran kurang ditolak. |
| FR-08 | Pencatatan pembayaran QRIS atau transfer | Kasir | Should | Metode tersimpan dan tampil pada riwayat. Pembayaran diverifikasi kasir di luar sistem. |
| FR-09 | Simpan transaksi dan kurangi stok secara atomik | Sistem | Must | Stok berkurang sesuai item; kegagalan tidak meninggalkan data parsial. |
| FR-10 | Cetak struk melalui peramban | Kasir | Should | Struk memuat nomor, tanggal, item, total, bayar, dan kembalian. |
| FR-11 | Tampilkan dan cari riwayat transaksi | Pemilik, kasir | Should | Transaksi dapat dicari berdasarkan tanggal atau nomor transaksi. |
| FR-12 | Penyesuaian stok manual | Pemilik | Should | Stok berubah sesuai masukan dan alasan tercatat. |
| FR-13 | Laporan penjualan harian/periodik dengan filter tanggal | Pemilik | Must | Total sama dengan penjumlahan transaksi pada rentang tanggal. |
| FR-14 | Ekspor laporan penjualan ke PDF | Pemilik | Could | PDF terunduh dan sesuai filter. |
| FR-15 | Tampilkan stok terkini setiap produk | Pemilik | Could | Stok = stok awal + penyesuaian − penjualan. |

## 2. Kebutuhan non-fungsional dan cara verifikasi

Tabel 3.8 pada berkas sumber tidak menampilkan isi tabel secara utuh pada ekstraksi teks. Rincian berikut menggunakan definisi NFR yang dipakai lagi pada Tabel 4.22 dan uraian pengujian FX.docx. Angka yang masih berupa placeholder harus disepakati dan diisi saat pengujian aktual.

| ID | Aspek | Cara verifikasi | Kriteria yang tercantum dalam rencana uji |
|---|---|---|---|
| NFR-01 | Kinerja | Load test: 5 pengguna bersamaan; halaman transaksi, tambah item, simpan transaksi, laporan; basis data 1.000 transaksi; 20 pengulangan; hitung persentil ke-95. | 95% permintaan selesai kurang dari 3 detik. |
| NFR-02 | Keamanan | Periksa hash password, akses antarperan, token CSRF, input SQL/XSS, halaman error. | Password berupa hash; akses terlarang ditolak; POST tanpa CSRF ditolak (419); input berbahaya diperlakukan sebagai teks; tidak membocorkan konfigurasi/stack trace. |
| NFR-03 | Usability | UAT: kasir menyelesaikan transaksi sederhana tanpa bantuan setelah pelatihan; catat waktu dan kesalahan; cek keyboard/fokus/target sentuh. | Seluruh kasir peserta menyelesaikan tugas tanpa bantuan; skor minimum harus disepakati dengan pemilik; operasi keyboard dapat digunakan. |
| NFR-04 | Reliabilitas | Paksa kegagalan saat simpan, uji dua sesi memperebutkan stok terakhir, hentikan MySQL, periksa konsistensi tabel. | Tidak ada data parsial; satu transaksi berhasil dan transaksi pesaing ditolak; stok tidak negatif; error umum tampil saat DB tidak tersedia. |
| NFR-05 | Kompatibilitas | Login, transaksi tunai, cetak struk, laporan pada Chrome, Edge, Firefox dan komputer/tablet/ponsel. | Semua skenario inti berjalan; tidak ada elemen terpotong/tumpang tindih; katalog dan keranjang menyesuaikan layar sempit. |

## 3. Aturan data penting

- `users.username`, `categories.name`, `transactions.invoice_no` dan pasangan `(category_id, name)` pada produk bersifat unik menurut rancangan.
- Harga dan stok tidak boleh negatif; jumlah item minimal 1.
- Riwayat harga transaksi harus tetap memakai harga saat transaksi terjadi (`unit_price`).
- Penyesuaian stok harus memiliki alasan dan pengguna pencatat.
- QRIS/transfer tidak terhubung payment gateway; kasir harus memeriksa notifikasi pembayaran sebelum menekan Bayar.
- Penyimpanan transaksi, rincian item, dan perubahan stok harus berada dalam satu transaksi basis data.

## 4. Relasi data

| Relasi | Kardinalitas | Makna |
|---|---|---|
| users – transactions | 1:N | Satu pengguna memproses banyak transaksi. |
| transactions – transaction_items | 1:N | Satu transaksi memiliki satu atau lebih item. |
| products – transaction_items | 1:N | Produk dapat muncul di banyak rincian transaksi. |
| categories – products | 1:N | Kategori mengelompokkan banyak produk. |
| products – stock_adjustments | 1:N | Produk memiliki riwayat penyesuaian stok. |
| users – stock_adjustments | 1:N | Pengguna mencatat banyak penyesuaian stok. |

## 5. Catatan kesesuaian implementasi

Skema implementasi menggunakan `transactions.invoice_no` dan `stock_adjustments.quantity` sesuai istilah skema pada dokumen sumber. Riwayat penyesuaian stok bersifat append-only (tidak memiliki aksi ubah/hapus dan tidak menggunakan kolom `updated_at`). Batasan CHECK untuk pembayaran, jumlah item, dan selisih penyesuaian stok ditambahkan pada migrasi MySQL. Jangan menyatakan FR/NFR terpenuhi hanya berdasarkan keberadaan halaman atau kode; gunakan hasil pengujian pada `04-formulir-hasil-pengujian.md`.
