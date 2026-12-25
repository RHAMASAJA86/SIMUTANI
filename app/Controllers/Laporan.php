<?php

namespace App\Controllers;

use App\Models\LaporanModel;
use App\Models\MusimTanamModel;

class Laporan extends BaseController
{
    public function index()
    {
        $laporan = new LaporanModel();

        $musimFilter = (string) $this->request->getGet('id_musim');
        $bulan       = (string) ($this->request->getGet('bulan') ?: date('Y-m'));
        $idMusim     = $musimFilter !== '' ? (int) $musimFilter : null;

        // Ringkasan siklus tanam: semua musim, atau hanya musim yang dipilih
        $siklus = $laporan->getRingkasanSemuaMusim();
        if ($idMusim) {
            $siklus = array_values(array_filter($siklus, static fn ($r) => (int) $r['id_musim'] === $idMusim));
        }

        return view('pages/laporan', [
            'pageTitle'           => 'Laporan',
            'musimFilter'         => $musimFilter,
            'bulan'               => $bulan,
            'ringkasan'           => $laporan->getRingkasan($idMusim),
            'grafik'              => $laporan->getGrafikMingguan($bulan, $idMusim),
            // Tanpa musim dipilih = tampilkan semua data
            'biayaDetail'         => $laporan->getBiayaDetail($idMusim),
            'penjualanDetail'     => $laporan->getPenjualanDetail($idMusim),
            'stokRekap'           => $laporan->getStokRekap($idMusim),
            'semuaMusimRingkasan' => $siklus,
            'daftarMusim'         => (new MusimTanamModel())->getAll(),
        ]);
    }
}