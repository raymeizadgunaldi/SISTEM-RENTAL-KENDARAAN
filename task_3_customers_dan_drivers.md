# Task 3: Manajemen Pelanggan (Customers) & Pengemudi (Drivers)

## 1. Deskripsi Fitur
Mengelola data pelanggan (identitas NIK, alamat, SIM pelanggan) dan pengemudi rental (nomor SIM driver, jenis SIM A/B1/B2, tarif harian driver, status ketersediaan driver).

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
1. **Tabel `customers`**:
   * Kolom: `id` (PK), `user_id` (FK to `users`, nullable), `name` (string), `email` (string), `phone` (string), `nik` (string, 16 digit), `sim_number` (string, nullable), `address` (text), `timestamps`.
2. **Tabel `drivers`**:
   * Kolom: `id` (PK), `user_id` (FK to `users`), `name` (string), `phone` (string), `sim_number` (string), `sim_type` (enum: 'A', 'B1', 'B2'), `status` (enum: 'Available', 'OnTrip', 'Inactive'), `timestamps`.

### 2.2. Model & Relasi
1. **Model `Customer`**:
   * Atribut: `#[Fillable(['user_id', 'name', 'email', 'phone', 'nik', 'sim_number', 'address'])]`
   * Relasi: `belongsTo(User::class)`
2. **Model `Driver`**:
   * Atribut: `#[Fillable(['user_id', 'name', 'phone', 'sim_number', 'sim_type', 'status'])]`
   * Relasi: `belongsTo(User::class)`

### 2.3. Seeder Realistis
1. **`CustomerSeeder`**:
   * Membuat 3 data customer dummy yang lengkap dengan NIK, nomor telepon, dan nomor SIM A.
2. **`DriverSeeder`**:
   * Membuat 3 data driver dummy yang masing-masing ditautkan ke akun user dengan role `Driver`:
     * Driver 1: Budi Santoso (SIM A, status: Available).
     * Driver 2: Joko Purwanto (SIM B1, status: OnTrip).
     * Driver 3: Slamet Riyadi (SIM B2, status: Inactive).

### 2.4. Logika CRUD & Controller
* **`CustomerController`**: Menyediakan pengelolaan pelanggan harian.
* **`DriverController`**: Mengelola data driver. Saat membuat driver baru, pastikan sistem membuat user baru dengan role `Driver` secara otomatis di dalam transaksi DB.
* Gunakan try-catch dan DB Transaction (`DB::beginTransaction()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/customer/` dan `resources/views/driver/`:
* `index.blade.php`: Tabel list pelanggan & pengemudi beserta detail SIM dan status.
* `create.blade.php` & `edit.blade.php`: Form registrasi pelanggan/driver lengkap dengan tipe input masker (masking NIK/KTP).

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Jalankan Migrasi & Seeder
```bash
php artisan migrate
php artisan db:seed --class=CustomerSeeder
php artisan db:seed --class=DriverSeeder
```

### 3.2. Verifikasi Fungsional
1. Tambahkan driver baru bernama "Roni Wijaya" dengan SIM A.
2. Cek apakah user baru bernama "Roni Wijaya" otomatis terbuat di tabel `users` dengan role `Driver`.
3. Tambahkan customer baru dan pastikan NIK divalidasi sepanjang 16 digit.
