<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;
use Throwable;

/**
 * BaseController: helper bersama semua controller.
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    protected $helpers = ['url', 'form', 'agritech'];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);
    }

    /** Balasan JSON seragam: {status, message} - format sama dengan actions/*.php di aplikasi lama. */
    protected function json(bool $sukses, string $pesan, array $extra = []): ResponseInterface
    {
        return $this->response->setJSON(array_merge([
            'status'  => $sukses ? 'success' : 'error',
            'message' => $pesan,
        ], $extra));
    }

    /**
     * RuntimeException = pesan bisnis (mis. "Stok tidak mencukupi") -> tampilkan apa adanya.
     * Error lain (DB, dll) -> dicatat di log, user hanya lihat pesan umum.
     */
    protected function jsonError(Throwable $e): ResponseInterface
    {
        if ($e instanceof RuntimeException) {
            return $this->json(false, $e->getMessage());
        }

        log_message('error', '{class}: {message}', ['class' => $e::class, 'message' => $e->getMessage()]);

        return $this->json(false, ENVIRONMENT === 'production' ? 'Terjadi kesalahan pada server.' : $e->getMessage());
    }
}