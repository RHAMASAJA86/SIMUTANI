<?php

namespace App\Controllers;

use App\Models\LaporanModel;
use App\Models\MusimTanamModel;
use Throwable;

class SiklusTanam extends BaseController
{
    /** Pilihan nama musim yang diizinkan. */
    private const JENIS = ['Padi', 'Jagung'];

    private MusimTanamModel $musim;

    public function __construct()
    {
        $this->musim = new MusimTanamModel();
    }

    /** Samakan huruf besar-kecil ke Padi/Jagung; null jika bukan salah satunya. */
    private function normalisasiNama(string $nama): ?string
    {
        foreach (self::JENIS as $jenis) {
            if (strcasecmp($nama, $jenis) === 0) {
                return $jenis;
            }
        }

        return null;
    }

    public function index()
    {
        $ringkasan = [];
        foreach ((new LaporanModel())->getRingkasanSemuaMusim() as $r) {
            $ringkasan[$r['id_musim']] = $r;
        }

        return view('pages/siklus_tanam', [
            'pageTitle'   => 'Siklus Tanam',
            'daftarMusim' => $this->musim->getAll(),
            'daftarVarietas' => $this->musim->getVarietas(),
            'ringkasan'   => $ringkasan,
        ]);
    }

    public function create()
    {
        $varietas = $this->musim->cariVarietas((int) $this->request->getPost('id_varietas'));
        $nama     = $varietas['jenis'] ?? '';
        $luas   = parse_angka($this->request->getPost('luas_lahan'));
        $mulai  = (string) $this->request->getPost('tanggal_mulai');
        $panen  = (string) $this->request->getPost('tanggal_panen');
        $status = in_array($this->request->getPost('status'), ['Aktif', 'Selesai'], true) ? $this->request->getPost('status') : 'Aktif';

        if ($nama === '' || $mulai === '' || $panen === '') {
            return $this->json(false, 'Nama musim, tanggal mulai, dan tanggal panen wajib diisi.');
        }
        if ($luas <= 0) {
            return $this->json(false, 'Luas lahan harus lebih dari 0.');
        }
        if ($mulai !== '' && $panen !== '' && $panen < $mulai) {
            return $this->json(false, 'Tanggal panen tidak boleh lebih awal dari tanggal mulai.');
        }

        try {
            $ok = $this->musim->insert([
                'id_varietas' => $varietas['id_varietas'],
                'nama_musim'    => $nama,
                'luas_lahan'    => $luas,
                'tanggal_mulai' => $mulai,
                'tanggal_panen' => $panen,
                'status'        => $status,
            ]) !== false;
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Musim tanam berhasil ditambahkan.' : 'Gagal menambahkan musim tanam.');
    }

    public function update(int $id)
    {
        $existing = $this->musim->find($id);
        if (! $existing) {
            return $this->json(false, 'Data musim tanam tidak ditemukan.');
        }

        $varietas = $this->musim->cariVarietas((int) $this->request->getPost('id_varietas'));
        $nama     = $varietas['jenis'] ?? '';
        $luas       = parse_angka($this->request->getPost('luas_lahan'));
        $mulai      = (string) $this->request->getPost('tanggal_mulai');
        $panen      = (string) $this->request->getPost('tanggal_panen');
        $hasilPanen = parse_angka($this->request->getPost('hasil_panen') ?? $existing['hasil_panen']);
        $status     = in_array($this->request->getPost('status'), ['Aktif', 'Selesai'], true) ? $this->request->getPost('status') : $existing['status'];

        if ($nama === '' || $mulai === '' || $panen === '') {
            return $this->json(false, 'Nama musim, tanggal mulai, dan tanggal panen wajib diisi.');
        }
        if ($luas <= 0) {
            return $this->json(false, 'Luas lahan harus lebih dari 0.');
        }

        try {
            $ok = $this->musim->update($id, [
                'id_varietas' => $varietas['id_varietas'],
                'nama_musim'    => $nama,
                'luas_lahan'    => $luas,
                'tanggal_mulai' => $mulai,
                'tanggal_panen' => $panen,
                'hasil_panen'   => $hasilPanen,
            ]);

            // Status diubah SETELAH hasil_panen tersimpan, supaya trigger trg_tambah_stok memakai nilai terbaru.
            if ($ok && $status !== $existing['status']) {
                if ($status === 'Selesai' && $existing['status'] === 'Aktif') {
                    $this->musim->updateStatus($id, 'Selesai');
                } elseif ($status === 'Aktif' && $existing['status'] === 'Selesai') {
                    // Revert tidak memicu trigger tambah stok; stok yang sudah ada tidak dipotong / tidak ganda.
                    $this->musim->updateStatus($id, 'Aktif');
                }
            }
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Musim tanam berhasil diperbarui.' : 'Gagal memperbarui musim tanam.');
    }

    /** Tombol cepat "Tandai Selesai" di tabel. */
    public function selesai(int $id)
    {
        $existing = $this->musim->find($id);
        if (! $existing) {
            return $this->json(false, 'Data musim tanam tidak ditemukan.');
        }

        try {
            $ok = $this->musim->updateStatus($id, 'Selesai');
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Musim tanam ditandai selesai. Stok gudang otomatis bertambah.' : 'Gagal menandai selesai.');
    }

    public function delete(int $id)
    {
        try {
            $ok = $this->musim->hapusMusim($id);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Musim tanam berhasil dihapus.' : 'Gagal menghapus musim tanam.');
    }
}