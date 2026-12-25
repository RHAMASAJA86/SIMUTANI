<?php

namespace App\Controllers;

use App\Models\BiayaModel;
use App\Models\MusimTanamModel;
use App\Models\PenjualanModel;
use App\Models\StokGudangModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $musimModel     = new MusimTanamModel();
        $biayaModel     = new BiayaModel();
        $stokModel      = new StokGudangModel();
        $penjualanModel = new PenjualanModel();

        $bulan = (string) ($this->request->getGet('bulan') ?: date('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = date('Y-m');
        }

        // Pie chart ringkasan siklus panen (enum status hanya Aktif/Selesai)
        $statusCount = ['Aktif' => 0, 'Selesai' => 0];
        foreach ($musimModel->getAll() as $m) {
            $statusCount[$m['status']] = ($statusCount[$m['status']] ?? 0) + 1;
        }

        // Aktivitas terbaru: gabungan biaya + penjualan, ambil 5 terbaru
        $aktivitas = [];
        foreach ($biayaModel->getAll(null, null, 5) as $b) {
            $aktivitas[] = [
                'tanggal' => $b['tanggal'],
                'teks'    => 'Mencatat biaya ' . $b['kategori'] . ' - ' . $b['deskripsi'],
            ];
        }
        foreach ($penjualanModel->getAll(null, 5) as $p) {
            $aktivitas[] = [
                'tanggal' => $p['tanggal'],
                'teks'    => 'Penjualan ke ' . $p['pembeli'] . ' sebanyak ' . number_format($p['jumlah_kg'], 0, ',', '.') . ' kg',
            ];
        }
        usort($aktivitas, static fn ($a, $b) => strcmp($b['tanggal'], $a['tanggal']));

        return view('pages/dashboard', [
            'pageTitle'            => 'Dashboard',
            'bulan'                => $bulan,
            'stokPerJenis'         => $stokModel->getStokPerJenis(),
            'totalHasilPanen'      => $musimModel->getTotalHasilPanen(),
            'totalPendapatanBulan' => $penjualanModel->getTotalBulan($bulan),
            'statusCount'          => $statusCount,
            'analisisMingguan'     => $biayaModel->getAnalisisMingguan($bulan),
            'aktivitas'            => array_slice($aktivitas, 0, 5),
        ]);
    }
}