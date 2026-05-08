<?php

declare(strict_types=1);

class Router
{
    public function dispatch(): void
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = BASE_URL;

        if ($base !== '' && strpos($path, $base) === 0) {
            $path = substr($path, strlen($base));
        }

        $route = trim($path, '/');

        if ($route === '' || $route === 'home') {
            (new HomeController())->index();
            return;
        }

        $this->notFound();
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>404</title><link rel="stylesheet" href="' . BASE_URL . '/assets/css/style.css"></head><body><main class="not-found"><h1>404</h1><p>Halaman tidak ditemukan.</p><a class="btn btn-primary" href="' . BASE_URL . '/">Kembali ke Beranda</a></main></body></html>';
    }
}

