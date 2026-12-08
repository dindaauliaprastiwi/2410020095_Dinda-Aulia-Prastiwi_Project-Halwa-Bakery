# Matriks Keterlacakan Kebutuhan, Implementasi, dan Pengujian

Matriks ini menghubungkan 15 kebutuhan fungsional (FR-01–FR-15) dan lima kebutuhan non-fungsional (NFR-01–NFR-05) dengan komponen project dan skenario pengujian pada FX.docx. Status pada matriks ini menunjukkan tersedianya implementasi/rencana uji, bukan bukti bahwa pengujian telah lulus.

| Kebutuhan | Komponen implementasi utama | Skenario black box / pengujian | Status bukti |
|---|---|---|---|
| FR-01 Login/logout | `AuthController`, `User`, `auth/login.blade.php` | BB-01–BB-06; Feature test login/logout | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-02 Hak akses | `EnsureRole`, `routes/web.php` | BB-11–BB-14; role feature test | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-03 Kelola pengguna | `UserController`, `users/*` | BB-07–BB-10 | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-04 Produk/kategori/harga | `ProductController`, `CategoryController`, `products/*`, `categories/*` | BB-15–BB-19 | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-05 Keranjang/total | `TransactionController`, `transactions/create.blade.php`, `TransactionItem` | BB-25–BB-27 | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-06 Cek stok | `TransactionController`, `Product` | BB-28–BB-30 | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-07 Tunai/kembalian | `Transaction::calculateChange()` | BB-31–BB-33; feature test pembayaran | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-08 QRIS/transfer | `TransactionController` | BB-34; feature test metode | Hanya pencatatan metode; verifikasi dana di luar sistem |
| FR-09 Transaksi atomik | `TransactionController`, migrasi InnoDB | BB-35; NT-04; test rollback | Kode dan rencana uji tersedia; uji konkurensi aktual belum dilakukan |
| FR-10 Struk | `TransactionController@receipt`, `transactions/receipt.blade.php` | BB-36; T-03 | Kode dan rencana uji tersedia; cetak fisik/peramban belum diverifikasi |
| FR-11 Riwayat | `TransactionController@index`, `transactions/index.blade.php` | BB-37–BB-39; T-04 | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-12 Penyesuaian stok | `StockController`, `StockAdjustment` | BB-20–BB-23; stock feature test | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-13 Laporan periodik | `ReportController@index`, `reports/index.blade.php` | BB-40–BB-43 | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| FR-14 Ekspor PDF | `ReportController@pdf`, DomPDF | BB-44; T-07 | Kode tersedia; Composer/runtime PDF belum diuji |
| FR-15 Stok terkini | `Product.stock`, `StockAdjustment`, transaksi | BB-24 | Kode dan kasus uji tersedia; eksekusi belum diverifikasi |
| NFR-01 Kinerja | Query dashboard, riwayat, laporan | NT-01 | Harus diuji dengan 5 pengguna, 1.000 transaksi, 20 pengulangan; belum diuji |
| NFR-02 Keamanan | Hash password, middleware, CSRF Laravel, validasi, Blade escaping | NT-02a–NT-02e | Pemeriksaan kode tersedia; pengujian keamanan runtime belum dilakukan |
| NFR-03 Usability | Antarmuka Bootstrap responsif | NT-03; UAT T-01–T-07 | Formulir tersedia; UAT belum dilaksanakan |
| NFR-04 Reliabilitas | DB transaction, row lock, InnoDB | NT-04a–NT-04d | Ada feature test rollback; dua sesi/DB outage/kueri konsistensi belum diuji |
| NFR-05 Kompatibilitas | Blade + Bootstrap 5.3 | NT-05 | Belum diuji lintas browser/perangkat |

## Catatan pelaksanaan

- File `03-skenario-blackbox.csv` berisi 44 skenario BB-01 sampai BB-44. Kolom hasil aktual, status, dan bukti wajib diisi setelah uji dijalankan.
- Pengujian otomatis tambahan berada di `tests/Feature/HalwaBakeryFeatureTest.php`.
- Jalankan `php artisan test` setelah dependensi terpasang dan basis data pengujian tersedia.
- Jangan mengubah status menjadi Lulus atau mengisi angka kinerja/UAT berdasarkan perkiraan.
