# AGENTS.md — Sistem Ticketing Helpdesk IT

Dokumen ini adalah panduan kerja tim (3 orang) dan agen AI untuk mengembangkan **Sistem Ticketing Helpdesk IT** secara paralel tanpa merge conflict.

## 1. Arsitektur & Tech Stack

- **Framework:** Laravel 13 (PHP 8.3+), Blade + Tailwind CSS v4 + Vite
- **Database:** PostgreSQL 17 via Docker (`compose.yaml`), SQLite `:memory:` untuk PHPUnit
- **Otentikasi:** Session auth standar Laravel (`App\Http\Controllers\Auth\AuthController`), tanpa Breeze/Jetstream
- **Otorisasi (RBAC):**
  - Enum role di `App\Enums\UserRole` (`admin`, `staff`)
  - Middleware alias `role` (`App\Http\Middleware\EnsureUserHasRole`)
  - Policy terpusat di `App\Policies\TicketPolicy`
- **Kontrak Enum Tiket (gunakan enum ini, jangan hardcode string):**
  - Status: `App\Enums\TicketStatus` (`open`, `in_progress`, `closed`)
  - Prioritas: `App\Enums\TicketPriority` (`low`, `medium`, `high`)

## 2. Pembagian Kepemilikan File (Zero-Conflict Matrix)

Agar Developer A dan Developer B bisa bekerja **bersamaan di branch berbeda tanpa konflik**, ikuti batas folder berikut:

| Area | Pemilik | File / Folder yang Boleh Diubah |
| --- | --- | --- |
| Core & Boilerplate | Lead (Sudah selesai) | `compose.yaml`, `.env.example`, `bootstrap/app.php`, `routes/web.php`, `app/Enums/*`, `app/Models/*`, `app/Policies/TicketPolicy.php`, `app/Http/Controllers/Auth/*`, `database/migrations/*`, `resources/views/layouts/*`, `resources/views/auth/*` |
| **Task Developer A** | Developer A (`feat/staff-tickets`) | `routes/staff.php`, `app/Http/Controllers/Staff/*`, `app/Http/Requests/Staff/*`, `resources/views/staff/*`, `tests/Feature/Staff/*` |
| **Task Developer B** | Developer B (`feat/admin-dashboard`) | `routes/admin.php`, `app/Http/Controllers/Admin/*`, `app/Http/Controllers/DashboardController.php`, `app/Http/Requests/Admin/*`, `resources/views/admin/*`, `resources/views/dashboard.blade.php`, `tests/Feature/Admin/*` |

> **Aturan Emas Anti-Konflik:**
> 1. Jangan mengedit `routes/web.php`, `resources/views/layouts/app.blade.php`, `app/Models/*`, atau `database/migrations/*` tanpa koordinasi dengan Lead.
> 2. Semua route Staff masuk ke `routes/staff.php`. Semua route Admin masuk ke `routes/admin.php`.
> 3. Kerjakan di branch masing-masing, lalu buat Pull Request ke `main` setelah `php artisan test` lulus 100%.

---

## 3. Daftar Task Tim

### Task 0 — Boilerplate & Infrastruktur (Lead) [SELESAI]
- [x] Setup project Laravel 13 + Tailwind CSS v4 + Vite
- [x] Setup Docker PostgreSQL 17 best-practice (`compose.yaml`, `.env.example`, healthcheck, named volume, localhost binding)
- [x] Migrasi 2 tabel utama (`users` dengan kolom `role`, `tickets` dengan FK `user_id`, `title`, `description`, `priority`, `status`)
- [x] Enum (`UserRole`, `TicketPriority`, `TicketStatus`), Model (`User`, `Ticket`), `TicketPolicy`, Factory & `DatabaseSeeder`
- [x] Otentikasi Login, Register (default `staff`), Logout + Middleware `role`
- [x] Split route (`routes/staff.php` & `routes/admin.php`) + Layout dasar + Feature test otentikasi & RBAC

---

### Task 1 — Portal Tiket Staff (Developer A)
**Branch:** `git checkout -b feat/staff-tickets`

**Tujuan:** Memungkinkan karyawan (role `staff`) melaporkan kendala teknis dan mengelola tiket miliknya sendiri yang masih berstatus `open`.

**Deliverables:**
1. **Controller & Validation:**
   - Buat `app/Http/Controllers/Staff/TicketController.php` (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).
   - Buat Form Request:
     - `app/Http/Requests/Staff/StoreTicketRequest.php` (validasi `title`, `description`, `priority` menggunakan `Rule::enum(TicketPriority::class)`).
     - `app/Http/Requests/Staff/UpdateTicketRequest.php` (validasi `title`, `description`, `priority`; status tidak boleh diubah oleh Staff).
2. **Routing (`routes/staff.php`):**
   - Ganti route stub di `routes/staff.php` menjadi `Route::resource('tickets', TicketController::class);`.
3. **Otorisasi (RBAC):**
   - Di `index`, hanya query tiket milik user login (`$request->user()->tickets()->latest()->paginate(10)`).
   - Gunakan `$this->authorize(...)` atau `Gate::authorize(...)` terhadap `TicketPolicy` untuk `view`, `create`, `update`, `delete`.
   - Pastikan tiket berstatus `in_progress` atau `closed` **tidak bisa diedit maupun dihapus** oleh Staff (kembalikan `403`, dan sembunyikan tombol Edit/Hapus di UI).
   - Tiket baru selalu dibuat dengan `status = TicketStatus::Open`.
4. **Blade Views (`resources/views/staff/tickets/`):**
   - `index.blade.php`: daftar tiket milik sendiri, badge status & prioritas, tombol "Buat Tiket", empty state jika belum ada tiket.
   - `create.blade.php`, `edit.blade.php`, `_form.blade.php`: form bersih, tampilkan pesan validasi, tap target min 44px (`min-h-11`).
   - `show.blade.php`: detail tiket + tombol Edit/Hapus hanya muncul jika `$ticket->isOpen()`.
5. **Testing (`tests/Feature/Staff/StaffTicketTest.php`):**
   - Staff bisa melihat hanya tiket miliknya sendiri (bukan tiket Staff lain).
   - Staff bisa membuat tiket baru (status otomatis `open`).
   - Staff bisa mengedit & menghapus tiket miliknya yang berstatus `open`.
   - Staff mendapat `403` saat mencoba melihat/mengedit/menghapus tiket milik Staff lain.
   - Staff mendapat `403` saat mencoba mengedit/menghapus tiket miliknya yang berstatus `in_progress` atau `closed`.
   - Admin mendapat `403` saat mengakses route `/staff/tickets`.

---

### Task 2 — Panel Admin IT & Dashboard Ringkasan (Developer B)
**Branch:** `git checkout -b feat/admin-dashboard`

**Tujuan:** Memungkinkan tim IT (role `admin`) memantau & memproses seluruh tiket, serta menyediakan kartu ringkasan di halaman Dashboard.

**Deliverables:**
1. **Dashboard Ringkasan (`app/Http/Controllers/DashboardController.php` & `resources/views/dashboard.blade.php`):**
   - Tampilkan 4 kartu ringkasan jumlah tiket berdasarkan status:
     - **Total Tiket**
     - **Open**
     - **In Progress**
     - **Selesai (Closed)**
   - Data harus mengikuti role user yang login:
     - **Admin:** menghitung seluruh tiket dari semua user.
     - **Staff:** menghitung hanya tiket milik user tersebut.
   - Tampilkan daftar 5 tiket terbaru (sesuai scope role) dengan tautan langsung ke detail tiket.
   - Pastikan ada empty state jika total tiket masih 0 (jangan menampilkan angka palsu).
2. **Controller & Validation Admin (`app/Http/Controllers/Admin/`):**
   - Buat `app/Http/Controllers/Admin/TicketController.php` (`index`, `show`, `updateStatus`, `destroy`).
   - Buat `app/Http/Requests/Admin/UpdateTicketStatusRequest.php` (validasi `status` dengan `Rule::enum(TicketStatus::class)`).
   - Di `index`: tampilkan semua tiket dari seluruh user (`Ticket::with('user')->latest()`), tambahkan filter query string opsional berdasarkan `status` dan `priority`.
3. **Routing (`routes/admin.php`):**
   - Ganti route stub di `routes/admin.php` dengan:
     - `GET /admin/tickets` -> `admin.tickets.index`
     - `GET /admin/tickets/{ticket}` -> `admin.tickets.show`
     - `PATCH /admin/tickets/{ticket}/status` -> `admin.tickets.update-status`
     - `DELETE /admin/tickets/{ticket}` -> `admin.tickets.destroy`
4. **Otorisasi (RBAC):**
   - Gunakan `TicketPolicy` (`view`, `updateStatus`, `delete`) di controller.
5. **Blade Views (`resources/views/admin/tickets/`):**
   - `index.blade.php`: tabel/daftar responsif (tidak overflow di mobile) semua tiket dengan nama pelapor, judul, prioritas, status, filter status/prioritas, dan aksi detail/ubah status/hapus.
   - `show.blade.php`: detail laporan lengkap + form ubah status (`Open`, `In Progress`, `Closed`) + tombol hapus dengan konfirmasi.
6. **Testing (`tests/Feature/Admin/AdminTicketAndDashboardTest.php`):**
   - Dashboard menampilkan jumlah Total, Open, In Progress, dan Closed yang akurat untuk Admin (semua tiket) maupun Staff (hanya tiket sendiri).
   - Admin bisa melihat semua tiket dari berbagai user dan memfilter berdasarkan status/prioritas.
   - Admin bisa mengubah status tiket dari `open` -> `in_progress` -> `closed`.
   - Admin bisa menghapus tiket dengan status apa pun.
   - Staff mendapat `403` saat mengakses route `/admin/tickets` atau mencoba `PATCH` status.

---

## 4. Checklist Sebelum Membuat Pull Request

1. Jalankan `php artisan test` dan pastikan seluruh test hijau.
2. Jalankan `npm run build` dan pastikan tidak ada error Vite/Tailwind.
3. Pastikan tidak ada perubahan di luar kepemilikan file masing-masing (`git status` & `git diff --stat`).
4. Pastikan UI mengikuti aturan `antislop` (tanpa em dash, kontras WCAG AA, responsif di mobile, tidak ada tombol mati).

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, or code comments work, read `antislop.md` (core) and then the skill for the task:
- UI / visual: `skills/antislop-ui/SKILL.md`
- Copy & text: `skills/antislop-copywriting/SKILL.md`
- People: `skills/antislop-human/SKILL.md`
- Mobile / responsive: `skills/antislop-layoutmobile/SKILL.md`
- Code comments: `skills/antislop-code/SKILL.md`
Before starting, ask the user when antislop applies: during the work, or after it is done.
<!-- antislop:end -->
