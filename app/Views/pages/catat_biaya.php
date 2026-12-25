<?php
$jsonFlags = JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG;
$periode   = $semua ? 'Semua Data' : format_tanggal_indo($bulan . '-01', 'F Y');
$labelMusim = static fn (array $m): string => ucfirst(strtolower($m['nama_musim'])) . ' ' . ($m['nama_varietas'] ?? '');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Catat Biaya</h3>
            <p class="text-muted mb-0">Kelola pengeluaran per musim tanam.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-4">
                    <div class="info-box bg-danger text-white">
                        <span class="info-box-icon"><i class="bi bi-cash-stack"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Total Biaya (<?= esc($periode) ?>)</span>
                            <span class="info-box-number"><?= format_rupiah($totalBiaya) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-success text-white">
                        <span class="info-box-icon"><i class="bi bi-droplet-half"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Biaya Pupuk (<?= esc($periode) ?>)</span>
                            <span class="info-box-number"><?= format_rupiah($biayaPupuk) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-warning text-white">
                        <span class="info-box-icon"><i class="bi bi-people"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text fw-semibold">Biaya Tenaga Kerja (<?= esc($periode) ?>)</span>
                            <span class="info-box-number"><?= format_rupiah($biayaTenagaKerja) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <form method="get" action="<?= base_url('catat-biaya') ?>" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($kategoriList as $k): ?>
                                    <option value="<?= esc($k) ?>" <?= $kategoriFilter === $k ? 'selected' : '' ?>><?= esc($k) ?></option>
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
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalBiaya" onclick="bukaTambahBiaya()">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-1">
                <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Daftar Biaya</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                        <tr class="text-nowrap">
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Musim Tanam</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Deskripsi</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center" style="width:110px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($daftarBiaya)): ?>
                            <tr><td colspan="6" class="text-center text-muted">Tidak ada data biaya.</td></tr>
                        <?php else: ?>
                            <?php foreach ($daftarBiaya as $b): ?>
                                <tr>
                                    <td class="text-center text-nowrap"><?= format_tanggal_indo($b['tanggal']) ?></td>
                                    <td class="text-center"><?= esc($labelMusim($b)) ?></td>
                                    <td class="text-center"><span class="badge bg-secondary"><?= esc($b['kategori']) ?></span></td>
                                    <td><?= trim((string) $b['deskripsi']) !== '' ? esc($b['deskripsi']) : '-' ?></td>
                                    <td class="text-center text-nowrap"><?= format_rupiah($b['nominal']) ?></td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="btn btn-sm btn-warning" title="Edit" aria-label="Edit"
                                                data-bs-toggle="modal" data-bs-target="#modalBiaya"
                                                onclick='bukaEditBiaya(<?= json_encode($b, $jsonFlags) ?>)'><i class="bi bi-pencil-square"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" aria-label="Hapus" onclick="hapusBiaya(<?= (int) $b['id_biaya'] ?>)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                    <?php if (! $semua): ?>
                        <a href="<?= base_url('catat-biaya?semua=1') ?>" class="btn btn-outline-success btn-sm mt-3">Lihat Semua</a>
                    <?php else: ?>
                        <a href="<?= base_url('catat-biaya?bulan=' . date('Y-m')) ?>" class="btn btn-outline-secondary btn-sm mt-3">Kembali ke Filter Bulan Ini</a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</main>

<div class="modal fade" id="modalBiaya" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formBiaya" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title" id="modalBiayaTitle">Tambah Biaya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="biaya_id">
                    <div class="mb-3">
                        <label class="form-label">Musim Tanam</label>
                        <select name="id_musim" id="biaya_musim" class="form-select" required>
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
                            <input type="date" name="tanggal" id="biaya_tanggal" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Tanggal wajib diisi.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" id="biaya_kategori" class="form-select" required>
                                <?php foreach ($kategoriList as $k): ?><option value="<?= esc($k) ?>"><?= esc($k) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="biaya_deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal (Rp)</label>
                        <input type="number" step="1" min="0" name="nominal" id="biaya_nominal" class="form-control" required>
                        <div class="invalid-feedback fw-semibold">Nominal wajib diisi.</div>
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
function bukaTambahBiaya() {
    const form = document.getElementById('formBiaya');
    form.reset();
    form.classList.remove('was-validated');
    document.getElementById('modalBiayaTitle').innerText = 'Tambah Biaya';
    document.getElementById('biaya_id').value = '';
}

function bukaEditBiaya(b) {
    document.getElementById('formBiaya').classList.remove('was-validated');
    document.getElementById('modalBiayaTitle').innerText = 'Edit Biaya';
    document.getElementById('biaya_id').value = b.id_biaya;
    document.getElementById('biaya_musim').value = b.id_musim;
    document.getElementById('biaya_tanggal').value = b.tanggal;
    document.getElementById('biaya_kategori').value = b.kategori;
    document.getElementById('biaya_deskripsi').value = b.deskripsi ?? '';
    document.getElementById('biaya_nominal').value = b.nominal;
}

// Bersihkan status validasi lama setiap modal mulai dibuka (Tambah maupun Edit).
document.getElementById('modalBiaya').addEventListener('show.bs.modal', function () {
    const form = document.getElementById('formBiaya');
    form.classList.remove('was-validated');
    form.querySelectorAll('.is-invalid, .is-valid').forEach(input => {
        input.classList.remove('is-invalid', 'is-valid');
    });
});

document.getElementById('formBiaya').addEventListener('submit', function (e) {
    e.preventDefault();
    this.classList.add('was-validated');
    if (!this.checkValidity()) return;

    const id = document.getElementById('biaya_id').value;
    const url = BASE_URL + 'catat-biaya/' + (id ? 'update/' + id : 'create');
    fetch(url, { method: 'POST', body: new FormData(this) })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire('Berhasil', data.message, 'success').then(() => {
                    const bulan = document.getElementById('biaya_tanggal').value.slice(0, 7);
                    location.href = BASE_URL + 'catat-biaya?bulan=' + bulan;
                });
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }
        })
        .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
});

function hapusBiaya(id) {
    Swal.fire({
        title: 'Hapus data biaya ini?', icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, Hapus', confirmButtonColor: '#dc3545', cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(BASE_URL + 'catat-biaya/delete/' + id, { method: 'POST' })
                .then(res => res.json())
                .then(data => Swal.fire(data.status === 'success' ? 'Berhasil' : 'Gagal', data.message, data.status)
                    .then(() => data.status === 'success' && location.reload()))
                .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
        }
    });
}
</script>
<?= $this->endSection() ?>
