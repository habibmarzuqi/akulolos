# Kontrak & Keputusan Implementasi — S03 M03 MasterData (`M03-001` s.d. `M03-008`)

## 1. Skema Tabel V3 (`2026_12_15_000005_create_master_data_tables.php`)
- `programs` (`id`, `slug` unique, `name`, `status` [`draft`|`active`|`archived`], `DATETIME(6)`)
- `periods` (`id`, `program_id` FK `programs.id` `RESTRICT`, `year` INT UNSIGNED, `version` INT UNSIGNED, `status` [`draft`|`published`|`archived`], unique `(program_id, year, version)`, `DATETIME(6)`)
- `competencies` (`id`, `program_id` FK `programs.id` `RESTRICT`, `parent_id` FK `competencies.id` `RESTRICT NULL`, `name`, `code`, unique `(program_id, code)`, `DATETIME(6)`)
- `institutions` (`id`, `name`, `code` unique, `source_url`, `DATETIME(6)`)
- `formations` (`id`, `period_id` FK `periods.id` `RESTRICT`, `institution_id` FK `institutions.id` `RESTRICT`, `code`, `title`, `requirements` JSON, `source_url`, `verified_at` `DATETIME(6) NULL`, unique `(period_id, institution_id, code)`, `DATETIME(6)`)

## 2. `M03-001` — Program (`PG-022`)
- **Action, Query & Policy:** `App\Domain\MasterData\Actions\ProgramAction`, `App\Domain\MasterData\Queries\MasterDataOverviewQuery`, `App\Policies\MasterDataPolicy`
- **Permission:** `m03.program` (konsol `PG-022` dilindungi `master_data.viewAny` untuk admin dengan izin `m03.*`)
- **Endpoint (`PG-022`):**
  - `GET /admin/master-data` (`admin.master_data.index`, `auth`, `verified`, policy `master_data.viewAny`)
  - `POST /admin/master-data/programs` (`admin.master_data.programs.store`, `can:m03.program`, `throttle:security-admin`)
  - `PUT /admin/master-data/programs/{program}` (`admin.master_data.programs.update`, `can:m03.program`, `throttle:security-admin`)
  - `DELETE /admin/master-data/programs/{program}` (`admin.master_data.programs.destroy`, `can:m03.program`, `throttle:security-admin`)
- **Aturan & Invariant:**
  - `slug` unik (`^[a-z0-9-]+$`) dan immutable setelah dibuat.
  - Penghapusan program ditolak apabila sudah memiliki referensi di `periods` atau `competencies`.
  - Seluruh mutasi tercatat di `audit_logs` (`m03.program.*`).
