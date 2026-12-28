<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$terkunci = 0;
foreach ($rows as $x) { if ($x['latitude'] !== null) $terkunci++; }
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Tempat PKL</h4>
        <small><?= count($rows) ?> tempat &middot; <?= $terkunci ?> lokasi terkunci</small>
    </div>
    <a class="btn btn-primary" href="<?= site_url('companies/new') ?>">+ Tambah</a>
</div>

<div class="card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama, alamat, atau pembimbing lapangan...">
        </div>
        <span class="chip chip-brand" id="hitung"><?= count($rows) ?> data</span>
    </div>

    <!-- Tabel (PC) -->
    <div class="table-responsive d-none d-md-block">
        <table class="table align-middle mb-0">
            <thead><tr><th>Perusahaan</th><th>Telepon</th><th>Pembimbing lapangan</th><th>Lokasi</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr class="cari-item" data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['address'] . ' ' . $r['phone'] . ' ' . $r['pic']), 'attr') ?>">
                    <td>
                        <div class="row-user">
                            <div class="avatar avatar-co">🏢</div>
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                                <small class="text-muted d-block text-truncate" style="max-width:280px"><?= esc($r['address']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td class="text-nowrap"><?= esc($r['phone']) ?></td>
                    <td><?= esc($r['pic']) ?></td>
                    <td>
                        <?php if ($r['latitude'] !== null): ?>
                            <span class="chip chip-ok">Terkunci</span>
                        <?php else: ?>
                            <span class="chip chip-mid">Belum dikunci</span>
                        <?php endif ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('companies/edit/' . $r['id']) ?>">Edit</a>
                        <a class="btn btn-sm btn-outline-success" href="<?= site_url('companies/location/' . $r['id']) ?>"><?= $r['latitude'] !== null ? 'Lokasi (terkunci)' : 'Kunci lokasi' ?></a>
                        <form class="d-inline" method="post" action="<?= site_url('companies/delete/' . $r['id']) ?>" onsubmit="return confirm('Hapus perusahaan ini?')">
                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows): ?>
                <tr><td colspan="5"><div class="empty"><div class="big">🏢</div>Belum ada data.</div></td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>

    <!-- Kartu (HP) -->
    <div class="d-md-none">
        <?php foreach ($rows as $r): ?>
            <div class="student-item cari-item" data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['address'] . ' ' . $r['phone'] . ' ' . $r['pic']), 'attr') ?>">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="row-user">
                        <div class="avatar avatar-co">🏢</div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($r['name']) ?></div>
                            <div class="small text-muted text-truncate"><?= esc($r['address']) ?></div>
                        </div>
                    </div>
                    <?php if ($r['latitude'] !== null): ?>
                        <span class="chip chip-ok flex-shrink-0">Terkunci</span>
                    <?php else: ?>
                        <span class="chip chip-mid flex-shrink-0">Belum dikunci</span>
                    <?php endif ?>
                </div>
                <div class="small mt-3">
                    <div><span class="text-muted">Telepon:</span> <?= esc($r['phone']) ?></div>
                    <div><span class="text-muted">Pembimbing lapangan:</span> <?= esc($r['pic']) ?></div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a class="btn btn-sm btn-outline-primary flex-fill" href="<?= site_url('companies/edit/' . $r['id']) ?>">Edit</a>
                    <a class="btn btn-sm btn-outline-success flex-fill" href="<?= site_url('companies/location/' . $r['id']) ?>"><?= $r['latitude'] !== null ? 'Lokasi (terkunci)' : 'Kunci lokasi' ?></a>
                    <form class="flex-fill" method="post" action="<?= site_url('companies/delete/' . $r['id']) ?>" onsubmit="return confirm('Hapus perusahaan ini?')">
                        <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger w-100">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach ?>
        <?php if (! $rows): ?>
            <div class="empty"><div class="big">🏢</div>Belum ada data.</div>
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