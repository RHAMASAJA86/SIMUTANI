<?php

namespace App\Controllers;

use App\Models\BiayaModel;
use App\Models\MusimTanamModel;
use Throwable;

class CatatBiaya extends BaseController
{
    private BiayaModel $biaya;

    public function __construct()
    {
        $this->biaya = new BiayaModel();
    }

    public function index()
    {
        $kategoriFilter = (string) $this->request->getGet('kategori');
        $bulan          = (string) ($this->request->getGet('bulan') ?: date('Y-m'));
        // Tanpa parameter bulan (buka dari menu) = tampilkan semua data
        $semua          = $this->request->getGet('semua') !== null || $this->request->getGet('bulan') === null;

        $daftarBiaya = $this->biaya->getAll(null, $semua ? null : $bulan);
        // Angka di card mengikuti data yang ditampilkan (bulan terpilih / semua)
        $totalBiaya       = array_sum(array_column($daftarBiaya, 'nominal'));
        $biayaPupuk       = 0;
        $biayaTenagaKerja = 0;
        foreach ($daftarBiaya as $b) {
            if ($b['kategori'] === 'Pupuk') {
                $biayaPupuk += $b['nominal'];
            } elseif ($b['kategori'] === 'Tenaga Kerja') {
                $biayaTenagaKerja += $b['nominal'];
            }
        }

        if ($kategoriFilter !== '') {
            $daftarBiaya = array_values(array_filter($daftarBiaya, static fn ($b) => $b['kategori'] === $kategoriFilter));
        }

        return view('pages/catat_biaya', [
            'pageTitle'          => 'Catat Biaya',
            'kategoriList'       => BiayaModel::KATEGORI,
            'kategoriFilter'     => $kategoriFilter,
            'bulan'              => $bulan,
            'semua'              => $semua,
            'daftarBiaya'        => $daftarBiaya,
            'totalBiaya'         => $totalBiaya,
            'biayaPupuk'         => $biayaPupuk,
            'biayaTenagaKerja'   => $biayaTenagaKerja,
            'daftarMusim'        => (new MusimTanamModel())->getAll(),
        ]);
    }

    /** Validasi bersama untuk create & update. Return [data, pesanError]. */
    private function ambilInput(): array
    {
        $idMusim  = (int) $this->request->getPost('id_musim');
        $tanggal  = (string) $this->request->getPost('tanggal');
        $kategori = (string) $this->request->getPost('kategori');
        $nominal  = parse_angka($this->request->getPost('nominal'));

        if ($idMusim <= 0 || $tanggal === '' || ! in_array($kategori, BiayaModel::KATEGORI, true)) {
            return [null, 'Musim tanam, tanggal, dan kategori wajib diisi dengan benar.'];
        }
        if ($nominal <= 0) {
            return [null, 'Nominal harus lebih dari 0.'];
        }

        return [[
            'id_musim'  => $idMusim,
            'tanggal'   => $tanggal,
            'kategori'  => $kategori,
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'nominal'   => $nominal,
        ], null];
    }

    public function create()
    {
        [$data, $error] = $this->ambilInput();
        if ($error) {
            return $this->json(false, $error);
        }

        try {
            $ok = $this->biaya->insert($data) !== false;
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Biaya berhasil ditambahkan.' : 'Gagal menyimpan data biaya.');
    }

    public function update(int $id)
    {
        [$data, $error] = $this->ambilInput();
        if ($error) {
            return $this->json(false, $error);
        }

        try {
            $ok = $this->biaya->update($id, $data);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Biaya berhasil diperbarui.' : 'Gagal menyimpan data biaya.');
    }

    public function delete(int $id)
    {
        try {
            $ok = $this->biaya->delete($id);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json((bool) $ok, $ok ? 'Biaya berhasil dihapus.' : 'Gagal menghapus biaya.');
    }
}