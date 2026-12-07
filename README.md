# Sistem Absensi Karyawan

Aplikasi web berbasis Laravel untuk mencatat dan memantau absensi harian karyawan outsourcing berdasarkan lokasi penempatan (*site*).

## Fitur Utama

- **Ringkasan Dashboard**: Menampilkan tanggal hari ini, total karyawan terdaftar, dan jumlah karyawan yang sudah hadir (absen masuk) hari ini.
- **Pencatatan Absensi (Masuk & Pulang)**:
  - Pencarian karyawan dengan *autocomplete* pada form absensi.
  - Pencatatan **Absen Masuk** dan **Absen Pulang** secara *asynchronous* (JSON) ke endpoint `POST /absensi`.
  - Validasi status harian otomatis: mencegah absen masuk ganda, mencegah absen pulang sebelum absen masuk, dan mencegah absen pulang ganda pada hari yang sama.
- **Riwayat Absensi & Filter**:
  - Filter riwayat berdasarkan rentang tanggal (`start_date` – `end_date`) dan lokasi penempatan (`site`).
  - Tampilan responsif (*card list* untuk mobile dan tabel untuk tablet/desktop) dilengkapi *pagination* (10 data per halaman).

## Teknologi yang Digunakan

- **Backend**: PHP `^8.2`, Laravel `^12.0`
- **Frontend**: Blade Template, Tailwind CSS `^4.0`, Vite `^7.0`, Vanilla JavaScript (`resources/js/dashboard.js`)
- **Database**: SQLite (default pada `.env.example`), kompatibel dengan database lain yang didukung Laravel

## Struktur Proyek Utama

```text
app/
├── Http/Controllers/DashboardController.php   # Logika halaman utama, filter riwayat, dan pencatatan absensi
└── Models/
    ├── Absensi.php                            # Model tabel absensi (relasi belongsTo Karyawan)
    └── Karyawan.php                           # Model tabel karyawan (relasi hasMany Absensi)
database/
├── migrations/
│   ├── 2026_12_07_143446_create_karyawan_table.php
│   └── 2026_12_07_144628_create_absensi_table.php
└── seeders/
    ├── DatabaseSeeder.php
    └── KaryawanSeeder.php                     # Data awal 10 karyawan (5 Sidoarjo, 5 Surabaya)
resources/
├── js/dashboard.js                            # Autocomplete karyawan, submit absensi, dan alert UI
└── views/index.blade.php                      # Tampilan dashboard & riwayat absensi
routes/
└── web.php                                    # Route GET / dan POST /absensi
```

## Skema Database

- **`karyawan`**: `id_karyawan` (PK), `nama_lengkap`, `lokasi_penempatan`, `timestamps`
- **`absensi`**: `id_absensi` (PK), `id_karyawan` (FK ke `karyawan.id_karyawan` *on delete cascade*), `tanggal`, `jam_masuk` (nullable), `jam_pulang` (nullable), `timestamps`, serta *unique constraint* pada `(id_karyawan, tanggal)`.

## Cara Menjalankan di Lokal

### Prasyarat

- PHP `>= 8.2`
- Composer
- Node.js & npm

### Langkah Instalasi

1. **Install dependensi PHP dan JavaScript**:
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Secara default `.env.example` menggunakan `DB_CONNECTION=sqlite`. Pastikan file `database/database.sqlite` tersedia atau sesuaikan konfigurasi database di `.env`.)*

3. **Jalankan migrasi dan seeder**:
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan membuat tabel yang diperlukan dan mengisi 10 data karyawan contoh dari `KaryawanSeeder`.

4. **Jalankan server pengembangan**:
   ```bash
   composer run dev
   ```
   Atau jalankan secara terpisah:
   ```bash
   php artisan serve
   npm run dev
   ```
   Untuk build aset produksi:
   ```bash
   npm run build
   ```

## Endpoint Aplikasi

| Method | URI | Nama Route | Controller | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `dashboard` | `DashboardController@index` | Menampilkan dashboard, form absensi, dan riwayat absensi |
| `POST` | `/absensi` | `absensi.store` | `DashboardController@store` | Mencatat `masuk` atau `pulang` berdasarkan `id_karyawan` |

## Pengujian

Jalankan test suite dengan perintah:

```bash
composer run test
```
