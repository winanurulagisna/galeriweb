<?php
// Kategori CRUD: kategori_new (id, judul) — menyesuaikan model Category.php (judul)

if (isPost()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $judul = trim($_POST['judul'] ?? '');
        if ($judul !== '') {
            $st = $mysqli->prepare('INSERT INTO kategori_new (judul, created_at, updated_at) VALUES (?, NOW(), NOW())');
            $st->bind_param('s', $judul);
            $st->execute();
            $st->close();
        }
        header('Location: ?page=kategori'); exit;
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $judul = trim($_POST['judul'] ?? '');
        if ($id > 0 && $judul !== '') {
            $st = $mysqli->prepare('UPDATE kategori_new SET judul=?, updated_at=NOW() WHERE id=?');
            $st->bind_param('si', $judul, $id);
            $st->execute();
            $st->close();
        }
        header('Location: ?page=kategori'); exit;
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $st = $mysqli->prepare('DELETE FROM kategori_new WHERE id=?');
            $st->bind_param('i', $id);
            $st->execute();
            $st->close();
        }
        header('Location: ?page=kategori'); exit;
    }
}

// Fetch list
$rows = [];
$res = $mysqli->query('SELECT id, judul, COALESCE(created_at, "Tidak ada") as created_at FROM kategori_new ORDER BY id DESC');
if ($res) { while ($r = $res->fetch_assoc()) { $rows[] = $r; } $res->close(); }
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <h3>Kelola Halaman</h3>
        <a href="#" class="btn" onclick="document.getElementById('kat-create').style.display='block'">Tambah</a>
    </div>
    <table style="width:100%; border-collapse:collapse; margin-top:16px;">
        <thead>
            <tr style="background:#f8fafc; border-bottom:2px solid #e5e7eb;">
                <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">ID</th>
                <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Nama</th>
                <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Dibuat</th>
                <th style="padding:12px; text-align:left; font-weight:600; color:#374151;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
            <tr style="border-bottom:1px solid #e5e7eb; transition:background-color 0.2s;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='white'">
                <td style="padding:12px; color:#6b7280; font-weight:500;"><?php echo e((string)$r['id']); ?></td>
                <td style="padding:12px; font-weight:500; color:#111827;"><?php echo e($r['judul']); ?></td>
                <td style="padding:12px; color:#6b7280; font-size:14px;"><?php echo e($r['created_at'] ?? '-'); ?></td>
                <td style="padding:12px;">
                    <div style="display:flex; gap:8px;">
                        <a href="?page=kategori&edit=<?php echo e((string)$r['id']); ?>" class="btn" style="padding:6px 12px; font-size:12px;">Edit</a>
                        <form method="post" action="?page=kategori" style="display:inline" onsubmit="return confirm('Hapus halaman ini?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo e((string)$r['id']); ?>">
                            <button class="btn" style="background:#ef4444; padding:6px 12px; font-size:12px;" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Create -->
<div id="kat-create" class="card" style="margin-top:12px; display:none;">
    <h3>Tambah Halaman Baru</h3>
    <form method="post" action="?page=kategori">
        <input type="hidden" name="action" value="create">
        <div style="margin-bottom:16px;">
            <label style="display:block; margin-bottom:6px; font-weight:600; color:#374151;">Nama Halaman *</label>
            <input type="text" name="judul" required style="width:100%; padding:12px; border:2px solid #d1d5db; border-radius:8px; font-size:14px; transition:border-color 0.2s;">
        </div>
        <button class="btn" type="submit">Simpan</button>
    </form>
    <div style="margin-top:8px;"><a href="#" onclick="this.closest('#kat-create').style.display='none'">Tutup</a></div>
</div>

<?php if (isset($_GET['edit'])): 
    $editId = (int) $_GET['edit'];
    $detail = null;
    if ($editId > 0) {
        $st = $mysqli->prepare('SELECT id, judul FROM kategori_new WHERE id=? LIMIT 1');
        $st->bind_param('i', $editId);
        $st->execute();
        $detail = $st->get_result()->fetch_assoc();
        $st->close();
    }
?>
<div class="card" style="margin-top:12px;">
    <h3>Edit Halaman</h3>
    <?php if ($detail): ?>
    <form method="post" action="?page=kategori">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo e((string)$detail['id']); ?>">
        <div style="margin-bottom:16px;">
            <label style="display:block; margin-bottom:6px; font-weight:600; color:#374151;">Nama Halaman *</label>
            <input type="text" name="judul" required style="width:100%; padding:12px; border:2px solid #d1d5db; border-radius:8px; font-size:14px; transition:border-color 0.2s;" value="<?php echo e($detail['judul']); ?>">
        </div>
        <button class="btn" type="submit">Update</button>
    </form>
    <?php else: ?>
        <p>Data tidak ditemukan.</p>
    <?php endif; ?>
</div>
<?php endif; ?>


