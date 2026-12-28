<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
/** Daftar semua siswa. Variabel: $rows (ada mentor_name, company_name; bisa null), $belum (true = hanya yang belum lengkap). */
$bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl   = static function (string $d) use ($bulan) {
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
};
$total = count($rows);
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Siswa</h4>
        <small><?= $belum ? 'Siswa yang belum punya pembimbing atau tempat PKL' : 'Kelola semua siswa, pembimbing, dan tempat PKL-nya' ?></small>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/students/new') ?>">+ Tambah siswa</a>
</div>

<div class="card ad-card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama, NIS, tempat PKL, atau pembimbing...">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a class="pill <?= $belum ? '' : 'active' ?>" href="<?= site_url('admin/students') ?>">Semua</a>
            <a class="pill <?= $belum ? 'active' : '' ?>" href="<?= site_url('admin/students?belum=1') ?>">Belum lengkap</a>
            <span class="chip chip-brand" id="hitung"><?= $total ?> siswa</span>
        </div>
    </div>

    <?php if ($rows): ?>
        <div class="tb-head cols-as">
            <div>Siswa</div><div>NIS / Kelas</div><div>Tempat PKL</div><div>Pembimbing</div><div>Periode</div><div></div>
        </div>

        <?php foreach ($rows as $r): $lengkap = $r['company_name'] !== null && $r['mentor_name'] !== null; ?>
            <div class="tb-row cols-as cari-item <?= $lengkap ? '' : 'tb-warn' ?>"
                 data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['email'] . ' ' . $r['nis'] . ' ' . $r['kelas'] . ' ' . $r['jurusan'] . ' ' . ($r['company_name'] ?? '') . ' ' . ($r['mentor_name'] ?? '')), 'attr') ?>">

                <div class="c-main">
                    <div class="row-user">
                        <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                            <small class="text-muted d-block text-truncate"><?= esc($r['email']) ?></small>
                        </div>
                    </div>
                </div>

                <div class="c-body">
                    <div class="c-id">
                        <div class="fw-semibold"><?= esc($r['nis']) ?></div>
                        <span class="chip chip-brand"><?= esc($r['kelas']) ?> <?= esc($r['jurusan']) ?></span>
                    </div>
                    <div class="c-co"><span class="lbl">Tempat PKL</span><?= $r['company_name'] !== null ? esc($r['company_name']) : '<span class="chip chip-mid">Belum ada</span>' ?></div>
                    <div class="c-co"><span class="lbl">Pembimbing</span><?= $r['mentor_name'] !== null ? esc($r['mentor_name']) : '<span class="chip chip-mid">Belum ada</span>' ?></div>
                    <div class="c-per small text-muted"><?= esc($tgl($r['start_date'])) ?> &rarr; <?= esc($tgl($r['end_date'])) ?></div>
                </div>

                <div class="c-act">
                    <a class="btn btn-sm btn-soft" href="<?= site_url('admin/students/edit/' . $r['id']) ?>">Edit</a>
                    <form class="d-inline" method="post" action="<?= site_url('admin/students/delete/' . $r['id']) ?>"
                          onsubmit="return confirm('Hapus siswa ini beserta absensi, jurnal, izin, dan nilainya?')">
                        <?= csrf_field() ?><button class="btn btn-sm btn-soft-danger">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach ?>

        <div class="empty" id="kosong" style="display:none"><div class="big">🔎</div>Tidak ada siswa yang cocok.</div>
    <?php else: ?>
        <div class="empty"><div class="big">🎓</div>Tidak ada data.</div>
    <?php endif ?>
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
            if (cocok) tampil++;
        });
        if (hitung) hitung.textContent = tampil + ' siswa';
        var kosong = document.getElementById('kosong');
        if (kosong) kosong.style.display = tampil ? 'none' : '';
    });
})();
</script>
<?= $this->endSection() ?>