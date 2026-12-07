# Sarang Dimsum — Sistem Manajemen Toko

Aplikasi web berbasis **PHP** dan **PostgreSQL** untuk mengelola operasional harian, katalog produk, data pelanggan, pencatatan pesanan, serta transaksi pembayaran pada usaha kuliner **Sarang Dimsum**.

---

## Proses Bisnis Utama

Aplikasi ini mendigitalisasi alur **penjualan dan operasional pesanan makanan** dari berbagai kanal (*WhatsApp*, *GoFood*, dan *walk-in*), mulai dari pengelolaan stok varian produk (*Matang* & *Frozen*), pencatatan data pelanggan, pembuatan pesanan beserta rincian item secara transaksional, hingga pelunasan pembayaran.

---

## Fitur yang Diimplementasikan

### 1. Mengelola Operasional
* **Dashboard Ringkasan (`index.php`) — *Read***
  * Menampilkan ringkasan statistik secara *real-time*: total pesanan, pesanan berstatus *Pending*, jumlah pelanggan, produk aktif, dan total pendapatan berstatus *Lunas*.
  * Menampilkan daftar 5 pesanan terbaru serta peringatan otomatis untuk varian produk dengan stok menipis ($\le 5$).
* **Manajemen Produk & Varian (`produk/`) — *Create, Read, Update, Delete***
  * **Create:** Menambahkan produk baru beserta varian kondisi (*Matang* / *Frozen*), ukuran porsi, harga, stok, dan kapasitas harian.
  * **Read:** Menampilkan daftar produk lengkap dengan total stok gabungan dan fitur pencarian nama produk.
  * **Update:** Mengubah informasi produk maupun memperbarui harga, stok, dan kapasitas harian pada masing-masing varian.
  * **Delete:** Menghapus produk beserta seluruh variannya menggunakan transaksi SQL (`BEGIN`/`COMMIT`/`ROLLBACK`) dengan proteksi *foreign key* jika produk sudah pernah dipesan.

### 2. Mengelola Pelanggan dan Transaksi
* **Manajemen Pelanggan (`customer/`) — *Create, Read, Update, Delete***
  * **Create & Update:** Mencatat dan memperbarui data pelanggan beserta validasi format nomor WhatsApp.
  * **Read:** Menampilkan daftar pelanggan, jumlah riwayat pesanan tiap pelanggan, serta pencarian berdasarkan nama atau nomor WhatsApp.
  * **Delete:** Menghapus data pelanggan melalui `POST` dengan validasi agar pelanggan yang memiliki riwayat pesanan tidak dapat dihapus.
* **Manajemen Pesanan (`orders/`) — *Create, Read, Update, Delete***
  * **Create:** Membuat pesanan baru sekaligus menambahkan beberapa baris item varian produk (`order_item`) dalam satu form menggunakan transaksi SQL (`BEGIN`/`COMMIT`/`ROLLBACK`).
  * **Read:** Menampilkan daftar pesanan lengkap dengan jumlah item, total tagihan otomatis, dan status pesanan.
  * **Update:** Memperbarui detail pesanan serta progres status (*Pending* $\rightarrow$ *Diproses* $\rightarrow$ *Selesai* / *Dibatalkan*).
  * **Delete:** Menghapus pesanan beserta data turunan terkait secara transaksional.

### 3. Mengelola Pembayaran
* **Manajemen Pembayaran (`payment/`) — *Create, Read, Update, Delete***
  * **Create:** Mencatat transaksi pembayaran dengan relasi **1:1** terhadap pesanan yang belum memiliki tagihan, menghitung total tagihan otomatis, serta mendukung metode *Tunai*, *Transfer*, *QRIS*, *GoPay*, dan *GoFood*.
  * **Read:** Menampilkan daftar transaksi pembayaran dilengkapi filter berdasarkan status (*Pending* atau *Lunas*).
  * **Update
