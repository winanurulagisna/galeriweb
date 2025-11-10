# 📅 Dokumentasi Agenda Sekolah
## Web Galeri Sekolah SMKN 4 Bogor

---

## 🎯 Overview

Halaman **Agenda Sekolah** di panel admin memungkinkan admin untuk:
- ➕ **Menambah** agenda baru (rapat, acara, kegiatan, dll)
- ✏️ **Mengedit** agenda yang sudah ada
- 🗑️ **Menghapus** agenda
- 📋 **Melihat** semua agenda sekolah dengan status

**Penting:** 
- Semua data agenda disimpan di tabel **`agenda`** (tabel terpisah, bukan `posts_new`)
- Agenda **TIDAK memerlukan foto/gambar**, hanya data teks
- Agenda memiliki status: **Akan Datang**, **Berlangsung**, **Selesai**

---

## 📊 Struktur Database

### **Tabel `agenda`**
```sql
CREATE TABLE agenda (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NULL,
    tanggal DATE NOT NULL,
    lokasi VARCHAR(255) NULL,
    status ENUM('Selesai', 'Berlangsung', 'Akan Datang') DEFAULT 'Akan Datang',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

**Kolom:**
- `id` - Primary key
- `judul` - Judul agenda (required)
- `deskripsi` - Deskripsi detail agenda (optional)
- `tanggal` - Tanggal pelaksanaan (required)
- `lokasi` - Lokasi pelaksanaan (optional)
- `status` - Status agenda: Akan Datang / Berlangsung / Selesai
- `created_at`, `updated_at` - Timestamps

---

## 🔗 Query Database

### **Query untuk mendapatkan semua agenda:**
```sql
SELECT * FROM agenda ORDER BY tanggal DESC, id DESC;
```

### **Query agenda berdasarkan status:**
```sql
-- Agenda yang akan datang
SELECT * FROM agenda WHERE status = 'Akan Datang' ORDER BY tanggal ASC;

-- Agenda yang sedang berlangsung
SELECT * FROM agenda WHERE status = 'Berlangsung' ORDER BY tanggal DESC;

-- Agenda yang sudah selesai
SELECT * FROM agenda WHERE status = 'Selesai' ORDER BY tanggal DESC;
```

### **Query agenda berdasarkan tanggal:**
```sql
-- Agenda hari ini
SELECT * FROM agenda WHERE tanggal = CURDATE();

-- Agenda bulan ini
SELECT * FROM agenda 
WHERE MONTH(tanggal) = MONTH(CURDATE()) 
AND YEAR(tanggal) = YEAR(CURDATE())
ORDER BY tanggal ASC;

-- Agenda yang akan datang (dari hari ini)
SELECT * FROM agenda WHERE tanggal >= CURDATE() ORDER BY tanggal ASC;
```

---

## 💻 File-File Terkait

### **1. Legacy Admin Page: `public/admin/pages/agenda.php`**

**Lokasi:** `http://localhost/admin/?page=agenda`

**Fitur:**
- ✅ CRUD lengkap (Create, Read, Update, Delete)
- ✅ Filter otomatis hanya menampilkan posts dengan kategori_id = 7
- ✅ Form inline untuk tambah/edit
- ✅ Fokus pada data teks (judul, isi, tanggal) - **TIDAK ada upload foto**

**Kode Utama:**
```php
<?php
// CRUD Agenda: posts_new with kategori_id = 7 (Agenda Sekolah)

$kategoriId = 7; // Fixed kategori_id untuk Agenda Sekolah

// CREATE
if ($action === 'create') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul !== '') {
        $st = $mysqli->prepare('INSERT INTO posts_new (judul, isi, kategori_id, status, views, created_at, updated_at) VALUES (?, ?, ?, "published", 0, NOW(), NOW())');
        $st->bind_param('ssi', $judul, $isi, $kategoriId);
        $st->execute();
        $st->close();
    }
    header('Location: ?page=agenda'); exit;
}

// UPDATE
if ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($id > 0 && $judul !== '') {
        $st = $mysqli->prepare('UPDATE posts_new SET judul=?, isi=?, updated_at=NOW() WHERE id=? AND kategori_id=?');
        $st->bind_param('ssii', $judul, $isi, $id, $kategoriId);
        $st->execute();
        $st->close();
    }
    header('Location: ?page=agenda'); exit;
}

// DELETE
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $st = $mysqli->prepare('DELETE FROM posts_new WHERE id=? AND kategori_id=?');
        $st->bind_param('ii', $id, $kategoriId);
        $st->execute();
        $st->close();
    }
    header('Location: ?page=agenda'); exit;
}

// FETCH LIST (hanya kategori_id = 7)
$rows = [];
$st = $mysqli->prepare('SELECT id, judul, LEFT(isi,150) AS ringkas, created_at FROM posts_new WHERE kategori_id=? ORDER BY id DESC');
$st->bind_param('i', $kategoriId);
$st->execute();
$res = $st->get_result();
while ($r = $res->fetch_assoc()) { $rows[] = $r; }
$st->close();
?>
```

### **2. Sidebar Menu: `public/admin/index.php`**

**Menu Sidebar:**
```php
<!-- Konten Sekolah -->
<div class="nav-section">Konten Sekolah</div>
<a href="?page=galeri" class="<?php echo $page==='galeri'?'active':''; ?>">Kelola Galeri Sekolah</a>
<a href="?page=berita" class="<?php echo $page==='berita'?'active':''; ?>">Berita Sekolah</a>
<a href="?page=agenda" class="<?php echo $page==='agenda'?'active':''; ?>">Agenda Sekolah</a>
<a href="?page=kategori" class="<?php echo $page==='kategori'?'active':''; ?>">Kategori</a>
```

**Routing:**
```php
switch ($page) {
    case 'agenda':
        require __DIR__ . '/pages/agenda.php';
        break;
    // ... other cases
}
```

### **3. Views (Blade Templates) - Optional**

**Lokasi:** `resources/views/admin/agenda/`

**File:**
- `index.blade.php` - List semua agenda
- `create.blade.php` - Form tambah agenda
- `edit.blade.php` - Form edit agenda

---

## 🔄 Alur Kerja

### **1. Tambah Agenda**
```
Admin klik "Tambah" di halaman Agenda
    ↓
Form muncul (inline)
    ↓
Admin input:
  - Judul agenda (required)
  - Isi/deskripsi agenda
    ↓
Submit form
    ↓
Insert ke posts_new dengan kategori_id = 7
    ↓
Redirect ke halaman Agenda
```

### **2. Edit Agenda**
```
Admin klik "Edit" pada agenda
    ↓
Form edit muncul dengan data agenda
    ↓
Admin ubah judul/isi
    ↓
Submit form
    ↓
Update posts_new WHERE id=? AND kategori_id=7
    ↓
Redirect ke halaman Agenda
```

### **3. Upload Foto Agenda**
```
Admin klik "Edit" pada agenda
    ↓
Scroll ke section "Tambah Foto"
    ↓
Pilih galeri (required)
    ↓
Pilih foto (multiple)
    ↓
Input judul untuk setiap foto
    ↓
Submit form
    ↓
Upload foto ke /images/
    ↓
Insert ke photos dengan:
  - gallery_id (dari dropdown)
  - file_path
  - caption (judul foto)
  - related_type = 'agenda'
    ↓
Redirect ke halaman Edit Agenda
```

### **4. Hapus Agenda**
```
Admin klik "Hapus" pada agenda
    ↓
Konfirmasi "Hapus agenda ini?"
    ↓
Delete FROM posts_new WHERE id=? AND kategori_id=7
    ↓
Redirect ke halaman Agenda
```

---

## 🎨 UI/UX

### **Halaman List Agenda**

**Tabel:**
| ID | Judul | Ringkasan | Dibuat | Aksi |
|----|-------|-----------|--------|------|
| 10 | Rapat Guru | Rapat koordinasi... | 2025-11-10 | Edit / Hapus |
| 9 | Upacara 17 Agustus | Upacara bendera... | 2025-08-17 | Edit / Hapus |

**Tombol:**
- **Tambah** - Menampilkan form tambah agenda

### **Form Tambah Agenda**

```html
<form method="post" action="?page=agenda">
    <input type="hidden" name="action" value="create">
    
    <label>Judul</label>
    <input type="text" name="judul" required>
    
    <label>Isi</label>
    <textarea name="isi" rows="8"></textarea>
    
    <button type="submit">Simpan</button>
</form>
```

### **Form Edit Agenda**

**Sections:**
1. **Edit Data Agenda** - Form untuk edit judul & isi
2. **Tambah Foto** - Upload multiple foto dengan pilih galeri
3. **Foto Terkait** - Grid foto yang sudah diupload

---

## 📸 Upload Foto Agenda

### **Fitur:**
- ✅ Upload multiple foto sekaligus
- ✅ Pilih galeri untuk foto (required)
- ✅ Input judul untuk setiap foto
- ✅ Preview foto yang sudah diupload
- ✅ Hapus foto

### **Kode Upload:**
```php
if ($action === 'upload_foto') {
    $postId = (int)($_POST['post_id'] ?? 0);
    $galeryId = (int)($_POST['galery_id'] ?? 0);
    
    if ($galeryId <= 0) {
        header('Location: ?page=agenda&edit=' . $postId . '&error=Pilih galeri dulu!'); exit;
    }
    
    if ($postId > 0 && isset($_FILES['foto']) && !empty($_FILES['foto']['name'][0])) {
        $uploadDir = '../images/';
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
        
        for ($i = 0; $i < count($_FILES['foto']['name']); $i++) {
            if ($_FILES['foto']['error'][$i] === UPLOAD_ERR_OK) {
                $fileName = uniqid() . '_' . basename($_FILES['foto']['name'][$i]);
                $destPath = $uploadDir . $fileName;
                $judulFoto = trim($_POST['photo_judul'][$i] ?? '');
                
                if (move_uploaded_file($_FILES['foto']['tmp_name'][$i], $destPath)) {
                    $webPath = '/images/' . $fileName;
                    $st = $mysqli->prepare('INSERT INTO photos (gallery_id, file_path, caption, related_type, created_at, updated_at) VALUES (?, ?, ?, "agenda", NOW(), NOW())');
                    $st->bind_param('iss', $galeryId, $webPath, $judulFoto);
                    $st->execute();
                    $st->close();
                }
            }
        }
    }
    header('Location: ?page=agenda&edit=' . $postId); exit;
}
```

### **JavaScript untuk Input Judul Foto:**
```javascript
document.getElementById('foto-agenda').addEventListener('change', function() {
    const container = document.getElementById('photo-titles-agenda');
    container.innerHTML = '';
    
    for (let i = 0; i < this.files.length; i++) {
        const div = document.createElement('div');
        div.innerHTML = `
            <label>Judul Foto ${i + 1}:</label>
            <input type="text" name="photo_judul[]" placeholder="Masukkan judul foto">
        `;
        container.appendChild(div);
    }
});
```

---

## 🔐 Security

### **1. SQL Injection Prevention**
```php
// ✅ Menggunakan Prepared Statements
$st = $mysqli->prepare('INSERT INTO posts_new (judul, isi, kategori_id) VALUES (?, ?, ?)');
$st->bind_param('ssi', $judul, $isi, $kategoriId);
$st->execute();

// ❌ JANGAN seperti ini
$mysqli->query("INSERT INTO posts_new (judul) VALUES ('$judul')");
```

### **2. XSS Prevention**
```php
// ✅ Escape output
echo e($agenda['judul']);  // Helper function e() untuk escape HTML

// ❌ JANGAN seperti ini
echo $agenda['judul'];
```

### **3. File Upload Security**
```php
// ✅ Validasi file type
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($_FILES['foto']['type'][$i], $allowedTypes)) {
    // Reject file
}

// ✅ Generate unique filename
$fileName = uniqid() . '_' . basename($_FILES['foto']['name'][$i]);

// ✅ Check file size
if ($_FILES['foto']['size'][$i] > 5000000) { // 5MB
    // Reject file
}
```

---

## 📈 Query untuk Statistik

### **Total Agenda**
```sql
SELECT COUNT(*) as total FROM posts_new WHERE kategori_id = 7;
```

### **Agenda Terbaru**
```sql
SELECT * FROM posts_new 
WHERE kategori_id = 7 
ORDER BY created_at DESC 
LIMIT 10;
```

### **Agenda dengan Foto**
```sql
SELECT 
    p.id,
    p.judul,
    COUNT(ph.id) as total_foto
FROM posts_new p
LEFT JOIN photos ph ON ph.related_type = 'agenda'
WHERE p.kategori_id = 7
GROUP BY p.id
ORDER BY total_foto DESC;
```

### **Foto Agenda**
```sql
SELECT * FROM photos 
WHERE related_type = 'agenda' 
ORDER BY created_at DESC;
```

---

## 🐛 Troubleshooting

### **Error: "Pilih galeri dulu!"**

**Penyebab:** Belum memilih galeri saat upload foto

**Solusi:** Pilih galeri dari dropdown sebelum upload foto

---

### **Foto tidak muncul**

**Penyebab:** 
- File tidak terupload
- Path file salah
- Permissions folder /images/

**Solusi:**
```bash
# Cek permissions folder
chmod 777 public/images/

# Cek apakah file ada
ls -la public/images/
```

---

### **Agenda tidak muncul di halaman public**

**Penyebab:** Route public untuk agenda belum diatur

**Solusi:** Cek `routes/web.php`:
```php
Route::get('/agenda', [PublicController::class, 'agenda'])->name('agenda.index');
```

Dan `PublicController.php`:
```php
public function agenda()
{
    $agendas = Post::where('kategori_id', 7)
        ->where('status', 'published')
        ->latest()
        ->paginate(10);
    
    return view('public.agenda.index', compact('agendas'));
}
```

---

## 📝 Best Practices

### **1. Naming Convention**
```
✅ BAIK:
- Rapat Guru Semester 1
- Upacara 17 Agustus 2025
- Kegiatan OSIS Bulan November

❌ BURUK:
- rapat
- upacara
- kegiatan123
```

### **2. Isi Agenda yang Informatif**
```
✅ BAIK:
Judul: Rapat Guru Semester 1
Isi: Rapat koordinasi guru untuk evaluasi semester 1 dan persiapan semester 2. 
     Tempat: Ruang Guru
     Waktu: 10 November 2025, 13:00 WIB

❌ BURUK:
Judul: Rapat
Isi: -
```

### **3. Upload Foto Berkualitas**
- Resolusi minimal: 800x600px
- Format: JPG, PNG
- Ukuran maksimal: 5MB
- Nama file deskriptif

---

## 🎯 Summary

### **Fitur yang Sudah Ada:**

✅ **CRUD Lengkap** - Create, Read, Update, Delete  
✅ **Filter Otomatis** - Hanya menampilkan posts dengan kategori_id = 7  
✅ **Upload Foto** - Multiple foto dengan pilih galeri  
✅ **Hapus Foto** - Hapus foto dari agenda  
✅ **Inline Forms** - Form muncul di halaman yang sama  
✅ **Security** - SQL injection & XSS prevention  

### **File Locations:**

- **Legacy Admin:** `public/admin/pages/agenda.php`
- **Sidebar Menu:** `public/admin/index.php` (line 142)
- **Routing:** `public/admin/index.php` (line 183-185)
- **Views (Optional):** `resources/views/admin/agenda/`

### **Access URL:**

- **Admin Panel:** `http://localhost/admin/?page=agenda`
- **Public Page:** `http://localhost/agenda` (jika sudah diatur)

### **Database:**

- **Tabel:** `posts_new`
- **Kategori ID:** `7` (Agenda Sekolah)
- **Related Type:** `agenda` (untuk foto)

---

**Dibuat untuk:** Web Galeri Sekolah SMKN 4 Bogor  
**Tanggal:** 10 November 2025  
**Framework:** Laravel 12 + Legacy PHP Admin  
**Database:** MySQL (tabel `posts_new`, `kategori_new`, `photos`)
