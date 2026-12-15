# Sistem Ticketing Helpdesk IT

Boilerplate aplikasi **Sistem Ticketing Helpdesk IT** menggunakan **Laravel 13**, **PostgreSQL 17 (Docker)**, dan **Tailwind CSS v4**. Project ini dirancang untuk kolaborasi tim 3 orang (1 Lead + 2 Developer) agar fitur dapat dikerjakan secara paralel tanpa merge conflict.

## Prasyarat

- PHP >= 8.3 (dengan ekstensi `pdo_pgsql` dan `pgsql`)
- Composer >= 2.x
- Node.js >= 20 & npm
- Docker Desktop (Windows/macOS) atau Docker Engine + Compose plugin (Linux)

> **Cek cepat ekstensi PostgreSQL di PHP:**
> ```bash
> php -m | grep -i pgsql
> ```
> Pastikan muncul `pdo_pgsql` dan `pgsql`. Jika belum ada, aktifkan `extension=pdo_pgsql` dan `extension=pgsql` di file `php.ini`.

---

## Cara Instalasi & Setup Docker (Untuk Pemula)

Docker digunakan agar seluruh tim menjalankan **versi PostgreSQL yang sama persis** tanpa perlu install PostgreSQL manual di laptop masing-masing.

### 1. Install Docker sesuai Sistem Operasi

#### Windows (10/11)
1. Pastikan **WSL 2** aktif. Buka PowerShell (Run as Administrator) lalu jalankan:
   ```powershell
   wsl --install
   ```
   Restart laptop jika diminta.
2. Unduh **Docker Desktop for Windows** di https://www.docker.com/products/docker-desktop/ lalu jalankan installer-nya (biarkan opsi *Use WSL 2 instead of Hyper-V* tetap tercentang).
3. Buka aplikasi **Docker Desktop** dari Start Menu, tunggu sampai ikon paus di pojok kiri bawah bertuliskan **Engine running** (hijau).

#### macOS (Apple Silicon / Intel)
1. Unduh **Docker Desktop for Mac** di https://www.docker.com/products/docker-desktop/ (pilih *Apple Chip* untuk M1/M2/M3/M4 atau *Intel Chip* untuk Mac lama), atau via Homebrew:
   ```bash
   brew install --cask docker
   ```
2. Buka aplikasi **Docker** dari folder `Applications`, ikuti wizard awal, dan tunggu sampai statusnya **Engine running** (hijau).

#### Linux (Ubuntu / Debian)
1. Install Docker Engine dan plugin Compose melalui script resmi atau apt:
   ```bash
   sudo apt update
   sudo apt install -y docker.io docker-compose-v2
   sudo systemctl enable --now docker
   ```
2. Tambahkan user Anda ke grup `docker` agar tidak perlu mengetik `sudo` setiap kali menjalankan perintah Docker:
   ```bash
   sudo usermod -aG docker $USER
   ```
   Lalu **logout dan login ulang** (atau restart terminal).

### 2. Verifikasi Docker Sudah Siap

Buka terminal baru dan jalankan:

```bash
docker --version
docker compose version
docker ps
```

Jika `docker ps` menampilkan header tabel (`CONTAINER ID   IMAGE ...`) tanpa pesan error, artinya Docker sudah aktif dan siap dipakai.

---

## Panduan Setup PostgreSQL dengan Docker (Best Practice)

Salah satu tujuan project ini adalah membiasakan tim menggunakan **PostgreSQL di Docker** dengan praktik terbaik:

1. **Pin versi image (`postgres:17-alpine`)** di `compose.yaml` agar versi database semua anggota tim identik dan ukuran image lebih ringan.
2. **Single Source of Truth lewat `.env`**: `compose.yaml` membaca `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `DB_PORT` langsung dari `.env` Laravel. Jangan hardcode kredensial produksi di `compose.yaml` dan jangan commit `.env` ke Git.
3. **Bind port ke `127.0.0.1`** (`127.0.0.1:${DB_PORT:-5432}:5432`) agar database lokal tidak terekspos ke jaringan Wi-Fi/publik.
4. **Named Volume (`it-helpdesk-postgres-data`)** agar data tabel tetap aman saat container di-restart atau dihentikan dengan `docker compose down`.
5. **Healthcheck (`pg_isready`)** untuk memastikan PostgreSQL benar-benar siap menerima koneksi sebelum menjalankan migrasi.

### Langkah Menjalankan Project Pertama Kali

```bash
# 1. Salin file environment
cp .env.example .env

# 2. Install dependency PHP & frontend
composer install
npm install

# 3. Generate application key
php artisan key:generate

# 4. Jalankan PostgreSQL di Docker (background)
docker compose up -d

# 5. Pastikan status container "healthy"
docker compose ps

# 6. Jalankan migrasi & data contoh (seeder)
php artisan migrate --seed

# 7. Build asset frontend & jalankan server lokal
npm run build
php artisan serve
```

Aplikasi dapat diakses di `http://localhost:8000`.

### Mengatasi Bentrok Port 5432

Jika di laptop Anda sudah ada PostgreSQL lain (misalnya `task-manager-postgres`) yang memakai port `5432`, cukup ubah `DB_PORT` di `.env`:

```env
DB_PORT=5433
```

Lalu jalankan ulang `docker compose up -d`. Anda **tidak perlu** mengedit `compose.yaml`.

### Perintah Docker PostgreSQL yang Sering Dipakai

```bash
# Cek log PostgreSQL
docker compose logs -f postgres

# Masuk ke CLI psql di dalam container
docker compose exec postgres psql -U helpdesk_user -d it_helpdesk

# Hentikan container (data tetap aman di volume)
docker compose down

# Reset total database (HATI-HATI: menghapus volume & semua data)
docker compose down -v
```

### Troubleshooting Umum Docker & PostgreSQL

| Masalah | Penyebab | Solusi |
| --- | --- | --- |
| `Cannot connect to the Docker daemon` / `failed to connect to the docker API` | Aplikasi Docker Desktop belum dibuka | Buka aplikasi **Docker Desktop** dan tunggu sampai statusnya **Engine running** |
| `Bind for 127.0.0.1:5432 failed: port is already allocated` | Port `5432` sedang dipakai PostgreSQL lain | Ubah `DB_PORT=5433` di `.env`, lalu jalankan `docker compose up -d` |
| `could not find driver` saat `php artisan migrate` | Ekstensi PHP `pdo_pgsql` belum aktif | Aktifkan `extension=pdo_pgsql` dan `extension=pgsql` di `php.ini` |
| `password authentication failed` | `.env` diubah setelah volume database pertama kali dibuat | Jalankan `docker compose down -v && docker compose up -d` lalu `php artisan migrate --seed` |

### Menghubungkan Database GUI (Opsional: TablePlus / DBeaver / pgAdmin)

Jika ingin melihat isi tabel secara visual, gunakan pengaturan koneksi berikut:
- **Host:** `127.0.0.1`
- **Port:** `5432` (sesuaikan dengan `DB_PORT` di `.env`)
- **Database:** `it_helpdesk`
- **Username:** `helpdesk_user`
- **Password:** `local_dev_password`

---

## Akun Demo (Hasil Seeder)

| Role | Email | Password |
| --- | --- | --- |
| Admin IT | `admin@helpdesk.test` | `password` |
| Staff | `staff@helpdesk.test` | `password` |
| Staff | `budi@helpdesk.test` | `password` |

---

## Alur Kerja Tim & Pembagian Task

Lihat panduan lengkap arsitektur, kepemilikan file, dan detail task untuk **Developer A** dan **Developer B** di file [`AGENTS.md`](AGENTS.md).

```bash
# Developer A
git checkout -b feat/staff-tickets

# Developer B
git checkout -b feat/admin-dashboard
```

## Menjalankan Automated Test

PHPUnit dikonfigurasi menggunakan SQLite `:memory:` (`phpunit.xml`) sehingga test berjalan cepat dan terisolasi tanpa mengganggu data PostgreSQL lokal:

```bash
php artisan test
```
