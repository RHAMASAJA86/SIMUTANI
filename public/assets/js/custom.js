// File: assets/js/custom.js

/**
 * CodeIgniter 4: setiap request same-origin otomatis membawa token CSRF
 * (dari <meta name="csrf-token">) + header AJAX, jadi kode fetch() di
 * halaman tidak perlu diubah satu per satu.
 */
(function () {
    const asli = window.fetch.bind(window);
    window.fetch = function (input, init) {
        init = init || {};
        const url = typeof input === 'string' ? input : (input && input.url) || '';
        const sameOrigin = (url.startsWith('/') && !url.startsWith('//')) || url.startsWith(window.location.origin + '/');
        if (sameOrigin) {
            const meta = document.querySelector('meta[name="csrf-token"]');
            const headers = new Headers(init.headers || {});
            if (meta && !headers.has('X-CSRF-TOKEN')) headers.set('X-CSRF-TOKEN', meta.content);
            headers.set('X-Requested-With', 'XMLHttpRequest');
            if (!headers.has('Accept')) headers.set('Accept', 'application/json');
            init.headers = headers;
        }
        return asli(input, init);
    };
})();

document.addEventListener('DOMContentLoaded', function () {
    // Sinkronkan animasi hamburger dengan status sidebar (desktop & mobile)
    const burger = document.querySelector('.hamburger');
    if (burger) {
        const sinkron = function () {
            const mobile = window.matchMedia('(max-width: 991.98px)').matches;
            const buka = mobile
                ? document.body.classList.contains('sidebar-open')
                : !document.body.classList.contains('sidebar-collapse');
            // burger.classList.toggle('is-open', mobile && buka);
            burger.classList.toggle('is-open', mobile ? buka : !buka);
        };
        new MutationObserver(sinkron).observe(document.body, { attributes: true, attributeFilter: ['class'] });
        window.addEventListener('resize', sinkron);
        sinkron();
    }

    // Default input bulan (type="month") ke bulan berjalan kalau kosong
    document.querySelectorAll('input[type="month"]').forEach(function (input) {
        if (!input.value) {
            const now = new Date();
            input.value = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');
        }
    });

    // Tampilan angka ribuan otomatis untuk input nominal/harga (mengetik biasa,
    // value asli tanpa titik tetap dikirim lewat data-raw saat submit)
    document.querySelectorAll('input[data-format="rupiah"]').forEach(function (input) {
        input.addEventListener('input', function () {
            let raw = this.value.replace(/\D/g, '');
            this.dataset.raw = raw;
            this.value = raw ? Number(raw).toLocaleString('id-ID') : '';
        });
    });

    // Reset validasi Bootstrap tiap kali modal dibuka ulang
    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('hidden.bs.modal', function () {
            const form = modal.querySelector('form');
            if (form) form.classList.remove('was-validated');
        });
    });
});

/**
 * Helper submit form modal generik via fetch + SweetAlert2.
 * Dipakai kalau mau menyeragamkan pola AJAX di halaman baru.
 *
 * @param {string} url       endpoint actions/*.php?act=...
 * @param {HTMLFormElement} form
 * @param {Function} onSuccess dipanggil setelah user klik OK di alert sukses
 */
function submitFormAjax(url, form, onSuccess) {
    fetch(url, { method: 'POST', body: new FormData(form) })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire('Berhasil', data.message, 'success').then(() => {
                    if (typeof onSuccess === 'function') onSuccess();
                });
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }
        })
        .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi ke server.', 'error'));
}


function konfirmasiHapus(url, onSuccess) {
    Swal.fire({
        title: 'Hapus data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        confirmButtonColor: '#dc3545',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(url, { method: 'POST' })
                .then(res => res.json())
                .then(data => {
                    Swal.fire(data.status === 'success' ? 'Berhasil' : 'Gagal', data.message, data.status)
                        .then(() => { if (data.status === 'success' && typeof onSuccess === 'function') onSuccess(); });
                })
                .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan koneksi ke server.', 'error'));
        }
    });
}