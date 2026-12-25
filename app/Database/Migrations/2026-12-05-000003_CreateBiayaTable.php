<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBiayaTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_biaya'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_musim'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tanggal'   => ['type' => 'DATE'],
            'kategori'  => ['type' => 'ENUM', 'constraint' => ['Pengolahan Tanah', 'Benih', 'Pupuk', 'Pestisida', 'Tenaga Kerja', 'Panen', 'Lain-lain']],
            'deskripsi' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nominal'   => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
        ]);
        $this->forge->addKey('id_biaya', true);
        $this->forge->addKey('id_musim');
        // biaya ikut terhapus saat musim dihapus (sama seperti DB lama)
        $this->forge->addForeignKey('id_musim', 'musim_tanam', 'id_musim', 'CASCADE', 'CASCADE');
        $this->forge->createTable('biaya', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('biaya', true);
    }
}