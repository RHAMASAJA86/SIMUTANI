<?php
$currentUser = session('user') ?? [];
$fotoPath    = FCPATH . 'assets/img/profile.png';
$fotoVersion = is_file($fotoPath) ? filemtime($fotoPath) : time();
?>
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link hamburger" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup menu">
                    <span class="hamburger-box">
                        <span class="hamburger-bar"></span>
                        <span class="hamburger-bar"></span>
                        <span class="hamburger-bar"></span>
                    </span>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                    <img src="<?= base_url('assets/img/profile.png') ?>?v=<?= $fotoVersion ?>" alt="Foto Profil"
                         class="rounded-circle me-2" style="width:32px; height:32px; object-fit:cover;">
                    <span class="d-none d-md-inline"><?= esc($currentUser['nama'] ?? '') ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= base_url('profil') ?>"><i class="bi bi-image me-2"></i>Profil</a></li>
                    <li><a class="dropdown-item" href="<?= base_url('pengaturan') ?>"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>