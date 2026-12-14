<?php

declare(strict_types=1);

$config = require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/View.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/models/PageModel.php';
require_once __DIR__ . '/../app/controllers/PageController.php';

use App\Controllers\PageController;

$pageSlug = $_GET['page'] ?? 'home';
$allowedPages = $config['pages'] ?? [];

if (!array_key_exists($pageSlug, $allowedPages)) {
    $pageSlug = 'home';
}

$controller = new PageController();
$controller->show($pageSlug);
