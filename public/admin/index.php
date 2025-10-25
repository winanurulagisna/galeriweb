<?php
require_once __DIR__ . '/_auth.php';

// Start output buffering so included pages can safely call header() for redirects
ob_start();

$username = $_SESSION['petugas_username'] ?? 'Petugas';

// Simple router via ?page=
$page = $_GET['page'] ?? 'home';

?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root{ --brand:#023859; --brand-dark:#012a44; --ring: rgba(2,56,89,.18); --muted:#94a3b8; }
        body { margin: 0; font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background:
            radial-gradient(800px 400px at 0% 0%, rgba(2,56,89,.05), transparent 60%),
            radial-gradient(800px 400px at 100% 0%, rgba(2,56,89,.04), transparent 60%),
            #f6f8fb; color:#0f172a; }
        .layout { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
        .sidebar { position: sticky; top: 0; height: 100vh; overflow-y: auto; background: var(--brand); color: #e5e7eb; padding: 16px; box-shadow: 4px 0 18px rgba(2,56,89,.15); }
        .sidebar h2 { color: #fff; font-size: 18px; margin: 0 0 12px; font-weight:800; letter-spacing:.2px; }
        .nav a { display: block; color: #e5e7eb; text-decoration: none; padding: 9px 12px; border-radius: 10px; margin-bottom: 6px; transition: background .2s, transform .05s; }
        .nav a:hover, .nav a.active { background: rgba(255,255,255,.12); }
        .topbar { background: linear-gradient(180deg,#ffffff,#fbfdff); border-bottom: 1px solid rgba(2,56,89,.12); padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; position: sticky; top:0; z-index:5; backdrop-filter: blur(6px); }
        /* keep main as-is; no margin-left to preserve existing layout */
        .content { padding: 16px; }
        .btn { background: var(--brand); color: white; padding: 6px 10px; border: none; border-radius: 8px; text-decoration: none; display: inline-flex; align-items:center; gap:6px; font-weight:700; font-size:12px; box-shadow: 0 6px 12px rgba(2,56,89,.16); }
        .btn:hover { filter: brightness(1.03); }
        .btn.danger { background:#ef4444; box-shadow: 0 6px 12px rgba(239,68,68,.18); }
        .card { background: #ffffff; border: 1px solid rgba(2,56,89,.08); border-radius: 16px; padding: 20px; box-shadow: 0 12px 24px rgba(2,56,89,.08); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #eef2f7; text-align: left; }
        th { background: #f8fbff; font-weight: 600; color:#023859; }
        .muted { color: #6b7280; }
        .nav-section { color: #cbd5e1; padding: 8px 10px; margin-top: 16px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; border-bottom: 1px solid rgba(255,255,255,.2); }
        .hello { color:#334155; }
        .actions { display:flex; align-items:center; gap:8px; white-space:nowrap; }
        .actions form { display:inline; }
        /* Chart containers */
        .chart-grid{display:grid; grid-template-columns:1fr; gap:16px; margin-top:16px}
        @media(min-width:1100px){ .chart-grid{grid-template-columns: repeat(2, 1fr);} }
        .chart-card{background:#ffffff; border:1px solid rgba(2,56,89,.08); border-radius:12px; padding:16px; box-shadow:0 10px 22px rgba(2,56,89,.06); position:relative}
        .chart-card h4{margin:0 0 12px; color:#023859; font-size:15px; font-weight:700}
        .chart-card canvas{max-height:280px !important; width:100% !important}
        @media(max-width:768px){ 
            .chart-card{padding:12px}
            .chart-card h4{font-size:14px; margin-bottom:10px}
            .chart-card canvas{max-height:220px !important}
        }
        .quick-grid{display:grid; grid-template-columns: repeat(1,minmax(0,1fr)); gap:14px}
        @media(min-width:900px){ .quick-grid{grid-template-columns: repeat(2, minmax(0,1fr));} }
        .quick-link{display:flex; align-items:center; gap:12px; background:#ffffff; border:2px solid #e6eef5; border-radius:12px; padding:16px; text-decoration:none; color:#023859; font-weight:700; min-height:70px; transition:all 0.3s ease; position:relative; overflow:hidden}
        .quick-link:hover{background:#f8fbff; border-color:#3b82f6; transform:translateY(-2px); box-shadow:0 8px 16px rgba(59,130,246,0.15)}
        .quick-link::before{content:''; position:absolute; top:0; left:0; width:4px; height:100%; background:linear-gradient(180deg, #3b82f6, #1e40af); opacity:0; transition:opacity 0.3s}
        .quick-link:hover::before{opacity:1}
        .quick-icon{width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0}
        .quick-icon.icon-berita{background:#f5f3ff; color:#8b5cf6}
        .quick-icon.icon-agenda{background:#eff6ff; color:#3b82f6}
        .quick-icon.icon-galeri{background:#ecfdf5; color:#10b981}
        .quick-icon.icon-foto{background:#fffbeb; color:#f59e0b}
        .quick-content{flex:1}
        .quick-title{font-size:15px; font-weight:700; color:#023859; margin-bottom:2px}
        .quick-desc{font-size:12px; color:#64748b; font-weight:500}
        .quick-arrow{font-size:18px; color:#3b82f6; transition:transform 0.3s}
        .quick-link:hover .quick-arrow{transform:translateX(4px)}
        /* Dashboard layout */
        .dash-grid{display:grid; grid-template-columns: 1fr; gap:16px}
        @media(min-width:1100px){ .dash-grid{grid-template-columns: 1fr 340px;} }
        .col-main{display:flex; flex-direction:column; gap:16px}
        .col-side{display:flex; flex-direction:column; gap:16px}
        /* Mini calendar & notifications */
        .mini-cal h4, .notif-card h4{margin:0 0 10px; color:#023859}
        .mini-cal-list{list-style:none; padding:0; margin:0}
        .mini-item{display:flex; align-items:center; justify-content:space-between; padding:12px 14px; border:1px solid #e6eef5; border-radius:12px; background:#ffffff; margin-bottom:10px; min-height:56px}
        .mini-item .when{display:flex; align-items:center; gap:10px; color:#023859; font-weight:700}
        .mini-item .when .date{background:#e6f4ff; color:#1e40af; border:1px solid #cfe3ff; padding:4px 10px; border-radius:9999px; font-size:12px}
        .notif-list{display:flex; flex-direction:column; gap:10px}
        .notif{display:flex; align-items:center; justify-content:space-between; border:1px solid #e6eef5; border-radius:12px; padding:12px 14px; background:#ffffff; min-height:56px}
        .notif .label{display:flex; align-items:center; gap:10px}
        .badge{padding:3px 8px; border-radius:9999px; font-size:11px; font-weight:700}
        .badge-blue{background:#e6f0ff; color:#1e3a8a; border:1px solid #cbd5ff}
        .badge-green{background:#ecfdf5; color:#065f46; border:1px solid #bbf7d0}
        .badge-amber{background:#fffbeb; color:#92400e; border:1px solid #fde68a}
        /* Activity list */
        /* Activity vertical list with internal scroll */
        .activity-list{display:flex; flex-direction:column; gap:12px}
        .activity{display:flex; align-items:center; justify-content:space-between; border:1px solid #e6eef5; border-radius:12px; padding:12px 14px; background:#ffffff}
        .activity .info{display:flex; align-items:center; gap:12px}
        .activity .icon{width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; box-shadow:0 6px 14px rgba(2,56,89,.08)}
        .activity .title{font-weight:800; color:#0f172a}
        .activity .meta{font-size:12px; color:#64748b}
        .icon-blue{background:#e8f1ff; color:#1e3a8a; border:1px solid #cbd5ff}
        .icon-green{background:#e8fff5; color:#065f46; border:1px solid #bbf7d0}
        .icon-amber{background:#fff7e6; color:#92400e; border:1px solid #fde68a}
        /* Activity filters and scroll */
        .act-toolbar{display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px}
        .tabs{display:flex; gap:6px; flex-wrap:wrap}
        .tab-btn{background:#f1f5f9; color:#0f172a; border:1px solid #e2e8f0; padding:6px 10px; border-radius:9999px; font-size:12px; font-weight:700; cursor:pointer}
        .tab-btn.active{background:#e6f0ff; color:#1e3a8a; border-color:#cbd5ff}
        .activity-scroll{max-height:260px; overflow-y:auto; padding-right:4px}
        .hidden{display:none !important}
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <a href="?page=home" class="dashboard-link" style="display:block; color:#fff; text-decoration:none; font-weight:800; font-size:18px; margin:0 0 12px">Dashboard</a>
            <nav class="nav">
                
                <!-- Profile Kami (removed) -->
                
                <!-- Konten -->
                <div class="nav-section">Konten</div>
                <a href="?page=berita" class="<?php echo $page==='berita'?'active':''; ?>">Berita Terkini</a>
                <a href="?page=agenda" class="<?php echo $page==='agenda'?'active':''; ?>">Agenda Sekolah</a>
                <a href="?page=acara" class="<?php echo $page==='acara'?'active':''; ?>">Acara Sekolah</a>
                <a href="?page=ekskul" class="<?php echo $page==='ekskul'?'active':''; ?>">Ekstrakurikuler</a>
                
                <!-- Media -->
                <div class="nav-section">Media</div>
                <a href="?page=galeri" class="<?php echo $page==='galeri'?'active':''; ?>">Galeri</a>
                <a href="?page=photos" class="<?php echo $page==='photos'?'active':''; ?>">Kelola Foto</a>
                <a href="?page=downloads" class="<?php echo $page==='downloads'?'active':''; ?>">Unduhan Foto</a>
                <a href="?page=reports" class="<?php echo $page==='reports'?'active':''; ?>">Laporan</a>
                
                <!-- Manajemen -->
                <div class="nav-section">Manajemen</div>
                <a href="?page=kategori" class="<?php echo $page==='kategori'?'active':''; ?>">Kelola Halaman</a>
                <a href="?page=petugas" class="<?php echo $page==='petugas'?'active':''; ?>">Petugas</a>
                <a href="?page=pesan" class="<?php echo $page==='pesan'?'active':''; ?>">Pesan</a>
                <a href="?page=komentar_foto" class="<?php echo $page==='komentar_foto'?'active':''; ?>">Komentar Foto</a>
            </nav>
        </aside>
        <main>
            <div class="topbar">
                <div style="font-weight:800;color:#023859;">Panel Admin</div>
                <div>
                    <span class="hello" style="margin-right: 12px;">Halo, <?php echo e($username); ?></span>
                    <a href="../logout.php" class="btn danger" title="Logout" aria-label="Logout">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Logout
                    </a>
                </div>
            </div>
            <div class="content">
                <?php
                switch ($page) {
                    case 'kategori':
                        require __DIR__ . '/pages/kategori.php';
                        break;
                    case 'agenda':
                        require __DIR__ . '/pages/agenda.php';
                        break;
                    case 'berita':
                        require __DIR__ . '/pages/berita.php';
                        break;
                    case 'acara':
                        require __DIR__ . '/pages/acara.php';
                        break;
                    case 'ekskul':
                        require __DIR__ . '/pages/ekskul.php';
                        break;
                    case 'galeri':
                        require __DIR__ . '/pages/galeri.php';
                        break;
                    case 'photos':
                        require __DIR__ . '/pages/photos.php';
                        break;
                    case 'downloads':
                        require __DIR__ . '/pages/downloads.php';
                        break;
                    case 'reports':
                        require __DIR__ . '/pages/reports.php';
                        break;
                    case 'pesan':
                        require __DIR__ . '/pages/pesan.php';
                        break;
                    case 'petugas':
                        require __DIR__ . '/pages/petugas.php';
                        break;
                    case 'komentar_foto':
                        require __DIR__ . '/pages/komentar_foto.php';
                        break;
                    case 'home':
                    default:
                        // Compute real-time stats from DB with graceful fallbacks
                        $serverStatus = 'Online';
                        // Visitors (try 'visitors' then 'page_views')
                        $visitorsToday = 0; $visitorsTotal = 0;
                        if (function_exists('tableExists') && tableExists($mysqli, 'visitors')) {
                            if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM visitors WHERE DATE(created_at)=CURDATE()")) { $row=$q->fetch_assoc(); $visitorsToday=(int)($row['c']??0); $q->close(); }
                            if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM visitors")) { $row=$q->fetch_assoc(); $visitorsTotal=(int)($row['c']??0); $q->close(); }
                        } elseif (tableExists($mysqli, 'page_views')) {
                            if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM page_views WHERE DATE(created_at)=CURDATE()")) { $row=$q->fetch_assoc(); $visitorsToday=(int)($row['c']??0); $q->close(); }
                            if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM page_views")) { $row=$q->fetch_assoc(); $visitorsTotal=(int)($row['c']??0); $q->close(); }
                        }
                        // Admins (petugas)
                        $adminsActive = 0; if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM petugas")) { $row=$q->fetch_assoc(); $adminsActive=(int)($row['c']??0); $q->close(); }
                        // Komentar foto (TOTAL) dari JSON agar selaras dengan publik
                        $commentsTotal = 0;
                        $root = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..');
                        if ($root !== false) {
                            $jsonPath = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'komentar_temp.json';
                            if (file_exists($jsonPath)) {
                                $raw = @file_get_contents($jsonPath);
                                if ($raw !== false && $raw !== '') {
                                    $arr = json_decode($raw, true);
                                    if (is_array($arr)) {
                                        $commentsTotal = count($arr);
                                    }
                                }
                            }
                        }
                        // Total likes for photos (safe if table exists)
                        $likesTotal = 0; if (function_exists('tableExists') && tableExists($mysqli,'photo_likes')) { if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM photo_likes")) { $row=$q->fetch_assoc(); $likesTotal=(int)($row['c']??0); $q->close(); } }
                        // Total photo downloads from JSON counter
                        $downloadsTotal = 0;
                        if ($root !== false) {
                            $dlPath = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'photo_downloads.json';
                            if (file_exists($dlPath)) {
                                $raw = @file_get_contents($dlPath);
                                if ($raw) { $arr = json_decode($raw, true); if (is_array($arr)) { foreach ($arr as $v) { $downloadsTotal += (int)$v; } } }
                            }
                            // Fallback: derive from submissions when counter missing or zero
                            if ((int)$downloadsTotal === 0) {
                                $subPath = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'photo_download_submissions.json';
                                if (file_exists($subPath)) {
                                    $raw = @file_get_contents($subPath);
                                    if ($raw) {
                                        $arr = json_decode($raw, true);
                                        if (is_array($arr)) {
                                            foreach ($arr as $row) { if (($row['status'] ?? '') === 'downloaded') { $downloadsTotal++; } }
                                        }
                                    }
                                }
                            }
                        }
                        echo '<div class="card" style="margin-bottom:14px">'
                            .'<div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center">'
                                .'<div style="display:flex; align-items:center; gap:8px; background:#f1f8ff; border:1px solid #d9e8f7; color:#023859; padding:8px 12px; border-radius:9999px; font-weight:700">👥 <span>Pengunjung Hari Ini: '.$visitorsToday.'</span></div>'
                                .'<div style="display:flex; align-items:center; gap:8px; background:#e6f4ff; border:1px solid #cfe3ff; color:#1e40af; padding:8px 12px; border-radius:9999px; font-weight:700">📈 <span>Total: '.$visitorsTotal.'</span></div>'
                                .'<div style="display:flex; align-items:center; gap:8px; background:#ecfdf5; border:1px solid #bbf7d0; color:#065f46; padding:8px 12px; border-radius:9999px; font-weight:700">🧑‍💻 <span>Admin Aktif: '.$adminsActive.'</span></div>'
                                .'<div style="display:flex; align-items:center; gap:8px; background:#eef2ff; border:1px solid #c7d2fe; color:#3730a3; padding:8px 12px; border-radius:9999px; font-weight:700">💬 <span>Komentar (Total): '.$commentsTotal.'</span></div>'
                                .'<div style="display:flex; align-items:center; gap:8px; background:#ffe4e6; border:1px solid #fecdd3; color:#9f1239; padding:8px 12px; border-radius:9999px; font-weight:700">❤️ <span>Like Foto: '.$likesTotal.'</span></div>'
                                .'<div style="display:flex; align-items:center; gap:8px; background:#fef3c7; border:1px solid #fde68a; color:#92400e; padding:8px 12px; border-radius:9999px; font-weight:700">⬇️ <span>Unduh Foto: '.$downloadsTotal.'</span></div>'
                                .'<div style="display:flex; align-items:center; gap:8px; background:#ecfeff; border:1px solid #a5f3fc; color:#155e75; padding:8px 12px; border-radius:9999px; font-weight:700">🖥️ <span>Server: '.$serverStatus.'</span></div>'
                            .'</div>'
                        .'</div>';

                        // Content stats cards (aligned with public filters)
                        $beritaCount = 0; $agendaCount = 0; $galeriCount = 0; $pesanCount = 0;
                        // Berita: published + kategori judul like ('berita','news','terkini')
                        if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM posts_new p INNER JOIN kategori_new k ON k.id=p.kategori_id WHERE p.status='published' AND (k.judul LIKE '%berita%' OR k.judul LIKE '%news%' OR k.judul LIKE '%terkini%')")) { $row=$q->fetch_assoc(); $beritaCount=(int)($row['c']??0); $q->close(); }
                        // Agenda: published + kategori judul like ('agenda sekolah','agenda','acara','event')
                        if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM posts_new p INNER JOIN kategori_new k ON k.id=p.kategori_id WHERE p.status='published' AND (k.judul LIKE '%agenda sekolah%' OR k.judul LIKE '%agenda%' OR k.judul LIKE '%acara%' OR k.judul LIKE '%event%')")) { $row=$q->fetch_assoc(); $agendaCount=(int)($row['c']??0); $q->close(); }
                        // Galeri: status in ('active','published') + category in ('ekstrakurikuler','berita','acara sekolah') and exclude placeholder titles
                        if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM galery WHERE status IN ('active','published') AND category IN ('ekstrakurikuler','berita','acara sekolah') AND title NOT IN ('Acara Sekolah','Album Acara Sekolah','Clasmeet','Classmeet')")) { $row=$q->fetch_assoc(); $galeriCount=(int)($row['c']??0); $q->close(); }
                        // Pesan: total messages
                        if ($q = $mysqli->query('SELECT COUNT(*) AS c FROM messages_new')) { $row=$q->fetch_assoc(); $pesanCount=(int)($row['c']??0); $q->close(); }

                        // Charts Section
                        echo '<div class="card" style="margin-bottom:14px">'
                            .'<h3 style="margin:0 0 8px; font-size:20px; color:#023859">Visualisasi Data</h3>'
                            .'<p class="muted" style="margin:0 0 12px">Grafik dan statistik visual</p>'
                            .'<div class="chart-grid">'
                                .'<div class="chart-card">'
                                    .'<h4>📊 Distribusi Konten</h4>'
                                    .'<canvas id="contentChart"></canvas>'
                                .'</div>'
                                .'<div class="chart-card">'
                                    .'<h4>📈 Aktivitas User</h4>'
                                    .'<canvas id="activityChart"></canvas>'
                                .'</div>'
                            .'</div>'
                        .'</div>';

                        // Unified two-column layout for consistent alignment
                        echo '<div class="dash-grid">';
                        echo '<div class="col-main">';
                        // Quick Actions
                        echo '<div class="card" style="margin-bottom:0">'
                            .'<h3 style="margin:0 0 8px; font-size:18px; color:#023859">Tindakan Cepat</h3>'
                            .'<div class="quick-grid">'
                                .'<a class="quick-link" href="?page=berita">'
                                    .'<div class="quick-icon icon-berita">📰</div>'
                                    .'<div class="quick-content">'
                                        .'<div class="quick-title">Kelola Berita</div>'
                                        .'<div class="quick-desc">'.$beritaCount.' berita aktif</div>'
                                    .'</div>'
                                    .'<span class="quick-arrow">→</span>'
                                .'</a>'
                                .'<a class="quick-link" href="?page=agenda">'
                                    .'<div class="quick-icon icon-agenda">📅</div>'
                                    .'<div class="quick-content">'
                                        .'<div class="quick-title">Kelola Agenda</div>'
                                        .'<div class="quick-desc">'.$agendaCount.' agenda terjadwal</div>'
                                    .'</div>'
                                    .'<span class="quick-arrow">→</span>'
                                .'</a>'
                                .'<a class="quick-link" href="?page=galeri">'
                                    .'<div class="quick-icon icon-galeri">🖼️</div>'
                                    .'<div class="quick-content">'
                                        .'<div class="quick-title">Kelola Galeri</div>'
                                        .'<div class="quick-desc">'.$galeriCount.' galeri tersedia</div>'
                                    .'</div>'
                                    .'<span class="quick-arrow">→</span>'
                                .'</a>'
                                .'<a class="quick-link" href="?page=photos">'
                                    .'<div class="quick-icon icon-foto">📸</div>'
                                    .'<div class="quick-content">'
                                        .'<div class="quick-title">Kelola Foto</div>'
                                        .'<div class="quick-desc">Upload & manage foto</div>'
                                    .'</div>'
                                    .'<span class="quick-arrow">→</span>'
                                .'</a>'
                            .'</div>'
                        .'</div>';

                        // Activity List (dynamic, mixed sources)
                        echo '<div class="card" style="margin-bottom:0">'
                            .'<h3 style="margin:0 0 8px; font-size:18px; color:#023859">Aktivitas Terbaru</h3>';
                        $acts = [];
                        // Fetch per table to avoid UNION collation issues, then merge and sort in PHP
                        if (tableExists($mysqli, 'posts_new')) {
                            // Berita
                            if ($st = $mysqli->prepare('SELECT created_at, judul FROM posts_new WHERE kategori_id=? ORDER BY created_at DESC LIMIT 6')) {
                                $st->bind_param('i', $beritaKategoriId);
                                $st->execute(); $rs = $st->get_result();
                                while ($row = $rs->fetch_assoc()) { $acts[] = ['dt'=>$row['created_at'],'tp'=>'berita','title'=>$row['judul']]; }
                                $st->close();
                            }
                            // Agenda
                            if ($st = $mysqli->prepare('SELECT created_at, judul FROM posts_new WHERE kategori_id=? ORDER BY created_at DESC LIMIT 6')) {
                                $st->bind_param('i', $agendaKategoriId);
                                $st->execute(); $rs = $st->get_result();
                                while ($row = $rs->fetch_assoc()) { $acts[] = ['dt'=>$row['created_at'],'tp'=>'agenda','title'=>$row['judul']]; }
                                $st->close();
                            }
                        }
                        if (tableExists($mysqli, 'galery')) {
                            if ($q = $mysqli->query('SELECT created_at, title FROM galery ORDER BY created_at DESC LIMIT 6')) {
                                while ($row = $q->fetch_assoc()) { $acts[] = ['dt'=>$row['created_at'],'tp'=>'galeri','title'=>$row['title']]; }
                                $q->close();
                            }
                        }
                        if (tableExists($mysqli, 'messages_new')) {
                            if ($q = $mysqli->query("SELECT created_at, CONCAT(name, ' - ', LEFT(message,60)) AS ttl FROM messages_new ORDER BY created_at DESC LIMIT 6")) {
                                while ($row = $q->fetch_assoc()) { $acts[] = ['dt'=>$row['created_at'],'tp'=>'pesan','title'=>$row['ttl']]; }
                                $q->close();
                            }
                        }
                        // Sort desc by datetime and keep top 6
                        usort($acts, function($a,$b){ return strtotime($b['dt'] ?? '1970-01-01') <=> strtotime($a['dt'] ?? '1970-01-01'); });
                        if (count($acts) > 6) { $acts = array_slice($acts, 0, 6); }
                        if (!empty($acts)) {
                            // Build tabs and compact list (default show 5)
                            echo '<div class="act-toolbar">'
                                    .'<div class="tabs">'
                                        .'<button class="tab-btn active" data-filter="all">Semua</button>'
                                        .'<button class="tab-btn" data-filter="pesan">Pesan</button>'
                                        .'<button class="tab-btn" data-filter="berita">Berita</button>'
                                        .'<button class="tab-btn" data-filter="agenda">Agenda</button>'
                                        .'<button class="tab-btn" data-filter="galeri">Galeri</button>'
                                    .'</div>'
                                    .'<a href="#" id="toggle-acts" class="btn" data-state="collapsed">Lihat Semua Aktivitas</a>'
                                .'</div>';

                            echo '<div id="acts-wrap" class="activity-scroll">';
                            echo '<div class="activity-list">';
                            $idx = 0;
                            foreach ($acts as $a) {
                                $when = $a['dt'] ? date('d M Y H:i', strtotime($a['dt'])) : '-';
                                $title = e($a['title'] ?? '');
                                $tp = $a['tp'] ?? '';
                                $iconCls = ($tp==='berita') ? 'icon-blue' : (($tp==='agenda') ? 'icon-amber' : (($tp==='galeri') ? 'icon-green' : 'icon-blue'));
                                $label = ($tp==='berita') ? 'Berita' : (($tp==='agenda') ? 'Agenda' : (($tp==='galeri') ? 'Galeri' : 'Pesan'));
                                $goto = ($tp==='berita') ? '?page=berita' : (($tp==='agenda') ? '?page=agenda' : (($tp==='galeri') ? '?page=galeri' : '?page=pesan'));
                                $hidden = ($idx >= 5) ? ' hidden' : '';
                                echo '<div class="activity act-item'.$hidden.'" data-type="'.$tp.'">'
                                    .'<div class="info">'
                                        .'<div class="icon '.$iconCls.'">📌</div>'
                                        .'<div>'
                                            .'<div class="title">'.$label.'</div>'
                                            .'<div class="meta">'.$when.' • '.$title.'</div>'
                                        .'</div>'
                                    .'</div>'
                                    .'<a class="btn" href="'.$goto.'">Buka</a>'
                                .'</div>';
                                $idx++;
                            }
                            echo '</div>'; // .activity-list
                            echo '</div>'; // #acts-wrap
                            echo '<script>
                                (function(){
                                  const tabs = document.querySelectorAll(".tab-btn");
                                  const items = document.querySelectorAll(".act-item");
                                  const toggle = document.getElementById("toggle-acts");
                                  let expanded = false;
                                  function applyFilter(type){
                                    tabs.forEach(t=>t.classList.remove("active"));
                                    const active = Array.from(tabs).find(t=>t.getAttribute("data-filter")===(type||"all"));
                                    if(active) active.classList.add("active");
                                    items.forEach((el,i)=>{
                                      const showByFilter = (type==="all" || el.getAttribute("data-type")===type);
                                      const showByLimit = expanded || i < 5;
                                      el.classList.toggle("hidden", !(showByFilter && showByLimit));
                                    });
                                  }
                                  tabs.forEach(t=>t.addEventListener("click", function(e){ e.preventDefault(); applyFilter(this.getAttribute("data-filter")); }));
                                  toggle.addEventListener("click", function(e){ e.preventDefault(); expanded = !expanded; this.textContent = expanded ? "Tampilkan 5 Teratas" : "Lihat Semua Aktivitas"; applyFilter(document.querySelector(".tab-btn.active")?.getAttribute("data-filter")||"all"); });
                                  applyFilter("all");
                                })();
                            </script>';
                        } else {
                            // Fallback table if no data
                            echo '<table>'
                                .'<thead><tr><th>Waktu</th><th>Aktivitas</th><th>Detail</th></tr></thead>'
                                .'<tbody>'
                                    .'<tr><td>Hari ini</td><td>Tambah Berita</td><td>“Upacara 17 Agustus”</td></tr>'
                                    .'<tr><td>Kemarin</td><td>Perbarui Galeri</td><td>“Album Kegiatan OSIS”</td></tr>'
                                    .'<tr><td>2 hari lalu</td><td>Tambah Agenda</td><td>“Rapat Guru”</td></tr>'
                                .'</tbody>'
                            .'</table>';
                        }
                        echo '</div>';

                        
                        echo '</div>'; // end col-main

                        // Right column: Notifications
                        echo '<div class="col-side">';
                        echo '<div class="card notif-card">'
                                .'<h4>Notifikasi</h4>';
                        $unread = 0; if ($q = $mysqli->query("SELECT COUNT(*) AS c FROM messages_new WHERE status='unread'")) { $row=$q->fetch_assoc(); $unread=(int)($row['c']??0); $q->close(); }
                        echo '<div class="notif-list">'
                                .'<div class="notif"><div class="label"><span class="badge badge-blue">Pesan</span><span>'.$unread.' pesan baru belum dibaca</span></div><a href="?page=pesan" class="btn">Lihat</a></div>'
                                .'<div class="notif"><div class="label"><span class="badge badge-amber">Berita</span><span>1 berita menunggu persetujuan</span></div><a href="?page=berita" class="btn">Cek</a></div>'
                             .'</div>'
                        .'</div>'; // end col-side
                        echo '</div>'; // end dash-grid

                        break;
                }
                ?>
        </main>
    </div>
    
    <script>
    // Initialize Charts only on home page
    <?php if ($page === 'home' || !isset($page)): ?>
    document.addEventListener('DOMContentLoaded', function() {
        // Content Distribution Chart (Pie)
        const contentCtx = document.getElementById('contentChart');
        if (contentCtx) {
            new Chart(contentCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Berita', 'Agenda', 'Galeri', 'Pesan'],
                    datasets: [{
                        data: [<?php echo $beritaCount; ?>, <?php echo $agendaCount; ?>, <?php echo $galeriCount; ?>, <?php echo $pesanCount; ?>],
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)'
                        ],
                        borderColor: [
                            'rgba(102, 126, 234, 1)',
                            'rgba(59, 130, 246, 1)',
                            'rgba(16, 185, 129, 1)',
                            'rgba(245, 158, 11, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 1.8,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 10,
                                font: {
                                    family: 'Inter',
                                    size: 11,
                                    weight: '600'
                                },
                                boxWidth: 12,
                                boxHeight: 12
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            padding: 12,
                            titleFont: {
                                family: 'Inter',
                                size: 13,
                                weight: '700'
                            },
                            bodyFont: {
                                family: 'Inter',
                                size: 12
                            },
                            borderColor: 'rgba(2, 56, 89, 0.2)',
                            borderWidth: 1
                        }
                    }
                }
            });
        }
        
        // User Activity Chart (Bar)
        const activityCtx = document.getElementById('activityChart');
        if (activityCtx) {
            new Chart(activityCtx, {
                type: 'bar',
                data: {
                    labels: ['Komentar', 'Like', 'Download', 'Pengunjung'],
                    datasets: [{
                        label: 'Total Aktivitas',
                        data: [<?php echo $commentsTotal; ?>, <?php echo $likesTotal; ?>, <?php echo $downloadsTotal; ?>, <?php echo $visitorsToday; ?>],
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.7)',
                            'rgba(239, 68, 68, 0.7)',
                            'rgba(245, 158, 11, 0.7)',
                            'rgba(59, 130, 246, 0.7)'
                        ],
                        borderColor: [
                            'rgba(102, 126, 234, 1)',
                            'rgba(239, 68, 68, 1)',
                            'rgba(245, 158, 11, 1)',
                            'rgba(59, 130, 246, 1)'
                        ],
                        borderWidth: 2,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 2,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            padding: 12,
                            titleFont: {
                                family: 'Inter',
                                size: 13,
                                weight: '700'
                            },
                            bodyFont: {
                                family: 'Inter',
                                size: 12
                            },
                            borderColor: 'rgba(2, 56, 89, 0.2)',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                font: {
                                    family: 'Inter',
                                    size: 11
                                },
                                color: '#64748b'
                            },
                            grid: {
                                color: 'rgba(2, 56, 89, 0.05)'
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    family: 'Inter',
                                    size: 11,
                                    weight: '600'
                                },
                                color: '#023859'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    });
    <?php endif; ?>
    </script>
</body>
</html>
<?php
ob_end_flush();
?>
