# Petugas API Documentation

## Overview
API untuk operasi CRUD (Create, Read, Update, Delete) pada tabel `petugas`.

## Base URL
```
http://localhost:8000/api
```

## Database Schema
Tabel: `petugas`
- `id` (int, Primary Key, Auto Increment)
- `username` (varchar 100, Unique)
- `password` (varchar 50, Hashed)

## Endpoints

### 1. GET /api/petugas
**Description:** Mengambil semua data petugas

**Method:** `GET`

**Headers:**
```
Accept: application/json
```

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Data petugas berhasil diambil",
    "data": [
        {
            "id": 1,
            "username": "admin"
        },
        {
            "id": 2,
            "username": "petugas1"
        }
    ]
}
```

**Response Error (500):**
```json
{
    "status": "error",
    "message": "Gagal mengambil data petugas: [error message]"
}
```

---

### 2. GET /api/petugas/{id}
**Description:** Mengambil data petugas berdasarkan ID

**Method:** `GET`

**Parameters:**
- `id` (required): ID petugas

**Headers:**
```
Accept: application/json
```

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Data petugas berhasil diambil",
    "data": {
        "id": 1,
        "username": "admin"
    }
}
```

**Response Error (404):**
```json
{
    "status": "error",
    "message": "Petugas tidak ditemukan"
}
```

**Response Error (500):**
```json
{
    "status": "error",
    "message": "Gagal mengambil data petugas: [error message]"
}
```

---

### 3. POST /api/petugas
**Description:** Membuat petugas baru

**Method:** `POST`

**Headers:**
```
Accept: application/json
Content-Type: application/json
```

**Request Body:**
```json
{
    "username": "petugas_baru",
    "password": "password123"
}
```

**Validation Rules:**
- `username`: required, string, max 100 characters, unique
- `password`: required, string, min 6 characters, max 50 characters

**Response Success (201):**
```json
{
    "status": "success",
    "message": "Petugas berhasil ditambahkan",
    "data": {
        "id": 3,
        "username": "petugas_baru"
    }
}
```

**Response Error (422 - Validation Error):**
```json
{
    "status": "error",
    "message": "Validasi gagal",
    "errors": {
        "username": [
            "Username wajib diisi"
        ],
        "password": [
            "Password minimal 6 karakter"
        ]
    }
}
```

**Response Error (500):**
```json
{
    "status": "error",
    "message": "Gagal menambahkan petugas: [error message]"
}
```

---

### 4. PUT /api/petugas/{id}
**Description:** Mengupdate semua data petugas

**Method:** `PUT`

**Parameters:**
- `id` (required): ID petugas

**Headers:**
```
Accept: application/json
Content-Type: application/json
```

**Request Body:**
```json
{
    "username": "petugas_updated",
    "password": "newpassword123"
}
```

**Validation Rules:**
- `username`: required, string, max 100 characters, unique (except current record)
- `password`: nullable, string, min 6 characters, max 50 characters

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Petugas berhasil diperbarui",
    "data": {
        "id": 1,
        "username": "petugas_updated"
    }
}
```

**Response Error (404):**
```json
{
    "status": "error",
    "message": "Petugas tidak ditemukan"
}
```

**Response Error (422 - Validation Error):**
```json
{
    "status": "error",
    "message": "Validasi gagal",
    "errors": {
        "username": [
            "Username sudah digunakan"
        ]
    }
}
```

---

### 5. PATCH /api/petugas/{id}
**Description:** Mengupdate sebagian data petugas

**Method:** `PATCH`

**Parameters:**
- `id` (required): ID petugas

**Headers:**
```
Accept: application/json
Content-Type: application/json
```

**Request Body (contoh update username saja):**
```json
{
    "username": "petugas_patched"
}
```

**Request Body (contoh update password saja):**
```json
{
    "password": "newpassword123"
}
```

**Validation Rules:**
- `username`: required, string, max 100 characters, unique (except current record)
- `password`: nullable, string, min 6 characters, max 50 characters

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Petugas berhasil diperbarui",
    "data": {
        "id": 1,
        "username": "petugas_patched"
    }
}
```

---

### 6. DELETE /api/petugas/{id}
**Description:** Menghapus petugas berdasarkan ID

**Method:** `DELETE`

**Parameters:**
- `id` (required): ID petugas

**Headers:**
```
Accept: application/json
```

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Petugas berhasil dihapus"
}
```

**Response Error (404):**
```json
{
    "status": "error",
    "message": "Petugas tidak ditemukan"
}
```

**Response Error (500):**
```json
{
    "status": "error",
    "message": "Gagal menghapus petugas: [error message]"
}
```

## Postman Collection
Import file `Petugas_API_Postman_Collection.json` ke Postman untuk testing yang mudah.

## Environment Variables
Set up environment variables di Postman:
- `base_url`: `http://localhost:8000`
- `petugas_id`: `1` (untuk testing)

## Security Notes
- Password disimpan dalam bentuk hashed menggunakan Laravel Hash
- Password tidak dikembalikan dalam response API
- Username harus unique
- Semua endpoint memerlukan header `Accept: application/json`

## Error Codes
- `200`: Success
- `201`: Created
- `404`: Not Found
- `422`: Validation Error
- `500`: Internal Server Error
