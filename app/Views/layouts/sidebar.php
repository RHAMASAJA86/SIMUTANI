<?php
$segmen = service('uri')->getSegment(1);

$menu = [
    ['dashboard',    'dashboard',    'bi-speedometer2',      'Dashboard'],
    ['siklus-tanam', 'siklus-tanam', 'bi-calendar2-week',    'Siklus Tanam'],
    ['catat-biaya',  'catat-biaya',  'bi-cash-coin',         'Catat Biaya'],
    ['stok-gudang',  'stok-gudang',  'bi-building',          'Stok Gudang'],
    ['penjualan',    'penjualan',    'bi-cart-check',        'Penjualan'],
    ['laporan',      'laporan',      'bi-file-earmark-text', 'Laporan'],
];
?>
<aside class="app-sidebar bg-success shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="<?= base_url('dashboard') ?>" class="brand-link">
            <img src="<?= base_url('assets/img/iconSimutaniPutih.png') ?>" alt="Logo Agritech" style="height: 50px;">
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <?php foreach ($menu as [$kunci, $url, $ikon, $label]): ?>
                    <li class="nav-item">
                        <a href="<?= base_url($url) ?>" class="nav-link <?= $segmen === $kunci ? 'active' : '' ?>">
                            <i class="nav-icon bi <?= $ikon ?>"></i>
                            <p><?= $label ?></p>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item">
                    <a href="<?= base_url('logout') ?>" class="nav-link logout-link">
                        <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Keluar</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>