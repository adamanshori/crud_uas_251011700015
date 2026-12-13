# crud_uas_251011700015 — Jadwal Kereta Eropa

UAS Rekayasa Web (Praktikum, Paket Soal 1) — Universitas Pamulang, Fakultas Ilmu Komputer, Program Studi Sistem Informasi.

- **Nama:** Saiful Adam Anshori
- **NIM:** 251011700015 (digit terakhir 5 → kategori **Data Jadwal Kereta Api**)
- **Kelas:** 03SIFE004
- **Dosen:** Afif Efendi, S.Kom., M.Kom.
- **Stack:** Laravel 12+, PHP 8.3+, Bootstrap 5, MySQL. Tanpa Filament/Livewire/Jetstream/Breeze/Nova/Voyager.

## Fitur

- **Halaman depan publik (tanpa login):** hero pencarian jadwal, kartu jadwal dengan jam keberangkatan/kedatangan, durasi, dan harga tiket; pencarian berdasarkan nama kereta/stasiun dan filter stasiun awal/tujuan.
- **Login admin:** memakai tabel `users` dengan kolom `username` + `password` (bukan login email).
- **CRUD lengkap** jadwal kereta (admin): `id_jadwal` otomatis (`KA-001`, `KA-002`, ...), gambar upload, nama kereta, stasiun awal, stasiun tujuan, waktu keberangkatan, waktu kedatangan, plus kolom pendukung `harga_tiket` (Euro). Validasi input dan pesan error di form; setelah simpan/edit/hapus diarahkan kembali ke daftar.
- **Export PDF:** laporan seluruh jadwal (barryvdh/laravel-dompdf) dengan kop nama/NIM, tabel, dan rata-rata harga tiket. Gambar tidak dimasukkan ke PDF agar laporan tetap ringan.

## Data Seeder (Kereta Eropa)

8 jadwal kereta Eropa yang realistis, harga dalam Euro:

| ID | Kereta | Rute | Berangkat–Tiba | Harga |
|----|--------|------|----------------|-------|
| KA-001 | TGV inOui | Paris Gare de Lyon → Lyon Part-Dieu | 07:00–09:02 | € 79,00 |
| KA-002 | ICE 4 | München Hbf → Berlin Hbf | 08:30–12:45 | € 99,00 |
| KA-003 | Eurostar | London St Pancras → Paris Gare du Nord | 09:31–12:47 | € 129,00 |
| KA-004 | Railjet | Wien Hbf → Graz Hbf | 10:05–12:38 | € 49,00 |
| KA-005 | Frecciarossa | Milano Centrale → Roma Termini | 11:00–14:05 | € 89,00 |
| KA-006 | AVE | Madrid Atocha → Barcelona Sants | 12:30–15:05 | € 69,00 |
| KA-007 | Eurostar Thalys | Amsterdam Centraal → Paris Gare du Nord | 13:15–16:35 | € 99,00 |
| KA-008 | Bernina Express | Chur → St. Moritz | 14:00–16:02 | € 63,00 |

Gambar kereta dibuat lokal oleh seeder sebagai file SVG sederhana (placeholder, bukan foto berhak cipta).

**Akun admin (dari seeder):** username `admin` / password `admin123`.

## Referensi Desain

Tampilan publik terinspirasi tata letak situs kereta Eropa yang dikenal — **Deutsche Bahn (bahn.de)**, **SNCF Connect**, dan **Eurostar** — yaitu hero pencarian jadwal yang jelas di bagian atas, kartu jadwal dengan jam keberangkatan/kedatangan dan durasi perjalanan, filter stasiun, serta warna yang bersih (navigasi biru gelap, aksen merah). Desain ini orisinal (Bootstrap + placeholder lokal); logo, foto, dan aset berhak cipta milik situs-situs tersebut tidak disalin.

## Setup Lokal (Windows / Laragon)

```powershell
# 1. Buat database MySQL
#    Laragon > Database > buka HeidiSQL/phpMyAdmin, buat database: db_uas_251011700015

# 2. Masuk ke folder project
cd D:\kampus\rekayasa web\project\crud_uas_251011700015

# 3. Install dependency
composer install

# 4. Salin .env dan isi APP_KEY
copy .env.example .env
php artisan key:generate

# 5. Pastikan .env memakai database di atas:
#    DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306,
#    DB_DATABASE=db_uas_251011700015, DB_USERNAME=root, DB_PASSWORD= (sesuai Laragon)

# 6. Migrasi + seeder (8 jadwal + akun admin)
php artisan migrate --seed

# 7. Symlink storage untuk gambar upload
php artisan storage:link

# 8. Jalankan
php artisan serve
# Buka http://127.0.0.1:8000 — login admin di /login (admin / admin123)
```

## Rute

| Rute | Akses |
|------|-------|
| `GET /` | Publik — beranda + pencarian jadwal |
| `GET /jadwal/{id}` | Publik — detail jadwal |
| `GET /login`, `POST /login` | Form & proses login |
| `POST /logout` | Logout |
| `GET /admin/jadwal` | Admin — daftar jadwal |
| `GET /admin/jadwal/create`, `POST /admin/jadwal` | Admin — tambah jadwal |
| `GET /admin/jadwal/{id}/edit`, `PUT /admin/jadwal/{id}` | Admin — edit jadwal |
| `DELETE /admin/jadwal/{id}` | Admin — hapus jadwal |
| `GET /admin/jadwal/export-pdf` | Admin — export PDF laporan |

## Deploy Wasmer

Ikuti pola deploy Laravel yang sudah terbukti (ZIP upload dashboard):

1. Buat ZIP hanya dari file ter-track Git (tanpa `vendor/`, `node_modules/`, `.env`, dan tanpa symlink `public/storage`):
   ```powershell
   git archive --format=zip --output=..\crud_uas_251011700015-wasmer.zip HEAD
   ```
2. Dashboard Wasmer → **Create App** → upload ZIP → nama app `crud-uas-251011700015` → aktifkan **MySQL** (managed database).
3. Setelah app dibuat, buat secret `APP_KEY` dari `.env` lokal, lalu isi environment variable (lihat `app.yaml`): `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `DB_CONNECTION=mysql`, `DB_HOST/DB_PORT/DB_USERNAME/DB_PASSWORD` dari database Wasmer, `DB_DATABASE` mengikuti `DB_NAME` Wasmer (lihat `config/database.php`: `env('DB_DATABASE', env('DB_NAME', 'laravel'))`). Catatan: pada deploy 2026-12-14, placeholder `${DB_NAME}` di `app.yaml` tidak diterjemahkan Wasmer sehingga koneksi gagal (SQLSTATE 1044, database `${DB_NAME}`); solusinya isi `DB_DATABASE` di dashboard dengan nama database Wasmer yang sebenarnya (waktu itu `db_edec50c6`, cek lewat `wasmer app database list`).
4. Start command:
   ```
   bash -c "php artisan migrate --force --seed && php artisan storage:link && php -S 0.0.0.0:8080 -t public"
   ```
   Migrasi + seeder dijalankan di runtime, bukan di build. `php artisan storage:link` tetap ada di Start command untuk upload pengguna (gambar upload disimpan di `storage`), tetapi foto jadwal bawaan tidak lagi bergantung pada symlink itu.
5. Gambar: sejak v3, foto JPG asli 8 jadwal ada di `public/jadwal/ka-001.jpg` s.d. `ka-008.jpg` (file asli di `public/`, dilayani langsung web server sebagai `/jadwal/ka-00X.jpg`). View memakai `asset('jadwal/' . basename($gambar))` kalau file itu ada di `public/jadwal/`, dan fallback ke `asset('storage/' . $gambar)` untuk gambar upload (`jadwal/upload-...`). Alasannya: symlink `public/storage` di Wasmer tidak melayani file (`/storage/jadwal/ka-00X.jpg` mengembalikan "Direct access forbidden"), jadi foto bawaan dipindah ke folder `public/` yang ter-track. Salinan JPG tetap ada di `storage/app/public/jadwal/` untuk kompatibilitas lokal. Seeder tidak berubah (gambar `jadwal/ka-00X.jpg`, tidak menimpa JPG).
6. Redeploy, lalu buka situs dan cek beranda + login admin (`admin` / `admin123`).
5. Redeploy, lalu buka situs dan cek beranda + login admin (`admin` / `admin123`).
