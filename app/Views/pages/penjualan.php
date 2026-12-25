<?php
$jsonFlags  = JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG;
$periode    = $semua ? 'Semua Data' : format_tanggal_indo($bulan . '-01', 'F Y');
$namaMusim  = static fn (array $m): string => ucfirst(strtolower($m['nama_musim'])) . ' ' . ($m['nama_varietas'] ?? '');
$labelMusim = static fn (array $m): string => $namaMusim($m) . ' - tanam ' . format_tanggal_indo($m['tanggal_mulai'], 'd-m-Y') . ' (' . ($m['status'] === 'Aktif' ? 'Masa Tanam' : 'Selesai') . ')';
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Penjualan</h3>
            <p class="text-muted mb-0">Catat transaksi penjualan hasil panen.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-4">
                    <div class="info-box bg-success bg-gradient text-white">
                        <span class="info-box-icon"><i class="bi bi-cash-stack"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Total Penjualan (<?= esc($periode) ?>)</span>
                            <span class="info-box-number"><?= format_rupiah($totalPenjualan) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-primary bg-gradient text-white">
                        <span class="info-box-icon"><i class="bi bi-receipt"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Total Transaksi (<?= esc($periode) ?>)</span>
                            <span class="info-box-number"><?= (int) $totalTransaksi ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-warning bg-gradient text-white">
                        <span class="info-box-icon"><i class="bi bi-box-seam"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Total Terjual (<?= esc($periode) ?>)</span>
                            <span class="info-box-number"><?= format_kg($totalKgTerjual) ?> kg</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <form method="get" action="<?= base_url('penjualan') ?>" class="row g-2 align-items-end">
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
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalJual" onclick="bukaTambahJual()">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Daftar Penjualan</h5></div>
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
                            <th class="text-center" style="width:110px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($daftarPenjualan)): ?>
                            <tr><td colspan="7" class="text-center text-muted">Tidak ada data penjualan.</td></tr>
                        <?php else: ?>
                            <?php foreach ($daftarPenjualan as $p): ?>
                                <tr>
                                    <td class="text-center text-nowrap"><?= format_tanggal_indo($p['tanggal']) ?></td>
                                    <td class="text-center"><?= esc($namaMusim($p)) ?></td>
                                    <td><?= esc($p['pembeli']) ?></td>
                                    <td class="text-center text-nowrap"><?= format_kg($p['jumlah_kg']) ?> kg</td>
                                    <td class="text-center text-nowrap"><?= format_rupiah($p['harga_perkg']) ?></td>
                                    <td class="text-center text-nowrap"><?= format_rupiah($p['total']) ?></td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="btn btn-sm btn-warning" title="Edit" aria-label="Edit"
                                                data-bs-toggle="modal" data-bs-target="#modalJual"
                                                onclick='bukaEditJual(<?= json_encode($p, $jsonFlags) ?>)'><i class="bi bi-pencil-square"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" aria-label="Hapus" onclick="hapusJual(<?= (int) $p['id_penjualan'] ?>)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                    <?php if (! $semua): ?>
                        <a href="<?= base_url('penjualan?semua=1') ?>" class="btn btn-outline-success btn-sm mt-3">Lihat Semua</a>
                    <?php else: ?>
                        <a href="<?= base_url('penjualan?bulan=' . date('Y-m')) ?>" class="btn btn-outline-secondary btn-sm mt-3">Kembali ke Filter Bulan Ini</a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</main>

<div class="modal fade" id="modalJual" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formJual" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title" id="modalJualTitle">Tambah Penjualan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="jual_id">
                    <div class="mb-3">
                        <label class="form-label">Musim Tanam</label>
                        <select name="id_musim" id="jual_musim" class="form-select" required>
                            <option value="">-- Pilih Musim Tanam --</option>
                            <?php foreach ($daftarMusim as $m): ?>
                                <option value="<?= (int) $m['id_musim'] ?>"><?= esc($labelMusim($m)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback fw-semibold">Pilih Musim tanam.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" id="jual_tanggal" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Tanggal wajib diisi.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Pembeli</label>
                            <input type="text" name="pembeli" id="jual_pembeli" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Nama pembeli wajib diisi.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jumlah (kg)</label>
                            <input type="number" step="0.01" min="0" name="jumlah_kg" id="jual_jumlah" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Jumlah wajib diisi.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga per kg (Rp)</label>
                            <input type="number" step="1" min="0" name="harga_perkg" id="jual_harga" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Harga per kg wajib diisi.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total</label>
                            <input type="text" id="jual_total" class="form-control" readonly>
                            <small class="text-muted">Total sesungguhnya dihitung server.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function hitungTotalJual() {
    const jumlah = parseFloat(document.getElementById('jual_jumlah').value) || 0;
    const harga  = parseFloat(document.getElementById('jual_harga').value) || 0;
    document.getElementById('jual_total').value = 'Rp. ' + (jumlah * harga).toLocaleString('id-ID');
}
document.getElementById('jual_jumlah').addEventListener('input', hitungTotalJual);
document.getElementById('jual_harga').addEventListener('input', hitungTotalJual);

function bukaTambahJual() {
    const form = document.getElementById('formJual');
    form.reset();
    form.classList.remove('was-validated');
    document.getElementById('modalJualTitle').innerText = 'Tambah Penjualan';
    document.getElementById('jual_id').value = '';
    document.getElementById('jual_total').value = '';
}

function bukaEditJual(p) {
    document.getElementById('formJual').classList.remove('was-validated');
    document.getElementById('modalJualTitle').innerText = 'Edit Penjualan';
    document.getElementById('jual_id').value = p.id_penjualan;
    document.getElementById('jual_musim').value = p.id_musim;
    document.getElementById('jual_tanggal').value = p.tanggal;
    document.getElementById('jual_pembeli').value = p.pembeli;
    document.getElementById('jual_jumlah').value = Number(p.jumlah_kg);
    document.getElementById('jual_harga').value = Number(p.harga_perkg);
    hitungTotalJual();
}

// Bersihkan status validasi lama setiap modal mulai dibuka (Tambah maupun Edit).
document.getElementById('modalJual').addEventListener('show.bs.modal', function () {
    const form = document.getElementById('formJual');
    form.classList.remove('was-validated');
    form.querySelectorAll('.is-invalid, .is-valid').forEach(input => {
        input.classList.remove('is-invalid', 'is-valid');
    });
});

document.getElementById('formJual').addEventListener('submit', function (e) {
    e.preventDefault();
    this.classList.add('was-validated');
    if (!this.checkValidity()) return;

    const id = document.getElementById('jual_id').value;
    const url = BASE_URL + 'penjualan/' + (id ? 'update/' + id : 'create');
    fetch(url, { method: 'POST', body: new FormData(this) })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire('Berhasil', data.message, 'success').then(() => {
                    const bulan = document.getElementById('jual_tanggal').value.slice(0, 7);
                    location.href = BASE_URL + 'penjualan?bulan=' + bulan;
                });
            } else {
                Swal.fire('Gagal', data.message, 'error'); // termasuk pesan "stok tidak mencukupi"
            }
        })
        .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
});

function hapusJual(id) {
    Swal.fire({
        title: 'Hapus data penjualan ini?', text: 'Stok gudang akan dikembalikan.', icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, Hapus', confirmButtonColor: '#dc3545', cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(BASE_URL + 'penjualan/delete/' + id, { method: 'POST' })
                .then(res => res.json())
                .then(data => Swal.fire(data.status === 'success' ? 'Berhasil' : 'Gagal', data.message, data.status)
                    .then(() => data.status === 'success' && location.reload()))
                .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
        }
    });
}
</script>
<?= $this->endSection() ?>
