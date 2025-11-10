<?php
// Laporan Mingguan: Like Foto, Upload Foto Baru, Unduh Foto
// Menggunakan data dari tabel: photo_likes, photos, photo_downloads
// Fungsi tableExists() sudah tersedia dari _auth.php

// Helper tanggal: dapatkan awal & akhir minggu (Senin - Minggu) dari input 'from' atau minggu berjalan
function weekRange($from = null) {
  $dt = $from ? strtotime($from) : time();
  // Normalisasi ke Senin minggu itu
  $w = (int)date('N', $dt); // 1..7 (Mon..Sun)
  $monday = strtotime('-'.($w-1).' days', strtotime(date('Y-m-d', $dt)));
  $sunday = strtotime('+6 days', $monday);
  return [date('Y-m-d 00:00:00', $monday), date('Y-m-d 23:59:59', $sunday)];
}

// Ambil parameter
$fromParam = isset($_GET['from']) ? trim($_GET['from']) : '';
if ($fromParam !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromParam)) { $fromParam = ''; }
list($startAt, $endAt) = weekRange($fromParam ?: null);

// Fungsi hitung dari DB (aman jika tabel tidak ada)
function countFromDb($mysqli, $table, $column, $startAt, $endAt) {
  if (!tableExists($mysqli, $table)) return 0;
  $sql = "SELECT COUNT(*) AS c FROM {$table} WHERE {$column} BETWEEN ? AND ?";
  if ($st = $mysqli->prepare($sql)) {
    $st->bind_param('ss', $startAt, $endAt);
    $st->execute();
    $rs = $st->get_result();
    $row = $rs ? $rs->fetch_assoc() : null;
    $st->close();
    return (int)($row['c'] ?? 0);
  }
  return 0;
}

// Hitung like foto per minggu
$likesCount = countFromDb($mysqli, 'photo_likes', 'created_at', $startAt, $endAt);

// Hitung upload foto baru (tabel: photos)
$uploadsCount = countFromDb($mysqli, 'photos', 'created_at', $startAt, $endAt);

// Hitung unduhan dari tabel photo_downloads
$downloadsCount = countFromDb($mysqli, 'photo_downloads', 'created_at', $startAt, $endAt);

// Hitung agenda dari tabel agenda
$agendaCount = countFromDb($mysqli, 'agenda', 'created_at', $startAt, $endAt);

// Hitung berita dari posts_new (kategori_id = 1)
function countBerita($mysqli, $startAt, $endAt) {
  if (!tableExists($mysqli, 'posts_new')) return 0;
  $sql = "SELECT COUNT(*) AS c FROM posts_new WHERE kategori_id = 1 AND created_at BETWEEN ? AND ?";
  if ($st = $mysqli->prepare($sql)) {
    $st->bind_param('ss', $startAt, $endAt);
    $st->execute();
    $rs = $st->get_result();
    $row = $rs ? $rs->fetch_assoc() : null;
    $st->close();
    return (int)($row['c'] ?? 0);
  }
  return 0;
}
$beritaCount = countBerita($mysqli, $startAt, $endAt);
// Prepare data structure for feature-based rows
$reportRows = [];

// Get berita with likes and downloads count
if (tableExists($mysqli, 'posts_new')) {
  $sql = "SELECT p.judul, DATE(p.created_at) as tanggal,
          (SELECT COUNT(*) FROM photo_likes WHERE photo_id IN (SELECT id FROM photos WHERE related_type='berita' AND related_id=p.id)) as likes,
          (SELECT COUNT(*) FROM photo_downloads WHERE photo_id IN (SELECT id FROM photos WHERE related_type='berita' AND related_id=p.id)) as downloads
          FROM posts_new p WHERE p.kategori_id = 1 AND p.created_at BETWEEN ? AND ? ORDER BY p.created_at DESC";
  if ($st = $mysqli->prepare($sql)) {
    $st->bind_param('ss', $startAt, $endAt);
    $st->execute();
    $rs = $st->get_result();
    while($r = $rs->fetch_assoc()) {
      $reportRows[] = [
        'tanggal' => $r['tanggal'],
        'fitur' => 'Berita',
        'tipe' => 'User',
        'judul' => $r['judul'],
        'likes' => (int)$r['likes'],
        'uploads' => 0,
        'downloads' => (int)$r['downloads'],
        'agenda' => 0
      ];
    }
    $st->close();
  }
}

// Get galeri (photos) uploads count
if (tableExists($mysqli, 'photos')) {
  $sql = "SELECT DATE(created_at) as tanggal, COUNT(*) as uploads
          FROM photos WHERE created_at BETWEEN ? AND ? GROUP BY DATE(created_at) ORDER BY created_at DESC";
  if ($st = $mysqli->prepare($sql)) {
    $st->bind_param('ss', $startAt, $endAt);
    $st->execute();
    $rs = $st->get_result();
    while($r = $rs->fetch_assoc()) {
      $reportRows[] = [
        'tanggal' => $r['tanggal'],
        'fitur' => 'Galeri',
        'tipe' => 'Admin',
        'judul' => 'Upload Foto',
        'likes' => 0,
        'uploads' => (int)$r['uploads'],
        'downloads' => 0,
        'agenda' => 0
      ];
    }
    $st->close();
  }
}

// Get agenda count
if (tableExists($mysqli, 'agenda')) {
  $sql = "SELECT judul, DATE(created_at) as tanggal FROM agenda WHERE created_at BETWEEN ? AND ? ORDER BY created_at DESC";
  if ($st = $mysqli->prepare($sql)) {
    $st->bind_param('ss', $startAt, $endAt);
    $st->execute();
    $rs = $st->get_result();
    while($r = $rs->fetch_assoc()) {
      $reportRows[] = [
        'tanggal' => $r['tanggal'],
        'fitur' => 'Agenda',
        'tipe' => 'Admin',
        'judul' => $r['judul'],
        'likes' => 0,
        'uploads' => 0,
        'downloads' => 0,
        'agenda' => 1
      ];
    }
    $st->close();
  }
}

// Sort by date descending
usort($reportRows, function($a, $b) {
  return strcmp($b['tanggal'], $a['tanggal']);
});


// CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  // Bersihkan semua output buffer agar HTML dari index.php tidak ikut terkirim
  if (function_exists('ob_get_level')) {
    while (ob_get_level() > 0) { @ob_end_clean(); }
  }
  $filename = 'laporan-mingguan-'.substr($startAt,0,10).'_sd_'.substr($endAt,0,10).'.csv';
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename='.$filename);
  header('Pragma: no-cache');
  header('Expires: 0');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['Periode', substr($startAt,0,10).' s/d '.substr($endAt,0,10)]);
  fputcsv($out, []);
  fputcsv($out, ['Tanggal','Fitur','Tipe','Likes','Upload Foto','Unduh Foto','Agenda']);
  foreach ($reportRows as $row) {
    fputcsv($out, [$row['tanggal'], $row['fitur'], $row['tipe'], $row['likes'], $row['uploads'], $row['downloads'], $row['agenda']]);
  }
  fputcsv($out, []);
  fputcsv($out, ['TOTAL', $likesCount, $uploadsCount, $downloadsCount, $beritaCount, $agendaCount]);
  fclose($out);
  exit;
}
?>
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
    <h3>Laporan Mingguan</h3>
  </div>
  <form method="get" style="display:flex; gap:10px; align-items:end; margin-bottom:12px;">
    <input type="hidden" name="page" value="reports">
    <div>
      <label style="display:block; font-weight:600; color:#374151; margin-bottom:6px;">Mulai Minggu (Senin)</label>
      <input type="date" name="from" value="<?php echo htmlspecialchars(substr($startAt,0,10)); ?>" style="padding:8px 10px; border:1px solid #d1d5db; border-radius:8px;">
    </div>
    <div>
      <button class="btn" type="submit">Terapkan</button>
      <a class="btn" href="?page=reports&from=<?php echo urlencode(substr($startAt,0,10)); ?>&export=csv" style="background:#10b981;">Unduh CSV</a>
      <button class="btn" type="button" id="btn-download-image" style="background:#2563eb;">Unduh Gambar</button>
    </div>
  </form>
  <div class="muted" style="margin-bottom:10px;">Periode: <strong><?php echo htmlspecialchars(substr($startAt,0,10)); ?></strong> s/d <strong><?php echo htmlspecialchars(substr($endAt,0,10)); ?></strong></div>
  <div id="report-capture" style="background:#ffffff; padding:16px; border-radius:12px; border:1px solid #e5e7eb; box-shadow:0 6px 14px rgba(2,56,89,.06); width:820px; margin:0 auto;">
  <div style="text-align:center; margin-bottom:14px;">
    <div style="font-weight:900; font-size:22px; letter-spacing:.3px; color:#023859;">LAPORAN MINGGUAN</div>
    <div style="font-weight:700; color:#334155;">SMKN 4 KOTA BOGOR</div>
    <div style="margin-top:6px; font-size:12px; color:#64748b;">Periode: <?php echo htmlspecialchars(substr($startAt,0,10)); ?> s/d <?php echo htmlspecialchars(substr($endAt,0,10)); ?> • Dibuat: <?php echo date('d M Y H:i'); ?></div>
  </div>
  <div style="height:1px; background:#e5e7eb; margin:10px 0 14px;"></div>
  <div style="display:grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap:12px; margin-bottom:12px;">
    <div class="stat-card"><div class="stat-title">Like Foto</div><div class="stat-value"><?php echo (int)$likesCount; ?></div></div>
    <div class="stat-card"><div class="stat-title">Upload Foto Baru</div><div class="stat-value"><?php echo (int)$uploadsCount; ?></div></div>
    <div class="stat-card"><div class="stat-title">Unduh Foto</div><div class="stat-value"><?php echo (int)$downloadsCount; ?></div></div>
  </div>
  <div style="display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:12px; margin-bottom:12px;">
    <div class="stat-card"><div class="stat-title">Berita Sekolah</div><div class="stat-value"><?php echo (int)$beritaCount; ?></div></div>
    <div class="stat-card"><div class="stat-title">Agenda Sekolah</div><div class="stat-value"><?php echo (int)$agendaCount; ?></div></div>
  </div>
  <table style="width:100%; border-collapse:collapse;">
    <thead>
      <tr style="background:#f8fafc; border-bottom:2px solid #e5e7eb;">
        <th style="padding:10px; text-align:left;">Tanggal</th>
        <th style="padding:10px; text-align:left;">Fitur</th>
        <th style="padding:10px; text-align:left;">Tipe</th>
        <th style="padding:10px; text-align:left;">Likes</th>
        <th style="padding:10px; text-align:left;">Upload Foto</th>
        <th style="padding:10px; text-align:left;">Unduh Foto</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($reportRows)): ?>
        <tr>
          <td colspan="6" style="padding:20px; text-align:center; color:#64748b;">Tidak ada data pada periode ini</td>
        </tr>
      <?php else: ?>
        <?php foreach ($reportRows as $row): ?>
          <tr style="border-bottom:1px solid #eef2f7;">
            <td style="padding:10px;" class="muted"><?php echo htmlspecialchars($row['tanggal']); ?></td>
            <td style="padding:10px; font-weight:600; color:#023859;"><?php echo htmlspecialchars($row['fitur']); ?></td>
            <td style="padding:10px;">
              <span style="display:inline-block; padding:4px 10px; border-radius:6px; font-size:11px; font-weight:600; <?php echo $row['tipe'] === 'User' ? 'background:#dbeafe; color:#1e40af;' : 'background:#fef3c7; color:#92400e;'; ?>">
                <?php echo htmlspecialchars($row['tipe']); ?>
              </span>
            </td>
            <td style="padding:10px;"><?php echo $row['likes'] > 0 ? $row['likes'] : '-'; ?></td>
            <td style="padding:10px;"><?php echo $row['uploads'] > 0 ? $row['uploads'] : '-'; ?></td>
            <td style="padding:10px;"><?php echo $row['downloads'] > 0 ? $row['downloads'] : '-'; ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
  <div style="height:1px; background:#e5e7eb; margin:14px 0;"></div>
  <div style="display:grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap:10px; font-size:13px;">
    <div style="padding:8px; background:#f8fafc; border-radius:6px;">
      <div style="font-weight:600; color:#64748b; margin-bottom:4px;">TOTAL BERITA</div>
      <div style="font-weight:700; color:#023859;"><?php echo (int)$beritaCount; ?> Berita</div>
      <div style="color:#64748b; font-size:11px;"><?php echo (int)$likesCount; ?> Like • <?php echo (int)$downloadsCount; ?> Unduh</div>
    </div>
    <div style="padding:8px; background:#f8fafc; border-radius:6px;">
      <div style="font-weight:600; color:#64748b; margin-bottom:4px;">TOTAL GALERI</div>
      <div style="font-weight:700; color:#023859;"><?php echo (int)$uploadsCount; ?> Upload Foto</div>
    </div>
    <div style="padding:8px; background:#f8fafc; border-radius:6px;">
      <div style="font-weight:600; color:#64748b; margin-bottom:4px;">TOTAL AGENDA</div>
      <div style="font-weight:700; color:#023859;"><?php echo (int)$agendaCount; ?> Kegiatan</div>
    </div>
  </div>
  </div>
</div>

<!-- html2canvas for image export -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const btn = document.getElementById('btn-download-image');
  if (!btn) return;
  btn.addEventListener('click', function(){
    const target = document.getElementById('report-capture');
    if (!target) return;
    // Ensure full white background for export
    const oldBg = target.style.backgroundColor;
    target.style.backgroundColor = '#ffffff';
    html2canvas(target, {scale:2, backgroundColor:'#ffffff'}).then(canvas => {
      // Downscale to portrait medium if too large (maxWidth ~ 1080px)
      const maxW = 1080; // medium portrait width
      let outCanvas = canvas;
      if (canvas.width > maxW) {
        const ratio = maxW / canvas.width;
        const w = Math.round(canvas.width * ratio);
        const h = Math.round(canvas.height * ratio);
        const cnv = document.createElement('canvas');
        cnv.width = w; cnv.height = h;
        const ctx = cnv.getContext('2d');
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(canvas, 0, 0, w, h);
        outCanvas = cnv;
      }
      const link = document.createElement('a');
      link.download = 'laporan-mingguan-<?php echo substr($startAt,0,10); ?>_sd_<?php echo substr($endAt,0,10); ?>.png';
      link.href = outCanvas.toDataURL('image/png');
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      target.style.backgroundColor = oldBg;
    });
  });
});
</script>
