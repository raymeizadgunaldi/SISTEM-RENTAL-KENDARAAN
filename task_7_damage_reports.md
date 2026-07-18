# Task 7: Laporan Kerusakan Kendaraan (Damage Reports)

## 1. Deskripsi Fitur
Fitur ini mencatat laporan kerusakan kendaraan baik sebelum sewa (checklist inspeksi serah-terima), kerusakan akibat kecelakaan/pemakaian selama masa sewa, maupun temuan saat unit kembali. Pelapor bisa berupa Customer, Driver, maupun Admin. Status laporan meliputi: `Reported` (Dilaporkan) → `Investigating` (Sedang Diperiksa) → `Repaired` (Selesai Diperbaiki) / `Ignored` (Dibiarkan/Tidak Mempengaruhi Operasional).

---

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
Buat migrasi untuk tabel `damage_reports`.
* **Nama Migrasi**: `create_damage_reports_table`
* **File Target**: [database/migrations/xxxx_xx_xx_xxxxxx_create_damage_reports_table.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/migrations/)
* **Struktur Skema**:
  ```php
  Schema::create('damage_reports', function (Blueprint $table) {
      $table->id();
      $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
      $table->foreignId('rental_id')->nullable()->constrained('rentals')->nullOnDelete();
      $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
      $table->dateTime('report_date');
      $table->text('description');
      $table->enum('severity', ['Low', 'Medium', 'High']);
      $table->enum('status', ['Reported', 'Investigating', 'Repaired', 'Ignored'])->default('Reported');
      $table->text('photos')->nullable(); // Menyimpan JSON Array path foto
      $table->timestamps();
  });
  ```

### 2.2. Model DamageReport
Buat model `DamageReport` dengan cast `photos` sebagai array.
* **File Target**: [DamageReport.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Models/DamageReport.php)
* **Definisi Model**:
  ```php
  namespace App\Models;

  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Attributes\Fillable;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;

  #[Fillable(['vehicle_id', 'rental_id', 'reported_by', 'report_date', 'description', 'severity', 'status', 'photos'])]
  class DamageReport extends Model
  {
      public function vehicle(): BelongsTo
      {
          return $this->belongsTo(Vehicle::class);
      }

      public function rental(): BelongsTo
      {
          return $this->belongsTo(Rental::class);
      }

      public function reporter(): BelongsTo
      {
          return $this->belongsTo(User::class, 'reported_by');
      }

      protected function casts(): array
      {
          return [
              'photos' => 'array',
          ];
      }
  }
  ```

### 2.3. Seeder DamageReport
Perbarui `DatabaseSeeder` untuk menyertakan `DamageReportSeeder`.
* **File Target**: [DamageReportSeeder.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/seeders/DamageReportSeeder.php)
* **Data Dummy Realistis**:
  * **Kerusakan 1**:
    * Mobil: Toyota Avanza (B 1234 ABC)
    * Sewa: Tautkan ke transaksi sewa Alice Smith yang sudah selesai.
    * Pelapor: Budi Santoso (Driver)
    * Deskripsi: Baret halus pada bumper depan sebelah kanan bawah.
    * Keparahan: Low
    * Status: Ignored
    * Foto: `["img/damage_reports/avanza_baret.jpg"]`
  * **Kerusakan 2**:
    * Mobil: Honda Civic (B 3456 JKL)
    * Sewa: Null (Insiden saat parkir di garasi)
    * Pelapor: John Doe (Admin)
    * Deskripsi: Penyok cukup besar pada pintu pengemudi akibat terbentur pilar garasi.
    * Keparahan: Medium
    * Status: Investigating
    * Foto: `["img/damage_reports/civic_penyok.jpg"]`

### 2.4. Logika CRUD di DamageReportController
* **File Target**: [DamageReportController.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Http/Controllers/DamageReportController.php)
* **Aturan Bisnis & Validasi**:
  * Upload foto mendukung multipel file (`photos.*` bertipe `image|mimes:png,jpg,jpeg|max:2048`).
  * Simpan file ke disk `public` di folder `img/damage_reports` dan simpan dalam format array JSON ke kolom `photos`.
  * Jika Admin mengubah status laporan menjadi `Investigating` dan keparahan `High`/`Medium`, otomatis ubah status kendaraan terkait menjadi `Maintenance` atau `OutOfService`.
  * Gunakan transaksi DB (`DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/damage_report/`:
* `index.blade.php`: Daftar seluruh laporan kerusakan lengkap dengan badge keparahan (hijau/kuning/merah) dan status penanganan.
* `create.blade.php`: Form pembuatan laporan kerusakan (memilih mobil, memilih rental terkait jika ada, mengisi deskripsi, melampirkan multipel foto).
* `show.blade.php`: Detail laporan kerusakan yang menampilkan carousel galeri foto kerusakan dan tombol perubahan status investigasi/perbaikan untuk admin.

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Uji Migrasi & Seeder
Jalankan perintah berikut:
```bash
php artisan migrate
php artisan db:seed --class=DamageReportSeeder
```

### 3.2. Uji Fungsional
1. Login sebagai Driver/Customer, buat laporan kerusakan baru untuk Mitsubishi Xpander, isi deskripsi "kaca spion kiri pecah", keparahan "Medium", lampirkan 2 foto.
2. Periksa di dashboard admin apakah laporan masuk dan foto-foto tampil dalam bentuk galeri di halaman detail.
3. Login sebagai Admin, ubah status laporan tersebut menjadi `Investigating`. Pastikan status mobil Xpander berubah dari `Available`/`Rented` menjadi `Maintenance`.
