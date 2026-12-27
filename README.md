# Antrean Klinik Online (`db_rumah_sakti_R4`)

Aplikasi web manajemen antrean dan layanan klinik berbasis **Laravel 13** (PHP `^8.3`) dengan database **MySQL** (`db_rumah_sakti_R4`). Sistem ini menghubungkan pasien, dokter, dan admin klinik dalam satu alur terintegrasi mulai dari pendaftaran antrean online, pemantauan ruang tunggu, pemeriksaan medis, hingga pengelolaan resep dan stok obat.

---

## Daftar Fitur

### Halaman Publik
- **Beranda (`/`):** Informasi layanan klinik, daftar poliklinik, dan ringkasan jadwal dokter.
- **Edukasi Kesehatan (`/edukasi`, `/edukasi/{slug}`):** Artikel edukasi kesehatan berdasarkan kategori.
- **Ruang Tunggu (`/ruang-tunggu`, `/ruang-tunggu/status`):** Display status antrean yang sedang dipanggil secara real-time/polling.

### Autentikasi & Profil
- **Login & Registrasi (`/login`, `/register`):** Autentikasi multi-role (`pasien`, `dokter`, `admin`) dengan pembatasan percobaan login (`throttle:5,1`).
- **Profil Pengguna (`/profil`):** Pengaturan data profil, foto profil, dan ubah password untuk semua peran yang sudah login.

### Portal Pasien (`/pasien/*`)
- **Dashboard:** Ringkasan status antrean aktif dan informasi kunjungan pasien.
- **Daftar Antrean Online:** Pendaftaran antrean berdasarkan poliklinik/jadwal dokter serta pencatatan keluhan awal.
- **Tiket & Detail Antrean:** Pemantauan status antrean via token, pembaruan keluhan, dan pembatalan antrean.
- **Riwayat Kunjungan:** Melihat riwayat antrean, hasil pemeriksaan, dan resep sebelumnya.

### Portal Dokter (`/dokter/*`)
- **Dashboard Dokter:** Daftar antrean pasien pada jadwal praktik dokter yang bersangkutan.
- **Kontrol Antrean:** Verifikasi, panggil, lewati, dan selesaikan antrean pasien.
- **Pemeriksaan Medis:** Pencatatan hasil pemeriksaan, diagnosis, catatan medis, dan pembuatan resep.

### Portal Admin (`/admin/*`)
- **Dashboard Admin:** Ringkasan operasional klinik harian.
- **Manajemen Antrean & Loket:** Pendaftaran pasien walk-in (loket) dan pembaruan status antrean.
- **Kelola Master Data:** CRUD data poliklinik, dokter (termasuk toggle status aktif), dan jadwal praktik dokter.
- **Farmasi & Inventori Obat:** CRUD data obat, penyesuaian stok (`stock_movements`), dan penyerahan resep (`dispense`).
- **CMS Edukasi:** CRUD artikel edukasi kesehatan.

---

## Cara Setup Lokal & Railway

### Prasyarat
- PHP `^8.3` dengan ekstensi MySQL (`pdo_mysql`)
- Composer
- Node.js & NPM
- Kredensial database MySQL Railway (`db_rumah_sakti_R4`) atau MySQL lokal

### Langkah Instalasi

1. **Clone repositori & masuk ke direktori proyek**
   ```bash
   git clone <url-repositori>
   cd Antrean-Klinik-Online
   ```

2. **Install dependensi PHP dan frontend**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Salin file environment & generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi koneksi database (Railway / Lokal) di `.env`**
   Isi variabel berikut sesuai kredensial database MySQL Railway yang dibagikan tim (atau konfigurasi MySQL lokal Anda):
   ```env
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=<host-publik-railway>
   DB_PORT=<port-publik-railway>
   DB_DATABASE=db_rumah_sakti_R4
   DB_USERNAME=<username>
   DB_PASSWORD=<password>

   SESSION_DRIVER=file
   ```
   > **Catatan:** Di lokal disarankan memakai `SESSION_DRIVER=file` agar lebih cepat dan hemat *egress* Railway. Jika tabel `sessions` sudah tersedia (dibuat lewat migrasi Laravel), `SESSION_DRIVER=database` juga dapat digunakan terutama saat deploy ke production.

5. **Migrasi & Seeder (jika setup di database lokal baru)**
   ```bash
   php artisan migrate --seed
   ```
   > **Peringatan untuk DB Railway bersama:** Jangan jalankan `php artisan migrate:fresh` ke database bersama agar data dan tabel tim tidak terhapus. Lihat detail aturan di [database/DATABASE.md](./database/DATABASE.md).

6. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Atau jalankan mode dev lengkap:
   ```bash
   composer run dev
   ```

---

## Anggota Kelompok & Akun Demo (Seeder)

Semua akun demo di bawah dibuat oleh [`Database\Seeders\UserSeeder`](./database/seeders/UserSeeder.php) dengan password default: **`password123`**. Keempat anggota kelompok terdaftar sebagai akun **Dokter** sesuai data di halaman utama ([`resources/views/public/home.blade.php`](./resources/views/public/home.blade.php)).

| Peran | Nama | NRP | Poli / Keterangan | Email | Password |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin Klinik | - | Administrator | `admin@klinik.test` | `password123` |
| **Dokter** | Reza Adithya Wijaya | `152025054` | Poli Umum (`UMM`) | `reza.dokter@klinik.test` | `password123` |
| **Dokter** | Nurizki | `152025035` | Poli Gigi & Mulut (`GIG`) | `nurizki.dokter@klinik.test` | `password123` |
| **Dokter** | Rexa Nafis Pragata | `152025055` | Poli Anak (`KIA`) | `rexa.dokter@klinik.test` | `password123` |
| **Dokter** | Rakan Danendra Darmawan | `152025099` | Penyakit Dalam (`PDM`) | `rakan.dokter@klinik.test` | `password123` |
| **Pasien** | Rina Kartika | - | Akun Pasien Demo | `rina.pasien@klinik.test` | `password123` |
| **Pasien** | Dimas Saputra | - | Akun Pasien Demo | `dimas.pasien@klinik.test` | `password123` |

---

## Daftar Route

Seluruh route web didefinisikan pada [`routes/web.php`](./routes/web.php):

### Publik & Autentikasi
| Method | URI | Nama Route | Middleware | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | - | Halaman utama |
| `GET` | `/edukasi` | `edukasi` | - | Daftar artikel edukasi |
| `GET` | `/edukasi/{slug}` | `edukasi.show` | - | Detail artikel edukasi |
| `GET` | `/ruang-tunggu` | `ruang-tunggu` | - | Halaman display ruang tunggu |
| `GET` | `/ruang-tunggu/status` | `ruang-tunggu.status` | - | Endpoint status antrean ruang tunggu |
| `GET` | `/login` | `login` | `guest` | Form login |
| `POST` | `/login` | `login.store` | `guest`, `throttle:5,1` | Proses login |
| `GET` | `/register` | `register` | `guest` | Form registrasi pasien |
| `POST` | `/register` | `register.store` | `guest` | Proses registrasi |
| `POST` | `/logout` | `logout` | `auth` | Proses logout |
| `GET` | `/profil` | `profil` | `auth` | Halaman profil bersama |
| `PUT` | `/profil` | `profil.update` | `auth` | Perbarui data profil |
| `POST` | `/profil/foto` | `profil.photo` | `auth` | Perbarui foto profil |
| `PUT` | `/profil/password` | `profil.password` | `auth` | Ubah password |

### Portal Pasien (`auth`, `role:pasien`)
| Method | URI | Nama Route | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/pasien/dashboard` | `pasien.dashboard` | Dashboard pasien |
| `GET` | `/pasien/daftar-antrean` | `pasien.daftar-antrean` | Form daftar antrean |
| `POST` | `/pasien/daftar-antrean` | `pasien.daftar-antrean.store` | Simpan pendaftaran antrean |
| `GET` | `/pasien/antrean/{token}` | `pasien.antrean.show` | Detail antrean berdasarkan token |
| `PUT` | `/pasien/antrean/{queue}/keluhan` | `pasien.antrean.keluhan` | Ubah keluhan antrean |
| `POST` | `/pasien/antrean/{queue}/batal` | `pasien.antrean.batal` | Batalkan antrean |
| `GET` | `/pasien/riwayat` | `pasien.riwayat` | Riwayat kunjungan & rekam medis |

### Portal Dokter (`auth`, `role:dokter`)
| Method | URI | Nama Route | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/dokter/dashboard` | `dokter.dashboard` | Dashboard dokter |
| `POST` | `/dokter/antrean/{queue}/verifikasi` | `dokter.antrean.verifikasi` | Verifikasi antrean |
| `POST` | `/dokter/antrean/{queue}/panggil` | `dokter.antrean.panggil` | Panggil pasien |
| `POST` | `/dokter/antrean/{queue}/lewati` | `dokter.antrean.lewati` | Lewati antrean |
| `POST` | `/dokter/antrean/{queue}/selesai` | `dokter.antrean.selesai` | Tandai antrean selesai |
| `GET` | `/dokter/pemeriksaan` | `dokter.pemeriksaan` | Daftar antrean pemeriksaan |
| `GET` | `/dokter/pemeriksaan/{queue}` | `dokter.pemeriksaan.show` | Form pemeriksaan pasien |
| `POST` | `/dokter/pemeriksaan/{queue}` | `dokter.pemeriksaan.store` | Simpan rekam medis & resep |

### Portal Admin (`auth`, `role:admin`)
| Method | URI | Nama Route | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `admin.dashboard` | Dashboard admin |
| `GET` | `/admin/antrean` | `admin.antrean` | Kelola antrean klinik |
| `POST` | `/admin/antrean/loket` | `admin.antrean.loket` | Pendaftaran antrean walk-in |
| `PATCH` | `/admin/antrean/{queue}/status` | `admin.antrean.status` | Update status antrean |
| `GET` | `/admin/kelola-data` | `admin.kelola-data` | Halaman master data |
| `POST` | `/admin/poliklinik` | `admin.poliklinik.store` | Tambah poliklinik |
| `PUT` | `/admin/poliklinik/{polyclinic}` | `admin.poliklinik.update` | Ubah poliklinik |
| `DELETE` | `/admin/poliklinik/{polyclinic}` | `admin.poliklinik.destroy` | Hapus poliklinik |
| `POST` | `/admin/dokter` | `admin.dokter.store` | Tambah dokter |
| `PUT` | `/admin/dokter/{doctor}` | `admin.dokter.update` | Ubah data dokter |
| `PATCH` | `/admin/dokter/{doctor}/toggle-active` | `admin.dokter.toggle` | Aktif/nonaktifkan dokter |
| `POST` | `/admin/jadwal` | `admin.jadwal.store` | Tambah jadwal praktik |
| `PUT` | `/admin/jadwal/{schedule}` | `admin.jadwal.update` | Ubah jadwal praktik |
| `DELETE` | `/admin/jadwal/{schedule}` | `admin.jadwal.destroy` | Hapus jadwal praktik |
| `GET` | `/admin/inventory` | `admin.inventory` | Halaman inventori obat & resep |
| `POST` | `/admin/obat` | `admin.obat.store` | Tambah obat |
| `PUT` | `/admin/obat/{medicine}` | `admin.obat.update` | Ubah data obat |
| `POST` | `/admin/obat/{medicine}/stok` | `admin.obat.stok` | Penyesuaian stok obat |
| `DELETE` | `/admin/obat/{medicine}` | `admin.obat.destroy` | Hapus obat |
| `POST` | `/admin/resep/{prescription}/serahkan` | `admin.resep.serahkan` | Serahkan resep ke pasien |
| `GET` | `/admin/edukasi` | `admin.edukasi` | Kelola artikel edukasi |
| `POST` | `/admin/edukasi` | `admin.edukasi.store` | Tambah artikel edukasi |
| `PUT` | `/admin/edukasi/{article}` | `admin.edukasi.update` | Ubah artikel edukasi |
| `DELETE` | `/admin/edukasi/{article}` | `admin.edukasi.destroy` | Hapus artikel edukasi |
