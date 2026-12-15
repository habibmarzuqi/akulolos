# Kontrak & Keputusan Implementasi — S01 M01 Identity (`M01-001` s.d. `M01-005`)

**Feature IDs:** `M01-001` (Registrasi), `M01-002` (Login), `M01-003` (Reset sandi), `M01-004` (MFA), `M01-005` (Sesi perangkat)  
**Page IDs:** `PG-006` (`/register`), `PG-005` (`/login`), `PG-043` (`/forgot-password`), `PG-018` (`/app/settings`)  
**API Kritis:** `API-001` (`POST /api/v1/auth/register`), `API-002` (`POST /login`), `API-003` (`POST /forgot-password`)

---

## 1. Keputusan Skema & Celah Kontrak
1. **Penyelarasan `users` ke V3:**
   - Menambahkan kolom `phone` (`VARCHAR(191) NULL UNIQUE`) dan `status` (`VARCHAR(191) NOT NULL DEFAULT 'pending_verification'`).
   - User hasil registrasi berstatus `pending_verification` sampai email terverifikasi (`active`). User dengan status `suspended` atau `deleted` ditolak saat login dengan pesan generik.
2. **Tabel V3 Identity (`consents`, `user_profiles`, `oauth_accounts`):**
   - Dibuat sesuai DDL V3 (`DATETIME(6)`, FK `ON DELETE RESTRICT`).
   - `RegisterAccount` wajib mencatat baris `consents` (`purpose = 'terms_privacy'`, `version` tervalidasi terhadap `config('akulolos.identity.active_consent_version')`) dan `user_profiles` default dalam satu transaksi database.
3. **Tabel MFA (`user_mfa_secrets` — Gap Spesifik `M01-004`):**
   - V3 tidak mencantumkan tabel khusus MFA. Diputuskan menambah `user_mfa_secrets` (`user_id` unique FK `users.id`, `secret_encrypted` `TEXT` via `EnkripsiService`, `recovery_codes_encrypted` `TEXT NULL`, `enabled_at` `DATETIME(6) NULL`, `confirmed_at` `DATETIME(6) NULL`).
   - Secret TOTP (RFC 6238 HMAC-SHA1 6 digit, step 30s) selalu disimpan terenkripsi dan tidak pernah dikirim ulang setelah setup selesai atau ke log.
4. **Endpoint Mutasi `PG-018` (`M01-004` & `M01-005`):**
   - `GET /app/settings` (`app.settings`) — `PengaturanPageController@index` (`auth`, `verified`).
   - `POST /app/settings/mfa/setup` (`app.settings.mfa.setup`) — `MfaController@setup`
   - `POST /app/settings/mfa/confirm` (`app.settings.mfa.confirm`) — `MfaController@confirm`
   - `DELETE /app/settings/mfa` (`app.settings.mfa.destroy`) — `MfaController@destroy` (wajib `current_password`)
   - `GET /mfa-challenge` & `POST /mfa-challenge` (`mfa.challenge`) — verifikasi faktor kedua saat login.
   - `DELETE /app/settings/sessions/{sessionId}` (`app.settings.sessions.destroy`) — cabut sesi milik sendiri (ownership check `user_id`).
   - `DELETE /app/settings/sessions` (`app.settings.sessions.destroy_others`) — cabut semua sesi perangkat lain milik sendiri.
5. **Registrasi API vs Web (`M01-001`):**
   - `POST /api/v1/auth/register` (`API-001`) mengembalikan `201 { user_id, verification_required: true }` tanpa login otomatis dan tanpa menerbitkan session admin.
   - `POST /register` (Inertia `PG-006`) memakai action `RegisterAccount` yang sama, memicu email verifikasi, lalu mengarahkan ke halaman verifikasi email (`verification.notice`), dan rute terbatas (`auth`, `verified`) menolak akses sebelum email terverifikasi.
