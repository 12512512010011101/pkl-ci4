<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$isMentor = session('role') === 'pembimbing';
$isSiswa  = session('role') === 'siswa';
$showUser = ! $isSiswa;

$label = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
$chip  = ['pending' => 'chip-mid', 'approved' => 'chip-ok', 'rejected' => 'chip-low'];
$hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

$sum = ['pending' => 0, 'approved' => 0, 'rejected' => 0];
foreach ($rows as $x) { if (isset($sum[$x['status']])) $sum[$x['status']]++; }
$total = count($rows);
$cols  = $showUser ? 'lv-cols-mentor' : 'lv-cols-siswa';
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Pengajuan Izin</h4>
        <small><?= $isMentor ? 'Tinjau pengajuan izin dan sakit siswa bimbingan' : 'Ajukan izin atau sakit, lalu pantau statusnya' ?></small>
    </div>
</div>

<?php if ($isSiswa): ?>
<form method="post" action="<?= site_url('leaves') ?>" class="card lv-form mb-4">
    <?= csrf_field() ?>
    <div class="card-body p-3 p-md-4">
        <div class="form-section-title">Ajukan izin / sakit</div>
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="<?= esc(old('date', date('Y-m-d'), false)) ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Jenis</label>
                <select name="type" class="form-select"><option value="izin">Izin</option><option value="sakit">Sakit</option></select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Alasan</label>
                <input name="reason" class="form-control" placeholder="Alasan" value="<?= esc(old('reason', null, false)) ?>" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Ajukan</button>
            </div>
        </div>
        <div class="form-text mt-2">Alasan minimal 5 karakter. Pengajuan yang disetujui otomatis tercatat di absensi.</div>
    </div>
</form>
<?php endif ?>

<?php if ($isMentor): ?>
    <div class="lv-tip mb-3">💡 Pengajuan yang kamu <b>setujui</b> otomatis tercatat di absensi siswa pada tanggal tersebut.</div>
<?php endif ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-brand">📨</div>
        <div><div class="stat-label">Total pengajuan</div><div class="stat-num"><?= $total ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-mid">⏳</div>
        <div><div class="stat-label">Menunggu</div><div class="stat-num"><?= $sum['pending'] ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-ok">✅</div>
        <div><div class="stat-label">Disetujui</div><div class="stat-num"><?= $sum['approved'] ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-low">❌</div>
        <div><div class="stat-label">Ditolak</div><div class="stat-num"><?= $sum['rejected'] ?></div></div>
    </div></div>
</div>

<div class="card lv-card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="<?= $showUser ? 'Cari nama siswa, alasan, atau tanggal...' : 'Cari alasan atau tanggal...' ?>">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="pill active" data-filter="semua">Semua</button>
            <button type="button" class="pill" data-filter="pending">Menunggu</button>
            <button type="button" class="pill" data-filter="approved">Disetujui</button>
            <button type="button" class="pill" data-filter="rejected">Ditolak</button>
            <span class="chip chip-brand" id="hitung"><?= $total ?> data</span>
        </div>
    </div>

    <?php if ($rows): ?>
        <div class="lv-head <?= $cols ?>">
            <div>Tanggal</div>
            <?php if ($showUser): ?><div>Siswa</div><?php endif ?>
            <div>Jenis</div><div>Alasan</div><div>Status</div>
            <?php if ($showUser): ?><div></div><?php endif ?>
        </div>

        <?php foreach ($rows as $r): $t = strtotime($r['date']); $adaAksi = $isMentor && $r['status'] === 'pending'; ?>
            <div class="lv-row <?= $cols ?> lv-<?= esc($r['status'], 'attr') ?>"
                 data-status="<?= esc($r['status'], 'attr') ?>"
                 data-cari="<?= esc(mb_strtolower($r['date'] . ' ' . ($r['name'] ?? '') . ' ' . $r['type'] . ' ' . $r['reason']), 'attr') ?>">

                <div class="c-main">
                    <div class="c-date">
                        <div class="fw-semibold"><?= esc($r['date']) ?></div>
                        <small class="text-muted"><?= $hari[(int) date('w', $t)] ?></small>
                    </div>
                    <?php if ($showUser): ?>
                        <div class="c-user">
                            <div class="row-user">
                                <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                                <span class="fw-semibold text-truncate"><?= esc($r['name']) ?></span>
                            </div>
                        </div>
                    <?php endif ?>
                </div>

                <div class="c-body">
                    <div class="c-type"><span class="chip <?= $r['type'] === 'sakit' ? 'chip-mid' : 'chip-info' ?>"><?= esc($r['type']) ?></span></div>
                    <div class="c-reason"><?= esc($r['reason']) ?></div>
                </div>

                <div class="c-st"><span class="chip <?= $chip[$r['status']] ?? 'chip-muted' ?>"><?= esc($label[$r['status']] ?? $r['status']) ?></span></div>

                <?php if ($showUser): ?>
                    <div class="c-act<?= $adaAksi ? '' : ' no-act' ?>">
                        <?php if ($adaAksi): ?>
                            <form method="post" action="<?= site_url('leaves/review/' . $r['id']) ?>" class="d-inline"><?= csrf_field() ?>
                                <button name="action" value="approve" class="btn btn-sm btn-success">Setujui</button>
                                <button name="action" value="reject" class="btn btn-sm btn-outline-danger">Tolak</button></form>
                        <?php endif ?>
                    </div>
                <?php endif ?>
            </div>
        <?php endforeach ?>

        <div class="empty" id="kosong" style="display:none"><div class="big">🔎</div>Tidak ada data yang cocok.</div>
    <?php else: ?>
        <div class="empty"><div class="big">📨</div>Belum ada pengajuan.</div>
    <?php endif ?>
</div>

<script>
(function () {
    var input  = document.getElementById('cari');
    var hitung = document.getElementById('hitung');
    var pills  = document.querySelectorAll('button.pill');
    var status = 'semua';
    if (!input) return;

    function terapkan() {
        var q = input.value.trim().toLowerCase();
        var tampil = 0;
        document.querySelectorAll('.lv-row').forEach(function (el) {
            var ok = el.getAttribute('data-cari').indexOf(q) !== -1 &&
                     (status === 'semua' || el.getAttribute('data-status') === status);
            el.style.display = ok ? '' : 'none';
            if (ok) tampil++;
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