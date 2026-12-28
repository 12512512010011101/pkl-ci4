<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$total = count($rows);
$sudah = 0; $jumlah = 0.0;
foreach ($rows as $x) {
    if ($x['nilai'] !== null) { $sudah++; $jumlah += (float) $x['nilai']; }
}
$belum = $total - $sudah;
$rata  = $sudah ? round($jumlah / $sudah, 2) : null;
$tone  = static fn ($n) => $n >= 80 ? 'ok' : ($n >= 60 ? 'mid' : 'low');
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Penilaian Siswa</h4>
        <small>Beri dan perbarui nilai akhir siswa bimbingan</small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-brand">👥</div>
        <div><div class="stat-label">Total siswa</div><div class="stat-num"><?= $total ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-ok">✅</div>
        <div><div class="stat-label">Sudah dinilai</div><div class="stat-num"><?= $sudah ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-mid">⏳</div>
        <div><div class="stat-label">Belum dinilai</div><div class="stat-num"><?= $belum ?></div></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="stat-card">
        <div class="stat-icon i-info">🏆</div>
        <div><div class="stat-label">Rata-rata nilai</div><div class="stat-num"><?= $rata !== null ? esc($rata) : '-' ?></div></div>
    </div></div>
</div>

<div class="card as-card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama, kelas, atau tempat PKL...">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="pill active" data-filter="semua">Semua</button>
            <button type="button" class="pill" data-filter="belum">Belum dinilai</button>
            <button type="button" class="pill" data-filter="sudah">Sudah dinilai</button>
            <span class="chip chip-brand" id="hitung"><?= $total ?> siswa</span>
        </div>
    </div>

    <?php if ($rows): ?>
        <div class="as-head as-cols">
            <div>Siswa</div><div>Tempat PKL</div><div>Nilai akhir</div><div></div>
        </div>

        <?php foreach ($rows as $r):
            $ada = $r['nilai'] !== null;
            $n   = $ada ? max(0, min(100, (float) $r['nilai'])) : 0;
        ?>
            <div class="as-row as-cols"
                 data-status="<?= $ada ? 'sudah' : 'belum' ?>"
                 data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . ($r['kelas'] ?? '') . ' ' . ($r['jurusan'] ?? '') . ' ' . ($r['company_name'] ?? '')), 'attr') ?>">
                <div class="c-user">
                    <div class="row-user">
                        <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                            <small class="text-muted"><?= esc($r['kelas']) ?> <?= esc($r['jurusan']) ?></small>
                        </div>
                    </div>
                </div>
                <div class="c-co"><span class="lbl">Tempat PKL</span><?= esc($r['company_name'] ?? '-') ?></div>
                <div class="c-score">
                    <?php if ($ada): ?>
                        <div class="d-flex align-items-center gap-2">
                            <span class="score score-<?= $tone($n) ?>"><?= esc($r['nilai']) ?></span>
                            <div class="pbar flex-fill"><span class="<?= $tone($n) ?>" style="width: <?= $n ?>%"></span></div>
                        </div>
                    <?php else: ?>
                        <span class="chip chip-muted">Belum dinilai</span>
                    <?php endif ?>
                </div>
                <div class="c-act">
                    <a class="btn btn-sm <?= $ada ? 'btn-outline-primary' : 'btn-primary' ?>" href="<?= site_url('assessments/' . $r['id']) ?>"><?= $ada ? 'Ubah nilai' : 'Beri nilai' ?></a>
                </div>
            </div>
        <?php endforeach ?>

        <div class="empty" id="kosong" style="display:none"><div class="big">🔎</div>Tidak ada siswa yang cocok.</div>
    <?php else: ?>
        <div class="empty"><div class="big">🎓</div>Belum ada siswa.</div>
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
        document.querySelectorAll('.as-row').forEach(function (el) {
            var ok = el.getAttribute('data-cari').indexOf(q) !== -1 &&
                     (status === 'semua' || el.getAttribute('data-status') === status);
            el.style.display = ok ? '' : 'none';
            if (ok) tampil++;
        });
        if (hitung) hitung.textContent = tampil + ' siswa';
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