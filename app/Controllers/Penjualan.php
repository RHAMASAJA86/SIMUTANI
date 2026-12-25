<?php

namespace App\Controllers;

use App\Models\MusimTanamModel;
use App\Models\PenjualanModel;
use Throwable;

class Penjualan extends BaseController
{
    private PenjualanModel $penjualan;

    public function __construct()
    {
        $this->penjualan = new PenjualanModel();
    }

    public function index()
    {
        $musimFilter = (string) $this->request->getGet('id_musim');
        $bulan       = (string) ($this->request->getGet('bulan') ?: date('Y-m'));
        // Tanpa parameter bulan (buka dari menu) = tampilkan semua data
        $semua       = $this->request->getGet('semua') !== null || $this->request->getGet('bulan') === null;

        $daftar = $this->penjualan->getAll($semua ? null : $bulan);

        // Angka di card mengikuti data yang ditampilkan (bulan terpilih / semua)
        $totalPenjualan = array_sum(array_column($daftar, 'total'));
        $totalTransaksi = count($daftar);
        $totalKgTerjual = array_sum(array_column($daftar, 'jumlah_kg'));

        if ($musimFilter !== '') {
            $daftar = array_values(array_filter($daftar, static fn ($p) => (int) $p['id_musim'] === (int) $musimFilter));
        }

        return view('pages/penjualan', [
            'pageTitle'       => 'Penjualan',
            'musimFilter'     => $musimFilter,
            'bulan'           => $bulan,
            'daftarPenjualan' => $daftar,
            'semua'           => $semua,
            'totalPenjualan'  => $totalPenjualan,
            'totalTransaksi'  => $totalTransaksi,
            'totalKgTerjual'  => $totalKgTerjual,
            'daftarMusim'     => (new MusimTanamModel())->getAll(),
        ]);
    }

    private function ambilInput(): array
    {
        $idMusim    = (int) $this->request->getPost('id_musim');
        $tanggal    = (string) $this->request->getPost('tanggal');
        $pembeli    = trim((string) $this->request->getPost('pembeli'));
        $jumlahKg   = parse_angka($this->request->getPost('jumlah_kg'));
        $hargaPerKg = parse_angka($this->request->getPost('harga_perkg'));

        if ($idMusim <= 0 || $tanggal === '' || $pembeli === '') {
            return [null, 'Musim tanam, tanggal, dan nama pembeli wajib diisi.'];
        }
        if ($jumlahKg <= 0 || $hargaPerKg <= 0) {
            return [null, 'Jumlah kg dan harga per kg harus lebih dari 0.'];
        }

        return [[
            'id_musim'    => $idMusim,
            'tanggal'     => $tanggal,
            'pembeli'     => $pembeli,
            'jumlah_kg'   => $jumlahKg,
            'harga_perkg' => $hargaPerKg,
        ], null];
    }

    public function create()
    {
        [$data, $error] = $this->ambilInput();
        if ($error) {
            return $this->json(false, $error);
        }

        try {
            $ok = $this->penjualan->buat($data);
        } catch (Throwable $e) {
            return $this->jsonError($e); // termasuk pesan "Stok tidak mencukupi"
        }

        return $this->json($ok, $ok ? 'Penjualan berhasil ditambahkan.' : 'Gagal menyimpan data penjualan.');
    }

    public function update(int $id)
    {
        [$data, $error] = $this->ambilInput();
        if ($error) {
            return $this->json(false, $error);
        }

        try {
            $ok = $this->penjualan->ubah($id, $data);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Penjualan berhasil diperbarui.' : 'Gagal menyimpan data penjualan.');
    }

    public function delete(int $id)
    {
        try {
            $ok = $this->penjualan->hapus($id);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Penjualan berhasil dihapus, stok dikembalikan.' : 'Gagal menghapus penjualan.');
    }
}