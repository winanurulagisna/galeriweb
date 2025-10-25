<?php
// Unduhan Foto - tampilkan data pengisi form dan status download dari JSON
$root = realpath(__DIR__ . '/../../..');
$dlFile = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'photo_downloads.json';
$subFile = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'photo_download_submissions.json';

// Helper untuk membuat key unik item (stabil)
function _dl_key($row){
  $a = (string)($row['created_at'] ?? '');
  $b = strtolower(trim((string)($row['email'] ?? '')));
  $c = (string)($row['photo_id'] ?? '');
  return sha1($a.'|'.$b.'|'.$c);
}

// Aksi hapus (POST)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['delete_key'])) {
  $delKey = $_POST['delete_key'];
  // Muat submissions
  $subsRaw = file_exists($subFile) ? @file_get_contents($subFile) : '';
  $subsArr = $subsRaw ? json_decode($subsRaw, true) : [];
  if (is_array($subsArr)) {
    $removed = null;
    $newArr = [];
    foreach ($subsArr as $row) {
      if (_dl_key($row) === $delKey && $removed === null) {
        $removed = $row; // ambil satu saja
        continue;
      }
      $newArr[] = $row;
    }
    // Simpan ulang file submissions
    @file_put_contents($subFile, json_encode($newArr, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));

    // Jika yang dihapus statusnya downloaded, kurangi counter per foto
    if (is_array($removed) && (($removed['status'] ?? '') === 'downloaded')) {
      $pid = (string)($removed['photo_id'] ?? '');
      $dlRaw = file_exists($dlFile) ? @file_get_contents($dlFile) : '';
      $dlArr = $dlRaw ? json_decode($dlRaw, true) : [];
      if (!is_array($dlArr)) { $dlArr = []; }
      if (isset($dlArr[$pid])) {
        $val = max(0, ((int)$dlArr[$pid]) - 1);
        $dlArr[$pid] = $val;
      }
      @file_put_contents($dlFile, json_encode($dlArr, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    }
  }
  // Redirect agar tidak re-submit saat refresh
  header('Location: ?page=downloads');
  exit;
}

$downloads = 0;
if (file_exists($dlFile)) {
    $raw = @file_get_contents($dlFile);
    $arr = $raw ? json_decode($raw, true) : [];
    if (is_array($arr)) { foreach ($arr as $v) { $downloads += (int)$v; } }
}

$subs = [];
if (file_exists($subFile)) {
    $raw = @file_get_contents($subFile);
    $arr = $raw ? json_decode($raw, true) : [];
    if (is_array($arr)) { $subs = $arr; }
}

// Optional: sort latest first
usort($subs, function($a,$b){ return strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''); });
?>
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
    <h3>Unduhan Foto</h3>
    <span class="muted">Total Unduhan: <?php echo (int)$downloads; ?></span>
  </div>
  <table style="width:100%; border-collapse:collapse;">
    <thead>
      <tr style="background:#f8fafc; border-bottom:2px solid #e5e7eb;">
        <th style="padding:10px; text-align:left;">Waktu</th>
        <th style="padding:10px; text-align:left;">Nama</th>
        <th style="padding:10px; text-align:left;">Email</th>
        <th style="padding:10px; text-align:left;">Photo ID</th>
        <th style="padding:10px; text-align:left;">Status</th>
        <th style="padding:10px; text-align:left;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($subs)): ?>
        <tr><td colspan="6" class="muted" style="padding:12px;">Belum ada data.</td></tr>
      <?php else: foreach ($subs as $s): ?>
        <tr style="border-bottom:1px solid #eef2f7;">
          <td style="padding:10px;" class="muted"><?php echo htmlspecialchars($s['created_at'] ?? '-') ?></td>
          <td style="padding:10px; font-weight:600; color:#0f172a;">&nbsp;<?php echo htmlspecialchars($s['name'] ?? '-') ?></td>
          <td style="padding:10px;"><a href="mailto:<?php echo htmlspecialchars($s['email'] ?? '-') ?>"><?php echo htmlspecialchars($s['email'] ?? '-') ?></a></td>
          <td style="padding:10px;">#<?php echo (int)($s['photo_id'] ?? 0) ?></td>
          <td style="padding:10px;">
            <?php $st = $s['status'] ?? 'authorized';
              if ($st === 'downloaded') {
                echo '<span style="background:#dcfce7;color:#166534;padding:4px 8px;border-radius:9999px;font-size:12px;font-weight:800;">Downloaded</span>';
              } else {
                echo '<span style="background:#fef9c3;color:#92400e;padding:4px 8px;border-radius:9999px;font-size:12px;font-weight:800;">Authorized</span>';
              }
            ?>
          </td>
          <td style="padding:10px;">
            <form method="post" onsubmit="return confirm('Hapus entri ini?');" style="display:inline">
              <input type="hidden" name="delete_key" value="<?php echo htmlspecialchars(_dl_key($s)); ?>">
              <button type="submit" class="btn danger" title="Hapus">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
