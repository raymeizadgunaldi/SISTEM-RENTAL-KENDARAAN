# Task 10: Dashboard Utama & Laporan (Dashboard & Reports)

## 1. Deskripsi Fitur
Menyediakan halaman dashboard utama yang menyajikan statistik operasional secara visual (menggunakan grafik/chart) serta modul laporan berkala (laba-rugi operasional). Fitur ini membantu Admin/Superadmin dalam memantau kinerja rental, ketersediaan armada, status sewa, konsumsi bahan bakar, biaya perawatan, dan pendapatan dari pembayaran secara riil.

---

## 2. Rincian Perubahan Teknis

### 2.1. Kebutuhan Data & Query
Perbarui dashboard untuk memproses data dari tabel-tabel baru:
* **Statistik Utama (Widget)**:
  * Total Armada: `Count(vehicles)`
  * Sewa Aktif: `Count(rentals where status in ('Approved', 'Ongoing'))`
  * Pendapatan Total: `Sum(payments.amount where status = 'Paid')`
  * Total Pelanggan: `Count(customers)`
* **Status Fleet (Donut/Pie Chart)**:
  * Kelompokkan jumlah kendaraan berdasarkan status: `Available`, `Rented`, `Maintenance`, `OutOfService`.
* **Analisis Biaya & Pendapatan (Line/Bar Chart)**:
  * Kelompokkan pendapatan (`payments` yang sukses) per bulan.
  * Kelompokkan pengeluaran operasional (BBM dari `fuel_logs.cost` + Servis dari `maintenance_records.cost`) per bulan.

### 2.2. Modifikasi Controller
Sesuaikan `DashboardController` yang sudah ada untuk mengambil data statistik di atas.
* **File Target**: [DashboardController.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Http/Controllers/DashboardController.php)
* **Logika**:
  * Ambil statistik ringkas dan kirimkan ke view dashboard.
  * Tambahkan metode `report(Request $request)` untuk meng-handle penyaringan data laporan berdasarkan rentang tanggal.

### 2.3. Halaman View
Dibuat di folder `resources/views/dashboard/` dan `resources/views/report/`:
* `index.blade.php`:
  * Modifikasi halaman dashboard NiceAdmin dengan 4 kartu widget utama (Armada, Sewa Aktif, Pendapatan, Customer).
  * Sematkan Chart.js untuk visualisasi status armada (Pie chart) dan tren pendapatan vs pengeluaran bulanan (Bar chart).
  * Tampilkan tabel ringkas berisi 5 transaksi sewa terbaru (`rentals.latest`).
* `report.blade.php`:
  * Halaman laporan berisi form filter tanggal mulai dan tanggal selesai.
  * Tabel ringkasan detail pendapatan (total sewa lunas) dan rincian pengeluaran (total BBM + total biaya servis).
  * Tombol "Cetak Laporan" yang menggunakan CSS print media (`@media print`) untuk layout siap cetak (tanpa sidebar dan header).

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Uji Migrasi & Database Seeder
Pastikan seluruh seeder dari task 1 hingga task 9 telah dijalankan agar dashboard menampilkan data yang penuh dan realistis:
```bash
php artisan migrate:fresh --seed
```

### 3.2. Uji Fungsional
1. Login sebagai Admin/Superadmin, masuk ke halaman Dashboard Utama.
2. Pastikan angka-angka pada widget (Total Armada, Sewa Aktif, Pendapatan) cocok dengan jumlah data di database hasil seeder.
3. Periksa apakah grafik status fleet (Available, Rented, Maintenance) dan grafik tren finansial ter-render dengan benar tanpa error Javascript.
4. Buka menu Laporan, lakukan pemfilteran tanggal dan klik tombol "Cetak Laporan". Pastikan tampilan cetak rapi dan hanya menampilkan area data laporan.
