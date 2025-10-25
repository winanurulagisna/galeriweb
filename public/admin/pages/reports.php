<?php
// Laporan Mingguan: Like Foto, Upload Foto Baru, Unduh Foto
// Menggunakan kombinasi DB (photo_likes, foto) dan JSON submissions (photo_download_submissions.json)

$root = realpath(__DIR__ . '/../../..');
$subFile = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'photo_download_submissions.json';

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
  if (!function_exists('tableExists') || !tableExists($mysqli, $table)) return 0;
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

// Hitung upload foto baru (tabel: foto)
$uploadsCount = countFromDb($mysqli, 'foto', 'created_at', $startAt, $endAt);

// Hitung unduhan dari JSON submissions (status == downloaded)
$downloadsCount = 0;
$byDay = [];
for ($i=0;$i<7;$i++) {
  $day = date('Y-m-d', strtotime("+{$i} day", strtotime(substr($startAt,0,10))));
  $byDay[$day] = ['likes'=>0,'uploads'=>0,'downloads'=>0];
}

// Per-day untuk likes
if (function_exists('tableExists') && tableExists($mysqli, 'photo_likes')) {
  $sql = "SELECT DATE(created_at) d, COUNT(*) c FROM photo_likes WHERE created_at BETWEEN ? AND ? GROUP BY DATE(created_at)";
  if ($st = $mysqli->prepare($sql)) { $st->bind_param('ss', $startAt, $endAt); $st->execute(); $rs=$st->get_result(); while($r=$rs->fetch_assoc()){ $d=$r['d']; if(isset($byDay[$d])){ $byDay[$d]['likes']=(int)$r['c']; } } $st->close(); }
}
// Per-day untuk uploads
if (function_exists('tableExists') && tableExists($mysqli, 'foto')) {
  $sql = "SELECT DATE(created_at) d, COUNT(*) c FROM foto WHERE created_at BETWEEN ? AND ? GROUP BY DATE(created_at)";
  if ($st = $mysqli->prepare($sql)) { $st->bind_param('ss', $startAt, $endAt); $st->execute(); $rs=$st->get_result(); while($r=$rs->fetch_assoc()){ $d=$r['d']; if(isset($byDay[$d])){ $byDay[$d]['uploads']=(int)$r['c']; } } $st->close(); }
}
// Per-day untuk downloads dari JSON
if (file_exists($subFile)) {
  $raw = @file_get_contents($subFile);
  $arr = $raw ? json_decode($raw, true) : [];
  if (is_array($arr)) {
    foreach ($arr as $row) {
      $st = $row['status'] ?? '';
      $ts = $row['created_at'] ?? '';
      $d = $ts ? date('Y-m-d', strtotime($ts)) : null;
      if ($d && isset($byDay[$d]) && $st === 'downloaded') {
        $downloadsCount++;
        $byDay[$d]['downloads']++;
      }
    }
  }
}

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
  fputcsv($out, ['Tanggal','Likes','Upload Foto','Unduh Foto']);
  foreach ($byDay as $d=>$vals) {
    fputcsv($out, [$d, $vals['likes'], $vals['uploads'], $vals['downloads']]);
  }
  fputcsv($out, []);
  fputcsv($out, ['TOTAL', $likesCount, $uploadsCount, $downloadsCount]);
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
  <div class="muted" style="margin-bottom:10px;">Periode: <strong><?php echo e(substr($startAt,0,10)); ?></strong> s/d <strong><?php echo e(substr($endAt,0,10)); ?></strong></div>
  <div id="report-capture" style="background:#ffffff; padding:16px; border-radius:12px; border:1px solid #e5e7eb; box-shadow:0 6px 14px rgba(2,56,89,.06); width:720px; margin:0 auto;">
  <div style="text-align:center; margin-bottom:14px;">
    <div style="font-weight:900; font-size:22px; letter-spacing:.3px; color:#023859;">LAPORAN MINGGUAN</div>
    <div style="font-weight:700; color:#334155;">SMKN 4 KOTA BOGOR</div>
    <div style="margin-top:6px; font-size:12px; color:#64748b;">Periode: <?php echo e(substr($startAt,0,10)); ?> s/d <?php echo e(substr($endAt,0,10)); ?> • Dibuat: <?php echo date('d M Y H:i'); ?></div>
  </div>
  <div style="height:1px; background:#e5e7eb; margin:10px 0 14px;"></div>
  <div style="display:grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap:12px; margin-bottom:12px;">
    <div class="stat-card"><div class="stat-title">Like Foto</div><div class="stat-value"><?php echo (int)$likesCount; ?></div></div>
    <div class="stat-card"><div class="stat-title">Upload Foto Baru</div><div class="stat-value"><?php echo (int)$uploadsCount; ?></div></div>
    <div class="stat-card"><div class="stat-title">Unduh Foto</div><div class="stat-value"><?php echo (int)$downloadsCount; ?></div></div>
  </div>
  <table style="width:100%; border-collapse:collapse;">
    <thead>
      <tr style="background:#f8fafc; border-bottom:2px solid #e5e7eb;">
        <th style="padding:10px; text-align:left;">Tanggal</th>
        <th style="padding:10px; text-align:left;">Likes</th>
        <th style="padding:10px; text-align:left;">Upload Foto</th>
        <th style="padding:10px; text-align:left;">Unduh Foto</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($byDay as $d=>$vals): ?>
        <tr style="border-bottom:1px solid #eef2f7;">
          <td style="padding:10px;" class="muted"><?php echo htmlspecialchars($d); ?></td>
          <td style="padding:10px; font-weight:600; color:#0f172a;">&nbsp;<?php echo (int)$vals['likes']; ?></td>
          <td style="padding:10px;"><?php echo (int)$vals['uploads']; ?></td>
          <td style="padding:10px;"><?php echo (int)$vals['downloads']; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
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
