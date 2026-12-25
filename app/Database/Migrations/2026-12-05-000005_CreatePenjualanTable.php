<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenjualanTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_penjualan' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_musim'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tanggal'      => ['type' => 'DATE'],
            'pembeli'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'jumlah_kg'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'harga_perkg'  => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'total'        => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
        ]);
        $this->forge->addKey('id_penjualan', true);
        $this->forge->addKey('id_musim');
        // Tidak cascade: MusimTanamModel::hapusMusim() menghapus penjualan secara manual (sama seperti app lama)
        $this->forge->addForeignKey('id_musim', 'musim_tanam', 'id_musim', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('penjualan', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('penjualan', true);
    }
}