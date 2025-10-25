# Update Kelola Foto Admin - Instruksi

## ✅ Yang Sudah Ditambahkan di Backend:
1. Handler untuk bulk delete (baris 128-168)
2. Filter kategori, galeri, dan search (baris 177-221)

## 🔧 Yang Perlu Ditambahkan di Frontend:

Karena file terlalu besar untuk di-edit sekaligus, berikut adalah kode yang perlu ditambahkan:

### 1. Tambahkan Filter & Search Form (setelah baris 232, sebelum `<table>`)

```php
<!-- Filter & Search Section -->
<div style="background:#f8fafc; padding:16px; border-radius:12px; margin-bottom:20px; border:1px solid #e5e7eb;">
    <form method="get" action="?page=photos" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px; align-items:end;">
        <input type="hidden" name="page" value="photos">
        
        <!-- Category Filter -->
        <div>
            <label style="display:block; margin-bottom:6px; font-weight:600; color:#374151; font-size:13px;">Kategori</label>
            <select name="category" style="width:100%; padding:10px 12px; border:2px solid #d1d5db; border-radius:8px; font-size:14px; background:white;">
                <option value="">Semua Kategori</option>
                <option value="acara sekolah" <?php echo $filterCategory === 'acara sekolah' ? 'selected' : ''; ?>>📅 Acara Sekolah</option>
                <option value="ekstrakurikuler" <?php echo $filterCategory === 'ekstrakurikuler' ? 'selected' : ''; ?>>🏆 Ekstrakurikuler</option>
                <option value="berita" <?php echo $filterCategory === 'berita' ? 'selected' : ''; ?>>📰 Berita & Kegiatan</option>
            </select>
        </div>
        
        <!-- Gallery Filter -->
        <div>
            <label style="display:block; margin-bottom:6px; font-weight:600; color:#374151; font-size:13px;">Galeri</label>
            <select name="gallery_id" style="width:100%; padding:10px 12px; border:2px solid #d1d5db; border-radius:8px; font-size:14px; background:white;">
                <option value="">Semua Galeri</option>
                <?php foreach ($galery as $g): ?>
                <option value="<?php echo e($g['id']); ?>" <?php echo $filterGallery == $g['id'] ? 'selected' : ''; ?>><?php echo e($g['judul']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <!-- Search -->
        <div>
            <label style="display:block; margin-bottom:6px; font-weight:600; color:#374151; font-size:13px;">Cari Judul</label>
            <input type="text" name="search" value="<?php echo e($searchQuery); ?>" placeholder="Ketik judul foto..." style="width:100%; padding:10px 12px; border:2px solid #d1d5db; border-radius:8px; font-size:14px;">
        </div>
        
        <!-- Buttons -->
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn" style="padding:10px 20px; font-size:14px; white-space:nowrap;">🔍 Cari</button>
            <a href="?page=photos" class="btn" style="background:#6b7280; padding:10px 16px; font-size:14px; text-decoration:none; display:inline-flex; align-items:center;">↻ Reset</a>
        </div>
    </form>
</div>

<!-- Bulk Actions -->
<div id="bulk-actions" style="display:none; background:#fef3c7; border:2px solid #fbbf24; padding:12px 16px; border-radius:8px; margin-bottom:16px; align-items:center; justify-content:space-between;">
    <div style="display:flex; align-items:center; gap:12px;">
        <span style="font-weight:600; color:#92400e;"><span id="selected-count">0</span> foto terpilih</span>
        <button type="button" id="select-all-btn" class="btn" style="background:#3b82f6; padding:6px 12px; font-size:12px;">✓ Pilih Semua</button>
        <button type="button" id="deselect-all-btn" class="btn" style="background:#6b7280; padding:6px 12px; font-size:12px;">✗ Batal Pilih</button>
    </div>
    <button type="button" id="bulk-delete-btn" class="btn danger" style="padding:8px 16px; font-size:13px; font-weight:600;">🗑️ Hapus Terpilih</button>
</div>
```

### 2. Update Table Header (ganti baris 233-244)

```php
<table style="width:100%; border-collapse:collapse; margin-top:16px;">
    <thead>
        <tr style="background:#f8fafc; border-bottom:2px solid #e5e7eb;">
            <th style="padding:12px; text-align:center; font-weight:600; color:#374151; width:40px;">
                <input type="checkbox" id="check-all" style="width:18px; height:18px; cursor:pointer;">
            </th>
            <th style="padding:12px; text-align:left; font-weight:600; color:#374151; width:60px;">ID</th>
            <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Preview</th>
            <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Judul</th>
            <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Galeri</th>
            <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Kategori</th>
            <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Dibuat</th>
            <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Aksi</th>
        </tr>
    </thead>
    <tbody>
```

### 3. Update Table Body (ganti foreach loop, baris 245-271)

```php
<?php 
$categoryBadges = [
    'acara sekolah' => ['bg' => 'linear-gradient(135deg, #54ACBF, #26658C)', 'color' => 'white', 'icon' => '📅', 'label' => 'Acara Sekolah'],
    'ekstrakurikuler' => ['bg' => 'linear-gradient(135deg, #26658C, #023859)', 'color' => 'white', 'icon' => '🏆', 'label' => 'Ekstrakurikuler'],
    'berita' => ['bg' => 'linear-gradient(135deg, #A7EBF2, #54ACBF)', 'color' => '#023859', 'icon' => '📰', 'label' => 'Berita & Kegiatan']
];
?>
<?php foreach ($rows as $r): 
    $category = $r['category'] ?? '';
    $badge = $categoryBadges[$category] ?? ['bg' => '#e5e7eb', 'color' => '#6b7280', 'icon' => '📸', 'label' => 'Galeri'];
?>
<tr class="photo-row" style="border-bottom:1px solid #e5e7eb; transition:background-color 0.2s;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='white'">
    <td style="padding:12px; text-align:center;">
        <input type="checkbox" class="photo-checkbox" value="<?php echo e((string)$r['id']); ?>" style="width:18px; height:18px; cursor:pointer;">
    </td>
    <td style="padding:12px; color:#6b7280; font-weight:500;"><?php echo e((string)$r['id']); ?></td>
    <td style="padding:12px;">
        <?php if (!empty($r['file'])): ?>
            <img src="http://localhost:8000<?php echo e($r['file']); ?>" alt="<?php echo e($r['judul']); ?>" style="width:80px; height:60px; object-fit:cover; border-radius:8px; border:2px solid #e5e7eb;">
        <?php else: ?>
            <div style="width:80px; height:60px; background:#f3f4f6; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#9ca3af; font-size:12px;">No Image</div>
        <?php endif; ?>
    </td>
    <td style="padding:12px; font-weight:500; color:#111827; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?php echo e($r['judul'] ?? ''); ?>">
        <?php echo e($r['judul'] ?? ''); ?>
    </td>
    <td style="padding:12px;">
        <span style="background:#e0f2fe; color:#0277bd; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:500;">
            <?php echo e($r['galery'] ?? ('#' . (string)$r['galery_id'])); ?>
        </span>
    </td>
    <td style="padding:12px;">
        <span style="background:<?php echo $badge['bg']; ?>; color:<?php echo $badge['color']; ?>; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:600; display:inline-block;">
            <?php echo $badge['icon'] . ' ' . $badge['label']; ?>
        </span>
    </td>
    <td style="padding:12px; color:#6b7280; font-size:14px;"><?php echo e($r['created_at'] ?? '-'); ?></td>
    <td style="padding:12px;">
        <div style="display:flex; gap:8px;">
            <a href="?page=photos&edit=<?php echo e((string)$r['id']); ?>" class="btn" style="padding:6px 12px; font-size:12px;">Edit</a>
            <form method="post" action="?page=photos" style="display:inline" onsubmit="return confirm('Hapus foto ini?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo e((string)$r['id']); ?>">
                <button class="btn" style="background:#ef4444; padding:6px 12px; font-size:12px;" type="submit">Hapus</button>
            </form>
        </div>
    </td>
</tr>
<?php endforeach; ?>
```

### 4. Tambahkan JavaScript untuk Bulk Actions (sebelum closing `</script>`, sekitar baris 380)

```javascript
// Bulk actions functionality
let selectedPhotos = [];

function updateBulkActions() {
    const bulkActionsDiv = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');
    
    selectedCount.textContent = selectedPhotos.length;
    
    if (selectedPhotos.length > 0) {
        bulkActionsDiv.style.display = 'flex';
    } else {
        bulkActionsDiv.style.display = 'none';
    }
}

function handleCheckboxChange(checkbox) {
    const photoId = parseInt(checkbox.value);
    
    if (checkbox.checked) {
        if (!selectedPhotos.includes(photoId)) {
            selectedPhotos.push(photoId);
        }
    } else {
        selectedPhotos = selectedPhotos.filter(id => id !== photoId);
    }
    
    updateBulkActions();
}

function selectAllPhotos() {
    const checkboxes = document.querySelectorAll('.photo-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = true;
        const photoId = parseInt(cb.value);
        if (!selectedPhotos.includes(photoId)) {
            selectedPhotos.push(photoId);
        }
    });
    document.getElementById('check-all').checked = true;
    updateBulkActions();
}

function deselectAllPhotos() {
    const checkboxes = document.querySelectorAll('.photo-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    document.getElementById('check-all').checked = false;
    selectedPhotos = [];
    updateBulkActions();
}

function bulkDeletePhotos() {
    if (selectedPhotos.length === 0) {
        alert('Pilih foto yang ingin dihapus terlebih dahulu!');
        return;
    }
    
    if (!confirm(`Apakah Anda yakin ingin menghapus ${selectedPhotos.length} foto terpilih?\n\nPeringatan: Tindakan ini tidak dapat dibatalkan!`)) {
        return;
    }
    
    // Create form and submit
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '?page=photos';
    
    selectedPhotos.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'bulk_delete_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'bulk_delete';
    form.appendChild(actionInput);
    
    document.body.appendChild(form);
    form.submit();
}

// Add event listeners in DOMContentLoaded
const checkAll = document.getElementById('check-all');
if (checkAll) {
    checkAll.addEventListener('change', function() {
        if (this.checked) {
            selectAllPhotos();
        } else {
            deselectAllPhotos();
        }
    });
}

const photoCheckboxes = document.querySelectorAll('.photo-checkbox');
photoCheckboxes.forEach(cb => {
    cb.addEventListener('change', function() {
        handleCheckboxChange(this);
    });
});

const selectAllBtn = document.getElementById('select-all-btn');
if (selectAllBtn) {
    selectAllBtn.addEventListener('click', selectAllPhotos);
}

const deselectAllBtn = document.getElementById('deselect-all-btn');
if (deselectAllBtn) {
    deselectAllBtn.addEventListener('click', deselectAllPhotos);
}

const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
if (bulkDeleteBtn) {
    bulkDeleteBtn.addEventListener('click', bulkDeletePhotos);
}
```

## 🎯 Cara Implementasi Cepat:

Karena file terlalu besar, cara termudah adalah:

1. **Backup file lama:**
   ```
   copy public\admin\pages\photos.php public\admin\pages\photos.php.backup
   ```

2. **Buka file** `public\admin\pages\photos.php`

3. **Tambahkan kode-kode di atas** sesuai instruksi nomor urut

4. **Test** di browser: `http://127.0.0.1:8000/admin/index.php?page=photos`

## ✅ Fitur yang Akan Berfungsi:

1. ✅ Filter kategori (Acara, Ekskul, Berita)
2. ✅ Filter galeri
3. ✅ Search judul foto
4. ✅ Checkbox untuk select multiple
5. ✅ Bulk delete
6. ✅ Badge kategori dengan warna sesuai public page
7. ✅ Kolom kategori di tabel

Semua backend sudah siap, tinggal tambahkan frontend code di atas!
