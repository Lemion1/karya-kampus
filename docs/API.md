# Dokumentasi RESTful API — KaryaKampus

API KaryaKampus mendukung **versioning** (`/api/v1` dan `/api/v2`), autentikasi **Laravel Sanctum** (Bearer Token), Rate Limiting (`throttle:api`: 60 request/menit), serta format response JSON yang terstandarisasi.

---

## Format Response Standar

### Sukses
```json
{
  "status": "success",
  "message": "Daftar publikasi v1 berhasil diambil.",
  "data": {}
}
```

### Error (401, 403, 404, 422)
```json
{
  "status": "error",
  "message": "Data yang diberikan tidak valid.",
  "errors": {
    "title": ["Judul publikasi wajib diisi."]
  }
}
```

---

## 1. Autentikasi Sanctum (`/api/v1`)

### Login (Mendapatkan Token)
`POST /api/v1/login`

```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"mahasiswa@karyakampus.test","password":"password"}'
```

**Response `200 OK`:**
```json
{
  "status": "success",
  "message": "Login API berhasil.",
  "data": {
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "token_type": "Bearer",
    "user": {
      "id": 3,
      "name": "Sulthan Ghalib",
      "email": "mahasiswa@karyakampus.test",
      "role": "mahasiswa"
    }
  }
}
```

### Profil User Terautentikasi
`GET /api/v1/user` *(Memerlukan `Authorization: Bearer <TOKEN>`)*

```bash
curl http://localhost:8000/api/v1/user \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN>"
```

### Logout (Cabut Token)
`POST /api/v1/logout` *(Memerlukan `Authorization: Bearer <TOKEN>`)*

```bash
curl -X POST http://localhost:8000/api/v1/logout \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN>"
```

---

## 2. Publications & Profile API v1

> **Headers Response v1:** `X-API-Version: 1.0`, `Deprecation: true`

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| `GET` | `/api/v1/publications` | Publik | Daftar publikasi terbit (paginasi + `Cache::remember`) |
| `GET` | `/api/v1/publications/{slug}` | Publik | Detail publikasi |
| `POST` | `/api/v1/publications` | Sanctum | Buat publikasi baru (`201 Created`) |
| `PUT/PATCH` | `/api/v1/publications/{slug}` | Sanctum | Perbarui publikasi milik sendiri |
| `DELETE` | `/api/v1/publications/{slug}` | Sanctum | Soft delete publikasi milik sendiri |
| `GET` | `/api/v1/profile` | Sanctum | Lihat profil akademik pengguna |
| `PUT/PATCH` | `/api/v1/profile` | Sanctum | Perbarui profil akademik (`prodi`, `angkatan`, `bio`, `linkedin_url`) |

**Contoh `POST /api/v1/publications`:**
```bash
curl -X POST http://localhost:8000/api/v1/publications \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN>" \
  -d '{
    "title": "Ringkasan Arsitektur REST API",
    "body": "Penjelasan lengkap mengenai resource, status code, dan Sanctum token.",
    "category": "catatan_kuliah",
    "status": "published"
  }'
```

---

## 3. Publications API v2

> **Headers Response v2:** `X-API-Version: 2.0`

Menambahkan metadata akademik tambahan: `reading_time`, `comments_count`, dan objek `faculty`.

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| `GET` | `/api/v2/publications` | Publik | Daftar publikasi dengan metadata v2 |
| `GET` | `/api/v2/publications/{slug}` | Publik | Detail publikasi dengan metadata v2 |

**Contoh Request:**
```bash
curl http://localhost:8000/api/v2/publications \
  -H "Accept: application/json"
```

**Contoh Response `200 OK`:**
```json
{
  "status": "success",
  "message": "Daftar publikasi v2 berhasil diambil.",
  "data": {
    "data": [
      {
        "id": 1,
        "title": "Contoh Catatan Kuliah",
        "slug": "contoh-catatan-kuliah-101",
        "category": "catatan_kuliah",
        "category_label": "Catatan Kuliah",
        "status": "published",
        "views_count": 120,
        "published_at": "2026-11-20T08:00:00+00:00",
        "reading_time": "2 menit baca",
        "comments_count": 3,
        "faculty": {
          "id": 1,
          "name": "Fakultas Teknologi Informasi",
          "code": "FTI"
        },
        "author": {
          "id": 3,
          "name": "Sulthan Ghalib"
        },
        "topics": ["Laravel", "Basis Data"]
      }
    ]
  }
}
```
