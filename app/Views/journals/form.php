<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Tambah Jurnal Harian</h4>
        <small>Catat kegiatan PKL kamu hari ini</small>
    </div>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('journals') ?>">&larr; Kembali</a>
</div>

<form method="post" action="<?= site_url('journals') ?>" enctype="multipart/form-data" class="card form-card">
    <?= csrf_field() ?>
    <div class="card-body p-3 p-md-4">

        <div class="form-section-title">Kegiatan</div>
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= esc(old('date', date('Y-m-d'), false)) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Kegiatan hari ini</label>
                <textarea name="activity" rows="6" class="form-control" required><?= esc(old('activity', null, false)) ?></textarea>
                <div class="form-text">Ceritakan apa yang kamu kerjakan, minimal 10 karakter.</div>
            </div>
        </div>

        <div class="form-section-title">Bukti</div>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Bukti kegiatan (jpg/png/pdf, maks 2 MB)</label>
                <input type="file" name="evidence" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                <div class="form-text">Opsional. Bisa berupa foto kegiatan atau dokumen pendukung.</div>
            </div>
        </div>
    </div>

    <div class="card-footer bg-white border-0 pt-0 pb-3 pb-md-4 px-3 px-md-4">
        <div class="form-actions">
            <button class="btn btn-primary px-4">Simpan</button>
            <a class="btn btn-light border" href="<?= site_url('journals') ?>">Batal</a>
        </div>
    </div>
</form>

<?= $this->endSection() ?>