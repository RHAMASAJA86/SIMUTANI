<?php

namespace App\Controllers;

use App\Models\MusimTanamModel;
use App\Models\StokGudangModel;
use Throwable;

class StokGudang extends BaseController
{
    private StokGudangModel $stok;

    public function __construct()
    {
        $this->stok = new StokGudangModel();
    }

    public function index()
    {
        return view('pages/stok_gudang', [
            'pageTitle'   => 'Stok Gudang',
            'daftarStok'  => $this->stok->getAllWithMusim(),
            'stokSaatIni' => $this->stok->getStokSaatIni(),
            'daftarMusim' => (new MusimTanamModel())->getAll(),
        ]);
    }


    /**
     * Stok satu musim tidak boleh melebihi hasil panennya.
     * $kecualiId = id_stok yang sedang diedit (tidak ikut dihitung). Return pesan error atau null jika aman.
     */
    private function cekBatasStok(int $idMusim, float $jumlah, ?int $kecualiId = null): ?string
    {
        $musim = (new MusimTanamModel())->find($idMusim);
        if (! $musim) {
            return 'Musim tanam tidak ditemukan.';
        }

        $hasilPanen = (float) $musim['hasil_panen'];
        if ($hasilPanen <= 0) {
            return 'Musim "' . $musim['nama_musim'] . '" belum punya hasil panen. Isi hasil panen di menu Siklus Tanam terlebih dahulu.';
        }

        $builder = $this->stok->selectSum('jumlah_stok', 'total')->where('id_musim', $idMusim);
        if ($kecualiId !== null) {
            $builder->where('id_stok !=', $kecualiId);
        }
        $stokLain = (float) ($builder->first()['total'] ?? 0);

        if ($stokLain + $jumlah > $hasilPanen + 0.0001) {
            $maks = max(0, $hasilPanen - $stokLain);

            return 'Stok melebihi hasil panen. Hasil panen ' . format_kg($hasilPanen) . ' kg, maksimal stok yang bisa diisi ' . format_kg($maks) . ' kg.';
        }

        return null;
    }

    public function create()
    {
        $idMusim    = (int) $this->request->getPost('id_musim');
        $jumlahStok = parse_angka($this->request->getPost('jumlah_stok'));

        if ($idMusim <= 0) {
            return $this->json(false, 'Musim tanam wajib dipilih.');
        }
        if ($jumlahStok < 0) {
            return $this->json(false, 'Jumlah stok tidak boleh negatif.');
        }

        if ($pesan = $this->cekBatasStok($idMusim, $jumlahStok)) {
            return $this->json(false, $pesan);
        }

        try {
            $ok = $this->stok->insert(['id_musim' => $idMusim, 'jumlah_stok' => $jumlahStok]) !== false;
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Stok berhasil ditambahkan.' : 'Gagal menambahkan stok.');
    }

    public function update(int $id)
    {
        $jumlahStok = parse_angka($this->request->getPost('jumlah_stok'));
        if ($jumlahStok < 0) {
            return $this->json(false, 'Jumlah stok tidak boleh negatif.');
        }

        $baris = $this->stok->find($id);
        if (! $baris) {
            return $this->json(false, 'Data stok tidak ditemukan.');
        }
        if ($pesan = $this->cekBatasStok((int) $baris['id_musim'], $jumlahStok, $id)) {
            return $this->json(false, $pesan);
        }

        try {
            $ok = $this->stok->update($id, ['jumlah_stok' => $jumlahStok]);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Stok berhasil diperbarui.' : 'Gagal memperbarui stok.');
    }

    public function delete(int $id)
    {
        try {
            $ok = $this->stok->delete($id);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json((bool) $ok, $ok ? 'Stok berhasil dihapus.' : 'Gagal menghapus stok.');
    }
}