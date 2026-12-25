<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Pengganti admin.php di aplikasi lama. Jalankan: php spark db:seed AdminSeeder */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $users = $this->db->table('users');

        if ($users->where('username', 'admin')->countAllResults() > 0) {
            echo "User 'admin' sudah ada, dilewati.\n";

            return;
        }

        $users->insert([
            'nama'     => 'Administrator',
            'username' => 'admin',
            'password' => password_hash('admin', PASSWORD_DEFAULT),
            'role'     => 'admin',
        ]);
        echo "User 'admin' (password: admin) dibuat. Segera ganti password lewat menu Pengaturan.\n";
    }
}