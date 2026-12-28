<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
/** Rekap semua siswa. Variabel: $rows (satu baris = satu siswa; ada field mentor_name dan company_name, bisa null). */
$total = count($rows);
$sumHadir = 0; $sumP = 0; $sumNilai = 0.0; $dinilai = 0;
foreach ($rows as $x) {
    $sumHadir += (int) $x['hadir'];
    $sumP     += (int) \App\Models\StudentModel::progress($x);
    if ($x['nilai'] !== null) { $dinilai++; $sumNilai += (float) $x['nilai']; }
}
$rataP     = $total ? (int) round($sumP / $total) : 0;
$rataNilai = $dinilai ? round($sumNilai / $dinilai, 2) : null;
$tone      = static fn ($n) => $n >= 80 ? 'ok' : ($n >= 60 ? 'mid' : 'low');
$toneP     = static fn ($n) => $n >= 70 ? 'ok' : ($n >= 40 ? 'mid' : 'low');
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Rekap Semua Siswa</h4>
        <small>Kehadiran, jurnal, dan nilai seluruh siswa PKL</small>
    </div>
    <a class="btn btn-outline-success no-print" href="<?= site_url('admin/recap/export') ?>">⬇ Unduh CSV</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-brand">🎓</div>
        <div><div class="stat-label">Total siswa</div><div class="stat-num"><?= $total ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-ok">✅</div>
        <div><div class="stat-label">Total hari hadir</div><div class="stat-num"><?= $sumHadir ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-mid">📊</div>
        <div><div class="stat-label">Rata-rata progres</div><div class="stat-num"><?= $rataP ?>%</div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-info">🏆</div>
        <div><div class="stat-label">Rata-rata nilai</div><div class="stat-num"><?= $rataNilai !== null ? esc($rataNilai) : '-' ?></div></div>
    </div></div>
</div>

<div class="card ad-card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama, NIS, kelas, tempat PKL, atau pembimbing...">
        </div>
        <span class="chip chip-brand" id="hitung"><?= $total ?> siswa</span>
    </div>

    <!-- Tabel (PC) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table ad-table align-middle mb-0">
            <thead><tr>
                <th>Siswa</th><th>Kelas</th><th>Tempat PKL</th><th>Pembimbing</th>
                <th style="width:16%">Progres</th><th class="num">Hadir</th><th class="num">Izin/Sakit</th><th class="num">Jurnal</th><th class="num">Nilai</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $r):
                $p = max(0, min(100, (int) \App\Models\StudentModel::progress($r)));
                $n = $r['nilai'] !== null ? max(0, min(100, (float) $r['nilai'])) : null;
            ?>
                <tr class="cari-item" data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['nis'] . ' ' . $r['kelas'] . ' ' . $r['jurusan'] . ' ' . ($r['company_name'] ?? '') . ' ' . ($r['mentor_name'] ?? '')), 'attr') ?>">
                    <td>
                        <div class="row-user">
                            <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                                <small class="text-muted"><?= esc($r['nis']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td class="text-nowrap"><span class="chip chip-brand"><?= esc($r['kelas']) ?> <?= esc($r['jurusan']) ?></span></td>
                    <td><?= esc($r['company_name'] ?? '-') ?></td>
                    <td><?= $r['mentor_name'] !== null ? esc($r['mentor_name']) : '<span class="chip chip-mid">Belum ada</span>' ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="pbar flex-fill"><span class="<?= $toneP($p) ?>" style="width: <?= $p ?>%"></span></div>
                            <small class="fw-semibold" style="width:2.4rem"><?= $p ?>%</small>
                        </div>
                    </td>
                    <td class="num fw-semibold"><?= (int) $r['hadir'] ?></td>
                    <td class="num"><?= (int) $r['izin'] ?> / <?= (int) $r['sakit'] ?></td>
                    <td class="num"><?= (int) $r['jurnal_ok'] ?>/<?= (int) $r['jurnal_all'] ?></td>
                    <td class="num">
                        <?php if ($n !== null): ?><span class="score score-<?= $tone($n) ?>"><?= esc($r['nilai']) ?></span>
                        <?php else: ?><span class="text-muted">-</span><?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows): ?>
                <tr><td colspan="9"><div class="empty"><div class="big">🎓</div>Belum ada siswa.</div></td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>

    <!-- Kartu (HP) -->
    <div class="d-md-none">
        <?php foreach ($rows as $r):
            $p = max(0, min(100, (int) \App\Models\StudentModel::progress($r)));
            $n = $r['nilai'] !== null ? max(0, min(100, (float) $r['nilai'])) : null;
        ?>
            <div class="student-item cari-item" data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['nis'] . ' ' . $r['kelas'] . ' ' . $r['jurusan'] . ' ' . ($r['company_name'] ?? '') . ' ' . ($r['mentor_name'] ?? '')), 'attr') ?>">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="row-user">
                        <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                            <div class="small text-muted">NIS <?= esc($r['nis']) ?> &middot; <?= esc($r['kelas']) ?> <?= esc($r['jurusan']) ?></div>
                        </div>
                    </div>
                    <?php if ($n !== null): ?><span class="score score-<?= $tone($n) ?> flex-shrink-0"><?= esc($r['nilai']) ?></span>
                    <?php else: ?><span class="chip chip-muted flex-shrink-0">Belum dinilai</span><?php endif ?>
                </div>
                <div class="small mt-2">
                    <div><span class="text-muted">Tempat PKL:</span> <?= esc($r['company_name'] ?? '-') ?></div>
                    <div><span class="text-muted">Pembimbing:</span> <?= esc($r['mentor_name'] ?? '-') ?></div>
                </div>
                <div class="d-flex align-items-center gap-2 my-2">
                    <div class="pbar flex-fill"><span class="<?= $toneP($p) ?>" style="width: <?= $p ?>%"></span></div>
                    <small class="fw-semibold"><?= $p ?>%</small>
                </div>
                <div class="rp-mini">
                    <div><b><?= (int) $r['hadir'] ?></b><span>Hadir</span></div>
                    <div><b><?= (int) $r['izin'] ?></b><span>Izin</span></div>
                    <div><b><?= (int) $r['sakit'] ?></b><span>Sakit</span></div>
                    <div><b><?= (int) $r['jurnal_ok'] ?>/<?= (int) $r['jurnal_all'] ?></b><span>Jurnal</span></div>
                </div>
            </div>
        <?php endforeach ?>
        <?php if (! $rows): ?>
            <div class="empty"><div class="big">🎓</div>Belum ada siswa.</div>
        <?php endif ?>
    </div>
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