# Database — `db_rumah_sakti_R4`

Skema database MySQL untuk proyek **Antrean Klinik Online** yang sudah di-deploy di Railway (`mysql:9`).

## Cara Menghubungkan ke Lokal

1. Salin `.env.example` menjadi `.env`.
2. Isi variabel database di `.env` menggunakan kredensial yang dibagikan secara privat oleh tim:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=` *(host publik Railway)*
   - `DB_PORT=` *(port publik Railway)*
   - `DB_DATABASE=db_rumah_sakti_R4`
   - `DB_USERNAME=`
   - `DB_PASSWORD=`
3. Atur driver session menjadi file:
   - `SESSION_DRIVER=file`
4. **Penting:** Jangan commit file `.env` ke GitHub, dan hindari menjalankan `php artisan migrate:fresh` langsung ke database bersama agar tabel dan data yang sudah dibuat tidak terhapus.

---

## Catatan `SESSION_DRIVER=file`

Pada file `.env.example` bawaan Laravel tertulis `SESSION_DRIVER=database`. Saat menjalankan aplikasi dengan database `db_rumah_sakti_R4`, **wajib menggantinya menjadi `SESSION_DRIVER=file`** di `.env` karena:
1. Skema `db_rumah_sakti_R4` hanya terdiri dari 16 tabel domain klinik dan **tidak menyertakan tabel `sessions`**.
2. Menggunakan `SESSION_DRIVER=database` akan menyebabkan error `Base table or view not found: sessions` saat membuka halaman web.
3. Dengan `SESSION_DRIVER=file`, session disimpan lokal di `storage/framework/sessions` tanpa mengganggu struktur database bersama di Railway.

---

## Arsip Skema SQL & Ringkasan Relasi 16 Tabel

Seluruh DDL tabel tersimpan di [`database/sql/db_rumah_sakti_R4.sql`](./sql/db_rumah_sakti_R4.sql) (total **16 tabel**):

### 1. Pengguna & Master Data
- **`users`**: Akun login multi-role (`admin`, `dokter`, `pasien`).
- **`patients`**: Profil pasien, berelasi `1:1` ke `users` (`user_id` → `users.id`, `ON DELETE CASCADE`).
- **`polyclinics`**: Master data poliklinik.
- **`doctors`**: Profil dokter, berelasi `1:1` ke `users` (`user_id` → `users.id`, `ON DELETE CASCADE`) dan `N:1` ke `polyclinics` (`polyclinic_id` → `polyclinics.id`, `ON DELETE RESTRICT`).
- **`schedules`**: Jadwal praktik dokter, berelasi `N:1` ke `doctors` (`doctor_id` → `doctors.id`, `ON DELETE CASCADE`).

### 2. Antrean & Layanan Medis
- **`queues`**: Data antrean kunjungan pasien, berelasi `N:1` ke `patients` (`patient_id` → `patients.id`, `ON DELETE CASCADE`) dan `N:1` ke `schedules` (`schedule_id` → `schedules.id`, `ON DELETE RESTRICT`).
- **`complaints`**: Keluhan awal pasien pada antrean, berelasi `1:1` / `N:1` ke `queues` (`queue_id` → `queues.id`, `ON DELETE CASCADE`).
- **`verifications`**: Data verifikasi antrean oleh dokter, berelasi ke `queues` (`queue_id` → `queues.id`, `ON DELETE CASCADE`) dan `doctors` (`doctor_id` → `doctors.id`, `ON DELETE RESTRICT`).
- **`medical_records`**: Catatan pemeriksaan & diagnosis dokter, berelasi ke `queues` (`queue_id` → `queues.id`, `ON DELETE CASCADE`) dan `doctors` (`doctor_id` → `doctors.id`, `ON DELETE RESTRICT`).

### 3. Resep & Farmasi
- **`medicines`**: Master data obat dan stok saat ini.
- **`prescriptions`**: Header resep obat hasil pemeriksaan, berelasi ke `medical_records` (`medical_record_id` → `medical_records.id`, `ON DELETE CASCADE`) serta `users` untuk petugas yang menyerahkan obat (`dispensed_by` → `users.id`, `ON DELETE SET NULL`).
- **`prescription_items`**: Detail item obat dalam resep, berelasi `N:1` ke `prescriptions` (`prescription_id` → `prescriptions.id`, `ON DELETE CASCADE`) dan `N:1` ke `medicines` (`medicine_id` → `medicines.id`, `ON DELETE RESTRICT`).
- **`stock_movements`**: Riwayat keluar-masuk stok obat, berelasi `N:1` ke `medicines` (`medicine_id` → `medicines.id`, `ON DELETE CASCADE`) dan `N:1` ke `users` (`user_id` → `users.id`, `ON DELETE RESTRICT`).

### 4. Artikel Edukasi
- **`article_categories`**: Kategori artikel edukasi kesehatan.
- **`articles`**: Konten artikel edukasi, berelasi `N:1` ke `article_categories` (`category_id` → `article_categories.id`, `ON DELETE RESTRICT`) dan `N:1` ke `users` (`author_id` → `users.id`, `ON DELETE RESTRICT`).

### 5. Audit & Log
- **`access_logs`**: Catatan aktivitas/akses pengguna, berelasi `N:1` ke `users` (`user_id` → `users.id`, `ON DELETE CASCADE`).

---

## Aturan Migrasi & Seeder

### Aturan Migrasi
1. **Dilarang menjalankan `php artisan migrate:fresh` atau `php artisan db:wipe`** ketika `.env` terhubung ke database Railway bersama.
2. Selalu buat migration baru untuk perubahan skema (`php artisan make:migration ...`) dan pastikan method `down()` ditulis dengan benar agar aman saat rollback.
3. Jaga konsistensi antara file migration di `database/migrations/` dan arsip skema di `database/sql/db_rumah_sakti_R4.sql`.

### Aturan Seeder
1. Seeder harus bersifat **idempoten** (gunakan `firstOrCreate` / `updateOrCreate`) agar aman dijalankan ulang tanpa menduplikasi data.
2. Urutan eksekusi di [`DatabaseSeeder.php`](./seeders/DatabaseSeeder.php) harus diikuti karena adanya ketergantungan foreign key:
   1. `PolyclinicSeeder`
   2. `UserSeeder`
   3. `DoctorScheduleSeeder`
   4. `MedicineSeeder`
   5. `ArticleSeeder`
3. Untuk menjalankan seluruh seeder:
   ```bash
   php artisan db:seed
   ```
