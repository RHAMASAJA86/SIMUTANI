<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Trigger yang dipakai aplikasi lama (logika bisnis ada di database):
 *   1. penjualan BEFORE INSERT : total = jumlah_kg * harga_perkg
 *   2. penjualan AFTER  INSERT : kurangi stok_gudang terbaru milik musim tsb
 *   3. musim_tanam AFTER UPDATE: saat status berubah menjadi 'Selesai', tambah stok = hasil_panen
 *
 * PENTING: trigger hanya dibuat jika tabel BELUM punya trigger untuk event tsb.
 * Jadi kalau Anda memakai database lama yang sudah punya trigger, migration ini
 * tidak akan menggandakannya (yang akan membuat stok berkurang 2x).
 */
class CreateTriggers extends Migration
{
    private function sudahAda(string $tabel, string $event): bool
    {
        return $this->db->query(
            'SELECT 1 FROM information_schema.TRIGGERS
              WHERE TRIGGER_SCHEMA = DATABASE() AND EVENT_OBJECT_TABLE = ? AND EVENT_MANIPULATION = ?',
            [$tabel, $event]
        )->getNumRows() > 0;
    }

    public function up(): void
    {
        if (! $this->sudahAda('penjualan', 'INSERT')) {
            $this->db->query(
                'CREATE TRIGGER trg_hitung_total BEFORE INSERT ON penjualan FOR EACH ROW
                 SET NEW.total = NEW.jumlah_kg * NEW.harga_perkg'
            );
            $this->db->query(
                'CREATE TRIGGER trg_kurangi_stok AFTER INSERT ON penjualan FOR EACH ROW
                 UPDATE stok_gudang SET jumlah_stok = jumlah_stok - NEW.jumlah_kg
                  WHERE id_musim = NEW.id_musim ORDER BY id_stok DESC LIMIT 1'
            );
        }

        if (! $this->sudahAda('musim_tanam', 'UPDATE')) {
            $this->db->query(
                "CREATE TRIGGER trg_tambah_stok AFTER UPDATE ON musim_tanam FOR EACH ROW
                 BEGIN
                     IF NEW.status = 'Selesai' AND OLD.status <> 'Selesai' THEN
                         INSERT INTO stok_gudang (id_musim, jumlah_stok) VALUES (NEW.id_musim, NEW.hasil_panen);
                     END IF;
                 END"
            );
        }
    }

    public function down(): void
    {
        $this->db->query('DROP TRIGGER IF EXISTS trg_hitung_total');
        $this->db->query('DROP TRIGGER IF EXISTS trg_kurangi_stok');
        $this->db->query('DROP TRIGGER IF EXISTS trg_tambah_stok');
    }
}