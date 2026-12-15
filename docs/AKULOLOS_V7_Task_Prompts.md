# AKULOLOS V7 — Task Execution

Baca V5 dan master prompt V6. Kerjakan bootstrap terlebih dahulu; ikuti urutan topologis. Satu task per eksekusi. Jangan mengubah stack atau mengklaim hasil yang belum diuji.

## BOOT-01 — Audit lingkungan
Periksa PHP CLI/web, Composer, Node build lokal, MySQL dan batas cPanel. Catat versi aktual; jangan mengunci versi tanpa cek.
Dependensi: —. Bukti: Log versi dan matriks kompatibilitas.

## BOOT-02 — Project foundation
Inisialisasi atau audit Laravel React starter kit, Inertia, Vite, TypeScript, shadcn/ui; buat .env.example tanpa rahasia.
Dependensi: BOOT-01. Bukti: Aplikasi lokal berjalan dan build sukses.

## BOOT-03 — Database & test
Buat database dev/test terpisah, audit migration V3 dan 16 gap V5; siapkan test MySQL.
Dependensi: BOOT-02. Bukti: Koneksi, migration dan rollback dev diuji.

## BOOT-04 — Repo & baseline
Git, lint/typecheck, test runner, layout V4, audit secrets dan prosedur backup; rekam baseline.
Dependensi: BOOT-03. Bukti: Commit baseline, test dan build aktual.
## M21-001 — Enkripsi
Sprint: S01 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-001 Enkripsi (P0). Aktor: Admin keamanan/DevOps; permission: m21.enkripsi (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\EnkripsiService; input: ID objek (bila ada), TLS dan enkripsi storage; scope pengguna/tenant dari session; validasi: Validasi server: TLS dan enkripsi storage; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: TLS dan enkripsi storage berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-001-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.enkripsi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-001-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-001-T04 (QA & bukti): Verifikasi: Skenario valid: TLS dan enkripsi storage berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-002 — Secrets
Sprint: S01 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-002 Secrets (P0). Aktor: Admin keamanan/DevOps; permission: m21.secrets (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\SecretsService; input: ID objek (bila ada), secret manager tanpa hardcode; scope pengguna/tenant dari session; validasi: Validasi server: secret manager tanpa hardcode; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: secret manager tanpa hardcode berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-002-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.secrets (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-002-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-002-T04 (QA & bukti): Verifikasi: Skenario valid: secret manager tanpa hardcode berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-003 — Backup
Sprint: S01 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-003 Backup (P0). Aktor: Admin keamanan/DevOps; permission: m21.backup (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\BackupAction; input: ID objek (bila ada), backup terjadwal terenkripsi; scope pengguna/tenant dari session; validasi: Validasi server: backup terjadwal terenkripsi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: backup terjadwal terenkripsi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-003-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.backup (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-003-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-003-T04 (QA & bukti): Verifikasi: Skenario valid: backup terjadwal terenkripsi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-004 — Restore
Sprint: S01 | Prioritas: P0 | Dependensi: M21-003

Kerjakan M21-004 Restore (P0). Aktor: Admin keamanan/DevOps; permission: m21.restore (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\RestoreAction; input: ID objek (bila ada), uji pemulihan berkala; scope pengguna/tenant dari session; validasi: Validasi server: uji pemulihan berkala; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: uji pemulihan berkala berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-004-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.restore (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-004-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-004-T04 (QA & bukti): Verifikasi: Skenario valid: uji pemulihan berkala berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-006 — Rate limit
Sprint: S01 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-006 Rate limit (P0). Aktor: Admin keamanan/DevOps; permission: m21.rate-limit (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\RateLimitAction; input: ID objek (bila ada), batas per user dan endpoint; scope pengguna/tenant dari session; validasi: Validasi server: batas per user dan endpoint; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: batas per user dan endpoint berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-006-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.rate-limit (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-006-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-006-T04 (QA & bukti): Verifikasi: Skenario valid: batas per user dan endpoint berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-001 — Registrasi
Sprint: S01 | Prioritas: P0 | Dependensi: M21-002, M21-006

Kerjakan M01-001 Registrasi (P0). Aktor: Pengguna/Admin; permission: m01.registrasi (usulan permission); halaman: PG-006; transport: HTTP; route: POST /api/v1/auth/register; action: App\Domain\Identity\RegisterAccount; input: name, email, phone (opsional), password, password_confirmation, consent_version; validasi: Email unik; password di-hash; akun belum terverifikasi tidak memperoleh akses terbatas.; aturan: Email unik; password di-hash; akun belum terverifikasi tidak memperoleh akses terbatas.; tabel: users, consents. Acceptance: Email duplikat ditolak; token verifikasi kedaluwarsa tidak dapat digunakan.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-001-T01 (Kontrak & data): Audit users, consents, route POST /api/v1/auth/register, permission m01.registrasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Email unik; password di-hash; akun belum terverifikasi tidak memperoleh akses terbatas. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-001-T03 (Frontend & integrasi): Implementasikan halaman PG-006 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-001-T04 (QA & bukti): Verifikasi: Email duplikat ditolak; token verifikasi kedaluwarsa tidak dapat digunakan. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-002 — Login
Sprint: S01 | Prioritas: P0 | Dependensi: M01-001

Kerjakan M01-002 Login (P0). Aktor: Pengguna/Admin; permission: m01.login (usulan permission); halaman: PG-005; transport: HTTP; route: POST /login; action: App\Domain\Identity\AuthenticateUser; input: email, password, remember; validasi: Gunakan session Laravel dan CSRF; rotasi session setelah login; rate limit; OAuth opsional.; aturan: Gunakan session Laravel dan CSRF; rotasi session setelah login; rate limit; OAuth opsional.; tabel: users. Acceptance: Password salah tidak mengungkap keberadaan akun; session ID berubah saat login.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-002-T01 (Kontrak & data): Audit users, route POST /login, permission m01.login (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan session Laravel dan CSRF; rotasi session setelah login; rate limit; OAuth opsional. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-002-T03 (Frontend & integrasi): Implementasikan halaman PG-005 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-002-T04 (QA & bukti): Verifikasi: Password salah tidak mengungkap keberadaan akun; session ID berubah saat login. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-003 — Reset sandi
Sprint: S01 | Prioritas: P0 | Dependensi: M01-001, M01-002

Kerjakan M01-003 Reset sandi (P0). Aktor: Pengguna/Admin; permission: m01.reset-sandi (usulan permission); halaman: PG-043; transport: HTTP; route: POST /forgot-password; action: App\Domain\Identity\RequestPasswordReset; input: ID objek (bila ada), token sekali pakai dan kedaluwarsa; scope pengguna/tenant dari session; validasi: Validasi server: token sekali pakai dan kedaluwarsa; cek format, batas, referensi aktif dan izin tindakan.; aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit.; tabel: users, password_reset_tokens. Acceptance: Skenario valid: token sekali pakai dan kedaluwarsa berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-003-T01 (Kontrak & data): Audit users, password_reset_tokens, route POST /forgot-password, permission m01.reset-sandi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-003-T03 (Frontend & integrasi): Implementasikan halaman PG-043 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-003-T04 (QA & bukti): Verifikasi: Skenario valid: token sekali pakai dan kedaluwarsa berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-004 — MFA
Sprint: S01 | Prioritas: P0 | Dependensi: M01-001, M01-002

Kerjakan M01-004 MFA (P0). Aktor: Pengguna/Admin; permission: m01.mfa (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Identity\MfaAction; input: ID objek (bila ada), aktifkan faktor kedua untuk admin; scope pengguna/tenant dari session; validasi: Validasi server: aktifkan faktor kedua untuk admin; cek format, batas, referensi aktif dan izin tindakan.; aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit.; tabel: tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents. Acceptance: Skenario valid: aktifkan faktor kedua untuk admin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-004-T01 (Kontrak & data): Audit tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m01.mfa (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-004-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-004-T04 (QA & bukti): Verifikasi: Skenario valid: aktifkan faktor kedua untuk admin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-005 — Sesi perangkat
Sprint: S01 | Prioritas: P0 | Dependensi: M01-001, M01-002

Kerjakan M01-005 Sesi perangkat (P0). Aktor: Pengguna/Admin; permission: m01.sesi-perangkat (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Identity\SesiPerangkatAction; input: ID objek (bila ada), lihat dan cabut sesi; scope pengguna/tenant dari session; validasi: Validasi server: lihat dan cabut sesi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit.; tabel: tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents. Acceptance: Skenario valid: lihat dan cabut sesi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-005-T01 (Kontrak & data): Audit tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m01.sesi-perangkat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-005-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-005-T04 (QA & bukti): Verifikasi: Skenario valid: lihat dan cabut sesi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-006 — Profil
Sprint: S02 | Prioritas: P0 | Dependensi: M01-001, M01-002

Kerjakan M01-006 Profil (P0). Aktor: Pengguna/Admin; permission: m01.profil (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Identity\ProfilAction; input: ID objek (bila ada), atur identitas dan preferensi; scope pengguna/tenant dari session; validasi: Validasi server: atur identitas dan preferensi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit.; tabel: tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents. Acceptance: Skenario valid: atur identitas dan preferensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-006-T01 (Kontrak & data): Audit tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m01.profil (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-006-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-006-T04 (QA & bukti): Verifikasi: Skenario valid: atur identitas dan preferensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-007 — RBAC
Sprint: S02 | Prioritas: P0 | Dependensi: M01-001, M01-002

Kerjakan M01-007 RBAC (P0). Aktor: Pengguna/Admin; permission: m01.rbac (usulan permission); halaman: PG-020; transport: Inertia / API kandidat; route: GET /admin/akun-and-akses (halaman); endpoint mutasi perlu review; action: App\Domain\Identity\RbacAction; input: ID objek (bila ada), izin granular per tindakan; scope pengguna/tenant dari session; validasi: Validasi server: izin granular per tindakan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit.; tabel: tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents. Acceptance: Skenario valid: izin granular per tindakan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-007-T01 (Kontrak & data): Audit tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents, route GET /admin/akun-and-akses (halaman); endpoint mutasi perlu review, permission m01.rbac (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-007-T03 (Frontend & integrasi): Implementasikan halaman PG-020 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-007-T04 (QA & bukti): Verifikasi: Skenario valid: izin granular per tindakan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-008 — Consent
Sprint: S02 | Prioritas: P0 | Dependensi: M01-001

Kerjakan M01-008 Consent (P0). Aktor: Pengguna/Admin; permission: m01.consent (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Identity\ConsentAction; input: ID objek (bila ada), catat versi persetujuan; scope pengguna/tenant dari session; validasi: Validasi server: catat versi persetujuan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit.; tabel: tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents. Acceptance: Skenario valid: catat versi persetujuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-008-T01 (Kontrak & data): Audit tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m01.consent (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-008-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-008-T04 (QA & bukti): Verifikasi: Skenario valid: catat versi persetujuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M01-009 — Penghapusan akun
Sprint: S02 | Prioritas: P0 | Dependensi: M01-001, M01-002

Kerjakan M01-009 Penghapusan akun (P0). Aktor: Pengguna/Admin; permission: m01.penghapusan-akun (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Identity\PenghapusanAkunAction; input: ID objek (bila ada), ajukan hapus dan proses retensi; scope pengguna/tenant dari session; validasi: Validasi server: ajukan hapus dan proses retensi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit.; tabel: tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents. Acceptance: Skenario valid: ajukan hapus dan proses retensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M01-009-T01 (Kontrak & data): Audit tenants, users, roles, permissions, tenant_members, user_roles, global_user_roles, role_permissions, oauth_accounts, user_profiles, consents, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m01.penghapusan-akun (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M01-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Identitas terverifikasi; akses milik sendiri atau izin eksplisit. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M01-009-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M01-009-T04 (QA & bukti): Verifikasi: Skenario valid: ajukan hapus dan proses retensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-001 — Homepage
Sprint: S02 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-001 Homepage (P0). Aktor: Publik/Editor CMS; permission: m02.homepage (usulan permission); halaman: PG-001; transport: Inertia / API kandidat; route: GET / (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\HomepageAction; input: ID objek (bila ada), tampilkan katalog dan CTA; scope pengguna/tenant dari session; validasi: Validasi server: tampilkan katalog dan CTA; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: tampilkan katalog dan CTA berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-001-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET / (halaman); endpoint mutasi perlu review, permission m02.homepage (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-001-T03 (Frontend & integrasi): Implementasikan halaman PG-001 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-001-T04 (QA & bukti): Verifikasi: Skenario valid: tampilkan katalog dan CTA berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-002 — Landing page
Sprint: S02 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-002 Landing page (P0). Aktor: Publik/Editor CMS; permission: m02.landing-page (usulan permission); halaman: PG-041; transport: Inertia / API kandidat; route: GET /programs/{slug} (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\LandingPageAction; input: ID objek (bila ada), konfigurasi per program; scope pengguna/tenant dari session; validasi: Validasi server: konfigurasi per program; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: konfigurasi per program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-002-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /programs/{slug} (halaman); endpoint mutasi perlu review, permission m02.landing-page (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-002-T03 (Frontend & integrasi): Implementasikan halaman PG-041 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-002-T04 (QA & bukti): Verifikasi: Skenario valid: konfigurasi per program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-003 — Katalog
Sprint: S02 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-003 Katalog (P0). Aktor: Publik/Editor CMS; permission: m02.katalog (usulan permission); halaman: PG-002; transport: Inertia / API kandidat; route: GET /programs (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\KatalogAction; input: ID objek (bila ada), filter produk dan program; scope pengguna/tenant dari session; validasi: Validasi server: filter produk dan program; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: filter produk dan program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-003-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /programs (halaman); endpoint mutasi perlu review, permission m02.katalog (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-003-T03 (Frontend & integrasi): Implementasikan halaman PG-002 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-003-T04 (QA & bukti): Verifikasi: Skenario valid: filter produk dan program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-004 — Artikel
Sprint: S02 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-004 Artikel (P0). Aktor: Publik/Editor CMS; permission: m02.artikel (usulan permission); halaman: PG-004; transport: Inertia / API kandidat; route: GET /articles (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\ArtikelAction; input: ID objek (bila ada), publikasi terjadwal; scope pengguna/tenant dari session; validasi: Validasi server: publikasi terjadwal; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: publikasi terjadwal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-004-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /articles (halaman); endpoint mutasi perlu review, permission m02.artikel (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-004-T03 (Frontend & integrasi): Implementasikan halaman PG-004 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-004-T04 (QA & bukti): Verifikasi: Skenario valid: publikasi terjadwal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-005 — FAQ
Sprint: S02 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-005 FAQ (P0). Aktor: Publik/Editor CMS; permission: m02.faq (usulan permission); halaman: PG-046; transport: Inertia / API kandidat; route: GET /faq (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\FaqAction; input: ID objek (bila ada), kelola kategori bantuan; scope pengguna/tenant dari session; validasi: Validasi server: kelola kategori bantuan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: kelola kategori bantuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-005-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /faq (halaman); endpoint mutasi perlu review, permission m02.faq (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-005-T03 (Frontend & integrasi): Implementasikan halaman PG-046 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-005-T04 (QA & bukti): Verifikasi: Skenario valid: kelola kategori bantuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-006 — SEO
Sprint: S02 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-006 SEO (P0). Aktor: Publik/Editor CMS; permission: m02.seo (usulan permission); halaman: PG-021; transport: Inertia / API kandidat; route: GET /admin/website-and-cms (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\SeoAction; input: ID objek (bila ada), metadata sitemap canonical; scope pengguna/tenant dari session; validasi: Validasi server: metadata sitemap canonical; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: metadata sitemap canonical berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-006-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /admin/website-and-cms (halaman); endpoint mutasi perlu review, permission m02.seo (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-006-T03 (Frontend & integrasi): Implementasikan halaman PG-021 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-006-T04 (QA & bukti): Verifikasi: Skenario valid: metadata sitemap canonical berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-007 — Banner
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-007 Banner (P0). Aktor: Publik/Editor CMS; permission: m02.banner (usulan permission); halaman: PG-021; transport: Inertia / API kandidat; route: GET /admin/website-and-cms (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\BannerAction; input: ID objek (bila ada), jadwal dan target audiens; scope pengguna/tenant dari session; validasi: Validasi server: jadwal dan target audiens; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: jadwal dan target audiens berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-007-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /admin/website-and-cms (halaman); endpoint mutasi perlu review, permission m02.banner (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-007-T03 (Frontend & integrasi): Implementasikan halaman PG-021 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-007-T04 (QA & bukti): Verifikasi: Skenario valid: jadwal dan target audiens berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-008 — Testimoni
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-008 Testimoni (P0). Aktor: Publik/Editor CMS; permission: m02.testimoni (usulan permission); halaman: PG-021; transport: Inertia / API kandidat; route: GET /admin/website-and-cms (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\TestimoniAction; input: ID objek (bila ada), moderasi dan verifikasi; scope pengguna/tenant dari session; validasi: Validasi server: moderasi dan verifikasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: moderasi dan verifikasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-008-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /admin/website-and-cms (halaman); endpoint mutasi perlu review, permission m02.testimoni (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-008-T03 (Frontend & integrasi): Implementasikan halaman PG-021 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-008-T04 (QA & bukti): Verifikasi: Skenario valid: moderasi dan verifikasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-009 — Media library
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-009 Media library (P0). Aktor: Publik/Editor CMS; permission: m02.media-library (usulan permission); halaman: PG-021; transport: Inertia / API kandidat; route: GET /admin/website-and-cms (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\MediaLibraryAction; input: ID objek (bila ada), unggah aset dengan hak akses; scope pengguna/tenant dari session; validasi: Validasi server: unggah aset dengan hak akses; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: unggah aset dengan hak akses berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-009-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /admin/website-and-cms (halaman); endpoint mutasi perlu review, permission m02.media-library (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-009-T03 (Frontend & integrasi): Implementasikan halaman PG-021 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-009-T04 (QA & bukti): Verifikasi: Skenario valid: unggah aset dengan hak akses berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-010 — Pencarian
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-010 Pencarian (P0). Aktor: Publik/Editor CMS; permission: m02.pencarian (usulan permission); halaman: PG-047; transport: Inertia / API kandidat; route: GET /search (halaman); endpoint mutasi perlu review; action: App\Domain\Cms\PencarianAction; input: ID objek (bila ada), indeks konten publik; scope pengguna/tenant dari session; validasi: Validasi server: indeks konten publik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: indeks konten publik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-010-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route GET /search (halaman); endpoint mutasi perlu review, permission m02.pencarian (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-010-T03 (Frontend & integrasi): Implementasikan halaman PG-047 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-010-T04 (QA & bukti): Verifikasi: Skenario valid: indeks konten publik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-011 — Tema
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-011 Tema (P0). Aktor: Publik/Editor CMS; permission: m02.tema (usulan permission); halaman: PG-018; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Cms\TemaService; input: ID objek (bila ada), light dark dan responsif; scope pengguna/tenant dari session; validasi: Validasi server: light dark dan responsif; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: light dark dan responsif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-011-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route Tidak perlu endpoint khusus, permission m02.tema (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-011-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-011-T04 (QA & bukti): Verifikasi: Skenario valid: light dark dan responsif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M02-012 — PWA
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M02-012 PWA (P0). Aktor: Publik/Editor CMS; permission: m02.pwa (usulan permission); halaman: PG-007; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Cms\PwaService; input: ID objek (bila ada), instalasi dan fallback offline; scope pengguna/tenant dari session; validasi: Validasi server: instalasi dan fallback offline; cek format, batas, referensi aktif dan izin tindakan.; aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft.; tabel: pages, articles, media_files, banners. Acceptance: Skenario valid: instalasi dan fallback offline berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M02-012-T01 (Kontrak & data): Audit pages, articles, media_files, banners, route Tidak perlu endpoint khusus, permission m02.pwa (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M02-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Publik hanya melihat konten terbit; editor dapat menyimpan draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M02-012-T03 (Frontend & integrasi): Implementasikan halaman PG-007 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M02-012-T04 (QA & bukti): Verifikasi: Skenario valid: instalasi dan fallback offline berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-001 — Program
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M03-001 Program (P0). Aktor: Admin program; permission: m03.program (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\ProgramAction; input: ID objek (bila ada), kelola kategori seleksi; scope pengguna/tenant dari session; validasi: Validasi server: kelola kategori seleksi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: kelola kategori seleksi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-001-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.program (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-001-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-001-T04 (QA & bukti): Verifikasi: Skenario valid: kelola kategori seleksi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-002 — Periode
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007, M03-001

Kerjakan M03-002 Periode (P0). Aktor: Admin program; permission: m03.periode (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\PeriodeAction; input: ID objek (bila ada), versi aturan menurut tahun; scope pengguna/tenant dari session; validasi: Validasi server: versi aturan menurut tahun; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: versi aturan menurut tahun berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-002-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.periode (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-002-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-002-T04 (QA & bukti): Verifikasi: Skenario valid: versi aturan menurut tahun berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-003 — Subtes
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007, M03-002

Kerjakan M03-003 Subtes (P0). Aktor: Admin program; permission: m03.subtes (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\SubtesAction; input: ID objek (bila ada), konfigurasi urutan dan durasi; scope pengguna/tenant dari session; validasi: Validasi server: konfigurasi urutan dan durasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: konfigurasi urutan dan durasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-003-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.subtes (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-003-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-003-T04 (QA & bukti): Verifikasi: Skenario valid: konfigurasi urutan dan durasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-004 — Kompetensi
Sprint: S03 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M03-004 Kompetensi (P0). Aktor: Admin program; permission: m03.kompetensi (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\KompetensiAction; input: ID objek (bila ada), hierarki topik dan indikator; scope pengguna/tenant dari session; validasi: Validasi server: hierarki topik dan indikator; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: hierarki topik dan indikator berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-004-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.kompetensi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-004-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-004-T04 (QA & bukti): Verifikasi: Skenario valid: hierarki topik dan indikator berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-005 — Instansi
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M03-005 Instansi (P0). Aktor: Admin program; permission: m03.instansi (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\InstansiAction; input: ID objek (bila ada), referensi instansi dan wilayah; scope pengguna/tenant dari session; validasi: Validasi server: referensi instansi dan wilayah; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: referensi instansi dan wilayah berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-005-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.instansi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-005-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-005-T04 (QA & bukti): Verifikasi: Skenario valid: referensi instansi dan wilayah berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-006 — Skoring
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-003

Kerjakan M03-006 Skoring (P0). Aktor: Admin program; permission: m03.skoring (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\SkoringAction; input: ID objek (bila ada), aturan bobot penalti dan ambang; scope pengguna/tenant dari session; validasi: Validasi server: aturan bobot penalti dan ambang; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: aturan bobot penalti dan ambang berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-006-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.skoring (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-006-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-006-T04 (QA & bukti): Verifikasi: Skenario valid: aturan bobot penalti dan ambang berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-007 — Kisi-kisi
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-003, M03-004

Kerjakan M03-007 Kisi-kisi (P0). Aktor: Admin program; permission: m03.kisi-kisi (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\KisiKisiAction; input: ID objek (bila ada), kuota soal per kompetensi; scope pengguna/tenant dari session; validasi: Validasi server: kuota soal per kompetensi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: kuota soal per kompetensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-007-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.kisi-kisi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-007-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-007-T04 (QA & bukti): Verifikasi: Skenario valid: kuota soal per kompetensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M03-008 — Feature flag
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M03-008 Feature flag (P0). Aktor: Admin program; permission: m03.feature-flag (usulan permission); halaman: PG-022; transport: Inertia / API kandidat; route: GET /admin/master-data (halaman); endpoint mutasi perlu review; action: App\Domain\MasterData\FeatureFlagAction; input: ID objek (bila ada), aktifkan modul per segmen; scope pengguna/tenant dari session; validasi: Validasi server: aktifkan modul per segmen; cek format, batas, referensi aktif dan izin tindakan.; aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa.; tabel: programs, periods, competencies, institutions, formations. Acceptance: Skenario valid: aktifkan modul per segmen berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M03-008-T01 (Kontrak & data): Audit programs, periods, competencies, institutions, formations, route GET /admin/master-data (halaman); endpoint mutasi perlu review, permission m03.feature-flag (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M03-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Aturan periode yang telah dipakai ujian tidak boleh ditimpa. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M03-008-T03 (Frontend & integrasi): Implementasikan halaman PG-022 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M03-008-T04 (QA & bukti): Verifikasi: Skenario valid: aktifkan modul per segmen berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-001 — Editor soal
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004

Kerjakan M04-001 Editor soal (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.editor-soal (usulan permission); halaman: PG-088; transport: Inertia / API kandidat; route: GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\EditorSoalAction; input: ID objek (bila ada), teks rumus media dan opsi; scope pengguna/tenant dari session; validasi: Validasi server: teks rumus media dan opsi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: teks rumus media dan opsi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-001-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review, permission m04.editor-soal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-001-T03 (Frontend & integrasi): Implementasikan halaman PG-088 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-001-T04 (QA & bukti): Verifikasi: Skenario valid: teks rumus media dan opsi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-002 — Tipe soal
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-002 Tipe soal (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.tipe-soal (usulan permission); halaman: PG-088; transport: Inertia / API kandidat; route: GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\TipeSoalAction; input: ID objek (bila ada), PG kompleks esai menjodohkan dan situasional; scope pengguna/tenant dari session; validasi: Validasi server: PG kompleks esai menjodohkan dan situasional; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: PG kompleks esai menjodohkan dan situasional berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-002-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review, permission m04.tipe-soal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-002-T03 (Frontend & integrasi): Implementasikan halaman PG-088 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-002-T04 (QA & bukti): Verifikasi: Skenario valid: PG kompleks esai menjodohkan dan situasional berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-003 — Metadata
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-003 Metadata (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.metadata (usulan permission); halaman: PG-088; transport: Inertia / API kandidat; route: GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\MetadataAction; input: ID objek (bila ada), topik level kognitif sumber lisensi; scope pengguna/tenant dari session; validasi: Validasi server: topik level kognitif sumber lisensi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: topik level kognitif sumber lisensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-003-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review, permission m04.metadata (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-003-T03 (Frontend & integrasi): Implementasikan halaman PG-088 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-003-T04 (QA & bukti): Verifikasi: Skenario valid: topik level kognitif sumber lisensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-004 — Import Excel
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-004 Import Excel (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.import-excel (usulan permission); halaman: PG-089; transport: HTTP; route: POST /api/v1/admin/questions/import; action: App\Domain\QuestionBank\ImportQuestions; input: file, template_version, import_batch_id; validasi: Preview per baris; cek tipe, opsi, kunci, lisensi; commit batch valid setelah konfirmasi; rollback saat gagal.; aturan: Preview per baris; cek tipe, opsi, kunci, lisensi; commit batch valid setelah konfirmasi; rollback saat gagal.; tabel: question_imports, questions, question_versions. Acceptance: File berisi baris invalid dan duplikat menampilkan nomor baris; tidak terjadi publikasi parsial.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-004-T01 (Kontrak & data): Audit question_imports, questions, question_versions, route POST /api/v1/admin/questions/import, permission m04.import-excel (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Preview per baris; cek tipe, opsi, kunci, lisensi; commit batch valid setelah konfirmasi; rollback saat gagal. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-004-T03 (Frontend & integrasi): Implementasikan halaman PG-089 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-004-T04 (QA & bukti): Verifikasi: File berisi baris invalid dan duplikat menampilkan nomor baris; tidak terjadi publikasi parsial. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-005 — Import Word
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-005 Import Word (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.import-word (usulan permission); halaman: PG-089; transport: Inertia / API kandidat; route: GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\ImportWordAction; input: ID objek (bila ada), parsing terstruktur; scope pengguna/tenant dari session; validasi: Validasi server: parsing terstruktur; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: parsing terstruktur berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-005-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review, permission m04.import-word (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-005-T03 (Frontend & integrasi): Implementasikan halaman PG-089 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-005-T04 (QA & bukti): Verifikasi: Skenario valid: parsing terstruktur berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-006 — Duplikasi
Sprint: S04 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-006 Duplikasi (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.duplikasi (usulan permission); halaman: PG-089; transport: Inertia / API kandidat; route: GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\DuplikasiAction; input: ID objek (bila ada), deteksi soal identik; scope pengguna/tenant dari session; validasi: Validasi server: deteksi soal identik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: deteksi soal identik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-006-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review, permission m04.duplikasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-006-T03 (Frontend & integrasi): Implementasikan halaman PG-089 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-006-T04 (QA & bukti): Verifikasi: Skenario valid: deteksi soal identik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-007 — Workflow
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-007 Workflow (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.workflow (usulan permission); halaman: PG-090; transport: HTTP; route: POST /api/v1/admin/question-versions/{id}/review; action: App\Domain\QuestionBank\ReviewQuestion; input: question_version_id, decision, review_note; validasi: Draft→review→approved→published; reviewer berbeda dari author; penolakan kembali ke draft.; aturan: Draft→review→approved→published; reviewer berbeda dari author; penolakan kembali ke draft.; tabel: question_versions, question_reviews. Acceptance: Author tidak dapat approve sendiri; soal ditolak tidak muncul pada pemilihan paket.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-007-T01 (Kontrak & data): Audit question_versions, question_reviews, route POST /api/v1/admin/question-versions/{id}/review, permission m04.workflow (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Draft→review→approved→published; reviewer berbeda dari author; penolakan kembali ke draft. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-007-T03 (Frontend & integrasi): Implementasikan halaman PG-090 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-007-T04 (QA & bukti): Verifikasi: Author tidak dapat approve sendiri; soal ditolak tidak muncul pada pemilihan paket. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-008 — Versi soal
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001, M04-002, M04-003, M04-007

Kerjakan M04-008 Versi soal (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.versi-soal (usulan permission); halaman: PG-023; transport: Inertia / API kandidat; route: GET /admin/bank-soal (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\VersiSoalAction; input: ID objek (bila ada), snapshot tidak berubah pada ujian; scope pengguna/tenant dari session; validasi: Validasi server: snapshot tidak berubah pada ujian; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: snapshot tidak berubah pada ujian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-008-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal (halaman); endpoint mutasi perlu review, permission m04.versi-soal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-008-T03 (Frontend & integrasi): Implementasikan halaman PG-023 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-008-T04 (QA & bukti): Verifikasi: Skenario valid: snapshot tidak berubah pada ujian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-009 — Pembahasan
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-009 Pembahasan (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.pembahasan (usulan permission); halaman: PG-088; transport: Inertia / API kandidat; route: GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\PembahasanAction; input: ID objek (bila ada), teks video dan strategi alternatif; scope pengguna/tenant dari session; validasi: Validasi server: teks video dan strategi alternatif; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: teks video dan strategi alternatif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-009-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review, permission m04.pembahasan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-009-T03 (Frontend & integrasi): Implementasikan halaman PG-088 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-009-T04 (QA & bukti): Verifikasi: Skenario valid: teks video dan strategi alternatif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-010 — Bulk edit
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-010 Bulk edit (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.bulk-edit (usulan permission); halaman: PG-023; transport: Inertia / API kandidat; route: GET /admin/bank-soal (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\BulkEditAction; input: ID objek (bila ada), ubah metadata massal; scope pengguna/tenant dari session; validasi: Validasi server: ubah metadata massal; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: ubah metadata massal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-010-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal (halaman); endpoint mutasi perlu review, permission m04.bulk-edit (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-010-T03 (Frontend & integrasi): Implementasikan halaman PG-023 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-010-T04 (QA & bukti): Verifikasi: Skenario valid: ubah metadata massal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-011 — Preview
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-011 Preview (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.preview (usulan permission); halaman: PG-088; transport: Inertia / API kandidat; route: GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\PreviewAction; input: ID objek (bila ada), simulasi tampilan peserta; scope pengguna/tenant dari session; validasi: Validasi server: simulasi tampilan peserta; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: simulasi tampilan peserta berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-011-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal/create (halaman); endpoint mutasi perlu review, permission m04.preview (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-011-T03 (Frontend & integrasi): Implementasikan halaman PG-088 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-011-T04 (QA & bukti): Verifikasi: Skenario valid: simulasi tampilan peserta berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-012 — Blueprint
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M03-007, M04-001, M04-008

Kerjakan M04-012 Blueprint (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.blueprint (usulan permission); halaman: PG-091; transport: Inertia / API kandidat; route: GET /admin/cat-engine/builder (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\BlueprintAction; input: ID objek (bila ada), komposisi paket sesuai kuota; scope pengguna/tenant dari session; validasi: Validasi server: komposisi paket sesuai kuota; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: komposisi paket sesuai kuota berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-012-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/cat-engine/builder (halaman); endpoint mutasi perlu review, permission m04.blueprint (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-012-T03 (Frontend & integrasi): Implementasikan halaman PG-091 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-012-T04 (QA & bukti): Verifikasi: Skenario valid: komposisi paket sesuai kuota berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-013 — Exposure
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-013 Exposure (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.exposure (usulan permission); halaman: PG-023; transport: Inertia / API kandidat; route: GET /admin/bank-soal (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\ExposureAction; input: ID objek (bila ada), batasi pengulangan soal; scope pengguna/tenant dari session; validasi: Validasi server: batasi pengulangan soal; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: batasi pengulangan soal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-013-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal (halaman); endpoint mutasi perlu review, permission m04.exposure (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-013-T03 (Frontend & integrasi): Implementasikan halaman PG-023 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-013-T04 (QA & bukti): Verifikasi: Skenario valid: batasi pengulangan soal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-014 — Retirement
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-014 Retirement (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.retirement (usulan permission); halaman: PG-023; transport: Inertia / API kandidat; route: GET /admin/bank-soal (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\RetirementAction; input: ID objek (bila ada), nonaktifkan tanpa menghapus riwayat; scope pengguna/tenant dari session; validasi: Validasi server: nonaktifkan tanpa menghapus riwayat; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: nonaktifkan tanpa menghapus riwayat berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-014-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal (halaman); endpoint mutasi perlu review, permission m04.retirement (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-014-T03 (Frontend & integrasi): Implementasikan halaman PG-023 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-014-T04 (QA & bukti): Verifikasi: Skenario valid: nonaktifkan tanpa menghapus riwayat berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-015 — Analisis butir
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-015 Analisis butir (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.analisis-butir (usulan permission); halaman: PG-023; transport: Inertia / API kandidat; route: GET /admin/bank-soal (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\AnalisisButirAction; input: ID objek (bila ada), akurasi daya pembeda pengecoh; scope pengguna/tenant dari session; validasi: Validasi server: akurasi daya pembeda pengecoh; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: akurasi daya pembeda pengecoh berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-015-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal (halaman); endpoint mutasi perlu review, permission m04.analisis-butir (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-015-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-015-T03 (Frontend & integrasi): Implementasikan halaman PG-023 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-015-T04 (QA & bukti): Verifikasi: Skenario valid: akurasi daya pembeda pengecoh berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-016 — Laporan soal
Sprint: S05 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-016 Laporan soal (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.laporan-soal (usulan permission); halaman: PG-052; transport: Inertia / API kandidat; route: GET /app/results/{id}/review (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\LaporanSoalAction; input: ID objek (bila ada), peserta melaporkan kesalahan; scope pengguna/tenant dari session; validasi: Validasi server: peserta melaporkan kesalahan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: peserta melaporkan kesalahan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-016-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /app/results/{id}/review (halaman); endpoint mutasi perlu review, permission m04.laporan-soal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-016-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-016-T03 (Frontend & integrasi): Implementasikan halaman PG-052 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-016-T04 (QA & bukti): Verifikasi: Skenario valid: peserta melaporkan kesalahan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M04-017 — Lisensi
Sprint: S06 | Prioritas: P0 | Dependensi: M01-007, M03-001, M03-004, M04-001

Kerjakan M04-017 Lisensi (P0). Aktor: Author/Reviewer/Admin soal; permission: m04.lisensi (usulan permission); halaman: PG-023; transport: Inertia / API kandidat; route: GET /admin/bank-soal (halaman); endpoint mutasi perlu review; action: App\Domain\QuestionBank\LisensiAction; input: ID objek (bila ada), catat hak penggunaan konten; scope pengguna/tenant dari session; validasi: Validasi server: catat hak penggunaan konten; cek format, batas, referensi aktif dan izin tindakan.; aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable.; tabel: questions, question_versions, options, question_reviews, question_tags, question_media, question_imports. Acceptance: Skenario valid: catat hak penggunaan konten berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M04-017-T01 (Kontrak & data): Audit questions, question_versions, options, question_reviews, question_tags, question_media, question_imports, route GET /admin/bank-soal (halaman); endpoint mutasi perlu review, permission m04.lisensi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M04-017-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Soal terbit wajib melalui review; versi yang dipakai ujian immutable. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M04-017-T03 (Frontend & integrasi): Implementasikan halaman PG-023 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M04-017-T04 (QA & bukti): Verifikasi: Skenario valid: catat hak penggunaan konten berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-008 — CI CD
Sprint: S06 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-008 CI CD (P0). Aktor: Admin keamanan/DevOps; permission: m21.ci-cd (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\CiCdService; input: ID objek (bila ada), lint test scan dan deploy; scope pengguna/tenant dari session; validasi: Validasi server: lint test scan dan deploy; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: lint test scan dan deploy berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-008-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.ci-cd (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-008-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-008-T04 (QA & bukti): Verifikasi: Skenario valid: lint test scan dan deploy berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-014 — Accessibility
Sprint: S06 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-014 Accessibility (P0). Aktor: Admin keamanan/DevOps; permission: m21.accessibility (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\AccessibilityService; input: ID objek (bila ada), keyboard fokus kontras; scope pengguna/tenant dari session; validasi: Validasi server: keyboard fokus kontras; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: keyboard fokus kontras berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-014-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.accessibility (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-014-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-014-T04 (QA & bukti): Verifikasi: Skenario valid: keyboard fokus kontras berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-018 — Webhook security
Sprint: S06 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-018 Webhook security (P0). Aktor: Admin keamanan/DevOps; permission: m21.webhook-security (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\WebhookSecurityService; input: ID objek (bila ada), signature replay protection; scope pengguna/tenant dari session; validasi: Validasi server: signature replay protection; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: signature replay protection berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-018-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.webhook-security (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-018-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-018-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-018-T04 (QA & bukti): Verifikasi: Skenario valid: signature replay protection berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-019 — Dependency scan
Sprint: S06 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-019 Dependency scan (P0). Aktor: Admin keamanan/DevOps; permission: m21.dependency-scan (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\DependencyScanService; input: ID objek (bila ada), patch kerentanan; scope pengguna/tenant dari session; validasi: Validasi server: patch kerentanan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: patch kerentanan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-019-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.dependency-scan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-019-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-019-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-019-T04 (QA & bukti): Verifikasi: Skenario valid: patch kerentanan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-001 — Paket ujian
Sprint: S07 | Prioritas: P0 | Dependensi: M03-006, M04-008, M04-012

Kerjakan M05-001 Paket ujian (P0). Aktor: Peserta/Admin ujian; permission: m05.paket-ujian (usulan permission); halaman: PG-091; transport: Inertia / API kandidat; route: GET /admin/cat-engine/builder (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\PaketUjianAction; input: ID objek (bila ada), pilih soal terbit dan snapshot aturan; scope pengguna/tenant dari session; validasi: Validasi server: pilih soal terbit dan snapshot aturan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: pilih soal terbit dan snapshot aturan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-001-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /admin/cat-engine/builder (halaman); endpoint mutasi perlu review, permission m05.paket-ujian (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-001-T03 (Frontend & integrasi): Implementasikan halaman PG-091 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-001-T04 (QA & bukti): Verifikasi: Skenario valid: pilih soal terbit dan snapshot aturan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-002 — Jadwal sesi
Sprint: S07 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001

Kerjakan M05-002 Jadwal sesi (P0). Aktor: Peserta/Admin ujian; permission: m05.jadwal-sesi (usulan permission); halaman: PG-092; transport: Inertia / API kandidat; route: GET /admin/cat-engine/sessions (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\JadwalSesiAction; input: ID objek (bila ada), window waktu dan kuota; scope pengguna/tenant dari session; validasi: Validasi server: window waktu dan kuota; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: window waktu dan kuota berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-002-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /admin/cat-engine/sessions (halaman); endpoint mutasi perlu review, permission m05.jadwal-sesi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-002-T03 (Frontend & integrasi): Implementasikan halaman PG-092 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-002-T04 (QA & bukti): Verifikasi: Skenario valid: window waktu dan kuota berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-009 — Randomisasi
Sprint: S07 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-002

Kerjakan M05-009 Randomisasi (P0). Aktor: Peserta/Admin ujian; permission: m05.randomisasi (usulan permission); halaman: PG-009; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Exam\RandomisasiService; input: ID objek (bila ada), seed stabil per attempt; scope pengguna/tenant dari session; validasi: Validasi server: seed stabil per attempt; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: seed stabil per attempt berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-009-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route Tidak perlu endpoint khusus, permission m05.randomisasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-009-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-009-T04 (QA & bukti): Verifikasi: Skenario valid: seed stabil per attempt berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-016 — Batas attempt
Sprint: S07 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-002

Kerjakan M05-016 Batas attempt (P0). Aktor: Peserta/Admin ujian; permission: m05.batas-attempt (usulan permission); halaman: PG-050; transport: HTTP; route: POST /api/v1/exam-sessions/{id}/attempts; action: App\Domain\Exam\StartAttempt; input: ID objek (bila ada), validasi sebelum mulai; scope pengguna/tenant dari session; validasi: Validasi server: validasi sebelum mulai; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exam_registrations, attempts, attempt_items, exam_versions, exam_items. Acceptance: Skenario valid: validasi sebelum mulai berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-016-T01 (Kontrak & data): Audit exam_registrations, attempts, attempt_items, exam_versions, exam_items, route POST /api/v1/exam-sessions/{id}/attempts, permission m05.batas-attempt (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-016-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-016-T03 (Frontend & integrasi): Implementasikan halaman PG-050 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-016-T04 (QA & bukti): Verifikasi: Skenario valid: validasi sebelum mulai berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-017 — Akomodasi
Sprint: S07 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001

Kerjakan M05-017 Akomodasi (P0). Aktor: Peserta/Admin ujian; permission: m05.akomodasi (usulan permission); halaman: PG-050; transport: Inertia / API kandidat; route: GET /app/tryouts/{id}/ready (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\AkomodasiAction; input: ID objek (bila ada), durasi tambahan dengan persetujuan; scope pengguna/tenant dari session; validasi: Validasi server: durasi tambahan dengan persetujuan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: durasi tambahan dengan persetujuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-017-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /app/tryouts/{id}/ready (halaman); endpoint mutasi perlu review, permission m05.akomodasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-017-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-017-T03 (Frontend & integrasi): Implementasikan halaman PG-050 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-017-T04 (QA & bukti): Verifikasi: Skenario valid: durasi tambahan dengan persetujuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-018 — Audit ujian
Sprint: S07 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001

Kerjakan M05-018 Audit ujian (P0). Aktor: Peserta/Admin ujian; permission: m05.audit-ujian (usulan permission); halaman: PG-092; transport: Inertia / API kandidat; route: GET /admin/cat-engine/sessions (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\AuditUjianAction; input: ID objek (bila ada), catat perubahan dan anomali; scope pengguna/tenant dari session; validasi: Validasi server: catat perubahan dan anomali; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: catat perubahan dan anomali berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-018-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /admin/cat-engine/sessions (halaman); endpoint mutasi perlu review, permission m05.audit-ujian (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-018-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-018-T03 (Frontend & integrasi): Implementasikan halaman PG-092 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-018-T04 (QA & bukti): Verifikasi: Skenario valid: catat perubahan dan anomali berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-020 — Scratchpad
Sprint: S07 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001

Kerjakan M05-020 Scratchpad (P0). Aktor: Peserta/Admin ujian; permission: m05.scratchpad (usulan permission); halaman: PG-009; transport: Inertia / API kandidat; route: GET /app/exam/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\ScratchpadAction; input: ID objek (bila ada), aktifkan sesuai aturan; scope pengguna/tenant dari session; validasi: Validasi server: aktifkan sesuai aturan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: aktifkan sesuai aturan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-020-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /app/exam/{id} (halaman); endpoint mutasi perlu review, permission m05.scratchpad (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-020-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-020-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-020-T04 (QA & bukti): Verifikasi: Skenario valid: aktifkan sesuai aturan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M06-001 — Ringkasan
Sprint: S07 | Prioritas: P0 | Dependensi: M01-002

Kerjakan M06-001 Ringkasan (P0). Aktor: Peserta; permission: m06.ringkasan (usulan permission); halaman: PG-007; transport: Inertia / API kandidat; route: GET /app (halaman); endpoint mutasi perlu review; action: App\Domain\Dashboard\RingkasanAction; input: ID objek (bila ada), target dan paket aktif; scope pengguna/tenant dari session; validasi: Validasi server: target dan paket aktif; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis.; tabel: user_targets, bookmarks. Acceptance: Skenario valid: target dan paket aktif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M06-001-T01 (Kontrak & data): Audit user_targets, bookmarks, route GET /app (halaman); endpoint mutasi perlu review, permission m06.ringkasan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M06-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M06-001-T03 (Frontend & integrasi): Implementasikan halaman PG-007 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M06-001-T04 (QA & bukti): Verifikasi: Skenario valid: target dan paket aktif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M06-004 — Bookmark
Sprint: S07 | Prioritas: P0 | Dependensi: M01-002

Kerjakan M06-004 Bookmark (P0). Aktor: Peserta; permission: m06.bookmark (usulan permission); halaman: PG-011; transport: Inertia / API kandidat; route: GET /app/courses (halaman); endpoint mutasi perlu review; action: App\Domain\Dashboard\BookmarkAction; input: ID objek (bila ada), simpan soal dan materi; scope pengguna/tenant dari session; validasi: Validasi server: simpan soal dan materi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis.; tabel: user_targets, bookmarks. Acceptance: Skenario valid: simpan soal dan materi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M06-004-T01 (Kontrak & data): Audit user_targets, bookmarks, route GET /app/courses (halaman); endpoint mutasi perlu review, permission m06.bookmark (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M06-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M06-004-T03 (Frontend & integrasi): Implementasikan halaman PG-011 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M06-004-T04 (QA & bukti): Verifikasi: Skenario valid: simpan soal dan materi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M06-005 — Agenda
Sprint: S07 | Prioritas: P0 | Dependensi: M01-002

Kerjakan M06-005 Agenda (P0). Aktor: Peserta; permission: m06.agenda (usulan permission); halaman: PG-013; transport: Inertia / API kandidat; route: GET /app/planner (halaman); endpoint mutasi perlu review; action: App\Domain\Dashboard\AgendaAction; input: ID objek (bila ada), jadwal ujian dan kelas; scope pengguna/tenant dari session; validasi: Validasi server: jadwal ujian dan kelas; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis.; tabel: user_targets, bookmarks. Acceptance: Skenario valid: jadwal ujian dan kelas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M06-005-T01 (Kontrak & data): Audit user_targets, bookmarks, route GET /app/planner (halaman); endpoint mutasi perlu review, permission m06.agenda (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M06-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M06-005-T03 (Frontend & integrasi): Implementasikan halaman PG-013 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M06-005-T04 (QA & bukti): Verifikasi: Skenario valid: jadwal ujian dan kelas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M06-007 — Notifikasi
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002

Kerjakan M06-007 Notifikasi (P0). Aktor: Peserta; permission: m06.notifikasi (usulan permission); halaman: PG-058; transport: Inertia / API kandidat; route: GET /app/notifications (halaman); endpoint mutasi perlu review; action: App\Domain\Dashboard\NotifikasiAction; input: ID objek (bila ada), inbox status terbaca; scope pengguna/tenant dari session; validasi: Validasi server: inbox status terbaca; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis.; tabel: user_targets, bookmarks. Acceptance: Skenario valid: inbox status terbaca berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M06-007-T01 (Kontrak & data): Audit user_targets, bookmarks, route GET /app/notifications (halaman); endpoint mutasi perlu review, permission m06.notifikasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M06-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M06-007-T03 (Frontend & integrasi): Implementasikan halaman PG-058 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M06-007-T04 (QA & bukti): Verifikasi: Skenario valid: inbox status terbaca berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-001 — Produk
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007

Kerjakan M07-001 Produk (P0). Aktor: Peserta/Finance; permission: m07.produk (usulan permission); halaman: PG-026; transport: Inertia / API kandidat; route: GET /admin/commerce (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\ProdukAction; input: ID objek (bila ada), konfigurasi SKU dan harga; scope pengguna/tenant dari session; validasi: Validasi server: konfigurasi SKU dan harga; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: konfigurasi SKU dan harga berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-001-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /admin/commerce (halaman); endpoint mutasi perlu review, permission m07.produk (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-001-T03 (Frontend & integrasi): Implementasikan halaman PG-026 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-001-T04 (QA & bukti): Verifikasi: Skenario valid: konfigurasi SKU dan harga berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-002 — Paket
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001

Kerjakan M07-002 Paket (P0). Aktor: Peserta/Finance; permission: m07.paket (usulan permission); halaman: PG-003; transport: Inertia / API kandidat; route: GET /pricing (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\PaketAction; input: ID objek (bila ada), bundling dan entitlement; scope pengguna/tenant dari session; validasi: Validasi server: bundling dan entitlement; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: bundling dan entitlement berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-002-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /pricing (halaman); endpoint mutasi perlu review, permission m07.paket (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-002-T03 (Frontend & integrasi): Implementasikan halaman PG-003 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-002-T04 (QA & bukti): Verifikasi: Skenario valid: bundling dan entitlement berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-003 — Checkout
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-002

Kerjakan M07-003 Checkout (P0). Aktor: Peserta/Finance; permission: m07.checkout (usulan permission); halaman: PG-065; transport: HTTP; route: POST /api/v1/orders; action: App\Domain\Commerce\Checkout; input: ID objek (bila ada), ringkasan biaya dan persetujuan; scope pengguna/tenant dari session; validasi: Validasi server: ringkasan biaya dan persetujuan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, vouchers, voucher_redemptions. Acceptance: Skenario valid: ringkasan biaya dan persetujuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-003-T01 (Kontrak & data): Audit products, orders, order_items, vouchers, voucher_redemptions, route POST /api/v1/orders, permission m07.checkout (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-003-T03 (Frontend & integrasi): Implementasikan halaman PG-065 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-003-T04 (QA & bukti): Verifikasi: Skenario valid: ringkasan biaya dan persetujuan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-004 — Gateway
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-003

Kerjakan M07-004 Gateway (P0). Aktor: Peserta/Finance; permission: m07.gateway (usulan permission); halaman: PG-065; transport: HTTP; route: POST /api/v1/orders/{id}/payments; action: App\Domain\Commerce\InitiatePayment; input: ID objek (bila ada), QRIS VA dan metode penyedia; scope pengguna/tenant dari session; validasi: Validasi server: QRIS VA dan metode penyedia; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: orders, payments. Acceptance: Skenario valid: QRIS VA dan metode penyedia berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-004-T01 (Kontrak & data): Audit orders, payments, route POST /api/v1/orders/{id}/payments, permission m07.gateway (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-004-T03 (Frontend & integrasi): Implementasikan halaman PG-065 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-004-T04 (QA & bukti): Verifikasi: Skenario valid: QRIS VA dan metode penyedia berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-005 — Webhook
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-004, M21-018

Kerjakan M07-005 Webhook (P0). Aktor: Peserta/Finance; permission: m07.webhook (usulan permission); halaman: PG-093; transport: HTTP; route: POST /api/v1/webhooks/payment; action: App\Domain\Commerce\ReceivePaymentEvent; input: provider_event_id, order_ref, amount, signature; validasi: Verifikasi signature dari raw body sesuai provider; cek nominal dan mata uang; unique event_id; grant hanya setelah status sah.; aturan: Verifikasi signature dari raw body sesuai provider; cek nominal dan mata uang; unique event_id; grant hanya setelah status sah.; tabel: payment_events, payments, orders, entitlements, ledger_transactions, ledger_entries. Acceptance: Signature salah ditolak; callback duplikat atau nominal berbeda tidak menambah entitlement.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-005-T01 (Kontrak & data): Audit payment_events, payments, orders, entitlements, ledger_transactions, ledger_entries, route POST /api/v1/webhooks/payment, permission m07.webhook (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi signature dari raw body sesuai provider; cek nominal dan mata uang; unique event_id; grant hanya setelah status sah. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-005-T03 (Frontend & integrasi): Implementasikan halaman PG-093 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-005-T04 (QA & bukti): Verifikasi: Signature salah ditolak; callback duplikat atau nominal berbeda tidak menambah entitlement. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-006 — Invoice
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-005

Kerjakan M07-006 Invoice (P0). Aktor: Peserta/Finance; permission: m07.invoice (usulan permission); halaman: PG-066; transport: Inertia / API kandidat; route: GET /app/orders/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\InvoiceAction; input: ID objek (bila ada), nomor unik dan status; scope pengguna/tenant dari session; validasi: Validasi server: nomor unik dan status; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: nomor unik dan status berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-006-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /app/orders/{id} (halaman); endpoint mutasi perlu review, permission m07.invoice (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-006-T03 (Frontend & integrasi): Implementasikan halaman PG-066 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-006-T04 (QA & bukti): Verifikasi: Skenario valid: nomor unik dan status berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-007 — Voucher
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001

Kerjakan M07-007 Voucher (P0). Aktor: Peserta/Finance; permission: m07.voucher (usulan permission); halaman: PG-065; transport: Inertia / API kandidat; route: GET /app/checkout (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\VoucherAction; input: ID objek (bila ada), kuota masa berlaku dan batas pakai; scope pengguna/tenant dari session; validasi: Validasi server: kuota masa berlaku dan batas pakai; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: kuota masa berlaku dan batas pakai berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-007-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /app/checkout (halaman); endpoint mutasi perlu review, permission m07.voucher (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-007-T03 (Frontend & integrasi): Implementasikan halaman PG-065 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-007-T04 (QA & bukti): Verifikasi: Skenario valid: kuota masa berlaku dan batas pakai berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-009 — Refund
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-005

Kerjakan M07-009 Refund (P0). Aktor: Peserta/Finance; permission: m07.refund (usulan permission); halaman: PG-094; transport: HTTP; route: POST /api/v1/admin/orders/{id}/refunds; action: App\Domain\Commerce\RequestRefund; input: ID objek (bila ada), approval dan rekonsiliasi; scope pengguna/tenant dari session; validasi: Validasi server: approval dan rekonsiliasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: payments, refunds, orders, entitlements. Acceptance: Skenario valid: approval dan rekonsiliasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-009-T01 (Kontrak & data): Audit payments, refunds, orders, entitlements, route POST /api/v1/admin/orders/{id}/refunds, permission m07.refund (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-009-T03 (Frontend & integrasi): Implementasikan halaman PG-094 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-009-T04 (QA & bukti): Verifikasi: Skenario valid: approval dan rekonsiliasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-010 — Order history
Sprint: S08 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001

Kerjakan M07-010 Order history (P0). Aktor: Peserta/Finance; permission: m07.order-history (usulan permission); halaman: PG-017; transport: Inertia / API kandidat; route: GET /app/orders (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\OrderHistoryAction; input: ID objek (bila ada), riwayat transaksi; scope pengguna/tenant dari session; validasi: Validasi server: riwayat transaksi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: riwayat transaksi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-010-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /app/orders (halaman); endpoint mutasi perlu review, permission m07.order-history (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-010-T03 (Frontend & integrasi): Implementasikan halaman PG-017 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-010-T04 (QA & bukti): Verifikasi: Skenario valid: riwayat transaksi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-011 — Entitlement
Sprint: S09 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-005

Kerjakan M07-011 Entitlement (P0). Aktor: Peserta/Finance; permission: m07.entitlement (usulan permission); halaman: PG-067; transport: HTTP; route: GET /api/v1/me/entitlements; action: App\Domain\Commerce\ListEntitlements; input: ID objek (bila ada), grant setelah pembayaran sah; scope pengguna/tenant dari session; validasi: Validasi server: grant setelah pembayaran sah; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: entitlements, subscriptions. Acceptance: Skenario valid: grant setelah pembayaran sah berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-011-T01 (Kontrak & data): Audit entitlements, subscriptions, route GET /api/v1/me/entitlements, permission m07.entitlement (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-011-T03 (Frontend & integrasi): Implementasikan halaman PG-067 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-011-T04 (QA & bukti): Verifikasi: Skenario valid: grant setelah pembayaran sah berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-003 — Registrasi event
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-002, M07-011

Kerjakan M05-003 Registrasi event (P0). Aktor: Peserta/Admin ujian; permission: m05.registrasi-event (usulan permission); halaman: PG-049; transport: HTTP; route: POST /api/v1/exam-sessions/{id}/registrations; action: App\Domain\Exam\RegisterExam; input: ID objek (bila ada), cek entitlement dan kapasitas; scope pengguna/tenant dari session; validasi: Validasi server: cek entitlement dan kapasitas; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exam_sessions, exam_registrations, entitlements. Acceptance: Skenario valid: cek entitlement dan kapasitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-003-T01 (Kontrak & data): Audit exam_sessions, exam_registrations, entitlements, route POST /api/v1/exam-sessions/{id}/registrations, permission m05.registrasi-event (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-003-T03 (Frontend & integrasi): Implementasikan halaman PG-049 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-003-T04 (QA & bukti): Verifikasi: Skenario valid: cek entitlement dan kapasitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-004 — Timer server
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-003, M05-009, M05-016

Kerjakan M05-004 Timer server (P0). Aktor: Peserta/Admin ujian; permission: m05.timer-server (usulan permission); halaman: PG-009; transport: HTTP; route: GET /api/v1/attempts/{id}/clock; action: App\Domain\Exam\GetExamClock; input: attempt_id, deadline_at (read-only), server_now; validasi: Server menghitung deadline dari waktu mulai + durasi snapshot; refresh tidak memperpanjang waktu.; aturan: Server menghitung deadline dari waktu mulai + durasi snapshot; refresh tidak memperpanjang waktu.; tabel: attempts. Acceptance: Ubah jam perangkat, refresh, putus jaringan; deadline tetap sama dan jawaban setelah batas ditolak.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-004-T01 (Kontrak & data): Audit attempts, route GET /api/v1/attempts/{id}/clock, permission m05.timer-server (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menghitung deadline dari waktu mulai + durasi snapshot; refresh tidak memperpanjang waktu. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-004-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-004-T04 (QA & bukti): Verifikasi: Ubah jam perangkat, refresh, putus jaringan; deadline tetap sama dan jawaban setelah batas ditolak. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-005 — Navigasi
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-004

Kerjakan M05-005 Navigasi (P0). Aktor: Peserta/Admin ujian; permission: m05.navigasi (usulan permission); halaman: PG-009; transport: HTTP; route: GET /api/v1/attempts/{id}/items/{item}; action: App\Domain\Exam\GetAttemptItem; input: ID objek (bila ada), mode bebas atau terkunci; scope pengguna/tenant dari session; validasi: Validasi server: mode bebas atau terkunci; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: attempts, attempt_items, question_versions, options. Acceptance: Skenario valid: mode bebas atau terkunci berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-005-T01 (Kontrak & data): Audit attempts, attempt_items, question_versions, options, route GET /api/v1/attempts/{id}/items/{item}, permission m05.navigasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-005-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-005-T04 (QA & bukti): Verifikasi: Skenario valid: mode bebas atau terkunci berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-006 — Autosave
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-004, M05-005

Kerjakan M05-006 Autosave (P0). Aktor: Peserta/Admin ujian; permission: m05.autosave (usulan permission); halaman: PG-009; transport: HTTP; route: PUT /api/v1/attempts/{id}/answers/{question}; action: App\Domain\Exam\SaveAnswer; input: attempt_id, question_id, answer, client_seq, idempotency_key; validasi: Validasi soal milik snapshot; update dengan urutan monotonik dalam transaksi; respons berisi versi tersimpan.; aturan: Validasi soal milik snapshot; update dengan urutan monotonik dalam transaksi; respons berisi versi tersimpan.; tabel: attempts, attempt_items, answers, answer_requests. Acceptance: Kirim ulang key yang sama dan request lama setelah request baru; tidak ada duplikasi atau overwrite jawaban baru.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-006-T01 (Kontrak & data): Audit attempts, attempt_items, answers, answer_requests, route PUT /api/v1/attempts/{id}/answers/{question}, permission m05.autosave (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Validasi soal milik snapshot; update dengan urutan monotonik dalam transaksi; respons berisi versi tersimpan. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-006-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-006-T04 (QA & bukti): Verifikasi: Kirim ulang key yang sama dan request lama setelah request baru; tidak ada duplikasi atau overwrite jawaban baru. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-007 — Resume
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-006

Kerjakan M05-007 Resume (P0). Aktor: Peserta/Admin ujian; permission: m05.resume (usulan permission); halaman: PG-009; transport: HTTP; route: GET /api/v1/attempts/{id}; action: App\Domain\Exam\ResumeAttempt; input: attempt_id, last_ack_seq; validasi: Ambil snapshot jawaban server dan sisa waktu; jangan menambah durasi; sinkronkan draft lokal yang masih valid.; aturan: Ambil snapshot jawaban server dan sisa waktu; jangan menambah durasi; sinkronkan draft lokal yang masih valid.; tabel: attempts, attempt_items, answers. Acceptance: Matikan jaringan, sambungkan kembali; jawaban terkonfirmasi tetap utuh dan timer tidak reset.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-007-T01 (Kontrak & data): Audit attempts, attempt_items, answers, route GET /api/v1/attempts/{id}, permission m05.resume (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ambil snapshot jawaban server dan sisa waktu; jangan menambah durasi; sinkronkan draft lokal yang masih valid. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-007-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-007-T04 (QA & bukti): Verifikasi: Matikan jaringan, sambungkan kembali; jawaban terkonfirmasi tetap utuh dan timer tidak reset. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-008 — Ragu-ragu
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-006

Kerjakan M05-008 Ragu-ragu (P0). Aktor: Peserta/Admin ujian; permission: m05.ragu-ragu (usulan permission); halaman: PG-009; transport: HTTP bersama; route: PUT /api/v1/attempts/{id}/answers/{question}; action: App\Domain\Exam\SaveAnswer; input: ID objek (bila ada), tandai soal untuk review; scope pengguna/tenant dari session; validasi: Validasi server: tandai soal untuk review; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: attempts, attempt_items, answers, answer_requests. Acceptance: Skenario valid: tandai soal untuk review berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Gunakan kontrak autosave. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-008-T01 (Kontrak & data): Audit attempts, attempt_items, answers, answer_requests, route PUT /api/v1/attempts/{id}/answers/{question}, permission m05.ragu-ragu (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-008-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-008-T04 (QA & bukti): Verifikasi: Skenario valid: tandai soal untuk review berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-010 — Submit
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-006

Kerjakan M05-010 Submit (P0). Aktor: Peserta/Admin ujian; permission: m05.submit (usulan permission); halaman: PG-009; transport: HTTP; route: POST /api/v1/attempts/{id}/submit; action: App\Domain\Exam\SubmitAttempt; input: attempt_id, idempotency_key; validasi: Lock attempt; transisi running→submitted satu kali; skor menggunakan versi soal dan aturan snapshot.; aturan: Lock attempt; transisi running→submitted satu kali; skor menggunakan versi soal dan aturan snapshot.; tabel: attempts, answers, results, outbox_events. Acceptance: Dua submit paralel dan job expiry bersamaan menghasilkan satu hasil final.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-010-T01 (Kontrak & data): Audit attempts, answers, results, outbox_events, route POST /api/v1/attempts/{id}/submit, permission m05.submit (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Lock attempt; transisi running→submitted satu kali; skor menggunakan versi soal dan aturan snapshot. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-010-T03 (Frontend & integrasi): Implementasikan halaman PG-009 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-010-T04 (QA & bukti): Verifikasi: Dua submit paralel dan job expiry bersamaan menghasilkan satu hasil final. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-011 — Skoring
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-010

Kerjakan M05-011 Skoring (P0). Aktor: Peserta/Admin ujian; permission: m05.skoring (usulan permission); halaman: PG-010; transport: HTTP; route: POST /api/v1/admin/attempts/{id}/score; action: App\Domain\Exam\ScoreAttempt; input: attempt_id, scoring_rule_version; validasi: Hitung di backend, decimal/integers sesuai aturan; kunci tidak dikirim saat ujian.; aturan: Hitung di backend, decimal/integers sesuai aturan; kunci tidak dikirim saat ujian.; tabel: attempts, results, result_sections, result_items. Acceptance: Fixture jawaban benar, salah, kosong dan bobot situasional menghasilkan skor ekspektasi.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-011-T01 (Kontrak & data): Audit attempts, results, result_sections, result_items, route POST /api/v1/admin/attempts/{id}/score, permission m05.skoring (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hitung di backend, decimal/integers sesuai aturan; kunci tidak dikirim saat ujian. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-011-T03 (Frontend & integrasi): Implementasikan halaman PG-010 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-011-T04 (QA & bukti): Verifikasi: Fixture jawaban benar, salah, kosong dan bobot situasional menghasilkan skor ekspektasi. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-012 — Penilaian esai
Sprint: S09 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-011

Kerjakan M05-012 Penilaian esai (P0). Aktor: Peserta/Admin ujian; permission: m05.penilaian-esai (usulan permission); halaman: PG-024; transport: Inertia / API kandidat; route: GET /admin/cat-engine (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\PenilaianEsaiAction; input: ID objek (bila ada), rubrik dan reviewer; scope pengguna/tenant dari session; validasi: Validasi server: rubrik dan reviewer; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: rubrik dan reviewer berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-012-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /admin/cat-engine (halaman); endpoint mutasi perlu review, permission m05.penilaian-esai (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-012-T03 (Frontend & integrasi): Implementasikan halaman PG-024 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-012-T04 (QA & bukti): Verifikasi: Skenario valid: rubrik dan reviewer berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-013 — Passing grade
Sprint: S10 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-011

Kerjakan M05-013 Passing grade (P0). Aktor: Peserta/Admin ujian; permission: m05.passing-grade (usulan permission); halaman: PG-010; transport: Inertia / API kandidat; route: GET /app/results/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\PassingGradeAction; input: ID objek (bila ada), aturan versi per periode; scope pengguna/tenant dari session; validasi: Validasi server: aturan versi per periode; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: aturan versi per periode berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-013-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /app/results/{id} (halaman); endpoint mutasi perlu review, permission m05.passing-grade (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-013-T03 (Frontend & integrasi): Implementasikan halaman PG-010 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-013-T04 (QA & bukti): Verifikasi: Skenario valid: aturan versi per periode berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-014 — Ranking
Sprint: S10 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-013

Kerjakan M05-014 Ranking (P0). Aktor: Peserta/Admin ujian; permission: m05.ranking (usulan permission); halaman: PG-062; transport: HTTP; route: GET /api/v1/exam-sessions/{id}/ranking; action: App\Domain\Exam\GetRanking; input: ID objek (bila ada), tie-break transparan dan snapshot cohort; scope pengguna/tenant dari session; validasi: Validasi server: tie-break transparan dan snapshot cohort; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: results, exam_sessions. Acceptance: Skenario valid: tie-break transparan dan snapshot cohort berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-014-T01 (Kontrak & data): Audit results, exam_sessions, route GET /api/v1/exam-sessions/{id}/ranking, permission m05.ranking (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-014-T03 (Frontend & integrasi): Implementasikan halaman PG-062 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-014-T04 (QA & bukti): Verifikasi: Skenario valid: tie-break transparan dan snapshot cohort berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-015 — Pembahasan
Sprint: S10 | Prioritas: P0 | Dependensi: M03-006, M04-008, M04-009, M05-001, M05-011

Kerjakan M05-015 Pembahasan (P0). Aktor: Peserta/Admin ujian; permission: m05.pembahasan (usulan permission); halaman: PG-052; transport: HTTP; route: GET /api/v1/attempts/{id}/explanations; action: App\Domain\Exam\GetExplanations; input: ID objek (bila ada), rilis sesuai kebijakan paket; scope pengguna/tenant dari session; validasi: Validasi server: rilis sesuai kebijakan paket; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: attempts, question_versions, results. Acceptance: Skenario valid: rilis sesuai kebijakan paket berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-015-T01 (Kontrak & data): Audit attempts, question_versions, results, route GET /api/v1/attempts/{id}/explanations, permission m05.pembahasan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-015-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-015-T03 (Frontend & integrasi): Implementasikan halaman PG-052 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-015-T04 (QA & bukti): Verifikasi: Skenario valid: rilis sesuai kebijakan paket berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-019 — Koreksi skor
Sprint: S10 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-011

Kerjakan M05-019 Koreksi skor (P0). Aktor: Peserta/Admin ujian; permission: m05.koreksi-skor (usulan permission); halaman: PG-024; transport: Inertia / API kandidat; route: GET /admin/cat-engine (halaman); endpoint mutasi perlu review; action: App\Domain\Exam\KoreksiSkorAction; input: ID objek (bila ada), regrade versi baru dengan audit; scope pengguna/tenant dari session; validasi: Validasi server: regrade versi baru dengan audit; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: regrade versi baru dengan audit berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-019-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route GET /admin/cat-engine (halaman); endpoint mutasi perlu review, permission m05.koreksi-skor (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-019-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-019-T03 (Frontend & integrasi): Implementasikan halaman PG-024 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-019-T04 (QA & bukti): Verifikasi: Skenario valid: regrade versi baru dengan audit berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M05-021 — Load shedding
Sprint: S10 | Prioritas: P0 | Dependensi: M03-006, M04-008, M05-001, M05-006

Kerjakan M05-021 Load shedding (P0). Aktor: Peserta/Admin ujian; permission: m05.load-shedding (usulan permission); halaman: PG-092; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Exam\LoadSheddingService; input: ID objek (bila ada), prioritaskan autosave dan submit; scope pengguna/tenant dari session; validasi: Validasi server: prioritaskan autosave dan submit; cek format, batas, referensi aktif dan izin tindakan.; aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik.; tabel: exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items. Acceptance: Skenario valid: prioritaskan autosave dan submit berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M05-021-T01 (Kontrak & data): Audit exams, exam_versions, exam_sections, exam_items, exam_sessions, exam_registrations, attempts, attempt_items, answers, answer_requests, attempt_events, results, result_sections, result_items, route Tidak perlu endpoint khusus, permission m05.load-shedding (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M05-021-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Server menentukan waktu, entitlement, snapshot dan skor; transaksi atomik. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M05-021-T03 (Frontend & integrasi): Implementasikan halaman PG-092 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M05-021-T04 (QA & bukti): Verifikasi: Skenario valid: prioritaskan autosave dan submit berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M06-002 — Riwayat ujian
Sprint: S10 | Prioritas: P0 | Dependensi: M01-002, M05-011

Kerjakan M06-002 Riwayat ujian (P0). Aktor: Peserta; permission: m06.riwayat-ujian (usulan permission); halaman: PG-051; transport: Inertia / API kandidat; route: GET /app/history (halaman); endpoint mutasi perlu review; action: App\Domain\Dashboard\RiwayatUjianAction; input: ID objek (bila ada), filter hasil per program; scope pengguna/tenant dari session; validasi: Validasi server: filter hasil per program; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis.; tabel: user_targets, bookmarks. Acceptance: Skenario valid: filter hasil per program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M06-002-T01 (Kontrak & data): Audit user_targets, bookmarks, route GET /app/history (halaman); endpoint mutasi perlu review, permission m06.riwayat-ujian (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M06-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M06-002-T03 (Frontend & integrasi): Implementasikan halaman PG-051 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M06-002-T04 (QA & bukti): Verifikasi: Skenario valid: filter hasil per program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M06-003 — Rapor dasar
Sprint: S10 | Prioritas: P0 | Dependensi: M01-002, M05-011

Kerjakan M06-003 Rapor dasar (P0). Aktor: Peserta; permission: m06.rapor-dasar (usulan permission); halaman: PG-010; transport: Inertia / API kandidat; route: GET /app/results/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Dashboard\RaporDasarAction; input: ID objek (bila ada), skor subtes dan jawaban; scope pengguna/tenant dari session; validasi: Validasi server: skor subtes dan jawaban; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis.; tabel: user_targets, bookmarks. Acceptance: Skenario valid: skor subtes dan jawaban berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M06-003-T01 (Kontrak & data): Audit user_targets, bookmarks, route GET /app/results/{id} (halaman); endpoint mutasi perlu review, permission m06.rapor-dasar (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M06-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M06-003-T03 (Frontend & integrasi): Implementasikan halaman PG-010 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M06-003-T04 (QA & bukti): Verifikasi: Skenario valid: skor subtes dan jawaban berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M06-006 — Profil progres
Sprint: S10 | Prioritas: P0 | Dependensi: M01-002, M05-011

Kerjakan M06-006 Profil progres (P0). Aktor: Peserta; permission: m06.profil-progres (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Dashboard\ProfilProgresAction; input: ID objek (bila ada), aktivitas dan target; scope pengguna/tenant dari session; validasi: Validasi server: aktivitas dan target; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis.; tabel: user_targets, bookmarks. Acceptance: Skenario valid: aktivitas dan target berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M06-006-T01 (Kontrak & data): Audit user_targets, bookmarks, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m06.profil-progres (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M06-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hanya data milik peserta; hasil mengikuti jadwal rilis. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M06-006-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M06-006-T04 (QA & bukti): Verifikasi: Skenario valid: aktivitas dan target berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-008 — Subscription
Sprint: S10 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-011

Kerjakan M07-008 Subscription (P0). Aktor: Peserta/Finance; permission: m07.subscription (usulan permission); halaman: PG-067; transport: Inertia / API kandidat; route: GET /app/membership (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\SubscriptionAction; input: ID objek (bila ada), masa aktif dan renewal; scope pengguna/tenant dari session; validasi: Validasi server: masa aktif dan renewal; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: masa aktif dan renewal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-008-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /app/membership (halaman); endpoint mutasi perlu review, permission m07.subscription (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-008-T03 (Frontend & integrasi): Implementasikan halaman PG-067 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-008-T04 (QA & bukti): Verifikasi: Skenario valid: masa aktif dan renewal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-012 — Rekonsiliasi
Sprint: S10 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001, M07-005

Kerjakan M07-012 Rekonsiliasi (P0). Aktor: Peserta/Finance; permission: m07.rekonsiliasi (usulan permission); halaman: PG-039; transport: Inertia / API kandidat; route: GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\RekonsiliasiAction; input: ID objek (bila ada), cocokkan settlement dan order; scope pengguna/tenant dari session; validasi: Validasi server: cocokkan settlement dan order; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: cocokkan settlement dan order berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-012-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review, permission m07.rekonsiliasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-012-T03 (Frontend & integrasi): Implementasikan halaman PG-039 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-012-T04 (QA & bukti): Verifikasi: Skenario valid: cocokkan settlement dan order berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M07-013 — Pajak
Sprint: S11 | Prioritas: P0 | Dependensi: M01-002, M01-007, M07-001

Kerjakan M07-013 Pajak (P0). Aktor: Peserta/Finance; permission: m07.pajak (usulan permission); halaman: PG-039; transport: Inertia / API kandidat; route: GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review; action: App\Domain\Commerce\PajakAction; input: ID objek (bila ada), konfigurasi setelah review finance; scope pengguna/tenant dari session; validasi: Validasi server: konfigurasi setelah review finance; cek format, batas, referensi aktif dan izin tindakan.; aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent.; tabel: products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams. Acceptance: Skenario valid: konfigurasi setelah review finance berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M07-013-T01 (Kontrak & data): Audit products, orders, order_items, payments, payment_events, entitlements, refunds, subscriptions, vouchers, voucher_redemptions, product_courses, product_exams, route GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review, permission m07.pajak (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M07-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Harga dan hak akses dihitung server; uang memakai decimal; webhook idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M07-013-T03 (Frontend & integrasi): Implementasikan halaman PG-039 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M07-013-T04 (QA & bukti): Verifikasi: Skenario valid: konfigurasi setelah review finance berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-001 — Course
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011

Kerjakan M08-001 Course (P1). Aktor: Peserta/Tutor; permission: m08.course (usulan permission); halaman: PG-053; transport: Inertia / API kandidat; route: GET /app/courses/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\CourseAction; input: ID objek (bila ada), modul bab dan pelajaran; scope pengguna/tenant dari session; validasi: Validasi server: modul bab dan pelajaran; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: modul bab dan pelajaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-001-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/courses/{id} (halaman); endpoint mutasi perlu review, permission m08.course (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-001-T03 (Frontend & integrasi): Implementasikan halaman PG-053 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-001-T04 (QA & bukti): Verifikasi: Skenario valid: modul bab dan pelajaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-002 — Video
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-002 Video (P1). Aktor: Peserta/Tutor; permission: m08.video (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\VideoAction; input: ID objek (bila ada), streaming subtitle dan resume; scope pengguna/tenant dari session; validasi: Validasi server: streaming subtitle dan resume; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: streaming subtitle dan resume berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-002-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.video (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-002-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-002-T04 (QA & bukti): Verifikasi: Skenario valid: streaming subtitle dan resume berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-003 — Ebook
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-003 Ebook (P1). Aktor: Peserta/Tutor; permission: m08.ebook (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\EbookAction; input: ID objek (bila ada), reader dengan kontrol akses; scope pengguna/tenant dari session; validasi: Validasi server: reader dengan kontrol akses; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: reader dengan kontrol akses berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-003-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.ebook (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-003-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-003-T04 (QA & bukti): Verifikasi: Skenario valid: reader dengan kontrol akses berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-004 — Audio
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-004 Audio (P1). Aktor: Peserta/Tutor; permission: m08.audio (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\AudioAction; input: ID objek (bila ada), player dan progres; scope pengguna/tenant dari session; validasi: Validasi server: player dan progres; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: player dan progres berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-004-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.audio (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-004-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-004-T04 (QA & bukti): Verifikasi: Skenario valid: player dan progres berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-005 — Prasyarat
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-005 Prasyarat (P1). Aktor: Peserta/Tutor; permission: m08.prasyarat (usulan permission); halaman: PG-053; transport: Inertia / API kandidat; route: GET /app/courses/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\PrasyaratAction; input: ID objek (bila ada), buka modul sesuai aturan; scope pengguna/tenant dari session; validasi: Validasi server: buka modul sesuai aturan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: buka modul sesuai aturan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-005-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/courses/{id} (halaman); endpoint mutasi perlu review, permission m08.prasyarat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-005-T03 (Frontend & integrasi): Implementasikan halaman PG-053 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-005-T04 (QA & bukti): Verifikasi: Skenario valid: buka modul sesuai aturan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-006 — Drip
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-006 Drip (P1). Aktor: Peserta/Tutor; permission: m08.drip (usulan permission); halaman: PG-053; transport: Inertia / API kandidat; route: GET /app/courses/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\DripAction; input: ID objek (bila ada), rilis berdasarkan jadwal; scope pengguna/tenant dari session; validasi: Validasi server: rilis berdasarkan jadwal; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: rilis berdasarkan jadwal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-006-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/courses/{id} (halaman); endpoint mutasi perlu review, permission m08.drip (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-006-T03 (Frontend & integrasi): Implementasikan halaman PG-053 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-006-T04 (QA & bukti): Verifikasi: Skenario valid: rilis berdasarkan jadwal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-007 — Kuis
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-007 Kuis (P1). Aktor: Peserta/Tutor; permission: m08.kuis (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\KuisAction; input: ID objek (bila ada), latihan per bab; scope pengguna/tenant dari session; validasi: Validasi server: latihan per bab; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: latihan per bab berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-007-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.kuis (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-007-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-007-T04 (QA & bukti): Verifikasi: Skenario valid: latihan per bab berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-008 — Tugas
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-008 Tugas (P1). Aktor: Peserta/Tutor; permission: m08.tugas (usulan permission); halaman: PG-055; transport: Inertia / API kandidat; route: GET /app/assignments/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\TugasAction; input: ID objek (bila ada), unggah dan rubrik; scope pengguna/tenant dari session; validasi: Validasi server: unggah dan rubrik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: unggah dan rubrik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-008-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/assignments/{id} (halaman); endpoint mutasi perlu review, permission m08.tugas (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-008-T03 (Frontend & integrasi): Implementasikan halaman PG-055 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-008-T04 (QA & bukti): Verifikasi: Skenario valid: unggah dan rubrik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-009 — Flashcard
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-009 Flashcard (P1). Aktor: Peserta/Tutor; permission: m08.flashcard (usulan permission); halaman: PG-054; transport: Inertia / API kandidat; route: GET /app/flashcards (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\FlashcardAction; input: ID objek (bila ada), deck dan recall; scope pengguna/tenant dari session; validasi: Validasi server: deck dan recall; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: deck dan recall berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-009-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/flashcards (halaman); endpoint mutasi perlu review, permission m08.flashcard (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-009-T03 (Frontend & integrasi): Implementasikan halaman PG-054 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-009-T04 (QA & bukti): Verifikasi: Skenario valid: deck dan recall berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-010 — Spaced repetition
Sprint: S12 | Prioritas: P1 | Dependensi: M07-011, M08-001, M08-009

Kerjakan M08-010 Spaced repetition (P1). Aktor: Peserta/Tutor; permission: m08.spaced-repetition (usulan permission); halaman: PG-054; transport: Inertia / API kandidat; route: GET /app/flashcards (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\SpacedRepetitionAction; input: ID objek (bila ada), jadwal ulang berdasarkan hasil; scope pengguna/tenant dari session; validasi: Validasi server: jadwal ulang berdasarkan hasil; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: jadwal ulang berdasarkan hasil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-010-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/flashcards (halaman); endpoint mutasi perlu review, permission m08.spaced-repetition (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-010-T03 (Frontend & integrasi): Implementasikan halaman PG-054 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-010-T04 (QA & bukti): Verifikasi: Skenario valid: jadwal ulang berdasarkan hasil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-011 — Catatan
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-011 Catatan (P1). Aktor: Peserta/Tutor; permission: m08.catatan (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\CatatanAction; input: ID objek (bila ada), catatan pribadi; scope pengguna/tenant dari session; validasi: Validasi server: catatan pribadi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: catatan pribadi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-011-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.catatan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-011-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-011-T04 (QA & bukti): Verifikasi: Skenario valid: catatan pribadi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-012 — Diskusi materi
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-012 Diskusi materi (P1). Aktor: Peserta/Tutor; permission: m08.diskusi-materi (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\DiskusiMateriAction; input: ID objek (bila ada), thread per pelajaran; scope pengguna/tenant dari session; validasi: Validasi server: thread per pelajaran; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: thread per pelajaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-012-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.diskusi-materi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-012-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-012-T04 (QA & bukti): Verifikasi: Skenario valid: thread per pelajaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-013 — Pre post test
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-013 Pre post test (P1). Aktor: Peserta/Tutor; permission: m08.pre-post-test (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\PrePostTestAction; input: ID objek (bila ada), ukur perubahan skor; scope pengguna/tenant dari session; validasi: Validasi server: ukur perubahan skor; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: ukur perubahan skor berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-013-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.pre-post-test (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-013-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-013-T04 (QA & bukti): Verifikasi: Skenario valid: ukur perubahan skor berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-015 — Remedial
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001, M08-007

Kerjakan M08-015 Remedial (P1). Aktor: Peserta/Tutor; permission: m08.remedial (usulan permission); halaman: PG-060; transport: Inertia / API kandidat; route: GET /app/drill (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\RemedialAction; input: ID objek (bila ada), rekomendasi materi penguatan; scope pengguna/tenant dari session; validasi: Validasi server: rekomendasi materi penguatan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: rekomendasi materi penguatan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-015-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/drill (halaman); endpoint mutasi perlu review, permission m08.remedial (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-015-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-015-T03 (Frontend & integrasi): Implementasikan halaman PG-060 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-015-T04 (QA & bukti): Verifikasi: Skenario valid: rekomendasi materi penguatan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-016 — Offline
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-016 Offline (P1). Aktor: Peserta/Tutor; permission: m08.offline (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\OfflineAction; input: ID objek (bila ada), cache materi yang diizinkan; scope pengguna/tenant dari session; validasi: Validasi server: cache materi yang diizinkan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: cache materi yang diizinkan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-016-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m08.offline (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-016-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-016-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-016-T04 (QA & bukti): Verifikasi: Skenario valid: cache materi yang diizinkan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-017 — Learning path
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001

Kerjakan M08-017 Learning path (P1). Aktor: Peserta/Tutor; permission: m08.learning-path (usulan permission); halaman: PG-053; transport: Inertia / API kandidat; route: GET /app/courses/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\LearningPathAction; input: ID objek (bila ada), urutan pembelajaran; scope pengguna/tenant dari session; validasi: Validasi server: urutan pembelajaran; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: urutan pembelajaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-017-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/courses/{id} (halaman); endpoint mutasi perlu review, permission m08.learning-path (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-017-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-017-T03 (Frontend & integrasi): Implementasikan halaman PG-053 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-017-T04 (QA & bukti): Verifikasi: Skenario valid: urutan pembelajaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-018 — Progress
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001, M08-002

Kerjakan M08-018 Progress (P1). Aktor: Peserta/Tutor; permission: m08.progress (usulan permission); halaman: PG-053; transport: HTTP; route: PUT /api/v1/lessons/{id}/progress; action: App\Domain\Learning\SaveLessonProgress; input: ID objek (bila ada), rekam penyelesaian dengan kriteria; scope pengguna/tenant dari session; validasi: Validasi server: rekam penyelesaian dengan kriteria; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: lessons, enrollments, lesson_progress. Acceptance: Skenario valid: rekam penyelesaian dengan kriteria berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-018-T01 (Kontrak & data): Audit lessons, enrollments, lesson_progress, route PUT /api/v1/lessons/{id}/progress, permission m08.progress (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-018-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-018-T03 (Frontend & integrasi): Implementasikan halaman PG-053 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-018-T04 (QA & bukti): Verifikasi: Skenario valid: rekam penyelesaian dengan kriteria berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M08-014 — Sertifikat
Sprint: S13 | Prioritas: P1 | Dependensi: M07-011, M08-001, M08-018

Kerjakan M08-014 Sertifikat (P1). Aktor: Peserta/Tutor; permission: m08.sertifikat (usulan permission); halaman: PG-053; transport: Inertia / API kandidat; route: GET /app/courses/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Learning\SertifikatAction; input: ID objek (bila ada), kode verifikasi dan pencabutan; scope pengguna/tenant dari session; validasi: Validasi server: kode verifikasi dan pencabutan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi.; tabel: courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks. Acceptance: Skenario valid: kode verifikasi dan pencabutan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M08-014-T01 (Kontrak & data): Audit courses, lessons, enrollments, lesson_progress, certificates, assignments, submissions, flashcards, study_plans, study_tasks, route GET /app/courses/{id} (halaman); endpoint mutasi perlu review, permission m08.sertifikat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M08-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek enrollment, prasyarat dan hak akses sebelum membuka materi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M08-014-T03 (Frontend & integrasi): Implementasikan halaman PG-053 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M08-014-T04 (QA & bukti): Verifikasi: Skenario valid: kode verifikasi dan pencabutan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-001 — Jadwal
Sprint: S13 | Prioritas: P1 | Dependensi: M01-007, M07-011

Kerjakan M09-001 Jadwal (P1). Aktor: Peserta/Tutor; permission: m09.jadwal (usulan permission); halaman: PG-056; transport: Inertia / API kandidat; route: GET /app/live (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\JadwalAction; input: ID objek (bila ada), kelas tutor kapasitas; scope pengguna/tenant dari session; validasi: Validasi server: kelas tutor kapasitas; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: kelas tutor kapasitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-001-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/live (halaman); endpoint mutasi perlu review, permission m09.jadwal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-001-T03 (Frontend & integrasi): Implementasikan halaman PG-056 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-001-T04 (QA & bukti): Verifikasi: Skenario valid: kelas tutor kapasitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-002 — Video meeting
Sprint: S13 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-002 Video meeting (P1). Aktor: Peserta/Tutor; permission: m09.video-meeting (usulan permission); halaman: PG-057; transport: Inertia / API kandidat; route: GET /app/live/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\VideoMeetingAction; input: ID objek (bila ada), integrasi penyedia; scope pengguna/tenant dari session; validasi: Validasi server: integrasi penyedia; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: integrasi penyedia berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-002-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/live/{id} (halaman); endpoint mutasi perlu review, permission m09.video-meeting (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-002-T03 (Frontend & integrasi): Implementasikan halaman PG-057 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-002-T04 (QA & bukti): Verifikasi: Skenario valid: integrasi penyedia berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-003 — Absensi
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-003 Absensi (P1). Aktor: Peserta/Tutor; permission: m09.absensi (usulan permission); halaman: PG-080; transport: Inertia / API kandidat; route: GET /tutor/classes/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\AbsensiAction; input: ID objek (bila ada), catat join dan durasi; scope pengguna/tenant dari session; validasi: Validasi server: catat join dan durasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: catat join dan durasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-003-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /tutor/classes/{id} (halaman); endpoint mutasi perlu review, permission m09.absensi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-003-T03 (Frontend & integrasi): Implementasikan halaman PG-080 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-003-T04 (QA & bukti): Verifikasi: Skenario valid: catat join dan durasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-004 — Polling
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-004 Polling (P1). Aktor: Peserta/Tutor; permission: m09.polling (usulan permission); halaman: PG-057; transport: Inertia / API kandidat; route: GET /app/live/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\PollingAction; input: ID objek (bila ada), interaksi kelas; scope pengguna/tenant dari session; validasi: Validasi server: interaksi kelas; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: interaksi kelas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-004-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/live/{id} (halaman); endpoint mutasi perlu review, permission m09.polling (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-004-T03 (Frontend & integrasi): Implementasikan halaman PG-057 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-004-T04 (QA & bukti): Verifikasi: Skenario valid: interaksi kelas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-005 — Whiteboard
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-005 Whiteboard (P1). Aktor: Peserta/Tutor; permission: m09.whiteboard (usulan permission); halaman: PG-057; transport: Inertia / API kandidat; route: GET /app/live/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\WhiteboardAction; input: ID objek (bila ada), ruang kolaborasi; scope pengguna/tenant dari session; validasi: Validasi server: ruang kolaborasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: ruang kolaborasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-005-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/live/{id} (halaman); endpoint mutasi perlu review, permission m09.whiteboard (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-005-T03 (Frontend & integrasi): Implementasikan halaman PG-057 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-005-T04 (QA & bukti): Verifikasi: Skenario valid: ruang kolaborasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-006 — Rekaman
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-006 Rekaman (P1). Aktor: Peserta/Tutor; permission: m09.rekaman (usulan permission); halaman: PG-057; transport: Inertia / API kandidat; route: GET /app/live/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\RekamanAction; input: ID objek (bila ada), akses sesuai paket dan izin; scope pengguna/tenant dari session; validasi: Validasi server: akses sesuai paket dan izin; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: akses sesuai paket dan izin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-006-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/live/{id} (halaman); endpoint mutasi perlu review, permission m09.rekaman (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-006-T03 (Frontend & integrasi): Implementasikan halaman PG-057 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-006-T04 (QA & bukti): Verifikasi: Skenario valid: akses sesuai paket dan izin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-007 — Q&A
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-007 Q&A (P1). Aktor: Peserta/Tutor; permission: m09.q-a (usulan permission); halaman: PG-057; transport: Inertia / API kandidat; route: GET /app/live/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\QAAction; input: ID objek (bila ada), moderasi pertanyaan; scope pengguna/tenant dari session; validasi: Validasi server: moderasi pertanyaan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: moderasi pertanyaan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-007-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/live/{id} (halaman); endpoint mutasi perlu review, permission m09.q-a (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-007-T03 (Frontend & integrasi): Implementasikan halaman PG-057 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-007-T04 (QA & bukti): Verifikasi: Skenario valid: moderasi pertanyaan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-008 — Evaluasi tutor
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-008 Evaluasi tutor (P1). Aktor: Peserta/Tutor; permission: m09.evaluasi-tutor (usulan permission); halaman: PG-057; transport: Inertia / API kandidat; route: GET /app/live/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\EvaluasiTutorAction; input: ID objek (bila ada), rating peserta; scope pengguna/tenant dari session; validasi: Validasi server: rating peserta; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: rating peserta berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-008-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/live/{id} (halaman); endpoint mutasi perlu review, permission m09.evaluasi-tutor (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-008-T03 (Frontend & integrasi): Implementasikan halaman PG-057 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-008-T04 (QA & bukti): Verifikasi: Skenario valid: rating peserta berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-009 — Reminder
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-009 Reminder (P1). Aktor: Peserta/Tutor; permission: m09.reminder (usulan permission); halaman: PG-058; transport: Inertia / API kandidat; route: GET /app/notifications (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\ReminderAction; input: ID objek (bila ada), pengingat kelas; scope pengguna/tenant dari session; validasi: Validasi server: pengingat kelas; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: pengingat kelas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-009-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/notifications (halaman); endpoint mutasi perlu review, permission m09.reminder (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-009-T03 (Frontend & integrasi): Implementasikan halaman PG-058 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-009-T04 (QA & bukti): Verifikasi: Skenario valid: pengingat kelas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M09-010 — Kelas privat
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007, M07-011, M09-001

Kerjakan M09-010 Kelas privat (P1). Aktor: Peserta/Tutor; permission: m09.kelas-privat (usulan permission); halaman: PG-069; transport: Inertia / API kandidat; route: GET /app/mentors/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\LiveClass\KelasPrivatAction; input: ID objek (bila ada), booking slot; scope pengguna/tenant dari session; validasi: Validasi server: booking slot; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin.; tabel: classes, class_registrations, attendance. Acceptance: Skenario valid: booking slot berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M09-010-T01 (Kontrak & data): Audit classes, class_registrations, attendance, route GET /app/mentors/{id} (halaman); endpoint mutasi perlu review, permission m09.kelas-privat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M09-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kapasitas dan slot divalidasi server; rekaman memerlukan izin. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M09-010-T03 (Frontend & integrasi): Implementasikan halaman PG-069 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M09-010-T04 (QA & bukti): Verifikasi: Skenario valid: booking slot berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-007 — Moderasi
Sprint: S14 | Prioritas: P1 | Dependensi: M01-007

Kerjakan M10-007 Moderasi (P1). Aktor: Anggota/Moderator; permission: m10.moderasi (usulan permission); halaman: PG-029; transport: Inertia / API kandidat; route: GET /admin/community (halaman); endpoint mutasi perlu review; action: App\Domain\Community\ModerasiAction; input: ID objek (bila ada), hapus batasi dan banding; scope pengguna/tenant dari session; validasi: Validasi server: hapus batasi dan banding; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: hapus batasi dan banding berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-007-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /admin/community (halaman); endpoint mutasi perlu review, permission m10.moderasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-007-T03 (Frontend & integrasi): Implementasikan halaman PG-029 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-007-T04 (QA & bukti): Verifikasi: Skenario valid: hapus batasi dan banding berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-001 — Forum
Sprint: S14 | Prioritas: P1 | Dependensi: M01-002, M10-007

Kerjakan M10-001 Forum (P1). Aktor: Anggota/Moderator; permission: m10.forum (usulan permission); halaman: PG-016; transport: Inertia / API kandidat; route: GET /app/community (halaman); endpoint mutasi perlu review; action: App\Domain\Community\ForumAction; input: ID objek (bila ada), topik dan kategori; scope pengguna/tenant dari session; validasi: Validasi server: topik dan kategori; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: topik dan kategori berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-001-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community (halaman); endpoint mutasi perlu review, permission m10.forum (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-001-T03 (Frontend & integrasi): Implementasikan halaman PG-016 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-001-T04 (QA & bukti): Verifikasi: Skenario valid: topik dan kategori berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-002 — Grup
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-007

Kerjakan M10-002 Grup (P1). Aktor: Anggota/Moderator; permission: m10.grup (usulan permission); halaman: PG-076; transport: Inertia / API kandidat; route: GET /app/community/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Community\GrupAction; input: ID objek (bila ada), akses per kelas atau program; scope pengguna/tenant dari session; validasi: Validasi server: akses per kelas atau program; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: akses per kelas atau program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-002-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community/{id} (halaman); endpoint mutasi perlu review, permission m10.grup (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-002-T03 (Frontend & integrasi): Implementasikan halaman PG-076 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-002-T04 (QA & bukti): Verifikasi: Skenario valid: akses per kelas atau program berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-003 — Posting
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-007

Kerjakan M10-003 Posting (P1). Aktor: Anggota/Moderator; permission: m10.posting (usulan permission); halaman: PG-076; transport: Inertia / API kandidat; route: GET /app/community/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Community\PostingAction; input: ID objek (bila ada), teks dan media; scope pengguna/tenant dari session; validasi: Validasi server: teks dan media; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: teks dan media berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-003-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community/{id} (halaman); endpoint mutasi perlu review, permission m10.posting (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-003-T03 (Frontend & integrasi): Implementasikan halaman PG-076 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-003-T04 (QA & bukti): Verifikasi: Skenario valid: teks dan media berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-004 — Komentar
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-003, M10-007

Kerjakan M10-004 Komentar (P1). Aktor: Anggota/Moderator; permission: m10.komentar (usulan permission); halaman: PG-076; transport: Inertia / API kandidat; route: GET /app/community/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Community\KomentarAction; input: ID objek (bila ada), thread dan mention; scope pengguna/tenant dari session; validasi: Validasi server: thread dan mention; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: thread dan mention berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-004-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community/{id} (halaman); endpoint mutasi perlu review, permission m10.komentar (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-004-T03 (Frontend & integrasi): Implementasikan halaman PG-076 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-004-T04 (QA & bukti): Verifikasi: Skenario valid: thread dan mention berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-005 — Reaksi
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-003, M10-007

Kerjakan M10-005 Reaksi (P1). Aktor: Anggota/Moderator; permission: m10.reaksi (usulan permission); halaman: PG-076; transport: Inertia / API kandidat; route: GET /app/community/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Community\ReaksiAction; input: ID objek (bila ada), interaksi konten; scope pengguna/tenant dari session; validasi: Validasi server: interaksi konten; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: interaksi konten berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-005-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community/{id} (halaman); endpoint mutasi perlu review, permission m10.reaksi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-005-T03 (Frontend & integrasi): Implementasikan halaman PG-076 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-005-T04 (QA & bukti): Verifikasi: Skenario valid: interaksi konten berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-006 — Report
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-007

Kerjakan M10-006 Report (P1). Aktor: Anggota/Moderator; permission: m10.report (usulan permission); halaman: PG-076; transport: Inertia / API kandidat; route: GET /app/community/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Community\ReportAction; input: ID objek (bila ada), laporan penyalahgunaan; scope pengguna/tenant dari session; validasi: Validasi server: laporan penyalahgunaan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: laporan penyalahgunaan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-006-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community/{id} (halaman); endpoint mutasi perlu review, permission m10.report (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-006-T03 (Frontend & integrasi): Implementasikan halaman PG-076 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-006-T04 (QA & bukti): Verifikasi: Skenario valid: laporan penyalahgunaan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-008 — Chat
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-007

Kerjakan M10-008 Chat (P1). Aktor: Anggota/Moderator; permission: m10.chat (usulan permission); halaman: PG-016; transport: Inertia / API kandidat; route: GET /app/community (halaman); endpoint mutasi perlu review; action: App\Domain\Community\ChatAction; input: ID objek (bila ada), blokir dan privasi; scope pengguna/tenant dari session; validasi: Validasi server: blokir dan privasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: blokir dan privasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-008-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community (halaman); endpoint mutasi perlu review, permission m10.chat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-008-T03 (Frontend & integrasi): Implementasikan halaman PG-016 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-008-T04 (QA & bukti): Verifikasi: Skenario valid: blokir dan privasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-009 — Study buddy
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-007

Kerjakan M10-009 Study buddy (P1). Aktor: Anggota/Moderator; permission: m10.study-buddy (usulan permission); halaman: PG-016; transport: Inertia / API kandidat; route: GET /app/community (halaman); endpoint mutasi perlu review; action: App\Domain\Community\StudyBuddyAction; input: ID objek (bila ada), matching opt-in; scope pengguna/tenant dari session; validasi: Validasi server: matching opt-in; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: matching opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-009-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community (halaman); endpoint mutasi perlu review, permission m10.study-buddy (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-009-T03 (Frontend & integrasi): Implementasikan halaman PG-016 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-009-T04 (QA & bukti): Verifikasi: Skenario valid: matching opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M10-010 — Alumni
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002, M10-001, M10-007

Kerjakan M10-010 Alumni (P1). Aktor: Anggota/Moderator; permission: m10.alumni (usulan permission); halaman: PG-016; transport: Inertia / API kandidat; route: GET /app/community (halaman); endpoint mutasi perlu review; action: App\Domain\Community\AlumniAction; input: ID objek (bila ada), ruang berbagi pengalaman; scope pengguna/tenant dari session; validasi: Validasi server: ruang berbagi pengalaman; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek keanggotaan, blokir dan status moderasi.; tabel: groups, group_members, posts, comments, post_reactions, content_reports. Acceptance: Skenario valid: ruang berbagi pengalaman berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M10-010-T01 (Kontrak & data): Audit groups, group_members, posts, comments, post_reactions, content_reports, route GET /app/community (halaman); endpoint mutasi perlu review, permission m10.alumni (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M10-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek keanggotaan, blokir dan status moderasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M10-010-T03 (Frontend & integrasi): Implementasikan halaman PG-016 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M10-010-T04 (QA & bukti): Verifikasi: Skenario valid: ruang berbagi pengalaman berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M11-001 — Inbox
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M11-001 Inbox (P1). Aktor: Pengguna/Admin; permission: m11.inbox (usulan permission); halaman: PG-058; transport: Inertia / API kandidat; route: GET /app/notifications (halaman); endpoint mutasi perlu review; action: App\Domain\Notification\InboxAction; input: ID objek (bila ada), riwayat pesan; scope pengguna/tenant dari session; validasi: Validasi server: riwayat pesan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman.; tabel: notification_templates, notifications, notification_preferences. Acceptance: Skenario valid: riwayat pesan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M11-001-T01 (Kontrak & data): Audit notification_templates, notifications, notification_preferences, route GET /app/notifications (halaman); endpoint mutasi perlu review, permission m11.inbox (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M11-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M11-001-T03 (Frontend & integrasi): Implementasikan halaman PG-058 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M11-001-T04 (QA & bukti): Verifikasi: Skenario valid: riwayat pesan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M11-005 — Preferensi
Sprint: S15 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M11-005 Preferensi (P1). Aktor: Pengguna/Admin; permission: m11.preferensi (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Notification\PreferensiAction; input: ID objek (bila ada), atur kanal dan kategori; scope pengguna/tenant dari session; validasi: Validasi server: atur kanal dan kategori; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman.; tabel: notification_templates, notifications, notification_preferences. Acceptance: Skenario valid: atur kanal dan kategori berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M11-005-T01 (Kontrak & data): Audit notification_templates, notifications, notification_preferences, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m11.preferensi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M11-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M11-005-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M11-005-T04 (QA & bukti): Verifikasi: Skenario valid: atur kanal dan kategori berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M11-006 — Queue
Sprint: S16 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M11-006 Queue (P1). Aktor: Pengguna/Admin; permission: m11.queue (usulan permission); halaman: PG-030; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Notification\QueueService; input: ID objek (bila ada), retry dan dead letter; scope pengguna/tenant dari session; validasi: Validasi server: retry dan dead letter; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman.; tabel: notification_templates, notifications, notification_preferences. Acceptance: Skenario valid: retry dan dead letter berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M11-006-T01 (Kontrak & data): Audit notification_templates, notifications, notification_preferences, route Tidak perlu endpoint khusus, permission m11.queue (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M11-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M11-006-T03 (Frontend & integrasi): Implementasikan halaman PG-030 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M11-006-T04 (QA & bukti): Verifikasi: Skenario valid: retry dan dead letter berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M11-002 — Email
Sprint: S16 | Prioritas: P1 | Dependensi: M01-002, M11-005, M11-006

Kerjakan M11-002 Email (P1). Aktor: Pengguna/Admin; permission: m11.email (usulan permission); halaman: PG-030; transport: Inertia / API kandidat; route: GET /admin/notification (halaman); endpoint mutasi perlu review; action: App\Domain\Notification\EmailAction; input: ID objek (bila ada), template dan delivery log; scope pengguna/tenant dari session; validasi: Validasi server: template dan delivery log; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman.; tabel: notification_templates, notifications, notification_preferences. Acceptance: Skenario valid: template dan delivery log berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M11-002-T01 (Kontrak & data): Audit notification_templates, notifications, notification_preferences, route GET /admin/notification (halaman); endpoint mutasi perlu review, permission m11.email (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M11-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M11-002-T03 (Frontend & integrasi): Implementasikan halaman PG-030 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M11-002-T04 (QA & bukti): Verifikasi: Skenario valid: template dan delivery log berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M11-003 — Push
Sprint: S16 | Prioritas: P1 | Dependensi: M01-002, M11-005, M11-006

Kerjakan M11-003 Push (P1). Aktor: Pengguna/Admin; permission: m11.push (usulan permission); halaman: PG-030; transport: Inertia / API kandidat; route: GET /admin/notification (halaman); endpoint mutasi perlu review; action: App\Domain\Notification\PushAction; input: ID objek (bila ada), device token; scope pengguna/tenant dari session; validasi: Validasi server: device token; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman.; tabel: notification_templates, notifications, notification_preferences. Acceptance: Skenario valid: device token berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M11-003-T01 (Kontrak & data): Audit notification_templates, notifications, notification_preferences, route GET /admin/notification (halaman); endpoint mutasi perlu review, permission m11.push (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M11-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M11-003-T03 (Frontend & integrasi): Implementasikan halaman PG-030 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M11-003-T04 (QA & bukti): Verifikasi: Skenario valid: device token berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M11-004 — WhatsApp
Sprint: S16 | Prioritas: P1 | Dependensi: M01-002, M11-005, M11-006

Kerjakan M11-004 WhatsApp (P1). Aktor: Pengguna/Admin; permission: m11.whatsapp (usulan permission); halaman: PG-030; transport: Inertia / API kandidat; route: GET /admin/notification (halaman); endpoint mutasi perlu review; action: App\Domain\Notification\WhatsappAction; input: ID objek (bila ada), opt-in dan template; scope pengguna/tenant dari session; validasi: Validasi server: opt-in dan template; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman.; tabel: notification_templates, notifications, notification_preferences. Acceptance: Skenario valid: opt-in dan template berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M11-004-T01 (Kontrak & data): Audit notification_templates, notifications, notification_preferences, route GET /admin/notification (halaman); endpoint mutasi perlu review, permission m11.whatsapp (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M11-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M11-004-T03 (Frontend & integrasi): Implementasikan halaman PG-030 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M11-004-T04 (QA & bukti): Verifikasi: Skenario valid: opt-in dan template berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M11-007 — Quiet hours
Sprint: S16 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M11-007 Quiet hours (P1). Aktor: Pengguna/Admin; permission: m11.quiet-hours (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Notification\QuietHoursAction; input: ID objek (bila ada), atur waktu pengiriman; scope pengguna/tenant dari session; validasi: Validasi server: atur waktu pengiriman; cek format, batas, referensi aktif dan izin tindakan.; aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman.; tabel: notification_templates, notifications, notification_preferences. Acceptance: Skenario valid: atur waktu pengiriman berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M11-007-T01 (Kontrak & data): Audit notification_templates, notifications, notification_preferences, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m11.quiet-hours (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M11-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Hormati opt-in, quiet hours dan deduplikasi pengiriman. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M11-007-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M11-007-T04 (QA & bukti): Verifikasi: Skenario valid: atur waktu pengiriman berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-015 — Cost control
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M12-015 Cost control (P1). Aktor: Peserta/Editor AI; permission: m12.cost-control (usulan permission); halaman: PG-031; transport: Inertia / API kandidat; route: GET /admin/ai-and-adaptive (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\CostControlAction; input: ID objek (bila ada), kuota token dan budget; scope pengguna/tenant dari session; validasi: Validasi server: kuota token dan budget; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: kuota token dan budget berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-015-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /admin/ai-and-adaptive (halaman); endpoint mutasi perlu review, permission m12.cost-control (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-015-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-015-T03 (Frontend & integrasi): Implementasikan halaman PG-031 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-015-T04 (QA & bukti): Verifikasi: Skenario valid: kuota token dan budget berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-016 — Prompt registry
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M12-016 Prompt registry (P1). Aktor: Peserta/Editor AI; permission: m12.prompt-registry (usulan permission); halaman: PG-031; transport: Inertia / API kandidat; route: GET /admin/ai-and-adaptive (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\PromptRegistryAction; input: ID objek (bila ada), versi prompt model dan rollback; scope pengguna/tenant dari session; validasi: Validasi server: versi prompt model dan rollback; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: versi prompt model dan rollback berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-016-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /admin/ai-and-adaptive (halaman); endpoint mutasi perlu review, permission m12.prompt-registry (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-016-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-016-T03 (Frontend & integrasi): Implementasikan halaman PG-031 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-016-T04 (QA & bukti): Verifikasi: Skenario valid: versi prompt model dan rollback berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-017 — Privacy filter
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M12-017 Privacy filter (P1). Aktor: Peserta/Editor AI; permission: m12.privacy-filter (usulan permission); halaman: PG-031; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Ai\PrivacyFilterService; input: ID objek (bila ada), redaksi PII sebelum request; scope pengguna/tenant dari session; validasi: Validasi server: redaksi PII sebelum request; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: redaksi PII sebelum request berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-017-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route Tidak perlu endpoint khusus, permission m12.privacy-filter (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-017-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-017-T03 (Frontend & integrasi): Implementasikan halaman PG-031 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-017-T04 (QA & bukti): Verifikasi: Skenario valid: redaksi PII sebelum request berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-018 — Safety
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002

Kerjakan M12-018 Safety (P1). Aktor: Peserta/Editor AI; permission: m12.safety (usulan permission); halaman: PG-031; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Ai\SafetyService; input: ID objek (bila ada), tolak kebocoran kunci ujian aktif; scope pengguna/tenant dari session; validasi: Validasi server: tolak kebocoran kunci ujian aktif; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: tolak kebocoran kunci ujian aktif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-018-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route Tidak perlu endpoint khusus, permission m12.safety (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-018-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-018-T03 (Frontend & integrasi): Implementasikan halaman PG-031 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-018-T04 (QA & bukti): Verifikasi: Skenario valid: tolak kebocoran kunci ujian aktif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-005 — Semantic duplicate
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-005 Semantic duplicate (P1). Aktor: Peserta/Editor AI; permission: m12.semantic-duplicate (usulan permission); halaman: PG-089; transport: Inertia / API kandidat; route: GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\SemanticDuplicateAction; input: ID objek (bila ada), kemiripan dengan ambang; scope pengguna/tenant dari session; validasi: Validasi server: kemiripan dengan ambang; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: kemiripan dengan ambang berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-005-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review, permission m12.semantic-duplicate (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-005-T03 (Frontend & integrasi): Implementasikan halaman PG-089 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-005-T04 (QA & bukti): Verifikasi: Skenario valid: kemiripan dengan ambang berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-006 — OCR
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-006 OCR (P1). Aktor: Peserta/Editor AI; permission: m12.ocr (usulan permission); halaman: PG-089; transport: Inertia / API kandidat; route: GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\OcrAction; input: ID objek (bila ada), ekstrak dokumen berizin; scope pengguna/tenant dari session; validasi: Validasi server: ekstrak dokumen berizin; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: ekstrak dokumen berizin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-006-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /admin/bank-soal/import (halaman); endpoint mutasi perlu review, permission m12.ocr (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-006-T03 (Frontend & integrasi): Implementasikan halaman PG-089 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-006-T04 (QA & bukti): Verifikasi: Skenario valid: ekstrak dokumen berizin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-013 — Knowledge search
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-013 Knowledge search (P1). Aktor: Peserta/Editor AI; permission: m12.knowledge-search (usulan permission); halaman: PG-014; transport: Inertia / API kandidat; route: GET /app/ai (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\KnowledgeSearchAction; input: ID objek (bila ada), pencarian semantik; scope pengguna/tenant dari session; validasi: Validasi server: pencarian semantik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: pencarian semantik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-013-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/ai (halaman); endpoint mutasi perlu review, permission m12.knowledge-search (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-013-T03 (Frontend & integrasi): Implementasikan halaman PG-014 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-013-T04 (QA & bukti): Verifikasi: Skenario valid: pencarian semantik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-001 — Tutor
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-001 Tutor (P1). Aktor: Peserta/Editor AI; permission: m12.tutor (usulan permission); halaman: PG-014; transport: HTTP; route: POST /api/v1/ai/tutor; action: App\Domain\Ai\AskTutor; input: conversation_id, message, program_id; validasi: Ambil materi terbit yang berizin, sertakan sumber, batasi token; jangan jawab dari kunci ujian aktif.; aturan: Ambil materi terbit yang berizin, sertakan sumber, batasi token; jangan jawab dari kunci ujian aktif.; tabel: ai_requests, ai_conversations, ai_messages, knowledge_chunks. Acceptance: Pertanyaan tanpa sumber diberi batasan; prompt injection tidak membocorkan rahasia atau kunci.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-001-T01 (Kontrak & data): Audit ai_requests, ai_conversations, ai_messages, knowledge_chunks, route POST /api/v1/ai/tutor, permission m12.tutor (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ambil materi terbit yang berizin, sertakan sumber, batasi token; jangan jawab dari kunci ujian aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-001-T03 (Frontend & integrasi): Implementasikan halaman PG-014 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-001-T04 (QA & bukti): Verifikasi: Pertanyaan tanpa sumber diberi batasan; prompt injection tidak membocorkan rahasia atau kunci. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-002 — Pembahasan
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-002 Pembahasan (P1). Aktor: Peserta/Editor AI; permission: m12.pembahasan (usulan permission); halaman: PG-052; transport: Inertia / API kandidat; route: GET /app/results/{id}/review (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\PembahasanAction; input: ID objek (bila ada), jelaskan opsi dan langkah; scope pengguna/tenant dari session; validasi: Validasi server: jelaskan opsi dan langkah; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: jelaskan opsi dan langkah berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-002-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/results/{id}/review (halaman); endpoint mutasi perlu review, permission m12.pembahasan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-002-T03 (Frontend & integrasi): Implementasikan halaman PG-052 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-002-T04 (QA & bukti): Verifikasi: Skenario valid: jelaskan opsi dan langkah berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-003 — Generator soal
Sprint: S17 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-003 Generator soal (P1). Aktor: Peserta/Editor AI; permission: m12.generator-soal (usulan permission); halaman: PG-088; transport: HTTP; route: POST /api/v1/admin/ai/question-drafts; action: App\Domain\Ai\GenerateQuestionDraft; input: ID objek (bila ada), draft dengan metadata dan review manusia; scope pengguna/tenant dari session; validasi: Validasi server: draft dengan metadata dan review manusia; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: ai_requests, questions, question_versions. Acceptance: Skenario valid: draft dengan metadata dan review manusia berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-003-T01 (Kontrak & data): Audit ai_requests, questions, question_versions, route POST /api/v1/admin/ai/question-drafts, permission m12.generator-soal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-003-T03 (Frontend & integrasi): Implementasikan halaman PG-088 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-003-T04 (QA & bukti): Verifikasi: Skenario valid: draft dengan metadata dan review manusia berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-004 — Reviewer
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-003, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-004 Reviewer (P1). Aktor: Peserta/Editor AI; permission: m12.reviewer (usulan permission); halaman: PG-090; transport: Inertia / API kandidat; route: GET /admin/bank-soal/review (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\ReviewerAction; input: ID objek (bila ada), flag ambiguitas dan salah kunci; scope pengguna/tenant dari session; validasi: Validasi server: flag ambiguitas dan salah kunci; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: flag ambiguitas dan salah kunci berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-004-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /admin/bank-soal/review (halaman); endpoint mutasi perlu review, permission m12.reviewer (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-004-T03 (Frontend & integrasi): Implementasikan halaman PG-090 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-004-T04 (QA & bukti): Verifikasi: Skenario valid: flag ambiguitas dan salah kunci berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-007 — Study planner
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-007 Study planner (P1). Aktor: Peserta/Editor AI; permission: m12.study-planner (usulan permission); halaman: PG-013; transport: Inertia / API kandidat; route: GET /app/planner (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\StudyPlannerAction; input: ID objek (bila ada), alokasi waktu sesuai target; scope pengguna/tenant dari session; validasi: Validasi server: alokasi waktu sesuai target; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: alokasi waktu sesuai target berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-007-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/planner (halaman); endpoint mutasi perlu review, permission m12.study-planner (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-007-T03 (Frontend & integrasi): Implementasikan halaman PG-013 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-007-T04 (QA & bukti): Verifikasi: Skenario valid: alokasi waktu sesuai target berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-009 — Ringkasan
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-009 Ringkasan (P1). Aktor: Peserta/Editor AI; permission: m12.ringkasan (usulan permission); halaman: PG-012; transport: Inertia / API kandidat; route: GET /app/learn/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\RingkasanAction; input: ID objek (bila ada), ringkas materi terpilih; scope pengguna/tenant dari session; validasi: Validasi server: ringkas materi terpilih; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: ringkas materi terpilih berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-009-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/learn/{id} (halaman); endpoint mutasi perlu review, permission m12.ringkasan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-009-T03 (Frontend & integrasi): Implementasikan halaman PG-012 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-009-T04 (QA & bukti): Verifikasi: Skenario valid: ringkas materi terpilih berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-010 — Flashcard AI
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-010 Flashcard AI (P1). Aktor: Peserta/Editor AI; permission: m12.flashcard-ai (usulan permission); halaman: PG-054; transport: Inertia / API kandidat; route: GET /app/flashcards (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\FlashcardAiAction; input: ID objek (bila ada), draft kartu belajar; scope pengguna/tenant dari session; validasi: Validasi server: draft kartu belajar; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: draft kartu belajar berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-010-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/flashcards (halaman); endpoint mutasi perlu review, permission m12.flashcard-ai (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-010-T03 (Frontend & integrasi): Implementasikan halaman PG-054 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-010-T04 (QA & bukti): Verifikasi: Skenario valid: draft kartu belajar berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-011 — Voice tutor
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-011 Voice tutor (P1). Aktor: Peserta/Editor AI; permission: m12.voice-tutor (usulan permission); halaman: PG-014; transport: Inertia / API kandidat; route: GET /app/ai (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\VoiceTutorAction; input: ID objek (bila ada), percakapan opt-in; scope pengguna/tenant dari session; validasi: Validasi server: percakapan opt-in; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: percakapan opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-011-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/ai (halaman); endpoint mutasi perlu review, permission m12.voice-tutor (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-011-T03 (Frontend & integrasi): Implementasikan halaman PG-014 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-011-T04 (QA & bukti): Verifikasi: Skenario valid: percakapan opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-012 — Essay feedback
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-012 Essay feedback (P1). Aktor: Peserta/Editor AI; permission: m12.essay-feedback (usulan permission); halaman: PG-055; transport: Inertia / API kandidat; route: GET /app/assignments/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\EssayFeedbackAction; input: ID objek (bila ada), umpan balik berbasis rubrik; scope pengguna/tenant dari session; validasi: Validasi server: umpan balik berbasis rubrik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: umpan balik berbasis rubrik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-012-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/assignments/{id} (halaman); endpoint mutasi perlu review, permission m12.essay-feedback (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-012-T03 (Frontend & integrasi): Implementasikan halaman PG-055 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-012-T04 (QA & bukti): Verifikasi: Skenario valid: umpan balik berbasis rubrik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-014 — AI evaluation
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018

Kerjakan M12-014 AI evaluation (P1). Aktor: Peserta/Editor AI; permission: m12.ai-evaluation (usulan permission); halaman: PG-031; transport: Inertia / API kandidat; route: GET /admin/ai-and-adaptive (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\AiEvaluationAction; input: ID objek (bila ada), uji grounding dan kualitas; scope pengguna/tenant dari session; validasi: Validasi server: uji grounding dan kualitas; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: uji grounding dan kualitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-014-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /admin/ai-and-adaptive (halaman); endpoint mutasi perlu review, permission m12.ai-evaluation (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-014-T03 (Frontend & integrasi): Implementasikan halaman PG-031 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-014-T04 (QA & bukti): Verifikasi: Skenario valid: uji grounding dan kualitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-001 — Kompetensi
Sprint: S18 | Prioritas: P1 | Dependensi: M05-011

Kerjakan M13-001 Kompetensi (P1). Aktor: Peserta/Analis; permission: m13.kompetensi (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\KompetensiAction; input: ID objek (bila ada), pemetaan penguasaan per topik; scope pengguna/tenant dari session; validasi: Validasi server: pemetaan penguasaan per topik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: pemetaan penguasaan per topik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-001-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.kompetensi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-001-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-001-T04 (QA & bukti): Verifikasi: Skenario valid: pemetaan penguasaan per topik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M12-008 — Adaptive drill
Sprint: S18 | Prioritas: P1 | Dependensi: M01-002, M12-013, M12-015, M12-016, M12-017, M12-018, M13-001

Kerjakan M12-008 Adaptive drill (P1). Aktor: Peserta/Editor AI; permission: m12.adaptive-drill (usulan permission); halaman: PG-060; transport: Inertia / API kandidat; route: GET /app/drill (halaman); endpoint mutasi perlu review; action: App\Domain\Ai\AdaptiveDrillAction; input: ID objek (bila ada), pilih soal sesuai kelemahan; scope pengguna/tenant dari session; validasi: Validasi server: pilih soal sesuai kelemahan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif.; tabel: knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages. Acceptance: Skenario valid: pilih soal sesuai kelemahan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M12-008-T01 (Kontrak & data): Audit knowledge_sources, knowledge_chunks, ai_requests, ai_conversations, ai_messages, route GET /app/drill (halaman); endpoint mutasi perlu review, permission m12.adaptive-drill (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M12-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Kuota server, sumber tervalidasi, redaksi PII; tidak bocorkan kunci aktif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M12-008-T03 (Frontend & integrasi): Implementasikan halaman PG-060 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M12-008-T04 (QA & bukti): Verifikasi: Skenario valid: pilih soal sesuai kelemahan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-002 — Tren skor
Sprint: S18 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-002 Tren skor (P1). Aktor: Peserta/Analis; permission: m13.tren-skor (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\TrenSkorAction; input: ID objek (bila ada), bandingkan attempt sejenis; scope pengguna/tenant dari session; validasi: Validasi server: bandingkan attempt sejenis; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: bandingkan attempt sejenis berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-002-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.tren-skor (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-002-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-002-T04 (QA & bukti): Verifikasi: Skenario valid: bandingkan attempt sejenis berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-003 — Waktu soal
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-003 Waktu soal (P1). Aktor: Peserta/Analis; permission: m13.waktu-soal (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\WaktuSoalAction; input: ID objek (bila ada), analisis kecepatan; scope pengguna/tenant dari session; validasi: Validasi server: analisis kecepatan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: analisis kecepatan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-003-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.waktu-soal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-003-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-003-T04 (QA & bukti): Verifikasi: Skenario valid: analisis kecepatan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-004 — Pola kesalahan
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-004 Pola kesalahan (P1). Aktor: Peserta/Analis; permission: m13.pola-kesalahan (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\PolaKesalahanAction; input: ID objek (bila ada), kelompokkan miskonsepsi; scope pengguna/tenant dari session; validasi: Validasi server: kelompokkan miskonsepsi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: kelompokkan miskonsepsi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-004-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.pola-kesalahan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-004-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-004-T04 (QA & bukti): Verifikasi: Skenario valid: kelompokkan miskonsepsi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-005 — Persentil
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-005 Persentil (P1). Aktor: Peserta/Analis; permission: m13.persentil (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\PersentilAction; input: ID objek (bila ada), cohort dan ukuran sampel; scope pengguna/tenant dari session; validasi: Validasi server: cohort dan ukuran sampel; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: cohort dan ukuran sampel berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-005-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.persentil (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-005-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-005-T04 (QA & bukti): Verifikasi: Skenario valid: cohort dan ukuran sampel berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-006 — Readiness
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-006 Readiness (P1). Aktor: Peserta/Analis; permission: m13.readiness (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\ReadinessAction; input: ID objek (bila ada), indeks tervalidasi bukan peluang lolos; scope pengguna/tenant dari session; validasi: Validasi server: indeks tervalidasi bukan peluang lolos; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: indeks tervalidasi bukan peluang lolos berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-006-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.readiness (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-006-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-006-T04 (QA & bukti): Verifikasi: Skenario valid: indeks tervalidasi bukan peluang lolos berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-007 — Benchmark
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-007 Benchmark (P1). Aktor: Peserta/Analis; permission: m13.benchmark (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\BenchmarkAction; input: ID objek (bila ada), bandingkan kelompok relevan; scope pengguna/tenant dari session; validasi: Validasi server: bandingkan kelompok relevan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: bandingkan kelompok relevan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-007-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.benchmark (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-007-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-007-T04 (QA & bukti): Verifikasi: Skenario valid: bandingkan kelompok relevan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-008 — IRT
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-008 IRT (P1). Aktor: Peserta/Analis; permission: m13.irt (usulan permission); halaman: PG-032; transport: Inertia / API kandidat; route: GET /admin/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\IrtAction; input: ID objek (bila ada), kalibrasi bila data cukup; scope pengguna/tenant dari session; validasi: Validasi server: kalibrasi bila data cukup; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: kalibrasi bila data cukup berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-008-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /admin/analytics (halaman); endpoint mutasi perlu review, permission m13.irt (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-008-T03 (Frontend & integrasi): Implementasikan halaman PG-032 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-008-T04 (QA & bukti): Verifikasi: Skenario valid: kalibrasi bila data cukup berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-009 — Export rapor
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-009 Export rapor (P1). Aktor: Peserta/Analis; permission: m13.export-rapor (usulan permission); halaman: PG-010; transport: Inertia / API kandidat; route: GET /app/results/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\ExportRaporAction; input: ID objek (bila ada), PDF dan Excel; scope pengguna/tenant dari session; validasi: Validasi server: PDF dan Excel; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: PDF dan Excel berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-009-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/results/{id} (halaman); endpoint mutasi perlu review, permission m13.export-rapor (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-009-T03 (Frontend & integrasi): Implementasikan halaman PG-010 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-009-T04 (QA & bukti): Verifikasi: Skenario valid: PDF dan Excel berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-010 — Learning funnel
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-010 Learning funnel (P1). Aktor: Peserta/Analis; permission: m13.learning-funnel (usulan permission); halaman: PG-032; transport: Inertia / API kandidat; route: GET /admin/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\LearningFunnelAction; input: ID objek (bila ada), aktivitas menuju penyelesaian; scope pengguna/tenant dari session; validasi: Validasi server: aktivitas menuju penyelesaian; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: aktivitas menuju penyelesaian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-010-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /admin/analytics (halaman); endpoint mutasi perlu review, permission m13.learning-funnel (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-010-T03 (Frontend & integrasi): Implementasikan halaman PG-032 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-010-T04 (QA & bukti): Verifikasi: Skenario valid: aktivitas menuju penyelesaian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M13-011 — Rekomendasi
Sprint: S19 | Prioritas: P1 | Dependensi: M05-011, M13-001

Kerjakan M13-011 Rekomendasi (P1). Aktor: Peserta/Analis; permission: m13.rekomendasi (usulan permission); halaman: PG-059; transport: Inertia / API kandidat; route: GET /app/analytics (halaman); endpoint mutasi perlu review; action: App\Domain\Analytics\RekomendasiAction; input: ID objek (bila ada), prioritas perbaikan; scope pengguna/tenant dari session; validasi: Validasi server: prioritas perbaikan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model.; tabel: competency_stats, readiness_scores, item_statistics. Acceptance: Skenario valid: prioritas perbaikan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M13-011-T01 (Kontrak & data): Audit competency_stats, readiness_scores, item_statistics, route GET /app/analytics (halaman); endpoint mutasi perlu review, permission m13.rekomendasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M13-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Gunakan cohort sebanding; tampilkan ukuran sampel dan versi model. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M13-011-T03 (Frontend & integrasi): Implementasikan halaman PG-059 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M13-011-T04 (QA & bukti): Verifikasi: Skenario valid: prioritas perbaikan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-001 — XP
Sprint: S19 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M14-001 XP (P2). Aktor: Peserta/Admin; permission: m14.xp (usulan permission); halaman: PG-061; transport: Inertia / API kandidat; route: GET /app/achievements (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\XpAction; input: ID objek (bila ada), aturan per aktivitas valid; scope pengguna/tenant dari session; validasi: Validasi server: aturan per aktivitas valid; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: aturan per aktivitas valid berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-001-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/achievements (halaman); endpoint mutasi perlu review, permission m14.xp (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-001-T03 (Frontend & integrasi): Implementasikan halaman PG-061 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-001-T04 (QA & bukti): Verifikasi: Skenario valid: aturan per aktivitas valid berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-002 — Streak
Sprint: S20 | Prioritas: P2 | Dependensi: M01-002, M14-001

Kerjakan M14-002 Streak (P2). Aktor: Peserta/Admin; permission: m14.streak (usulan permission); halaman: PG-061; transport: Inertia / API kandidat; route: GET /app/achievements (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\StreakAction; input: ID objek (bila ada), hari belajar berdasarkan zona waktu; scope pengguna/tenant dari session; validasi: Validasi server: hari belajar berdasarkan zona waktu; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: hari belajar berdasarkan zona waktu berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-002-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/achievements (halaman); endpoint mutasi perlu review, permission m14.streak (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-002-T03 (Frontend & integrasi): Implementasikan halaman PG-061 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-002-T04 (QA & bukti): Verifikasi: Skenario valid: hari belajar berdasarkan zona waktu berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-003 — Achievement
Sprint: S20 | Prioritas: P2 | Dependensi: M01-002, M14-001

Kerjakan M14-003 Achievement (P2). Aktor: Peserta/Admin; permission: m14.achievement (usulan permission); halaman: PG-061; transport: Inertia / API kandidat; route: GET /app/achievements (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\AchievementAction; input: ID objek (bila ada), syarat pencapaian; scope pengguna/tenant dari session; validasi: Validasi server: syarat pencapaian; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: syarat pencapaian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-003-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/achievements (halaman); endpoint mutasi perlu review, permission m14.achievement (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-003-T03 (Frontend & integrasi): Implementasikan halaman PG-061 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-003-T04 (QA & bukti): Verifikasi: Skenario valid: syarat pencapaian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-004 — Daily mission
Sprint: S20 | Prioritas: P2 | Dependensi: M01-002, M14-001

Kerjakan M14-004 Daily mission (P2). Aktor: Peserta/Admin; permission: m14.daily-mission (usulan permission); halaman: PG-061; transport: Inertia / API kandidat; route: GET /app/achievements (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\DailyMissionAction; input: ID objek (bila ada), tantangan harian; scope pengguna/tenant dari session; validasi: Validasi server: tantangan harian; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: tantangan harian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-004-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/achievements (halaman); endpoint mutasi perlu review, permission m14.daily-mission (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-004-T03 (Frontend & integrasi): Implementasikan halaman PG-061 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-004-T04 (QA & bukti): Verifikasi: Skenario valid: tantangan harian berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-005 — Duel quiz
Sprint: S20 | Prioritas: P2 | Dependensi: M01-002, M14-001

Kerjakan M14-005 Duel quiz (P2). Aktor: Peserta/Admin; permission: m14.duel-quiz (usulan permission); halaman: PG-063; transport: Inertia / API kandidat; route: GET /app/events (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\DuelQuizAction; input: ID objek (bila ada), matchmaking dan aturan adil; scope pengguna/tenant dari session; validasi: Validasi server: matchmaking dan aturan adil; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: matchmaking dan aturan adil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-005-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/events (halaman); endpoint mutasi perlu review, permission m14.duel-quiz (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-005-T03 (Frontend & integrasi): Implementasikan halaman PG-063 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-005-T04 (QA & bukti): Verifikasi: Skenario valid: matchmaking dan aturan adil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-006 — Leaderboard
Sprint: S20 | Prioritas: P2 | Dependensi: M01-002, M14-001

Kerjakan M14-006 Leaderboard (P2). Aktor: Peserta/Admin; permission: m14.leaderboard (usulan permission); halaman: PG-062; transport: Inertia / API kandidat; route: GET /app/leaderboard (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\LeaderboardAction; input: ID objek (bila ada), opt-in nama samaran; scope pengguna/tenant dari session; validasi: Validasi server: opt-in nama samaran; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: opt-in nama samaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-006-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/leaderboard (halaman); endpoint mutasi perlu review, permission m14.leaderboard (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-006-T03 (Frontend & integrasi): Implementasikan halaman PG-062 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-006-T04 (QA & bukti): Verifikasi: Skenario valid: opt-in nama samaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-007 — Reward
Sprint: S20 | Prioritas: P2 | Dependensi: M01-002, M14-001

Kerjakan M14-007 Reward (P2). Aktor: Peserta/Admin; permission: m14.reward (usulan permission); halaman: PG-061; transport: Inertia / API kandidat; route: GET /app/achievements (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\RewardAction; input: ID objek (bila ada), penukaran poin dan kuota; scope pengguna/tenant dari session; validasi: Validasi server: penukaran poin dan kuota; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: penukaran poin dan kuota berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-007-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/achievements (halaman); endpoint mutasi perlu review, permission m14.reward (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-007-T03 (Frontend & integrasi): Implementasikan halaman PG-061 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-007-T04 (QA & bukti): Verifikasi: Skenario valid: penukaran poin dan kuota berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M14-008 — Turnamen
Sprint: S20 | Prioritas: P2 | Dependensi: M01-002, M14-001

Kerjakan M14-008 Turnamen (P2). Aktor: Peserta/Admin; permission: m14.turnamen (usulan permission); halaman: PG-063; transport: Inertia / API kandidat; route: GET /app/events (halaman); endpoint mutasi perlu review; action: App\Domain\Gamification\TurnamenAction; input: ID objek (bila ada), babak dan hasil; scope pengguna/tenant dari session; validasi: Validasi server: babak dan hasil; cek format, batas, referensi aktif dan izin tindakan.; aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent.; tabel: achievements, user_achievements, xp_events, challenges, challenge_entries. Acceptance: Skenario valid: babak dan hasil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M14-008-T01 (Kontrak & data): Audit achievements, user_achievements, xp_events, challenges, challenge_entries, route GET /app/events (halaman); endpoint mutasi perlu review, permission m14.turnamen (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M14-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Poin hanya dari aktivitas sah; ledger dan klaim idempotent. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M14-008-T03 (Frontend & integrasi): Implementasikan halaman PG-063 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M14-008-T04 (QA & bukti): Verifikasi: Skenario valid: babak dan hasil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-001 — Leads
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-001 Leads (P2). Aktor: Marketing/CS/Affiliate; permission: m15.leads (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\LeadsAction; input: ID objek (bila ada), segmentasi dan consent; scope pengguna/tenant dari session; validasi: Validasi server: segmentasi dan consent; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: segmentasi dan consent berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-001-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.leads (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-001-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-001-T04 (QA & bukti): Verifikasi: Skenario valid: segmentasi dan consent berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-002 — Pipeline
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007, M15-001

Kerjakan M15-002 Pipeline (P2). Aktor: Marketing/CS/Affiliate; permission: m15.pipeline (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\PipelineAction; input: ID objek (bila ada), status calon pelanggan; scope pengguna/tenant dari session; validasi: Validasi server: status calon pelanggan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: status calon pelanggan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-002-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.pipeline (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-002-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-002-T04 (QA & bukti): Verifikasi: Skenario valid: status calon pelanggan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-003 — Campaign
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007, M11-005, M15-001

Kerjakan M15-003 Campaign (P2). Aktor: Marketing/CS/Affiliate; permission: m15.campaign (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\CampaignAction; input: ID objek (bila ada), jadwal target dan kanal; scope pengguna/tenant dari session; validasi: Validasi server: jadwal target dan kanal; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: jadwal target dan kanal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-003-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.campaign (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-003-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-003-T04 (QA & bukti): Verifikasi: Skenario valid: jadwal target dan kanal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-004 — Abandoned cart
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007, M07-003

Kerjakan M15-004 Abandoned cart (P2). Aktor: Marketing/CS/Affiliate; permission: m15.abandoned-cart (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\AbandonedCartAction; input: ID objek (bila ada), reminder opt-in; scope pengguna/tenant dari session; validasi: Validasi server: reminder opt-in; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: reminder opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-004-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.abandoned-cart (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-004-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-004-T04 (QA & bukti): Verifikasi: Skenario valid: reminder opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-005 — A/B test
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-005 A/B test (P2). Aktor: Marketing/CS/Affiliate; permission: m15.a-b-test (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\ABTestAction; input: ID objek (bila ada), alokasi eksperimen; scope pengguna/tenant dari session; validasi: Validasi server: alokasi eksperimen; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: alokasi eksperimen berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-005-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.a-b-test (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-005-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-005-T04 (QA & bukti): Verifikasi: Skenario valid: alokasi eksperimen berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-006 — UTM
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-006 UTM (P2). Aktor: Marketing/CS/Affiliate; permission: m15.utm (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\UtmAction; input: ID objek (bila ada), atribusi konversi; scope pengguna/tenant dari session; validasi: Validasi server: atribusi konversi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: atribusi konversi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-006-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.utm (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-006-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-006-T04 (QA & bukti): Verifikasi: Skenario valid: atribusi konversi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-007 — Retention
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-007 Retention (P2). Aktor: Marketing/CS/Affiliate; permission: m15.retention (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\RetentionAction; input: ID objek (bila ada), cohort dan churn; scope pengguna/tenant dari session; validasi: Validasi server: cohort dan churn; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: cohort dan churn berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-007-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.retention (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-007-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-007-T04 (QA & bukti): Verifikasi: Skenario valid: cohort dan churn berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-008 — Ticket
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-008 Ticket (P2). Aktor: Marketing/CS/Affiliate; permission: m15.ticket (usulan permission); halaman: PG-077; transport: Inertia / API kandidat; route: GET /app/support (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\TicketAction; input: ID objek (bila ada), prioritas SLA dan eskalasi; scope pengguna/tenant dari session; validasi: Validasi server: prioritas SLA dan eskalasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: prioritas SLA dan eskalasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-008-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /app/support (halaman); endpoint mutasi perlu review, permission m15.ticket (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-008-T03 (Frontend & integrasi): Implementasikan halaman PG-077 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-008-T04 (QA & bukti): Verifikasi: Skenario valid: prioritas SLA dan eskalasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-009 — CSAT
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-009 CSAT (P2). Aktor: Marketing/CS/Affiliate; permission: m15.csat (usulan permission); halaman: PG-077; transport: Inertia / API kandidat; route: GET /app/support (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\CsatAction; input: ID objek (bila ada), survei layanan; scope pengguna/tenant dari session; validasi: Validasi server: survei layanan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: survei layanan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-009-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /app/support (halaman); endpoint mutasi perlu review, permission m15.csat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-009-T03 (Frontend & integrasi): Implementasikan halaman PG-077 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-009-T04 (QA & bukti): Verifikasi: Skenario valid: survei layanan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-010 — Unsubscribe
Sprint: S21 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-010 Unsubscribe (P2). Aktor: Marketing/CS/Affiliate; permission: m15.unsubscribe (usulan permission); halaman: PG-018; transport: Inertia / API kandidat; route: GET /app/settings (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\UnsubscribeAction; input: ID objek (bila ada), berhenti pesan promosi; scope pengguna/tenant dari session; validasi: Validasi server: berhenti pesan promosi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: berhenti pesan promosi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-010-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /app/settings (halaman); endpoint mutasi perlu review, permission m15.unsubscribe (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-010-T03 (Frontend & integrasi): Implementasikan halaman PG-018 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-010-T04 (QA & bukti): Verifikasi: Skenario valid: berhenti pesan promosi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-011 — Referral
Sprint: S22 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-011 Referral (P2). Aktor: Marketing/CS/Affiliate; permission: m15.referral (usulan permission); halaman: PG-078; transport: Inertia / API kandidat; route: GET /app/referral (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\ReferralAction; input: ID objek (bila ada), link dan kode unik; scope pengguna/tenant dari session; validasi: Validasi server: link dan kode unik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: link dan kode unik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-011-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /app/referral (halaman); endpoint mutasi perlu review, permission m15.referral (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-011-T03 (Frontend & integrasi): Implementasikan halaman PG-078 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-011-T04 (QA & bukti): Verifikasi: Skenario valid: link dan kode unik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-012 — Affiliate
Sprint: S22 | Prioritas: P2 | Dependensi: M01-007, M15-011

Kerjakan M15-012 Affiliate (P2). Aktor: Marketing/CS/Affiliate; permission: m15.affiliate (usulan permission); halaman: PG-083; transport: Inertia / API kandidat; route: GET /affiliate (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\AffiliateAction; input: ID objek (bila ada), komisi transaksi valid; scope pengguna/tenant dari session; validasi: Validasi server: komisi transaksi valid; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: komisi transaksi valid berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-012-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /affiliate (halaman); endpoint mutasi perlu review, permission m15.affiliate (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-012-T03 (Frontend & integrasi): Implementasikan halaman PG-083 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-012-T04 (QA & bukti): Verifikasi: Skenario valid: komisi transaksi valid berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-014 — Fraud
Sprint: S22 | Prioritas: P2 | Dependensi: M01-007

Kerjakan M15-014 Fraud (P2). Aktor: Marketing/CS/Affiliate; permission: m15.fraud (usulan permission); halaman: PG-034; transport: Inertia / API kandidat; route: GET /admin/marketing-crm (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\FraudAction; input: ID objek (bila ada), flag self-referral dan abuse; scope pengguna/tenant dari session; validasi: Validasi server: flag self-referral dan abuse; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: flag self-referral dan abuse berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-014-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /admin/marketing-crm (halaman); endpoint mutasi perlu review, permission m15.fraud (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-014-T03 (Frontend & integrasi): Implementasikan halaman PG-034 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-014-T04 (QA & bukti): Verifikasi: Skenario valid: flag self-referral dan abuse berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M15-013 — Payout
Sprint: S22 | Prioritas: P2 | Dependensi: M01-007, M15-012, M15-014

Kerjakan M15-013 Payout (P2). Aktor: Marketing/CS/Affiliate; permission: m15.payout (usulan permission); halaman: PG-083; transport: Inertia / API kandidat; route: GET /affiliate (halaman); endpoint mutasi perlu review; action: App\Domain\Growth\PayoutAction; input: ID objek (bila ada), approval dan rekonsiliasi; scope pengguna/tenant dari session; validasi: Validasi server: approval dan rekonsiliasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope akses, consent promosi dan audit komisi.; tabel: affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts. Acceptance: Skenario valid: approval dan rekonsiliasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M15-013-T01 (Kontrak & data): Audit affiliate_links, commissions, campaigns, leads, tickets, ticket_messages, payouts, route GET /affiliate (halaman); endpoint mutasi perlu review, permission m15.payout (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M15-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope akses, consent promosi dan audit komisi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M15-013-T03 (Frontend & integrasi): Implementasikan halaman PG-083 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M15-013-T04 (QA & bukti): Verifikasi: Skenario valid: approval dan rekonsiliasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-001 — Verifikasi kreator
Sprint: S22 | Prioritas: P2 | Dependensi: M07-011

Kerjakan M16-001 Verifikasi kreator (P2). Aktor: Mentor/Kreator/Admin; permission: m16.verifikasi-kreator (usulan permission); halaman: PG-035; transport: Inertia / API kandidat; route: GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\VerifikasiKreatorAction; input: ID objek (bila ada), review identitas dan kompetensi; scope pengguna/tenant dari session; validasi: Validasi server: review identitas dan kompetensi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: review identitas dan kompetensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-001-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review, permission m16.verifikasi-kreator (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-001-T03 (Frontend & integrasi): Implementasikan halaman PG-035 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-001-T04 (QA & bukti): Verifikasi: Skenario valid: review identitas dan kompetensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-002 — Listing
Sprint: S22 | Prioritas: P2 | Dependensi: M07-011, M16-001

Kerjakan M16-002 Listing (P2). Aktor: Mentor/Kreator/Admin; permission: m16.listing (usulan permission); halaman: PG-070; transport: Inertia / API kandidat; route: GET /app/marketplace (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\ListingAction; input: ID objek (bila ada), kurasi produk dan lisensi; scope pengguna/tenant dari session; validasi: Validasi server: kurasi produk dan lisensi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: kurasi produk dan lisensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-002-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /app/marketplace (halaman); endpoint mutasi perlu review, permission m16.listing (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-002-T03 (Frontend & integrasi): Implementasikan halaman PG-070 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-002-T04 (QA & bukti): Verifikasi: Skenario valid: kurasi produk dan lisensi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-003 — Booking
Sprint: S22 | Prioritas: P2 | Dependensi: M07-011, M16-001, M16-002

Kerjakan M16-003 Booking (P2). Aktor: Mentor/Kreator/Admin; permission: m16.booking (usulan permission); halaman: PG-069; transport: HTTP; route: POST /api/v1/mentor-slots/{id}/bookings; action: App\Domain\Marketplace\BookMentor; input: ID objek (bila ada), slot mentor dan timezone; scope pengguna/tenant dari session; validasi: Validasi server: slot mentor dan timezone; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, orders. Acceptance: Skenario valid: slot mentor dan timezone berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-003-T01 (Kontrak & data): Audit mentor_slots, bookings, orders, route POST /api/v1/mentor-slots/{id}/bookings, permission m16.booking (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-003-T03 (Frontend & integrasi): Implementasikan halaman PG-069 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-003-T04 (QA & bukti): Verifikasi: Skenario valid: slot mentor dan timezone berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-004 — Reschedule
Sprint: S22 | Prioritas: P2 | Dependensi: M07-011, M16-001, M16-003

Kerjakan M16-004 Reschedule (P2). Aktor: Mentor/Kreator/Admin; permission: m16.reschedule (usulan permission); halaman: PG-069; transport: Inertia / API kandidat; route: GET /app/mentors/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\RescheduleAction; input: ID objek (bila ada), aturan pembatalan; scope pengguna/tenant dari session; validasi: Validasi server: aturan pembatalan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: aturan pembatalan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-004-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /app/mentors/{id} (halaman); endpoint mutasi perlu review, permission m16.reschedule (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-004-T03 (Frontend & integrasi): Implementasikan halaman PG-069 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-004-T04 (QA & bukti): Verifikasi: Skenario valid: aturan pembatalan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-005 — Mentoring plan
Sprint: S22 | Prioritas: P2 | Dependensi: M07-011, M16-001, M16-003

Kerjakan M16-005 Mentoring plan (P2). Aktor: Mentor/Kreator/Admin; permission: m16.mentoring-plan (usulan permission); halaman: PG-069; transport: Inertia / API kandidat; route: GET /app/mentors/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\MentoringPlanAction; input: ID objek (bila ada), target dan laporan; scope pengguna/tenant dari session; validasi: Validasi server: target dan laporan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: target dan laporan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-005-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /app/mentors/{id} (halaman); endpoint mutasi perlu review, permission m16.mentoring-plan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-005-T03 (Frontend & integrasi): Implementasikan halaman PG-069 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-005-T04 (QA & bukti): Verifikasi: Skenario valid: target dan laporan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-006 — Review
Sprint: S22 | Prioritas: P2 | Dependensi: M07-011, M16-001

Kerjakan M16-006 Review (P2). Aktor: Mentor/Kreator/Admin; permission: m16.review (usulan permission); halaman: PG-069; transport: Inertia / API kandidat; route: GET /app/mentors/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\ReviewAction; input: ID objek (bila ada), ulasan pembeli terverifikasi; scope pengguna/tenant dari session; validasi: Validasi server: ulasan pembeli terverifikasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: ulasan pembeli terverifikasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-006-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /app/mentors/{id} (halaman); endpoint mutasi perlu review, permission m16.review (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-006-T03 (Frontend & integrasi): Implementasikan halaman PG-069 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-006-T04 (QA & bukti): Verifikasi: Skenario valid: ulasan pembeli terverifikasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-007 — Revenue share
Sprint: S23 | Prioritas: P2 | Dependensi: M07-011, M16-001

Kerjakan M16-007 Revenue share (P2). Aktor: Mentor/Kreator/Admin; permission: m16.revenue-share (usulan permission); halaman: PG-035; transport: Inertia / API kandidat; route: GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\RevenueShareAction; input: ID objek (bila ada), ledger komisi; scope pengguna/tenant dari session; validasi: Validasi server: ledger komisi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: ledger komisi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-007-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review, permission m16.revenue-share (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-007-T03 (Frontend & integrasi): Implementasikan halaman PG-035 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-007-T04 (QA & bukti): Verifikasi: Skenario valid: ledger komisi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-008 — Dispute
Sprint: S23 | Prioritas: P2 | Dependensi: M07-011, M16-001

Kerjakan M16-008 Dispute (P2). Aktor: Mentor/Kreator/Admin; permission: m16.dispute (usulan permission); halaman: PG-077; transport: Inertia / API kandidat; route: GET /app/support (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\DisputeAction; input: ID objek (bila ada), alur sengketa dan bukti; scope pengguna/tenant dari session; validasi: Validasi server: alur sengketa dan bukti; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: alur sengketa dan bukti berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-008-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /app/support (halaman); endpoint mutasi perlu review, permission m16.dispute (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-008-T03 (Frontend & integrasi): Implementasikan halaman PG-077 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-008-T04 (QA & bukti): Verifikasi: Skenario valid: alur sengketa dan bukti berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-009 — Payout kreator
Sprint: S23 | Prioritas: P2 | Dependensi: M07-011, M16-001, M16-007

Kerjakan M16-009 Payout kreator (P2). Aktor: Mentor/Kreator/Admin; permission: m16.payout-kreator (usulan permission); halaman: PG-035; transport: Inertia / API kandidat; route: GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\PayoutKreatorAction; input: ID objek (bila ada), rekonsiliasi dan approval; scope pengguna/tenant dari session; validasi: Validasi server: rekonsiliasi dan approval; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: rekonsiliasi dan approval berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-009-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review, permission m16.payout-kreator (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-009-T03 (Frontend & integrasi): Implementasikan halaman PG-035 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-009-T04 (QA & bukti): Verifikasi: Skenario valid: rekonsiliasi dan approval berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M16-010 — Moderasi produk
Sprint: S23 | Prioritas: P2 | Dependensi: M07-011, M16-001

Kerjakan M16-010 Moderasi produk (P2). Aktor: Mentor/Kreator/Admin; permission: m16.moderasi-produk (usulan permission); halaman: PG-035; transport: Inertia / API kandidat; route: GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review; action: App\Domain\Marketplace\ModerasiProdukAction; input: ID objek (bila ada), review sebelum tayang; scope pengguna/tenant dari session; validasi: Validasi server: review sebelum tayang; cek format, batas, referensi aktif dan izin tindakan.; aturan: Verifikasi kreator, konflik slot dan persetujuan payout.; tabel: mentor_slots, bookings, creator_products, product_reviews. Acceptance: Skenario valid: review sebelum tayang berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M16-010-T01 (Kontrak & data): Audit mentor_slots, bookings, creator_products, product_reviews, route GET /admin/marketplace-and-mentoring (halaman); endpoint mutasi perlu review, permission m16.moderasi-produk (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M16-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Verifikasi kreator, konflik slot dan persetujuan payout. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M16-010-T03 (Frontend & integrasi): Implementasikan halaman PG-035 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M16-010-T04 (QA & bukti): Verifikasi: Skenario valid: review sebelum tayang berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M17-001 — Event builder
Sprint: S23 | Prioritas: P2 | Dependensi: M05-002

Kerjakan M17-001 Event builder (P2). Aktor: Peserta/Admin event; permission: m17.event-builder (usulan permission); halaman: PG-036; transport: Inertia / API kandidat; route: GET /admin/event (halaman); endpoint mutasi perlu review; action: App\Domain\Event\EventBuilderAction; input: ID objek (bila ada), jadwal tiket dan kapasitas; scope pengguna/tenant dari session; validasi: Validasi server: jadwal tiket dan kapasitas; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut.; tabel: events, event_entries. Acceptance: Skenario valid: jadwal tiket dan kapasitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M17-001-T01 (Kontrak & data): Audit events, event_entries, route GET /admin/event (halaman); endpoint mutasi perlu review, permission m17.event-builder (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M17-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M17-001-T03 (Frontend & integrasi): Implementasikan halaman PG-036 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M17-001-T04 (QA & bukti): Verifikasi: Skenario valid: jadwal tiket dan kapasitas berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M17-002 — Waiting room
Sprint: S23 | Prioritas: P2 | Dependensi: M05-002, M17-001

Kerjakan M17-002 Waiting room (P2). Aktor: Peserta/Admin event; permission: m17.waiting-room (usulan permission); halaman: PG-064; transport: Inertia / API kandidat; route: GET /app/events/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Event\WaitingRoomAction; input: ID objek (bila ada), antrean akses terkontrol; scope pengguna/tenant dari session; validasi: Validasi server: antrean akses terkontrol; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut.; tabel: events, event_entries. Acceptance: Skenario valid: antrean akses terkontrol berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M17-002-T01 (Kontrak & data): Audit events, event_entries, route GET /app/events/{id} (halaman); endpoint mutasi perlu review, permission m17.waiting-room (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M17-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M17-002-T03 (Frontend & integrasi): Implementasikan halaman PG-064 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M17-002-T04 (QA & bukti): Verifikasi: Skenario valid: antrean akses terkontrol berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M17-003 — Sesi massal
Sprint: S23 | Prioritas: P2 | Dependensi: M05-002, M05-021, M17-001

Kerjakan M17-003 Sesi massal (P2). Aktor: Peserta/Admin event; permission: m17.sesi-massal (usulan permission); halaman: PG-036; transport: Inertia / API kandidat; route: GET /admin/event (halaman); endpoint mutasi perlu review; action: App\Domain\Event\SesiMassalAction; input: ID objek (bila ada), alokasi peserta; scope pengguna/tenant dari session; validasi: Validasi server: alokasi peserta; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut.; tabel: events, event_entries. Acceptance: Skenario valid: alokasi peserta berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M17-003-T01 (Kontrak & data): Audit events, event_entries, route GET /admin/event (halaman); endpoint mutasi perlu review, permission m17.sesi-massal (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M17-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M17-003-T03 (Frontend & integrasi): Implementasikan halaman PG-036 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M17-003-T04 (QA & bukti): Verifikasi: Skenario valid: alokasi peserta berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M17-004 — Sponsor
Sprint: S23 | Prioritas: P2 | Dependensi: M05-002, M17-001

Kerjakan M17-004 Sponsor (P2). Aktor: Peserta/Admin event; permission: m17.sponsor (usulan permission); halaman: PG-036; transport: Inertia / API kandidat; route: GET /admin/event (halaman); endpoint mutasi perlu review; action: App\Domain\Event\SponsorAction; input: ID objek (bila ada), metadata kampanye; scope pengguna/tenant dari session; validasi: Validasi server: metadata kampanye; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut.; tabel: events, event_entries. Acceptance: Skenario valid: metadata kampanye berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M17-004-T01 (Kontrak & data): Audit events, event_entries, route GET /admin/event (halaman); endpoint mutasi perlu review, permission m17.sponsor (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M17-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M17-004-T03 (Frontend & integrasi): Implementasikan halaman PG-036 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M17-004-T04 (QA & bukti): Verifikasi: Skenario valid: metadata kampanye berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M17-005 — Hadiah
Sprint: S23 | Prioritas: P2 | Dependensi: M05-002, M17-001

Kerjakan M17-005 Hadiah (P2). Aktor: Peserta/Admin event; permission: m17.hadiah (usulan permission); halaman: PG-064; transport: Inertia / API kandidat; route: GET /app/events/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Event\HadiahAction; input: ID objek (bila ada), aturan dan verifikasi; scope pengguna/tenant dari session; validasi: Validasi server: aturan dan verifikasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut.; tabel: events, event_entries. Acceptance: Skenario valid: aturan dan verifikasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M17-005-T01 (Kontrak & data): Audit events, event_entries, route GET /app/events/{id} (halaman); endpoint mutasi perlu review, permission m17.hadiah (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M17-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M17-005-T03 (Frontend & integrasi): Implementasikan halaman PG-064 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M17-005-T04 (QA & bukti): Verifikasi: Skenario valid: aturan dan verifikasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M17-006 — Sertifikat event
Sprint: S23 | Prioritas: P2 | Dependensi: M05-002, M17-001

Kerjakan M17-006 Sertifikat event (P2). Aktor: Peserta/Admin event; permission: m17.sertifikat-event (usulan permission); halaman: PG-064; transport: Inertia / API kandidat; route: GET /app/events/{id} (halaman); endpoint mutasi perlu review; action: App\Domain\Event\SertifikatEventAction; input: ID objek (bila ada), verifikasi kode; scope pengguna/tenant dari session; validasi: Validasi server: verifikasi kode; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut.; tabel: events, event_entries. Acceptance: Skenario valid: verifikasi kode berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M17-006-T01 (Kontrak & data): Audit events, event_entries, route GET /app/events/{id} (halaman); endpoint mutasi perlu review, permission m17.sertifikat-event (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M17-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M17-006-T03 (Frontend & integrasi): Implementasikan halaman PG-064 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M17-006-T04 (QA & bukti): Verifikasi: Skenario valid: verifikasi kode berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M17-007 — Laporan event
Sprint: S24 | Prioritas: P2 | Dependensi: M05-002, M17-001

Kerjakan M17-007 Laporan event (P2). Aktor: Peserta/Admin event; permission: m17.laporan-event (usulan permission); halaman: PG-036; transport: Inertia / API kandidat; route: GET /admin/event (halaman); endpoint mutasi perlu review; action: App\Domain\Event\LaporanEventAction; input: ID objek (bila ada), partisipasi dan hasil; scope pengguna/tenant dari session; validasi: Validasi server: partisipasi dan hasil; cek format, batas, referensi aktif dan izin tindakan.; aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut.; tabel: events, event_entries. Acceptance: Skenario valid: partisipasi dan hasil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M17-007-T01 (Kontrak & data): Audit events, event_entries, route GET /admin/event (halaman); endpoint mutasi perlu review, permission m17.laporan-event (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M17-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Cek kapasitas dan jadwal secara atomik; sertifikat dapat dicabut. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M17-007-T03 (Frontend & integrasi): Implementasikan halaman PG-036 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M17-007-T04 (QA & bukti): Verifikasi: Skenario valid: partisipasi dan hasil berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-001 — Info seleksi
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-001 Info seleksi (P2). Aktor: Peserta/Editor karier; permission: m18.info-seleksi (usulan permission); halaman: PG-015; transport: Inertia / API kandidat; route: GET /app/career (halaman); endpoint mutasi perlu review; action: App\Domain\Career\InfoSeleksiAction; input: ID objek (bila ada), sumber resmi tanggal update; scope pengguna/tenant dari session; validasi: Validasi server: sumber resmi tanggal update; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: sumber resmi tanggal update berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-001-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career (halaman); endpoint mutasi perlu review, permission m18.info-seleksi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-001-T03 (Frontend & integrasi): Implementasikan halaman PG-015 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-001-T04 (QA & bukti): Verifikasi: Skenario valid: sumber resmi tanggal update berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-002 — Formasi explorer
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-002 Formasi explorer (P2). Aktor: Peserta/Editor karier; permission: m18.formasi-explorer (usulan permission); halaman: PG-071; transport: Inertia / API kandidat; route: GET /app/career/formasi (halaman); endpoint mutasi perlu review; action: App\Domain\Career\FormasiExplorerAction; input: ID objek (bila ada), filter pendidikan lokasi instansi; scope pengguna/tenant dari session; validasi: Validasi server: filter pendidikan lokasi instansi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: filter pendidikan lokasi instansi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-002-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/formasi (halaman); endpoint mutasi perlu review, permission m18.formasi-explorer (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-002-T03 (Frontend & integrasi): Implementasikan halaman PG-071 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-002-T04 (QA & bukti): Verifikasi: Skenario valid: filter pendidikan lokasi instansi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-003 — Perbandingan formasi
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002, M18-002

Kerjakan M18-003 Perbandingan formasi (P2). Aktor: Peserta/Editor karier; permission: m18.perbandingan-formasi (usulan permission); halaman: PG-072; transport: Inertia / API kandidat; route: GET /app/career/compare (halaman); endpoint mutasi perlu review; action: App\Domain\Career\PerbandinganFormasiAction; input: ID objek (bila ada), bandingkan syarat; scope pengguna/tenant dari session; validasi: Validasi server: bandingkan syarat; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: bandingkan syarat berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-003-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/compare (halaman); endpoint mutasi perlu review, permission m18.perbandingan-formasi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-003-T03 (Frontend & integrasi): Implementasikan halaman PG-072 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-003-T04 (QA & bukti): Verifikasi: Skenario valid: bandingkan syarat berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-004 — Eligibility
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002, M18-002

Kerjakan M18-004 Eligibility (P2). Aktor: Peserta/Editor karier; permission: m18.eligibility (usulan permission); halaman: PG-071; transport: Inertia / API kandidat; route: GET /app/career/formasi (halaman); endpoint mutasi perlu review; action: App\Domain\Career\EligibilityAction; input: ID objek (bila ada), cek indikatif bukan keputusan resmi; scope pengguna/tenant dari session; validasi: Validasi server: cek indikatif bukan keputusan resmi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: cek indikatif bukan keputusan resmi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-004-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/formasi (halaman); endpoint mutasi perlu review, permission m18.eligibility (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-004-T03 (Frontend & integrasi): Implementasikan halaman PG-071 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-004-T04 (QA & bukti): Verifikasi: Skenario valid: cek indikatif bukan keputusan resmi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-005 — Checklist dokumen
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-005 Checklist dokumen (P2). Aktor: Peserta/Editor karier; permission: m18.checklist-dokumen (usulan permission); halaman: PG-075; transport: Inertia / API kandidat; route: GET /app/career/applications (halaman); endpoint mutasi perlu review; action: App\Domain\Career\ChecklistDokumenAction; input: ID objek (bila ada), status kelengkapan; scope pengguna/tenant dari session; validasi: Validasi server: status kelengkapan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: status kelengkapan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-005-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/applications (halaman); endpoint mutasi perlu review, permission m18.checklist-dokumen (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-005-T03 (Frontend & integrasi): Implementasikan halaman PG-075 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-005-T04 (QA & bukti): Verifikasi: Skenario valid: status kelengkapan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-006 — CV builder
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-006 CV builder (P2). Aktor: Peserta/Editor karier; permission: m18.cv-builder (usulan permission); halaman: PG-073; transport: Inertia / API kandidat; route: GET /app/career/cv (halaman); endpoint mutasi perlu review; action: App\Domain\Career\CvBuilderAction; input: ID objek (bila ada), template dan ekspor; scope pengguna/tenant dari session; validasi: Validasi server: template dan ekspor; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: template dan ekspor berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-006-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/cv (halaman); endpoint mutasi perlu review, permission m18.cv-builder (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-006-T03 (Frontend & integrasi): Implementasikan halaman PG-073 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-006-T04 (QA & bukti): Verifikasi: Skenario valid: template dan ekspor berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-007 — ATS checker
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002, M18-006

Kerjakan M18-007 ATS checker (P2). Aktor: Peserta/Editor karier; permission: m18.ats-checker (usulan permission); halaman: PG-073; transport: Inertia / API kandidat; route: GET /app/career/cv (halaman); endpoint mutasi perlu review; action: App\Domain\Career\AtsCheckerAction; input: ID objek (bila ada), umpan balik keterbacaan; scope pengguna/tenant dari session; validasi: Validasi server: umpan balik keterbacaan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: umpan balik keterbacaan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-007-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/cv (halaman); endpoint mutasi perlu review, permission m18.ats-checker (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-007-T03 (Frontend & integrasi): Implementasikan halaman PG-073 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-007-T04 (QA & bukti): Verifikasi: Skenario valid: umpan balik keterbacaan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-008 — Surat lamaran
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-008 Surat lamaran (P2). Aktor: Peserta/Editor karier; permission: m18.surat-lamaran (usulan permission); halaman: PG-073; transport: Inertia / API kandidat; route: GET /app/career/cv (halaman); endpoint mutasi perlu review; action: App\Domain\Career\SuratLamaranAction; input: ID objek (bila ada), draft personal; scope pengguna/tenant dari session; validasi: Validasi server: draft personal; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: draft personal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-008-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/cv (halaman); endpoint mutasi perlu review, permission m18.surat-lamaran (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-008-T03 (Frontend & integrasi): Implementasikan halaman PG-073 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-008-T04 (QA & bukti): Verifikasi: Skenario valid: draft personal berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-009 — Portfolio
Sprint: S24 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-009 Portfolio (P2). Aktor: Peserta/Editor karier; permission: m18.portfolio (usulan permission); halaman: PG-073; transport: Inertia / API kandidat; route: GET /app/career/cv (halaman); endpoint mutasi perlu review; action: App\Domain\Career\PortfolioAction; input: ID objek (bila ada), profil dan karya; scope pengguna/tenant dari session; validasi: Validasi server: profil dan karya; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: profil dan karya berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-009-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/cv (halaman); endpoint mutasi perlu review, permission m18.portfolio (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-009-T03 (Frontend & integrasi): Implementasikan halaman PG-073 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-009-T04 (QA & bukti): Verifikasi: Skenario valid: profil dan karya berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-010 — Interview AI
Sprint: S25 | Prioritas: P2 | Dependensi: M01-002, M12-015, M12-017, M12-018

Kerjakan M18-010 Interview AI (P2). Aktor: Peserta/Editor karier; permission: m18.interview-ai (usulan permission); halaman: PG-074; transport: Inertia / API kandidat; route: GET /app/career/interview (halaman); endpoint mutasi perlu review; action: App\Domain\Career\InterviewAiAction; input: ID objek (bila ada), simulasi berbasis rubrik; scope pengguna/tenant dari session; validasi: Validasi server: simulasi berbasis rubrik; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: simulasi berbasis rubrik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-010-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/interview (halaman); endpoint mutasi perlu review, permission m18.interview-ai (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-010-T03 (Frontend & integrasi): Implementasikan halaman PG-074 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-010-T04 (QA & bukti): Verifikasi: Skenario valid: simulasi berbasis rubrik berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-011 — Job alert
Sprint: S25 | Prioritas: P2 | Dependensi: M01-002, M18-001

Kerjakan M18-011 Job alert (P2). Aktor: Peserta/Editor karier; permission: m18.job-alert (usulan permission); halaman: PG-015; transport: Inertia / API kandidat; route: GET /app/career (halaman); endpoint mutasi perlu review; action: App\Domain\Career\JobAlertAction; input: ID objek (bila ada), preferensi dan consent; scope pengguna/tenant dari session; validasi: Validasi server: preferensi dan consent; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: preferensi dan consent berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-011-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career (halaman); endpoint mutasi perlu review, permission m18.job-alert (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-011-T03 (Frontend & integrasi): Implementasikan halaman PG-015 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-011-T04 (QA & bukti): Verifikasi: Skenario valid: preferensi dan consent berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-012 — Application tracker
Sprint: S25 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-012 Application tracker (P2). Aktor: Peserta/Editor karier; permission: m18.application-tracker (usulan permission); halaman: PG-075; transport: Inertia / API kandidat; route: GET /app/career/applications (halaman); endpoint mutasi perlu review; action: App\Domain\Career\ApplicationTrackerAction; input: ID objek (bila ada), status lamaran; scope pengguna/tenant dari session; validasi: Validasi server: status lamaran; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: status lamaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-012-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/career/applications (halaman); endpoint mutasi perlu review, permission m18.application-tracker (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-012-T03 (Frontend & integrasi): Implementasikan halaman PG-075 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-012-T04 (QA & bukti): Verifikasi: Skenario valid: status lamaran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-013 — Career consultation
Sprint: S25 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-013 Career consultation (P2). Aktor: Peserta/Editor karier; permission: m18.career-consultation (usulan permission); halaman: PG-068; transport: Inertia / API kandidat; route: GET /app/mentors (halaman); endpoint mutasi perlu review; action: App\Domain\Career\CareerConsultationAction; input: ID objek (bila ada), booking konsultasi; scope pengguna/tenant dari session; validasi: Validasi server: booking konsultasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: booking konsultasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-013-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/mentors (halaman); endpoint mutasi perlu review, permission m18.career-consultation (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-013-T03 (Frontend & integrasi): Implementasikan halaman PG-068 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-013-T04 (QA & bukti): Verifikasi: Skenario valid: booking konsultasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M18-014 — Alumni network
Sprint: S25 | Prioritas: P2 | Dependensi: M01-002

Kerjakan M18-014 Alumni network (P2). Aktor: Peserta/Editor karier; permission: m18.alumni-network (usulan permission); halaman: PG-016; transport: Inertia / API kandidat; route: GET /app/community (halaman); endpoint mutasi perlu review; action: App\Domain\Career\AlumniNetworkAction; input: ID objek (bila ada), profil opt-in; scope pengguna/tenant dari session; validasi: Validasi server: profil opt-in; cek format, batas, referensi aktif dan izin tindakan.; aturan: Sumber dan tanggal wajib; data lamaran bersifat privat.; tabel: job_listings, applications, resumes, interview_sessions, application_documents. Acceptance: Skenario valid: profil opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M18-014-T01 (Kontrak & data): Audit job_listings, applications, resumes, interview_sessions, application_documents, route GET /app/community (halaman); endpoint mutasi perlu review, permission m18.alumni-network (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M18-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Sumber dan tanggal wajib; data lamaran bersifat privat. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M18-014-T03 (Frontend & integrasi): Implementasikan halaman PG-016 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M18-014-T04 (QA & bukti): Verifikasi: Skenario valid: profil opt-in berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-001 — Tenant
Sprint: S26 | Prioritas: P3 | Dependensi: M01-007

Kerjakan M19-001 Tenant (P3). Aktor: Admin institusi/Super Admin; permission: m19.tenant (usulan permission); halaman: PG-038; transport: HTTP; route: GET /api/v1/institutions/{id}; action: App\Domain\Institution\GetInstitution; input: tenant_id, membership_id, license_status; validasi: Tenant diperoleh dari membership tervalidasi; semua query dan storage scoped; bukan sekadar filter frontend.; aturan: Tenant diperoleh dari membership tervalidasi; semua query dan storage scoped; bukan sekadar filter frontend.; tabel: tenants, tenant_members, tenant_settings. Acceptance: User tenant A menebak ID tenant B: 403/404 tanpa kebocoran data.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-001-T01 (Kontrak & data): Audit tenants, tenant_members, tenant_settings, route GET /api/v1/institutions/{id}, permission m19.tenant (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Tenant diperoleh dari membership tervalidasi; semua query dan storage scoped; bukan sekadar filter frontend. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-001-T03 (Frontend & integrasi): Implementasikan halaman PG-038 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-001-T04 (QA & bukti): Verifikasi: User tenant A menebak ID tenant B: 403/404 tanpa kebocoran data. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-002 — White label
Sprint: S26 | Prioritas: P3 | Dependensi: M01-007, M19-001

Kerjakan M19-002 White label (P3). Aktor: Admin institusi/Super Admin; permission: m19.white-label (usulan permission); halaman: PG-038; transport: Inertia / API kandidat; route: GET /admin/enterprise (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\WhiteLabelAction; input: ID objek (bila ada), tema dan logo; scope pengguna/tenant dari session; validasi: Validasi server: tema dan logo; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: tema dan logo berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-002-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /admin/enterprise (halaman); endpoint mutasi perlu review, permission m19.white-label (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-002-T03 (Frontend & integrasi): Implementasikan halaman PG-038 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-002-T04 (QA & bukti): Verifikasi: Skenario valid: tema dan logo berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-003 — Custom domain
Sprint: S26 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-002

Kerjakan M19-003 Custom domain (P3). Aktor: Admin institusi/Super Admin; permission: m19.custom-domain (usulan permission); halaman: PG-038; transport: Inertia / API kandidat; route: GET /admin/enterprise (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\CustomDomainAction; input: ID objek (bila ada), verifikasi DNS dan TLS; scope pengguna/tenant dari session; validasi: Validasi server: verifikasi DNS dan TLS; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: verifikasi DNS dan TLS berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-003-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /admin/enterprise (halaman); endpoint mutasi perlu review, permission m19.custom-domain (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-003-T03 (Frontend & integrasi): Implementasikan halaman PG-038 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-003-T04 (QA & bukti): Verifikasi: Skenario valid: verifikasi DNS dan TLS berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-014 — Mobile app
Sprint: S26 | Prioritas: P3 | Dependensi: M01-007, M19-001

Kerjakan M19-014 Mobile app (P3). Aktor: Admin institusi/Super Admin; permission: m19.mobile-app (usulan permission); halaman: PG-038; transport: Inertia / API kandidat; route: GET /admin/enterprise (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\MobileAppAction; input: ID objek (bila ada), pengalaman native dengan API sama; scope pengguna/tenant dari session; validasi: Validasi server: pengalaman native dengan API sama; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: pengalaman native dengan API sama berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-014-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /admin/enterprise (halaman); endpoint mutasi perlu review, permission m19.mobile-app (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-014-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-014-T03 (Frontend & integrasi): Implementasikan halaman PG-038 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-014-T04 (QA & bukti): Verifikasi: Skenario valid: pengalaman native dengan API sama berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-001 — Admin dashboard
Sprint: S26 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M20-001 Admin dashboard (P0). Aktor: Finance/Admin; permission: m20.admin-dashboard (usulan permission); halaman: PG-087; transport: Inertia / API kandidat; route: GET /admin (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\AdminDashboardAction; input: ID objek (bila ada), KPI operasional; scope pengguna/tenant dari session; validasi: Validasi server: KPI operasional; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: KPI operasional berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-001-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin (halaman); endpoint mutasi perlu review, permission m20.admin-dashboard (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-001-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-001-T03 (Frontend & integrasi): Implementasikan halaman PG-087 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-001-T04 (QA & bukti): Verifikasi: Skenario valid: KPI operasional berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-002 — Ledger
Sprint: S26 | Prioritas: P0 | Dependensi: M01-007, M07-005

Kerjakan M20-002 Ledger (P0). Aktor: Finance/Admin; permission: m20.ledger (usulan permission); halaman: PG-039; transport: Inertia / API kandidat; route: GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\LedgerAction; input: ID objek (bila ada), catatan transaksi immutable; scope pengguna/tenant dari session; validasi: Validasi server: catatan transaksi immutable; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: catatan transaksi immutable berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-002-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review, permission m20.ledger (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-002-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-002-T03 (Frontend & integrasi): Implementasikan halaman PG-039 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-002-T04 (QA & bukti): Verifikasi: Skenario valid: catatan transaksi immutable berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-003 — Pengeluaran
Sprint: S26 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M20-003 Pengeluaran (P0). Aktor: Finance/Admin; permission: m20.pengeluaran (usulan permission); halaman: PG-039; transport: Inertia / API kandidat; route: GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\PengeluaranAction; input: ID objek (bila ada), kategori dan approval; scope pengguna/tenant dari session; validasi: Validasi server: kategori dan approval; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: kategori dan approval berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-003-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review, permission m20.pengeluaran (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-003-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-003-T03 (Frontend & integrasi): Implementasikan halaman PG-039 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-003-T04 (QA & bukti): Verifikasi: Skenario valid: kategori dan approval berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-004 — Laporan keuangan
Sprint: S26 | Prioritas: P0 | Dependensi: M01-007, M20-002

Kerjakan M20-004 Laporan keuangan (P0). Aktor: Finance/Admin; permission: m20.laporan-keuangan (usulan permission); halaman: PG-039; transport: Inertia / API kandidat; route: GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\LaporanKeuanganAction; input: ID objek (bila ada), pendapatan biaya refund; scope pengguna/tenant dari session; validasi: Validasi server: pendapatan biaya refund; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: pendapatan biaya refund berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-004-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review, permission m20.laporan-keuangan (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-004-T03 (Frontend & integrasi): Implementasikan halaman PG-039 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-004-T04 (QA & bukti): Verifikasi: Skenario valid: pendapatan biaya refund berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-005 — Audit admin
Sprint: S26 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M20-005 Audit admin (P0). Aktor: Finance/Admin; permission: m20.audit-admin (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\AuditAdminAction; input: ID objek (bila ada), aktor objek waktu perubahan; scope pengguna/tenant dari session; validasi: Validasi server: aktor objek waktu perubahan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: aktor objek waktu perubahan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-005-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m20.audit-admin (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-005-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-005-T04 (QA & bukti): Verifikasi: Skenario valid: aktor objek waktu perubahan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-006 — Export
Sprint: S26 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M20-006 Export (P0). Aktor: Finance/Admin; permission: m20.export (usulan permission); halaman: PG-039; transport: Inertia / API kandidat; route: GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\ExportAction; input: ID objek (bila ada), CSV Excel sesuai izin; scope pengguna/tenant dari session; validasi: Validasi server: CSV Excel sesuai izin; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: CSV Excel sesuai izin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-006-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review, permission m20.export (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-006-T03 (Frontend & integrasi): Implementasikan halaman PG-039 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-006-T04 (QA & bukti): Verifikasi: Skenario valid: CSV Excel sesuai izin berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-007 — System settings
Sprint: S27 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M20-007 System settings (P0). Aktor: Finance/Admin; permission: m20.system-settings (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\SystemSettingsAction; input: ID objek (bila ada), konfigurasi dengan versi; scope pengguna/tenant dari session; validasi: Validasi server: konfigurasi dengan versi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: konfigurasi dengan versi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-007-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m20.system-settings (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-007-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-007-T04 (QA & bukti): Verifikasi: Skenario valid: konfigurasi dengan versi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M20-008 — Support admin
Sprint: S27 | Prioritas: P0 | Dependensi: M01-007

Kerjakan M20-008 Support admin (P0). Aktor: Finance/Admin; permission: m20.support-admin (usulan permission); halaman: PG-039; transport: Inertia / API kandidat; route: GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review; action: App\Domain\Operations\SupportAdminAction; input: ID objek (bila ada), akses terbatas dan tercatat; scope pengguna/tenant dari session; validasi: Validasi server: akses terbatas dan tercatat; cek format, batas, referensi aktif dan izin tindakan.; aturan: Ledger append-only; approval terpisah dan audit ekspor.; tabel: ledger_transactions, ledger_entries, reconciliation_runs. Acceptance: Skenario valid: akses terbatas dan tercatat berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M20-008-T01 (Kontrak & data): Audit ledger_transactions, ledger_entries, reconciliation_runs, route GET /admin/finance-and-admin (halaman); endpoint mutasi perlu review, permission m20.support-admin (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M20-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Ledger append-only; approval terpisah dan audit ekspor. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M20-008-T03 (Frontend & integrasi): Implementasikan halaman PG-039 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M20-008-T04 (QA & bukti): Verifikasi: Skenario valid: akses terbatas dan tercatat berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-005 — Monitoring
Sprint: S27 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-005 Monitoring (P0). Aktor: Admin keamanan/DevOps; permission: m21.monitoring (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\MonitoringAction; input: ID objek (bila ada), latency error dan alert; scope pengguna/tenant dari session; validasi: Validasi server: latency error dan alert; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: latency error dan alert berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-005-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.monitoring (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-005-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-005-T04 (QA & bukti): Verifikasi: Skenario valid: latency error dan alert berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-007 — WAF
Sprint: S27 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-007 WAF (P0). Aktor: Admin keamanan/DevOps; permission: m21.waf (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\WafService; input: ID objek (bila ada), proteksi trafik berbahaya; scope pengguna/tenant dari session; validasi: Validasi server: proteksi trafik berbahaya; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: proteksi trafik berbahaya berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-007-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.waf (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-007-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-007-T04 (QA & bukti): Verifikasi: Skenario valid: proteksi trafik berbahaya berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-009 — Incident
Sprint: S27 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-009 Incident (P0). Aktor: Admin keamanan/DevOps; permission: m21.incident (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\IncidentAction; input: ID objek (bila ada), runbook dan eskalasi; scope pengguna/tenant dari session; validasi: Validasi server: runbook dan eskalasi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: runbook dan eskalasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-009-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.incident (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-009-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-009-T04 (QA & bukti): Verifikasi: Skenario valid: runbook dan eskalasi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-010 — Retention
Sprint: S27 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-010 Retention (P0). Aktor: Admin keamanan/DevOps; permission: m21.retention (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\RetentionAction; input: ID objek (bila ada), hapus sesuai kebijakan; scope pengguna/tenant dari session; validasi: Validasi server: hapus sesuai kebijakan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: hapus sesuai kebijakan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-010-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.retention (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-010-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-010-T04 (QA & bukti): Verifikasi: Skenario valid: hapus sesuai kebijakan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-011 — Anti cheating
Sprint: S27 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-011 Anti cheating (P0). Aktor: Admin keamanan/DevOps; permission: m21.anti-cheating (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\AntiCheatingAction; input: ID objek (bila ada), flag anomali dengan review; scope pengguna/tenant dari session; validasi: Validasi server: flag anomali dengan review; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: flag anomali dengan review berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-011-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.anti-cheating (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-011-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-011-T04 (QA & bukti): Verifikasi: Skenario valid: flag anomali dengan review berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-012 — Content protection
Sprint: S27 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-012 Content protection (P0). Aktor: Admin keamanan/DevOps; permission: m21.content-protection (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\ContentProtectionAction; input: ID objek (bila ada), signed URL dan watermark; scope pengguna/tenant dari session; validasi: Validasi server: signed URL dan watermark; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: signed URL dan watermark berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-012-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.content-protection (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-012-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-012-T04 (QA & bukti): Verifikasi: Skenario valid: signed URL dan watermark berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-013 — Isolation
Sprint: S27 | Prioritas: P0 | Dependensi: M19-001

Kerjakan M21-013 Isolation (P0). Aktor: Admin keamanan/DevOps; permission: m21.isolation (usulan permission); halaman: PG-040; transport: Inertia / API kandidat; route: GET /admin/security-and-infra (halaman); endpoint mutasi perlu review; action: App\Domain\Security\IsolationAction; input: ID objek (bila ada), uji akses lintas tenant; scope pengguna/tenant dari session; validasi: Validasi server: uji akses lintas tenant; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: uji akses lintas tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-013-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route GET /admin/security-and-infra (halaman); endpoint mutasi perlu review, permission m21.isolation (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-013-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-013-T04 (QA & bukti): Verifikasi: Skenario valid: uji akses lintas tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-004 — Admin institusi
Sprint: S27 | Prioritas: P3 | Dependensi: M01-007, M19-001, M21-013

Kerjakan M19-004 Admin institusi (P3). Aktor: Admin institusi/Super Admin; permission: m19.admin-institusi (usulan permission); halaman: PG-019; transport: Inertia / API kandidat; route: GET /partner (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\AdminInstitusiAction; input: ID objek (bila ada), scope tenant; scope pengguna/tenant dari session; validasi: Validasi server: scope tenant; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: scope tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-004-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /partner (halaman); endpoint mutasi perlu review, permission m19.admin-institusi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-004-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-004-T03 (Frontend & integrasi): Implementasikan halaman PG-019 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-004-T04 (QA & bukti): Verifikasi: Skenario valid: scope tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-005 — Import peserta
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-005 Import peserta (P3). Aktor: Admin institusi/Super Admin; permission: m19.import-peserta (usulan permission); halaman: PG-084; transport: Inertia / API kandidat; route: GET /partner/users (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\ImportPesertaAction; input: ID objek (bila ada), validasi dan undangan; scope pengguna/tenant dari session; validasi: Validasi server: validasi dan undangan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: validasi dan undangan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-005-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /partner/users (halaman); endpoint mutasi perlu review, permission m19.import-peserta (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-005-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-005-T03 (Frontend & integrasi): Implementasikan halaman PG-084 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-005-T04 (QA & bukti): Verifikasi: Skenario valid: validasi dan undangan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-006 — Kelas privat
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-006 Kelas privat (P3). Aktor: Admin institusi/Super Admin; permission: m19.kelas-privat (usulan permission); halaman: PG-019; transport: Inertia / API kandidat; route: GET /partner (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\KelasPrivatAction; input: ID objek (bila ada), grup institusi; scope pengguna/tenant dari session; validasi: Validasi server: grup institusi; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: grup institusi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-006-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /partner (halaman); endpoint mutasi perlu review, permission m19.kelas-privat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-006-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-006-T03 (Frontend & integrasi): Implementasikan halaman PG-019 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-006-T04 (QA & bukti): Verifikasi: Skenario valid: grup institusi berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-007 — Bank soal privat
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-007 Bank soal privat (P3). Aktor: Admin institusi/Super Admin; permission: m19.bank-soal-privat (usulan permission); halaman: PG-085; transport: Inertia / API kandidat; route: GET /partner/exams (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\BankSoalPrivatAction; input: ID objek (bila ada), akses tenant; scope pengguna/tenant dari session; validasi: Validasi server: akses tenant; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: akses tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-007-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /partner/exams (halaman); endpoint mutasi perlu review, permission m19.bank-soal-privat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-007-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-007-T03 (Frontend & integrasi): Implementasikan halaman PG-085 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-007-T04 (QA & bukti): Verifikasi: Skenario valid: akses tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-008 — Ujian privat
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-008 Ujian privat (P3). Aktor: Admin institusi/Super Admin; permission: m19.ujian-privat (usulan permission); halaman: PG-085; transport: Inertia / API kandidat; route: GET /partner/exams (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\UjianPrivatAction; input: ID objek (bila ada), paket dan sesi tenant; scope pengguna/tenant dari session; validasi: Validasi server: paket dan sesi tenant; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: paket dan sesi tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-008-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /partner/exams (halaman); endpoint mutasi perlu review, permission m19.ujian-privat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-008-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-008-T03 (Frontend & integrasi): Implementasikan halaman PG-085 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-008-T04 (QA & bukti): Verifikasi: Skenario valid: paket dan sesi tenant berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-009 — Asesmen
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-009 Asesmen (P3). Aktor: Admin institusi/Super Admin; permission: m19.asesmen (usulan permission); halaman: PG-085; transport: Inertia / API kandidat; route: GET /partner/exams (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\AsesmenAction; input: ID objek (bila ada), rubrik dan laporan; scope pengguna/tenant dari session; validasi: Validasi server: rubrik dan laporan; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: rubrik dan laporan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-009-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /partner/exams (halaman); endpoint mutasi perlu review, permission m19.asesmen (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-009-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-009-T03 (Frontend & integrasi): Implementasikan halaman PG-085 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-009-T04 (QA & bukti): Verifikasi: Skenario valid: rubrik dan laporan berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-010 — Lisensi
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-010 Lisensi (P3). Aktor: Admin institusi/Super Admin; permission: m19.lisensi (usulan permission); halaman: PG-038; transport: Inertia / API kandidat; route: GET /admin/enterprise (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\LisensiAction; input: ID objek (bila ada), kuota pengguna dan masa aktif; scope pengguna/tenant dari session; validasi: Validasi server: kuota pengguna dan masa aktif; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: kuota pengguna dan masa aktif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-010-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /admin/enterprise (halaman); endpoint mutasi perlu review, permission m19.lisensi (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-010-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-010-T03 (Frontend & integrasi): Implementasikan halaman PG-038 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-010-T04 (QA & bukti): Verifikasi: Skenario valid: kuota pengguna dan masa aktif berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-011 — SSO
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-011 SSO (P3). Aktor: Admin institusi/Super Admin; permission: m19.sso (usulan permission); halaman: PG-038; transport: Inertia / API kandidat; route: GET /admin/enterprise (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\SsoAction; input: ID objek (bila ada), OIDC atau SAML; scope pengguna/tenant dari session; validasi: Validasi server: OIDC atau SAML; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: OIDC atau SAML berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-011-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /admin/enterprise (halaman); endpoint mutasi perlu review, permission m19.sso (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-011-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-011-T03 (Frontend & integrasi): Implementasikan halaman PG-038 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-011-T04 (QA & bukti): Verifikasi: Skenario valid: OIDC atau SAML berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-012 — Partner API
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-012 Partner API (P3). Aktor: Admin institusi/Super Admin; permission: m19.partner-api (usulan permission); halaman: PG-038; transport: Inertia / API kandidat; route: GET /admin/enterprise (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\PartnerApiAction; input: ID objek (bila ada), scope dan rate limit; scope pengguna/tenant dari session; validasi: Validasi server: scope dan rate limit; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: scope dan rate limit berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-012-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /admin/enterprise (halaman); endpoint mutasi perlu review, permission m19.partner-api (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-012-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-012-T03 (Frontend & integrasi): Implementasikan halaman PG-038 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-012-T04 (QA & bukti): Verifikasi: Skenario valid: scope dan rate limit berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M19-013 — Laporan agregat
Sprint: S28 | Prioritas: P3 | Dependensi: M01-007, M19-001, M19-004, M21-013

Kerjakan M19-013 Laporan agregat (P3). Aktor: Admin institusi/Super Admin; permission: m19.laporan-agregat (usulan permission); halaman: PG-086; transport: Inertia / API kandidat; route: GET /partner/reports (halaman); endpoint mutasi perlu review; action: App\Domain\Institution\LaporanAgregatAction; input: ID objek (bila ada), akses sesuai peran; scope pengguna/tenant dari session; validasi: Validasi server: akses sesuai peran; cek format, batas, referensi aktif dan izin tindakan.; aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi.; tabel: tenant_settings, tenant_licenses, tenant_classes, tenant_class_members. Acceptance: Skenario valid: akses sesuai peran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Perlu kontrak aksi spesifik. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M19-013-T01 (Kontrak & data): Audit tenant_settings, tenant_licenses, tenant_classes, tenant_class_members, route GET /partner/reports (halaman); endpoint mutasi perlu review, permission m19.laporan-agregat (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M19-013-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Scope tenant dari server, kuota lisensi dan pengujian isolasi. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M19-013-T03 (Frontend & integrasi): Implementasikan halaman PG-086 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M19-013-T04 (QA & bukti): Verifikasi: Skenario valid: akses sesuai peran berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-015 — Load test
Sprint: S28 | Prioritas: P0 | Dependensi: M05-021

Kerjakan M21-015 Load test (P0). Aktor: Admin keamanan/DevOps; permission: m21.load-test (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\LoadTestService; input: ID objek (bila ada), uji concurrency dan reconnect; scope pengguna/tenant dari session; validasi: Validasi server: uji concurrency dan reconnect; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: uji concurrency dan reconnect berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-015-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.load-test (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-015-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-015-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-015-T04 (QA & bukti): Verifikasi: Skenario valid: uji concurrency dan reconnect berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-016 — DR
Sprint: S29 | Prioritas: P0 | Dependensi: M21-004

Kerjakan M21-016 DR (P0). Aktor: Admin keamanan/DevOps; permission: m21.dr (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\DrService; input: ID objek (bila ada), target RPO RTO dan failover; scope pengguna/tenant dari session; validasi: Validasi server: target RPO RTO dan failover; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: target RPO RTO dan failover berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-016-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.dr (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-016-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-016-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-016-T04 (QA & bukti): Verifikasi: Skenario valid: target RPO RTO dan failover berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-017 — Observability
Sprint: S29 | Prioritas: P0 | Dependensi: BOOT-04

Kerjakan M21-017 Observability (P0). Aktor: Admin keamanan/DevOps; permission: m21.observability (usulan permission); halaman: PG-040; transport: Internal / frontend; route: Tidak perlu endpoint khusus; action: App\Domain\Security\ObservabilityService; input: ID objek (bila ada), trace metric log tanpa PII; scope pengguna/tenant dari session; validasi: Validasi server: trace metric log tanpa PII; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: audit_logs, outbox_events, security_incidents, privacy_requests. Acceptance: Skenario valid: trace metric log tanpa PII berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Rancang implementasi internal. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-017-T01 (Kontrak & data): Audit audit_logs, outbox_events, security_incidents, privacy_requests, route Tidak perlu endpoint khusus, permission m21.observability (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-017-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-017-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-017-T04 (QA & bukti): Verifikasi: Skenario valid: trace metric log tanpa PII berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.

## M21-020 — Privacy request
Sprint: S29 | Prioritas: P0 | Dependensi: M01-009

Kerjakan M21-020 Privacy request (P0). Aktor: Admin keamanan/DevOps; permission: m21.privacy-request (usulan permission); halaman: PG-040; transport: HTTP; route: POST /api/v1/me/privacy-requests; action: App\Domain\Security\RequestPrivacyAction; input: ID objek (bila ada), akses koreksi hapus data; scope pengguna/tenant dari session; validasi: Validasi server: akses koreksi hapus data; cek format, batas, referensi aktif dan izin tindakan.; aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif.; tabel: privacy_requests, audit_logs. Acceptance: Skenario valid: akses koreksi hapus data berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah.. Kematangan: Kontrak kritis draft. Cocokkan V3/V4/V5; jika kontrak belum final, dokumentasikan gap sebelum coding. Implementasikan slice end-to-end dan test sesuai master prompt.

- M21-020-T01 (Kontrak & data): Audit privacy_requests, audit_logs, route POST /api/v1/me/privacy-requests, permission m21.privacy-request (usulan permission); selesaikan gap skema/kontrak. Migration hanya jika diperlukan. Bukti: Kontrak disetujui; migration/rollback diuji bila ada.
- M21-020-T02 (Backend): Implementasikan action/service, policy, validasi dan transaksi sesuai aturan: Rahasia tidak masuk log; least privilege dan approval tindakan sensitif. Bukti: Test positif/negatif, ownership dan invariant lulus.
- M21-020-T03 (Frontend & integrasi): Implementasikan halaman PG-040 dan aksi terkait; gunakan shadcn/ui, state loading/error/empty, integrasi route; jika internal-only dokumentasikan N/A. Bukti: Alur nyata terhubung backend; build/typecheck lulus atau N/A beralasan.
- M21-020-T04 (QA & bukti): Verifikasi: Skenario valid: akses koreksi hapus data berhasil dan hasil dapat diperiksa ulang; skenario invalid: aturan tersebut dilanggar, operasi ditolak tanpa perubahan yang tidak sah. Tambahkan regression dan concurrency jika relevan. Bukti: Bukti test aktual, file berubah, keputusan, dan status; tidak ada blocker.

Jalankan satu task yang dependensinya lulus. Catat hasil aktual di ledger; jangan klaim selesai tanpa bukti.
