# Product Requirement Document (PRD)
## Sistem Manajemen Rental Kendaraan (Fleet & Rental Management System)

| Informasi Dokumen | |
| --- | --- |
| **Proyek** | Sistem Rental Kendaraan |
| **Peran Penulis** | Senior Product Manager & Tech Lead |
| **Status** | Approved / Ready for Development |
| **Versi** | 1.0.0 |
| **Tanggal** | 18 Juli 2026 |

---

## 1. Latar Belakang & Pernyataan Masalah

Perusahaan rental kendaraan skala menengah hingga besar menghadapi kompleksitas tinggi dalam mengoperasikan armada mereka secara harian. Tanpa sistem yang terintegrasi, operasional perusahaan rentan terhadap beberapa kendala berikut:
* **Inkonsistensi Data Armada**: Sulit memantau posisi, status ketersediaan (tersedia, disewa, dalam perawatan), dan detail masa aktif dokumen kendaraan seperti asuransi dan pajak.
* **Manajemen Pemesanan Manual**: Pemesanan dari pelanggan yang dilakukan via chat atau telepon seringkali menyebabkan *double-booking* atau kesalahan alokasi pengemudi.
* **Kurangnya Transparansi Kondisi Kendaraan**: Kerusakan yang luput dari laporan serah-terima kendaraan memicu perselisihan tentang pihak yang bertanggung jawab atas biaya perbaikan.
* **Kebocoran Operasional**: Ketiadaan pencatatan bahan bakar (*fuel log*) dan riwayat perawatan (*maintenance*) membuat analisis efisiensi biaya kendaraan sulit dilakukan secara akurat.

Sistem Rental Kendaraan ini hadir sebagai solusi ujung-ke-ujung (end-to-end) untuk digitalisasi seluruh alur bisnis rental, mulai dari katalog kendaraan, manajemen pemesanan & pembayaran, penugasan pengemudi, hingga pemantauan aspek kepemilikan aset (asuransi, BBM, perawatan, dan pelaporan kerusakan).

---

## 2. Target Pengguna (User Personas)

Sistem ini dirancang untuk melayani tiga aktor utama dengan peran dan kebutuhan berbeda:

1. **Pengelola Rental (Admin)**
   * **Tujuan**: Memantau ketersediaan armada, mengelola pesanan masuk, menunjuk pengemudi, menyetujui pembayaran, memantau jadwal perawatan berkala, serta melihat laporan kondisi kendaraan dan laba-rugi operasional.
   * **Platform**: Dashboard Web Admin.

2. **Pengemudi (Driver)**
   * **Tujuan**: Melihat jadwal tugas penjemputan, memperbarui status perjalanan (penjemputan, perjalanan, selesai), melaporkan log pengisian bahan bakar, dan melaporkan kejadian luar biasa (mis. kecelakaan atau mogok).
   * **Platform**: Web/Mobile Portal Driver.

3. **Pelanggan (Customer)**
   * **Tujuan**: Mencari armada berdasarkan kategori, membuat pemesanan rental, melakukan pembayaran, memilih opsi menggunakan pengemudi, serta memantau status sewa.
   * **Platform**: Portal Pelanggan (Web/Mobile Responsive).

---

## 3. Fitur Utama & Kebutuhan Fungsional

### F1. Katalog Kendaraan dan Kategori
* Mengelompokkan kendaraan berdasarkan kategori (misalnya: SUV, Sedan, MPV, Logistik).
* Menampilkan informasi detail kendaraan seperti nomor polisi, merek, model, warna, tipe transmisi, kapasitas penumpang, serta status ketersediaan terkini.

### F2. Pemesanan dan Manajemen Rental
* Pelanggan dapat memesan kendaraan dengan menentukan tanggal mulai, tanggal selesai, jenis sewa (lepas kunci atau dengan pengemudi), dan lokasi penjemputan.
* Sistem menghitung tarif sewa otomatis berdasarkan durasi dan tarif dasar kategori kendaraan.
* Admin dapat menyetujui, menjadwalkan ulang, atau membatalkan pemesanan sewa.

### F3. Data Pengemudi dan Penugasan
* Manajemen database pengemudi termasuk detail nomor SIM, tipe SIM (A, B1, B2), nomor telepon, dan status tugas pengemudi (standby, on-trip, off).
* Sistem melakukan penugasan otomatis atau manual kepada pengemudi yang memenuhi kualifikasi SIM untuk kendaraan terkait.

### F4. Pencatatan Konsumsi Bahan Bakar (Fuel Logs)
* Pengemudi atau admin menginput data pengisian BBM: jumlah liter, biaya pembelian, kilometer terakhir pada odometer (mileage), serta mengunggah foto struk pembelian.
* Sistem menghitung rata-rata konsumsi bahan bakar per kilometer (efisiensi BBM) untuk setiap kendaraan secara berkala.

### F5. Jadwal dan Riwayat Perawatan Kendaraan (Maintenance Records)
* Perencanaan perawatan berkala (ganti oli, servis mesin, uji emisi) berdasarkan tanggal kalender atau batas pencapaian odometer kendaraan.
* Pencatatan riwayat servis komprehensif, mencakup rincian suku cadang yang diganti, nama bengkel, tanggal pengerjaan, status pengerjaan, dan total biaya.

### F6. Laporan Kerusakan Kendaraan (Damage Reports)
* Pencatatan laporan kerusakan sebelum sewa (checklist inspeksi serah-terima) maupun kerusakan akibat kecelakaan/pemakaian selama masa sewa.
* Laporan mencakup tingkat keparahan (*severity*), deskripsi visual kerusakan, foto bukti fisik, status perbaikan, serta pelapor (customer/driver/admin).

### F7. Manajemen Asuransi Kendaraan (Insurance Records)
* Penyimpanan dokumen polis asuransi setiap armada, mencakup nama perusahaan asuransi, nomor polis, masa berlaku, premi tahunan, dan detail pertanggungan (*coverage*).
* Sistem mengirimkan notifikasi peringatan kepada Admin sebelum masa berlaku asuransi berakhir (misalnya H-30 dan H-7).

---

## 4. Skema Data & Arsitektur

### 4.1. Penjelasan Naratif Struktur Tabel (10 Tabel Baru)

Untuk memfasilitasi kebutuhan fungsional di atas, kami merancang database relasional dengan minimal 10 entitas baru di luar tabel bawaan framework (`users` dan `settings`):

1. **`vehicle_categories`**: Menyimpan pengelompokan tipe kendaraan beserta deskripsi dasar dan tarif dasar per harinya.
2. **`vehicles`**: Entitas utama representasi unit armada. Terhubung ke `vehicle_categories` dan memantau status fisik unit serta posisi kilometer terakhir (*current odometer*).
3. **`customers`**: Menyimpan profil pelanggan, verifikasi identitas (NIK), nomor SIM pelanggan (penting jika lepas kunci), dan alamat.
4. **`drivers`**: Menyimpan profil pengemudi yang dipekerjakan oleh rental, nomor SIM, jenis SIM, serta status penugasannya.
5. **`rentals`**: Tabel transaksi utama yang menghubungkan pelanggan (`customers`), unit mobil (`vehicles`), dan pengemudi (`drivers`). Mencatat tanggal pemesanan, tanggal aktual pengembalian, status sewa, serta pencapaian odometer awal/akhir.
6. **`fuel_logs`**: Log historis konsumsi bahan bakar setiap unit kendaraan, digunakan untuk memonitor pengeluaran BBM operasional dan mendeteksi anomali konsumsi mesin.
7. **`maintenance_records`**: Jadwal dan riwayat servis setiap armada guna memastikan keselamatan operasional armada dan mendeteksi biaya pemeliharaan berkala.
8. **`damage_reports`**: Laporan insiden kerusakan fisik pada kendaraan. Tabel ini dapat ditautkan ke rental transaksi spesifik (`rentals`) untuk menentukan tanggung jawab klaim deposit atau asuransi.
9. **`payments`**: Transaksi keuangan pembayaran sewa dari pelanggan, mencatat metode pembayaran, jumlah bayar, status transaksi (unpaid, paid, refunded), dan tautan bukti transfer.
10. **`insurance_records`**: Manajemen data polis asuransi dari setiap kendaraan untuk memastikan kepatuhan hukum dan proteksi finansial aset.

---

### 4.2. Entity Relationship Diagram (ERD) - Mermaid

Berikut adalah visualisasi hubungan antar entitas di dalam database menggunakan format diagram Mermaid:

```mermaid
erDiagram
    users {
        bigint id PK
        string email
        string password
        string role
        datetime created_at
    }

    vehicle_categories {
        bigint id PK
        string name "SUV / Sedan / MPV"
        string slug
        text description
        decimal base_fare "Tarif sewa dasar harian"
        datetime created_at
        datetime updated_at
    }

    vehicles {
        bigint id PK
        bigint category_id FK "Relasi ke vehicle_categories"
        string brand "Toyota / Honda / Mitsubishi"
        string model "Avanza / Pajero / Civic"
        string license_plate UK "Nomor Polisi"
        integer year
        string color
        string status "Available / Rented / Maintenance / OutOfService"
        string fuel_type "Gasoline / Diesel / Electric"
        integer current_mileage "Kilometer Odometer Terkini"
        integer last_service_mileage
        datetime created_at
        datetime updated_at
    }

    customers {
        bigint id PK
        bigint user_id FK "Relasi ke users (Opsional)"
        string name
        string email
        string phone
        string nik "Nomor KTP"
        string sim_number "Nomor SIM A/B"
        text address
        datetime created_at
        datetime updated_at
    }

    drivers {
        bigint id PK
        bigint user_id FK "Relasi ke users"
        string name
        string phone
        string sim_number "Nomor SIM driver"
        string sim_type "A / B1 / B2"
        string status "Available / OnTrip / Inactive"
        datetime created_at
        datetime updated_at
    }

    rentals {
        bigint id PK
        bigint customer_id FK "Relasi ke customers"
        bigint vehicle_id FK "Relasi ke vehicles"
        bigint driver_id FK "Relasi ke drivers (Nullable jika lepas kunci)"
        datetime booking_date
        datetime start_date
        datetime end_date
        datetime actual_return_date "Tanggal pengembalian aktual"
        integer start_mileage "Odometer saat keluar"
        integer end_mileage "Odometer saat kembali"
        decimal total_price "Total biaya sewa harian + pengemudi"
        string status "Pending / Approved / Ongoing / Completed / Cancelled"
        datetime created_at
        datetime updated_at
    }

    payments {
        bigint id PK
        bigint rental_id FK "Relasi ke rentals"
        string payment_method "Bank Transfer / Cash / E-Wallet"
        datetime payment_date
        decimal amount "Jumlah bayar"
        string status "Unpaid / Paid / Refunded"
        string payment_proof_path "Path file bukti transfer"
        datetime created_at
        datetime updated_at
    }

    fuel_logs {
        bigint id PK
        bigint vehicle_id FK "Relasi ke vehicles"
        bigint driver_id FK "Relasi ke drivers (Nullable)"
        datetime log_date
        double liters "Jumlah liter BBM"
        decimal cost "Total biaya beli BBM"
        integer odometer "Kilometer saat pengisian"
        string receipt_image_path "Path struk BBM"
        datetime created_at
        datetime updated_at
    }

    maintenance_records {
        bigint id PK
        bigint vehicle_id FK "Relasi ke vehicles"
        string maintenance_type "Routine / Repair"
        text description "Detail pengerjaan servis"
        decimal cost "Biaya pengerjaan"
        datetime scheduled_date
        datetime completed_date
        string workshop_name "Nama Bengkel"
        string status "Scheduled / InProgress / Completed"
        datetime created_at
        datetime updated_at
    }

    damage_reports {
        bigint id PK
        bigint vehicle_id FK "Relasi ke vehicles"
        bigint rental_id FK "Relasi ke rentals (Nullable jika insiden umum)"
        bigint reported_by FK "Relasi ke users (Pelapor)"
        datetime report_date
        text description "Deskripsi area dan jenis kerusakan"
        string severity "Low / Medium / High"
        string status "Reported / Investigating / Repaired / Ignored"
        text photos "JSON array path foto kerusakan"
        datetime created_at
        datetime updated_at
    }

    insurance_records {
        bigint id PK
        bigint vehicle_id FK "Relasi ke vehicles"
        string provider_name "Nama Perusahaan Asuransi"
        string policy_number "Nomor Polis Asuransi"
        datetime start_date "Awal Tanggal Proteksi"
        datetime end_date "Masa Kedaluwarsa Polis"
        decimal premium_cost "Premi Tahunan"
        text coverage_details "Detail tanggungan asuransi"
        string status "Active / Expired"
        datetime created_at
        datetime updated_at
    }

    %% Relasi Antar Tabel
    users ||--o| customers : "has profile"
    users ||--o| drivers : "has profile"
    vehicle_categories ||--o{ vehicles : "contains"
    vehicles ||--o{ rentals : "rented out"
    customers ||--o{ rentals : "places"
    drivers ||--o{ rentals : "drives for"
    rentals ||--o{ payments : "bills"
    vehicles ||--o{ fuel_logs : "consumes fuel"
    drivers ||--o{ fuel_logs : "records log"
    vehicles ||--o{ maintenance_records : "undergoes"
    vehicles ||--o{ damage_reports : "suffers"
    rentals ||--o{ damage_reports : "incident during"
    users ||--o{ damage_reports : "reports"
    vehicles ||--o{ insurance_records : "insured under"
```

---

## 5. Alur Bisnis Utama (Core Business Flows)

### 5.1. Alur Transaksi Rental (Rental Lifecycle)

Alur transaksi sewa kendaraan dari pemesanan awal hingga pengembalian unit serta penutupan transaksi digambarkan dalam diagram status di bawah ini:

```mermaid
stateDiagram-v2
    [*] --> Pending : Customer memesan unit (Rental dibuat)
    
    Pending --> Approved : Admin memverifikasi identitas, pembayaran DP & alokasi driver (jika ada)
    Pending --> Cancelled : Pemesanan kedaluwarsa / ditolak / dibatalkan pelanggan
    
    Approved --> Ongoing : Unit diserahterimakan ke Customer & Odometer awal dicatat (Perjalanan mulai)
    Approved --> Cancelled : Pembatalan sepihak sebelum hari H (Refund diproses)
    
    Ongoing --> Completed : Unit dikembalikan ke garasi, dicek kerusakannya, odometer akhir dicatat & sisa pembayaran lunas
    Ongoing --> Ongoing : Terjadi kecelakaan/insiden -> Laporan kerusakan dibuat, unit tetap jalan atau ditukar unit cadangan
    
    Completed --> [*] : Transaksi Selesai (Archived)
    Cancelled --> [*] : Transaksi Batal
```

**Penjelasan Status & Transisi**:
1. **`Pending`**: Status awal ketika pemesanan dibuat oleh pelanggan melalui portal. Unit dipesan sementara tetapi belum dikunci dari antrean.
2. **`Approved`**: Admin menyetujui pemesanan setelah memastikan validitas pembayaran uang muka (DP), kelayakan administrasi KTP/SIM pelanggan, serta ketersediaan pengemudi. Unit dikunci untuk tanggal tersebut.
3. **`Ongoing`**: Status aktif ketika unit kendaraan diserahkan ke pelanggan (atau pengemudi menjemput). Admin atau Driver mencatat odometer awal (*start_mileage*) dan kondisi awal mobil.
4. **`Completed`**: Pelanggan mengembalikan kendaraan. Admin memverifikasi odometer akhir (*end_mileage*) untuk menghitung kelebihan durasi (*overtime*) jika ada, memeriksa kelengkapan fisik mobil, dan menerima pelunasan biaya sewa.
5. **`Cancelled`**: Pemesanan batal sebelum perjalanan dimulai. Hal ini bisa terjadi karena pelanggan membatalkan pesanan, pembayaran gagal, atau kegagalan verifikasi data oleh admin.

---

### 5.2. Alur Manajemen Perawatan & Kerusakan Kendaraan

Berikut alur integrasi ketika kendaraan mengalami kerusakan di jalan atau masuk waktu servis rutin:

```mermaid
flowchart TD
    A[Kendaraan Beroperasi] --> B{Apakah Butuh Servis/Mengalami Kerusakan?}
    B -- Servis Rutin / Odometer Tercapai --> C[Buat Jadwal di Maintenance Records]
    B -- Insiden di Perjalanan --> D[Driver/Customer Buat Damage Report]
    
    C --> E[Ubah Status Kendaraan ke Maintenance]
    D --> F[Investigasi Tingkat Kerusakan oleh Admin]
    
    F -- Kerusakan Ringan --> G[Kendaraan Tetap Beroperasi]
    F -- Kerusakan Berat --> H[Ubah Status Kendaraan ke Maintenance & Klaim Asuransi]
    
    E --> I[Servis Selesai & Catat Rincian Biaya]
    J[Klaim Disetujui & Mobil Diperbaiki di Bengkel] --> I
    
    I --> K[Ubah Status Kendaraan ke Available & Perbarui Odometer]
    G --> K
```

---

## 6. Kebutuhan Non-Fungsional (Non-Functional Requirements)

1. **Keamanan Data & Hak Akses (Security & RBAC)**:
   * Autentikasi ketat menggunakan token JWT atau session.
   * Hak akses terbatas berbasis peran (Role-Based Access Control / RBAC):
     * *Superadmin*: Memiliki akses penuh terhadap keuangan, pengaturan sistem, dan penghapusan data.
     * *Admin*: Mengelola operasional rental harian, asuransi, BBM, dan jadwal servis.
     * *Driver*: Hanya memiliki akses logistik pengiriman, pengisian BBM, dan laporan kerusakan unit yang ia bawa.
     * *Customer*: Hanya dapat melihat katalog mobil, mengelola profil pribadi, pemesanan, dan pembayaran miliknya sendiri.
2. **Skalabilitas & Performa (Scalability & Performance)**:
   * API response time harus berada di bawah 500ms untuk endpoint umum.
   * Pencarian katalog mobil harus responsif dan mendukung pencarian cepat dengan indexing kolom `category_id`, `brand`, dan `model`.
3. **Audit Trails**:
   * Setiap perubahan status pada tabel `rentals` (mis. dari Approved menjadi Ongoing) harus mencatat waktu transisi secara presisi untuk pelacakan performa operasional.
4. **Notifikasi Otomatis (Alerting)**:
   * Pengiriman notifikasi internal kepada admin terkait:
     * Tanggal kedaluwarsa asuransi (`insurance_records`) H-30.
     * Jadwal perawatan berkala kendaraan (`maintenance_records`) yang terlewat.
