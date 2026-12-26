<?php

declare(strict_types=1);

namespace App\Controller;

class HealthController
{
    public function index(): void
    {
        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        echo json_encode(['status' => 'ok']);
    }
}
