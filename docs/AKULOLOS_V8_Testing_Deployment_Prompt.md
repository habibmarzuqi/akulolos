# AKULOLOS V8.0 — Testing, Security & Deployment

## Instruksi induk untuk AI Coding Agent
Bertindak sebagai QA Lead, Laravel Engineer, Security Engineer dan Release Manager. Baca V5 (spesifikasi), V6 (prompt), V7 (backlog) dan V8 (kontrol). Pertahankan Laravel, React, TypeScript, Inertia, shadcn/ui, Tailwind, Vite, MySQL, Laragon, Apache dan cPanel. Audit repository aktual; jangan mengklaim source code, pengujian atau deployment telah selesai tanpa bukti. Jangan mengganti stack. Kerjakan berdasarkan ID fitur dan task V7; tutup schema gap terkait sebelum implementasi. Jangan menguji sistem pihak lain atau produksi tanpa izin. Gunakan data sintetis, akun sandbox dan database terpisah. Jangan memasukkan secret atau PII ke log, Git atau laporan.

## 1. Environment dan baseline
Periksa versi `php -v`, `composer --version`, `node -v`, `npm -v`, MySQL, ekstensi PHP, lockfile dan batas resource cPanel. Cocokkan versi PHP CLI dan web. Periksa document root, akses SSH/Terminal, cron, SSL, SMTP, dan queue. Catat keputusan versi; jangan menebak. Buat database testing terpisah; verifikasi target sebelum migration atau test destructive. Jalankan migration pada DB testing saja, seeder sintetis, unit/feature test, lint dan build. Contoh perintah: `php artisan test`, `vendor/bin/pint --test`, `composer audit`, `npm ci`, `npm audit`, `npm run build`, dan typecheck sesuai package scripts. Jika alat belum diinstal, catat blocker; jangan melaporkan lulus.

## 2. Pengujian berdasarkan V8
Untuk setiap skenario, baca ID, feature/page ID, prerequisite, data uji, expected. Implementasikan fixture deterministik dan assertion yang spesifik. Jalankan unit, feature, API, UI dan E2E sesuai ruang lingkup. Jalankan concurrency pada MySQL, bukan SQLite sebagai pengganti. Simpan hasil, commit, environment, actual, defect ID dan reviewer. Status Lulus hanya jika expected terpenuhi. Jika N/A, catat alasan dan persetujuan; jangan hitung sebagai lulus otomatis. Retest setelah perbaikan dan jalankan regression. Skenario yang tumpang tindih boleh memakai bukti yang sama jika seluruh assertion terpenuhi.

## 3. CAT dan transaksi kritis
Uji start paralel, snapshot soal, timer server, idempotency autosave, revisi lama, reconnect, deadline, submit paralel, scoring manual/otomatis, regrading dan pembahasan. Gunakan fixture skor yang dihitung independen. Periksa bahwa tidak ada kunci jawaban pada response ujian aktif. Uji checkout server-side, voucher concurrency, webhook signature/nominal, duplicate/out-of-order webhook, refund paralel, ledger/entitlement atomicity, retry setelah commit. Jangan memakai pembayaran nyata untuk test otomatis. Uji AI quota reservation, redaksi data pribadi dan tenant scope.

## 4. Security audit
Uji authorization per objek, RBAC, tenant isolation, session/CSRF, input validation, output encoding, upload/storage privat, TLS, headers, secrets, dependency advisory dan audit log. Jalankan scanner hanya pada staging yang diizinkan, dengan batas request. Triase hasil false positive; tidak ada temuan kritis/tinggi terbuka sebelum go-live. Pastikan kebijakan privasi, retensi, persetujuan dan insiden disetujui. Jangan menyimpan data biometrik/proctoring tanpa penilaian kebutuhan dan dasar yang sesuai.

## 5. Performance
Tentukan beban sesuai resource hosting. Jalankan baseline 10 VU, ramp 25/50/100 hanya jika aman, peak sesuai target disetujui, soak dan recovery. Gunakan akun/attempt unik, jitter autosave, submit serentak, dan korelasikan p95/error dengan CPU/RAM/I/O/MySQL locks/queue age. Hentikan jika error >1% atau resource jenuh. Target usulan p95 autosave <=500 ms, submit <=2 s, nol kehilangan jawaban terkonfirmasi atau duplikasi. Catat aktual dan kapasitas aman; jangan mengklaim kapasitas nasional tanpa hasil.

## 6. Deployment Laragon → cPanel
1. Siapkan staging terisolasi dan sandbox. Pastikan PHP/MySQL dan dependency kompatibel. Build frontend lokal/CI (`npm ci`, `npm run build`) dan dependency PHP produksi (`composer install --no-dev --prefer-dist --optimize-autoloader`) pada lingkungan yang kompatibel.
2. Backup DB, storage privat, konfigurasi dan release sebelumnya; uji restore di staging. Jangan memuat .env produksi ke paket publik.
3. Tempatkan project di luar document root, arahkan domain ke folder `public` Laravel. Jika hosting melarang perubahan document root, minta konfigurasi aman dari host; jangan membuka root project ke internet.
4. Atur APP_ENV=production, APP_DEBUG=false, APP_URL=https, database, mail, session secure cookie, dan secret provider. Pertahankan APP_KEY pada instalasi yang sudah berjalan. Generate key hanya untuk instalasi baru. Pastikan storage dan bootstrap/cache writable tanpa chmod 777. `storage:link` hanya bila diperlukan untuk file publik.
5. Jadwalkan maintenance di luar event; hentikan penerimaan attempt baru dan selesaikan attempt aktif. Drain/pause queue sesuai prosedur. Review migration dan kompatibilitas rollback. Jalankan `php artisan migrate --force` hanya setelah backup dan approval. Jangan `migrate:fresh` pada produksi.
6. Jalankan `php artisan optimize:clear`, `php artisan config:cache`, `php artisan route:cache` jika kompatibel, `php artisan view:cache`. Verifikasi asset Vite dan smoke test. Restart worker persisten setelah release.
7. Cron cPanel contoh: `* * * * * /PATH/PHP /home/USER/akulolos/artisan schedule:run` (sesuaikan path aktual). Jika worker persisten tidak didukung, gunakan worker terbatas waktu yang tidak overlap, misalnya mekanisme lock yang tersedia di host dan `queue:work --stop-when-empty --max-time=50`. Pastikan timeout job lebih pendek dari retry_after, batas host sesuai, heartbeat dan failed jobs dipantau. Job panjang tidak otomatis berhenti tepat pada max-time. Deadline tetap divalidasi per request.
8. Uji SSL, login, RBAC, CAT, checkout sandbox, email, scheduler, queue, backup dan monitoring. Aktifkan traffic hanya setelah sign-off G0–G6. Catat release ID dan PIC.

## 7. Rollback dan recovery
Pemicu: kehilangan data, bypass auth, scoring salah, pembayaran ganda, atau error/performa melebihi batas. Hentikan admission, amankan evidence, lindungi attempt aktif dan pembayaran pending. Rollback kode/build ke versi kompatibel; gunakan forward fix jika skema tidak dapat dibalik aman. Restore DB hanya setelah approval dan analisis transaksi sejak backup; lakukan rekonsiliasi pembayaran, hasil ujian dan entitlement. Jangan menjalankan rollback migration secara membabi buta. RPO 24 jam dan RTO 4 jam hanya usulan awal; transaksi kritis membutuhkan target lebih ketat dan kemampuan host yang terukur. Uji restore secara berkala.

## 8. Laporan final per release
Release ID; commit; scope; status task V7; daftar test aktual dan hasil; bukti build; hasil security/performance; schema gap; defect terbuka; backup/restore; approval; go/no-go; rollback plan. Jika satu gate wajib belum lulus, status NO-GO. Jangan menyamakan kelengkapan dokumentasi dengan kesiapan produksi.

## Referensi teknis untuk diverifikasi terhadap versi terpasang
- https://laravel.com/docs/deployment
- https://laravel.com/docs/testing
- https://laravel.com/docs/queues
- https://laravel.com/docs/scheduling
- https://docs.cpanel.net/
- https://owasp.org/www-project-application-security-verification-standard/
- https://playwright.dev/docs/intro
- https://grafana.com/docs/k6/latest/
