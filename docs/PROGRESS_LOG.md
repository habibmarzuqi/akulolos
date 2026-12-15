# AKULOLOS — Progress Log

## Bootstrap (`BOOT-01` s.d. `BOOT-04`) — Gate `R0`
- **Status:** Done (`7877834`)
- **Bukti:** [BOOTSTRAP_AUDIT.md](BOOTSTRAP_AUDIT.md), [SCHEMA_AUDIT_BOOT03.md](SCHEMA_AUDIT_BOOT03.md)

---

## Sprint `S01` — Bagian 1: M21 Security Foundation (`M21-001`, `M21-002`, `M21-003`, `M21-004`, `M21-006`)

| Kolom | Detail |
|---|---|
| **Feature IDs** | `M21-001` (Enkripsi), `M21-002` (Secrets), `M21-003` (Backup), `M21-004` (Restore), `M21-006` (Rate limit) |
| **Page ID** | `PG-040` (`/admin/security-and-infra`) |
| **Keputusan / Gap** | 1) Tabel RBAC (`M01-007`) dijadwalkan di `S02`, sehingga sementara `PermissionResolver` (`DefaultDenyPermissionResolver`) menerapkan *default deny* via Laravel `Gate`. 2) `GAP-14` ditutup pada `outbox_events` (`claimed_by`, `claimed_until`, `attempts`, `last_error`). 3) Nama limiter memakai format tanpa titik (`auth-login`, `auth-register`, `auth-password-reset`, `api-write`, `cat-autosave`, `security-admin`) agar tidak terpecah oleh `Arr::set`. 4) Kontrak detail di [S01_M21_SECURITY.md](contracts/S01_M21_SECURITY.md). |
| **File Berubah / Baru** | `config/akulolos.php`, `bootstrap/app.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Middleware/RequestIdMiddleware.php`, `app/Http/Middleware/SecurityHeadersMiddleware.php`, `app/Http/Middleware/HandleInertiaRequests.php`, `app/Models/{AuditLog,OutboxEvent,SecurityIncident,PrivacyRequest}.php`, `app/Domain/Security/Contracts/PermissionResolver.php`, `app/Domain/Security/Services/{DefaultDenyPermissionResolver,SecretsService,EnkripsiService,AuditLogger}.php`, `app/Domain/Security/Actions/{BackupAction,RestoreAction,RateLimitAction}.php`, `app/Domain/Security/Queries/SecurityInfraQuery.php`, `app/Policies/SecurityPolicy.php`, `app/Http/Controllers/Security/SecurityInfraPageController.php`, `app/Http/Requests/Security/{CreateBackupRequest,VerifyRestoreRequest,ResetRateLimitRequest}.php`, `routes/web.php`, `resources/js/pages/admin/security-and-infra.tsx`, `tests/Unit/Security/EnkripsiAndSecretsTest.php`, `tests/Feature/Security/SecurityFoundationTest.php` |
| **Migration** | `database/migrations/2026_12_15_000001_create_security_foundation_tables.php` (`audit_logs`, `outbox_events`, `security_incidents`, `privacy_requests`; migrate + rollback diuji di MySQL) |
| **Route** | `GET /admin/security-and-infra` (`admin.security.index`), `POST /admin/security-and-infra/backups` (`admin.security.backups.store`), `POST /admin/security-and-infra/restores/verify` (`admin.security.restores.verify`), `POST /admin/security-and-infra/rate-limits/reset` (`admin.security.rate-limits.reset`) |
| **Permission** | `security.viewAny`, `m21.enkripsi`, `m21.secrets`, `m21.backup`, `m21.restore`, `m21.rate-limit` (default deny) |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **34 passed (106 assertions)** (`EnkripsiAndSecretsTest`: 3 passed; `SecurityFoundationTest`: 5 passed) |
| **Build & Lint** | `prettier --write`, `eslint .`, `tsc --noEmit`, `vite build` (`2013 modules`), `pint --test`: semua **lulus** |
| **Risiko** | Akses `PG-040` masih menunggu `M01-007` (RBAC DB) di `S02` agar role Super Admin / DevOps dapat diberikan via database. Backup saat ini berupa snapshot terenkripsi + checksum; dump SQL penuh (`mysqldump`) di cPanel tetap memerlukan verifikasi kapabilitas host pada gate deployment. |
| **Status** | **Done** |
| **Next Task** | Sprint `S01` Bagian 2: `M01-001` (Registrasi) -> `M01-002` (Login) -> `M01-003` (Reset sandi) -> `M01-004` (MFA) -> `M01-005` (Sesi perangkat) |
