<?php

namespace App\Controllers;

use Throwable;

class Profil extends BaseController
{
    public function index()
    {
        return view('pages/profil', ['pageTitle' => 'Profil']);
    }

    public function uploadFoto()
    {
        if (! extension_loaded('gd')) {
            return $this->json(false, 'Ekstensi GD belum aktif di server. Aktifkan dulu di php.ini.');
        }

        $file = $this->request->getFile('foto');
        if ($file === null) {
            return $this->json(false, 'File foto tidak ditemukan atau gagal diupload.');
        }
        if ($file->getError() === UPLOAD_ERR_INI_SIZE
            || $file->getError() === UPLOAD_ERR_FORM_SIZE
            || $file->getSize() > 2 * 1024 * 1024) {
            return $this->json(false, 'Ukuran file maksimal 2MB.');
        }
        if (! $file->isValid()) {
            return $this->json(false, 'File foto tidak ditemukan atau gagal diupload.');
        }

        // Dikonversi ke PNG asli supaya nama file tetap "profile.png" (dipakai sama untuk semua user, seperti app lama)
        $mime  = $file->getMimeType();
        $image = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($file->getTempName()),
            'image/png'               => @imagecreatefrompng($file->getTempName()),
            default                   => false,
        };

        if (! $image) {
            return $this->json(false, 'Format file harus JPG atau PNG.');
        }

        try {
            $ok = imagepng($image, FCPATH . 'assets/img/profile.png');
            imagedestroy($image);
        } catch (Throwable $e) {
            return $this->jsonError($e);
        }

        return $this->json($ok, $ok ? 'Foto profil berhasil diperbarui.' : 'Gagal menyimpan foto ke server.');
    }
}