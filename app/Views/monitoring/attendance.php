<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
/**
 * Peta + tabel titik absen per hari (pembimbing dan admin).
 * Variabel: $date, $prev, $next (null bila hari ini), $isToday, $isAdmin,
 *   $summary ['hadir','izin','sakit','belum','total'], $rows, $markers, $companies  (lihat Monitoring.php)
 * Id yang dipakai JavaScript: att-map, att-data. Tinggi #att-map wajib ada.
 */
$fmtDate = static fn (string $d): string => date('d M Y', strtotime($d));
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Peta Absensi</h4>
    <div class="d-flex align-items-center gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('monitoring/attendance?date=' . $prev) ?>">&laquo;</a>
        <form method="get" action="<?= site_url('monitoring/attendance') ?>" class="d-flex gap-2">
            <input type="date" name="date" class="form-control form-control-sm" value="<?= esc($date) ?>" max="<?= date('Y-m-d') ?>">
            <button class="btn btn-primary btn-sm">Lihat</button>
        </form>
        <?php if ($next): ?>
            <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('monitoring/attendance?date=' . $next) ?>">&raquo;</a>
        <?php else: ?>
            <span class="btn btn-outline-secondary btn-sm disabled">&raquo;</span>
        <?php endif ?>
    </div>
</div>

<p class="text-muted"><?= $isToday ? 'Hari ini, ' : '' ?><?= esc($fmtDate($date)) ?>
    &middot; <?= $isAdmin ? 'semua siswa' : 'siswa bimbingan' ?> yang periode PKL-nya mencakup tanggal ini.</p>

<div class="row g-2 mb-3">
    <div class="col-6 col-md-3"><div class="card card-body py-2"><small class="text-muted">Hadir</small><div class="fs-4 fw-bold"><?= (int) $summary['hadir'] ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card card-body py-2"><small class="text-muted">Izin</small><div class="fs-4 fw-bold"><?= (int) $summary['izin'] ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card card-body py-2"><small class="text-muted">Sakit</small><div class="fs-4 fw-bold"><?= (int) $summary['sakit'] ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card card-body py-2"><small class="text-muted">Belum absen</small><div class="fs-4 fw-bold"><?= (int) $summary['belum'] ?></div></div></div>
</div>

<div class="card mb-3">
    <div id="att-map" style="height:420px"></div>
    <div class="card-footer small text-muted">
        Lingkaran = radius lokasi PKL yang dikunci. Titik hijau = absen masuk, titik biru = absen pulang.
        <?php if (! $markers): ?>Belum ada titik absen pada tanggal ini.<?php endif ?>
    </div>
</div>

<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Siswa</th><th>Tempat PKL</th><th>Status</th><th>Masuk</th><th>Pulang</th><th>Jarak masuk</th><th>Akurasi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <?php
        $st    = $r['status'] ?? 'belum';
        $badge = ['hadir' => 'success', 'izin' => 'warning', 'sakit' => 'info', 'belum' => 'secondary'][$st] ?? 'secondary';
        $far   = $r['check_in_distance_m'] !== null && $r['radius_m'] !== null && (int) $r['check_in_distance_m'] > (int) $r['radius_m'];
        ?>
        <tr>
            <td><?= esc($r['name']) ?><br><small class="text-muted"><?= esc($r['kelas']) ?></small></td>
            <td><?= $r['company_name'] !== null ? esc($r['company_name']) : '<span class="text-muted">-</span>' ?></td>
            <td><span class="badge text-bg-<?= $badge ?>"><?= $st === 'belum' ? 'Belum absen' : esc(ucfirst($st)) ?></span></td>
            <td><?= $r['check_in'] ? esc(substr($r['check_in'], 0, 5)) : '-' ?></td>
            <td><?= $r['check_out'] ? esc(substr($r['check_out'], 0, 5)) : '-' ?></td>
            <td><?php if ($r['check_in_distance_m'] !== null): ?>
                    <?= (int) $r['check_in_distance_m'] ?> m
                    <?php if ($far): ?><span class="badge text-bg-danger">di luar radius</span><?php endif ?>
                <?php else: ?>-<?php endif ?></td>
            <td><?= $r['check_in_accuracy_m'] !== null ? '&plusmn;' . (int) $r['check_in_accuracy_m'] . ' m' : '-' ?></td>
        </tr>
    <?php endforeach ?>
    <?php if (! $rows): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada siswa pada tanggal ini.</td></tr><?php endif ?>
    </tbody>
</table></div></div>

<script type="application/json" id="att-data"><?= json_encode(['markers' => $markers, 'companies' => $companies], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
(function () {
    if (typeof L === 'undefined') { return; }
    var data = JSON.parse(document.getElementById('att-data').textContent);
    var map = L.map('att-map').setView([-2.5, 118], 5); // Indonesia, lalu menyesuaikan titik
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var bounds = [];
    function popup(lines) { // teks murni (textContent), aman dari XSS
        var box = document.createElement('div');
        lines.forEach(function (t, i) {
            var d = document.createElement(i === 0 ? 'strong' : 'div');
            d.textContent = t; box.appendChild(d);
        });
        return box;
    }
    data.companies.forEach(function (c) {
        L.circle([c.lat, c.lng], { radius: c.radius, color: '#0F766E', weight: 2, fillOpacity: 0.08 })
            .addTo(map).bindPopup(popup([c.name, 'Radius ' + c.radius + ' m']));
        bounds.push([c.lat, c.lng]);
    });
    data.markers.forEach(function (m) {
        var color = m.type === 'masuk' ? '#16A34A' : '#2563EB';
        var lines = [m.name, (m.type === 'masuk' ? 'Masuk ' : 'Pulang ') + (m.time || '')];
        if (m.distance !== null) { lines.push('Jarak ke lokasi PKL: ' + m.distance + ' m'); }
        if (m.accuracy !== null) { lines.push('Akurasi GPS: ' + m.accuracy + ' m'); }
        L.circleMarker([m.lat, m.lng], { radius: 8, color: '#fff', weight: 2, fillColor: color, fillOpacity: 0.95 })
            .addTo(map).bindPopup(popup(lines));
        bounds.push([m.lat, m.lng]);
    });
    if (bounds.length) { map.fitBounds(bounds, { padding: [30, 30], maxZoom: 17 }); }
})();
</script>
<?= $this->endSection() ?>
