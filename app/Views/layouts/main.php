<?php
/**
 * Layout utama (pengganti includes/header.php + navbar.php + sidebar.php + footer.php).
 * Dipakai lewat: $this->extend('layouts/main') di setiap halaman.
 * Section: 'content' (isi halaman) dan 'scripts' (JS khusus halaman).
 */
$pageTitle = $pageTitle ?? 'SIMUTANI';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($pageTitle) ?> | SIMUTANI</title>

    <link rel="icon" href="<?= base_url('assets/img/iconDaun.png') ?>">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AdminLTE 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4/dist/css/adminlte.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <?= $this->include('layouts/navbar') ?>
    <?= $this->include('layouts/sidebar') ?>

    <?= $this->renderSection('content') ?>

    <footer class="app-footer">
        <strong>Copyright <?= date('Y') ?> SIMUTANI.</strong>
    </footer>
</div><!-- /.app-wrapper -->

<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE 4 -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4/dist/js/adminlte.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Custom JS -->
<script src="<?= base_url('assets/js/custom.js') ?>"></script>

<script>
const BASE_URL = '<?= base_url() ?>'.replace(/\/?$/, '/');

document.querySelectorAll('.logout-link').forEach(function (el) {
    el.addEventListener('click', function (e) {
        e.preventDefault();
        const url = this.getAttribute('href');
        Swal.fire({
            title: 'Apakah Anda yakin ingin keluar?',
            text: 'Terima kasih telah menggunakan aplikasi ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#28a745'
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>