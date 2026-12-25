<?php

namespace App\Controllers;

use App\Libraries\Auth as AuthLib;
use App\Models\UserModel;
use Throwable;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->to('login')->withInput()->with('error', 'Semua kolom wajib diisi.');
        }

        if (! (new AuthLib())->login($username, $password)) {
            return redirect()->to('login')->withInput()->with('error', 'Username atau password salah.');
        }

        return redirect()->to('dashboard');
    }

    public function logout()
    {
        (new AuthLib())->logout();

        return redirect()->to('login');
    }

    // ---------------- Lupa password (via pertanyaan keamanan) ----------------

    public function lupaPassword()
    {
        return view('auth/lupa_password');
    }

    public function getPertanyaan()
    {
        $username = trim((string) $this->request->getPost('username'));
        if ($username === '') {
            return $this->json(false, 'Username wajib diisi.');
        }

        try {
            $pertanyaan = (new UserModel())->getPertanyaanKeamanan($username);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        if (! $pertanyaan) {
            return $this->json(false, 'Username tidak ditemukan atau belum mengatur pertanyaan keamanan.');
        }

        return $this->json(true, 'OK', ['pertanyaan' => $pertanyaan]);
    }

    public function resetPassword()
    {
        $username = trim((string) $this->request->getPost('username'));
        $jawaban  = (string) $this->request->getPost('jawaban');
        $baru     = (string) $this->request->getPost('password_baru');

        if ($username === '' || $jawaban === '' || $baru === '') {
            return $this->json(false, 'Semua field wajib diisi.');
        }
        if (strlen($baru) < 6) {
            return $this->json(false, 'Password baru minimal 6 karakter.');
        }

        try {
            (new UserModel())->resetPasswordViaKeamanan($username, $jawaban, $baru);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json(true, 'Password berhasil direset. Silakan login dengan password baru.');
    }
}