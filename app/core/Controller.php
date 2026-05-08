<?php

declare(strict_types=1);

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = APP_ROOT . 'app/views/' . $view . '.php';

        if (!is_file($viewFile)) {
            http_response_code(404);
            echo 'View tidak ditemukan.';
            return;
        }

        require APP_ROOT . 'app/views/layouts/header.php';
        require $viewFile;
        require APP_ROOT . 'app/views/layouts/footer.php';
    }
}

