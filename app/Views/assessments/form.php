<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $p = max(0, min(100, (int) \App\Models\StudentModel::progress($s))); ?>

<div class="page-head">
    <div>
        <h4 class="mb-0">Penilaian: <?= esc($s['name']) ?></h4>
        <small>Nilai 0-100. Nilai akhir = rata-rata keempat aspek.</small>
    </div>
    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('assessments') ?>">&larr; Kembali</a>
</div>

<div class="row g-3">
    <!-- Ringkasan siswa + nilai akhir langsung -->
    <div class="col-lg-4 order-lg-2">
        <div class="card mb-3"><div class="card-body">
            <div class="row-user mb-3">
                <div class="avatar avatar-lg"><?= esc(strtoupper(mb_substr($s['name'], 0, 1))) ?></div>
                <div class="min-w-0">
                    <div class="fw-semibold text-truncate"><?= esc($s['name']) ?></div>
                    <span class="chip chip-brand"><?= esc($s['kelas']) ?> &middot; <?= esc($s['jurusan']) ?></span>
                </div>
            </div>
            <div class="small mb-3"><span class="text-muted">Tempat PKL:</span> <b><?= esc($s['company_name'] ?? '-') ?></b></div>

            <div class="d-flex justify-content-between small mb-1"><span>Progres PKL</span><b><?= $p ?>%</b></div>
            <div class="pbar mb-3"><span class="<?= $p >= 70 ? 'ok' : ($p >= 40 ? 'mid' : 'low') ?>" style="width: <?= $p ?>%"></span></div>

            <div class="d-flex flex-wrap gap-2">
                <span class="chip chip-ok">Hadir <?= esc($s['hadir']) ?></span>
                <span class="chip chip-info">Izin <?= esc($s['izin']) ?></span>
                <span class="chip chip-mid">Sakit <?= esc($s['sakit']) ?></span>
                <span class="chip chip-brand">Jurnal <?= esc($s['jurnal_ok']) ?>/<?= esc($s['jurnal_all']) ?></span>
            </div>
        </div></div>

        <div class="card score-live"><div class="card-body text-center">
            <div class="stat-label">Nilai akhir (rata-rata)</div>
            <div class="score-big" id="nilai-akhir">-</div>
            <div class="pbar mt-2"><span id="nilai-bar" style="width: 0%"></span></div>
            <small class="text-muted d-block mt-2">Terhitung otomatis saat kamu mengisi nilai.</small>
        </div></div>
    </div>

    <!-- Form penilaian -->
    <div class="col-lg-8 order-lg-1">
        <form method="post" action="<?= site_url('assessments/' . $s['id']) ?>" class="card form-card">
            <?= csrf_field() ?>
            <div class="card-body p-3 p-md-4">
                <div class="form-section-title">Aspek penilaian</div>
                <div class="row g-3 mb-4">
                    <?php foreach (['disiplin' => ['Disiplin', '⏰'], 'keterampilan' => ['Keterampilan', '🛠'], 'sikap' => ['Sikap kerja', '🤝'], 'laporan' => ['Laporan', '📑']] as $f => [$label, $ico]): ?>
                        <div class="col-6">
                            <label class="form-label"><?= $ico ?> <?= $label ?></label>
                            <input type="number" min="0" max="100" name="<?= $f ?>" class="form-control form-control-lg" value="<?= esc(old($f, $a[$f] ?? '', false)) ?>" required>
                        </div>
                    <?php endforeach ?>
                </div>

                <div class="form-section-title">Catatan</div>
                <textarea name="note" rows="4" class="form-control" placeholder="Catatan untuk siswa (opsional)"><?= esc(old('note', $a['note'] ?? '', false)) ?></textarea>
            </div>

            <div class="card-footer bg-white border-0 pt-0 pb-3 pb-md-4 px-3 px-md-4">
                <div class="form-actions">
                    <button class="btn btn-primary px-4">Simpan</button>
                    <a class="btn btn-light border" href="<?= site_url('assessments') ?>">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var names = ['disiplin', 'keterampilan', 'sikap', 'laporan'];
    var out = document.getElementById('nilai-akhir');
    var bar = document.getElementById('nilai-bar');

    function hitung() {
        var sum = 0, n = 0;
        names.forEach(function (nm) {
            var el = document.querySelector('input[name="' + nm + '"]');
            if (el && el.value !== '' && !isNaN(el.value)) { sum += parseFloat(el.value); n++; }
        });
        if (n < names.length) {
            out.textContent = '-'; out.className = 'score-big';
            bar.style.width = '0%'; bar.className = '';
            return;
        }
        var avg = Math.round(sum / names.length * 100) / 100;
        var tone = avg >= 80 ? 'ok' : (avg >= 60 ? 'mid' : 'low');
        out.textContent = avg.toFixed(2);
        out.className = 'score-big text-' + tone;
        bar.className = tone;
        bar.style.width = Math.max(0, Math.min(100, avg)) + '%';
    }

    names.forEach(function (nm) {
        var el = document.querySelector('input[name="' + nm + '"]');
        if (el) el.addEventListener('input', hitung);
    });
    hitung();
})();
</script>
<?= $this->endSection() ?>