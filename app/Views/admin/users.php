<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
/** Daftar akun. Variabel: $rows (id, name, email, role, created_at, student_id), $role (filter aktif: '', siswa, pembimbing, admin). */
$tabs = ['' => 'Semua', 'pembimbing' => 'Pembimbing', 'siswa' => 'Siswa', 'admin' => 'Admin'];
$chip = ['admin' => 'chip-low', 'pembimbing' => 'chip-brand', 'siswa' => 'chip-muted'];
$total = count($rows);
?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Akun</h4>
        <small>Kelola akun pembimbing, admin, dan siswa</small>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/users/new') ?>">+ Tambah pembimbing / admin</a>
</div>

<div class="card ad-card">
    <div class="toolbar">
        <div class="search-box">
            <input type="search" id="cari" class="form-control" placeholder="Cari nama atau email...">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php foreach ($tabs as $key => $label): ?>
                <a class="pill <?= $role === $key ? 'active' : '' ?>"
                   href="<?= site_url('admin/users' . ($key !== '' ? '?role=' . $key : '')) ?>"><?= $label ?></a>
            <?php endforeach ?>
            <span class="chip chip-brand" id="hitung"><?= $total ?> akun</span>
        </div>
    </div>

    <?php if ($rows): ?>
        <div class="tb-head cols-us">
            <div>Nama</div><div>Email</div><div>Peran</div><div></div>
        </div>

        <?php foreach ($rows as $r): $self = (int) $r['id'] === (int) session('user_id'); ?>
            <div class="tb-row cols-us cari-item" data-cari="<?= esc(mb_strtolower($r['name'] . ' ' . $r['email'] . ' ' . $r['role']), 'attr') ?>">
                <div class="c-main">
                    <div class="row-user">
                        <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($r['name']) ?><?= $self ? ' <small class="text-muted fw-normal">(kamu)</small>' : '' ?></div>
                        </div>
                    </div>
                </div>

                <div class="c-body">
                    <div class="c-email text-truncate"><?= esc($r['email']) ?></div>
                </div>

                <div class="c-st"><span class="chip <?= $chip[$r['role']] ?? 'chip-muted' ?> text-capitalize"><?= esc($r['role']) ?></span></div>

                <div class="c-act">
                    <?php if ($r['role'] === 'siswa'): ?>
                        <?php if ($r['student_id']): ?>
                            <a class="btn btn-sm btn-soft" href="<?= site_url('admin/students/edit/' . $r['student_id']) ?>">Edit di halaman Siswa</a>
                        <?php endif ?>
                    <?php else: ?>
                        <a class="btn btn-sm btn-soft" href="<?= site_url('admin/users/edit/' . $r['id']) ?>">Edit</a>
                        <?php if (! $self): ?>
                            <form class="d-inline" method="post" action="<?= site_url('admin/users/delete/' . $r['id']) ?>"
                                  onsubmit="return confirm('Hapus akun ini? Siswa bimbingannya tidak ikut terhapus, tapi jadi belum punya pembimbing.')">
                                <?= csrf_field() ?><button class="btn btn-sm btn-soft-danger">Hapus</button>
                            </form>
                        <?php endif ?>
                    <?php endif ?>
                </div>
            </div>
        <?php endforeach ?>

        <div class="empty" id="kosong" style="display:none"><div class="big">🔎</div>Tidak ada akun yang cocok.</div>
    <?php else: ?>
        <div class="empty"><div class="big">🔑</div>Belum ada akun.</div>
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
        if (hitung) hitung.textContent = tampil + ' akun';
        var kosong = document.getElementById('kosong');
        if (kosong) kosong.style.display = tampil ? 'none' : '';
    });
})();
</script>
<?= $this->endSection() ?>