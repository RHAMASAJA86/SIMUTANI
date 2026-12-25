<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;
use Throwable;

/**
 * Catatan perilaku trigger database (dibuat oleh migration CreateTriggers):
 *  - INSERT : trigger menghitung `total` dan mengurangi stok.
 *  - UPDATE / DELETE : trigger TIDAK jalan, jadi stok diurus manual di sini.
 */
class PenjualanModel extends Model
{
    protected $table         = 'penjualan';
    protected $primaryKey    = 'id_penjualan';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_musim', 'tanggal', 'pembeli', 'jumlah_kg', 'harga_perkg', 'total'];

    public function getAll(?string $bulan = null, ?int $limit = null): array
    {
        $sql    = 'SELECT p.*, m.nama_musim, v.nama_varietas FROM penjualan p JOIN musim_tanam m ON m.id_musim = p.id_musim LEFT JOIN varietas v ON v.id_varietas = m.id_varietas WHERE 1=1';
        $params = [];

        if (! empty($bulan)) {
            $sql .= " AND DATE_FORMAT(p.tanggal, '%Y-%m') = ?";
            $params[] = $bulan;
        }
        $sql .= ' ORDER BY p.tanggal DESC, p.id_penjualan DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function buat(array $data): bool
    {
        $stokTersedia = $this->getStokMusim((int) $data['id_musim']);
        if ((float) $data['jumlah_kg'] > $stokTersedia) {
            throw new RuntimeException('Stok tidak mencukupi. Stok tersedia: ' . $stokTersedia . ' kg.');
        }

        // `total` diisi trigger BEFORE INSERT, tapi dikirim juga supaya tetap benar
        // seandainya trigger tidak ada.
        $data['total'] = (float) $data['jumlah_kg'] * (float) $data['harga_perkg'];

        return $this->insert($data) !== false;
    }

    /** Kembalikan stok lama -> validasi stok musim baru -> hitung ulang total -> kurangi stok baru. */
    public function ubah(int $id, array $data): bool
    {
        $lama = $this->find($id);
        if (! $lama) {
            throw new RuntimeException('Data penjualan tidak ditemukan.');
        }

        $this->db->transBegin();

        try {
            $this->ubahStok((int) $lama['id_musim'], (float) $lama['jumlah_kg']);

            $stokTersedia = $this->getStokMusim((int) $data['id_musim']);
            if ((float) $data['jumlah_kg'] > $stokTersedia) {
                throw new RuntimeException('Stok tidak mencukupi. Stok tersedia: ' . $stokTersedia . ' kg.');
            }

            $data['total'] = (float) $data['jumlah_kg'] * (float) $data['harga_perkg'];
            $this->update($id, $data);

            $this->ubahStok((int) $data['id_musim'], -(float) $data['jumlah_kg']);

            $this->db->transCommit();

            return true;
        } catch (Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }

    /** Hapus penjualan + kembalikan stok yang tadinya dikurangi trigger saat INSERT. */
    public function hapus(int $id): bool
    {
        $lama = $this->find($id);
        if (! $lama) {
            throw new RuntimeException('Data penjualan tidak ditemukan.');
        }

        $this->db->transBegin();

        try {
            $this->delete($id);
            $this->ubahStok((int) $lama['id_musim'], (float) $lama['jumlah_kg']);

            $this->db->transCommit();

            return true;
        } catch (Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }
    }

    public function getTotalBulan(string $bulan): float
    {
        $row = $this->db->query(
            "SELECT IFNULL(SUM(total),0) AS total FROM penjualan WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?",
            [$bulan]
        )->getRowArray();

        return (float) $row['total'];
    }

    public function getJumlahTransaksiBulan(string $bulan): int
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total FROM penjualan WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?",
            [$bulan]
        )->getRowArray();

        return (int) $row['total'];
    }

    public function getTotalKgBulan(string $bulan): float
    {
        $row = $this->db->query(
            "SELECT IFNULL(SUM(jumlah_kg),0) AS total FROM penjualan WHERE DATE_FORMAT(tanggal,'%Y-%m') = ?",
            [$bulan]
        )->getRowArray();

        return (float) $row['total'];
    }

    private function getStokMusim(int $idMusim): float
    {
        $row = $this->db->query(
            'SELECT IFNULL(SUM(jumlah_stok),0) AS total FROM stok_gudang WHERE id_musim = ?',
            [$idMusim]
        )->getRowArray();

        return (float) $row['total'];
    }

    /** $delta positif = tambah stok, negatif = kurangi. Diterapkan ke baris stok_gudang terbaru musim tsb. */
    private function ubahStok(int $idMusim, float $delta): void
    {
        $row = $this->db->query(
            'SELECT id_stok FROM stok_gudang WHERE id_musim = ? ORDER BY id_stok DESC LIMIT 1',
            [$idMusim]
        )->getRowArray();

        if ($row) {
            $this->db->query(
                'UPDATE stok_gudang SET jumlah_stok = jumlah_stok + ? WHERE id_stok = ?',
                [$delta, $row['id_stok']]
            );
        }
    }
}
