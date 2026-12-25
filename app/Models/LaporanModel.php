<?php

namespace App\Models;

use CodeIgniter\Model;

/** Model khusus query laporan (read-only), dipakai halaman Laporan & Siklus Panen. */
class LaporanModel extends Model
{
    protected $table      = 'musim_tanam';
    protected $primaryKey = 'id_musim';
    protected $returnType = 'array';

    /** Ringkasan satu musim, atau semua musim jika $idMusim null. */
    public function getRingkasan(?int $idMusim = null): array
    {
        if (! empty($idMusim)) {
            $row = $this->db->query(
                'SELECT m.id_musim, m.nama_musim,
                        IFNULL((SELECT SUM(nominal) FROM biaya WHERE id_musim = m.id_musim), 0) AS total_pengeluaran,
                        IFNULL((SELECT SUM(total) FROM penjualan WHERE id_musim = m.id_musim), 0) AS total_pendapatan
                   FROM musim_tanam m WHERE m.id_musim = ?',
                [$idMusim]
            )->getRowArray();

            if (! $row) {
                return ['id_musim' => $idMusim, 'nama_musim' => '-', 'total_pengeluaran' => 0, 'total_pendapatan' => 0, 'keuntungan' => 0];
            }

            $row['total_pengeluaran'] = (float) $row['total_pengeluaran'];
            $row['total_pendapatan']  = (float) $row['total_pendapatan'];
            $row['keuntungan']        = $row['total_pendapatan'] - $row['total_pengeluaran'];

            return $row;
        }

        $pengeluaran = (float) $this->db->query('SELECT IFNULL(SUM(nominal),0) AS total FROM biaya')->getRowArray()['total'];
        $pendapatan  = (float) $this->db->query('SELECT IFNULL(SUM(total),0) AS total FROM penjualan')->getRowArray()['total'];

        return [
            'nama_musim'        => 'Semua Musim',
            'total_pengeluaran' => $pengeluaran,
            'total_pendapatan'  => $pendapatan,
            'keuntungan'        => $pendapatan - $pengeluaran,
        ];
    }

    /** Pengeluaran, pendapatan, dan keuntungan untuk SETIAP musim (tanpa view v_laporan). */
    public function getRingkasanSemuaMusim(string $urut = 'DESC'): array
    {
        $urut = strtoupper($urut) === 'ASC' ? 'ASC' : 'DESC';

        return $this->db->query(
            "SELECT m.id_musim, m.nama_musim, m.tanggal_mulai, m.status, v.nama_varietas, v.gambar,
                    IFNULL(b.total_biaya, 0) AS total_pengeluaran,
                    IFNULL(p.total_jual, 0)  AS total_pendapatan,
                    IFNULL(p.total_jual, 0) - IFNULL(b.total_biaya, 0) AS keuntungan
               FROM musim_tanam m
               LEFT JOIN varietas v ON v.id_varietas = m.id_varietas
               LEFT JOIN (SELECT id_musim, SUM(nominal) AS total_biaya FROM biaya GROUP BY id_musim) b ON b.id_musim = m.id_musim
               LEFT JOIN (SELECT id_musim, SUM(total)   AS total_jual  FROM penjualan GROUP BY id_musim) p ON p.id_musim = m.id_musim
              ORDER BY m.id_musim {$urut}"
        )->getResultArray();
    }

    /** Detail biaya; semua musim jika $idMusim null. */
    public function getBiayaDetail(?int $idMusim = null): array
    {
        $sql    = 'SELECT b.*, m.nama_musim, m.tanggal_mulai, v.nama_varietas FROM biaya b JOIN musim_tanam m ON m.id_musim = b.id_musim LEFT JOIN varietas v ON v.id_varietas = m.id_varietas';
        $params = [];
        if ($idMusim) {
            $sql .= ' WHERE b.id_musim = ?';
            $params[] = $idMusim;
        }

        return $this->db->query($sql . ' ORDER BY b.tanggal DESC, b.id_biaya DESC', $params)->getResultArray();
    }

    /** Detail penjualan; semua musim jika $idMusim null. */
    public function getPenjualanDetail(?int $idMusim = null): array
    {
        $sql    = 'SELECT p.*, m.nama_musim, m.tanggal_mulai, v.nama_varietas FROM penjualan p JOIN musim_tanam m ON m.id_musim = p.id_musim LEFT JOIN varietas v ON v.id_varietas = m.id_varietas';
        $params = [];
        if ($idMusim) {
            $sql .= ' WHERE p.id_musim = ?';
            $params[] = $idMusim;
        }

        return $this->db->query($sql . ' ORDER BY p.tanggal DESC, p.id_penjualan DESC', $params)->getResultArray();
    }

    /** Rekap stok per musim: hasil panen, terjual, dan sisa stok di gudang. */
    public function getStokRekap(?int $idMusim = null): array
    {
        $sql = 'SELECT m.id_musim, m.nama_musim, m.tanggal_mulai, m.status, m.hasil_panen, v.nama_varietas,
                       IFNULL((SELECT SUM(jumlah_kg)   FROM penjualan   WHERE id_musim = m.id_musim), 0) AS terjual,
                       IFNULL((SELECT SUM(jumlah_stok) FROM stok_gudang WHERE id_musim = m.id_musim), 0) AS sisa_stok
                  FROM musim_tanam m LEFT JOIN varietas v ON v.id_varietas = m.id_varietas';
        $params = [];
        if ($idMusim) {
            $sql .= ' WHERE m.id_musim = ?';
            $params[] = $idMusim;
        }

        return $this->db->query($sql . ' ORDER BY m.id_musim DESC', $params)->getResultArray();
    }

    /** Bar chart pendapatan vs pengeluaran per minggu dalam satu bulan. */
    public function getGrafikMingguan(string $bulan, ?int $idMusim = null): array
    {
        $pendapatan  = [0, 0, 0, 0];
        $pengeluaran = [0, 0, 0, 0];

        $rowsP = $this->db->query(
            "SELECT LEAST(CEIL(DAY(tanggal)/7),4) AS minggu, SUM(total) AS total
               FROM penjualan WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?" . ($idMusim ? ' AND id_musim = ?' : '') . " GROUP BY minggu",
            $idMusim ? [$bulan, $idMusim] : [$bulan]
        )->getResultArray();
        foreach ($rowsP as $row) {
            $pendapatan[(int) $row['minggu'] - 1] = (float) $row['total'];
        }

        $rowsB = $this->db->query(
            "SELECT LEAST(CEIL(DAY(tanggal)/7),4) AS minggu, SUM(nominal) AS total
               FROM biaya WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?" . ($idMusim ? ' AND id_musim = ?' : '') . " GROUP BY minggu",
            $idMusim ? [$bulan, $idMusim] : [$bulan]
        )->getResultArray();
        foreach ($rowsB as $row) {
            $pengeluaran[(int) $row['minggu'] - 1] = (float) $row['total'];
        }

        return [
            'labels'      => ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
            'pendapatan'  => $pendapatan,
            'pengeluaran' => $pengeluaran,
        ];
    }
}
