<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Pengaturan</h3>
            <p class="text-muted mb-0">Ubah nama dan password kamu.</p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-3 align-items-stretch">
                <div class="col-md-6 col-xl-4">
                    <div class="card settings-card h-100">
                        <div class="card-header"><h5 class="card-title mb-0">Ubah Nama</h5></div>
                        <div class="card-body d-flex flex-column">
                            <form id="formNama" class="settings-form">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" id="inputUsername" class="form-control"
                                           value="<?= esc(session('user.username')) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="<?= esc(session('user.nama')) ?>" required>
                                </div>
                                <button type="submit" class="btn btn-success mt-auto align-self-start">Simpan Nama</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card settings-card h-100">
                        <div class="card-header"><h5 class="card-title mb-0">Ubah Password</h5></div>
                        <div class="card-body d-flex flex-column">
                            <form id="formPassword" class="settings-form">
                                <div class="mb-3">
                                    <label class="form-label">Password Lama</label>
                                    <input type="password" name="password_lama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" name="password_baru" class="form-control" required minlength="6">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_konfirmasi" class="form-control" required minlength="6">
                                </div>
                                <button type="submit" class="btn btn-success mt-auto align-self-start">Simpan Password</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4">
                    <div class="card settings-card h-100">
                        <div class="card-header"><h5 class="card-title mb-0">Pertanyaan Keamanan</h5></div>
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted small">Dipakai untuk reset password lewat halaman "Lupa Password" kalau suatu saat lupa.</p>
                            <form id="formKeamanan" class="settings-form">
                                <div class="mb-3">
                                    <label class="form-label">Pilih Pertanyaan</label>
                                    <select name="pertanyaan_keamanan" class="form-select" required>
                                        <option value="">-- Pilih Pertanyaan --</option>
                                        <option value="Nama hewan peliharaan pertama Anda?">Nama hewan peliharaan pertama Anda?</option>
                                        <option value="Kota kelahiran Anda?">Kota kelahiran Anda?</option>
                                        <option value="Nama sekolah dasar Anda?">Nama sekolah dasar Anda?</option>
                                        <option value="Makanan favorit Anda?">Makanan favorit Anda?</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jawaban</label>
                                    <input type="text" name="jawaban_keamanan" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-success mt-auto align-self-start">Simpan Pertanyaan Keamanan</button>
                            </form>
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
document.getElementById('formNama').addEventListener('submit', function (e) {
    e.preventDefault();
    fetch(BASE_URL + 'pengaturan/update-nama', { method: 'POST', body: new FormData(this) })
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

document.getElementById('formPassword').addEventListener('submit', function (e) {
    e.preventDefault();
    const form = this;
    if (form.password_baru.value !== form.password_konfirmasi.value) {
        Swal.fire('Gagal', 'Konfirmasi password baru tidak cocok.', 'error');
        return;
    }

    fetch(BASE_URL + 'pengaturan/update-password', { method: 'POST', body: new FormData(form) })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire('Berhasil', data.message, 'success').then(() => form.reset());
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }
        })
        .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
});

document.getElementById('formKeamanan').addEventListener('submit', function (e) {
    e.preventDefault();
    fetch(BASE_URL + 'pengaturan/update-keamanan', { method: 'POST', body: new FormData(this) })
        .then(res => res.json())
        .then(data => Swal.fire(data.status === 'success' ? 'Berhasil' : 'Gagal', data.message, data.status))
        .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi.', 'error'));
});
</script>
<?= $this->endSection() ?>
