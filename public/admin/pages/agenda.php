<?php
// CRUD Agenda: posts_new with kategori_id = id kategori_new 'Agenda Sekolah' (fallback 3)

$kategoriId = ensureKategoriId($mysqli, 'Agenda Sekolah', 3);

if (isPost()) {
    $action = $_POST['action'] ?? '';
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
    } elseif ($action === 'update') {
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
    } elseif ($action === 'upload_foto') {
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
                        $st = $mysqli->prepare('INSERT INTO foto (galery_id, file, judul, related_type, related_id, created_at, updated_at) VALUES (?, ?, ?, "agenda", ?, NOW(), NOW())');
                        $st->bind_param('issi', $galeryId, $webPath, $judulFoto, $postId);
                        $st->execute();
                        $st->close();
                    }
                }
            }
        }
        header('Location: ?page=agenda&edit=' . $postId); exit;
    } elseif ($action === 'delete_photo') {
        $photoId = (int)($_POST['id'] ?? 0);
        $ownerId = (int)($_POST['post_id'] ?? 0);
        if ($photoId > 0) {
            $st = $mysqli->prepare('SELECT file FROM foto WHERE id=? LIMIT 1');
            $st->bind_param('i', $photoId);
            $st->execute();
            $resPhoto = $st->get_result();
            if ($row = $resPhoto->fetch_assoc()) {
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
            $st = $mysqli->prepare('DELETE FROM foto WHERE id=?');
            $st->bind_param('i', $photoId);
            $st->execute();
            $st->close();
        }
        header('Location: ?page=agenda&edit=' . $ownerId); exit;
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $st = $mysqli->prepare('DELETE FROM posts_new WHERE id=? AND kategori_id=?');
            $st->bind_param('ii', $id, $kategoriId);
            $st->execute();
            $st->close();
        }
        header('Location: ?page=agenda'); exit;
    }
}

// Fetch list
$rows = [];
$st = $mysqli->prepare('SELECT id, judul, LEFT(isi,150) AS ringkas, created_at FROM posts_new WHERE kategori_id=? ORDER BY id DESC');
$st->bind_param('i', $kategoriId);
$st->execute();
$res = $st->get_result();
while ($r = $res->fetch_assoc()) { $rows[] = $r; }
$st->close();
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <h3>Agenda Sekolah</h3>
        <a href="#" class="btn" onclick="document.getElementById('post-create').style.display='block'">Tambah</a>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Judul</th><th>Ringkasan</th><th>Dibuat</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo e((string)$r['id']); ?></td>
                <td><?php echo e($r['judul']); ?></td>
                <td class="muted"><?php echo e($r['ringkas'] ?? ''); ?></td>
                <td class="muted"><?php echo e($r['created_at'] ?? '-'); ?></td>
                <td>
                    <div class="actions">
                        <a href="?page=agenda&edit=<?php echo e((string)$r['id']); ?>" class="btn">Edit</a>
                        <form method="post" action="?page=agenda" onsubmit="return confirm('Hapus agenda ini?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo e((string)$r['id']); ?>">
                            <button class="btn danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Create -->
<div id="post-create" class="card" style="margin-top:12px; display:none;">
    <h3>Tambah Agenda</h3>
    <form method="post" action="?page=agenda">
        <input type="hidden" name="action" value="create">
        <div style="margin-bottom:8px;"><label>Judul</label><input type="text" name="judul" required style="width:100%; padding:8px;"></div>
        <div style="margin-bottom:8px;"><label>Isi</label><textarea name="isi" rows="8" style="width:100%; padding:8px;"></textarea></div>
        <button class="btn" type="submit">Simpan</button>
    </form>
    <div style="margin-top:8px;"><a href="#" onclick="this.closest('#post-create').style.display='none'">Tutup</a></div>
</div>

<?php if (isset($_GET['edit'])):
    $editId = (int) $_GET['edit'];
    $detail = null;
    if ($editId > 0) {
        $st = $mysqli->prepare('SELECT id, judul, isi FROM posts_new WHERE id=? AND kategori_id=? LIMIT 1');
        $st->bind_param('ii', $editId, $kategoriId);
        $st->execute();
        $detail = $st->get_result()->fetch_assoc();
        $st->close();
    }
?>
<div class="card" style="margin-top:12px;">
    <h3>Edit Agenda</h3>
    <?php if ($detail): ?>
    <form method="post" action="?page=agenda">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo e((string)$detail['id']); ?>">
        <div style="margin-bottom:8px;"><label>Judul</label><input type="text" name="judul" required style="width:100%; padding:8px;" value="<?php echo e($detail['judul']); ?>"></div>
        <div style="margin-bottom:8px;"><label>Isi</label><textarea name="isi" rows="8" style="width:100%; padding:8px;"><?php echo e($detail['isi'] ?? ''); ?></textarea></div>
        <button class="btn" type="submit">Update</button>
    </form>
    <?php
    $foto = [];
    $st = $mysqli->prepare('SELECT id, file, judul, created_at FROM foto WHERE related_type="agenda" AND related_id=? ORDER BY id DESC');
    $st->bind_param('i', $detail['id']);
    $st->execute();
    $resP = $st->get_result();
    while ($p = $resP->fetch_assoc()) { $foto[] = $p; }
    $st->close();
    ?>
    <div class="card" style="margin-top:16px;">
        <h4>Tambah Foto</h4>
        <?php if (isset($_GET['error'])): ?>
        <div style="background:#fee2e2; color:#dc2626; padding:8px; border-radius:4px; margin-bottom:12px;">
            <?php echo e($_GET['error']); ?>
        </div>
        <?php endif; ?>
        <form method="post" action="?page=agenda" enctype="multipart/form-data">
            <input type="hidden" name="action" value="upload_foto">
            <input type="hidden" name="post_id" value="<?php echo e((string)$detail['id']); ?>">
            <div style="margin-bottom:12px;">
                <label>Pilih Galeri:</label>
                <select name="galery_id" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:4px;">
                    <option value="">-- Pilih Galeri --</option>
                    <?php
                    $st = $mysqli->prepare('SELECT id, title FROM galery WHERE status="published" ORDER BY title ASC');
                    $st->execute();
                    $res = $st->get_result();
                    while ($g = $res->fetch_assoc()) {
                        echo '<option value="' . e((string)$g['id']) . '">' . e($g['title']) . '</option>';
                    }
                    $st->close();
                    ?>
                </select>
            </div>
            <div style="margin-bottom:12px;">
                <label>Pilih Foto (Multiple):</label>
                <input type="file" id="foto-agenda" name="foto[]" multiple accept="image/*" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:4px;">
            </div>
            <div id="photo-titles-agenda" style="margin-bottom:12px;"></div>
            <button class="btn" type="submit">Upload Foto</button>
        </form>
    </div>
    <div class="card" style="margin-top:16px;">
        <h4>Foto Terkait</h4>
        <?php if (empty($foto)): ?>
            <p class="muted">Belum ada foto.</p>
        <?php else: ?>
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px;">
                <?php foreach ($foto as $ph): ?>
                <div style="border:1px solid #e5e7eb; border-radius:8px; padding:12px; text-align:center;">
                    <img src="<?php echo e('/' . ltrim($ph['file'], '/')); ?>" alt="<?php echo e($ph['judul']); ?>" style="width:100%; height:150px; object-fit:cover; border-radius:4px; margin-bottom:8px;">
                    <h5><?php echo e($ph['judul'] ?: 'Tanpa judul'); ?></h5>
                    <p class="muted"><?php echo e($ph['created_at'] ?? '-'); ?></p>
                    <form method="post" action="?page=agenda" style="display:inline" onsubmit="return confirm('Hapus foto ini?')">
                        <input type="hidden" name="action" value="delete_photo">
                        <input type="hidden" name="id" value="<?php echo e((string)$ph['id']); ?>">
                        <input type="hidden" name="post_id" value="<?php echo e((string)$detail['id']); ?>">
                        <button class="btn" style="background:#ef4444; font-size:12px;" type="submit">Hapus</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php else: ?><p>Data tidak ditemukan.</p><?php endif; ?>
</div>
<?php endif; ?>

<script>
document.getElementById('foto-agenda').addEventListener('change', function() {
    const container = document.getElementById('photo-titles-agenda');
    container.innerHTML = '';
    
    for (let i = 0; i < this.files.length; i++) {
        const div = document.createElement('div');
        div.style.marginBottom = '8px';
        div.innerHTML = `
            <label>Judul Foto ${i + 1}:</label>
            <input type="text" name="photo_judul[]" placeholder="Masukkan judul foto" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:4px;">
        `;
        container.appendChild(div);
    }
});
</script>
