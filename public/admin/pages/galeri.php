<?php
// Galeri CRUD: galery (id, judul, deskripsi, status) + foto (id, galery_id, file, judul)

$message = '';
$messageType = '';

if (isPost()) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create_gallery') {
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $status = $_POST['status'] ?? 'draft';
        $category = trim($_POST['category'] ?? 'general');
        
        if ($judul !== '') {
            try {
                // Schema: title, description, status, category
                $st = $mysqli->prepare('INSERT INTO galery (title, description, status, category, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())');
                $st->bind_param('ssss', $judul, $deskripsi, $status, $category);
                $st->execute();
                $st->close();
                $message = 'Galeri berhasil ditambahkan!';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        } else {
            $message = 'Judul galeri tidak boleh kosong!';
            $messageType = 'error';
        }
        header('Location: ?page=galeri');
        exit;
        
    } elseif ($action === 'update_gallery') {
        $id = (int)($_POST['id'] ?? 0);
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $status = $_POST['status'] ?? 'draft';
        $category = trim($_POST['category'] ?? 'general');
        
        if ($id > 0 && $judul !== '') {
            try {
                // Schema: title, description, status, category
                $st = $mysqli->prepare('UPDATE galery SET title=?, description=?, status=?, category=?, updated_at=NOW() WHERE id=?');
                $st->bind_param('ssssi', $judul, $deskripsi, $status, $category, $id);
                $st->execute();
                $st->close();
                $message = 'Galeri berhasil diperbarui!';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
        header('Location: ?page=galeri');
        exit;
        
    } elseif ($action === 'delete_gallery') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                // Hapus foto terlebih dahulu
                $st = $mysqli->prepare('DELETE FROM foto WHERE galery_id=?');
                $st->bind_param('i', $id);
                $st->execute();
                $st->close();
                
                // Hapus galeri
                $st = $mysqli->prepare('DELETE FROM galery WHERE id=?');
                $st->bind_param('i', $id);
                $st->execute();
                $st->close();
                
                $message = 'Galeri dan semua fotonya berhasil dihapus!';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
        header('Location: ?page=galeri');
        exit;
        
    } elseif ($action === 'upload_foto') {
        $galery_id = (int)($_POST['galery_id'] ?? 0);
        
        // Validasi galery_id tidak boleh kosong
        if ($galery_id <= 0) {
            $message = 'Pilih galeri dulu!';
            $messageType = 'error';
            header('Location: ?page=galeri&view=' . $galery_id . '&error=' . urlencode($message));
            exit;
        }
        
        if ($galery_id > 0 && isset($_FILES['foto']) && !empty($_FILES['foto']['name'][0])) {
            $uploadDir = '../images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $uploadedCount = 0;
            $errors = [];
            
            for ($i = 0; $i < count($_FILES['foto']['name']); $i++) {
                if ($_FILES['foto']['error'][$i] === UPLOAD_ERR_OK) {
                    $fileName = uniqid() . '_' . basename($_FILES['foto']['name'][$i]);
                    $destPath = $uploadDir . $fileName;
                    $judulFoto = trim($_POST['photo_judul'][$i] ?? '');
                    
                    if (move_uploaded_file($_FILES['foto']['tmp_name'][$i], $destPath)) {
                        try {
                            // Schema foto: file, judul
                            $webPath = '/images/' . $fileName;
                            $st = $mysqli->prepare('INSERT INTO foto (galery_id, file, judul, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())');
                            $st->bind_param('iss', $galery_id, $webPath, $judulFoto);
                            $st->execute();
                            $st->close();
                            $uploadedCount++;
                        } catch (Exception $e) {
                            $errors[] = 'Error menyimpan foto: ' . $e->getMessage();
                        }
                    } else {
                        $errors[] = 'Gagal upload: ' . $_FILES['foto']['name'][$i];
                    }
                }
            }
            
            if ($uploadedCount > 0) {
                $message = "Berhasil upload $uploadedCount foto!";
                $messageType = 'success';
            }
            if (!empty($errors)) {
                $message .= ' ' . implode(', ', $errors);
                $messageType = 'error';
            }
        }
        header('Location: ?page=galeri&view=' . $galery_id);
        exit;
        
    } elseif ($action === 'delete_photo') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                // Ambil path file untuk dihapus
                $st = $mysqli->prepare('SELECT file FROM foto WHERE id=?');
                $st->bind_param('i', $id);
                $st->execute();
                $result = $st->get_result();
                if ($row = $result->fetch_assoc()) {
                    $fileRef = (string)($row['file'] ?? '');
                    if ($fileRef !== '' && !preg_match('/^https?:\/\//i', $fileRef)) {
                        $candidate = realpath(__DIR__ . '/../' . ltrim($fileRef, '/'));
                        $publicRoot = realpath(__DIR__ . '/..');
                        if ($candidate && $publicRoot && strncmp($candidate, $publicRoot, strlen($publicRoot)) === 0 && file_exists($candidate)) {
                            @unlink($candidate);
                        }
                    }
                }
                $st->close();
                
                // Hapus dari database
                $st = $mysqli->prepare('DELETE FROM foto WHERE id=?');
                $st->bind_param('i', $id);
                $st->execute();
                $st->close();
                
                $message = 'Foto berhasil dihapus!';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
        header('Location: ?page=galeri&view=' . ($_POST['galery_id'] ?? ''));
        exit;
    } elseif ($action === 'update_photo_caption') {
        $id = (int)($_POST['id'] ?? 0);
        $judulBaru = trim($_POST['caption'] ?? '');
        if ($id > 0) {
            try {
                $st = $mysqli->prepare('UPDATE foto SET judul=?, updated_at=NOW() WHERE id=?');
                $st->bind_param('si', $judulBaru, $id);
                $st->execute();
                $st->close();
                $message = 'Caption foto diperbarui!';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }
        header('Location: ?page=galeri&view=' . ($_POST['galery_id'] ?? ''));
        exit;
    }
}

// Fetch galery
$galery = [];
$res = $mysqli->query('SELECT id, title as judul, description as deskripsi, status, category, created_at, updated_at FROM galery ORDER BY id DESC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $galery[] = $row;
    }
    $res->close();
}

// Get gallery for editing
$currentGallery = ['id' => '', 'judul' => '', 'deskripsi' => '', 'status' => 'draft', 'category' => 'general'];
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $res = $mysqli->query("SELECT id, title as judul, description as deskripsi, status, category FROM galery WHERE id = $editId LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $currentGallery = $row;
    }
    if ($res) { $res->close(); }
}

// Get foto for specific gallery
$foto = [];
$viewGallery = null;
if (isset($_GET['view'])) {
    $viewId = (int) $_GET['view'];
    $res = $mysqli->query("SELECT id, title as judul, description as deskripsi, status FROM galery WHERE id = $viewId LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $viewGallery = $row;
    }
    if ($res) { $res->close(); }
    
    $res = $mysqli->query("SELECT id, file as file_path, judul, created_at FROM foto WHERE galery_id = $viewId ORDER BY id DESC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $foto[] = $row;
        }
        $res->close();
    }
}
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
    <h3>Galeri</h3>
        <a href="#" class="btn" onclick="document.getElementById('gallery-create').style.display='block'">Tambah Galeri</a>
    </div>

    <?php if ($message): ?>
        <div style="padding: 12px; margin-bottom: 16px; border-radius: 8px; <?php echo $messageType === 'success' ? 'background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;' : 'background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;'; ?>">
            <?php echo e($message); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div style="padding: 12px; margin-bottom: 16px; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; border-radius: 8px;">
            <?php echo e($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <?php if ($viewGallery): ?>
        <!-- View Photos -->
        <div style="margin-bottom: 16px;">
            <a href="?page=galeri" class="btn" style="background: #6b7280;">← Kembali ke Daftar Galeri</a>
            <h4>Galeri: <?php echo e($viewGallery['judul'] ?? ''); ?></h4>
            <p><?php echo e($viewGallery['deskripsi'] ?? ''); ?></p>
            <p><strong>Status:</strong> <?php echo e($viewGallery['status'] ?? '-'); ?></p>
        </div>

        <!-- Upload Photos Form -->
        <div class="card" style="margin-bottom: 16px;">
            <h4>Tambah Foto</h4>
            <form method="post" action="?page=galeri" enctype="multipart/form-data" onsubmit="return validatePhotoForm()">
                <input type="hidden" name="action" value="upload_foto">
                <input type="hidden" name="galery_id" value="<?php echo e($viewGallery['id']); ?>">
                
                <div style="margin-bottom: 12px;">
                    <label>Pilih Foto (Multiple):</label>
                    <input type="file" id="foto" name="foto[]" multiple accept="image/*" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px;">
                </div>
                
                <div id="photo-titles" style="margin-bottom: 12px;">
                    <!-- Dynamic photo title inputs will be added here -->
                </div>
                
                <button class="btn" type="submit">Upload Foto</button>
            </form>
        </div>

        <!-- Photos List -->
        <div class="card">
            <h4>Daftar Foto (<?php echo count($foto); ?> foto)</h4>
            <?php if (empty($foto)): ?>
                <p class="muted">Belum ada foto di galeri ini.</p>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; margin-top: 20px;">
                    <?php foreach ($foto as $photo): ?>
                        <div style="background: linear-gradient(135deg, #a855f7 0%, #7c3aed 50%, #6366f1 100%); border-radius: 16px; padding: 0; overflow: hidden; box-shadow: 0 10px 25px rgba(168, 85, 247, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(168, 85, 247, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px rgba(168, 85, 247, 0.3)';">
                            <!-- Image Container -->
                            <div style="position: relative; width: 100%; padding-top: 100%; overflow: hidden;">
                                <img src="<?php echo e('/' . ltrim($photo['file_path'], '/')); ?>" alt="<?php echo e($photo['judul']); ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            
                            <!-- Instagram-style Footer -->
                            <div style="padding: 16px; background: rgba(255, 255, 255, 0.98);">
                                <!-- Like and Actions Icons -->
                                <div style="display: flex; gap: 16px; margin-bottom: 12px; align-items: center;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="cursor: pointer; color: #ef4444;">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="cursor: pointer;">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="cursor: pointer;">
                                        <circle cx="18" cy="5" r="3"></circle>
                                        <circle cx="6" cy="12" r="3"></circle>
                                        <circle cx="18" cy="19" r="3"></circle>
                                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                                    </svg>
                                </div>
                                
                                <!-- Caption -->
                                <div style="margin-bottom: 12px;">
                                    <p style="margin: 0; font-weight: 600; color: #1f2937; font-size: 14px; line-height: 1.5;">
                                        <span style="font-weight: 700;"><?php echo e($viewGallery['judul'] ?? 'Gallery'); ?></span>
                                        <?php if ($photo['judul']): ?>
                                            <?php echo e($photo['judul']); ?>
                                        <?php else: ?>
                                            <span style="color: #9ca3af;">Tanpa caption</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                
                                <!-- Date -->
                                <p style="margin: 0 0 12px 0; font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <?php echo e($photo['created_at'] ?? '-'); ?>
                                </p>
                                
                                <!-- Edit Caption Form -->
                                <form method="post" action="?page=galeri" style="margin-bottom:10px;">
                                    <input type="hidden" name="action" value="update_photo_caption">
                                    <input type="hidden" name="id" value="<?php echo e($photo['id']); ?>">
                                    <input type="hidden" name="galery_id" value="<?php echo e($viewGallery['id']); ?>">
                                    <div style="display: flex; gap: 8px;">
                                        <input type="text" name="caption" value="<?php echo e($photo['judul']); ?>" placeholder="Ubah caption" style="flex: 1; padding: 8px 12px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 13px; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#a855f7';" onblur="this.style.borderColor='#e5e7eb';">
                                        <button class="btn" type="submit" style="padding: 8px 16px; font-size: 13px; background: #a855f7; border: none; border-radius: 8px; color: white; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#9333ea';" onmouseout="this.style.background='#a855f7';">Simpan</button>
                                    </div>
                                </form>
                                
                                <!-- Delete Button -->
                                <form method="post" action="?page=galeri" onsubmit="return confirm('Hapus foto ini?')">
                                    <input type="hidden" name="action" value="delete_photo">
                                    <input type="hidden" name="id" value="<?php echo e($photo['id']); ?>">
                                    <input type="hidden" name="galery_id" value="<?php echo e($viewGallery['id']); ?>">
                                    <button class="btn" style="width: 100%; padding: 8px; background: #ef4444; border: none; border-radius: 8px; color: white; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.2s;" type="submit" onmouseover="this.style.background='#dc2626';" onmouseout="this.style.background='#ef4444';">Hapus Foto</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- Galleries List -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($galery as $gallery): ?>
                <tr>
                    <td><?php echo e((string)$gallery['id']); ?></td>
                    <td><?php echo e($gallery['judul']); ?></td>
                    <td>
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; background: #e0e7ff; color: #3730a3;">
                            <?php 
                            $categoryLabels = [
                                'general' => 'Umum',
                                'berita' => 'Berita',
                                'ekstrakurikuler' => 'Ekstrakurikuler',
                                'agenda' => 'Agenda',
                                'prestasi' => 'Prestasi',
                                'kegiatan' => 'Kegiatan'
                            ];
                            echo e($categoryLabels[$gallery['category']] ?? 'Umum');
                            ?>
                        </span>
                    </td>
                    <td class="muted"><?php echo e(substr($gallery['deskripsi'], 0, 50) . (strlen($gallery['deskripsi']) > 50 ? '...' : '')); ?></td>
                    <td>
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; <?php echo $gallery['status'] === 'published' ? 'background: #d1fae5; color: #065f46;' : 'background: #fef3c7; color: #92400e;'; ?>">
                            <?php echo e($gallery['status']); ?>
                        </span>
                    </td>
                    <td class="muted"><?php echo e($gallery['created_at'] ?? '-'); ?></td>
                    <td>
                        <div class="actions">
                            <a href="?page=galeri&view=<?php echo e($gallery['id']); ?>" class="btn" style="font-size: 12px;">Lihat Foto</a>
                            <a href="?page=galeri&edit=<?php echo e($gallery['id']); ?>" class="btn" style="font-size: 12px;">Edit</a>
                            <form method="post" action="?page=galeri" onsubmit="return confirm('Hapus galeri dan semua fotonya?')">
                                <input type="hidden" name="action" value="delete_gallery">
                                <input type="hidden" name="id" value="<?php echo e($gallery['id']); ?>">
                                <button class="btn" style="background: #ef4444; font-size: 12px;" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Create/Edit Gallery Form -->
<div id="gallery-create" class="card" style="margin-top:12px; <?php echo isset($_GET['edit']) ? 'display:block;' : 'display:none'; ?>">
    <h3><?php echo isset($_GET['edit']) ? 'Edit Galeri' : 'Tambah Galeri'; ?></h3>
    <form method="post" action="?page=galeri" onsubmit="return validateGalleryForm()">
        <input type="hidden" name="action" value="<?php echo isset($_GET['edit']) ? 'update_gallery' : 'create_gallery'; ?>">
        <?php if (isset($_GET['edit'])): ?>
            <input type="hidden" name="id" value="<?php echo e($currentGallery['id']); ?>">
        <?php endif; ?>
        
        <div style="margin-bottom: 12px;">
            <label for="judul">Judul Galeri *</label>
            <input type="text" id="judul" name="judul" required style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px;" value="<?php echo e($currentGallery['judul'] ?? ''); ?>">
        </div>
        
        <div style="margin-bottom: 12px;">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px;"><?php echo e($currentGallery['deskripsi'] ?? ''); ?></textarea>
        </div>
        
        <div style="margin-bottom: 12px;">
            <label for="category">Kategori Galeri</label>
            <select id="category" name="category" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px;">
                <option value="general" <?php echo ($currentGallery['category'] ?? '') === 'general' ? 'selected' : ''; ?>>Umum</option>
                <option value="berita" <?php echo ($currentGallery['category'] ?? '') === 'berita' ? 'selected' : ''; ?>>Berita</option>
                <option value="ekstrakurikuler" <?php echo ($currentGallery['category'] ?? '') === 'ekstrakurikuler' ? 'selected' : ''; ?>>Ekstrakurikuler</option>
                <option value="agenda" <?php echo ($currentGallery['category'] ?? '') === 'agenda' ? 'selected' : ''; ?>>Agenda</option>
                <option value="prestasi" <?php echo ($currentGallery['category'] ?? '') === 'prestasi' ? 'selected' : ''; ?>>Prestasi</option>
                <option value="kegiatan" <?php echo ($currentGallery['category'] ?? '') === 'kegiatan' ? 'selected' : ''; ?>>Kegiatan Sekolah</option>
            </select>
        </div>
        
        <div style="margin-bottom: 12px;">
            <label for="status">Status</label>
            <select id="status" name="status" style="width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px;">
                <option value="draft" <?php echo ($currentGallery['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                <option value="published" <?php echo ($currentGallery['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
            </select>
        </div>
        
        <button class="btn" type="submit" id="saveBtn"><?php echo isset($_GET['edit']) ? 'Perbarui' : 'Simpan'; ?></button>
        <button type="button" class="btn" onclick="resetGalleryForm()" style="background: #6b7280; margin-left: 8px;">Reset</button>
    </form>
    <div style="margin-top: 8px;">
        <a href="#" onclick="document.getElementById('gallery-create').style.display='none'; window.location.href='?page=galeri'">Tutup</a>
    </div>
</div>

<script>
function validateGalleryForm() {
    const judul = document.getElementById('judul').value.trim();
    const saveBtn = document.getElementById('saveBtn');

    if (judul === '') {
        alert('Judul galeri tidak boleh kosong!');
        return false;
    }

    saveBtn.disabled = true;
    saveBtn.textContent = 'Menyimpan...';
    return true;
}

function validatePhotoForm() {
    const foto = document.getElementById('foto');
    if (!foto.files || foto.files.length === 0) {
        alert('Pilih minimal satu foto!');
        return false;
    }
    return true;
}

function resetGalleryForm() {
    if (confirm('Apakah Anda yakin ingin mereset form?')) {
        document.getElementById('judul').value = '';
        document.getElementById('deskripsi').value = '';
        document.getElementById('status').value = 'draft';
    }
}

// Dynamic photo title inputs
document.getElementById('foto').addEventListener('change', function() {
    const container = document.getElementById('photo-titles');
    container.innerHTML = '';
    
    for (let i = 0; i < this.files.length; i++) {
        const div = document.createElement('div');
        div.style.marginBottom = '8px';
        div.innerHTML = `
            <label>Judul Foto ${i + 1}:</label>
            <input type="text" name="photo_judul[]" placeholder="Masukkan judul foto" style="width: 100%; padding: 6px; border: 1px solid #d1d5db; border-radius: 4px;">
        `;
        container.appendChild(div);
    }
});
</script>