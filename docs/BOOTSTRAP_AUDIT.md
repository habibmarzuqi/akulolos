# AKULOLOS — Bootstrap Environment Audit (BOOT-01) & Progress Log

**Tanggal Audit:** 2026-12-15  
**Workspace:** `C:\laragon\www\AKULOLOS`

---

## 1. Versi Lingkungan Lokal Aktual (Laragon)

| Komponen | Versi / Nilai Aktual | Sumber / Path | Catatan Kompatibilitas |
|---|---|---|---|
| **OS** | Windows | Laragon | Shell PowerShell 5.1; `npm.ps1` diblokir ExecutionPolicy, gunakan `npm.cmd` / `npx.cmd` |
| **PHP CLI** | `8.2.30` (ZTS VC16 x64) | `C:\laragon\bin\php\php-8.2.30-Win32-vs16-x64\php.exe` | Memenuhi syarat Laravel 12 (`^8.2`); Laravel 13 tidak dipilih karena mensyaratkan `^8.3` |
| **PHP Web (Apache)** | `8.2.30` (`php8apache2_4.dll`) | `C:\laragon\etc\apache2\mod_php.conf` | Cocok 100% dengan PHP CLI |
| **Apache** | `httpd-2.4.54-win64-VS16` | `C:\laragon\bin\apache` | Virtual host `auto.AKULOLOS.test.conf` aktif; akan diarahkan ke `public/` setelah Laravel terpasang |
| **PHP Config (`php.ini`)** | `memory_limit=512M`, `upload_max_filesize=2G`, `post_max_size=2G`, `max_execution_time=0`, `date.timezone=Asia/Jakarta` | `C:\laragon\bin\php\php-8.2.30-Win32-vs16-x64\php.ini` | Di aplikasi tetap gunakan UTC pada layer DB/server clock sesuai invariant CAT V6 |
| **Ekstensi PHP** | `bcmath, calendar, ctype, curl, dom, exif, fileinfo, filter, gd, hash, iconv, intl, json, libxml, mbstring, mysqli, mysqlnd, openssl, pcre, PDO, pdo_mysql, pdo_sqlite, Phar, random, readline, Reflection, session, SimpleXML, SPL, sqlite3, standard, tokenizer, xml, xmlreader, xmlwriter, xsl, zip, zlib` | `php -m` | Semua ekstensi wajib Laravel 12, MySQL PDO, GD, Intl, Mbstring, Zip, OpenSSL tersedia |
| **Composer** | `2.7.2` | Global Composer | Siap pakai |
| **Node.js** | `v22.12.0` | `C:\Program Files\nodejs\` | Memenuhi syarat Vite / React / TypeScript build lokal |
| **npm / npx** | `10.9.0` | `npm.cmd` / `npx.cmd` | Jalankan via `.cmd` pada PowerShell |
| **MySQL** | `8.0.30` (Community Server GPL) | `C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe` | Engine default `InnoDB`, charset `utf8mb4`, collation `utf8mb4_0900_ai_ci`, `sql_mode=ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION` |
| **Git** | `2.42.0.windows.2` | Global Git | Belum diinisialisasi di workspace (dikerjakan di `BOOT-04`) |

---

## 2. Matriks Keputusan & Batas cPanel

1. **Framework Terpilih:** `laravel/react-starter-kit:v1.0.1` (`laravel/framework:^12.0`, `inertiajs/inertia-laravel:^2.0`, `tightenco/ziggy:^2.4`) karena kompatibel penuh dengan **PHP 8.2.30** yang terpasang di Laragon (CLI & Apache) dan memenuhi stack terkunci V6 (Laravel + React + TypeScript + Inertia + Vite + shadcn/ui + Tailwind + MySQL).
2. **Database Terpisah:** Server MySQL lokal memiliki database proyek lain; AKULOLOS wajib menggunakan database terpisah (`akulolos` untuk dev dan `akulolos_testing` untuk testing) dan dilarang keras menyentuh database lain.
3. **Kesesuaian cPanel (Target Produksi):**
   - Target PHP cPanel harus minimal **PHP 8.2** (ekstensi `bcmath, ctype, fileinfo, json, mbstring, openssl, pdo_mysql, tokenizer, xml, intl, zip, gd`).
   - Target MySQL cPanel minimal **MySQL 8.0** (atau MariaDB yang diverifikasi kompatibel dengan skema V3 sebelum deployment — catatan: `V3_Draft_MySQL.sql` ditulis untuk MySQL 8.x `DATETIME(6)` & `InnoDB`).
   - Build frontend (`npm ci && npm run build`) dan `composer install --no-dev` dijalankan di lokal/CI yang kompatibel dengan PHP target; tanpa SSR Node permanen, tanpa Redis/Docker wajib.
   - Cron cPanel menggunakan `schedule:run` dan queue batch `queue:work --stop-when-empty --max-time=50` dengan lock anti-overlap.
   - Preflight cPanel aktual (SSH, batas CPU/RAM/I/O, document root, cron interval, SMTP) berstatus **Pending target hosting** hingga akun cPanel target tersedia.

---

## 3. Audit Secrets & Prosedur Backup Baseline (`BOOT-04`)

### 3.1 Audit Secrets
- `.gitignore` memastikan `.env`, `.env.backup`, `.env.production`, `/storage/*.key`, `/vendor`, `/node_modules`, dan `/public/build` tidak ikut ke Git.
- `.env.example` hanya berisi placeholder (`APP_KEY=`, `DB_PASSWORD=`, tanpa token/secret vendor).
- `APP_KEY` aktif hanya tersimpan di `.env` lokal yang tidak di-track Git.
- Seluruh konfigurasi runtime sensitif (DB, payment gateway, AI provider, mail) wajib berasal dari `.env` server-side saja dan tidak pernah dikirim ke props Inertia/browser.

### 3.2 Prosedur Backup & Restore Baseline (Dev / Pra-Produksi)
1. **Backup DB Lokal (`akulolos`):**
   `mysqldump -u root --single-transaction --routines --triggers akulolos > storage/app/private/backups/akulolos_YYYYMMDD_HHMMSS.sql`
   (Jangan gunakan `akulolos_testing` sebagai sumber backup; jangan simpan file backup di `public/` atau repo Git.)
2. **Backup Storage Privat:** Arsipkan `storage/app/private` dan file konfigurasi `.env` di lokasi terpisah yang aman (di luar document root dan di luar Git).
3. **Uji Restore:** Restore ke database disposable (`akulolos_testing` atau DB uji terpisah) sebelum mengklaim backup valid:
   `mysql -u root akulolos_testing < akulolos_YYYYMMDD_HHMMSS.sql`
   Lalu verifikasi jumlah tabel, integritas FK, dan jalankan smoke check.

### 3.3 Foundation Layout & Token V4 (`BOOT-04`)
- Token warna, tipografi (`Plus Jakarta Sans`, `Inter`), radius (`0.75rem`), dan semantic tokens (`--success`, `--warning`, `--premium`) V4 diterapkan di `resources/css/app.css` (mode light & dark).
- Lima layout dasar V4 tersedia di `resources/js/layouts/`:
  - `public-layout.tsx` (`PublicLayout`)
  - `auth-layout.tsx` (`AuthLayout`)
  - `app-layout.tsx` (`AppLayout`)
  - `admin-layout.tsx` (`AdminLayout`)
  - `exam-layout.tsx` (`ExamLayout`)

---

## 4. Ledger Bootstrap

| Task ID | Status | Bukti Utama |
|---|---|---|
| `BOOT-01` | Done | Log versi & matriks kompatibilitas di `docs/BOOTSTRAP_AUDIT.md` |
| `BOOT-02` | Done | `laravel/react-starter-kit:v1.0.1`, `.env.example` MySQL tanpa rahasia, `npm.cmd ci`, `typecheck`, `vite build` lulus |
| `BOOT-03` | Done | DB `akulolos` & `akulolos_testing` (MySQL 8.0.30), audit V3 SQL & 16 gap di `docs/SCHEMA_AUDIT_BOOT03.md`, `migrate`/`rollback` & 26 PHPUnit tests lulus |
| `BOOT-04` | Done | Git repo & baseline commit, `prettier`/`eslint`/`tsc`/`pint`/`composer audit`/`vite build` & 26 PHPUnit MySQL tests lulus, layout/token V4, audit secrets & prosedur backup |
