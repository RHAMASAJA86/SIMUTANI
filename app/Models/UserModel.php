<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

/** Pengganti sebagian class Auth lama (bagian akses database). */
class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id_user';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'username', 'password', 'role', 'pertanyaan_keamanan', 'jawaban_keamanan'];

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    public function updateNama(int $id, string $nama): bool
    {
        return $this->update($id, ['nama' => $nama]);
    }

    public function updateUsername(int $id, string $usernameBaru): bool
    {
        $dipakai = $this->where('username', $usernameBaru)->where('id_user !=', $id)->first();
        if ($dipakai) {
            throw new RuntimeException('Username sudah dipakai, silakan pilih username lain.');
        }

        return $this->update($id, ['username' => $usernameBaru]);
    }

    public function updatePassword(int $id, string $passwordLama, string $passwordBaru): bool
    {
        $user = $this->find($id);
        if (! $user || ! password_verify($passwordLama, $user['password'])) {
            throw new RuntimeException('Password lama tidak sesuai.');
        }

        return $this->update($id, ['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);
    }

    public function getPertanyaanKeamanan(string $username): ?string
    {
        $row = $this->select('pertanyaan_keamanan')->where('username', $username)->first();
        if (! $row || empty($row['pertanyaan_keamanan'])) {
            return null;
        }

        return $row['pertanyaan_keamanan'];
    }

    public function resetPasswordViaKeamanan(string $username, string $jawaban, string $passwordBaru): bool
    {
        $user = $this->select('id_user, jawaban_keamanan')->where('username', $username)->first();
        if (! $user || empty($user['jawaban_keamanan'])) {
            throw new RuntimeException('Username tidak ditemukan atau pertanyaan keamanan belum diatur.');
        }

        if (! password_verify(strtolower(trim($jawaban)), $user['jawaban_keamanan'])) {
            throw new RuntimeException('Jawaban keamanan salah.');
        }

        return $this->update($user['id_user'], ['password' => password_hash($passwordBaru, PASSWORD_DEFAULT)]);
    }

    public function updatePertanyaanKeamanan(int $id, string $pertanyaan, string $jawaban): bool
    {
        return $this->update($id, [
            'pertanyaan_keamanan' => $pertanyaan,
            'jawaban_keamanan'    => password_hash(strtolower(trim($jawaban)), PASSWORD_DEFAULT),
        ]);
    }
}