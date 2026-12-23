<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
/**
 * Profil sendiri (semua role).
 * Variabel: $user (id, name, email, role), $student (siswa saja, selain itu null), $mentorName (siswa saja, bisa null).
 * Form: profile/update (ubah nama), profile/password (ganti password: current_password, new_password, confirm_password).
 */
$roleLabel = ['pembimbing' => 'Pembimbing', 'admin' => 'Admin', 'siswa' => 'Siswa'][$user['role']] ?? 'Siswa';
?>
<h4 class="mb-3">Profil Saya</h4>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card card-body h-100">
            <h6 class="mb-3">Data akun</h6>
            <form method="post" action="<?= site_url('profile/update') ?>">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $user['name'], false)) ?>" required minlength="3" maxlength="100"></div>
                <div class="mb-3"><label class="form-label">Email</label>
                    <input type="text" class="form-control" value="<?= esc($user['email']) ?>" disabled>
                    <div class="form-text">Email hanya bisa diubah oleh admin.</div></div>
                <div class="mb-3"><label class="form-label">Peran</label>
                    <div><span class="badge text-bg-secondary"><?= esc($roleLabel) ?></span></div></div>

                <?php if ($student): ?>
                    <hr>
                    <dl class="row mb-3">
                        <dt class="col-5">NIS</dt><dd class="col-7"><?= esc($student['nis']) ?></dd>
                        <dt class="col-5">Kelas</dt><dd class="col-7"><?= esc($student['kelas']) ?> <?= esc($student['jurusan']) ?></dd>
                        <dt class="col-5">Tempat PKL</dt><dd class="col-7"><?= $student['company_name'] !== null ? esc($student['company_name']) : '<span class="text-muted">Belum ada</span>' ?></dd>
                        <dt class="col-5">Pembimbing</dt><dd class="col-7"><?= $mentorName !== null ? esc($mentorName) : '<span class="text-muted">Belum ada</span>' ?></dd>
                        <dt class="col-5">Periode</dt><dd class="col-7"><?= esc($student['start_date']) ?> s/d <?= esc($student['end_date']) ?></dd>
                    </dl>
                <?php endif ?>

                <button class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card card-body h-100">
            <h6 class="mb-3">Ganti password</h6>
            <form method="post" action="<?= site_url('profile/password') ?>" autocomplete="off">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Password lama</label>
                    <input type="password" name="current_password" class="form-control" autocomplete="current-password" required></div>
                <div class="mb-3"><label class="form-label">Password baru</label>
                    <input type="password" name="new_password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required>
                    <div class="form-text">Minimal 8 karakter.</div></div>
                <div class="mb-3"><label class="form-label">Ulangi password baru</label>
                    <input type="password" name="confirm_password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required></div>
                <button class="btn btn-primary">Ganti password</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
