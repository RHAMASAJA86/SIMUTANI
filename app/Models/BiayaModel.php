<?php

namespace App\Models;

use CodeIgniter\Model;

class BiayaModel extends Model
{
    protected $table         = 'biaya';
    protected $primaryKey    = 'id_biaya';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_musim', 'tanggal', 'kategori', 'deskripsi', 'nominal'];

    public const KATEGORI = ['Pengolahan Tanah', 'Benih', 'Pupuk', 'Pestisida', 'Tenaga Kerja', 'Panen', 'Lain-lain'];

    /** Daftar biaya + nama musim. $bulan format 'Y-m' (null = semua). */
    public function getAll(?int $idMusim = null, ?string $bulan = null, ?int $limit = null): array
    {
        $sql    = 'SELECT b.*, m.nama_musim, v.nama_varietas FROM biaya b JOIN musim_tanam m ON m.id_musim = b.id_musim LEFT JOIN varietas v ON v.id_varietas = m.id_varietas WHERE 1=1';
        $params = [];

        if (! empty($idMusim)) {
            $sql .= ' AND b.id_musim = ?';
            $params[] = $idMusim;
        }
        if (! empty($bulan)) {
            $sql .= " AND DATE_FORMAT(b.tanggal, '%Y-%m') = ?";
            $params[] = $bulan;
        }
        $sql .= ' ORDER BY b.tanggal DESC, b.id_biaya DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getTotalBulan(string $bulan): float
    {
        $row = $this->db->query(
            "SELECT IFNULL(SUM(nominal),0) AS total FROM biaya WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?",
            [$bulan]
        )->getRowArray();

        return (float) $row['total'];
    }

    public function getTotalByKategori(string $kategori, string $bulan): float
    {
        $row = $this->db->query(
            "SELECT IFNULL(SUM(nominal),0) AS total FROM biaya WHERE kategori = ? AND DATE_FORMAT(tanggal,'%Y-%m') = ?",
            [$kategori, $bulan]
        )->getRowArray();

        return (float) $row['total'];
    }

    /**
     * Line chart "Analisis Pengeluaran" di dashboard.
     * Tgl 1-7 = Minggu 1, 8-14 = Minggu 2, 15-21 = Minggu 3, 22-akhir = Minggu 4.
     */
    public function getAnalisisMingguan(string $bulan): array
    {
        $rows = $this->db->query(
            "SELECT LEAST(CEIL(DAY(tanggal)/7),4) AS minggu, SUM(nominal) AS total
               FROM biaya WHERE DATE_FORMAT(tanggal,'%Y-%m') = ? GROUP BY minggu",
            [$bulan]
        )->getResultArray();

        $hasil = ['Minggu 1' => 0, 'Minggu 2' => 0, 'Minggu 3' => 0, 'Minggu 4' => 0];
        foreach ($rows as $row) {
            $hasil['Minggu ' . (int) $row['minggu']] = (float) $row['total'];
        }

        return $hasil;
    }
}
