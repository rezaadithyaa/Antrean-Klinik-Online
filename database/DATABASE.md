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
3. **Penting:** Jangan commit file `.env` ke GitHub, dan hindari menjalankan `php artisan migrate:fresh` langsung ke database bersama agar tabel yang sudah dibuat tidak terhapus.

## Arsip Skema SQL

Seluruh DDL tabel tersimpan di [`database/sql/db_rumah_sakti_R4.sql`](./sql/db_rumah_sakti_R4.sql) (total 16 tabel):

- **Pengguna & Master Data:** `users`, `patients`, `polyclinics`, `doctors`, `schedules`
- **Antrean & Layanan Medis:** `queues`, `complaints`, `verifications`, `medical_records`
- **Resep & Farmasi:** `medicines`, `prescriptions`, `prescription_items`, `stock_movements`
- **Artikel Edukasi:** `article_categories`, `articles`
- **Audit / Log:** `access_logs`