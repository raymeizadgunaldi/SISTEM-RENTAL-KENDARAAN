# Task 5: Pencatatan Konsumsi Bahan Bakar (Fuel Logs)

## 1. Deskripsi Fitur
Fitur ini mengelola pencatatan konsumsi bahan bakar (BBM) oleh pengemudi atau admin untuk setiap unit kendaraan. Data yang dicatat meliputi jumlah liter, total biaya pembelian, posisi odometer saat pengisian, dan foto struk pembelian sebagai bukti. Fitur ini membantu mendeteksi efisiensi BBM dan anomali pada kendaraan.

---

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
Buat migrasi untuk tabel `fuel_logs`.
* **Nama Migrasi**: `create_fuel_logs_table`
* **File Target**: [database/migrations/xxxx_xx_xx_xxxxxx_create_fuel_logs_table.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/migrations/)
* **Struktur Skema**:
  ```php
  Schema::create('fuel_logs', function (Blueprint $table) {
      $table->id();
      $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
      $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
      $table->dateTime('log_date');
      $table->double('liters');
      $table->decimal('cost', 12, 2);
      $table->integer('odometer');
      $table->string('receipt_image_path')->nullable();
      $table->timestamps();
  });
  ```

### 2.2. Model FuelLog
Buat model `FuelLog` dengan standard PHP attribute untuk `Fillable`.
* **File Target**: [FuelLog.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Models/FuelLog.php)
* **Definisi Model**:
  ```php
  namespace App\Models;

  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Attributes\Fillable;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;

  #[Fillable(['vehicle_id', 'driver_id', 'log_date', 'liters', 'cost', 'odometer', 'receipt_image_path'])]
  class FuelLog extends Model
  {
      public function vehicle(): BelongsTo
      {
          return $this->belongsTo(Vehicle::class);
      }

      public function driver(): BelongsTo
      {
          return $this->belongsTo(Driver::class);
      }
  }
  ```

### 2.3. Seeder FuelLog
Perbarui `DatabaseSeeder` untuk menyertakan `FuelLogSeeder`.
* **File Target**: [FuelLogSeeder.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/seeders/FuelLogSeeder.php)
* **Data Dummy Realistis**:
  * **Log BBM 1**:
    * Mobil: Toyota Avanza (B 1234 ABC)
    * Pengemudi: Budi Santoso
    * Tanggal: 2026-07-19 08:30:00
    * Jumlah Liter: 25.5
    * Total Biaya: 320000.00
    * Odometer: 12650
  * **Log BBM 2**:
    * Mobil: Toyota Fortuner (B 9012 GHI)
    * Pengemudi: Joko Purwanto
    * Tanggal: 2026-07-20 10:15:00
    * Jumlah Liter: 50.0
    * Total Biaya: 725000.00
    * Odometer: 25200

### 2.4. Logika CRUD di FuelLogController
* **File Target**: [FuelLogController.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Http/Controllers/FuelLogController.php)
* **Aturan Bisnis & Validasi**:
  * Validasi field input wajib seperti `vehicle_id`, `log_date`, `liters`, `cost`, dan `odometer`.
  * Foto struk (`receipt_image`) bertipe `image|mimes:png,jpg,jpeg|max:2048`.
  * Saat menyimpan log baru, update odometer kendaraan (`current_mileage` di tabel `vehicles`) jika odometer pengisian lebih besar dari odometer terkini.
  * Gunakan transaksi DB (`DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/fuel_log/`:
* `index.blade.php`: Menampilkan tabel log pengisian BBM beserta tombol cetak/detail struk.
* `create.blade.php` & `edit.blade.php`: Form input pengisian bahan bakar menggunakan template NiceAdmin, lengkap dengan preview gambar struk.
* `show.blade.php`: Detail struk dan analisis konsumsi rata-rata bahan bakar per km.

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Uji Migrasi & Seeder
Jalankan migrasi dan seeder untuk tabel `fuel_logs`:
```bash
php artisan migrate
php artisan db:seed --class=FuelLogSeeder
```

### 3.2. Uji Fungsional
1. Login sebagai Admin/Driver, buka menu Fuel Logs.
2. Catat pengisian bahan bakar baru untuk Toyota Avanza sebesar 30 liter dengan odometer 12.800 km.
3. Periksa apakah odometer Toyota Avanza di halaman detail mobil otomatis terupdate menjadi 12.800 km.
4. Verifikasi apakah foto struk berhasil diupload dan tersimpan di folder `storage/app/public/img/fuel_logs`.
