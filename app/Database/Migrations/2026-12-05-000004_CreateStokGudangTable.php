<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokGudangTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_stok'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_musim'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jumlah_stok' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
        ]);
        $this->forge->addKey('id_stok', true);
        $this->forge->addKey('id_musim');
        $this->forge->addForeignKey('id_musim', 'musim_tanam', 'id_musim', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stok_gudang', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('stok_gudang', true);
    }
}