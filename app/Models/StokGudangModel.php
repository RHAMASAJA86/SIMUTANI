<?php

namespace App\Models;

use CodeIgniter\Model;

class StokGudangModel extends Model
{
    protected $table         = 'stok_gudang';
    protected $primaryKey    = 'id_stok';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_musim', 'jumlah_stok'];

    public function getAllWithMusim(): array
    {
        return $this->select('stok_gudang.*, musim_tanam.nama_musim, varietas.nama_varietas')
            ->join('musim_tanam', 'musim_tanam.id_musim = stok_gudang.id_musim')
            ->join('varietas', 'varietas.id_varietas = musim_tanam.id_varietas', 'left')
            ->orderBy('stok_gudang.id_stok', 'DESC')
            ->findAll();
    }

    public function getStokSaatIni(): float
    {
        $row = $this->selectSum('jumlah_stok', 'total')->first();

        return (float) ($row['total'] ?? 0);
    }

    /** Stok per jenis tanaman, dikenali dari kata "padi" / "jagung" pada nama musim. */
    public function getStokPerJenis(): array
    {
        $row = $this->db->query(
            "SELECT
                IFNULL(SUM(CASE WHEN LOWER(m.nama_musim) LIKE '%padi%'   THEN s.jumlah_stok END), 0) AS padi,
                IFNULL(SUM(CASE WHEN LOWER(m.nama_musim) LIKE '%jagung%' THEN s.jumlah_stok END), 0) AS jagung
               FROM stok_gudang s
               JOIN musim_tanam m ON m.id_musim = s.id_musim"
        )->getRowArray();

        return ['padi' => (float) $row['padi'], 'jagung' => (float) $row['jagung']];
    }
}
