<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
/**
 * Dashboard admin.
 * Variabel: $stat (array angka ringkasan), $mentors (daftar pembimbing + jumlah siswa),
 *           $unassigned (siswa belum lengkap), $chart (data grafik).
 */
$jam   = (int) date('G');
$salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
?>

<div class="banner mb-4">
    <div>
        <h4><?= $salam ?>, <?= esc(session('name')) ?> 👋</h4>
        <p>Ringkasan seluruh kegiatan PKL di sekolah.</p>
    </div>
    <span class="chip">Admin</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a class="stat-card" href="<?= site_url('admin/students') ?>">
            <div class="stat-icon i-brand">🎓</div>
            <div><div class="stat-label">Siswa</div><div class="stat-num"><?= (int) $stat['siswa'] ?></div></div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a class="stat-card" href="<?= site_url('admin/users?role=pembimbing') ?>">
            <div class="stat-icon i-info">👨‍🏫</div>
            <div><div class="stat-label">Pembimbing</div><div class="stat-num"><?= (int) $stat['pembimbing'] ?></div></div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a class="stat-card" href="<?= site_url('companies') ?>">
            <div class="stat-icon i-mid">🏢</div>
            <div><div class="stat-label">Tempat PKL</div><div class="stat-num"><?= (int) $stat['perusahaan'] ?></div></div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon i-ok">✅</div>
            <div><div class="stat-label">Hadir hari ini</div><div class="stat-num"><?= (int) $stat['hadir_hari_ini'] ?></div></div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon i-mid">📒</div>
            <div><div class="stat-label">Jurnal menunggu</div><div class="stat-num"><?= (int) $stat['jurnal_pending'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon i-info">📨</div>
            <div><div class="stat-label">Izin menunggu</div><div class="stat-num"><?= (int) $stat['izin_pending'] ?></div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <a class="stat-card <?= (int) $stat['tanpa_pembimbing'] > 0 ? 'stat-warn' : '' ?>" href="<?= site_url('admin/students?belum=1') ?>">
            <div class="stat-icon i-low">⚠️</div>
            <div><div class="stat-label">Tanpa pembimbing</div><div class="stat-num"><?= (int) $stat['tanpa_pembimbing'] ?></div></div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a class="stat-card <?= (int) $stat['tanpa_tempat'] > 0 ? 'stat-warn' : '' ?>" href="<?= site_url('admin/students?belum=1') ?>">
            <div class="stat-icon i-low">📍</div>
            <div><div class="stat-label">Tanpa tempat PKL</div><div class="stat-num"><?= (int) $stat['tanpa_tempat'] ?></div></div>
        </a>
    </div>
</div>

<?= view('dashboard/_charts', ['chart' => $chart]) ?>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Pembimbing dan jumlah siswa</span>
                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/users?role=pembimbing') ?>">Kelola</a>
            </div>
            <div class="table-responsive"><table class="table mb-0 align-middle">
                <thead><tr><th>Pembimbing</th><th class="text-end">Siswa</th></tr></thead>
                <tbody>
                <?php foreach ($mentors as $m): ?>
                    <tr>
                        <td>
                            <div class="row-user">
                                <div class="avatar"><?= esc(strtoupper(mb_substr($m['name'], 0, 1))) ?></div>
                                <div class="min-w-0">
                                    <div class="fw-semibold text-truncate"><?= esc($m['name']) ?></div>
                                    <small class="text-muted d-block text-truncate"><?= esc($m['email']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="text-end"><span class="chip chip-brand"><?= (int) $m['jumlah_siswa'] ?> siswa</span></td>
                    </tr>
                <?php endforeach ?>
                <?php if (! $mentors): ?>
                    <tr><td colspan="2"><div class="empty"><div class="big">👨‍🏫</div>Belum ada pembimbing.</div></td></tr>
                <?php endif ?>
                </tbody>
            </table></div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Siswa yang belum lengkap <small class="text-muted fw-normal">(maks. 10)</small></span>
                <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/students?belum=1') ?>">Lihat semua</a>
            </div>
            <div class="table-responsive"><table class="table mb-0 align-middle">
                <thead><tr><th>Siswa</th><th>Belum ada</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($unassigned as $r): ?>
                    <tr>
                        <td>
                            <div class="row-user">
                                <div class="avatar"><?= esc(strtoupper(mb_substr($r['name'], 0, 1))) ?></div>
                                <span class="fw-semibold text-truncate"><?= esc($r['name']) ?></span>
                            </div>
                        </td>
                        <td>
                            <?php if (empty($r['mentor_id'])): ?><span class="chip chip-mid">Pembimbing</span><?php endif ?>
                            <?php if (empty($r['company_id'])): ?><span class="chip chip-mid">Tempat PKL</span><?php endif ?>
                        </td>
                        <td class="text-end"><a class="btn btn-sm btn-soft" href="<?= site_url('admin/students/edit/' . $r['id']) ?>">Atur</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if (! $unassigned): ?>
                    <tr><td colspan="3"><div class="empty"><div class="big">🎉</div>Semua siswa sudah lengkap.</div></td></tr>
                <?php endif ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>