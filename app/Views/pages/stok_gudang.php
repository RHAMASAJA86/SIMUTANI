<?php $jsonFlags = JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG; ?>
<?php $labelMusim = static fn (array $m): string => ucfirst(strtolower($m['nama_musim'])) . ' ' . ($m['nama_varietas'] ?? ''); ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid d-flex flex-wrap justify-content-between align-items-end gap-2">
            <div>
                <h3 class="mb-0">Stok Gudang</h3>
                <p class="text-muted mb-0">Kelola stok hasil panen di gudang.</p>
            </div>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalStok" onclick="bukaTambahStok()">
                <i class="bi bi-plus-lg"></i> Tambah
            </button>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="alert alert-success d-flex align-items-center gap-2">
                <i class="bi bi-info-circle"></i>
                <small>Stok bertambah otomatis saat musim ditandai Selesai, dan berkurang saat ada penjualan.</small>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Daftar Stok Gudang</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                        <tr class="text-nowrap">
                            <th class="text-center" style="width:60px;">No</th>
                            <th class="text-center">Musim Tanam</th>
                            <th class="text-center">Jumlah Stok</th>
                            <th class="text-center" style="width:110px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($daftarStok)): ?>
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data stok gudang.</td></tr>
                        <?php else: ?>
                            <?php foreach ($daftarStok as $i => $s): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td class="text-center"><?= esc($labelMusim($s)) ?></td>
                                    <td class="text-center text-nowrap"><?= format_kg($s['jumlah_stok']) ?> kg</td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="btn btn-sm btn-warning" title="Edit" aria-label="Edit"
                                                data-bs-toggle="modal" data-bs-target="#modalStok"
                                                onclick='bukaEditStok(<?= json_encode($s, $jsonFlags) ?>)'><i class="bi bi-pencil-square"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" aria-label="Hapus" onclick="hapusStok(<?= (int) $s['id_stok'] ?>)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</main>

<div class="modal fade" id="modalStok" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formStok" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title" id="modalStokTitle">Tambah Stok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="stok_id">
                    <div class="mb-3">
                        <label class="form-label">Musim Tanam</label>
                        <select name="id_musim" id="stok_musim" class="form-select" required>
                            <option value="">-- Pilih Musim Tanam --</option>
                            <?php foreach ($daftarMusim as $m): ?>
                                <option value="<?= (int) $m['id_musim'] ?>">
                                    <?= esc($labelMusim($m)) ?> - tanam <?= format_tanggal_indo($m['tanggal_mulai'], 'd-m-Y') ?> (<?= $m['status'] === 'Aktif' ? 'Masa Tanam' : 'Selesai' ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback fw-semibold">Pilih Musim tanam.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Stok (kg)</label>
                        <input type="number" step="0.01" min="0" name="jumlah_stok" id="stok_jumlah" class="form-control" required>
                        <div class="invalid-feedback fw-semibold">Jumlah stok wajib diisi.</div>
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
function bukaTambahStok() {
    const form = document.getElementById('formStok');
    form.reset();
    form.classList.remove('was-validated');
    document.getElementById('modalStokTitle').innerText = 'Tambah Stok';
    document.getElementById('stok_id').value = '';
}

function bukaEditStok(s) {
    document.getElementById('formStok').classList.remove('was-validated');
    document.getElementById('modalStokTitle').innerText = 'Edit Stok';
    document.getElementById('stok_id').value = s.id_stok;
    document.getElementById('stok_musim').value = s.id_musim;
    document.getElementById('stok_jumlah').value = Number(s.jumlah_stok);
}

// Bersihkan status validasi lama setiap modal mulai dibuka (Tambah maupun Edit).
document.getElementById('modalStok').addEventListener('show.bs.modal', function () {
    const form = document.getElementById('formStok');
    form.classList.remove('was-validated');
    form.querySelectorAll('.is-invalid, .is-valid').forEach(input => {
        input.classList.remove('is-invalid', 'is-valid');
    });
});

document.getElementById('formStok').addEventListener('submit', function (e) {
    e.preventDefault();
    this.classList.add('was-validated');
    if (!this.checkValidity()) return;

    const id = document.getElementById('stok_id').value;
    const url = BASE_URL + 'stok-gudang/' + (id ? 'update/' + id : 'create');
    fetch(url, { method: 'POST', body: new FormData(this) })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire('Berhasil', data.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }
        })
        .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
});

function hapusStok(id) {
    Swal.fire({
        title: 'Hapus data stok ini?', icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, Hapus', confirmButtonColor: '#dc3545', cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(BASE_URL + 'stok-gudang/delete/' + id, { method: 'POST' })
                .then(res => res.json())
                .then(data => Swal.fire(data.status === 'success' ? 'Berhasil' : 'Gagal', data.message, data.status)
                    .then(() => data.status === 'success' && location.reload()))
                .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
        }
    });
}
</script>
<?= $this->endSection() ?>
