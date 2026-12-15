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

---

## Sprint `S01` — Bagian 2: M01 Identity (`M01-001` s.d. `M01-005`)

| Kolom | Detail |
|---|---|
| **Feature IDs** | `M01-001` (Registrasi), `M01-002` (Login), `M01-003` (Reset sandi), `M01-004` (MFA), `M01-005` (Sesi perangkat) |
| **Page IDs** | `PG-006` (`/register`), `PG-005` (`/login`), `PG-043` (`/forgot-password`), `PG-018` (`/app/settings`), plus `/mfa-challenge` |
| **Keputusan / Gap** | 1) Penyelarasan `users` ke V3 (`phone`, `status`) serta tabel `user_profiles`, `consents`, `oauth_accounts`, dan tabel MFA terenkripsi `user_mfa_secrets` (gap spesifik `M01-004`). 2) `POST /api/v1/auth/register` mengembalikan `201 { user_id, verification_required: true }` tanpa login otomatis; `POST /register` memakai `RegisterAccount` yang sama dan mengarahkan ke `verification.notice`. 3) Route terbatas (`dashboard`, `app/settings`) dilindungi `auth` + `verified`. 4) Kontrak detail di [S01_M01_IDENTITY.md](contracts/S01_M01_IDENTITY.md). |
| **File Berubah / Baru** | `config/akulolos.php`, `bootstrap/app.php`, `routes/{api,auth,web}.php`, `app/Models/{User,Consent,OauthAccount,UserMfaSecret,UserProfile}.php`, `database/factories/UserFactory.php`, `app/Domain/Identity/Services/TotpService.php`, `app/Domain/Identity/Actions/{RegisterAccount,AuthenticateUser,RequestPasswordReset,ResetPassword,MfaAction,SesiPerangkatAction}.php`, `app/Http/Requests/Auth/RegisterAccountRequest.php`, `app/Http/Controllers/Api/V1/Auth/RegisterController.php`, `app/Http/Controllers/Auth/{RegisteredUserController,AuthenticatedSessionController,VerifyEmailController,PasswordResetLinkController,NewPasswordController}.php`, `app/Http/Controllers/Identity/{PengaturanPageController,MfaController,MfaChallengeController,DeviceSessionController}.php`, `resources/js/layouts/settings/layout.tsx`, `resources/js/pages/auth/{register,login,mfa-challenge}.tsx`, `resources/js/pages/app/settings.tsx`, `tests/Feature/Auth/{RegistrationTest,AuthenticationTest,PasswordResetTest}.php`, `tests/Feature/Identity/MfaAndDeviceSessionTest.php` |
| **Migration** | `database/migrations/2026_12_15_000002_create_identity_foundation_tables.php` (`users` + `user_profiles`, `consents`, `oauth_accounts`, `user_mfa_secrets`; migrate + rollback diuji di MySQL `akulolos`) |
| **Route** | `POST /api/v1/auth/register` (`api.v1.auth.register`), `GET/POST /register`, `GET/POST /login`, `GET/POST /mfa-challenge` (`mfa.challenge`, `mfa.challenge.verify`), `GET/POST /forgot-password`, `GET/POST /reset-password`, `GET /app/settings` (`app.settings`), `POST /app/settings/mfa/setup` (`app.settings.mfa.setup`), `POST /app/settings/mfa/confirm` (`app.settings.mfa.confirm`), `DELETE /app/settings/mfa` (`app.settings.mfa.destroy`), `DELETE /app/settings/sessions` (`app.settings.sessions.destroy_others`), `DELETE /app/settings/sessions/{sessionId}` (`app.settings.sessions.destroy`) |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **41 passed (253 assertions)** |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2015 modules`): semua **lulus** |
| **Risiko** | Penghapusan akun pengguna yang sudah memiliki baris `consents`/`user_profiles`/`user_mfa_secrets` (`ON DELETE RESTRICT`) di `/settings/profile` belum menangani retensi/anomisasi penuh (dijadwalkan di `M01-009` Sprint `S02`). |
| **Status** | **Done** |
| **Next Task** | Sprint `S02`: `M01-006` (Profil) -> `M01-007` (RBAC) -> `M01-008` (Consent) -> `M01-009` (Penghapusan akun) |

---

## Sprint `S02` — Bagian 1: `M01-006` Profil (`PG-018`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M01-006` (Profil) |
| **Page ID** | `PG-018` (`/app/settings`) |
| **Keputusan / Gap** | 1) `ProfilAction` memperbarui `users` (`name`, `phone`) dan `user_profiles` (`education`, `region`, `timezone`) secara atomik berdasarkan user dari session (`$request->user()`), mengabaikan input `user_id`/`status`/`email`. 2) String kosong untuk field opsional (`phone`, `education`, `region`) dinormalisasi ke `null`; `timezone` divalidasi dengan aturan IANA `timezone:all`. 3) Audit log `m01.profile.updated` hanya menyimpan `changed_fields` tanpa PII mentah. 4) Kontrak detail di [S02_M01_IDENTITY.md](contracts/S02_M01_IDENTITY.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M01_IDENTITY.md`, `app/Domain/Identity/Actions/ProfilAction.php`, `app/Http/Requests/Identity/UpdateProfileSettingsRequest.php`, `app/Http/Controllers/Identity/{PengaturanPageController,ProfileSettingsController}.php`, `routes/web.php`, `resources/js/pages/app/settings.tsx`, `tests/Feature/Identity/ProfileSettingsTest.php` |
| **Migration** | Tidak ada migration baru (memakai skema V3 `users` + `user_profiles` dari `2026_12_15_000002_create_identity_foundation_tables.php`) |
| **Route** | `GET /app/settings` (`app.settings`), `PATCH /app/settings/profile` (`app.settings.profile.update`) |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **44 passed (300 assertions)** (`ProfileSettingsTest`: 3 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2015 modules`): semua **lulus** |
| **Risiko** | Perubahan alamat email tetap melalui `/settings/profile` (`ProfileController@update`) agar tidak memutus sesi terverifikasi di `/app/settings` tanpa re-verifikasi terpisah. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02`: `M01-007` (RBAC) -> `M01-008` (Consent) -> `M01-009` (Penghapusan akun) |

---

## Sprint `S02` — Bagian 2: `M01-007` RBAC (`PG-020`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M01-007` (RBAC) |
| **Page ID** | `PG-020` (`/admin/akun-and-akses`) |
| **Keputusan / Gap** | 1) Tabel V3 RBAC (`tenants`, `roles`, `permissions`, `tenant_members`, `user_roles`, `global_user_roles`, `role_permissions`) dibuat via migration `DATETIME(6)` + FK `RESTRICT`. 2) `DbPermissionResolver` mengimplementasikan `PermissionResolver` (menggantikan `DefaultDenyPermissionResolver`) dengan *default deny* serta cek `user.status === 'active'`, sekaligus membuka akses DB untuk `PG-040` (`M21`). 3) Pemisahan scope `global` vs `tenant` dan penjagaan anti-self-lockout untuk pemegang `m01.rbac` terakhir. 4) Kontrak detail di [S02_M01_IDENTITY.md](contracts/S02_M01_IDENTITY.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M01_IDENTITY.md`, `database/migrations/2026_12_15_000003_create_rbac_foundation_tables.php`, `database/seeders/RbacBaselineSeeder.php`, `app/Models/{Tenant,Role,Permission,TenantMember,User}.php`, `app/Domain/Identity/Services/DbPermissionResolver.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Domain/Identity/Queries/RbacOverviewQuery.php`, `app/Policies/RbacPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Identity/{StoreRoleRequest,SyncRolePermissionsRequest,GlobalRoleAssignmentRequest,TenantRoleAssignmentRequest}.php`, `app/Http/Controllers/Identity/AkunAksesPageController.php`, `routes/web.php`, `resources/js/pages/admin/accounts-and-access.tsx`, `tests/Feature/Identity/RbacTest.php` |
| **Migration** | `database/migrations/2026_12_15_000003_create_rbac_foundation_tables.php` (migrate + rollback + migrate diuji di MySQL `akulolos`) |
| **Route** | `GET /admin/akun-and-akses` (`admin.accounts.index`), `POST /admin/akun-and-akses/roles` (`admin.accounts.roles.store`), `PUT /admin/akun-and-akses/roles/{role}/permissions` (`admin.accounts.roles.permissions.sync`), `POST/DELETE /admin/akun-and-akses/global-assignments`, `POST/DELETE /admin/akun-and-akses/tenant-assignments` |
| **Permission** | `m01.rbac` / `rbac.viewAny` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **47 passed (337 assertions)** (`RbacTest`: 3 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2016 modules`): semua **lulus** |
| **Risiko** | Admin awal di lingkungan baru memerlukan seeding (`php artisan db:seed --class=RbacBaselineSeeder`) dan penugasan role `super_admin` via CLI/tinker agar dapat mengakses `PG-020` dan `PG-040`. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02`: `M01-008` (Consent) -> `M01-009` (Penghapusan akun) |

---

## Sprint `S02` — Bagian 3: `M01-008` Consent (`PG-018`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M01-008` (Consent) |
| **Page ID** | `PG-018` (`/app/settings`) |
| **Keputusan / Gap** | 1) Katalog tujuan persetujuan (`terms_privacy` wajib; `marketing_updates` & `analytics_personalization` opsional) dikonfigurasi di `config/akulolos.php`. 2) `ConsentAction` mencatat versi persetujuan baru secara atomik, menandai versi lama dengan `revoked_at` saat upgrade versi tanpa menghapus riwayat, idempoten untuk versi aktif yang sama, dan menolak pencabutan consent wajib (`terms_privacy`). 3) Audit log mencatat `m01.consent.granted` & `m01.consent.revoked`. 4) Kontrak detail di [S02_M01_IDENTITY.md](contracts/S02_M01_IDENTITY.md). |
| **File Berubah / Baru** | `config/akulolos.php`, `docs/contracts/S02_M01_IDENTITY.md`, `app/Domain/Identity/Actions/ConsentAction.php`, `app/Http/Requests/Identity/StoreConsentRequest.php`, `app/Http/Controllers/Identity/{ConsentController,PengaturanPageController}.php`, `routes/web.php`, `resources/js/pages/app/settings.tsx`, `tests/Feature/Identity/ConsentTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `consents` dari `2026_12_15_000002_create_identity_foundation_tables.php`) |
| **Route** | `GET /app/settings` (`app.settings`), `POST /app/settings/consents` (`app.settings.consents.store`), `DELETE /app/settings/consents/{purpose}` (`app.settings.consents.destroy`) |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **49 passed (374 assertions)** (`ConsentTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2016 modules`): semua **lulus** |
| **Risiko** | Penarikan persetujuan wajib (`terms_privacy`) diarahkan ke alur penghapusan akun & retensi pada `M01-009`. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02`: `M01-009` (Penghapusan akun) -> lanjut `S02` CMS (`M02-001` s.d. `M02-010`) |

---

## Sprint `S02` — Bagian 4: `M01-009` Penghapusan Akun & Retensi (`PG-018`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M01-009` (Penghapusan akun) |
| **Page ID** | `PG-018` (`/app/settings`) |
| **Keputusan / Gap** | 1) Pengajuan penghapusan membutuhkan `current_password` dan konfirmasi eksplisit `HAPUS AKUN`, dicatat pada `privacy_requests` (`type = 'account_deletion'`, `status = 'pending'`) dengan masa tenggang `account_deletion_grace_days` (default 7 hari). 2) Pembatalan dapat dilakukan selama masih `pending`. 3) Finalisasi retensi (`akulolos:privacy:process-deletions`) menganonimkan PII pada `users` (`status = 'deleted'`) dan `user_profiles`, mencabut `consents` aktif (`revoked_at`), menghapus `user_mfa_secrets`, `oauth_accounts`, `global_user_roles`, `sessions`, menonaktifkan `tenant_members`, serta menjaga keutuhan FK `ON DELETE RESTRICT` dan `audit_logs`. 4) Pemegang `m01.rbac` global terakhir ditolak mengajukan penghapusan (anti-lockout). 5) Kontrak detail di [S02_M01_IDENTITY.md](contracts/S02_M01_IDENTITY.md). |
| **File Berubah / Baru** | `config/akulolos.php`, `docs/contracts/S02_M01_IDENTITY.md`, `app/Domain/Identity/Actions/PenghapusanAkunAction.php`, `app/Console/Commands/ProcessAccountDeletionsCommand.php`, `app/Http/Requests/Identity/RequestAccountDeletionRequest.php`, `app/Http/Controllers/Identity/{AccountDeletionController,PengaturanPageController}.php`, `routes/web.php`, `resources/js/pages/app/settings.tsx`, `tests/Feature/Identity/AccountDeletionTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `privacy_requests` dari `2026_12_15_000001_create_security_foundation_tables.php`) |
| **Route** | `GET /app/settings` (`app.settings`), `POST /app/settings/account-deletion` (`app.settings.deletion.request`), `DELETE /app/settings/account-deletion` (`app.settings.deletion.cancel`) |
| **Command** | `php artisan akulolos:privacy:process-deletions` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **52 passed (413 assertions)** (`AccountDeletionTest`: 3 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2016 modules`): semua **lulus** |
| **Risiko** | Penjadwalan cron `akulolos:privacy:process-deletions` pada server/cPanel perlu didaftarkan saat gate deployment. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-001` (Homepage) -> `M02-002` (Landing page) -> `M02-003` (Katalog) |
