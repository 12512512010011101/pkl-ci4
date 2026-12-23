<?php
/**
 * Grafik dashboard (Chart.js). Pasang di view dashboard mana pun dengan satu baris:
 *
 *     <?= view('dashboard/_charts', ['chart' => $chart]) ?>
 *
 * Variabel $chart dikirim Controller ke dashboard siswa, pembimbing, dan admin.
 * Isi: trend, summary, journal, leave; khusus admin juga company.
 * Grafik yang datanya kosong otomatis disembunyikan. Bungkus sesuka hati (kolom/kartu),
 * dan atur warna di bagian CHART_COLORS di bawah.
 */
$chart = $chart ?? [];
$sum   = static fn (?array $a): int => $a ? array_sum($a['values'] ?? []) : 0;
$hasTrend = ! empty($chart['trend']) && (array_sum($chart['trend']['hadir']) + array_sum($chart['trend']['izin']) + array_sum($chart['trend']['sakit'])) > 0;
?>
<div class="row g-3 mb-4" id="charts-row">
    <?php if ($hasTrend): ?>
        <div class="col-12 col-lg-8"><div class="card card-body">
            <h6 class="mb-3">Kehadiran 14 hari terakhir</h6>
            <div style="position:relative;height:260px"><canvas id="chart-trend"></canvas></div>
        </div></div>
    <?php endif ?>
    <?php if ($sum($chart['summary'] ?? null) > 0): ?>
        <div class="col-12 col-md-6 <?= $hasTrend ? 'col-lg-4' : 'col-lg-6' ?>"><div class="card card-body">
            <h6 class="mb-3">Ringkasan kehadiran</h6>
            <div style="position:relative;height:260px"><canvas id="chart-summary"></canvas></div>
        </div></div>
    <?php endif ?>
    <?php if ($sum($chart['journal'] ?? null) > 0): ?>
        <div class="col-12 col-md-6 col-lg-4"><div class="card card-body">
            <h6 class="mb-3">Status jurnal</h6>
            <div style="position:relative;height:220px"><canvas id="chart-journal"></canvas></div>
        </div></div>
    <?php endif ?>
    <?php if ($sum($chart['leave'] ?? null) > 0): ?>
        <div class="col-12 col-md-6 col-lg-4"><div class="card card-body">
            <h6 class="mb-3">Status izin</h6>
            <div style="position:relative;height:220px"><canvas id="chart-leave"></canvas></div>
        </div></div>
    <?php endif ?>
    <?php if (! empty($chart['company']['labels'])): ?>
        <div class="col-12 col-lg-4"><div class="card card-body">
            <h6 class="mb-3">Siswa per tempat PKL</h6>
            <div style="position:relative;height:220px"><canvas id="chart-company"></canvas></div>
        </div></div>
    <?php endif ?>
</div>

<script type="application/json" id="chart-data"><?= json_encode($chart, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') { return; }
    var data = {};
    try { data = JSON.parse(document.getElementById('chart-data').textContent); } catch (e) { return; }

    // CHART_COLORS: ubah di sini agar sesuai tema.
    var COLOR = {
        hadir: '#0F766E', izin: '#F59E0B', sakit: '#6366F1',
        pending: '#F59E0B', approved: '#16A34A', rejected: '#DC2626',
        bar: '#0891B2', grid: 'rgba(100,116,139,.15)'
    };
    Chart.defaults.font.family = 'inherit';
    Chart.defaults.plugins.legend.position = 'bottom';

    function el(id) { return document.getElementById(id); }
    function doughnut(id, labels, values, colors) {
        if (!el(id)) { return; }
        new Chart(el(id), {
            type: 'doughnut',
            data: { labels: labels, datasets: [{ data: values, backgroundColor: colors, borderWidth: 0 }] },
            options: { maintainAspectRatio: false, cutout: '62%' }
        });
    }

    if (el('chart-trend') && data.trend) {
        new Chart(el('chart-trend'), {
            type: 'bar',
            data: {
                labels: data.trend.labels,
                datasets: [
                    { label: 'Hadir', data: data.trend.hadir, backgroundColor: COLOR.hadir, borderRadius: 4 },
                    { label: 'Izin',  data: data.trend.izin,  backgroundColor: COLOR.izin,  borderRadius: 4 },
                    { label: 'Sakit', data: data.trend.sakit, backgroundColor: COLOR.sakit, borderRadius: 4 }
                ]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true, grid: { display: false } },
                    y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: COLOR.grid } }
                }
            }
        });
    }
    if (data.summary) { doughnut('chart-summary', data.summary.labels, data.summary.values, [COLOR.hadir, COLOR.izin, COLOR.sakit]); }
    ['journal', 'leave'].forEach(function (k) {
        if (!data[k]) { return; }
        doughnut('chart-' + k, data[k].labels, data[k].values, data[k].keys.map(function (s) { return COLOR[s]; }));
    });
    if (el('chart-company') && data.company) {
        new Chart(el('chart-company'), {
            type: 'bar',
            data: { labels: data.company.labels, datasets: [{ label: 'Siswa', data: data.company.values, backgroundColor: COLOR.bar, borderRadius: 4 }] },
            options: {
                indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: COLOR.grid } }, y: { grid: { display: false } } }
            }
        });
    }
})();
</script>
