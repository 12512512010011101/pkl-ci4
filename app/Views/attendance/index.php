<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$isSiswa  = session('role') === 'siswa';
$showUser = ! $isSiswa; // pembimbing/admin: baris berisi nama siswa

$hariNama  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulanNama = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tglPanjang = static function (string $d) use ($hariNama, $bulanNama) {
    $t = strtotime($d);
    return $hariNama[(int) date('w', $t)] . ', ' . date('j', $t) . ' ' . $bulanNama[(int) date('n', $t)] . ' ' . date('Y', $t);
};
$jam = static fn ($v) => $v ? substr($v, 0, 5) : '-';
$durasi = static function ($in, $out) {
    if (! $in || ! $out) return '-';
    $a = strtotime('1970-01-01 ' . $in);
    $b = strtotime('1970-01-01 ' . $out);
    if ($b <= $a) return '-';
    $m = (int) (($b - $a) / 60);
    return intdiv($m, 60) . 'j ' . ($m % 60) . 'm';
};
$chip = static fn ($st) => $st === 'hadir' ? 'chip-ok' : ($st === 'izin' ? 'chip-info' : 'chip-mid');

$sum = ['hadir' => 0, 'izin' => 0, 'sakit' => 0];
foreach ($rows as $x) { if (isset($sum[$x['status']])) $sum[$x['status']]++; }
$total = count($rows);
$pct   = $total ? (int) round($sum['hadir'] / $total * 100) : 0;

// Kelompokkan: pembimbing per tanggal, siswa per bulan
$groups = [];
foreach ($rows as $r) {
    $k = $showUser ? $r['date'] : substr($r['date'], 0, 7);
    $groups[$k][] = $r;
}
$today_str = date('Y-m-d');
$cols = $showUser ? 'att-cols-user' : 'att-cols-self';
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Absensi</h4>
        <small><?= $isSiswa ? 'Absen masuk dan pulang, lengkap dengan riwayatmu' : 'Pantau kehadiran siswa bimbingan' ?></small>
    </div>
    <span class="chip chip-brand">📅 <?= $tglPanjang($today_str) ?></span>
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

                    <div class="d-flex gap-2 time-wrap">
                        <div class="time-box">
                            <div class="stat-label">Masuk</div>
                            <strong><?= $today ? esc($jam($today['check_in'])) : '-' ?></strong>
                        </div>
                        <div class="time-box">
                            <div class="stat-label">Pulang</div>
                            <strong><?= $today ? esc($jam($today['check_out'])) : '-' ?></strong>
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
<?php endif ?>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
    <div class="<?= $isSiswa ? 'col-4' : 'col-6 col-lg-3' ?>"><div class="stat-card">
        <div class="stat-icon i-ok">✅</div>
        <div><div class="stat-label">Hadir</div><div class="stat-num"><?= $sum['hadir'] ?></div></div>
    </div></div>
    <div class="<?= $isSiswa ? 'col-4' : 'col-6 col-lg-3' ?>"><div class="stat-card">
        <div class="stat-icon i-info">📝</div>
        <div><div class="stat-label">Izin</div><div class="stat-num"><?= $sum['izin'] ?></div></div>
    </div></div>
    <div class="<?= $isSiswa ? 'col-4' : 'col-6 col-lg-3' ?>"><div class="stat-card">
        <div class="stat-icon i-mid">🤒</div>
        <div><div class="stat-label">Sakit</div><div class="stat-num"><?= $sum['sakit'] ?></div></div>
    </div></div>
    <?php if (! $isSiswa): ?>
        <div class="col-6 col-lg-3"><div class="stat-card">
            <div class="stat-icon i-brand">📊</div>
            <div class="flex-fill min-w-0">
                <div class="stat-label">Tingkat kehadiran</div>
                <div class="stat-num"><?= $pct ?>%</div>
                <div class="pbar mt-1"><span class="<?= $pct >= 80 ? 'ok' : ($pct >= 60 ? 'mid' : 'low') ?>" style="width: <?= $pct ?>%"></span></div>
            </div>
        </div></div>
    <?php endif ?>
</div>

<div class="card att-card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="<?= $showUser ? 'Cari nama siswa, tanggal, atau catatan...' : 'Cari tanggal atau catatan...' ?>">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="pill active" data-filter="semua">Semua</button>
            <button type="button" class="pill" data-filter="hadir">Hadir</button>
            <button type="button" class="pill" data-filter="izin">Izin</button>
            <button type="button" class="pill" data-filter="sakit">Sakit</button>
            <span class="chip chip-brand" id="hitung"><?= $total ?> data</span>
        </div>
    </div>

    <?php if ($rows): ?>
        <div class="att-head <?= $cols ?>">
            <div><?= $showUser ? 'Siswa' : 'Tanggal' ?></div>
            <div>Masuk</div><div>Pulang</div><div>Durasi</div><div>Status</div><div>Catatan</div>
        </div>

        <?php foreach ($groups as $key => $list):
            $gs = ['hadir' => 0, 'izin' => 0, 'sakit' => 0];
            foreach ($list as $x) { if (isset($gs[$x['status']])) $gs[$x['status']]++; }
        ?>
            <div class="day-group">
                <div class="day-head">
                    <span>
                        <?= $showUser ? $tglPanjang($key) : $bulanNama[(int) substr($key, 5, 2)] . ' ' . substr($key, 0, 4) ?>
                        <?php if ($showUser && $key === $today_str): ?><span class="chip chip-brand ms-1">Hari ini</span><?php endif ?>
                    </span>
                    <span class="day-sum">
                        <?= $gs['hadir'] ?> hadir<?= $gs['izin'] ? ' &middot; ' . $gs['izin'] . ' izin' : '' ?><?= $gs['sakit'] ? ' &middot; ' . $gs['sakit'] . ' sakit' : '' ?>
                    </span>
                </div>

                <?php foreach ($list as $r): $t = strtotime($r['date']); ?>
                    <div class="att-row <?= $cols ?>"
                         data-status="<?= esc($r['status'], 'attr') ?>"
                         data-cari="<?= esc(mb_strtolower($r['date'] . ' ' . ($r['name'] ?? '') . ' ' . $r['status'] . ' ' . ($r['note'] ?? '')), 'attr') ?>">
                        <div class="c-main">
                            <?php if ($showUser): ?>
                                <div class="row-user">
                                    <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                                    <span class="fw-semibold text-truncate"><?= esc($r['name']) ?></span>
                                </div>
                            <?php else: ?>
                                <div class="fw-semibold"><?= date('j', $t) . ' ' . substr($bulanNama[(int) date('n', $t)], 0, 3) ?></div>
                                <small class="text-muted"><?= $hariNama[(int) date('w', $t)] ?></small>
                            <?php endif ?>
                        </div>
                        <div class="c-time">
                            <span class="c-in"><span class="lbl">Masuk</span><?= esc($jam($r['check_in'])) ?></span>
                            <span class="c-out"><span class="lbl">Pulang</span><?= esc($jam($r['check_out'])) ?></span>
                            <span class="c-dur"><span class="lbl">Durasi</span><?= esc($durasi($r['check_in'], $r['check_out'])) ?></span>
                        </div>
                        <div class="c-st"><span class="chip <?= $chip($r['status']) ?>"><?= esc($r['status']) ?></span></div>
                        <div class="c-note"><?= esc($r['note']) ?></div>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endforeach ?>

        <div class="empty" id="kosong" style="display:none"><div class="big">🔎</div>Tidak ada data yang cocok.</div>
    <?php else: ?>
        <div class="empty"><div class="big">🗓</div>Belum ada data absensi.</div>
    <?php endif ?>
</div>

<script>
(function () {
    var input  = document.getElementById('cari');
    var hitung = document.getElementById('hitung');
    var pills  = document.querySelectorAll('.pill');
    var status = 'semua';
    if (!input) return;

    function terapkan() {
        var q = input.value.trim().toLowerCase();
        var tampil = 0;
        document.querySelectorAll('.att-row').forEach(function (el) {
            var ok = el.getAttribute('data-cari').indexOf(q) !== -1 &&
                     (status === 'semua' || el.getAttribute('data-status') === status);
            el.style.display = ok ? '' : 'none';
            if (ok) tampil++;
        });
        document.querySelectorAll('.day-group').forEach(function (g) {
            var ada = false;
            g.querySelectorAll('.att-row').forEach(function (el) { if (el.style.display !== 'none') ada = true; });
            g.style.display = ada ? '' : 'none';
        });
        if (hitung) hitung.textContent = tampil + ' data';
        var kosong = document.getElementById('kosong');
        if (kosong) kosong.style.display = tampil ? 'none' : '';
    }

    input.addEventListener('input', terapkan);
    pills.forEach(function (p) {
        p.addEventListener('click', function () {
            pills.forEach(function (x) { x.classList.remove('active'); });
            p.classList.add('active');
            status = p.getAttribute('data-filter');
            terapkan();
        });
    });
})();
</script>
<?= $this->endSection() ?>