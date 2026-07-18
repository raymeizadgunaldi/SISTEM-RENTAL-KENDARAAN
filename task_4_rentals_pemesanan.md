# Task 4: Transaksi Sewa & Pemesanan (Rentals)

## 1. Deskripsi Fitur
Mengelola transaksi sewa kendaraan (*rentals*) dari awal pemesanan oleh pelanggan, proses verifikasi admin, penyerahan mobil (*check-out*), hingga pengembalian armada (*check-in*). Status sewa mengikuti siklus: `Pending` → `Approved` → `Ongoing` → `Completed` / `Cancelled`.

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
* **Tabel `rentals`**:
  * Kolom: `id` (PK), `customer_id` (FK to `customers`), `vehicle_id` (FK to `vehicles`), `driver_id` (FK to `drivers`, nullable), `booking_date` (datetime), `start_date` (datetime), `end_date` (datetime), `actual_return_date` (datetime, nullable), `start_mileage` (integer), `end_mileage` (integer, nullable), `total_price` (decimal), `status` (enum: 'Pending', 'Approved', 'Ongoing', 'Completed', 'Cancelled', default: 'Pending'), `timestamps`.

### 2.2. Model & Relasi
* **Model `Rental`**:
  * Atribut: `#[Fillable(['customer_id', 'vehicle_id', 'driver_id', 'booking_date', 'start_date', 'end_date', 'actual_return_date', 'start_mileage', 'end_mileage', 'total_price', 'status'])]`
  * Relasi:
    * `belongsTo(Customer::class)`
    * `belongsTo(Vehicle::class)`
    * `belongsTo(Driver::class)`
    * `hasMany(Payment::class)`

### 2.3. Seeder Realistis
* **`RentalSeeder`**:
  * Sewa 1: Customer Alice Smith sewa Avanza, status: Completed (Sudah dikembalikan dengan data odometer tercatat).
  * Sewa 2: Customer Bob Johnson sewa Fortuner + Driver Budi Santoso, status: Ongoing (Sedang berjalan di jalan, status mobil berubah jadi 'Rented' dan driver 'OnTrip').
  * Sewa 3: Customer Charlie Brown sewa Xpander, status: Pending (Baru masuk, menunggu konfirmasi).

### 2.4. Logika Bisnis & Controller (`RentalController`)
* **Pemesanan Baru**: Menghitung tarif otomatis durasi hari dikali `base_fare` kategori kendaraan.
* **Approved**: Mengubah status rental jadi `Approved`.
* **Ongoing (Check-out)**: Memasukkan `start_mileage` (odometer awal) dan mengubah status mobil menjadi `Rented` serta status driver menjadi `OnTrip`.
* **Completed (Check-in)**: Memasukkan `end_mileage` (odometer akhir), `actual_return_date`, mengubah status mobil menjadi `Available` dan driver menjadi `Available`.
* Semua transisi status wajib dijalankan dalam Database Transaction (`DB::beginTransaction()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/rental/`:
* `index.blade.php`: List transaksi rental harian yang terfilter berdasarkan status sewa (tab Pending, Active, Completed, Cancelled).
* `show.blade.php`: Menampilkan rincian transaksi sewa beserta tombol tindakan transisi status (misal tombol "Serahkan Mobil" jika status Approved, atau "Selesaikan Sewa" jika status Ongoing).
* `create.blade.php`: Form booking kendaraan (input tanggal sewa, pilih mobil, pilih pengemudi).

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Jalankan Migrasi & Seeder
```bash
php artisan migrate
php artisan db:seed --class=RentalSeeder
```

### 3.2. Verifikasi Fungsional
1. Login sebagai Admin, buka menu pemesanan sewa.
2. Buat pemesanan baru untuk customer dengan sewa lepas kunci.
3. Klik tombol "Approve" pemesanan tersebut.
4. Klik tombol "Serahkan Mobil" (Ongoing) dengan memasukkan odometer awal, periksa apakah status mobil di katalog berubah menjadi `Rented`.
5. Klik tombol "Selesaikan Sewa" (Completed) dengan memasukkan odometer akhir, periksa apakah status mobil kembali menjadi `Available`.
