# Task 9: Manajemen Asuransi Kendaraan (Insurance Records)

## 1. Deskripsi Fitur
Mengelola dan melacak data polis asuransi untuk setiap kendaraan guna memastikan seluruh unit armada memiliki perlindungan hukum dan finansial yang aktif. Sistem juga mendeteksi masa berlaku asuransi dan menampilkan peringatan (alert/warning) jika masa aktif asuransi akan habis dalam waktu kurang dari 30 hari.

---

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
Buat migrasi untuk tabel `insurance_records`.
* **Nama Migrasi**: `create_insurance_records_table`
* **File Target**: [database/migrations/xxxx_xx_xx_xxxxxx_create_insurance_records_table.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/migrations/)
* **Struktur Skema**:
  ```php
  Schema::create('insurance_records', function (Blueprint $table) {
      $table->id();
      $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
      $table->string('provider_name'); // Garda Oto, Allianz, AXA, dll.
      $table->string('policy_number');
      $table->date('start_date');
      $table->date('end_date');
      $table->decimal('premium_cost', 12, 2);
      $table->text('coverage_details');
      $table->enum('status', ['Active', 'Expired'])->default('Active');
      $table->timestamps();
  });
  ```

### 2.2. Model InsuranceRecord
Buat model `InsuranceRecord` dengan standard PHP attribute.
* **File Target**: [InsuranceRecord.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Models/InsuranceRecord.php)
* **Definisi Model**:
  ```php
  namespace App\Models;

  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Attributes\Fillable;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;

  #[Fillable(['vehicle_id', 'provider_name', 'policy_number', 'start_date', 'end_date', 'premium_cost', 'coverage_details', 'status'])]
  class InsuranceRecord extends Model
  {
      public function vehicle(): BelongsTo
      {
          return $this->belongsTo(Vehicle::class);
      }
  }
  ```

### 2.3. Seeder InsuranceRecord
Perbarui `DatabaseSeeder` untuk menyertakan `InsuranceRecordSeeder`.
* **File Target**: [InsuranceRecordSeeder.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/seeders/InsuranceRecordSeeder.php)
* **Data Dummy Realistis**:
  * **Polis Asuransi 1**:
    * Mobil: Toyota Avanza (B 1234 ABC)
    * Provider: Garda Oto
    * Nomor Polis: GO-8891223-2025
    * Masa Berlaku: 1 Januari 2025 s.d. 31 Desember 2026 (Status: Active)
    * Premi: Rp 3.500.000
    * Cakupan: All Risk (Kerusakan tabrakan, lecet, banjir, kehilangan)
  * **Polis Asuransi 2**:
    * Mobil: Honda Civic (B 3456 JKL)
    * Provider: Allianz Indonesia
    * Nomor Polis: AL-7729901-2025
    * Masa Berlaku: 1 Agustus 2025 s.d. 1 Agustus 2026 (Status: Active - Berakhir < 30 hari dari tgl simulasi Juli 2026)
    * Premi: Rp 5.500.000
    * Cakupan: Total Loss Only (TLO - Kerusakan > 75% & kehilangan)

### 2.4. Logika CRUD di InsuranceRecordController
* **File Target**: [InsuranceRecordController.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Http/Controllers/InsuranceRecordController.php)
* **Aturan Bisnis & Validasi**:
  * Validasi mewajibkan pengisian `vehicle_id`, `provider_name`, `policy_number`, `start_date`, dan `end_date`.
  * Status asuransi secara dinamis ditentukan: jika tanggal hari ini melebihi `end_date`, status asuransi di-update menjadi `Expired`.
  * Sediakan query scope atau metode helper untuk memfilter polis yang hampir kedaluwarsa (yaitu `end_date` berada dalam rentang `now()` hingga `now()->addDays(30)`).
  * Gunakan transaksi DB (`DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/insurance_record/`:
* `index.blade.php`: Daftar seluruh polis asuransi unit armada, lengkap dengan badge status `Active` (Hijau) atau `Expired` (Merah). Menampilkan alert box di bagian atas halaman jika ada asuransi yang akan habis dalam waktu kurang dari 30 hari.
* `create.blade.php` & `edit.blade.php`: Form pengisian data polis asuransi baru.
* `show.blade.php`: Halaman detail asuransi.

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Uji Migrasi & Seeder
Jalankan perintah berikut:
```bash
php artisan migrate
php artisan db:seed --class=InsuranceRecordSeeder
```

### 3.2. Uji Fungsional
1. Login sebagai Admin, akses menu Asuransi Kendaraan.
2. Periksa apakah muncul banner peringatan/alert "Asuransi Honda Civic (B 3456 JKL) akan kedaluwarsa dalam XX hari!" di halaman list/index asuransi.
3. Tambahkan polis asuransi baru dengan `end_date` kemarin, pastikan status otomatis tersimpan/tampil sebagai `Expired`.
