<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$isMentor = session('role') === 'pembimbing';
$isSiswa  = session('role') === 'siswa';
$showUser = ! $isSiswa;

$label = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
$chip  = ['pending' => 'chip-mid', 'approved' => 'chip-ok', 'rejected' => 'chip-low'];
$bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

$aktif = service('request')->getGet('status');
$aktif = in_array($aktif, ['pending', 'approved', 'rejected'], true) ? $aktif : '';

$sum = ['pending' => 0, 'approved' => 0, 'rejected' => 0];
foreach ($rows as $x) { if (isset($sum[$x['status']])) $sum[$x['status']]++; }
$total = count($rows);
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Jurnal Kegiatan</h4>
        <small><?= $isMentor ? 'Tinjau dan setujui jurnal siswa bimbingan' : 'Catatan kegiatan harianmu selama PKL' ?></small>
    </div>
    <?php if (! $isMentor): ?>
        <?php if ($isSiswa): ?><a class="btn btn-primary" href="<?= site_url('journals/new') ?>">+ Tambah jurnal</a><?php endif ?>
    <?php endif ?>
</div>

<?php if ($aktif === ''): ?>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="stat-card">
            <div class="stat-icon i-brand">📒</div>
            <div><div class="stat-label">Total jurnal</div><div class="stat-num"><?= $total ?></div></div>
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
<?php endif ?>

<div class="card jr-toolbar-card mb-3">
    <div class="toolbar border-0">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="<?= $showUser ? 'Cari nama siswa atau isi kegiatan...' : 'Cari isi kegiatan atau tanggal...' ?>">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if ($isMentor): ?>
                <a class="pill <?= $aktif === '' ? 'active' : '' ?>" href="<?= site_url('journals') ?>">Semua</a>
                <a class="pill <?= $aktif === 'pending' ? 'active' : '' ?>" href="<?= site_url('journals?status=pending') ?>">Menunggu</a>
                <a class="pill <?= $aktif === 'approved' ? 'active' : '' ?>" href="<?= site_url('journals?status=approved') ?>">Disetujui</a>
                <a class="pill <?= $aktif === 'rejected' ? 'active' : '' ?>" href="<?= site_url('journals?status=rejected') ?>">Ditolak</a>
            <?php else: ?>
                <button type="button" class="pill active" data-filter="semua">Semua</button>
                <button type="button" class="pill" data-filter="pending">Menunggu</button>
                <button type="button" class="pill" data-filter="approved">Disetujui</button>
                <button type="button" class="pill" data-filter="rejected">Ditolak</button>
            <?php endif ?>
            <span class="chip chip-brand" id="hitung"><?= $total ?> jurnal</span>
        </div>
    </div>
</div>

<?php foreach ($rows as $r): $t = strtotime($r['date']); ?>
    <div class="jr-card jr-<?= esc($r['status'], 'attr') ?> cari-item"
         data-status="<?= esc($r['status'], 'attr') ?>"
         data-cari="<?= esc(mb_strtolower($r['date'] . ' ' . ($r['name'] ?? '') . ' ' . $r['activity'] . ' ' . ($r['mentor_note'] ?? '')), 'attr') ?>">

        <div class="jr-date">
            <b><?= date('j', $t) ?></b>
            <span><?= $bulan[(int) date('n', $t)] ?></span>
            <small><?= date('Y', $t) ?></small>
        </div>

        <div class="jr-body">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <?php if ($showUser): ?>
                        <div class="row-user">
                            <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                                <small class="text-muted"><?= esc($r['date']) ?></small>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="fw-semibold"><?= esc($r['date']) ?></div>
                    <?php endif ?>
                </div>
                <span class="chip <?= $chip[$r['status']] ?? 'chip-muted' ?> flex-shrink-0"><?= esc($label[$r['status']] ?? $r['status']) ?></span>
            </div>

            <p class="jr-text"><?= nl2br(esc($r['activity'])) ?></p>

            <?php if ($r['evidence']): ?>
                <?php $ext = strtolower(pathinfo($r['evidence'], PATHINFO_EXTENSION)); ?>
                <a class="jr-file" href="<?= base_url('uploads/journals/' . $r['evidence']) ?>" target="_blank" rel="noopener">
                    <?= $ext === 'pdf' ? '📄' : '🖼' ?> Lihat bukti kegiatan
                </a>
            <?php endif ?>

            <?php if ($r['mentor_note']): ?>
                <div class="jr-note"><b>Catatan pembimbing:</b> <?= esc($r['mentor_note']) ?></div>
            <?php endif ?>

            <?php if ($isMentor): ?>
                <form method="post" action="<?= site_url('journals/review/' . $r['id']) ?>" class="jr-review">
                    <?= csrf_field() ?>
                    <input name="mentor_note" class="form-control" placeholder="Catatan (opsional)" value="<?= esc($r['mentor_note']) ?>">
                    <button name="action" value="approve" class="btn btn-success">Setujui</button>
                    <button name="action" value="reject" class="btn btn-outline-danger">Tolak</button>
                </form>
            <?php elseif ($isSiswa && $r['status'] === 'pending'): ?>
                <form method="post" action="<?= site_url('journals/delete/' . $r['id']) ?>" class="mt-3" onsubmit="return confirm('Hapus jurnal ini?')">
                    <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            <?php endif ?>
        </div>
    </div>
<?php endforeach ?>

<?php if (! $rows): ?>
    <div class="card"><div class="empty"><div class="big">📒</div>Belum ada jurnal.</div></div>
<?php else: ?>
    <div class="card" id="kosong" style="display:none"><div class="empty"><div class="big">🔎</div>Tidak ada jurnal yang cocok.</div></div>
<?php endif ?>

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
        document.querySelectorAll('.cari-item').forEach(function (el) {
            var ok = el.getAttribute('data-cari').indexOf(q) !== -1 &&
                     (status === 'semua' || el.getAttribute('data-status') === status);
            el.style.display = ok ? '' : 'none';
            if (ok) tampil++;
        });
        if (hitung) hitung.textContent = tampil + ' jurnal';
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