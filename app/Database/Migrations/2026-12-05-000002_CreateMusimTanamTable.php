<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMusimTanamTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_musim'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_musim'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'luas_lahan'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'tanggal_mulai' => ['type' => 'DATE'],
            'tanggal_panen' => ['type' => 'DATE'],
            'hasil_panen'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Aktif', 'Selesai'], 'default' => 'Aktif'],
        ]);
        $this->forge->addKey('id_musim', true);
        $this->forge->createTable('musim_tanam', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('musim_tanam', true);
    }
}