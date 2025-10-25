# 📚 Dokumentasi API Lengkap - Web Galeri UKK

## 🚀 Overview
Dokumentasi lengkap untuk semua API endpoints yang tersedia dalam sistem Web Galeri UKK. API ini menyediakan CRUD operations untuk semua tabel database.

## 🔗 Base URL
```
http://localhost:8000/api
```

## 📋 Daftar API Endpoints

### 1. 🧑‍💼 Petugas API
**Base Path:** `/api/petugas`

| Method | Endpoint | Description | Request Body |
|--------|----------|-------------|--------------|
| GET | `/petugas` | Ambil semua data petugas | - |
| GET | `/petugas/{id}` | Ambil data petugas by ID | - |
| POST | `/petugas` | Tambah petugas baru | `{"username": "string", "password": "string"}` |
| PUT | `/petugas/{id}` | Update petugas | `{"username": "string", "password": "string"}` |
| DELETE | `/petugas/{id}` | Hapus petugas | - |

**Validasi:**
- `username`: required, string, max:100, unique
- `password`: required, string, min:6, max:50

### 2. 📂 Kategori API
**Base Path:** `/api/kategori`

| Method | Endpoint | Description | Request Body |
|--------|----------|-------------|--------------|
| GET | `/kategori` | Ambil semua data kategori | - |
| GET | `/kategori/{id}` | Ambil data kategori by ID | - |
| POST | `/kategori` | Tambah kategori baru | `{"judul": "string"}` |
| PUT | `/kategori/{id}` | Update kategori | `{"judul": "string"}` |
| DELETE | `/kategori/{id}` | Hapus kategori | - |

**Validasi:**
- `judul`: required, string, max:255, unique

### 3. 📝 Posts API
**Base Path:** `/api/posts`

| Method | Endpoint | Description | Request Body |
|--------|----------|-------------|--------------|
| GET | `/posts` | Ambil semua data posts | - |
| GET | `/posts/{id}` | Ambil data post by ID | - |
| POST | `/posts` | Tambah post baru | `{"judul": "string", "isi": "string", "kategori_id": "integer", "petugas_id": "integer", "status": "enum", "views": "integer"}` |
| PUT | `/posts/{id}` | Update post | `{"judul": "string", "isi": "string", "kategori_id": "integer", "petugas_id": "integer", "status": "enum", "views": "integer"}` |
| DELETE | `/posts/{id}` | Hapus post | - |

**Validasi:**
- `judul`: required, string, max:150
- `isi`: nullable, string
- `kategori_id`: nullable, exists:kategori,id
- `petugas_id`: required, exists:petugas,id
- `status`: required, in:draft,published
- `views`: nullable, integer, min:0

### 4. 📸 Photos API
**Base Path:** `/api/photos`

| Method | Endpoint | Description | Request Body |
|--------|----------|-------------|--------------|
| GET | `/photos` | Ambil semua data photos | - |
| GET | `/photos/{id}` | Ambil data photo by ID | - |
| POST | `/photos` | Tambah photo baru | `{"gallery_id": "integer", "file_path": "string", "judul": "string", "caption": "string"}` |
| PUT | `/photos/{id}` | Update photo | `{"gallery_id": "integer", "file_path": "string", "judul": "string", "caption": "string"}` |
| DELETE | `/photos/{id}` | Hapus photo | - |

**Validasi:**
- `gallery_id`: required, exists:galleries,id
- `file_path`: required, string, max:255
- `judul`: required, string, max:100
- `caption`: nullable, string, max:255

### 5. 🖼️ Galleries API
**Base Path:** `/api/galleries`

| Method | Endpoint | Description | Request Body |
|--------|----------|-------------|--------------|
| GET | `/galleries` | Ambil semua data galleries | - |
| GET | `/galleries/{id}` | Ambil data gallery by ID | - |
| POST | `/galleries` | Tambah gallery baru | `{"caption": "string", "file_path": "string", "post_id": "integer", "position": "integer", "status": "integer"}` |
| PUT | `/galleries/{id}` | Update gallery | `{"caption": "string", "file_path": "string", "post_id": "integer", "position": "integer", "status": "integer"}` |
| DELETE | `/galleries/{id}` | Hapus gallery | - |

**Validasi:**
- `caption`: nullable, string
- `file_path`: required, string, max:255
- `post_id`: nullable, exists:posts,id
- `position`: required, integer
- `status`: required, integer

### 6. 👤 Profiles API
**Base Path:** `/api/profiles`

| Method | Endpoint | Description | Request Body |
|--------|----------|-------------|--------------|
| GET | `/profiles` | Ambil semua data profiles | - |
| GET | `/profiles/{id}` | Ambil data profile by ID | - |
| POST | `/profiles` | Tambah profile baru | `{"caption": "string", "file_path": "string", "post_id": "integer", "position": "integer", "status": "integer"}` |
| PUT | `/profiles/{id}` | Update profile | `{"caption": "string", "file_path": "string", "post_id": "integer", "position": "integer", "status": "integer"}` |
| DELETE | `/profiles/{id}` | Hapus profile | - |

**Validasi:**
- `caption`: nullable, string
- `file_path`: required, string, max:255
- `post_id`: nullable, exists:posts,id
- `position`: required, integer
- `status`: required, integer

## 📊 Response Format

### Success Response
```json
{
    "status": "success",
    "message": "Pesan sukses",
    "data": {
        // Data response
    }
}
```

### Error Response
```json
{
    "status": "error",
    "message": "Pesan error",
    "errors": {
        // Detail error validasi (jika ada)
    }
}
```

## 🔧 Status Codes

| Code | Description |
|------|-------------|
| 200 | OK - Request berhasil |
| 201 | Created - Resource berhasil dibuat |
| 404 | Not Found - Resource tidak ditemukan |
| 422 | Unprocessable Entity - Validasi gagal |
| 500 | Internal Server Error - Server error |

## 🧪 Testing dengan Postman

1. Import file `Complete_API_Postman_Collection.json` ke Postman
2. Set environment variable `base_url` ke `http://localhost:8000`
3. Jalankan server Laravel: `php artisan serve`
4. Test semua endpoints yang tersedia

## 🔐 Security Features

- **Password Hashing**: Password otomatis di-hash menggunakan bcrypt
- **Input Validation**: Semua input divalidasi sesuai aturan
- **Error Handling**: Error handling yang comprehensive
- **Relationship Loading**: Data terkait dimuat dengan eager loading

## 📝 Contoh Request/Response

### Create Petugas
**Request:**
```bash
POST /api/petugas
Content-Type: application/json

{
    "username": "admin",
    "password": "password123"
}
```

**Response:**
```json
{
    "status": "success",
    "message": "Petugas berhasil ditambahkan",
    "data": {
        "id": 1,
        "username": "admin"
    }
}
```

### Get All Posts with Relationships
**Request:**
```bash
GET /api/posts
```

**Response:**
```json
{
    "status": "success",
    "message": "Data posts berhasil diambil",
    "data": [
        {
            "id": 1,
            "judul": "Post Pertama",
            "isi": "Ini adalah isi post",
            "kategori_id": 1,
            "petugas_id": 1,
            "status": "published",
            "views": 10,
            "created_at": "2025-01-09T10:00:00.000000Z",
            "updated_at": "2025-01-09T10:00:00.000000Z",
            "category": {
                "id": 1,
                "judul": "Kategori Umum"
            },
            "petugas": {
                "id": 1,
                "username": "admin"
            }
        }
    ]
}
```

## 🚀 Ready to Use!

Semua API sudah siap digunakan dan telah ditest berfungsi dengan baik. File Postman Collection juga sudah tersedia untuk memudahkan testing.

---
**Created by:** AI Assistant  
**Date:** 2025-01-09  
**Version:** 1.0
