<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$isSiswa = session('role') === 'siswa';
$isPemb  = session('role') === 'pembimbing';
$chip    = static fn ($st) => $st === 'hadir' ? 'chip-ok' : ($st === 'izin' ? 'chip-info' : 'chip-mid');

$sum = ['hadir' => 0, 'izin' => 0, 'sakit' => 0];
foreach ($rows as $x) { if (isset($sum[$x['status']])) $sum[$x['status']]++; }
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Absensi</h4>
        <small><?= $isSiswa ? 'Absen masuk dan pulang, lengkap dengan riwayatmu' : 'Riwayat absensi siswa bimbingan' ?></small>
    </div>
</div>

<?php if ($isSiswa): ?>
    <?= $this->include('attendance/_geo') ?>

    <div class="card today-card mb-4">
        <div class="card-body p-3 p-md-4">
            <?php if (! $s): ?>
                <div class="empty py-3"><div class="big">🗂</div>Data PKL kamu belum dilengkapi pembimbing.</div>
            <?php else: ?>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="me-auto">
                        <div class="stat-label">Hari ini</div>
                        <div class="today-date"><?= date('d M Y') ?></div>
                        <?php if ($today): ?>
                            <span class="chip <?= $chip($today['status']) ?> mt-1"><?= esc($today['status']) ?></span>
                        <?php else: ?>
                            <span class="chip chip-muted mt-1">Belum absen</span>
                        <?php endif ?>
                    </div>

                    <div class="d-flex gap-2">
                        <div class="time-box">
                            <div class="stat-label">Masuk</div>
                            <strong><?= $today ? esc($today['check_in'] ?? '-') : '-' ?></strong>
                        </div>
                        <div class="time-box">
                            <div class="stat-label">Pulang</div>
                            <strong><?= $today ? esc($today['check_out'] ?? '-') : '-' ?></strong>
                        </div>
                    </div>

                    <div class="today-action">
                        <?php if (! $today): ?>
                            <form method="post" action="<?= site_url('attendance/checkin') ?>"><?= csrf_field() ?><button class="btn btn-success btn-lg w-100">Absen Masuk</button></form>
                        <?php elseif ($today['status'] === 'hadir' && ! $today['check_out']): ?>
                            <form method="post" action="<?= site_url('attendance/checkout') ?>"><?= csrf_field() ?><button class="btn btn-warning btn-lg w-100">Absen Pulang</button></form>
                        <?php endif ?>
                    </div>
                </div>
            <?php endif ?>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-4"><div class="stat-card">
            <div class="stat-icon i-ok">✅</div>
            <div><div class="stat-label">Hadir</div><div class="stat-num"><?= $sum['hadir'] ?></div></div>
        </div></div>
        <div class="col-4"><div class="stat-card">
            <div class="stat-icon i-info">📝</div>
            <div><div class="stat-label">Izin</div><div class="stat-num"><?= $sum['izin'] ?></div></div>
        </div></div>
        <div class="col-4"><div class="stat-card">
            <div class="stat-icon i-mid">🤒</div>
            <div><div class="stat-label">Sakit</div><div class="stat-num"><?= $sum['sakit'] ?></div></div>
        </div></div>
    </div>
<?php endif ?>

<div class="card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="<?= $isPemb ? 'Cari nama siswa, tanggal, atau status...' : 'Cari tanggal atau status...' ?>">
        </div>
        <span class="chip chip-brand" id="hitung"><?= count($rows) ?> data</span>
    </div>

    <!-- Tabel (PC) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table align-middle mb-0">
            <thead><tr><th>Tanggal</th><?php if ($isPemb): ?><th>Siswa</th><?php endif ?><th>Masuk</th><th>Pulang</th><th>Status</th><th>Catatan</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr class="cari-item" data-cari="<?= esc(mb_strtolower($r['date'] . ' ' . ($r['name'] ?? '') . ' ' . $r['status'] . ' ' . ($r['note'] ?? '')), 'attr') ?>">
                    <td class="text-nowrap fw-semibold"><?= esc($r['date']) ?></td>
                    <?php if ($isPemb): ?>
                        <td>
                            <div class="row-user">
                                <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                                <span class="text-truncate"><?= esc($r['name']) ?></span>
                            </div>
                        </td>
                    <?php endif ?>
                    <td><?= esc($r['check_in'] ?? '-') ?></td>
                    <td><?= esc($r['check_out'] ?? '-') ?></td>
                    <td><span class="chip <?= $chip($r['status']) ?>"><?= esc($r['status']) ?></span></td>
                    <td class="text-muted"><?= esc($r['note']) ?></td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows): ?>
                <tr><td colspan="<?= $isPemb ? 6 : 5 ?>"><div class="empty"><div class="big">🗓</div>Belum ada data absensi.</div></td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>

    <!-- Kartu (HP) -->
    <div class="d-md-none">
        <?php foreach ($rows as $r): ?>
            <div class="student-item cari-item" data-cari="<?= esc(mb_strtolower($r['date'] . ' ' . ($r['name'] ?? '') . ' ' . $r['status'] . ' ' . ($r['note'] ?? '')), 'attr') ?>">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div class="min-w-0">
                        <div class="fw-semibold"><?= esc($r['date']) ?></div>
                        <?php if ($isPemb): ?><div class="small text-muted text-truncate"><?= esc($r['name']) ?></div><?php endif ?>
                    </div>
                    <span class="chip <?= $chip($r['status']) ?> flex-shrink-0"><?= esc($r['status']) ?></span>
                </div>
                <div class="d-flex gap-3 small text-muted mt-2">
                    <span>Masuk: <b class="text-body"><?= esc($r['check_in'] ?? '-') ?></b></span>
                    <span>Pulang: <b class="text-body"><?= esc($r['check_out'] ?? '-') ?></b></span>
                </div>
                <?php if (! empty($r['note'])): ?>
                    <div class="small mt-2"><span class="text-muted">Catatan:</span> <?= esc($r['note']) ?></div>
                <?php endif ?>
            </div>
        <?php endforeach ?>
        <?php if (! $rows): ?>
            <div class="empty"><div class="big">🗓</div>Belum ada data absensi.</div>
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
        if (hitung) hitung.textContent = tampil + ' data';
    });
})();
</script>
<?= $this->endSection() ?>