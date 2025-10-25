# Kelola Foto API - Panduan Lengkap

## 🎯 Fitur Baru yang Ditambahkan

### 1. Filter & Search
- ✅ Filter berdasarkan kategori (Acara Sekolah, Ekstrakurikuler, Berita & Kegiatan)
- ✅ Filter berdasarkan galeri/album
- ✅ Search berdasarkan judul foto
- ✅ Pagination dengan custom per_page

### 2. Bulk Delete
- ✅ Hapus multiple foto sekaligus
- ✅ Validasi ID foto
- ✅ Response jumlah foto yang dihapus

---

## 📡 API Endpoints

### 1. Get All Photos (dengan Filter & Search)

**Endpoint:** `GET /api/photos`

**Query Parameters:**
```
category     : string (optional) - Filter by category: 'acara sekolah', 'ekstrakurikuler', 'berita'
gallery_id   : integer (optional) - Filter by gallery ID
search       : string (optional) - Search by photo title
per_page     : integer (optional) - Items per page (default: 15, use 'all' for no pagination)
page         : integer (optional) - Page number (for pagination)
```

**Contoh Request:**

1. **Semua foto:**
```
GET /api/photos
```

2. **Filter kategori Acara Sekolah:**
```
GET /api/photos?category=acara%20sekolah
```

3. **Filter kategori Ekstrakurikuler:**
```
GET /api/photos?category=ekstrakurikuler
```

4. **Filter kategori Berita & Kegiatan:**
```
GET /api/photos?category=berita
```

5. **Filter by gallery:**
```
GET /api/photos?gallery_id=5
```

6. **Search by title:**
```
GET /api/photos?search=basket
```

7. **Kombinasi filter:**
```
GET /api/photos?category=acara%20sekolah&search=upacara&per_page=10
```

8. **Tanpa pagination:**
```
GET /api/photos?per_page=all
```

**Response Success:**
```json
{
  "status": "success",
  "message": "Data photos berhasil diambil",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 44,
        "gallery_id": 15,
        "file": "photos/pramuka.jpg",
        "judul": "Juara Pramuka",
        "created_at": "2025-10-22T10:49:01.000000Z",
        "updated_at": "2025-10-22T10:49:01.000000Z",
        "gallery": {
          "id": 15,
          "post_id": 10,
          "position": 1,
          "status": "active",
          "category": "ekstrakurikuler",
          "title": "Pramuka"
        }
      }
    ],
    "per_page": 15,
    "total": 50
  }
}
```

---

### 2. Bulk Delete Photos

**Endpoint:** `POST /api/photos/bulk-delete`

**Request Body:**
```json
{
  "ids": [1, 2, 3, 4, 5]
}
```

**Response Success:**
```json
{
  "status": "success",
  "message": "5 photo berhasil dihapus"
}
```

**Response Error (Validation):**
```json
{
  "status": "error",
  "message": "Validasi gagal",
  "errors": {
    "ids": ["ID photos wajib diisi"],
    "ids.0": ["Salah satu photo tidak ditemukan"]
  }
}
```

---

### 3. Get Single Photo

**Endpoint:** `GET /api/photos/{id}`

**Response Success:**
```json
{
  "status": "success",
  "message": "Data photo berhasil diambil",
  "data": {
    "id": 44,
    "gallery_id": 15,
    "file": "photos/pramuka.jpg",
    "judul": "Juara Pramuka",
    "created_at": "2025-10-22T10:49:01.000000Z",
    "updated_at": "2025-10-22T10:49:01.000000Z",
    "gallery": {
      "id": 15,
      "post_id": 10,
      "position": 1,
      "status": "active",
      "category": "ekstrakurikuler",
      "title": "Pramuka"
    }
  }
}
```

---

### 4. Create Photo

**Endpoint:** `POST /api/photos`

**Request Body:**
```json
{
  "gallery_id": 15,
  "file": "photos/new-photo.jpg",
  "judul": "Foto Baru"
}
```

**Response Success:**
```json
{
  "status": "success",
  "message": "Photo berhasil ditambahkan",
  "data": {
    "id": 45,
    "gallery_id": 15,
    "file": "photos/new-photo.jpg",
    "judul": "Foto Baru",
    "created_at": "2025-10-24T11:00:00.000000Z",
    "updated_at": "2025-10-24T11:00:00.000000Z"
  }
}
```

---

### 5. Update Photo

**Endpoint:** `PUT /api/photos/{id}`

**Request Body:**
```json
{
  "gallery_id": 15,
  "file": "photos/updated-photo.jpg",
  "judul": "Foto Updated"
}
```

**Response Success:**
```json
{
  "status": "success",
  "message": "Photo berhasil diperbarui",
  "data": {
    "id": 45,
    "gallery_id": 15,
    "file": "photos/updated-photo.jpg",
    "judul": "Foto Updated",
    "created_at": "2025-10-24T11:00:00.000000Z",
    "updated_at": "2025-10-24T11:05:00.000000Z"
  }
}
```

---

### 6. Delete Single Photo

**Endpoint:** `DELETE /api/photos/{id}`

**Response Success:**
```json
{
  "status": "success",
  "message": "Photo berhasil dihapus"
}
```

---

## 💡 Implementasi di Frontend Admin

### Contoh Filter Form (HTML + JavaScript)

```html
<!-- Filter & Search Form -->
<div class="filter-section mb-4">
  <div class="row">
    <!-- Category Filter -->
    <div class="col-md-3">
      <select id="categoryFilter" class="form-control">
        <option value="">Semua Kategori</option>
        <option value="acara sekolah">Acara Sekolah</option>
        <option value="ekstrakurikuler">Ekstrakurikuler</option>
        <option value="berita">Berita & Kegiatan</option>
      </select>
    </div>

    <!-- Gallery Filter -->
    <div class="col-md-3">
      <select id="galleryFilter" class="form-control">
        <option value="">Semua Galeri</option>
        <!-- Populated from API -->
      </select>
    </div>

    <!-- Search -->
    <div class="col-md-4">
      <input type="text" id="searchInput" class="form-control" placeholder="Cari judul foto...">
    </div>

    <!-- Search Button -->
    <div class="col-md-2">
      <button id="searchBtn" class="btn btn-primary w-100">
        <i class="fas fa-search"></i> Cari
      </button>
    </div>
  </div>
</div>

<!-- Bulk Actions -->
<div class="bulk-actions mb-3">
  <button id="selectAllBtn" class="btn btn-sm btn-secondary">
    <i class="fas fa-check-square"></i> Pilih Semua
  </button>
  <button id="bulkDeleteBtn" class="btn btn-sm btn-danger" disabled>
    <i class="fas fa-trash"></i> Hapus Terpilih (<span id="selectedCount">0</span>)
  </button>
</div>

<!-- Photos Table -->
<table class="table">
  <thead>
    <tr>
      <th width="30"><input type="checkbox" id="checkAll"></th>
      <th>ID</th>
      <th>Preview</th>
      <th>Judul</th>
      <th>Galeri</th>
      <th>Kategori</th>
      <th>Dibuat</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody id="photosTableBody">
    <!-- Populated from API -->
  </tbody>
</table>

<!-- Pagination -->
<div id="pagination"></div>
```

### JavaScript Implementation

```javascript
let selectedPhotos = [];

// Load photos with filters
function loadPhotos(page = 1) {
  const category = $('#categoryFilter').val();
  const galleryId = $('#galleryFilter').val();
  const search = $('#searchInput').val();
  
  let url = `/api/photos?page=${page}&per_page=15`;
  
  if (category) url += `&category=${encodeURIComponent(category)}`;
  if (galleryId) url += `&gallery_id=${galleryId}`;
  if (search) url += `&search=${encodeURIComponent(search)}`;
  
  $.get(url, function(response) {
    if (response.status === 'success') {
      renderPhotos(response.data.data);
      renderPagination(response.data);
    }
  });
}

// Render photos to table
function renderPhotos(photos) {
  const tbody = $('#photosTableBody');
  tbody.empty();
  
  photos.forEach(photo => {
    const categoryBadge = getCategoryBadge(photo.gallery?.category);
    
    tbody.append(`
      <tr>
        <td><input type="checkbox" class="photo-checkbox" value="${photo.id}"></td>
        <td>${photo.id}</td>
        <td><img src="/${photo.file}" width="60" height="60" style="object-fit: cover; border-radius: 8px;"></td>
        <td>${photo.judul}</td>
        <td>${photo.gallery?.title || '-'}</td>
        <td>${categoryBadge}</td>
        <td>${formatDate(photo.created_at)}</td>
        <td>
          <button class="btn btn-sm btn-primary" onclick="editPhoto(${photo.id})">
            <i class="fas fa-edit"></i>
          </button>
          <button class="btn btn-sm btn-danger" onclick="deletePhoto(${photo.id})">
            <i class="fas fa-trash"></i>
          </button>
        </td>
      </tr>
    `);
  });
}

// Get category badge HTML
function getCategoryBadge(category) {
  const badges = {
    'acara sekolah': '<span class="badge badge-primary">📅 Acara Sekolah</span>',
    'ekstrakurikuler': '<span class="badge badge-success">🏆 Ekstrakurikuler</span>',
    'berita': '<span class="badge badge-info">📰 Berita & Kegiatan</span>'
  };
  return badges[category] || '<span class="badge badge-secondary">📸 Galeri</span>';
}

// Bulk delete
$('#bulkDeleteBtn').click(function() {
  if (selectedPhotos.length === 0) return;
  
  if (confirm(`Hapus ${selectedPhotos.length} foto terpilih?`)) {
    $.ajax({
      url: '/api/photos/bulk-delete',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({ ids: selectedPhotos }),
      success: function(response) {
        alert(response.message);
        selectedPhotos = [];
        loadPhotos();
      },
      error: function(xhr) {
        alert('Gagal menghapus foto');
      }
    });
  }
});

// Checkbox handling
$(document).on('change', '.photo-checkbox', function() {
  const id = parseInt($(this).val());
  if ($(this).is(':checked')) {
    selectedPhotos.push(id);
  } else {
    selectedPhotos = selectedPhotos.filter(i => i !== id);
  }
  updateBulkDeleteButton();
});

// Update bulk delete button
function updateBulkDeleteButton() {
  $('#selectedCount').text(selectedPhotos.length);
  $('#bulkDeleteBtn').prop('disabled', selectedPhotos.length === 0);
}

// Event listeners
$('#categoryFilter, #galleryFilter').change(function() {
  loadPhotos();
});

$('#searchBtn').click(function() {
  loadPhotos();
});

$('#searchInput').keypress(function(e) {
  if (e.which === 13) loadPhotos();
});

// Initial load
$(document).ready(function() {
  loadPhotos();
});
```

---

## 🎨 Styling Recommendations

```css
/* Filter Section */
.filter-section {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 20px;
}

/* Bulk Actions */
.bulk-actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

/* Category Badges */
.badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
}

.badge-primary {
  background: linear-gradient(135deg, #54ACBF, #26658C);
}

.badge-success {
  background: linear-gradient(135deg, #26658C, #023859);
}

.badge-info {
  background: linear-gradient(135deg, #A7EBF2, #54ACBF);
  color: #023859;
}

/* Table Improvements */
.table tbody tr:hover {
  background-color: #f8f9fa;
}

.photo-checkbox {
  cursor: pointer;
  width: 18px;
  height: 18px;
}
```

---

## ✅ Checklist Implementasi

### Backend (Sudah Selesai)
- [x] Filter by category
- [x] Filter by gallery
- [x] Search by title
- [x] Pagination
- [x] Bulk delete endpoint
- [x] API routes

### Frontend (Perlu Implementasi)
- [ ] Filter dropdown kategori
- [ ] Filter dropdown galeri
- [ ] Search input
- [ ] Checkbox untuk select multiple
- [ ] Bulk delete button
- [ ] Badge kategori dengan warna
- [ ] Kolom kategori di tabel
- [ ] Pagination UI
- [ ] Loading state
- [ ] Error handling

---

## 🚀 Testing API

### Test dengan cURL

1. **Get all photos:**
```bash
curl http://127.0.0.1:8000/api/photos
```

2. **Filter by category:**
```bash
curl "http://127.0.0.1:8000/api/photos?category=acara%20sekolah"
```

3. **Search:**
```bash
curl "http://127.0.0.1:8000/api/photos?search=basket"
```

4. **Bulk delete:**
```bash
curl -X POST http://127.0.0.1:8000/api/photos/bulk-delete \
  -H "Content-Type: application/json" \
  -d '{"ids": [1, 2, 3]}'
```

---

## 📝 Notes

- API sudah support CORS jika diperlukan
- Semua response menggunakan format JSON standar
- Error handling sudah ditambahkan
- Validation messages dalam Bahasa Indonesia
- Pagination default 15 items per page
- Bisa disable pagination dengan `per_page=all`

---

## 🎯 Next Steps

1. Implementasi UI filter di halaman admin
2. Tambahkan checkbox untuk bulk actions
3. Styling badge kategori sesuai dengan public page
4. Tambahkan kolom ukuran file (optional)
5. Tambahkan status published/draft (optional)
6. Implementasi drag & drop untuk reorder photos (optional)

---

**Happy Coding! 🚀**
