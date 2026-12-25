<?php

namespace App\Models;

use CodeIgniter\Model;
use Throwable;

class MusimTanamModel extends Model
{
    protected $table         = 'musim_tanam';
    protected $primaryKey    = 'id_musim';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_musim', 'luas_lahan', 'tanggal_mulai', 'tanggal_panen', 'hasil_panen', 'status', 'id_varietas'];

    public function getVarietas(): array
    {
        return $this->db->table('varietas')->orderBy('id_varietas')->get()->getResultArray();
    }

    public function cariVarietas(int $id): ?array
    {
        return $this->db->table('varietas')->where('id_varietas', $id)->get()->getRowArray();
    }

    public function getAll(): array
    {
        return $this->select('musim_tanam.*, v.nama_varietas, v.gambar')
        ->join('varietas v', 'v.id_varietas = musim_tanam.id_varietas', 'left')
        ->orderBy('tanggal_mulai', 'DESC')->findAll();
    }

    public function getAktif(): array
    {
        return $this->where('status', 'Aktif')->orderBy('tanggal_mulai', 'DESC')->findAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->update($id, ['status' => $status]);
    }

    /**
     * Hapus musim + riwayat penjualannya dalam satu transaksi.
     * biaya & stok_gudang ikut terhapus otomatis (ON DELETE CASCADE di database).
     */
    public function hapusMusim(int $id): bool
    {
        $this->db->transBegin();

        try {
            $this->db->table('penjualan')->where('id_musim', $id)->delete();
            $this->db->table($this->table)->where('id_musim', $id)->delete();

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Gagal menghapus musim tanam.');
            }
            $this->db->transCommit();

            return true;
        } catch (Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }

    public function getTotalHasilPanen(): float
    {
        $row = $this->selectSum('hasil_panen', 'total')->first();

        return (float) ($row['total'] ?? 0);
    }
}