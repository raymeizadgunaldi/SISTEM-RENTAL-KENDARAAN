# Task 6: Jadwal & Riwayat Perawatan Kendaraan (Maintenance Records)

## 1. Deskripsi Fitur
Mengelola perencanaan perawatan berkala (seperti ganti oli, servis mesin, uji emisi) dan riwayat perbaikan kendaraan. Status perawatan meliputi: `Scheduled` (Direnwalkan) → `InProgress` (Sedang Dikerjakan) → `Completed` (Selesai). Perawatan yang selesai akan memperbarui data odometer servis terakhir pada unit armada.

---

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
Buat migrasi untuk tabel `maintenance_records`.
* **Nama Migrasi**: `create_maintenance_records_table`
* **File Target**: [database/migrations/xxxx_xx_xx_xxxxxx_create_maintenance_records_table.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/migrations/)
* **Struktur Skema**:
  ```php
  Schema::create('maintenance_records', function (Blueprint $table) {
      $table->id();
      $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
      $table->enum('maintenance_type', ['Routine', 'Repair']);
      $table->text('description');
      $table->decimal('cost', 12, 2)->default(0);
      $table->dateTime('scheduled_date');
      $table->dateTime('completed_date')->nullable();
      $table->string('workshop_name');
      $table->enum('status', ['Scheduled', 'InProgress', 'Completed'])->default('Scheduled');
      $table->timestamps();
  });
  ```

### 2.2. Model MaintenanceRecord
Buat model `MaintenanceRecord` dengan standard PHP attribute.
* **File Target**: [MaintenanceRecord.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Models/MaintenanceRecord.php)
* **Definisi Model**:
  ```php
  namespace App\Models;

  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Attributes\Fillable;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;

  #[Fillable(['vehicle_id', 'maintenance_type', 'description', 'cost', 'scheduled_date', 'completed_date', 'workshop_name', 'status'])]
  class MaintenanceRecord extends Model
  {
      public function vehicle(): BelongsTo
      {
          return $this->belongsTo(Vehicle::class);
      }
  }
  ```

### 2.3. Seeder MaintenanceRecord
Perbarui `DatabaseSeeder` untuk menyertakan `MaintenanceRecordSeeder`.
* **File Target**: [MaintenanceRecordSeeder.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/seeders/MaintenanceRecordSeeder.php)
* **Data Dummy Realistis**:
  * **Servis 1**:
    * Mobil: Toyota Avanza (B 1234 ABC)
    * Tipe: Routine (Servis Oli & Filter)
    * Deskripsi: Ganti oli mesin Shell Helix, filter oli baru, cek angin ban.
    * Biaya: Rp 450.000
    * Tanggal Jadwal: 2026-07-10
    * Tanggal Selesai: 2026-07-10
    * Bengkel: Auto2000 Cilandak
    * Status: Completed
  * **Servis 2**:
    * Mobil: Honda Civic (B 3456 JKL)
    * Tipe: Repair (Perbaikan Kampas Rem)
    * Deskripsi: Bunyi berdecit pada roda depan, ganti kampas rem depan kiri-kanan.
    * Biaya: Rp 1.200.000
    * Tanggal Jadwal: 2026-07-18
    * Bengkel: Honda Prima Fatmawati
    * Status: InProgress

### 2.4. Logika CRUD di MaintenanceRecordController
* **File Target**: [MaintenanceRecordController.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Http/Controllers/MaintenanceRecordController.php)
* **Aturan Bisnis & Validasi**:
  * Validasi pembuatan jadwal perawatan baru (`vehicle_id`, `maintenance_type`, `scheduled_date`, `workshop_name` wajib diisi).
  * Saat mengubah status ke `InProgress`, status kendaraan (`vehicles.status`) otomatis berubah menjadi `Maintenance`.
  * Saat mengubah status ke `Completed`, admin wajib mengisi `completed_date` dan `cost` akhir. Status kendaraan (`vehicles.status`) kembali menjadi `Available`, dan kolom `last_service_mileage` pada mobil di-update dengan nilai `current_mileage` saat itu.
  * Gunakan transaksi DB (`DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/maintenance_record/`:
* `index.blade.php`: Daftar riwayat servis dan jadwal servis mendatang dengan badge warna dinamis sesuai status.
* `create.blade.php` & `edit.blade.php`: Form penjadwalan dan pembaruan riwayat perawatan.
* `show.blade.php`: Detail pengerjaan servis beserta ringkasan suku cadang/biaya.

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Uji Migrasi & Seeder
Jalankan migrasi dan seeder:
```bash
php artisan migrate
php artisan db:seed --class=MaintenanceRecordSeeder
```

### 3.2. Uji Fungsional
1. Login sebagai Admin, buat jadwal perawatan rutin baru untuk Toyota Fortuner pada status `Scheduled`.
2. Ubah status perawatan Fortuner tersebut menjadi `InProgress`, pastikan status unit mobil Fortuner berubah otomatis menjadi `Maintenance` di katalog kendaraan.
3. Selesaikan perawatan dengan klik tombol "Selesaikan Perawatan", isi biaya sebesar Rp 800.000 dan tanggal selesai, verifikasi status mobil Fortuner kembali ke `Available` dan `last_service_mileage` terupdate.
