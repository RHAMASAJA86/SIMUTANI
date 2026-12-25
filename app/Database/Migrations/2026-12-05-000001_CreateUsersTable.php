<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_user'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'                => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'            => ['type' => 'VARCHAR', 'constraint' => 50],
            'password'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'                => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'admin'],
            'pertanyaan_keamanan' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'jawaban_keamanan'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id_user', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users', true); // true = IF NOT EXISTS (aman untuk DB lama)
    }

    public function down(): void
    {
        $this->forge->dropTable('users', true);
    }
}