<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Pengganti Auth::requireLogin() di aplikasi lama.
 * - Request AJAX/POST  -> balas JSON "Sesi berakhir"
 * - Request biasa      -> redirect ke /login
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->has('user')) {
            return null;
        }

        $wantsJson = $request->isAJAX() || strtolower($request->getMethod()) === 'post';
        if ($wantsJson) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => 'error', 'message' => 'Sesi berakhir, silakan login kembali.']);
        }

        return redirect()->to('login');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}