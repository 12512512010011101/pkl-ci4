<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
/**
 * Form tambah/ubah akun pembimbing atau admin.
 * Variabel: $u (null saat tambah; array users saat ubah).
 */
$edit = $u !== null;
$self = $edit && (int) $u['id'] === (int) session('user_id');
$roleNow = old('role', $u['role'] ?? 'pembimbing', false);
?>

<div class="page-head">
    <div>
        <h4 class="mb-0"><?= $edit ? 'Ubah Akun' : 'Tambah Akun' ?></h4>
        <small><?= $edit ? 'Perbarui data akun pembimbing atau admin' : 'Buat akun baru untuk pembimbing atau admin' ?></small>
    </div>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/users') ?>">&larr; Kembali</a>
</div>

<form method="post" class="card form-card" style="max-width:600px"
      action="<?= $edit ? site_url('admin/users/update/' . $u['id']) : site_url('admin/users') ?>">
    <?= csrf_field() ?>
    <div class="card-body p-3 p-md-4">
        <div class="form-section-title">Data akun</div>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name', $u['name'] ?? '', false)) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email', $u['email'] ?? '', false)) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password" <?= $edit ? '' : 'required' ?>>
                <?php if ($edit): ?><div class="form-text">Kosongkan jika tidak ingin mengganti password.</div><?php endif ?>
            </div>
            <div class="col-12">
                <label class="form-label">Peran</label>
                <?php if ($self): ?>
                    <input type="text" class="form-control" value="<?= esc($u['role']) ?>" disabled>
                    <div class="form-text">Peran akunmu sendiri tidak bisa diubah.</div>
                <?php else: ?>
                    <select name="role" class="form-select" required>
                        <option value="pembimbing" <?= $roleNow === 'pembimbing' ? 'selected' : '' ?>>Pembimbing</option>
                        <option value="admin" <?= $roleNow === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                <?php endif ?>
            </div>
        </div>
    </div>

    <div class="card-footer bg-white border-0 pt-0 pb-3 pb-md-4 px-3 px-md-4">
        <div class="form-actions">
            <button class="btn btn-primary px-4">Simpan</button>
            <a class="btn btn-light border" href="<?= site_url('admin/users') ?>">Batal</a>
        </div>
    </div>
</form>
<?= $this->endSection() ?>