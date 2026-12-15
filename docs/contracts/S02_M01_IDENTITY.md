# Kontrak & Keputusan Implementasi — S02 M01 Identity Lanjutan (`M01-006` s.d. `M01-009`)

## 1. `M01-006` — Profil (`PG-018`)
- **Action:** `App\Domain\Identity\Actions\ProfilAction`
- **Tabel V3:** `users` (`name`, `phone`), `user_profiles` (`user_id`, `education`, `region`, `timezone`), `audit_logs`
- **Endpoint:**
  - `GET /app/settings` (`app.settings`, middleware `auth`, `verified`) — `PengaturanPageController@index` menyertakan props `profile` (`name`, `email`, `phone`, `education`, `region`, `timezone`) dan daftar pilihan `timezones`.
  - `PATCH /app/settings/profile` (`app.settings.profile.update`, middleware `auth`, `verified`, `throttle:api-write`) — `ProfileSettingsController@update`.
- **Validasi & Invariant:**
  - Identitas pengguna diambil eksklusif dari session (`$request->user()`); `user_id`/`status`/`role` dari input diabaikan.
  - `name` wajib string maks 191 karakter.
  - `phone` opsional (string kosong dinormalisasi ke `null`), format telepon valid (`8-20` karakter `[0-9+\-\s()]`), dan unik pada `users.phone` (mengabaikan user aktif).
  - `education` dan `region` opsional string maks 191 karakter (string kosong dinormalisasi ke `null`).
  - `timezone` wajib valid IANA timezone (`timezone:all`), default `'Asia/Jakarta'`.
  - Pembaruan `users` + `user_profiles` + penulisan `audit_logs` (`m01.profile.updated` hanya mencatat daftar `changed_fields`, tanpa nilai PII mentah) berjalan atomik dalam satu transaksi database.

---

## 2. `M01-007` — RBAC (`PG-020`)
- **Action & Service:** `App\Domain\Identity\Actions\RbacAction`, `App\Domain\Identity\Services\DbPermissionResolver` (terikat ke `App\Domain\Security\Contracts\PermissionResolver`), `App\Policies\RbacPolicy`
- **Tabel V3 (`2026_12_15_000003_create_rbac_foundation_tables.php`):**
  - `tenants` (`id`, `name`, `slug` unique, `status`, `DATETIME(6)`)
  - `roles` (`id`, `name`, `scope` [`global` | `tenant`], unique `(name, scope)`, `DATETIME(6)`)
  - `permissions` (`id`, `code` unique, `description`, `DATETIME(6)`)
  - `tenant_members` (`id`, `tenant_id` FK restrict, `user_id` FK restrict, `status`, unique `(tenant_id, user_id)`, index `(user_id, status)`, `DATETIME(6)`)
  - `user_roles` (`id`, `tenant_member_id` FK restrict, `role_id` FK restrict, unique `(tenant_member_id, role_id)`, `DATETIME(6)`)
  - `global_user_roles` (`id`, `user_id` FK restrict, `role_id` FK restrict, unique `(user_id, role_id)`, `DATETIME(6)`)
  - `role_permissions` (`id`, `role_id` FK restrict, `permission_id` FK restrict, unique `(role_id, permission_id)`, `DATETIME(6)`)
- **Endpoint (`PG-020`):**
  - `GET /admin/akun-and-akses` (`admin.accounts.index`, middleware `auth`, `verified`, policy `m01.rbac`)
  - `POST /admin/akun-and-akses/roles` (`admin.accounts.roles.store`, `throttle:security-admin`)
  - `PUT /admin/akun-and-akses/roles/{role}/permissions` (`admin.accounts.roles.permissions.sync`, `throttle:security-admin`)
  - `POST /admin/akun-and-akses/global-assignments` (`admin.accounts.global_assignments.store`, `throttle:security-admin`)
  - `DELETE /admin/akun-and-akses/global-assignments` (`admin.accounts.global_assignments.destroy`, `throttle:security-admin`)
  - `POST /admin/akun-and-akses/tenant-assignments` (`admin.accounts.tenant_assignments.store`, `throttle:security-admin`)
  - `DELETE /admin/akun-and-akses/tenant-assignments` (`admin.accounts.tenant_assignments.destroy`, `throttle:security-admin`)
- **Aturan & Invariant:**
  - *Default deny*: user tanpa role atau user dengan `status !== 'active'` selalu ditolak (`403`).
  - Role `scope = 'global'` hanya boleh di-assign via `global_user_roles`; role `scope = 'tenant'` hanya boleh di-assign via `user_roles` untuk `tenant_members` aktif pada `tenants` aktif.
  - Tidak boleh mencabut satu-satunya pemegang `m01.rbac` milik diri sendiri (anti self-lockout).
  - Semua mutasi tercatat di `audit_logs`.

---

## 3. `M01-008` — Consent (`PG-018`)
- **Action:** `App\Domain\Identity\Actions\ConsentAction`
- **Tabel V3:** `consents` (`user_id`, `purpose`, `version`, `granted_at`, `revoked_at`), `audit_logs`
- **Konfigurasi (`config/akulolos.php`):** `identity.consent_purposes` (`terms_privacy` wajib; `marketing_updates` & `analytics_personalization` opsional).
- **Endpoint (`PG-018`):**
  - `GET /app/settings` (`app.settings`) — menyertakan ringkasan `consents.purposes` dan `consents.history`.
  - `POST /app/settings/consents` (`app.settings.consents.store`, `auth`, `verified`, `throttle:api-write`) — `ConsentController@store`.
  - `DELETE /app/settings/consents/{purpose}` (`app.settings.consents.destroy`, `auth`, `verified`, `throttle:api-write`) — `ConsentController@destroy`.
- **Aturan & Invariant:**
  - `purpose` harus terdaftar dan `version` harus sama dengan `active_version` tujuan terkait.
  - Ruang lingkup user diambil dari session (`$request->user()`); pencatatan versi baru menandai versi lama sebagai `revoked_at` bila masih aktif tanpa menghapus histori.
  - Consent wajib (`terms_privacy`) tidak boleh dicabut melalui endpoint preferensi (ditolak dengan error validasi; penarikan total melalui penghapusan akun `M01-009`).
  - Semua pencatatan & pencabutan tercatat di `audit_logs` (`m01.consent.granted`, `m01.consent.revoked`).

---

## 4. `M01-009` — Penghapusan Akun & Retensi (`PG-018`)
- **Action:** `App\Domain\Identity\Actions\PenghapusanAkunAction`
- **Command Retensi:** `php artisan akulolos:privacy:process-deletions` (`App\Console\Commands\ProcessAccountDeletionsCommand`)
- **Tabel V3:** `privacy_requests` (`type = 'account_deletion'`, `status`: `pending` -> `cancelled` | `completed`), `users` (`status = 'deleted'`), `user_profiles`, `consents`, `oauth_accounts`, `user_mfa_secrets`, `global_user_roles`, `tenant_members`, `user_roles`, `sessions`, `audit_logs`.
- **Endpoint (`PG-018`):**
  - `GET /app/settings` (`app.settings`) — menyertakan `deletionRequest` dan `deletionGraceDays`.
  - `POST /app/settings/account-deletion` (`app.settings.deletion.request`, `auth`, `verified`, `throttle:api-write`) — wajib `current_password` dan `confirmation === 'HAPUS AKUN'`.
  - `DELETE /app/settings/account-deletion` (`app.settings.deletion.cancel`, `auth`, `verified`, `throttle:api-write`) — membatalkan pengajuan yang masih `pending`.
- **Aturan & Invariant:**
  - Karena seluruh relasi inti V3 memakai `ON DELETE RESTRICT`, finalisasi retensi melakukan anonimisasi PII (`name`, `email`, `phone = null`, `password` acak, `status = 'deleted'`), menghapus `user_mfa_secrets`, `oauth_accounts`, `global_user_roles`, `sessions`, menonaktifkan `tenant_members`, mencabut `consents` aktif (`revoked_at`), dan menandai `privacy_requests.status = 'completed'`.
  - Menolak pengajuan bila user adalah satu-satunya pemegang izin `m01.rbac` global aktif (anti-lockout sistem), atau bila sudah ada pengajuan `pending`.



