<?php $jsonFlags = JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG; ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid d-flex flex-wrap justify-content-between align-items-end gap-2">
            <div>
                <h3 class="mb-0">Siklus Tanam</h3>
                <p class="text-muted mb-0">Kelola penanaman hingga panen.</p>
            </div>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalMusim" onclick="bukaTambahMusim()">
                <i class="bi bi-plus-lg"></i> Tambah
            </button>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0 fw-semibold">Daftar Musim Tanam</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                        <tr class="text-nowrap">
                            <th class="text-center">No</th>
                            <th class="text-start">Musim Tanam</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Luas Lahan Hektar</th>
                            <th class="text-center">Tanggal Tanam</th>
                            <th class="text-center">Tanggal Panen</th>
                            <th class="text-center">Hasil Panen</th>
                            <th class="text-center" style="width:150px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($daftarMusim)): ?>
                            <tr><td colspan="8" class="text-center text-muted">Belum ada data musim tanam.</td></tr>
                        <?php else: ?>
                            <?php foreach ($daftarMusim as $i => $m): ?>
                                <?php $r = $ringkasan[$m['id_musim']] ?? ['total_pengeluaran' => 0, 'total_pendapatan' => 0, 'keuntungan' => 0]; ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= esc($m['nama_musim'] . ' ' . $m['nama_varietas']) ?></td>
                                    <td class="text-center"><span class="badge <?= $m['status'] === 'Aktif' ? 'bg-success' : 'bg-secondary' ?>"><?= $m['status'] === 'Aktif' ? 'Masa Tanam' : 'Selesai' ?></span></td>
                                    <td class="text-center text-nowrap"><?= format_angka($m['luas_lahan']) ?></td>
                                    <td class="text-center text-nowrap"><?= format_tanggal_indo($m['tanggal_mulai'], 'd-m-Y') ?></td>
                                    <td class="text-center text-nowrap"><?= format_tanggal_indo($m['tanggal_panen'], 'd-m-Y') ?></td>
                                    <td class="text-center text-nowrap"><?= (float) $m['hasil_panen'] > 0 ? format_kg($m['hasil_panen']) . ' kg' : '-' ?></td>
                                    <td class="text-center text-nowrap">
                                        <button type="button" class="btn btn-sm btn-info text-white" title="Detail" aria-label="Detail"
                                                data-bs-toggle="modal" data-bs-target="#modalDetail"
                                                onclick='bukaDetail(<?= json_encode($m, $jsonFlags) ?>, <?= json_encode($r, $jsonFlags) ?>)'><i class="bi bi-eye"></i></button>
                                        <button type="button" class="btn btn-sm btn-warning" title="Edit" aria-label="Edit"
                                                data-bs-toggle="modal" data-bs-target="#modalMusim"
                                                onclick='bukaEditMusim(<?= json_encode($m, $jsonFlags) ?>)'><i class="bi bi-pencil-square"></i></button>
                                        <?php if ($m['status'] === 'Aktif'): ?>
                                            <button type="button" class="btn btn-sm btn-success" title="Tandai Selesai" aria-label="Tandai Selesai" onclick="tandaiSelesai(<?= (int) $m['id_musim'] ?>)"><i class="bi bi-check-lg"></i></button>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-sm btn-danger" title="Hapus" aria-label="Hapus" onclick="hapusMusim(<?= (int) $m['id_musim'] ?>)"><i class="bi bi-trash"></i></button>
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

<div class="modal fade" id="modalMusim" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formMusim" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title" id="modalMusimTitle">Tambah Musim Tanam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="musim_id">
                    <fieldset class="mb-3">
                        <legend class="form-label fs-6 mb-2">Pilih tanaman dan varietas</legend>
                        <div class="row g-3">
                            <?php foreach ($daftarVarietas as $v): ?>
                                <?php $deskripsi = trim((string) ($v['deskripsi'] ?? '')); ?>
                                <div class="col-sm-6">
                                    <label class="varietas-card d-flex flex-column h-100 border rounded-3 overflow-hidden">
                                        <input type="radio" class="varietas-radio" name="id_varietas" value="<?= (int) $v['id_varietas'] ?>" required>
                                        <span class="varietas-image-wrap">
                                            <img src="<?= base_url('assets/img/varietas/' . $v['gambar']) ?>" alt="Benih <?= esc($v['jenis'] . ' ' . $v['nama_varietas']) ?>">
                                        </span>
                                        <span class="d-flex align-items-center justify-content-between gap-2 px-3 pt-2">
                                            <strong><?= esc($v['jenis']) ?></strong>
                                            <span class="small text-muted text-end"><?= esc($v['nama_varietas']) ?></span>
                                        </span>
                                        <span class="px-3 pb-2 pt-1">
                                            <button type="button" class="btn btn-sm btn-outline-success varietas-info"
                                                data-varietas="<?= esc($v['nama_varietas'], 'attr') ?>"
                                                data-deskripsi="<?= esc($deskripsi, 'attr') ?>">
                                                <i class="bi bi-info-circle"></i> Info <?= esc($v['nama_varietas']) ?>
                                            </button>
                                        </span> 
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="invalid-feedback fw-semibold" >Pilih salah satu opsi berikut ini.</div>
                    </fieldset>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label ">Luas Lahan Hektar</label>
                            <input type="number" step="0.01" min="0" name="luas_lahan" id="musim_luas" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Luas lahan wajib diisi.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="musim_status" class="form-select">
                                <option value="Aktif">Masa Tanam</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Tanam</label>
                            <input type="date" name="tanggal_mulai" id="musim_mulai" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Tanggal tanam wajib diisi.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Panen</label>
                            <input type="date" name="tanggal_panen" id="musim_panen" class="form-control" required>
                            <div class="invalid-feedback fw-semibold">Tanggal panen wajib diisi.</div>
                        </div>
                        
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hasil Panen (kg)</label>
                        <input type="number" step="0.01" min="0" name="hasil_panen" id="musim_hasil" class="form-control">
                        <small class="text-muted">Isi saat musim tanam sudah dipanen / ditandai Selesai.</small>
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

<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Musim Tanam</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    .varietas-card { cursor: pointer; background: #fff; transition: border-color .15s ease, box-shadow .15s ease; }
    .varietas-card:hover { border-color: #198754 !important; }
    .varietas-card:has(.varietas-radio:checked) { border: 2px solid #198754 !important; box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .14); }
    .varietas-radio { position: absolute; opacity: 0; pointer-events: none; }
    .varietas-card:focus-within { outline: 3px solid rgba(25, 135, 84, .25); outline-offset: 2px; }
    .varietas-image-wrap { height: 90px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; }
    .varietas-image-wrap img { max-width: 100%; max-height: 100%; object-fit: contain; }
</style>
<script>
function esc(teks) {
    const d = document.createElement('div');
    d.textContent = teks ?? '';
    return d.innerHTML;
}
// Ubah 2026-12-18 menjadi 18-12-2026 (sama dengan format di tabel)
function tglIndo(tgl) {
    if (!tgl) return '-';
    const [y, m, d] = String(tgl).split('-');
    return d + '-' + m + '-' + y;
}

function bukaTambahMusim() {
    const form = document.getElementById('formMusim');
    form.reset();
    form.classList.remove('was-validated');
    document.getElementById('modalMusimTitle').innerText = 'Tambah Musim Tanam';
    document.getElementById('musim_id').value = '';
}

function bukaEditMusim(m) {
    document.getElementById('formMusim').classList.remove('was-validated');
    document.getElementById('modalMusimTitle').innerText = 'Edit Musim Tanam';
    document.getElementById('musim_id').value = m.id_musim;
    document.querySelectorAll('[name="id_varietas"]').forEach(r => r.checked = r.value === String(m.id_varietas));
    document.getElementById('musim_luas').value = m.luas_lahan;
    document.getElementById('musim_mulai').value = m.tanggal_mulai;
    document.getElementById('musim_panen').value = m.tanggal_panen;
    document.getElementById('musim_status').value = m.status;
    document.getElementById('musim_hasil').value = Number(m.hasil_panen);
}

// Bersihkan status validasi lama setiap modal mulai dibuka (Tambah maupun Edit).
document.getElementById('modalMusim').addEventListener('show.bs.modal', function () {
    const form = document.getElementById('formMusim');
    form.classList.remove('was-validated');
    form.querySelectorAll('.is-invalid, .is-valid').forEach(input => {
        input.classList.remove('is-invalid', 'is-valid');
    });
});

document.querySelectorAll('.varietas-info').forEach(button => {
    button.addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        const deskripsi = button.dataset.deskripsi.trim();
        Swal.fire({
            title: button.dataset.varietas,
            text: deskripsi || 'Deskripsi varietas belum tersedia.',
            icon: 'info',
            customClass: {
                htmlContainer: 'deskripsi-varietas-justify'
            },
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#198754'
        });
    });
});

function bukaDetail(m, r) {
    document.getElementById('detailBody').innerHTML = `
        <table class="table table-borderless mb-0">
            <tr><th>Nama Musim</th><td>: ${esc(m.nama_musim)} ${esc(m.nama_varietas)}</td></tr>
            <tr><th>Luas Lahan Hektar</th><td>: ${Number(m.luas_lahan).toLocaleString('id-ID')} Hektar</td></tr>
            <tr><th>Tanggal Tanam</th><td>: ${tglIndo(m.tanggal_mulai)}</td></tr>
            <tr><th>Tanggal Panen</th><td>: ${tglIndo(m.tanggal_panen)}</td></tr>
            <tr><th>Hasil Panen</th><td>: ${Number(m.hasil_panen).toLocaleString('id-ID')} kg</td></tr>
            <tr><th>Status</th><td>: ${m.status === 'Aktif' ? 'Masa Tanam' : 'Selesai'}</td></tr>
            <tr><td colspan="2"><hr></td></tr>
            <tr><th>Total Pengeluaran</th><td>: Rp. ${Number(r.total_pengeluaran).toLocaleString('id-ID')}</td></tr>
            <tr><th>Total Pendapatan</th><td>: Rp. ${Number(r.total_pendapatan).toLocaleString('id-ID')}</td></tr>
            <tr><th>Keuntungan</th><td>: Rp. ${Number(r.keuntungan).toLocaleString('id-ID')}</td></tr>
        </table>`;
}

document.getElementById('formMusim').addEventListener('submit', function (e) {
    e.preventDefault();
    this.classList.add('was-validated');
    if (!this.checkValidity()) return;

    const id = document.getElementById('musim_id').value;
    const url = BASE_URL + 'siklus-tanam/' + (id ? 'update/' + id : 'create');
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

function kirimAksi(url) {
    fetch(url, { method: 'POST' })
        .then(res => res.json())
        .then(data => Swal.fire(data.status === 'success' ? 'Berhasil' : 'Gagal', data.message, data.status)
            .then(() => data.status === 'success' && location.reload()))
        .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
}

function tandaiSelesai(id) {
    Swal.fire({
        title: 'Tandai musim ini selesai?',
        text: 'Stok gudang akan otomatis bertambah sesuai hasil panen.',
        icon: 'question', showCancelButton: true,
        confirmButtonText: 'Ya, Selesai', cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) kirimAksi(BASE_URL + 'siklus-tanam/selesai/' + id);
    });
}

function hapusMusim(id) {
    Swal.fire({
        title: 'Hapus data musim tanam ini?',
        text: 'Data biaya & stok terkait ikut terhapus.',
        icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Ya, Hapus', confirmButtonColor: '#dc3545', cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) kirimAksi(BASE_URL + 'siklus-tanam/delete/' + id);
    });
}
</script>
<?= $this->endSection() ?>
