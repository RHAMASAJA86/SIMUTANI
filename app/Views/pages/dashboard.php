<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                <div>
                    <h3 class="mb-0">Selamat Datang, <?= esc(session('user.nama')) ?></h3>
                    <p class="text-muted mb-0">Ringkasan stok, hasil panen, dan keuangan usaha tani Anda.</p>
                </div>
                <form method="get" action="<?= base_url('dashboard') ?>" class="d-flex gap-2">
                    <input type="month" name="bulan" class="form-control" value="<?= esc($bulan) ?>">
                    <button type="submit" class="btn btn-success"><i class="bi bi-funnel"></i> Filter</button>
                </form>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-6 col-xl-3">
                    <div class="info-box bg-padi text-white">
                        <span class="info-box-icon"><img src="<?= base_url('assets/img/iconPadi.png') ?>" alt="Padi" style="height:60px; width:auto;"></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Stok Padi</span>
                            <span class="info-box-number"><?= format_kg($stokPerJenis['padi']) ?> kg</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="info-box bg-warning text-white">
                        <span class="info-box-icon"><img src="<?= base_url('assets/img/iconJagung.png') ?>" alt="Jagung" style="height:54px; width:auto;"></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Stok Jagung</span>
                            <span class="info-box-number"><?= format_kg($stokPerJenis['jagung']) ?> kg</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="info-box bg-success text-white">
                        <span class="info-box-icon"><i class="bi bi-calendar2-week"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Total Hasil Panen</span>
                            <span class="info-box-number"><?= format_kg($totalHasilPanen) ?> kg</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="info-box bg-primary text-white">
                        <span class="info-box-icon"><i class="bi bi-cash-stack"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold ">Total Pendapatan</span>
                            <span class="info-box-number dashboard-revenue-number"><?= format_rupiah($totalPendapatanBulan) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-5">
                    <div class="card h-100">
                        <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Ringkasan Siklus Tanam</h5></div>
                        <div class="card-body"><canvas id="chartSiklus" height="220"></canvas></div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card h-100">
                        <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Analisis Pengeluaran</h5></div>
                        <div class="card-body"><canvas id="chartPengeluaran" height="220"></canvas></div>
                    </div>
                </div>
            </div>

            <div class="card mb-1">
                <div class="card-header d-flex align-items-center">
                    <h5 class="card-title mb-0 fw-semibold">Aktivitas Terbaru</h5>
                    <a href="<?= base_url('laporan') ?>" class="btn btn-sm btn-outline-success ms-auto">Lihat Semua</a>
                </div>
                <ul class="list-group list-group-flush">
                    <?php if (empty($aktivitas)): ?>
                        <li class="list-group-item text-muted">Belum ada aktivitas.</li>
                    <?php else: ?>
                        <?php foreach ($aktivitas as $i => $a): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?= $i + 1 ?>. <?= esc($a['teks']) ?></span>
                                <span class="text-muted small"><?= format_tanggal_indo($a['tanggal'], 'd-m-Y') ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>

        </div>
    </div>
</main>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
new Chart(document.getElementById('chartSiklus'), {
    type: 'doughnut',
    data: {
        labels: ['Masa Tanam', 'Selesai'],
        datasets: [{
            data: [<?= (int) $statusCount['Aktif'] ?>, <?= (int) $statusCount['Selesai'] ?>],
            backgroundColor: ['#28a745', '#6c757d']
        }]
    },
    options: { responsive: true }
});

new Chart(document.getElementById('chartPengeluaran'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_keys($analisisMingguan)) ?>,
        datasets: [{
            label: 'Total Biaya',
            data: <?= json_encode(array_values($analisisMingguan)) ?>,
            borderColor: '#ffc107',
            backgroundColor: 'rgba(255,193,7,.2)',
            tension: 0.3,
            fill: true
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>
<?= $this->endSection() ?>
