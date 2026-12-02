# KaryaKampus — Platform Repositori Akademik & Agenda Kampus (Laravel 13)

**KaryaKampus** adalah portal web dan RESTful API berbasis **Laravel 13** yang dirancang untuk membantu **mahasiswa** dan **dosen** berbagi catatan kuliah, modul praktikum, ringkasan jurnal, karya mahasiswa, serta informasi agenda seminar dan lomba kampus dalam satu repositori terstruktur.

---

## Manfaat bagi Civitas Akademika

- **Untuk Mahasiswa:** Menemukan catatan kuliah, modul praktikum terverifikasi, berdiskusi akademik secara real-time (Ajax), serta mengapresiasi karya rekan dengan transfer poin akademik.
- **Untuk Dosen:** Mengelola dan menerbitkan modul praktikum privat (dilindungi Signed URL), memublikasikan agenda seminar/lomba resmi kampus, serta memantau keterlibatan mahasiswa.
- **Untuk Administrator Kampus:** Memantau analitik kontribusi per fakultas dan kategori melalui grafik interaktif (Chart.js), Raw SQL/Query Builder, dan live activity streaming (SSE).

---

## Fitur Utama

1. **Autentikasi & Profil Akademik Singleton**
   - Registrasi (dengan field `phone` & `faculty_id`), login (`Auth::attempt` + session regenerate), logout, reset kata sandi, verifikasi email, dan konfirmasi kata sandi.
   - Pengelolaan profil akademik tunggal (`/profile`, `/profile/edit`) termasuk upload avatar ke disk `public`.
2. **Repositori Publikasi & Agenda Kampus (Full CRUD)**
   - Publikasi dengan kategori (`catatan_kuliah`, `modul_praktikum`, `jurnal_ringkas`, `karya_mahasiswa`), topik *Many-to-Many*, Markdown Safe Renderer (`Str::markdown`), Soft Delete, serta halaman Trash/Restore.
   - Manajemen File Storage terpisah: sampul/poster di disk `public` (`storage:link`) dan lampiran modul PDF/ZIP di disk `local` (`storage/app/private`) yang hanya dapat diunduh atau dipratinjau inline melalui **Signed URL**.
3. **Otorisasi Berlapis (RBAC) & Middleware**
   - Role `admin`, `dosen`, dan `mahasiswa` dengan Gates (`Gate::before`, `access-admin`, `active-account`) dan Policies (`PublicationPolicy`, `StudyEventPolicy` via `#[UsePolicy]`).
   - Custom & Terminable Middleware (`verified.member`, `role`, `owner.or.admin`, `LogRequestDuration`).
4. **HTTP Modern, Ajax & RESTful API (`v1` & `v2`)**
   - Content & Markdown Negotiation (`Accept: text/markdown`), `streamJson`, Server-Sent Events (`eventStream`), Generator CSV stream, Response Macros, dan Cookie tema Light/Dark terenkripsi.
   - Diskusi komentar & live search `@fragment` via **Fetch API** tanpa reload.
   - RESTful API terversi (`/api/v1` dan `/api/v2`) dengan **Laravel Sanctum** Bearer Token dan `throttle:api`.
5. **Teknologi Ekosistem Tambahan**
   - Events & Queued Listeners (`CommentPosted`, `PublicationPublished`), In-App Database Notifications dengan Ajax Mark as Read, Custom Artisan Command (`logs:prune --days=30`) + Task Scheduling (`routes/console.php`), Chart.js Analytics, dan GitHub Actions CI.

---

## Diagram Entity Relationship (ERD)

```mermaid
erDiagram
    FACULTIES ||--o{ USERS : "has many"
    USERS ||--o| PROFILES : "has one"
    USERS ||--o{ PUBLICATIONS : "authors"
    USERS ||--o{ STUDY_EVENTS : "organizes"
    USERS ||--o{ COMMENTS : "writes"
    USERS ||--o{ ACTIVITY_LOGS : "generates"
    PUBLICATIONS }o--o{ TOPICS : "tagged with"
    PUBLICATIONS ||--o{ COMMENTS : "morphMany"
    STUDY_EVENTS ||--o{ COMMENTS : "morphMany"

    FACULTIES {
        bigint id PK
        string name
        string code UK
    }
    USERS {
        bigint id PK
        bigint faculty_id FK
        string name
        string email UK
        string phone
        string role
        boolean is_verified_member
        boolean active
        int points
        string avatar_path
    }
    PROFILES {
        bigint id PK
        bigint user_id FK
        string prodi
        smallint angkatan
        text bio
        string linkedin_url
    }
    PUBLICATIONS {
        bigint id PK
        bigint user_id FK
        string title
        string slug UK
        longtext body
        string category
        string status
        string cover_path
        string document_path
        bigint views_count
        timestamp published_at
        timestamp deleted_at
    }
    STUDY_EVENTS {
        bigint id PK
        bigint user_id FK
        string title
        string slug UK
        text description
        string location
        datetime event_date
        string registration_url
        string poster_path
    }
    TOPICS {
        bigint id PK
        string name
        string slug UK
    }
    COMMENTS {
        bigint id PK
        bigint user_id FK
        bigint commentable_id
        string commentable_type
        text body
    }
    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string method
        string path
        smallint status_code
        int duration_ms
        string ip_address
        timestamp created_at
    }
```

---

## Pemetaan Konsep Laravel 13

| No | Konsep / Modul | Implementasi di KaryaKampus | Lokasi File Utama |
|---|---|---|---|
| 1 | **Routing & Controllers** | `Route::view`, `redirect`, `permanentRedirect`, `match`, `whereNumber`/`whereAlpha`/`whereIn`, Implicit Enum Binding, `scopeBindings()`, `Route::controller`, Invokable Controller, `Route::metadata`, Signed URL, Fallback, `HasMiddleware`, `#[Middleware]` | [routes/web.php](routes/web.php), [AppServiceProvider.php](app/Providers/AppServiceProvider.php), [PublicationController.php](app/Http/Controllers/PublicationController.php), [StudyEventController.php](app/Http/Controllers/StudyEventController.php) |
| 2 | **Blade Templating** | Template Inheritance, `@include*`/`@each`, Class & Anonymous Components (`<x-alert>`, `<x-card>`, `<x-nav-item>` `@aware`), `<x-dynamic-component>`, `@inject`, `@fragment`, `Js::from`, `Blade::directive`, `Blade::if`, `Blade::stringable` | [layouts/app.blade.php](resources/views/layouts/app.blade.php), [Alert.php](app/View/Components/Alert.php), [ReadingTime.php](app/Support/ReadingTime.php), [dashboard.blade.php](resources/views/dashboard.blade.php) |
| 3 | **HTTP Request & Response** | Typed Request Helpers (`string`, `integer`, `boolean`, `date`, `enum`), Markdown Negotiation (`wantsMarkdown`), `cache.headers`, Encrypted Cookie Tema, Response Macros, `streamJson`, SSE `eventStream`, Generator `stream` | [PublicationController.php](app/Http/Controllers/PublicationController.php), [StreamController.php](app/Http/Controllers/StreamController.php), [ThemeController.php](app/Http/Controllers/ThemeController.php) |
| 4 | **Database, QB & Eloquent** | Migrations + Indexes + SoftDeletes, PHP Backed Enums, `Attribute` mutator, `scopePublished`, Relasi 1-1, 1-N, N-N, `hasManyThrough`, Polymorphic `$touches`, Raw SQL, Query Builder (`join`, `having`, `upsert`, `chunk`), `DB::transaction`, Collections (`lazyById`) | [app/Models/](app/Models), [AnalyticsController.php](app/Http/Controllers/Admin/AnalyticsController.php), [PointTransferController.php](app/Http/Controllers/PointTransferController.php), [AcademicMetricsService.php](app/Services/AcademicMetricsService.php) |
| 5 | **Full CRUD, Form Request & Service/Action** | `StorePublicationRequest`, `UpdatePublicationRequest`, `StoreStudyEventRequest`, `PublicationService`, `CreatePublicationAction` | [app/Http/Requests/](app/Http/Requests), [PublicationService.php](app/Services/PublicationService.php), [CreatePublicationAction.php](app/Actions/CreatePublicationAction.php) |
| 6 | **Authentication** | Blade Auth (`Auth::attempt`, session regenerate, register + `phone`, password reset, email verification, `password.confirm`), `bootstrap/app.php` (`redirectGuestsTo`, `redirectUsersTo`), Singleton `ProfileController` | [app/Http/Controllers/Auth/](app/Http/Controllers/Auth), [ProfileController.php](app/Http/Controllers/ProfileController.php), [bootstrap/app.php](bootstrap/app.php) |
| 7 | **Authorization & Middleware** | `Gate::before`, `Gate::define`, `Gate::allowIf`/`denyIf`, `PublicationPolicy`, `StudyEventPolicy` (`#[UsePolicy]`), `EnsureUserVerifiedMember`, `EnsureUserHasRole`, `EnsureUserIsOwnerOrAdmin`, Terminable `LogRequestDuration` | [app/Policies/](app/Policies), [app/Http/Middleware/](app/Http/Middleware) |
| 8 | **File & Storage** | Disk `public` (`covers`, `posters`, `avatars` via `storeAs`) + penghapusan file lama, Disk `local` privat (`documents`) via Signed URL `response()->download()` & `response()->file()` | [PublicationService.php](app/Services/PublicationService.php), [DocumentDownloadController.php](app/Http/Controllers/DocumentDownloadController.php) |
| 9 | **Ajax & Versioned REST API** | Fetch API Comment CRUD + 422 inline, Live `@fragment` search, Sanctum Bearer Token, `RateLimiter::for('api')`, `/api/v1` (with `Deprecation: true`) & `/api/v2`, JSON error handler | [routes/api.php](routes/api.php), [app/Http/Controllers/Api/](app/Http/Controllers/Api), [CommentController.php](app/Http/Controllers/CommentController.php) |
| 10 | **Teknologi Tambahan** | Events & Queued Listeners (`ShouldQueue`), In-App Database Notifications + Ajax Mark as Read, Artisan Command `logs:prune` + `Schedule`, `Str::markdown` Safe Renderer, Chart.js, GitHub Actions CI | [app/Events/](app/Events), [app/Notifications/](app/Notifications), [PruneOldActivityLogs.php](app/Console/Commands/PruneOldActivityLogs.php), [routes/console.php](routes/console.php), [.github/workflows/laravel.yml](.github/workflows/laravel.yml) |

---

## Panduan Instalasi & Menjalankan Lokal

```bash
# 1. Clone repository
git clone https://github.com/Lemion1/karya-kampus.git
cd karya-kampus

# 2. Instal dependensi PHP & salin environment
composer install
cp .env.example .env
php artisan key:generate

# 3. Siapkan database SQLite & jalankan migrasi + seeder
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan storage:link

# 4. Instal dependensi frontend & build aset Tailwind CSS
npm install
npm run build

# 5. Jalankan server lokal (dan queue worker di terminal terpisah)
php artisan serve
php artisan queue:work
```

### Menjalankan Test Suite

```bash
php artisan test
```

---

## Akun Demo (Hasil Seeder)

Seluruh akun demo menggunakan kata sandi **`password`**:

| Peran | Email | Hak Akses |
|---|---|---|
| **Admin Kampus** | `admin@karyakampus.test` | Akses penuh + `/admin/analytics` + bypass policy |
| **Dosen** | `dosen@karyakampus.test` | Buat & kelola publikasi serta agenda resmi kampus |
| **Mahasiswa** | `mahasiswa@karyakampus.test` | Buat & kelola publikasi pribadi, komentar, transfer poin |

---

## Ringkasan RESTful API

Dokumentasi lengkap request, response, autentikasi Sanctum, dan format error tersedia di [docs/API.md](docs/API.md).

- `POST /api/v1/login` — Mendapatkan Sanctum Bearer Token
- `POST /api/v1/logout` — Mencabut token aktif (`auth:sanctum`)
- `GET /api/v1/user` — Detail pengguna terautentikasi (`auth:sanctum`)
- `GET|POST|PUT|DELETE /api/v1/publications` — CRUD publikasi v1 (`X-API-Version: 1.0`, `Deprecation: true`)
- `GET|PUT /api/v1/profile` — Singleton profil akademik v1 (`auth:sanctum`)
- `GET /api/v2/publications` — Daftar & detail publikasi v2 dengan metadata `reading_time`, `comments_count`, dan `faculty` (`X-API-Version: 2.0`)

---

## Referensi & Atribusi

- [Laravel 13 Documentation](https://laravel.com/docs) — Routing, Blade, Eloquent, Sanctum, Queues, Scheduling, HTTP Streaming.
- [Tailwind CSS v4 Documentation](https://tailwindcss.com/docs) — Utilitas styling responsif.
- [Chart.js Documentation](https://www.chartjs.org/docs/latest/) — Visualisasi grafik analitik admin.
- [Mermaid.js Documentation](https://mermaid.js.org/) — Diagram ERD pada dokumentasi Markdown.
