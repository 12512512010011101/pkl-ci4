<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$today = date('Y-m-d');
$bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl   = static function (string $d) use ($bulan) {
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
};
$status = static fn ($r) => $today < $r['start_date']
    ? ['belum', 'Belum mulai', 'chip-info']
    : ($today > $r['end_date'] ? ['selesai', 'Selesai', 'chip-muted'] : ['berjalan', 'Berjalan', 'chip-ok']);

$cnt = ['belum' => 0, 'berjalan' => 0, 'selesai' => 0];
foreach ($rows as $x) { $cnt[$status($x)[0]]++; }
$total = count($rows);
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Data Siswa</h4>
        <small><?= $total ?> siswa &middot; <?= $cnt['berjalan'] ?> sedang PKL</small>
    </div>
    <a class="btn btn-primary" href="<?= site_url('students/new') ?>">+ Tambah siswa</a>
</div>

<div class="card sd-card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama, NIS, atau tempat PKL...">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="pill active" data-filter="semua">Semua <span class="pill-n"><?= $total ?></span></button>
            <button type="button" class="pill" data-filter="berjalan">Berjalan <span class="pill-n"><?= $cnt['berjalan'] ?></span></button>
            <button type="button" class="pill" data-filter="belum">Belum mulai <span class="pill-n"><?= $cnt['belum'] ?></span></button>
            <button type="button" class="pill" data-filter="selesai">Selesai <span class="pill-n"><?= $cnt['selesai'] ?></span></button>
            <span class="chip chip-brand" id="hitung"><?= $total ?> data</span>
        </div>
    </div>

    <?php if ($rows): ?>
        <div class="sd-head sd-cols">
            <div>Siswa</div><div>NIS / Kelas</div><div>Tempat PKL</div><div>Periode &amp; progres</div><div></div>
        </div>

        <?php foreach ($rows as $r):
            [$stKey, $stLabel, $stClass] = $status($r);
            $p = max(0, min(100, (int) \App\Models\StudentModel::progress($r)));
        ?>
            <div class="sd-row sd-cols"
                 data-status="<?= $stKey ?>"
                 data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['email'] . ' ' . $r['nis'] . ' ' . $r['kelas'] . ' ' . $r['jurusan'] . ' ' . ($r['company_name'] ?? '')), 'attr') ?>">

                <div class="c-user">
                    <div class="row-user">
                        <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                            <small class="text-muted d-block text-truncate"><?= esc($r['email']) ?></small>
                        </div>
                    </div>
                </div>

                <div class="c-id">
                    <div class="fw-semibold"><?= esc($r['nis']) ?></div>
                    <span class="chip chip-brand"><?= esc($r['kelas']) ?> <?= esc($r['jurusan']) ?></span>
                </div>

                <div class="c-co"><span class="lbl">Tempat PKL</span><?= esc($r['company_name'] ?? '-') ?></div>

                <div class="c-period">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <small class="text-muted"><?= esc($tgl($r['start_date'])) ?> &rarr; <?= esc($tgl($r['end_date'])) ?></small>
                        <span class="chip <?= $stClass ?>"><?= $stLabel ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="pbar brand flex-fill"><span style="width: <?= $p ?>%"></span></div>
                        <small class="fw-semibold"><?= $p ?>%</small>
                    </div>
                </div>

                <div class="c-act">
                    <a class="btn btn-sm btn-soft" href="<?= site_url('students/edit/' . $r['id']) ?>">Edit</a>
                    <form class="d-inline" method="post" action="<?= site_url('students/delete/' . $r['id']) ?>" onsubmit="return confirm('Hapus siswa beserta seluruh datanya?')">
                        <?= csrf_field() ?><button class="btn btn-sm btn-soft-danger">Hapus</button>
                    </form>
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
        document.querySelectorAll('.sd-row').forEach(function (el) {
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