# KaryaKampus — Portal Repositori Akademik & Agenda Universitas Riau (UNRI)

[![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Flowbite v4](https://img.shields.io/badge/Flowbite-v4.0-1C64F2?style=flat-square)](https://flowbite.com)
[![Laravel CI](https://img.shields.io/badge/CI-GitHub_Actions-2088FF?style=flat-square&logo=githubactions&logoColor=white)](.github/workflows/laravel.yml)

**KaryaKampus** adalah platform repositori akademik dan portal agenda kampus berbasis **Laravel 13** yang dirancang khusus untuk ekosistem **Universitas Riau (UNRI)**. Aplikasi ini memfasilitasi mahasiswa, dosen, dan pengelola kampus di seluruh **10 Fakultas** dan **62 Program Studi (S1 & D3)** untuk berbagi catatan kuliah, modul praktikum, ringkasan jurnal, karya mahasiswa, serta informasi seminar dan kompetisi ilmiah dalam satu portal terstruktur.

---

## Latar Belakang & Manfaat

- **Bagi Mahasiswa:** Menemukan catatan kuliah dan modul praktikum terkurasi lintas fakultas, menyaring materi per program studi atau topik, berdiskusi secara real-time tanpa muat ulang halaman (Ajax), serta memberikan poin apresiasi kepada penulis karya.
- **Bagi Dosen:** Mendistribusikan modul praktikum PDF secara aman menggunakan penyimpanan privat (`local` disk + Signed URL), memublikasikan agenda seminar/workshop resmi kampus, serta memantau diskusi akademik.
- **Bagi Administrator Kampus:** Mengelola tata kelola akun dan konten berbasis RBAC, memantau analitik kontribusi per fakultas dan kategori melalui grafik interaktif **Chart.js**, serta memantau log aktivitas secara *real-time* menggunakan **Server-Sent Events (SSE)**.

---

## Daftar Fitur Utama

1. **Direktori 10 Fakultas & 62 Program Studi Resmi UNRI**
   - Halaman eksplorasi interaktif (`/explore`), detail per fakultas (`/faculties/{faculty:code}`), dan detail per program studi (`/study-programs/{studyProgram:slug}`) mencakup seluruh fakultas resmi UNRI (`FMIPA`, `FT`, `FEB`, `FISIP`, `FKIP`, `FP`, `FPK`, `FK`, `FH`, `FKp`).
   - Pilihan Fakultas & Program Studi dinamis pada halaman Edit Profil (`/profile/edit`) yang otomatis menyinkronkan `study_program_id` dan `prodi`.
2. **Publikasi Markdown, Cover SVG Editorial & Lampiran PDF Signed URL**
   - Full CRUD dengan `FormRequest` berbahasa Indonesia, `PublicationService`, `CreatePublicationAction`, *Soft Deletes*, serta halaman Tempat Sampah & Pulihkan (`/publications/trash`).
   - Render Markdown aman via `Str::markdown(..., ['html_input' => 'strip', 'allow_unsafe_links' => false])` dengan `@tailwindcss/typography`.
   - Sampul karya disimpan di disk `public` (`storage/app/public/covers/*.svg`), sedangkan lampiran modul PDF disimpan di disk `local` privat (`storage/app/private/documents/*.pdf`) dan hanya dapat diunduh atau dipratinjau melalui **Signed URL**.
3. **Agenda Kampus & Diskusi Komentar Polimorfik (Ajax)**
   - Akses publik daftar dan detail agenda kampus UNRI (`/events`, `/events/{slug}`) dengan kontrol akses pembuatan/penyuntingan khusus `Dosen` dan `Admin` (`#[UsePolicy(StudyEventPolicy::class)]`).
   - Komentar polimorfik (`comments` untuk `Publication` & `StudyEvent`) dengan `$touches = ['commentable']`, tambah/hapus komentar via **Fetch API** + validasi 422 inline, serta live search & filter fakultas memanfaatkan `@fragment('publication-list')`.
4. **Autentikasi, RBAC Berlapis & Profil Akademik Singleton**
   - Autentikasi Blade lengkap (login dengan `Auth::attempt` & session regenerate, registrasi dengan validasi field `phone`, reset kata sandi, verifikasi email, dan konfirmasi kata sandi).
   - Profil akademik tunggal (`Route::singleton('profile', ProfileController::class)`) termasuk upload avatar (`storeAs`).
   - Gates (`Gate::before`, `access-admin`, `active-account`), Policies (`PublicationPolicy`, `StudyEventPolicy`), serta Custom & Terminable Middleware (`verified.member`, `role`, `owner.or.admin`, `LogRequestDuration`).
5. **Analitik Admin (Chart.js) & Transaksi Transfer Poin (`DB::transaction`)**
   - Panel `/admin/analytics` menggunakan Raw SQL (`DB::select`), Query Builder (`join`, `DB::raw`, `groupBy`, `having`, `upsert`, `chunk`), Eloquent Collections (`pluck`, `firstWhere`, `groupBy`, `countBy`, `filter`, `reduce`, `lazyById`), dan visualisasi **Chart.js** adaptif Light/Dark Mode.
   - Fitur transfer poin apresiasi antar-pengguna yang atomik menggunakan `DB::transaction`.
6. **Notifikasi In-App Berbasis Queue & Task Scheduling**
   - Event `CommentPosted` & `PublicationPublished` dengan Queued Listeners (`ShouldQueue`) mengirim notifikasi database `NewCommentNotification` dan bonus poin penulis.
   - Dropdown lonceng notifikasi di navbar dengan fitur *Mark as Read* via Ajax.
   - Custom Artisan Command `logs:prune --days=30` yang dijadwalkan harian di `routes/console.php`.
7. **HTTP Modern: Markdown Negotiation, Streaming & SSE**
   - Negosiasi konten pada `PublicationController@show`: `Accept: text/markdown` (`wantsMarkdown()`), `Accept: application/json`, dan HTML default.
   - `streamJson`, Server-Sent Events (`eventStream` + `StreamedEvent`) yang dikonsumsi di Dashboard via `EventSource`, Generator CSV stream (`/stream/report`), Response Macros (`apiSuccess`, `apiError`), serta toggle tema Light/Dark berbasis encrypted Cookie.
8. **UI Editorial Academic Slate + Emerald (Flowbite, Glassmorphism & Dark Mode)**
   - Antarmuka bersih dan responsif menggunakan **Tailwind CSS v4 + Flowbite v4** dengan *font pairing* editorial (**Newsreader** untuk judul, **Instrument Sans** untuk body, **JetBrains Mono** untuk kode & metrik), pola **Architectural Grid**, *ambient emerald/teal glow*, kartu **Frosted Glassmorphism** (`backdrop-blur`), *Unified Glass Command Search Bar* (shortcut `/`), *Editorial Index Grid* 10 fakultas, *Asymmetric Split Layout* pada halaman autentikasi, serta dukungan **Dark Mode penuh** (termasuk styling autofill browser).

---

## Tangkapan Layar Aplikasi

| Halaman Utama (Beranda) | Repositori Publikasi & Filter Fakultas |
| :---: | :---: |
| ![Beranda KaryaKampus](docs/screenshots/home.png) | ![Daftar Publikasi KaryaKampus](docs/screenshots/publications.png) |

| Detail Publikasi (Markdown & Lampiran PDF) | Eksplorasi 10 Fakultas UNRI |
| :---: | :---: |
| ![Detail Publikasi KaryaKampus](docs/screenshots/publication-detail.png) | ![Jelajah Fakultas UNRI](docs/screenshots/explore.png) |

| Agenda Kampus UNRI | Halaman Login & Akun Demo |
| :---: | :---: |
| ![Agenda Kampus UNRI](docs/screenshots/events.png) | ![Login KaryaKampus](docs/screenshots/login.png) |

| Dashboard Akademik & Live SSE | Analitik Admin (Chart.js) |
| :---: | :---: |
| ![Dashboard KaryaKampus](docs/screenshots/dashboard.png) | ![Analitik Admin KaryaKampus](docs/screenshots/admin-analytics.png) |

---

## Diagram Entity Relationship (ERD)

```mermaid
erDiagram
    FACULTIES ||--o{ STUDY_PROGRAMS : "memiliki"
    FACULTIES ||--o{ USERS : "menaungi"
    STUDY_PROGRAMS ||--o{ PROFILES : "dirujuk oleh"
    USERS ||--o| PROFILES : "memiliki satu"
    USERS ||--o{ PUBLICATIONS : "menulis"
    USERS ||--o{ STUDY_EVENTS : "menyelenggarakan"
    USERS ||--o{ COMMENTS : "mengirim"
    USERS ||--o{ ACTIVITY_LOGS : "mencatat"
    PUBLICATIONS }o--o{ TOPICS : "ditandai"
    PUBLICATIONS ||--o{ COMMENTS : "morphMany"
    STUDY_EVENTS ||--o{ COMMENTS : "morphMany"

    FACULTIES {
        bigint id PK
        string name
        string code UK
    }
    STUDY_PROGRAMS {
        bigint id PK
        bigint faculty_id FK
        string name
        string degree
        string slug UK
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
        bigint study_program_id FK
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
    NOTIFICATIONS {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at
    }
```

---

## Teknologi yang Digunakan

Berdasarkan pembacaan langsung `composer.json` dan `package.json`:

| Lapisan | Teknologi / Paket | Versi |
|---|---|---|
| **Bahasa & Runtime** | PHP | `^8.3` |
| **Framework Backend** | Laravel Framework | `^13.17` |
| **Autentikasi API** | Laravel Sanctum | `^4.5` |
| **Database Default** | SQLite (kompatibel MySQL/PostgreSQL) | Built-in |
| **CSS & UI Framework** | Tailwind CSS + `@tailwindcss/vite` | `^4.0.0` / `^4.1.11` |
| **Komponen UI & Tipografi** | Flowbite + `@tailwindcss/typography` | `^4.0.2` / `^0.5.20` |
| **Build Tool Frontend** | Vite (`laravel-vite-plugin` + `vite-plus`) | `^3.0.0` / `1.8.0` |
| **Visualisasi Grafik** | Chart.js (CDN) | `4.4.3` |
| **Testing & Code Quality** | PHPUnit, Larastan, Laravel Pint | `^12.5.23`, `^3.9`, `^1.27` |

---

## Pemetaan Implementasi Materi Perkuliahan & Teknologi Tambahan

| Modul / Aspek Penilaian | Implementasi di KaryaKampus | Lokasi File Utama |
|---|---|---|
| **1. Routing & Controllers** | `Route::view`, `redirect`, `permanentRedirect`, `match`, `whereNumber`/`whereAlpha`/`whereIn`, Implicit Enum Binding (`PublicationCategory`), `Route::scopeBindings()`, `Route::controller`, Invokable Controller, `Route::metadata`, Signed URL (`signed`), `Route::fallback`, `HasMiddleware`, `#[Middleware]` | [routes/web.php](routes/web.php), [AppServiceProvider.php](app/Providers/AppServiceProvider.php), [ExploreController.php](app/Http/Controllers/ExploreController.php), [PublicationController.php](app/Http/Controllers/PublicationController.php), [StudyEventController.php](app/Http/Controllers/StudyEventController.php), [PublishPublicationController.php](app/Http/Controllers/PublishPublicationController.php), [FallbackController.php](app/Http/Controllers/FallbackController.php) |
| **2. Blade Templating** | Template inheritance (`@yield`, `@hasSection`, `@stack`, `@hasStack`), partials (`@include*`, `@each`), Class & Anonymous Components (`<x-alert>`, `<x-card>`, `<x-badge>`, `<x-nav-menu>`/`<x-nav-item>` `@aware`, `<x-confirm-modal>`, `<x-empty-state>`), `<x-dynamic-component>`, `@inject`, `@fragment`, `Js::from`, `Blade::directive('datetime')`, `Blade::if('disk')`, `Blade::stringable(ReadingTime::class)`, `Blade::render` | [layouts/app.blade.php](resources/views/layouts/app.blade.php), [Alert.php](app/View/Components/Alert.php), [ReadingTime.php](app/Support/ReadingTime.php), [dashboard.blade.php](resources/views/dashboard.blade.php), [resources/views/components/](resources/views/components) |
| **3. HTTP Request & Response** | Typed helpers (`string()->trim()`, `integer`, `boolean`, `date`, `enum`, `has`, `filled`, `whenHas`, `only`, `mergeIfMissing`), Markdown Negotiation (`wantsMarkdown()`), `cache.headers`, Encrypted Cookie Tema, Response Macros (`apiSuccess`, `apiError`), `streamJson`, `eventStream` SSE (`StreamedEvent`), Generator `stream` | [PublicationController.php](app/Http/Controllers/PublicationController.php), [StreamController.php](app/Http/Controllers/StreamController.php), [ThemeController.php](app/Http/Controllers/ThemeController.php), [AppServiceProvider.php](app/Providers/AppServiceProvider.php) |
| **4. Database, QB & Eloquent** | Migrations + Composite Index + `SoftDeletes`, PHP Backed Enums, `Attribute` mutator (`ucfirst`), `scopePublished`, Relasi 1-1, 1-N, N-N (`withTimestamps`), `hasManyThrough`, Polymorphic `$touches`, Raw SQL (`DB::select`), Query Builder (`join`, `having`, `upsert`, `chunk`), `DB::transaction`, Eloquent Collections (`lazyById`, `reduce`, `countBy`) | [app/Models/](app/Models), [app/Enums/](app/Enums), [AnalyticsController.php](app/Http/Controllers/Admin/AnalyticsController.php), [PointTransferController.php](app/Http/Controllers/PointTransferController.php), [AcademicMetricsService.php](app/Services/AcademicMetricsService.php) |
| **5. Full CRUD, Form Request & Service/Action** | `StorePublicationRequest`, `UpdatePublicationRequest`, `StoreStudyEventRequest`, `UpdateStudyEventRequest`, `PublicationService`, `CreatePublicationAction` | [app/Http/Requests/](app/Http/Requests), [PublicationService.php](app/Services/PublicationService.php), [CreatePublicationAction.php](app/Actions/CreatePublicationAction.php) |
| **6. Authentication** | Blade Auth (`Auth::attempt`, session regenerate, register + `phone` & `faculty_id`, password reset, email verification, `password.confirm`), `bootstrap/app.php` (`redirectGuestsTo`, `redirectUsersTo`, `trimStrings`, `convertEmptyStringsToNull`), Singleton `ProfileController` | [app/Http/Controllers/Auth/](app/Http/Controllers/Auth), [ProfileController.php](app/Http/Controllers/ProfileController.php), [bootstrap/app.php](bootstrap/app.php) |
| **7. Authorization & Middleware** | `Gate::before`, `Gate::define`, `Gate::allowIf`/`denyIf`, `PublicationPolicy`, `StudyEventPolicy` (`#[UsePolicy]`), `EnsureUserVerifiedMember`, `EnsureUserHasRole`, `EnsureUserIsOwnerOrAdmin`, Terminable `LogRequestDuration`, middleware `alias` & `priority` | [app/Policies/](app/Policies), [app/Http/Middleware/](app/Http/Middleware), [bootstrap/app.php](bootstrap/app.php) |
| **8. File & Storage** | Disk `public` (`covers/*.svg`, `posters`, `avatars` via `storeAs`) + penghapusan file lama, Disk `local` privat (`documents/*.pdf`) via Signed URL `response()->download()` & `response()->file()` | [PublicationService.php](app/Services/PublicationService.php), [DocumentDownloadController.php](app/Http/Controllers/DocumentDownloadController.php), [UnriContentSeeder.php](database/seeders/UnriContentSeeder.php) |
| **9. Ajax & Versioned REST API** | Fetch API Comment CRUD + error 422 inline, Live `@fragment('publication-list')` search & filter fakultas, Sanctum Bearer Token, `RateLimiter::for('api')`, `/api/v1` (`X-API-Version: 1.0`, `Deprecation: true`) & `/api/v2` (`X-API-Version: 2.0`), standardisasi JSON error di `withExceptions` | [routes/api.php](routes/api.php), [app/Http/Controllers/Api/](app/Http/Controllers/Api), [CommentController.php](app/Http/Controllers/CommentController.php), [bootstrap/app.php](bootstrap/app.php) |
| **10. Teknologi Tambahan (Luar Kelas)** | Events (`CommentPosted`, `PublicationPublished`), Queued Listeners (`ShouldQueue`), In-App Database Notifications + Ajax Mark as Read, Artisan Command `logs:prune` + `Schedule::command(...)->daily()`, Markdown Safe Renderer (`Str::markdown`), Chart.js Analytics, GitHub Actions CI | [app/Events/](app/Events), [app/Listeners/](app/Listeners), [app/Notifications/](app/Notifications), [PruneOldActivityLogs.php](app/Console/Commands/PruneOldActivityLogs.php), [routes/console.php](routes/console.php), [.github/workflows/laravel.yml](.github/workflows/laravel.yml) |

---

## Panduan Instalasi & Menjalankan Lokal

```bash
# 1. Clone repository
git clone https://github.com/Lemion1/karya-kampus.git
cd karya-kampus

# 2. Instal dependensi PHP & JavaScript
composer install
npm install

# 3. Salin file environment & generate application key
cp .env.example .env
php artisan key:generate

# 4. Buat symlink storage publik (wajib agar cover SVG & avatar tampil)
php artisan storage:link

# 5. Siapkan database SQLite & jalankan migrasi + seeder UNRI
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate:fresh --seed

# 6. Build aset frontend (Tailwind CSS v4 + Flowbite)
npm run build

# 7. Jalankan server lokal & queue worker (pada 2 terminal terpisah)
php artisan serve
php artisan queue:work
```

Akses aplikasi di browser melalui `http://localhost:8000`.

---

## Akun Demo (Universitas Riau — FMIPA Sistem Informasi)

Seluruh akun demo hasil `UnriUserSeeder` menggunakan kata sandi **`password`**:

| Peran | Nama | Email | Fakultas / Prodi | Poin |
|---|---|---|---|---|
| **Admin Kampus** | `Admin KaryaKampus UNRI` | `admin@karyakampus.test` | FMIPA — S1 Sistem Informasi | `500` |
| **Dosen** | `Al Aminuddin, S.T., M.Sc` | `dosen@karyakampus.test` | FMIPA — S1 Sistem Informasi | `380` |
| **Mahasiswa** | `Sulthan Ghalib` | `mahasiswa@karyakampus.test` | FMIPA — S1 Sistem Informasi | `200` |

Selain 3 akun demo di atas, seeder juga menghasilkan **20 civitas akademika** (1 dosen dan 1 mahasiswa pada setiap 10 Fakultas UNRI), **25 publikasi Markdown**, **25 cover SVG**, **25 lampiran PDF**, **12 agenda kampus UNRI**, **87 komentar diskusi**, dan **30 log aktivitas**.

---

## Ringkasan Endpoint API

Dokumentasi lengkap request, response, alur Sanctum Bearer Token, contoh `curl`, dan format error JSON tersedia di **[docs/API.md](docs/API.md)**.

| Versi | Method | Endpoint | Auth | Keterangan |
|---|---|---|---|---|
| **v1** | `POST` | `/api/v1/login` | Publik | Mendapatkan Sanctum Bearer Token |
| **v1** | `POST` | `/api/v1/logout` | Sanctum | Mencabut token aktif |
| **v1** | `GET` | `/api/v1/user` | Sanctum | Detail akun, fakultas, & profil user |
| **v1** | `GET` | `/api/v1/publications` | Publik | Daftar publikasi terbit (`Cache::remember`, `X-API-Version: 1.0`, `Deprecation: true`) |
| **v1** | `POST/PUT/DELETE` | `/api/v1/publications/{slug}` | Sanctum | Buat, perbarui, & hapus publikasi |
| **v1** | `GET/PUT` | `/api/v1/profile` | Sanctum | Singleton profil akademik |
| **v2** | `GET` | `/api/v2/publications` | Publik | Daftar publikasi + `reading_time`, `comments_count`, `faculty` (`X-API-Version: 2.0`) |
| **v2** | `GET` | `/api/v2/publications/{slug}` | Publik | Detail publikasi v2 |

---

## Pengujian Otomatis (Testing)

Suite pengujian otomatis KaryaKampus mencakup:

- `tests/Feature/AuthTest.php` — Autentikasi Blade, validasi field `phone`, email verification, password reset/confirm, dan Profile Singleton.
- `tests/Feature/RoutingTest.php` — Global pattern, explicit binding, enum binding, scoped RMB, route metadata, Signed URL, controller middleware, dan fallback 404.
- `tests/Feature/BladeTemplatingTest.php` — Class & anonymous components, `@aware`, custom directives (`@datetime`, `@disk`), `ReadingTime`, dan render halaman utama.
- `tests/Feature/PublicationCrudTest.php` & `tests/Feature/StudyEventCrudTest.php` — Full CRUD, validasi Indonesia, ganti/hapus file, soft delete, trash/restore, dan force delete.
- `tests/Feature/AuthorizationAndAnalyticsTest.php` — Gates, Policies, `#[UsePolicy]`, custom & terminable middleware, Admin Analytics, dan transaksi transfer poin.
- `tests/Feature/RequestResponseTest.php` — Typed request helpers, Markdown/JSON/HTML negotiation, `cache.headers`, cookie tema, response macros, dan streaming/SSE.
- `tests/Feature/FileStorageTest.php` & `tests/Feature/PublicationApiTest.php` — Disk `public`/`local`, Sanctum API `v1`/`v2`, error JSON 401/403/404/422, serta Ajax Comment CRUD & `@fragment`.
- `tests/Feature/EcosystemFeaturesTest.php` — Queued notification + mark-as-read, event poin, Artisan command `logs:prune`, dan proteksi XSS Markdown.
- `tests/Feature/ContentNavigationSmokeTest.php` — Smoke test seluruh route publik, 10 fakultas, prodi, 25 publikasi, cover SVG, dan unduhan PDF Signed URL.

Jalankan seluruh pengujian dan verifikasi route cache:

```bash
php artisan route:cache && php artisan route:clear
php artisan test
```

---

## Referensi & Atribusi

- [Laravel 13 Official Documentation](https://laravel.com/docs) — Routing, Blade, Eloquent ORM, Sanctum, Queues, Scheduling, HTTP Streaming.
- [Tailwind CSS v4 Documentation](https://tailwindcss.com/docs) — Utility-first CSS & `@tailwindcss/typography`.
- [Flowbite Documentation](https://flowbite.com/docs/getting-started/laravel/) — Komponen UI interaktif (Navbar, Dropdown, Modal, Table, Card).
- [Chart.js Documentation](https://www.chartjs.org/docs/latest/) — Visualisasi grafik analitik admin.
- [Mermaid.js Documentation](https://mermaid.js.org/) — Diagram ERD pada dokumentasi Markdown.
- [Universitas Riau (UNRI)](https://unri.ac.id) — Referensi daftar resmi 10 Fakultas, Program Studi S1/D3, serta lokasi kampus.
