# Kontrak & Keputusan Implementasi — S01 M21 Security Foundation

**Feature IDs:** `M21-001`, `M21-002`, `M21-003`, `M21-004`, `M21-006`  
**Page ID:** `PG-040` (`/admin/security-and-infra`)  
**Tabel V3:** `audit_logs`, `outbox_events` (+ `GAP-14`), `security_incidents`, `privacy_requests`

---

## 1. Keputusan Celah Kontrak (V5 Review)
1. **Otorisasi Pra-`M01-007` (RBAC):**
   - Tabel RBAC (`roles`, `permissions`, `global_user_roles`, `role_permissions`) dijadwalkan pada `M01-007` (Sprint `S02`).
   - Agar `M21` tetap mematuhi prinsip *default deny*, `SecurityPolicy` memeriksa `PermissionResolver` (berbasis Laravel `Gate` untuk ability `m21.enkripsi`, `m21.secrets`, `m21.backup`, `m21.restore`, `m21.rate-limit`) yang secara default menolak semua user (`false`) kecuali diberikan secara eksplisit melalui role/permission atau grant test/policy.
2. **GAP-14 (`outbox_events`):**
   - Menambahkan kolom `claimed_by` (`VARCHAR(191) NULL`), `claimed_until` (`DATETIME(6) NULL`), `attempts` (`INT UNSIGNED DEFAULT 0`), `last_error` (`TEXT NULL`), serta index `(status, available_at, claimed_until)`.
3. **Endpoint Mutasi `PG-040` (diusulkan untuk review):**
   - `GET /admin/security-and-infra` (`admin.security.index`) — `SecurityInfraPageController@index`
   - `POST /admin/security-and-infra/backups` (`admin.security.backups.store`) — `SecurityInfraPageController@createBackup` (`m21.backup`)
   - `POST /admin/security-and-infra/restores/verify` (`admin.security.restores.verify`) — `SecurityInfraPageController@verifyRestore` (`m21.restore`, wajib konfirmasi eksplisit `RESTORE_VERIFIED`)
   - `POST /admin/security-and-infra/rate-limits/reset` (`admin.security.rate-limits.reset`) — `SecurityInfraPageController@resetRateLimit` (`m21.rate-limit`)
4. **Enkripsi & Storage Privat (`M21-001`):**
   - Artefak sensitif (backup, payload webhook, export) wajib memakai disk privat (`local` -> `storage/app/private`) dan dienkripsi menggunakan `Crypt::encryptString` / `EnkripsiService`. Disk `public` ditolak untuk data sensitif.
   - `EnkripsiService::assertTls($request)` menolak write sensitif non-TLS bila `config('akulolos.security.require_tls')` aktif.
5. **Secrets & Redaksi (`M21-002`):**
   - `SecretsService` membaca konfigurasi server-side, menolak nilai kosong/placeholder (`changeme`, `secret`, `placeholder`, `your-`), dan menyediakan redaksi rekursif (`[REDACTED]`) untuk `AuditLogger` dan exception/log context.
