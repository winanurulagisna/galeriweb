# 📂 Dokumentasi Kelola Kategori
## Web Galeri Sekolah SMKN 4 Bogor

---

## 🎯 Overview

Halaman **Kelola Kategori** di panel admin memungkinkan admin untuk:
- ➕ **Menambah** kategori baru (Berita Sekolah, Kegiatan Sekolah, Ekstrakurikuler, Agenda, dll)
- ✏️ **Mengedit** nama kategori yang sudah ada
- 🗑️ **Menghapus** kategori yang tidak digunakan

---

## 📊 Struktur Database

### **Tabel `kategori_new`**
```sql
CREATE TABLE kategori_new (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

**Contoh Data:**
```sql
INSERT INTO kategori_new (judul, created_at, updated_at) VALUES
('Berita Sekolah', NOW(), NOW()),
('Kegiatan Sekolah', NOW(), NOW()),
('Ekstrakurikuler', NOW(), NOW()),
('Agenda', NOW(), NOW());
```

---

## 🔗 Relasi dengan Tabel Lain

### **Tabel `posts_new` (Berita)**
```sql
CREATE TABLE posts_new (
    id BIGINT PRIMARY KEY,
    judul VARCHAR(255),
    isi TEXT,
    kategori_id BIGINT,  -- FK ke kategori_new.id
    ...
    FOREIGN KEY (kategori_id) REFERENCES kategori_new(id)
);
```

**Relasi:** One-to-Many
- 1 Kategori → Many Posts
- Kategori tidak bisa dihapus jika masih digunakan oleh post

---

## 💻 File-File Terkait

### **1. Model: `app/Models/Category.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'kategori_new';  // ← Menggunakan tabel kategori_new
    
    protected $fillable = ['judul'];
    
    public $timestamps = true;
    
    // Relasi: 1 kategori punya banyak posts
    public function posts()
    {
        return $this->hasMany(Post::class, 'kategori_id');
    }
}
```

### **2. Controller: `app/Http/Controllers/Admin/CategoryAdminController.php`**
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryAdminController extends Controller
{
    // Index - Tampilkan semua kategori
    public function index()
    {
        $categories = Category::latest()->paginate(12);
        return view('admin.categories.index', compact('categories'));
    }

    // Store - Tambah kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100|unique:kategori_new,judul',
        ]);

        Category::create(['judul' => $validated['judul']]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    // Update - Edit kategori
    public function update(Request $request, Category $kategori)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100|unique:kategori_new,judul,' . $kategori->id,
        ]);

        $kategori->update(['judul' => $validated['judul']]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    // Destroy - Hapus kategori
    public function destroy(Category $kategori)
    {
        $kategori->delete();
        
        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
```

### **3. Legacy Admin Page: `public/admin/pages/kategori.php`**

**Lokasi:** `http://localhost/admin/?page=kategori`

**Fitur:**
- ✅ CRUD lengkap (Create, Read, Update, Delete)
- ✅ Validasi judul tidak boleh kosong
- ✅ Validasi judul tidak boleh duplikat
- ✅ Cek kategori digunakan sebelum hapus
- ✅ Alert success/error
- ✅ Form inline untuk tambah/edit

**Kode Utama:**
```php
<?php
// Validasi CREATE
if ($action === 'create') {
    $judul = trim($_POST['judul'] ?? '');
    
    // Validasi kosong
    if ($judul === '') {
        $error = 'Nama kategori tidak boleh kosong!';
    } else {
        // Validasi duplikat
        $checkSt = $mysqli->prepare('SELECT id FROM kategori_new WHERE judul = ? LIMIT 1');
        $checkSt->bind_param('s', $judul);
        $checkSt->execute();
        $exists = $checkSt->get_result()->fetch_assoc();
        
        if ($exists) {
            $error = 'Kategori sudah ada!';
        } else {
            // Insert
            $st = $mysqli->prepare('INSERT INTO kategori_new (judul, created_at, updated_at) VALUES (?, NOW(), NOW())');
            $st->bind_param('s', $judul);
            $st->execute();
            $success = 'Kategori berhasil ditambahkan!';
        }
    }
}

// Validasi DELETE
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    
    // Cek apakah digunakan
    $checkSt = $mysqli->prepare('SELECT COUNT(*) as count FROM posts_new WHERE kategori_id = ?');
    $checkSt->bind_param('i', $id);
    $checkSt->execute();
    $countData = $checkSt->get_result()->fetch_assoc();
    
    if ($countData['count'] > 0) {
        $error = 'Kategori tidak dapat dihapus karena masih digunakan oleh ' . $countData['count'] . ' berita!';
    } else {
        // Delete
        $st = $mysqli->prepare('DELETE FROM kategori_new WHERE id=?');
        $st->bind_param('i', $id);
        $st->execute();
        $success = 'Kategori berhasil dihapus!';
    }
}
?>
```

### **4. Views (Blade Templates)**

**Lokasi:** `resources/views/admin/categories/`

**File:**
- `index.blade.php` - List semua kategori
- `create.blade.php` - Form tambah kategori
- `edit.blade.php` - Form edit kategori

---

## 🔄 Alur Kerja

### **1. Tambah Kategori**
```
Admin klik "Tambah Kategori"
    ↓
Form muncul (inline)
    ↓
Admin input nama kategori
    ↓
Submit form
    ↓
Validasi:
  - Tidak boleh kosong ✓
  - Tidak boleh duplikat ✓
    ↓
Insert ke database
    ↓
Redirect dengan success message
```

### **2. Edit Kategori**
```
Admin klik "Edit" pada kategori
    ↓
Form edit muncul dengan data kategori
    ↓
Admin ubah nama kategori
    ↓
Submit form
    ↓
Validasi:
  - Tidak boleh kosong ✓
  - Tidak boleh duplikat (kecuali nama sendiri) ✓
    ↓
Update database
    ↓
Redirect dengan success message
```

### **3. Hapus Kategori**
```
Admin klik "Hapus" pada kategori
    ↓
Konfirmasi "Hapus kategori ini?"
    ↓
Cek apakah kategori digunakan oleh post
    ↓ Digunakan              ↓ Tidak digunakan
Error message          Delete dari database
(tidak bisa hapus)          ↓
                    Success message
```

---

## ✅ Validasi

### **1. Validasi Tambah Kategori**

**Server Side (PHP):**
```php
// Tidak boleh kosong
if ($judul === '') {
    $error = 'Nama kategori tidak boleh kosong!';
}

// Tidak boleh duplikat
$checkSt = $mysqli->prepare('SELECT id FROM kategori_new WHERE judul = ? LIMIT 1');
$checkSt->bind_param('s', $judul);
$checkSt->execute();
$exists = $checkSt->get_result()->fetch_assoc();

if ($exists) {
    $error = 'Kategori "' . htmlspecialchars($judul) . '" sudah ada!';
}
```

**Client Side (HTML):**
```html
<input type="text" name="judul" required maxlength="100" 
       placeholder="Contoh: Berita Sekolah, Kegiatan Sekolah">
```

### **2. Validasi Edit Kategori**

**Server Side (PHP):**
```php
// Tidak boleh duplikat (kecuali untuk kategori yang sama)
$checkSt = $mysqli->prepare('SELECT id FROM kategori_new WHERE judul = ? AND id != ? LIMIT 1');
$checkSt->bind_param('si', $judul, $id);
$checkSt->execute();
$exists = $checkSt->get_result()->fetch_assoc();

if ($exists) {
    $error = 'Kategori "' . htmlspecialchars($judul) . '" sudah ada!';
}
```

### **3. Validasi Hapus Kategori**

**Server Side (PHP):**
```php
// Cek apakah kategori digunakan oleh post
$checkSt = $mysqli->prepare('SELECT COUNT(*) as count FROM posts_new WHERE kategori_id = ?');
$checkSt->bind_param('i', $id);
$checkSt->execute();
$countData = $checkSt->get_result()->fetch_assoc();

if ($countData['count'] > 0) {
    $error = 'Kategori tidak dapat dihapus karena masih digunakan oleh ' . $countData['count'] . ' berita!';
}
```

**Client Side (JavaScript):**
```javascript
onsubmit="return confirm('Hapus kategori ini?')"
```

---

## 🎨 UI/UX

### **Alert Messages**

**Success Alert (Hijau):**
```html
<div class="card" style="background:#d1fae5; border-left:4px solid #10b981;">
    <p style="color:#065f46;">✓ Kategori berhasil ditambahkan!</p>
</div>
```

**Error Alert (Merah):**
```html
<div class="card" style="background:#fee2e2; border-left:4px solid #ef4444;">
    <p style="color:#991b1b;">✗ Kategori "Berita Sekolah" sudah ada!</p>
</div>
```

### **Table List**
- Hover effect pada row
- Action buttons (Edit & Hapus)
- Responsive design

### **Form**
- Inline form (muncul di halaman yang sama)
- Placeholder text untuk guidance
- Helper text untuk validasi
- Cancel button untuk kembali

---

## 🔐 Security

### **1. SQL Injection Prevention**
```php
// ✅ Menggunakan Prepared Statements
$st = $mysqli->prepare('INSERT INTO kategori_new (judul) VALUES (?)');
$st->bind_param('s', $judul);
$st->execute();

// ❌ JANGAN seperti ini
$mysqli->query("INSERT INTO kategori_new (judul) VALUES ('$judul')");
```

### **2. XSS Prevention**
```php
// ✅ Escape output
echo e($kategori['judul']);  // Helper function e() untuk escape HTML

// ❌ JANGAN seperti ini
echo $kategori['judul'];
```

### **3. CSRF Protection**
Laravel otomatis menambahkan CSRF token di form:
```html
<form method="POST">
    @csrf
    <!-- form fields -->
</form>
```

---

## 📈 Query untuk Statistik

### **Total Kategori**
```sql
SELECT COUNT(*) as total FROM kategori_new;
```

### **Kategori dengan Jumlah Post**
```sql
SELECT 
    k.id,
    k.judul,
    COUNT(p.id) as total_posts
FROM kategori_new k
LEFT JOIN posts_new p ON p.kategori_id = k.id
GROUP BY k.id
ORDER BY total_posts DESC;
```

### **Kategori yang Tidak Digunakan**
```sql
SELECT k.*
FROM kategori_new k
LEFT JOIN posts_new p ON p.kategori_id = k.id
WHERE p.id IS NULL;
```

### **Post per Kategori**
```sql
SELECT 
    k.judul as kategori,
    p.judul as post_title,
    p.created_at
FROM posts_new p
JOIN kategori_new k ON k.id = p.kategori_id
WHERE k.id = 1
ORDER BY p.created_at DESC;
```

---

## 🐛 Troubleshooting

### **Error: "Kategori sudah ada!"**

**Penyebab:** Nama kategori duplikat

**Solusi:** Gunakan nama yang berbeda atau edit kategori yang sudah ada

---

### **Error: "Kategori tidak dapat dihapus"**

**Penyebab:** Kategori masih digunakan oleh berita

**Solusi:**
1. Pindahkan semua berita ke kategori lain
2. Atau hapus semua berita di kategori tersebut
3. Baru hapus kategori

**Query untuk cek:**
```sql
SELECT COUNT(*) FROM posts_new WHERE kategori_id = 1;
```

---

### **Kategori tidak muncul di dropdown berita**

**Penyebab:** Cache atau query tidak refresh

**Solusi:**
```bash
php artisan cache:clear
php artisan view:clear
```

---

## 📝 Best Practices

### **1. Naming Convention**
```
✅ BAIK:
- Berita Sekolah
- Kegiatan Sekolah
- Ekstrakurikuler
- Agenda

❌ BURUK:
- berita
- KEGIATAN
- ekskul123
```

### **2. Jangan Hapus Kategori Default**
Kategori berikut sebaiknya tidak dihapus:
- Berita Sekolah
- Kegiatan Sekolah
- Ekstrakurikuler
- Agenda

### **3. Backup Sebelum Hapus**
```sql
-- Backup kategori
CREATE TABLE kategori_new_backup AS SELECT * FROM kategori_new;

-- Restore jika perlu
INSERT INTO kategori_new SELECT * FROM kategori_new_backup WHERE id = 1;
```

---

## 🎯 Summary

### **Fitur yang Sudah Ada:**

✅ **CRUD Lengkap** - Create, Read, Update, Delete  
✅ **Validasi Kosong** - Nama kategori tidak boleh kosong  
✅ **Validasi Duplikat** - Nama kategori tidak boleh sama  
✅ **Cek Relasi** - Kategori tidak bisa dihapus jika masih digunakan  
✅ **Alert Messages** - Success & error notifications  
✅ **Inline Forms** - Form muncul di halaman yang sama  
✅ **Security** - SQL injection & XSS prevention  

### **File Locations:**

- **Model:** `app/Models/Category.php`
- **Controller:** `app/Http/Controllers/Admin/CategoryAdminController.php`
- **Legacy Admin:** `public/admin/pages/kategori.php`
- **Views:** `resources/views/admin/categories/`

### **Access URL:**

- **Legacy Admin:** `http://localhost/admin/?page=kategori`
- **Laravel Route:** `http://localhost/admin/kategori` (jika route sudah didefinisikan)

---

**Dibuat untuk:** Web Galeri Sekolah SMKN 4 Bogor  
**Tanggal:** 10 November 2025  
**Framework:** Laravel 12 + Legacy PHP Admin  
**Database:** MySQL (tabel `kategori_new`)
