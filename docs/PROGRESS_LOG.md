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

---

## Sprint `S02` — Bagian 5: `M02-001` Homepage (`PG-001`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-001` (Homepage) |
| **Page ID** | `PG-001` (`/`) |
| **Keputusan / Gap** | 1) Tabel V3 CMS (`pages`, `articles`, `media_files`, `banners`) dibuat dengan `DATETIME(6)` + FK `RESTRICT`. 2) `HomepageAction` hanya menampilkan halaman `home` berstatus `published` (`published_at <= now`), artikel terbit, dan banner aktif dalam rentang `start_at..end_at` yang terhubung ke `media_files.visibility = 'public'`. 3) `HtmlSanitizer` membersihkan HTML (`<script>`, `on*`, `javascript:`) dan cache publik `cms.homepage.public.v1` tidak pernah menyimpan data privat atau draft. 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `database/migrations/2026_12_15_000004_create_cms_foundation_tables.php`, `app/Models/{Page,Article,MediaFile,Banner}.php`, `app/Domain/Cms/Services/HtmlSanitizer.php`, `app/Domain/Cms/Actions/HomepageAction.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/{SaveHomepageDraftRequest,PublishHomepageRequest}.php`, `app/Http/Controllers/Cms/HomepageController.php`, `routes/web.php`, `resources/js/pages/welcome.tsx`, `tests/Feature/Cms/HomepageTest.php` |
| **Migration** | `database/migrations/2026_12_15_000004_create_cms_foundation_tables.php` (migrate + rollback + migrate diuji di MySQL `akulolos`) |
| **Route** | `GET /` (`home`), `PUT /admin/website-and-cms/homepage` (`admin.cms.homepage.draft`), `POST /admin/website-and-cms/homepage/publish` (`admin.cms.homepage.publish`) |
| **Permission** | `m02.homepage` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **54 passed (474 assertions)** (`HomepageTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2017 modules`): semua **lulus** |
| **Risiko** | Editor CMS visual lengkap (`PG-021` `/admin/website-and-cms`) dan halaman publik `PG-041` (`/programs/{slug}`), `PG-002` (`/programs`), `PG-004` (`/articles`) dikerjakan bertahap pada `M02-002` s.d. `M02-010`. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-002` (Landing page) -> `M02-003` (Katalog) -> `M02-004` (Artikel) |

---

## Sprint `S02` — Bagian 6: `M02-002` Landing Page (`PG-041`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-002` (Landing page) |
| **Page ID** | `PG-041` (`/programs/{slug}`) |
| **Keputusan / Gap** | 1) Konfigurasi landing page per program disimpan pada tabel `pages` dengan prefix slug `program-{slug}` dan disanitasi via `HtmlSanitizer`. 2) Publik hanya melihat landing page berstatus `published` dengan `published_at <= now` (`DATETIME(6)`) dan banner media `public`; draft atau jadwal masa depan mengembalikan `404`. 3) Cache publik per slug (`cms.landing_page.{slug}.v1`) di-invalidate saat simpan draft atau publikasi. 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/LandingPageAction.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/{SaveLandingPageDraftRequest,PublishLandingPageRequest}.php`, `app/Http/Controllers/Cms/LandingPageController.php`, `routes/web.php`, `resources/js/pages/public/program-landing.tsx`, `tests/Feature/Cms/LandingPageTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `pages`, `banners`, `media_files` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `GET /programs/{slug}` (`programs.show`), `PUT /admin/website-and-cms/landing-pages/{slug}` (`admin.cms.landing_pages.draft`), `POST /admin/website-and-cms/landing-pages/{slug}/publish` (`admin.cms.landing_pages.publish`) |
| **Permission** | `m02.landing-page` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **56 passed (505 assertions)** (`LandingPageTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2018 modules`): semua **lulus** |
| **Risiko** | Tautan penuh ke tabel `programs` & `products` (`M03-001`, `M07`) akan dihubungkan setelah `M02-003` (Katalog) dan `M03` MasterData. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-003` (Katalog) -> `M02-004` (Artikel) -> `M02-005` (FAQ) |

---

## Sprint `S02` — Bagian 7: `M02-003` Katalog (`PG-002`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-003` (Katalog) |
| **Page ID** | `PG-002` (`/programs`) |
| **Keputusan / Gap** | 1) `KatalogAction` membaca pengantar katalog (`pages.slug = 'catalog'`) dan daftar landing page program terbit (`pages.slug LIKE 'program-%'`, `status = 'published'`, `published_at <= now`) dari cache publik `cms.catalog.public.v1`. 2) Mendukung filter pencarian `q` dan filter program `program` di server tanpa mengekspos draft/konten terjadwal masa depan. 3) Cache katalog di-invalidate saat simpan draft atau publikasi katalog maupun landing page program. 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/{KatalogAction,LandingPageAction}.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/{SaveCatalogDraftRequest,PublishCatalogRequest}.php`, `app/Http/Controllers/Cms/KatalogController.php`, `routes/web.php`, `resources/js/layouts/public-layout.tsx`, `resources/js/pages/public/programs.tsx`, `tests/Feature/Cms/KatalogTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `pages` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `GET /programs` (`programs.index`), `PUT /admin/website-and-cms/catalog` (`admin.cms.catalog.draft`), `POST /admin/website-and-cms/catalog/publish` (`admin.cms.catalog.publish`) |
| **Permission** | `m02.katalog` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **58 passed (577 assertions)** (`KatalogTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2019 modules`): semua **lulus** |
| **Risiko** | Filter harga/produk berbayar dari tabel `products` akan ditambahkan pada fase integrasi `M07` Commerce. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-004` (Artikel) -> `M02-005` (FAQ) -> `M02-006` (SEO) |

---

## Sprint `S02` — Bagian 8: `M02-004` Artikel (`PG-004`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-004` (Artikel) |
| **Page ID** | `PG-004` (`/articles`, `/articles/{slug}`) |
| **Keputusan / Gap** | 1) `ArtikelAction` mengelola draft, pembaruan konten tersanitasi (`HtmlSanitizer`), dan publikasi terjadwal (`published_at`) pada tabel `articles` dengan `author_id` diambil dari session actor. 2) Cache publik `cms.articles.public.v1` membatasi TTL sampai `published_at` artikel terjadwal terdekat (maks 5 menit) sehingga publikasi terjadwal tayang tepat waktu tanpa membocorkan konten sebelum waktunya. 3) Halaman publik `PG-004` mendukung pencarian `q` dan tampilan detail artikel terbit (`404` untuk draft/terjadwal masa depan). 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/ArtikelAction.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/{StoreArticleRequest,UpdateArticleRequest,PublishArticleRequest}.php`, `app/Http/Controllers/Cms/ArtikelController.php`, `routes/web.php`, `resources/js/layouts/public-layout.tsx`, `resources/js/pages/welcome.tsx`, `resources/js/pages/public/{articles,article-show}.tsx`, `tests/Feature/Cms/ArtikelTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `articles` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `GET /articles` (`articles.index`), `GET /articles/{slug}` (`articles.show`), `POST /admin/website-and-cms/articles` (`admin.cms.articles.store`), `PUT /admin/website-and-cms/articles/{article}` (`admin.cms.articles.update`), `POST /admin/website-and-cms/articles/{article}/publish` (`admin.cms.articles.publish`) |
| **Permission** | `m02.artikel` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **60 passed (642 assertions)** (`ArtikelTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2021 modules`): semua **lulus** |
| **Risiko** | Konsol editor visual `PG-021` (`/admin/website-and-cms`) akan disatukan pada `M02-006` s.d. `M02-009`. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-005` (FAQ) -> `M02-006` (SEO) -> `M02-007` (Banner) |

---

## Sprint `S02` — Bagian 9: `M02-005` FAQ (`PG-046`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-005` (FAQ) |
| **Page ID** | `PG-046` (`/faq`) |
| **Keputusan / Gap** | 1) Kategori bantuan FAQ disimpan di tabel V3 `pages` dengan prefix slug `faq-{category}` dan payload JSON `{items: [{question, answer_html}]}` yang tiap jawabannya disanitasi via `HtmlSanitizer`. 2) Publik hanya melihat kategori berstatus `published` dengan `published_at <= now` (`DATETIME(6)`) dari cache `cms.faq.public.v1` (TTL dibatasi jadwal terdekat); filter `category` dan pencarian `q` diproses di server. 3) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/FaqAction.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/{SaveFaqCategoryDraftRequest,PublishFaqCategoryRequest}.php`, `app/Http/Controllers/Cms/FaqController.php`, `routes/web.php`, `resources/js/layouts/public-layout.tsx`, `resources/js/pages/public/faq.tsx`, `tests/Feature/Cms/FaqTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `pages` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `GET /faq` (`faq.index`), `PUT /admin/website-and-cms/faqs/{category}` (`admin.cms.faqs.draft`), `POST /admin/website-and-cms/faqs/{category}/publish` (`admin.cms.faqs.publish`) |
| **Permission** | `m02.faq` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **62 passed (717 assertions)** (`FaqTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2022 modules`): semua **lulus** |
| **Risiko** | Konsol editor visual terpadu untuk halaman, artikel, FAQ, banner, SEO, testimoni, dan media library akan disediakan pada `PG-021` (`/admin/website-and-cms`) di `M02-006` s.d. `M02-009`. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-006` (SEO) -> `M02-007` (Banner) -> `M02-008` (Testimoni) -> `M02-009` (Media library) |

---

## Sprint `S02` — Bagian 10: `M02-006` SEO & Konsol CMS (`PG-021`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-006` (SEO) |
| **Page ID** | `PG-021` (`/admin/website-and-cms`) + `/sitemap.xml` |
| **Keputusan / Gap** | 1) Konfigurasi metadata SEO & canonical (`pages.slug = 'seo-config'`) disimpan dalam siklus `draft` -> `published` melalui `SeoAction`, memvalidasi skema canonical aman (`/` atau `http(s)://`) dan directive `robots`. 2) `GET /sitemap.xml` membangun sitemap XML hanya berisi URL publik terbit (`published_at <= now`), mengecualikan draft, konten terjadwal masa depan, rute `noindex`, dan rute admin/privat. 3) Halaman konsol `PG-021` (`/admin/website-and-cms`) dilindungi policy `cms.viewAny` dan menyediakan editor SEO + Homepage. 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/{SeoAction,LandingPageAction,ArtikelAction}.php`, `app/Domain/Cms/Queries/CmsOverviewQuery.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/{SaveSeoDraftRequest,PublishSeoRequest}.php`, `app/Http/Controllers/Cms/{SeoAndCmsPageController,HomepageController,KatalogController,LandingPageController,ArtikelController,FaqController}.php`, `routes/web.php`, `resources/js/components/seo-head.tsx`, `resources/js/pages/admin/website-and-cms.tsx`, `resources/js/pages/welcome.tsx`, `resources/js/pages/public/{programs,program-landing,articles,article-show,faq}.tsx`, `tests/Feature/Cms/SeoTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `pages`, `articles`, `banners`, `media_files` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `GET /sitemap.xml` (`sitemap.xml`), `GET /admin/website-and-cms` (`admin.cms.index`), `PUT /admin/website-and-cms/seo` (`admin.cms.seo.draft`), `POST /admin/website-and-cms/seo/publish` (`admin.cms.seo.publish`) |
| **Permission** | `m02.seo`, `cms.viewAny` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **65 passed (778 assertions)** (`SeoTest`: 3 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2024 modules`): semua **lulus** |
| **Risiko** | Konsol `PG-021` akan diperluas dengan panel Banner (`M02-007`), Testimoni (`M02-008`), dan Media Library (`M02-009`) pada iterasi berikutnya. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-007` (Banner) -> `M02-008` (Testimoni) -> `M02-009` (Media library) -> `M02-010` (Pencarian) |

---

## Sprint `S02` — Bagian 11: `M02-007` Banner (`PG-021`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-007` (Banner) |
| **Page ID** | `PG-021` (`/admin/website-and-cms`) |
| **Keputusan / Gap** | 1) `BannerAction` memusatkan query banner publik aktif (`cms.banners.active.v1` dengan TTL dinamis batas `start_at`/`end_at`) yang dipakai bersama oleh `HomepageAction` dan `LandingPageAction`. 2) Menolak `media_id` berstatus `private`, jadwal `end_at <= start_at`, serta `target_url` tidak aman (`javascript:`). 3) Panel Manajemen Banner Terjadwal ditambahkan ke `PG-021` (`/admin/website-and-cms`). 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/{BannerAction,HomepageAction,LandingPageAction}.php`, `app/Domain/Cms/Queries/CmsOverviewQuery.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/SaveBannerRequest.php`, `app/Http/Controllers/Cms/{BannerController,SeoAndCmsPageController}.php`, `routes/web.php`, `resources/js/pages/admin/website-and-cms.tsx`, `tests/Feature/Cms/BannerTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `banners` & `media_files` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `POST /admin/website-and-cms/banners` (`admin.cms.banners.store`), `PUT /admin/website-and-cms/banners/{banner}` (`admin.cms.banners.update`) |
| **Permission** | `m02.banner` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **68 passed (824 assertions)** (`BannerTest`: 3 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2024 modules`): semua **lulus** |
| **Risiko** | Penargetan audiens per segmen/program lanjutan akan terhubung setelah `M03-008` (Feature flag) dan `M03-001` (Program). |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-008` (Testimoni) -> `M02-009` (Media library) -> `M02-010` (Pencarian) |

---

## Sprint `S02` — Bagian 12: `M02-008` Testimoni (`PG-021`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-008` (Testimoni) |
| **Page ID** | `PG-021` (`/admin/website-and-cms`) + tampilan publik di `PG-001` (`/`) |
| **Keputusan / Gap** | 1) Testimoni disimpan pada `pages` (`slug = 'testimonial-{ulid}'`) dengan siklus moderasi `draft` (`pending`) -> `published` (`approved`, `verified = true`) atau `archived` (`rejected`). 2) Pengiriman oleh peserta (`POST /app/testimonials`) selalu masuk antrean `pending` tanpa HTML berbahaya; hanya testimoni terverifikasi yang tampil pada `PG-001` (`/`) tanpa mengekspos `user_id` atau catatan internal. 3) Panel Moderasi & Verifikasi Testimoni ditambahkan di `PG-021`. 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/{TestimoniAction,HomepageAction}.php`, `app/Domain/Cms/Queries/CmsOverviewQuery.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/{StoreTestimonialRequest,ModerateTestimonialRequest}.php`, `app/Http/Controllers/Cms/{TestimoniController,SeoAndCmsPageController}.php`, `routes/web.php`, `resources/js/pages/welcome.tsx`, `resources/js/pages/admin/website-and-cms.tsx`, `tests/Feature/Cms/TestimoniTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `pages` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `POST /app/testimonials` (`app.testimonials.store`), `POST /admin/website-and-cms/testimonials` (`admin.cms.testimonials.store`), `POST /admin/website-and-cms/testimonials/{page}/moderate` (`admin.cms.testimonials.moderate`) |
| **Permission** | `m02.testimoni` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **70 passed (878 assertions)** (`TestimoniTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2024 modules`): semua **lulus** |
| **Risiko** | Verifikasi keikutsertaan program otomatis (cross-check dengan `orders`/`exam_registrations`) akan ditambahkan setelah modul `M05`/`M07` tersedia. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-009` (Media library) -> `M02-010` (Pencarian) -> `M02-011` (Tema) -> `M02-012` (PWA) |

---

## Sprint `S02` — Bagian 13: `M02-009` Media Library (`PG-021`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-009` (Media library) |
| **Page ID** | `PG-021` (`/admin/website-and-cms`) |
| **Keputusan / Gap** | 1) `MediaLibraryAction` memvalidasi MIME aktual (`image/jpeg`, `image/png`, `image/webp`, `application/pdf`, maks 5 MB; menolak `.svg`/`.html`), menetapkan disk dari `visibility` (`private` -> `local`, `public` -> `public`), menyimpan ke path ULID terkelola, serta menghitung checksum `sha256`. 2) Unduhan media (`GET /admin/website-and-cms/media/{media}`) menerapkan otorisasi `m02.media-library`, `Cache-Control: private, no-store`, dan `X-Content-Type-Options: nosniff`. 3) Penghapusan ditolak bila aset masih direferensikan di `banners`. 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/MediaLibraryAction.php`, `app/Domain/Cms/Queries/CmsOverviewQuery.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Requests/Cms/UploadMediaRequest.php`, `app/Http/Controllers/Cms/{MediaLibraryController,SeoAndCmsPageController}.php`, `routes/web.php`, `resources/js/pages/admin/website-and-cms.tsx`, `tests/Feature/Cms/MediaLibraryTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `media_files` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `POST /admin/website-and-cms/media` (`admin.cms.media.store`), `GET /admin/website-and-cms/media/{media}` (`admin.cms.media.show`), `DELETE /admin/website-and-cms/media/{media}` (`admin.cms.media.destroy`) |
| **Permission** | `m02.media-library` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **72 passed (903 assertions)** (`MediaLibraryTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2024 modules`): semua **lulus** |
| **Risiko** | Pemindaian antivirus eksternal dan CDN media opsional dapat ditambahkan pada fase hardening/deployment bila dibutuhkan. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-010` (Pencarian `/search`) -> `M02-011` (Tema) -> `M02-012` (PWA) |

---

## Sprint `S02` — Bagian 14: `M02-010` Pencarian Publik (`PG-047`)

| Kolom | Detail |
|---|---|
| **Feature ID** | `M02-010` (Pencarian) |
| **Page ID** | `PG-047` (`/search`) |
| **Keputusan / Gap** | 1) `PencarianAction` membangun indeks pencarian konten publik (`cms.search.index.v1`, TTL dinamis hingga jadwal terbit terdekat) hanya dari program, artikel, dan FAQ berstatus `published` dengan `published_at <= now('UTC')`, mengecualikan draft, jadwal masa depan, `seo-config`, testimoni belum disetujui, dan media privat. 2) Mendukung filter kata kunci `q` dan tipe `type` (`all`, `program`, `article`, `faq`), serta invalidasi indeks saat mutasi konten. 3) Endpoint reindex admin (`POST /admin/website-and-cms/search/reindex`) dilindungi permission `m02.pencarian` dan dicatat di `audit_logs`. 4) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Actions/{PencarianAction,LandingPageAction,ArtikelAction,FaqAction}.php`, `app/Domain/Identity/Actions/RbacAction.php`, `app/Policies/CmsPolicy.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Controllers/Cms/PencarianController.php`, `routes/web.php`, `resources/js/layouts/public-layout.tsx`, `resources/js/pages/public/search.tsx`, `tests/Feature/Cms/PencarianTest.php` |
| **Migration** | Tidak ada migration baru (memakai tabel V3 `pages` & `articles` dari `2026_12_15_000004_create_cms_foundation_tables.php`) |
| **Route** | `GET /search` (`search.index`), `POST /admin/website-and-cms/search/reindex` (`admin.cms.search.reindex`) |
| **Permission** | `m02.pencarian` |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **74 passed (962 assertions)** (`PencarianTest`: 2 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2025 modules`): semua **lulus** |
| **Risiko** | Indeks pencarian penuh untuk katalog produk berbayar/soal terbit dapat diperluas di fase integrasi `M07`. |
| **Status** | **Done** |
| **Next Task** | Sprint `S02` — M02 CMS: `M02-011` (Tema) -> `M02-012` (PWA) -> lanjut `S03` (`M03` MasterData) |

---

## Sprint `S02` — Bagian 15: `M02-011` Tema & `M02-012` PWA (`PG-018` & `PG-007`)

| Kolom | Detail |
|---|---|
| **Feature IDs** | `M02-011` (Tema), `M02-012` (PWA) |
| **Page IDs** | `PG-018` (`/app/settings`), `PG-007` (`/offline` fallback) |
| **Keputusan / Gap** | 1) `TemaService` memvalidasi mode tema (`light`, `dark`, `system`), terintegrasi di `PG-018` (`AppearanceToggleTab`) dan header `PublicLayout` (`AppearanceToggleDropdown`) secara responsif. 2) `PwaService` & `PwaController` menyediakan `/manifest.webmanifest`, `/sw.js`, dan `/offline` dengan aturan service worker yang hanya men-cache fallback statis (`/offline`, `/favicon.ico`) dan mengecualikan `/api/`, `/app/`, `/admin/`, `/settings/`, `/login`, `/register`, `/logout`. 3) Kontrak detail di [S02_M02_CMS.md](contracts/S02_M02_CMS.md). |
| **File Berubah / Baru** | `docs/contracts/S02_M02_CMS.md`, `app/Domain/Cms/Services/{TemaService,PwaService}.php`, `app/Http/Controllers/Cms/PwaController.php`, `app/Http/Controllers/Identity/PengaturanPageController.php`, `routes/web.php`, `resources/views/app.blade.php`, `resources/js/app.tsx`, `resources/js/layouts/public-layout.tsx`, `resources/js/pages/app/settings.tsx`, `resources/js/pages/public/offline.tsx`, `tests/Feature/Cms/ThemeAndPwaTest.php` |
| **Migration** | Tidak ada migration baru |
| **Route** | `GET /manifest.webmanifest` (`pwa.manifest`), `GET /sw.js` (`pwa.sw`), `GET /offline` (`pwa.offline`) |
| **Test + Hasil Aktual** | `php artisan test` (MySQL `akulolos_testing`): **77 passed (1002 assertions)** (`ThemeAndPwaTest`: 3 passed) |
| **Build & Lint** | `pint --test`, `prettier --check resources/`, `eslint .`, `tsc --noEmit`, `vite build` (`2027 modules`): semua **lulus** |
| **Risiko** | Registrasi service worker pada `app.tsx` hanya aktif di mode produksi (`import.meta.env.PROD`); ikon raster `192x192`/`512x512` dapat ditambahkan di `public/` sebelum rilis PWA store/install prompt penuh. |
| **Status** | **Done** |
| **Next Task** | Sprint `S03` — `M03` MasterData (`M03-001` Program -> `M03-002` Periode -> `M03-003` Subtes) |

---

### S03 — M03 MasterData

#### M03-001 — Program (`PG-022`)

| Field | Detail |
| :--- | :--- |
| **Task ID** | `M03-001` (`PG-022` `/admin/master-data`) |
| **Kontrak** | [S03_M03_MASTERDATA.md](docs/contracts/S03_M03_MASTERDATA.md) |
| **Migration & Model** | `2026_12_15_000005_create_master_data_tables.php` (`programs`, `periods`, `competencies`, `institutions`, `formations`, `DATETIME(6)`, `ON DELETE RESTRICT`), model `Program`, `Period`, `Competency`, `Institution`, `Formation` |
| **Backend & RBAC** | `ProgramAction` (slug validation, immutable slug on update, guard delete bila direferensikan `periods`/`competencies`, `audit_logs` `m03.program.*`), `MasterDataOverviewQuery`, `MasterDataPolicy`, `RbacAction` (`m03.program`), `AppServiceProvider` (`master_data.viewAny`, `m03.program`), `StoreProgramRequest`, `UpdateProgramRequest`, `MasterDataPageController`, `ProgramController`, routes `/admin/master-data*` |
| **Frontend** | `resources/js/pages/admin/master-data.tsx` (`PG-022`) |
| **Verifikasi** | `php artisan migrate --force` -> `migrate:rollback --step=1 --force` -> `migrate --force` (`DONE`); `php vendor/bin/pint --test` (`passed`); `npm.cmd run format:check`, `npm.cmd run lint:check`, `npm.cmd run typecheck` (exit 0); `npm.cmd run build` (`2028 modules`, `manifest.json` 24.78 kB); `php artisan test` (`79 passed (1032 assertions)`, termasuk `ProgramTest`: 2 passed) |
| **Status** | **Done** |
| **Next Task** | `M03-002` Periode -> `M03-003` Subtes |

