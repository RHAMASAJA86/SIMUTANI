<?php

namespace App\Controllers;

use App\Libraries\Auth;
use App\Models\UserModel;
use Throwable;

class Pengaturan extends BaseController
{
    public function index()
    {
        return view('pages/pengaturan', ['pageTitle' => 'Pengaturan']);
    }

    public function updateNama()
    {
        $auth     = new Auth();
        $nama     = trim((string) $this->request->getPost('nama'));
        $username = trim((string) $this->request->getPost('username'));

        if ($nama === '' || $username === '') {
            return $this->json(false, 'Nama dan username tidak boleh kosong.');
        }

        try {
            $users = new UserModel();
            // Cek username dulu (lempar RuntimeException kalau sudah dipakai) sebelum menyimpan apa pun.
            $users->updateUsername($auth->id(), $username);
            $users->updateNama($auth->id(), $nama);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        $auth->refresh(['nama' => $nama, 'username' => $username]);

        return $this->json(true, 'Nama dan username berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $lama = (string) $this->request->getPost('password_lama');
        $baru = (string) $this->request->getPost('password_baru');

        if ($lama === '' || $baru === '') {
            return $this->json(false, 'Semua field password wajib diisi.');
        }
        if (strlen($baru) < 6) {
            return $this->json(false, 'Password baru minimal 6 karakter.');
        }

        try {
            (new UserModel())->updatePassword((new Auth())->id(), $lama, $baru);
        } catch (Throwable $e) {
            return $this->jsonError($e); // termasuk "Password lama tidak sesuai."
        }

        return $this->json(true, 'Password berhasil diperbarui.');
    }

    public function updateKeamanan()
    {
        $pertanyaan = trim((string) $this->request->getPost('pertanyaan_keamanan'));
        $jawaban    = trim((string) $this->request->getPost('jawaban_keamanan'));

        if ($pertanyaan === '' || $jawaban === '') {
            return $this->json(false, 'Pertanyaan dan jawaban keamanan wajib diisi.');
        }

        try {
            $ok = (new UserModel())->updatePertanyaanKeamanan((new Auth())->id(), $pertanyaan, $jawaban);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Pertanyaan keamanan berhasil disimpan.' : 'Gagal menyimpan pertanyaan keamanan.');
    }
}