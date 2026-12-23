<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="page-head">
    <div>
        <h4 class="mb-0"><?= $c ? 'Edit' : 'Tambah' ?> Tempat PKL</h4>
        <small><?= $c ? 'Perbarui data perusahaan' : 'Isi data perusahaan atau instansi tempat siswa PKL' ?></small>
    </div>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('companies') ?>">&larr; Kembali</a>
</div>

<form method="post" action="<?= site_url($c ? 'companies/update/' . $c['id'] : 'companies') ?>" class="card form-card">
    <?= csrf_field() ?>
    <div class="card-body p-3 p-md-4">

        <div class="form-section-title">Data perusahaan</div>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label">Nama perusahaan</label>
                <input name="name" class="form-control" value="<?= esc(old('name', $c['name'] ?? '', false)) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="2"><?= esc(old('address', $c['address'] ?? '', false)) ?></textarea>
            </div>
        </div>

        <div class="form-section-title">Kontak</div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Telepon</label>
                <input name="phone" class="form-control" value="<?= esc(old('phone', $c['phone'] ?? '', false)) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Pembimbing lapangan</label>
                <input name="pic" class="form-control" value="<?= esc(old('pic', $c['pic'] ?? '', false)) ?>">
            </div>
        </div>
    </div>

    <div class="card-footer bg-white border-0 pt-0 pb-3 pb-md-4 px-3 px-md-4">
        <div class="form-actions">
            <button class="btn btn-primary px-4">Simpan</button>
            <a class="btn btn-light border" href="<?= site_url('companies') ?>">Batal</a>
        </div>
        <?php if ($c): ?>
            <div class="form-text mt-2">Titik lokasi absen diatur di halaman <a href="<?= site_url('companies/location/' . $c['id']) ?>">Kunci lokasi</a>.</div>
        <?php endif ?>
    </div>
</form>

<?= $this->endSection() ?>