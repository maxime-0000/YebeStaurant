<?php

declare(strict_types=1);

namespace App\Models;

final class PageModel
{
    private array $config;

    public function __construct()
    {
        $config = require __DIR__ . '/../config/config.php';
        $this->config = $config['pages'] ?? [];
    }

    public function getPage(string $slug): ?array
    {
        return $this->config[$slug] ?? null;
    }
}
