<?php
// Komentar Foto - Moderasi dari JSON storage/app/komentar_temp.json
// Path ke file JSON
$jsonPath = realpath(__DIR__ . '/../../..') . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'komentar_temp.json';
if (!file_exists($jsonPath)) {
    // Buat direktori bila perlu
    $dir = dirname($jsonPath);
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    @file_put_contents($jsonPath, json_encode([]));
}

function readJson($path){
    $raw = @file_get_contents($path);
    if ($raw === false || $raw === '') return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}
function writeJson($path, $items){
    @file_put_contents($path, json_encode(array_values($items), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

// AJAX actions
if (($_GET['ajax'] ?? '') === '1') {
    header('Content-Type: application/json');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $items = readJson($jsonPath);

    if ($method === 'GET') {
        // List
        usort($items, function($a,$b){ return strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''); });
        echo json_encode(['data'=>$items]);
        exit;
    }

    // For POST/DELETE we read raw body if JSON
    $id = $_GET['id'] ?? '';

    if ($method === 'POST' && ($action = ($_GET['action'] ?? '')) !== '') {
        if ($action === 'approve') {
            foreach ($items as &$it) { if (($it['id'] ?? '') === $id) { $it['status'] = 'Disetujui'; break; } }
            writeJson($jsonPath, $items);
            echo json_encode(['ok'=>true]); exit;
        } elseif ($action === 'reject') {
            foreach ($items as &$it) { if (($it['id'] ?? '') === $id) { $it['status'] = 'Tidak Disetujui'; break; } }
            writeJson($jsonPath, $items);
            echo json_encode(['ok'=>true]); exit;
        }
    }
    if ($method === 'DELETE') {
        // PHP does not populate $_POST, so use id from query
        $new = [];
        foreach ($items as $it) { if (($it['id'] ?? '') !== $id) { $new[] = $it; } }
        writeJson($jsonPath, $new);
        echo json_encode(['ok'=>true]); exit;
    }

    echo json_encode(['ok'=>false, 'error'=>'Unsupported']);
    exit;
}
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <h3>Moderasi Komentar Foto Pengunjung</h3>
        <span class="muted" id="totalInfo"></span>
    </div>
    <div style="overflow-x:auto">
        <table id="kfTable" style="width:100%; border-collapse:collapse; display:none;">
            <thead>
                <tr>
                    <th style="background:#1d4ed8;color:#fff;">No</th>
                    <th style="background:#1d4ed8;color:#fff;">Nama pengirim</th>
                    <th style="background:#1d4ed8;color:#fff;">Email pengirim</th>
                    <th style="background:#1d4ed8;color:#fff;">Pesan komentar</th>
                    <th style="background:#1d4ed8;color:#fff;">Tanggal kirim</th>
                    <th style="background:#1d4ed8;color:#fff;">Status</th>
                    <th style="background:#1d4ed8;color:#fff;">Aksi</th>
                </tr>
            </thead>
            <tbody id="kfBody"></tbody>
        </table>
        <div id="emptyState" class="muted" style="text-align:center; padding:24px; display:none;">Belum ada komentar yang masuk.</div>
    </div>
</div>
<script>
(function(){
    const body = document.getElementById('kfBody');
    const table = document.getElementById('kfTable');
    const empty = document.getElementById('emptyState');
    const totalInfo = document.getElementById('totalInfo');

    function fmt(dt){ try{ return new Date(dt).toLocaleString('id-ID',{hour12:false}); }catch(_){ return dt||'-'; } }
    function pill(status){
        const s = (status||'').toLowerCase();
        if (s === 'disetujui') return '<span style="background:#dcfce7;color:#166534;padding:4px 8px;border-radius:9999px;font-size:12px;font-weight:700;">Disetujui</span>';
        if (s === 'tidak disetujui') return '<span style="background:#fee2e2;color:#991b1b;padding:4px 8px;border-radius:9999px;font-size:12px;font-weight:700;">Tidak Disetujui</span>';
        return '<span style="background:#fef9c3;color:#92400e;padding:4px 8px;border-radius:9999px;font-size:12px;font-weight:700;">Menunggu</span>';
    }
    function actions(id, status){
        const disApp = status==='Disetujui' ? 'disabled' : '';
        const disRej = status==='Tidak Disetujui' ? 'disabled' : '';
        return `<div class="actions">
            <button onclick="KF.approve('${id}')" class="btn" ${disApp}>Setujui</button>
            <button onclick="KF.reject('${id}')" class="btn" style="background:#ef4444" ${disRej}>Tidak Disetujui</button>
            <button onclick="KF.remove('${id}')" class="btn" style="background:#6b7280">Hapus</button>
        </div>`;
    }

    async function list(){
        try{
            const res = await fetch('pages/komentar_foto.php?ajax=1', { headers: { 'Accept': 'application/json' } });
            if(!res.ok) throw new Error('HTTP '+res.status);
            const json = await res.json();
            const items = Array.isArray(json.data) ? json.data : [];
            render(items);
        }catch(e){
            console.error(e);
            totalInfo.textContent = '';
            table.style.display = 'none';
            empty.style.display = 'block';
        }
    }

    function render(items){
        body.innerHTML = '';
        totalInfo.textContent = `Total: ${items.length} komentar`;
        if (!items.length) {
            table.style.display = 'none';
            empty.style.display = 'block';
            return;
        }
        table.style.display = '';
        empty.style.display = 'none';
        items.forEach((it, i)=>{
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${i+1}</td>
                <td>${(it.name||'').toString().substring(0,100)}</td>
                <td><a href="mailto:${it.email||''}">${it.email||''}</a></td>
                <td style="max-width:480px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="${(it.body||'').toString().replace(/\"/g,'&quot;')}">${it.body||''}</td>
                <td class="muted">${fmt(it.created_at)}</td>
                <td>${pill(it.status)}</td>
                <td>${actions(it.id, it.status)}</td>
            `;
            body.appendChild(tr);
        });
    }

    async function post(action, id, method){
        const url = `pages/komentar_foto.php?ajax=1&action=${encodeURIComponent(action)}&id=${encodeURIComponent(id)}`;
        const res = await fetch(url, { method: method||'POST', headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error('Request failed');
        return res.json();
    }

    window.KF = {
        approve: async function(id){ try{ await post('approve', id, 'POST'); await list(); }catch(e){ alert('Gagal menyetujui'); } },
        reject : async function(id){ try{ await post('reject', id, 'POST'); await list(); }catch(e){ alert('Gagal menolak'); } },
        remove : async function(id){ if(!confirm('Hapus komentar ini?')) return; try{ await post('delete', id, 'DELETE'); await list(); }catch(e){ alert('Gagal menghapus'); } },
    };

    list();
})();
</script>
