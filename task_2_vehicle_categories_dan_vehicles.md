# Task 2: Manajemen Kategori Kendaraan & Kendaraan (Armada)

## 1. Deskripsi Fitur
Mengelola kategori kendaraan dan armada kendaraan (mobil) yang disewakan. Fitur ini mencakup CRUD untuk kategori kendaraan (tarif dasar, nama, deskripsi) dan mobil (merek, model, pelat nomor, tahun, warna, bahan bakar, odometer terkini, dan status operasional).

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
1. **Tabel `vehicle_categories`**:
   * Kolom: `id` (PK), `name` (string), `slug` (string), `description` (text), `base_fare` (decimal, default: 0), `timestamps`.
2. **Tabel `vehicles`**:
   * Kolom: `id` (PK), `category_id` (FK to `vehicle_categories`), `brand` (string), `model` (string), `license_plate` (string, unique), `year` (integer), `color` (string), `status` (enum: 'Available', 'Rented', 'Maintenance', 'OutOfService'), `fuel_type` (enum: 'Gasoline', 'Diesel', 'Electric'), `current_mileage` (integer), `last_service_mileage` (integer), `timestamps`.

### 2.2. Model & Atribut PHP
1. **Model `VehicleCategory`**:
   * Atribut: `#[Fillable(['name', 'slug', 'description', 'base_fare'])]`
   * Relasi: `hasMany(Vehicle::class)`
2. **Model `Vehicle`**:
   * Atribut: `#[Fillable(['category_id', 'brand', 'model', 'license_plate', 'year', 'color', 'status', 'fuel_type', 'current_mileage', 'last_service_mileage'])]`
   * Relasi: `belongsTo(VehicleCategory::class)`

### 2.3. Seeder Realistis
1. **`VehicleCategorySeeder`**:
   * Kategori: MPV (Tarif: Rp 450.000/hari), SUV (Tarif: Rp 700.000/hari), Sedan (Tarif: Rp 600.000/hari), Hatchback (Tarif: Rp 350.000/hari).
2. **`VehicleSeeder`**:
   * Toyota Avanza (MPV, B 1234 ABC, Silver, Gasoline, Odometer: 12,500 km, Status: Available).
   * Mitsubishi Xpander (MPV, B 5678 DEF, Black, Gasoline, Odometer: 18,200 km, Status: Rented).
   * Toyota Fortuner (SUV, B 9012 GHI, Dark Grey, Diesel, Odometer: 25,000 km, Status: Available).
   * Honda Civic (Sedan, B 3456 JKL, Red, Gasoline, Odometer: 8,400 km, Status: Maintenance).

### 2.4. Logika CRUD & Controller
* **`VehicleCategoryController`**: Standard resource controller.
* **`VehicleController`**: Resource controller dengan upload gambar (jika ada foto mobil) dan validasi nomor polisi yang unik.
* Gunakan try-catch dan DB Transaction (`DB::beginTransaction()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/vehicle_category/` dan `resources/views/vehicle/`:
* `index.blade.php`: Menampilkan tabel kategori/armada dengan status warna-warni (badge untuk Available, Rented, Maintenance).
* `create.blade.php` & `edit.blade.php`: Form input menggunakan komponen Bootstrap NiceAdmin (termasuk Select2 untuk kategori).

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Jalankan Migrasi & Seeder
```bash
php artisan migrate --path=database/migrations/<nama_file_migration_baru>
php artisan db:seed --class=VehicleCategorySeeder
php artisan db:seed --class=VehicleSeeder
```

### 3.2. Verifikasi Fungsional
1. Akses menu armada sebagai Admin/Superadmin.
2. Tambahkan kategori baru, misal "Logistik".
3. Tambahkan unit mobil baru di bawah kategori "Logistik" dan pastikan validasi license plate duplikat berfungsi.
