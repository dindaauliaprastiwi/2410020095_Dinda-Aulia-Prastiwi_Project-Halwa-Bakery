# Diagram Sistem Halwa Bakery

Diagram menggunakan Mermaid agar dapat dibaca dan diedit langsung di GitHub.

## 1. Use case

```mermaid
flowchart LR
  Owner[/"Pemilik"/]
  Cashier[/"Kasir"/]
  subgraph System["Sistem Informasi Kasir Halwa Bakery"]
    UC1([Login dan logout])
    UC2([Kelola akun pengguna])
    UC3([Kelola produk, kategori, harga])
    UC4([Penyesuaian stok])
    UC5([Dashboard])
    UC6([Proses transaksi])
    UC7([Periksa stok])
    UC8([Cetak struk])
    UC9([Riwayat transaksi])
    UC10([Laporan penjualan])
    UC11([Ekspor PDF])
  end
  Owner --- UC1
  Cashier --- UC1
  Owner --- UC2
  Owner --- UC3
  Owner --- UC4
  Owner --- UC5
  Cashier --- UC6
  UC6 --- UC7
  Cashier --- UC8
  Owner --- UC9
  Cashier --- UC9
  Owner --- UC10
  Owner --- UC11
```

## 2. Activity transaksi penjualan

```mermaid
flowchart TD
  A([Mulai]) --> B[Kasir login]
  B --> C[Buka halaman transaksi]
  C --> D[Pilih produk dan jumlah]
  D --> E{Stok cukup?}
  E -- Tidak --> F[Tampilkan pesan stok tidak cukup]
  F --> D
  E -- Ya --> G[Masukkan ke keranjang]
  G --> H{Tambah produk lain?}
  H -- Ya --> D
  H -- Tidak --> I[Hitung total]
  I --> J[Pilih metode pembayaran]
  J --> K{Tunai?}
  K -- Ya --> L[Masukkan nominal bayar]
  L --> M{Nominal cukup?}
  M -- Tidak --> L
  M -- Ya --> N[Hitung kembalian]
  K -- Tidak --> O[Catat metode QRIS/transfer]
  N --> P[Simpan transaksi dalam DB transaction]
  O --> P
  P --> Q{Simpan berhasil?}
  Q -- Tidak --> R[Rollback seluruh perubahan]
  Q -- Ya --> S[Kurangi stok dan simpan rincian]
  S --> T[Tampilkan dan cetak struk]
  T --> U([Selesai])
  R --> V[Tampilkan pesan gagal]
  V --> U
```

## 3. Class/domain model

```mermaid
classDiagram
  class User {
    +id
    +name
    +username
    +password
    +role
    +is_active
  }
  class Category {
    +id
    +name
  }
  class Product {
    +id
    +category_id
    +name
    +price
    +stock
    +is_active
  }
  class Transaction {
    +id
    +invoice_no
    +user_id
    +trans_date
    +total
    +payment_method
    +paid_amount
    +change_amount
  }
  class TransactionItem {
    +id
    +transaction_id
    +product_id
    +quantity
    +unit_price
    +subtotal
  }
  class StockAdjustment {
    +id
    +product_id
    +user_id
    +quantity
    +reason
    +created_at
  }
  Category "1" --> "0..*" Product
  User "1" --> "0..*" Transaction
  Transaction "1" *-- "1..*" TransactionItem
  Product "1" --> "0..*" TransactionItem
  Product "1" --> "0..*" StockAdjustment
  User "1" --> "0..*" StockAdjustment
```

## 4. Sequence transaksi

```mermaid
sequenceDiagram
  actor Kasir
  participant Browser
  participant Laravel
  participant MySQL
  Kasir->>Browser: Pilih produk, jumlah, dan bayar
  Browser->>Laravel: POST transaksi + CSRF
  Laravel->>MySQL: BEGIN TRANSACTION
  Laravel->>MySQL: Kunci dan periksa stok produk
  MySQL-->>Laravel: Data produk dan stok
  Laravel->>Laravel: Hitung subtotal, total, kembalian
  Laravel->>MySQL: Simpan transaksi dan rincian
  Laravel->>MySQL: Kurangi stok
  Laravel->>MySQL: COMMIT
  Laravel-->>Browser: Redirect ke struk
  Browser-->>Kasir: Tampilkan struk
  Note over Laravel,MySQL: Jika gagal, ROLLBACK seluruh perubahan
```

## 5. Arsitektur tiga lapisan

```mermaid
flowchart TB
  U["Pemilik / Kasir"] --> B["Browser desktop / tablet / ponsel"]
  B --> W["Laravel: Route + Middleware + Controller + Model + Blade"]
  W --> D[("MySQL / InnoDB")]
  W --> PDF["Pustaka PDF (ekspor laporan)"]
  W --> PRINT["Fungsi cetak peramban"]
```

## 6. Wireframe halaman utama

### Login
```text
+------------------------------------------------------+
|                  HALWA BAKERY                        |
|             Sistem Informasi Kasir                   |
|                                                      |
|  Nama pengguna  [____________________________]       |
|  Kata sandi     [____________________________]       |
|                  [       MASUK       ]               |
+------------------------------------------------------+
```

### Halaman kasir
```text
+------------------------------------------------------+
| HALWA BAKERY | Transaksi                    [Logout] |
+-------------------------------+----------------------+
| Katalog Produk                | Keranjang             |
| Cari [________________]       | Produk x jumlah       |
| [Produk] [Produk] [Produk]    | Subtotal              |
| [Produk] [Produk] [Produk]    | Total                 |
|                               | Metode pembayaran    |
|                               | [Tunai/QRIS/Transfer]|
|                               | Nominal bayar        |
|                               | [       BAYAR       ]|
+-------------------------------+----------------------+
```

### Dashboard pemilik
```text
+------------------------------------------------------+
| HALWA BAKERY | Dashboard                    [Logout] |
+------------------------------------------------------+
| Penjualan hari ini | Jumlah transaksi | Stok menipis |
+------------------------------------------------------+
| Ringkasan penjualan                                  |
| [Grafik penjualan]                                   |
+------------------------------------------------------+
| Transaksi terbaru                                    |
+------------------------------------------------------+
| Menu: Produk | Kategori | Pengguna | Stok | Laporan  |
+------------------------------------------------------+
```
