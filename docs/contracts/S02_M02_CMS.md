# Kontrak & Keputusan Implementasi — S02 M02 CMS (`M02-001` s.d. `M02-010`)

## 1. Skema Tabel V3 (`2026_12_15_000004_create_cms_foundation_tables.php`)
- `pages` (`id`, `slug` unique, `title`, `body`, `status` [`draft`|`published`|`archived`], `published_at` `DATETIME(6) NULL`, `DATETIME(6)`)
- `articles` (`id`, `author_id` FK `users.id` `RESTRICT`, `slug` unique, `title`, `body`, `status`, `published_at` `DATETIME(6) NULL`, `DATETIME(6)`)
- `media_files` (`id`, `owner_id` nullable FK `users.id` `RESTRICT`, `disk`, `path`, `mime`, `size_bytes`, `sha256` `CHAR(64)`, `visibility` [`public`|`private`], unique `(disk, path)`, `DATETIME(6)`)
- `banners` (`id`, `media_id` FK `media_files.id` `RESTRICT`, `title`, `target_url`, `start_at` `DATETIME(6)`, `end_at` `DATETIME(6)`, `status` [`draft`|`active`|`archived`], `DATETIME(6)`)

## 2. `M02-001` — Homepage (`PG-001`)
- **Action & Services:** `App\Domain\Cms\Actions\HomepageAction`, `App\Domain\Cms\Services\HtmlSanitizer`, `App\Policies\CmsPolicy`
- **Permission:** `m02.homepage`
- **Endpoint:**
  - `GET /` (`home`, publik) — menampilkan konten terbit (`pages.slug = 'home'`), banner aktif (`status = 'active'`, `start_at <= now <= end_at`, hanya `media_files.visibility = 'public'`), ringkasan artikel terbit, dan katalog/CTA.
  - `PUT /admin/website-and-cms/homepage` (`admin.cms.homepage.draft`, `auth`, `verified`, `can:m02.homepage`, `throttle:api-write`) — simpan draft `pages` (`slug = 'home'`).
  - `POST /admin/website-and-cms/homepage/publish` (`admin.cms.homepage.publish`, `auth`, `verified`, `can:m02.homepage`, `throttle:api-write`) — terbitkan `pages` (`slug = 'home'`) dengan `published_at`.
- **Aturan & Invariant:**
  - HTML disanitasi via `HtmlSanitizer` (menolak `<script>`, `<iframe>`, `on*`, skema `javascript:`).
  - Cache publik (`cms.homepage.public.v1`) hanya menyimpan data terbit non-privat (tidak pernah meng-cache data user/session, draft, atau media `private`).
  - Draft dan konten terjadwal masa depan (`published_at > now`) tidak tampil di `GET /`.

---

## 3. `M02-002` — Landing Page (`PG-041`)
- **Action & Policy:** `App\Domain\Cms\Actions\LandingPageAction`, `App\Policies\CmsPolicy::manageLandingPage`
- **Permission:** `m02.landing-page`
- **Penyimpanan V3 (`pages`):** Setiap program slug `{slug}` dipetakan ke baris `pages` dengan `slug = "program-{slug}"` agar terisolasi dari halaman statis lain (`home`, dll.).
- **Endpoint:**
  - `GET /programs/{slug}` (`programs.show`, publik) — menampilkan landing page terbit (`status = 'published'`, `published_at <= now('UTC')`) dan banner publik aktif; mengembalikan `404` bila belum ada atau masih draft/terjadwal di masa depan.
  - `PUT /admin/website-and-cms/landing-pages/{slug}` (`admin.cms.landing_pages.draft`, `auth`, `verified`, `can:m02.landing-page`, `throttle:api-write`) — simpan draft dengan sanitasi HTML & invalidasi cache.
  - `POST /admin/website-and-cms/landing-pages/{slug}/publish` (`admin.cms.landing_pages.publish`, `auth`, `verified`, `can:m02.landing-page`, `throttle:api-write`) — terbitkan landing page program & invalidasi cache.

---

## 4. `M02-003` — Katalog (`PG-002`)
- **Action & Policy:** `App\Domain\Cms\Actions\KatalogAction`, `App\Policies\CmsPolicy::manageCatalog`
- **Permission:** `m02.katalog`
- **Endpoint:**
  - `GET /programs` (`programs.index`, publik) — menampilkan pengantar katalog (`pages.slug = 'catalog'` bila terbit) dan daftar landing page program terbit (`pages.slug LIKE 'program-%'`, `status = 'published'`, `published_at <= now('UTC')`), mendukung filter query `q` dan `program`.
  - `PUT /admin/website-and-cms/catalog` (`admin.cms.catalog.draft`, `auth`, `verified`, `can:m02.katalog`, `throttle:api-write`) — simpan draft pengantar katalog (`pages.slug = 'catalog'`) dengan sanitasi HTML & invalidasi cache.
  - `POST /admin/website-and-cms/catalog/publish` (`admin.cms.catalog.publish`, `auth`, `verified`, `can:m02.katalog`, `throttle:api-write`) — terbitkan pengantar katalog & invalidasi cache.
- **Aturan & Invariant:**
  - Cache publik (`cms.catalog.public.v1`) hanya menyimpan konten terbit non-privat; draft dan konten terjadwal masa depan tidak pernah tampil.

---

## 5. `M02-004` — Artikel (`PG-004`)
- **Action & Policy:** `App\Domain\Cms\Actions\ArtikelAction`, `App\Policies\CmsPolicy::manageArticles`
- **Permission:** `m02.artikel`
- **Tabel V3:** `articles` (`author_id`, `slug`, `title`, `body`, `status`, `published_at` `DATETIME(6) NULL`), `audit_logs`
- **Endpoint:**
  - `GET /articles` (`articles.index`, publik) — daftar artikel terbit (`status = 'published'`, `published_at <= now('UTC')`), mendukung filter pencarian `q`.
  - `GET /articles/{slug}` (`articles.show`, publik) — detail artikel terbit; mengembalikan `404` bila draft atau terjadwal masa depan.
  - `POST /admin/website-and-cms/articles` (`admin.cms.articles.store`, `auth`, `verified`, `can:m02.artikel`, `throttle:api-write`) — buat draft artikel baru (`author_id` dari session).
  - `PUT /admin/website-and-cms/articles/{article}` (`admin.cms.articles.update`, `auth`, `verified`, `can:m02.artikel`, `throttle:api-write`) — perbarui artikel dengan sanitasi HTML.
  - `POST /admin/website-and-cms/articles/{article}/publish` (`admin.cms.articles.publish`, `auth`, `verified`, `can:m02.artikel`, `throttle:api-write`) — publikasi langsung atau terjadwal (`published_at`).
- **Aturan & Invariant:**
  - `author_id` selalu diambil dari session actor saat pembuatan; HTML disanitasi via `HtmlSanitizer`.
  - TTL cache publik (`cms.articles.public.v1`) dibatasi paling lama hingga jadwal `published_at` artikel terjadwal terdekat agar publikasi terjadwal langsung tayang tepat waktu tanpa membocorkan konten sebelum waktunya.

---

## 6. `M02-005` — FAQ (`PG-046`)
- **Action & Policy:** `App\Domain\Cms\Actions\FaqAction`, `App\Policies\CmsPolicy::manageFaq`
- **Permission:** `m02.faq`
- **Penyimpanan V3 (`pages`):** Setiap kategori bantuan disimpan sebagai baris `pages` dengan `slug = "faq-{category}"`, `title` = nama kategori, dan `body` = JSON terstruktur berisi `items` (`question`, `answer_html` yang disanitasi via `HtmlSanitizer`).
- **Endpoint:**
  - `GET /faq` (`faq.index`, publik) — menampilkan kategori FAQ terbit (`status = 'published'`, `published_at <= now('UTC')`), mendukung filter `category` dan pencarian `q`.
  - `PUT /admin/website-and-cms/faqs/{category}` (`admin.cms.faqs.draft`, `auth`, `verified`, `can:m02.faq`, `throttle:api-write`) — simpan draft kategori FAQ.
  - `POST /admin/website-and-cms/faqs/{category}/publish` (`admin.cms.faqs.publish`, `auth`, `verified`, `can:m02.faq`, `throttle:api-write`) — terbitkan kategori FAQ.
- **Aturan & Invariant:**
  - Draft dan kategori terjadwal masa depan tidak tampil pada `GET /faq`; setiap jawaban disanitasi via `HtmlSanitizer`.

---

## 7. `M02-006` — SEO & Konsol CMS (`PG-021`)
- **Action, Query & Policy:** `App\Domain\Cms\Actions\SeoAction`, `App\Domain\Cms\Queries\CmsOverviewQuery`, `App\Policies\CmsPolicy::viewAny` / `manageSeo`
- **Permission:** `m02.seo` (konsol `PG-021` menggunakan `cms.viewAny` untuk editor yang memiliki salah satu izin `m02.*`)
- **Penyimpanan V3 (`pages`):** Konfigurasi metadata SEO disimpan di `pages` (`slug = 'seo-config'`) sebagai JSON tervalidasi `{entries: {route_key: {meta_title, meta_description, canonical_url, robots}}}` dengan siklus `draft` -> `published`.
- **Endpoint:**
  - `GET /sitemap.xml` (`sitemap.xml`, publik) — menghasilkan XML sitemap hanya berisi URL publik yang terbit (`/` , `/programs`, `/articles`, `/faq`, serta `/programs/{slug}` & `/articles/{slug}` yang berstatus `published` dan `published_at <= now('UTC')`), tanpa draft, konten terjadwal masa depan, atau URL admin/privat.
  - `GET /admin/website-and-cms` (`admin.cms.index`, `auth`, `verified`, policy `cms.viewAny`) — halaman konsol CMS `PG-021`.
  - `PUT /admin/website-and-cms/seo` (`admin.cms.seo.draft`, `auth`, `verified`, `can:m02.seo`, `throttle:api-write`) — simpan draft metadata SEO & canonical.
  - `POST /admin/website-and-cms/seo/publish` (`admin.cms.seo.publish`, `auth`, `verified`, `can:m02.seo`, `throttle:api-write`) — terbitkan metadata SEO & invalidasi cache publik.
- **Aturan & Invariant:**
  - `canonical_url` divalidasi hanya menerima path relatif `/` (bukan `//`) atau URL `http://`/`https://`; skema `javascript:`/`data:` ditolak.
  - Draft konfigurasi SEO tidak memengaruhi halaman publik atau `sitemap.xml` sebelum diterbitkan.

---

## 8. `M02-007` — Banner (`PG-021`)
- **Action & Policy:** `App\Domain\Cms\Actions\BannerAction`, `App\Policies\CmsPolicy::manageBanners`
- **Permission:** `m02.banner`
- **Tabel V3:** `banners` (`media_id`, `title`, `target_url`, `start_at`, `end_at`, `status` [`draft`|`active`|`archived`]), `media_files`, `audit_logs`
- **Endpoint (`PG-021`):**
  - `POST /admin/website-and-cms/banners` (`admin.cms.banners.store`, `auth`, `verified`, `can:m02.banner`, `throttle:api-write`) — membuat banner terjadwal.
  - `PUT /admin/website-and-cms/banners/{banner}` (`admin.cms.banners.update`, `auth`, `verified`, `can:m02.banner`, `throttle:api-write`) — memperbarui jadwal, target URL, media, atau status banner.
- **Aturan & Invariant:**
  - `media_id` wajib merujuk ke `media_files` dengan `visibility = 'public'` (media `private` ditolak).
  - `end_at` wajib lebih lambat dari `start_at`, dan `target_url` divalidasi aman (`/` atau `http(s)://`).
  - `BannerAction::activePublicBanners()` menggunakan cache `cms.banners.active.v1` dengan TTL dinamis hingga batas `start_at`/`end_at` terdekat.

---

## 9. `M02-008` — Testimoni (`PG-021`)
- **Action & Policy:** `App\Domain\Cms\Actions\TestimoniAction`, `App\Policies\CmsPolicy::manageTestimonials`
- **Permission:** `m02.testimoni`
- **Penyimpanan V3 (`pages`):** Setiap testimoni disimpan di `pages` (`slug = "testimonial-{ulid}"`) dengan siklus moderasi: `draft` (`pending`) -> `published` (`approved`, terverifikasi) atau `archived` (`rejected`).
- **Endpoint:**
  - `POST /app/testimonials` (`app.testimonials.store`, `auth`, `verified`, `throttle:api-write`) — peserta mengirim testimoni (selalu masuk status `draft`/`pending`, tidak pernah langsung terbit).
  - `POST /admin/website-and-cms/testimonials` (`admin.cms.testimonials.store`, `auth`, `verified`, `can:m02.testimoni`, `throttle:api-write`) — editor menyimpan draft testimoni.
  - `POST /admin/website-and-cms/testimonials/{page}/moderate` (`admin.cms.testimonials.moderate`, `auth`, `verified`, `can:m02.testimoni`, `throttle:api-write`) — moderasi (`approve` / `reject`) dan verifikasi testimoni.
- **Aturan & Invariant:**
  - Publik (`GET /`) hanya melihat testimoni terbit & terverifikasi (`status = 'published'`, `published_at <= now('UTC')`), tanpa mengekspos `user_id` pengirim atau catatan moderasi.
  - Pengiriman oleh peserta selalu masuk antrean `pending` dan tidak bisa mem-bypass status via payload.

---

## 10. `M02-009` — Media Library (`PG-021`)
- **Action & Policy:** `App\Domain\Cms\Actions\MediaLibraryAction`, `App\Policies\CmsPolicy::manageMediaLibrary`
- **Permission:** `m02.media-library`
- **Tabel V3:** `media_files` (`owner_id`, `disk`, `path`, `mime`, `size_bytes`, `sha256`, `visibility`), `banners`, `audit_logs`
- **Endpoint (`PG-021`):**
  - `POST /admin/website-and-cms/media` (`admin.cms.media.store`, `auth`, `verified`, `can:m02.media-library`, `throttle:api-write`) — unggah file tervalidasi ke disk privat (`local`) atau `public`.
  - `GET /admin/website-and-cms/media/{media}` (`admin.cms.media.show`, `auth`, `verified`, `can:m02.media-library`) — unduh/stream aset dengan header `Cache-Control: private, no-store` dan `X-Content-Type-Options: nosniff`.
  - `DELETE /admin/website-and-cms/media/{media}` (`admin.cms.media.destroy`, `auth`, `verified`, `can:m02.media-library`, `throttle:api-write`) — hapus aset jika tidak direferensikan oleh `banners`.
- **Aturan & Invariant:**
  - Tipe MIME yang diizinkan hanya `image/jpeg`, `image/png`, `image/webp`, `application/pdf` (maks 5 MB; menolak `.svg`/`.html`/`.php`).
  - Disk & path (`cms/media/YYYY/MM/{ulid}.{ext}`) ditentukan server berdasarkan `visibility` (`private` -> `local`, `public` -> `public`), dengan checksum `sha256` konten file nyata.
  - Menolak penghapusan bila `media_files.id` masih direferensikan di `banners`.

---

## 11. `M02-010` — Pencarian Publik (`PG-047`)
- **Action & Policy:** `App\Domain\Cms\Actions\PencarianAction`, `App\Policies\CmsPolicy::manageSearch`
- **Permission:** `m02.pencarian`
- **Endpoint:**
  - `GET /search` (`search.index`, publik) — pencarian lintas konten publik terbit (`program`, `article`, `faq`), mendukung filter `q` dan `type` (`all` | `program` | `article` | `faq`).
  - `POST /admin/website-and-cms/search/reindex` (`admin.cms.search.reindex`, `auth`, `verified`, `can:m02.pencarian`, `throttle:api-write`) — membangun ulang indeks pencarian publik & mencatat audit log `m02.search.reindexed`.
- **Aturan & Invariant:**
  - Indeks (`cms.search.index.v1`, TTL dinamis hingga jadwal terbit terdekat) hanya memasukkan item berstatus `published` dengan `published_at <= now('UTC')`; mengecualikan draft, konten masa depan, `seo-config`, dan aset `private`.

---

## 12. `M02-011` — Tema (`PG-018` & Global)
- **Service:** `App\Domain\Cms\Services\TemaService`
- **Fitur:** Validasi mode tema (`light`, `dark`, `system`), token warna light/dark, kontrol toggle tema responsif di `PublicLayout` dan panel Tampilan & Tema di `PG-018` (`/app/settings`).

## 13. `M02-012` — PWA & Offline Fallback (`PG-007`)
- **Service & Controller:** `App\Domain\Cms\Services\PwaService`, `App\Http\Controllers\Cms\PwaController`
- **Endpoint Publik:**
  - `GET /manifest.webmanifest` (`pwa.manifest`, `application/manifest+json`)
  - `GET /sw.js` (`pwa.sw`, `application/javascript`, `Cache-Control: no-cache`)
  - `GET /offline` (`pwa.offline`, halaman fallback offline `public/offline`)
- **Aturan & Invariant:**
  - Service Worker hanya men-cache shell fallback statis (`/offline`, `/favicon.ico`); dilarang men-cache `/api/*`, `/app/*`, `/admin/*`, `/settings/*`, `/login`, `/register`, atau respons berstatus terautentikasi/privat.










