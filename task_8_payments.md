# Task 8: Manajemen Pembayaran (Payments)

## 1. Deskripsi Fitur
Mengelola transaksi keuangan atas penyewaan kendaraan. Pelanggan mengunggah bukti transfer, dan Admin memverifikasi pembayaran tersebut. Status pembayaran meliputi: `Unpaid` (Belum Dibayar) → `Paid` (Lunas / Diverifikasi Admin) / `Refunded` (Dikembalikan jika terjadi pembatalan).

---

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
Buat migrasi untuk tabel `payments`.
* **Nama Migrasi**: `create_payments_table`
* **File Target**: [database/migrations/xxxx_xx_xx_xxxxxx_create_payments_table.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/migrations/)
* **Struktur Skema**:
  ```php
  Schema::create('payments', function (Blueprint $table) {
      $table->id();
      $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
      $table->string('payment_method'); // Bank Transfer, Cash, E-Wallet
      $table->dateTime('payment_date');
      $table->decimal('amount', 12, 2);
      $table->enum('status', ['Unpaid', 'Paid', 'Refunded'])->default('Unpaid');
      $table->string('payment_proof_path')->nullable();
      $table->timestamps();
  });
  ```

### 2.2. Model Payment
Buat model `Payment` dengan standard PHP attribute.
* **File Target**: [Payment.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Models/Payment.php)
* **Definisi Model**:
  ```php
  namespace App\Models;

  use Illuminate\Database\Eloquent\Model;
  use Illuminate\Database\Eloquent\Attributes\Fillable;
  use Illuminate\Database\Eloquent\Relations\BelongsTo;

  #[Fillable(['rental_id', 'payment_method', 'payment_date', 'amount', 'status', 'payment_proof_path'])]
  class Payment extends Model
  {
      public function rental(): BelongsTo
      {
          return $this->belongsTo(Rental::class);
      }
  }
  ```

### 2.3. Seeder Payment
Perbarui `DatabaseSeeder` untuk menyertakan `PaymentSeeder`.
* **File Target**: [PaymentSeeder.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/seeders/PaymentSeeder.php)
* **Data Dummy Realistis**:
  * **Pembayaran 1**:
    * Rental: Tautkan ke transaksi sewa Alice Smith (Avanza - Completed)
    * Metode: Bank Transfer
    * Tanggal Bayar: 2026-07-14 09:00:00
    * Jumlah: Rp 450.000
    * Status: Paid
    * Bukti: `img/payments/proof_alice.jpg`
  * **Pembayaran 2**:
    * Rental: Tautkan ke transaksi sewa Bob Johnson (Fortuner - Ongoing)
    * Metode: E-Wallet
    * Tanggal Bayar: 2026-07-17 11:30:00
    * Jumlah: Rp 1.400.000 (Sewa 2 hari)
    * Status: Paid
    * Bukti: `img/payments/proof_bob.jpg`

### 2.4. Logika CRUD di PaymentController
* **File Target**: [PaymentController.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Http/Controllers/PaymentController.php)
* **Aturan Bisnis & Validasi**:
  * Input bukti bayar wajib berupa file gambar (`payment_proof`) dengan mimes `png,jpg,jpeg` dan ukuran maksimal `2048` KB.
  * Ketika Admin mengubah status pembayaran menjadi `Paid` (Diverifikasi), sistem otomatis mengubah status pemesanan sewa (`rentals.status`) yang bernilai `Pending` menjadi `Approved`.
  * Ketika pembayaran ditolak atau di-refund, status pembayaran diset menjadi `Refunded` dan status sewa (`rentals.status`) diset menjadi `Cancelled`.
  * Gunakan transaksi DB (`DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`).

### 2.5. Halaman View
Dibuat di folder `resources/views/payment/`:
* `index.blade.php`: Daftar riwayat transaksi pembayaran dengan filter status `Unpaid`/`Paid`/`Refunded`.
* `create.blade.php`: Halaman bagi Customer untuk mengunggah bukti transfer setelah membuat pemesanan.
* `show.blade.php`: Halaman detail pembayaran (digunakan Admin untuk memeriksa kecocokan jumlah bayar dengan bukti foto transfer) dilengkapi dengan tombol aksi "Setujui Pembayaran" dan "Refund/Batalkan".

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Uji Migrasi & Seeder
Jalankan perintah berikut:
```bash
php artisan migrate
php artisan db:seed --class=PaymentSeeder
```

### 3.2. Uji Fungsional
1. Login sebagai Customer, buat pemesanan baru, lalu masuk ke halaman upload bukti bayar.
2. Upload file bukti bayar berupa gambar PNG, pastikan data tersimpan dengan status awal `Unpaid`.
3. Login sebagai Admin, buka detail pembayaran sewa tersebut, lalu klik tombol "Setujui Pembayaran".
4. Verifikasi bahwa status pembayaran berubah menjadi `Paid` dan status pemesanan rental yang sebelumnya `Pending` otomatis berubah menjadi `Approved`.
