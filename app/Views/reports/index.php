<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$total = count($rows);
$sumHadir = 0; $sumJurnal = 0; $sumNilai = 0.0; $dinilai = 0;
foreach ($rows as $x) {
    $sumHadir  += (int) $x['hadir'];
    $sumJurnal += (int) $x['jurnal_ok'];
    if ($x['nilai'] !== null) { $dinilai++; $sumNilai += (float) $x['nilai']; }
}
$rata = $dinilai ? round($sumNilai / $dinilai, 2) : null;
$tone = static fn ($n) => $n >= 80 ? 'ok' : ($n >= 60 ? 'mid' : 'low');
$nol  = static fn ($v) => (int) $v === 0 ? 'text-muted' : '';
?>

<!-- Kop khusus cetak -->
<div class="print-head">
    <h2>Rekap Laporan PKL</h2>
    <div>Pembimbing: <?= esc(session('name')) ?> &middot; Dicetak: <?= date('d-m-Y') ?></div>
    <div><?= $total ?> siswa &middot; rata-rata nilai: <?= $rata !== null ? esc($rata) : '-' ?></div>
</div>

<div class="page-head no-print">
    <div>
        <h4 class="mb-0">Rekap Laporan PKL</h4>
        <small>Ringkasan kehadiran, jurnal, dan nilai siswa bimbingan</small>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-success" href="<?= site_url('reports/export') ?>">⬇ Unduh CSV</a>
        <button class="btn btn-outline-secondary" onclick="window.print()">🖨 Cetak</button>
    </div>
</div>

<div class="row g-3 mb-4 no-print">
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-brand">👥</div>
        <div><div class="stat-label">Siswa bimbingan</div><div class="stat-num"><?= $total ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-ok">✅</div>
        <div><div class="stat-label">Total hari hadir</div><div class="stat-num"><?= $sumHadir ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-mid">📒</div>
        <div><div class="stat-label">Jurnal disetujui</div><div class="stat-num"><?= $sumJurnal ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-info">🏆</div>
        <div><div class="stat-label">Rata-rata nilai</div><div class="stat-num"><?= $rata !== null ? esc($rata) : '-' ?></div></div>
    </div></div>
</div>

<div class="card rp-card">
    <div class="toolbar no-print">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama, NIS, kelas, atau tempat PKL...">
        </div>
        <span class="chip chip-brand" id="hitung"><?= $total ?> siswa</span>
    </div>

    <!-- Tabel (PC dan cetak) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table rp-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th><th>NIS</th><th>Kelas</th><th>Tempat PKL</th><th>Periode</th>
                    <th class="num">Hadir</th><th class="num">Izin</th><th class="num">Sakit</th><th class="num">Jurnal OK</th><th class="num">Nilai</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): $n = $r['nilai'] !== null ? max(0, min(100, (float) $r['nilai'])) : null; ?>
                <tr class="cari-item" data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['nis'] . ' ' . $r['kelas'] . ' ' . $r['jurusan'] . ' ' . ($r['company_name'] ?? '')), 'attr') ?>">
                    <td>
                        <div class="row-user">
                            <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                            <span class="fw-semibold"><?= esc($r['name']) ?></span>
                        </div>
                    </td>
                    <td class="text-nowrap"><?= esc($r['nis']) ?></td>
                    <td class="text-nowrap"><span class="chip chip-brand"><?= esc($r['kelas']) ?> <?= esc($r['jurusan']) ?></span></td>
                    <td><?= esc($r['company_name'] ?? '-') ?></td>
                    <td class="small text-nowrap"><?= esc($r['start_date']) ?> s/d <?= esc($r['end_date']) ?></td>
                    <td class="num fw-semibold"><?= esc($r['hadir']) ?></td>
                    <td class="num <?= $nol($r['izin']) ?>"><?= esc($r['izin']) ?></td>
                    <td class="num <?= $nol($r['sakit']) ?>"><?= esc($r['sakit']) ?></td>
                    <td class="num"><?= esc($r['jurnal_ok']) ?></td>
                    <td class="num">
                        <?php if ($n !== null): ?>
                            <span class="score score-<?= $tone($n) ?>"><?= esc($r['nilai']) ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows): ?>
                <tr><td colspan="10"><div class="empty"><div class="big">📋</div>Belum ada data.</div></td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>

    <!-- Kartu (HP) -->
    <div class="d-md-none">
        <?php foreach ($rows as $r): $n = $r['nilai'] !== null ? max(0, min(100, (float) $r['nilai'])) : null; ?>
            <div class="student-item cari-item" data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['nis'] . ' ' . $r['kelas'] . ' ' . $r['jurusan'] . ' ' . ($r['company_name'] ?? '')), 'attr') ?>">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="row-user">
                        <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                            <div class="small text-muted">NIS <?= esc($r['nis']) ?> &middot; <?= esc($r['kelas']) ?> <?= esc($r['jurusan']) ?></div>
                        </div>
                    </div>
                    <?php if ($n !== null): ?>
                        <span class="score score-<?= $tone($n) ?> flex-shrink-0"><?= esc($r['nilai']) ?></span>
                    <?php else: ?>
                        <span class="chip chip-muted flex-shrink-0">Belum dinilai</span>
                    <?php endif ?>
                </div>
                <div class="small mt-2">
                    <div><span class="text-muted">Tempat PKL:</span> <?= esc($r['company_name'] ?? '-') ?></div>
                    <div><span class="text-muted">Periode:</span> <?= esc($r['start_date']) ?> s/d <?= esc($r['end_date']) ?></div>
                </div>
                <div class="rp-mini mt-3">
                    <div><b><?= esc($r['hadir']) ?></b><span>Hadir</span></div>
                    <div><b><?= esc($r['izin']) ?></b><span>Izin</span></div>
                    <div><b><?= esc($r['sakit']) ?></b><span>Sakit</span></div>
                    <div><b><?= esc($r['jurnal_ok']) ?></b><span>Jurnal OK</span></div>
                </div>
            </div>
        <?php endforeach ?>
        <?php if (! $rows): ?>
            <div class="empty"><div class="big">📋</div>Belum ada data.</div>
        <?php endif ?>
    </div>
</div>

<!-- Tanda tangan (hanya cetak) -->
<div class="print-sign">
    <div>Pembimbing,<br><br><br><br><b><?= esc(session('name')) ?></b></div>
</div>

<script>
(function () {
    var input = document.getElementById('cari');
    var hitung = document.getElementById('hitung');
    if (!input) return;
    input.addEventListener('input', function () {
        var q = input.value.trim().toLowerCase();
        var tampil = 0;
        document.querySelectorAll('.cari-item').forEach(function (el) {
            var cocok = el.getAttribute('data-cari').indexOf(q) !== -1;
            el.style.display = cocok ? '' : 'none';
            if (cocok && el.tagName === 'TR') tampil++;
        });
        if (hitung) hitung.textContent = tampil + ' siswa';
    });
})();
</script>
<?= $this->endSection() ?>