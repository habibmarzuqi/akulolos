# AKULOLOS — Audit Skema V3 & 16 Schema Gaps V5 (BOOT-03)

**Tanggal:** 2026-12-15  
**Target DB Dev:** `akulolos` (MySQL 8.0.30, `InnoDB`, `utf8mb4_unicode_ci`)  
**Target DB Test:** `akulolos_testing` (MySQL 8.0.30, `InnoDB`, `utf8mb4_unicode_ci`)

---

## 1. Hasil Audit `AKULOLOS_V3_Draft_MySQL.sql`

1. **Jumlah Tabel Domain V3:** 119 tabel (`tenants` s.d. `privacy_requests`).
2. **Temuan Sintaks SQL Kritis:**
   - File `docs/AKULOLOS_V3_Draft_MySQL.sql` menggunakan klausa `INDEX KEY` (contoh di `tenant_members` baris 63: ``INDEX KEY `ix_tenant_members_user_id_status` (`user_id`, `status`)``), yang ditolak MySQL 8.0.30 dengan `ERROR 1064 (42000)`.
   - Ketika `INDEX KEY ` diganti menjadi `KEY `, seluruh 119 tabel berhasil dieksekusi di MySQL 8.0.30 (`exit 0`, 119 tabel terbuat).
   - **Keputusan Implementasi:** Semua skema di aplikasi wajib dibuat melalui **Laravel Migrations** (`Schema::create` / `$table->index(...)`) yang menghasilkan sintaks MySQL valid dan mendukung `down()` rollback per fitur/modul.
3. **Penyelarasan Tabel Framework Laravel (`V3 Framework`):**
   - `users`, `password_reset_tokens`, `sessions` (dari `0001_01_01_000000_create_users_table.php`), `cache` & `cache_locks` (`0001_01_01_000001`), dan `jobs`, `job_batches`, `failed_jobs` (`0001_01_01_000002`) sudah dimigrasi dari starter kit.
   - Catatan gap awal pada `users`: starter kit belum memiliki kolom `phone` (nullable unique) dan `status` seperti pada `V3_Draft_MySQL.sql`; penambahan kolom tersebut akan dilakukan melalui migration terpisah pada modul `M01` (sebelum/saat `M01-001`).
   - Presisi timestamp: V3 menggunakan `DATETIME(6)` untuk presisi mikrodetik (krusial untuk `attempts.started_at`, `attempts.deadline_at`, `answers.saved_at`, `outbox_events`, `ledger_transactions`). Migration domain kritis akan memakai `dateTime(..., 6)` atau `timestamp(..., 6)` UTC.

---

## 2. Status Audit 16 Schema Gaps V5 (Pra-Implementasi per Modul)

| Gap ID | Area / Fitur | Baseline V3 | Keputusan / Perubahan Wajib Sebelum Coding Modul Terkait | Prioritas |
|---|---|---|---|---|
| `GAP-01` | `M05-006` Autosave | `answers`, `answer_requests` | `answers.attempt_item_id` unique; `answer_requests` memiliki `unique(attempt_item_id, request_key)`, `payload_hash` CHAR(64), `revision`, dan `response` JSON untuk replay idempoten. Pastikan transaksi lock row `attempts` dan cek `revision` monoton. | P0 |
| `GAP-02` | `M05-011/019` Scoring revision | `results`, `result_sections`, `result_items` | Tambahkan dukungan revisi hasil immutable (`revision_no`, `is_active` / pointer hasil aktif terbit, `regraded_by`, `regrade_reason`) agar histori skor tidak tertimpa saat koreksi/regrade. | P0 |
| `GAP-03` | `M05-016` Concurrency start attempt | `attempts`, `exam_registrations` | Pertahankan `unique(user_id, session_id, attempt_no)`, lakukan `SELECT ... FOR UPDATE` pada parent `exam_registrations` saat start attempt, dan tetapkan strategi active-attempt constraint eksplisit. | P0 |
| `GAP-04` | `M05-017` Accommodations | `attempts`, `exam_sessions` | Tambahkan snapshot akomodasi per-user yang disetujui (perpanjangan durasi/waktu tambahan, aktor pemberi persetujuan, alasan, timestamp) pada saat `M05-017`. | P1 |
| `GAP-05` | `M07-003/004` Checkout | `orders`, `payments` | Simpan `idempotency_key` + `request_hash`, snapshot harga & item di `order_items`, serta `unique` vendor reference di `payments`. | P0 |
| `GAP-06` | `M07-005` Webhook | `payment_events` | `unique(provider, event_id)`, simpan `payload_hash`, status pemrosesan, jumlah retry, dan enkripsi payload sensitif yang disimpan. | P0 |
| `GAP-07` | `M07-009` Refund | `refunds` | Pastikan kolom aktor approval, reservasi nominal agar total refund <= paid, `external_id` provider, state machine, dan relasi reversal ledger. | P0 |
| `GAP-08` | `M12-015` AI quota | `ai_requests` | Tambahkan tabel/mekanisme reservasi & pemakaian kuota atomik serta registry versi prompt sebelum fitur AI aktif di Wave 4. | P1 |
| `GAP-09` | `M10-008` Chat | `posts`, `comments` | Chat privat memerlukan tabel `conversations`, `conversation_members`, `messages` + retensi; tidak menumpang tabel forum. | P2 |
| `GAP-10` | `M19` Tenant isolation | `tenant_members`, `tenant_settings` | Audit FK `tenant_id` dan composite tenant scope pada setiap objek privat serta unique key berbasis tenant sebelum `M19` / fitur multi-tenant. | P0 |
| `GAP-11` | `M08` Offline | `lessons`, `lesson_progress` | Kontrak kadaluwarsa lisensi offline & resolusi konflik sync device; default tidak cache konten sensitif. | P2 |
| `GAP-12` | `M09` Live interactions | `classes`, `attendance` | Kontrak penyimpanan poll/whiteboard/recording atau provider eksternal ditentukan sebelum implementasi `M09`. | P2 |
| `GAP-13` | Naming discrepancy | `answers` vs `attempt_answers` | Gunakan nama fisik V3: `answers`. Dilarang membuat tabel duplikat `attempt_answers`. | P0 |
| `GAP-14` | `M21` Outbox | `outbox_events` | Tambahkan kolom `claimed_by`, `claimed_until` (lease), `attempts`/`retries`, `last_error` di samping `unique(event_key)` dan `status/available_at` untuk dead-letter policy. | P0 |
| `GAP-15` | `M14` XP | `xp_events` | Pertahankan `unique(user_id, event_key)` dan tetapkan strategi reversal event XP (signed/reversal entry). | P2 |
| `GAP-16` | `M20` Ledger | `ledger_transactions`, `ledger_entries` | Validasi debit = kredit per `transaction_id` & `currency`, append-only, referensi `reversal_of_transaction_id`, posting atomik dalam DB transaction. | P0 |

---

## 3. Verifikasi BOOT-03
- Database `akulolos` dan `akulolos_testing` dibuat dengan `CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`.
- `phpunit.xml` diubah dari SQLite `:memory:` ke MySQL `akulolos_testing`.
- `config/database.php` mengunci `'engine' => 'InnoDB'` untuk `mysql` & `mariadb`.
- `php artisan migrate`, `php artisan migrate:rollback`, dan `php artisan migrate` pada `akulolos` berhasil.
- `php artisan test` pada `akulolos_testing` (MySQL): **26 passed (63 assertions)**.
