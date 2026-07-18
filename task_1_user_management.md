# Task 1: Autentikasi & Manajemen Pengguna (User Management)

## 1. Deskripsi Fitur
Menyesuaikan sistem autentikasi dan manajemen pengguna (CRUD User) yang sudah ada di Laravel agar mendukung empat peran pengguna sesuai PRD:
1. **Superadmin** (Pengelola Rental dengan akses keuangan & sistem)
2. **Admin** (Staf operasional harian)
3. **Driver** (Pengemudi)
4. **Customer** (Pelanggan)

## 2. Rincian Perubahan Teknis

### 2.1. Migrasi Database
Ubah definisi kolom `role` pada tabel `users`.
* **File Target**: [0001_01_01_000000_create_users_table.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/migrations/0001_01_01_000000_create_users_table.php)
* **Modifikasi**: Ubah tipe kolom enum `role` agar mencakup peran baru:
  ```php
  $table->enum('role', ['Superadmin', 'Admin', 'Driver', 'Customer'])->default('Customer');
  ```

### 2.2. Model User
Pastikan model menggunakan PHP attribute untuk fillable dan casts sesuai standard yang ada.
* **File Target**: [User.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Models/User.php)
* **Atribut**:
  ```php
  #[Fillable(['name', 'email', 'password', 'avatar', 'role'])]
  ```

### 2.3. Seeder User
Perbarui seeder untuk membuat data dummy yang realistis untuk setiap peran pengguna.
* **File Target**: [UserSeeder.php](file:///d:/laravel/uas-raymeizad-gunaldi/database/seeders/UserSeeder.php)
* **Data Dummy Realistis**:
  * **Superadmin**:
    * Nama: Tamus Tahir
    * Email: `tamus@gmail.com`
    * Role: `Superadmin`
  * **Admin**:
    * Nama: John Doe
    * Email: `admin@gmail.com`
    * Role: `Admin`
  * **Driver**:
    * Nama: Budi Santoso
    * Email: `driver@gmail.com`
    * Role: `Driver`
  * **Customer**:
    * Nama: Alice Smith
    * Email: `customer@gmail.com`
    * Role: `Customer`
  * **Password**: Semua akun menggunakan password `password`.

### 2.4. Logika CRUD di UserController
Sesuaikan validasi input dan proses penyimpanan data untuk menyertakan peran pengguna baru.
* **File Target**: [UserController.php](file:///d:/laravel/uas-raymeizad-gunaldi/app/Http/Controllers/UserController.php)
* **Validasi Store & Update**:
  * Pastikan validasi `role` memperbolehkan opsi `Superadmin`, `Admin`, `Driver`, dan `Customer`.
  * Gunakan transaksi DB (`DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`).

### 2.5. Halaman View
Perbarui dropdown pilihan peran pada form tambah dan edit pengguna.
* **Halaman Form Create**: [create.blade.php](file:///d:/laravel/uas-raymeizad-gunaldi/resources/views/user/create.blade.php)
* **Halaman Form Edit**: [edit.blade.php](file:///d:/laravel/uas-raymeizad-gunaldi/resources/views/user/edit.blade.php)
* **Perubahan HTML**:
  ```html
  <select class="form-select select2-default" id="role" name="role" required>
      <option value="">Pilih Role</option>
      <option value="Superadmin" @selected(old('role') == 'Superadmin')>Superadmin</option>
      <option value="Admin" @selected(old('role') == 'Admin')>Admin</option>
      <option value="Driver" @selected(old('role') == 'Driver')>Driver</option>
      <option value="Customer" @selected(old('role') == 'Customer')>Customer</option>
  </select>
  ```

---

## 3. Rencana Pengujian & Verifikasi

### 3.1. Uji Migrasi & Seeder
Jalankan perintah berikut untuk menyegarkan database:
```bash
php artisan migrate:fresh --seed
```
Pastikan data pengguna berhasil dimasukkan ke dalam database.

### 3.2. Uji CRUD & Login
1. Login sebagai `Superadmin` (`tamus@gmail.com`), buka menu User Management.
2. Tambahkan pengguna baru dengan peran `Driver` dan `Customer`.
3. Verifikasi edit data pengguna dan ubah perannya.
4. Hapus pengguna pengetesan dan pastikan avatar terhapus dari storage.
