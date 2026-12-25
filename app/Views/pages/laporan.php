<?php
$namaMusim  = static fn (array $m): string => ucfirst(strtolower($m['nama_musim'])) . ' ' . ($m['nama_varietas'] ?? '');
$labelMusim = static fn (array $m): string => $namaMusim($m) . ' - tanam ' . format_tanggal_indo($m['tanggal_mulai'], 'd-m-Y') . ' (' . ($m['status'] === 'Aktif' ? 'Masa Tanam' : 'Selesai') . ')';
$namaMusimDenganTanggal = static fn (array $m): string => $namaMusim($m) . ' (' . format_tanggal_indo($m['tanggal_mulai'], 'd-m-Y') . ')';

$cakupan = 'Semua Musim Tanam';
foreach ($daftarMusim as $m) {
    if ($musimFilter === (string) $m['id_musim']) {
        $cakupan = $labelMusim($m);
    }
}
$periodeGrafik = format_tanggal_indo($bulan . '-01', 'F Y');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
.chart-wrap { position: relative; height: 320px; }
.judul-cetak { display: none; }
@media print {
    .app-sidebar, .app-header, .app-footer, .app-content-header, form, .btn, .nav-tabs { display: none !important; }
    .app-main { margin: 0 !important; }
    .tab-pane { display: block !important; opacity: 1 !important; }
    .judul-cetak { display: block !important; margin-bottom: 12px; }
    .chart-wrap { height: 220px; }
    .card, tr { break-inside: avoid; }
}
</style>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Laporan</h3>
            <p class="text-muted mb-0">Ringkasan biaya, penjualan, stok, dan siklus tanam.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="judul-cetak">
                <h3 class="mb-1">Laporan AgriTech</h3>
                <div>Musim Tanam: <strong><?= esc($cakupan) ?></strong></div>
                <div>Grafik bulan: <strong><?= esc($periodeGrafik) ?></strong></div>
                <div>Dicetak pada: <?= format_tanggal_indo(date('Y-m-d')) ?></div>
                <hr>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <form method="get" action="<?= base_url('laporan') ?>" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Musim Tanam</label>
                            <select name="id_musim" class="form-select">
                                <option value="">Semua Musim Tanam</option>
                                <?php foreach ($daftarMusim as $m): ?>
                                    <option value="<?= (int) $m['id_musim'] ?>" <?= $musimFilter === (string) $m['id_musim'] ? 'selected' : '' ?>><?= esc($labelMusim($m)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Bulan</label>
                            <input type="month" name="bulan" class="form-control" value="<?= esc($bulan) ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success w-100"><i class="bi bi-funnel"></i> Filter</button>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <button type="button" class="btn btn-outline-success" onclick="window.print()">
                                <i class="bi bi-printer"></i> Cetak Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tabRingkasan">Ringkasan</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabBiaya">Biaya</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabPenjualan">Penjualan</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabStok">Stok</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabSiklus">Siklus Tanam</a></li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="tabRingkasan">
                    <!-- <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle"></i>
                        Angka ringkasan menghitung seluruh waktu untuk: <strong><?= esc($cakupan) ?></strong>. Filter Bulan hanya memengaruhi grafik.
                    </p> -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-box bg-primary text-white">
                                <span class="info-box-icon"><i class="bi bi-cash-stack"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text fw-semibold">Total Pendapatan</span>
                                    <span class="info-box-number"><?= format_rupiah($ringkasan['total_pendapatan']) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-warning text-white">
                                <span class="info-box-icon"><i class="bi bi-wallet2"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text fw-semibold">Total Pengeluaran</span>
                                    <span class="info-box-number"><?= format_rupiah($ringkasan['total_pengeluaran']) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box <?= $ringkasan['keuntungan'] >= 0 ? 'bg-success' : 'bg-danger' ?> text-white">
                                <span class="info-box-icon"><i class="bi bi-graph-up-arrow"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text fw-semibold">Keuntungan</span>
                                    <span class="info-box-number"><?= format_rupiah($ringkasan['keuntungan']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Grafik Pendapatan dan Pengeluaran - <?= esc($periodeGrafik) ?></h5></div>
                        <div class="card-body"><div class="chart-wrap"><canvas id="chartLaporan"></canvas></div></div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabBiaya">
                    <?php $totalBiaya = array_sum(array_column($biayaDetail, 'nominal')); ?>
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Laporan Biaya</h5></div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                <tr class="text-nowrap">
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Musim Tanam</th>
                                    <th class="text-center">Kategori</th>
                                    <th class="text-start">Deskripsi</th>
                                    <th class="text-center">Nominal</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($biayaDetail)): ?>
                                    <tr><td colspan="5" class="text-center text-muted">Tidak ada data.</td></tr>
                                <?php else: foreach ($biayaDetail as $b): ?>
                                    <tr>
                                        <td class="text-center text-nowrap"><?= format_tanggal_indo($b['tanggal']) ?></td>
                                        <td class="text-center text-nowrap"><?= esc($namaMusimDenganTanggal($b)) ?></td>
                                        <td class="text-center"><?= esc($b['kategori']) ?></td>
                                        <td><?= trim((string) $b['deskripsi']) !== '' ? esc($b['deskripsi']) : '-' ?></td>
                                        <td class="text-center text-nowrap"><?= format_rupiah($b['nominal']) ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                                <?php if (! empty($biayaDetail)): ?>
                                <tfoot class="table-light">
                                <tr class="fw-semibold">
                                    <td colspan="4" class="text-end">Total</td>
                                    <td class="text-center text-nowrap"><?= format_rupiah($totalBiaya) ?></td>
                                </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabPenjualan">
                    <?php
                    $totalKgJual   = array_sum(array_column($penjualanDetail, 'jumlah_kg'));
                    $totalRpJual   = array_sum(array_column($penjualanDetail, 'total'));
                    ?>
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Laporan Penjualan</h5></div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                <tr class="text-nowrap">
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Musim Tanam</th>
                                    <th class="text-start">Pembeli</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Harga per kg</th>
                                    <th class="text-center">Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($penjualanDetail)): ?>
                                    <tr><td colspan="6" class="text-center text-muted">Tidak ada data.</td></tr>
                                <?php else: foreach ($penjualanDetail as $p): ?>
                                    <tr>
                                        <td class="text-center text-nowrap"><?= format_tanggal_indo($p['tanggal']) ?></td>
                                        <td class="text-center text-nowrap"><?= esc($namaMusimDenganTanggal($p)) ?></td>
                                        <td><?= esc($p['pembeli']) ?></td>
                                        <td class="text-center text-nowrap"><?= format_kg($p['jumlah_kg']) ?> kg</td>
                                        <td class="text-center text-nowrap"><?= format_rupiah($p['harga_perkg']) ?></td>
                                        <td class="text-center text-nowrap"><?= format_rupiah($p['total']) ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                                <?php if (! empty($penjualanDetail)): ?>
                                <tfoot class="table-light">
                                <tr class="fw-semibold">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td class="text-center text-nowrap"><?= format_kg($totalKgJual) ?> kg</td>
                                    <td></td>
                                    <td class="text-center text-nowrap"><?= format_rupiah($totalRpJual) ?></td>
                                </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabStok">
                    <?php
                    $totalHasil = array_sum(array_column($stokRekap, 'hasil_panen'));
                    $totalJual  = array_sum(array_column($stokRekap, 'terjual'));
                    $totalSisa  = array_sum(array_column($stokRekap, 'sisa_stok'));
                    ?>
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Rekap Stok per Musim Tanam</h5></div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                <tr class="text-nowrap">
                                    <th class="text-center">Musim Tanam</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Hasil Panen</th>
                                    <th class="text-center">Terjual</th>
                                    <th class="text-center">Sisa Stok</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($stokRekap)): ?>
                                    <tr><td colspan="5" class="text-center text-muted">Tidak ada data.</td></tr>
                                <?php else: foreach ($stokRekap as $s): ?>
                                    <tr>
                                        <td class="text-center text-nowrap"><?= esc($namaMusimDenganTanggal($s)) ?></td>
                                        <td class="text-center"><span class="badge <?= $s['status'] === 'Aktif' ? 'bg-success' : 'bg-secondary' ?>"><?= $s['status'] === 'Aktif' ? 'Masa Tanam' : 'Selesai' ?></span></td>
                                        <td class="text-center text-nowrap"><?= (float) $s['hasil_panen'] > 0 ? format_kg($s['hasil_panen']) . ' kg' : '-' ?></td>
                                        <td class="text-center text-nowrap"><?= format_kg($s['terjual']) ?> kg</td>
                                        <td class="text-center text-nowrap fw-semibold"><?= format_kg($s['sisa_stok']) ?> kg</td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                                <?php if (! empty($stokRekap)): ?>
                                <tfoot class="table-light">
                                <tr class="fw-semibold">
                                    <td colspan="2" class="text-end">Total</td>
                                    <td class="text-center text-nowrap"><?= format_kg($totalHasil) ?> kg</td>
                                    <td class="text-center text-nowrap"><?= format_kg($totalJual) ?> kg</td>
                                    <td class="text-center text-nowrap"><?= format_kg($totalSisa) ?> kg</td>
                                </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabSiklus">
                    <?php
                    $totalPengeluaran = array_sum(array_column($semuaMusimRingkasan, 'total_pengeluaran'));
                    $totalPendapatan  = array_sum(array_column($semuaMusimRingkasan, 'total_pendapatan'));
                    $totalUntung      = $totalPendapatan - $totalPengeluaran;
                    ?>
                    <div class="card">
                        <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Laporan Siklus Tanam</h5></div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                <tr class="text-nowrap">
                                    <th class="text-center">Musim Tanam</th>
                                    <th class="text-center">Pengeluaran</th>
                                    <th class="text-center">Pendapatan</th>
                                    <th class="text-center">Keuntungan</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($semuaMusimRingkasan)): ?>
                                    <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
                                <?php else: foreach ($semuaMusimRingkasan as $r): ?>
                                    <tr>
                                        <td class="text-center text-nowrap"><?= esc($namaMusimDenganTanggal($r)) ?>
                                            <?php if (! empty($r['gambar'])): ?>
                                                <div><img src="<?= base_url('assets/img/varietas/' . $r['gambar']) ?>" alt="<?= esc($r['nama_varietas']) ?>" width="72" height="72" style="object-fit:cover"><br><?= esc($r['nama_varietas']) ?></div>
                                            <?php endif; ?></td>
                                        <td class="text-center text-nowrap"><?= format_rupiah($r['total_pengeluaran']) ?></td>
                                        <td class="text-center text-nowrap"><?= format_rupiah($r['total_pendapatan']) ?></td>
                                        <td class="text-center text-nowrap fw-semibold <?= $r['keuntungan'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= format_rupiah($r['keuntungan']) ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                                <?php if (! empty($semuaMusimRingkasan)): ?>
                                <tfoot class="table-light">
                                <tr class="fw-semibold">
                                    <td class="text-end">Total</td>
                                    <td class="text-center text-nowrap"><?= format_rupiah($totalPengeluaran) ?></td>
                                    <td class="text-center text-nowrap"><?= format_rupiah($totalPendapatan) ?></td>
                                    <td class="text-center text-nowrap <?= $totalUntung >= 0 ? 'text-success' : 'text-danger' ?>"><?= format_rupiah($totalUntung) ?></td>
                                </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
new Chart(document.getElementById('chartLaporan'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($grafik['labels']) ?>,
        datasets: [
            { label: 'Pendapatan', data: <?= json_encode($grafik['pendapatan']) ?>, backgroundColor: '#0d6efd' },
            { label: 'Pengeluaran', data: <?= json_encode($grafik['pengeluaran']) ?>, backgroundColor: '#6c757d' }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
});
</script>
<?= $this->endSection() ?>
