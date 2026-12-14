<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\PageModel;

final class PageController extends Controller
{
    private PageModel $model;

    public function __construct(?PageModel $model = null)
    {
        $this->model = $model ?? new PageModel();
    }

    public function show(string $slug): void
    {
        $page = $this->model->getPage($slug);

        if ($page === null) {
            header('HTTP/1.1 404 Not Found');
            $this->view('errors/404', ['page' => ['title' => 'Page introuvable']]);
            return;
        }

        $this->view('pages/' . $slug, ['page' => $page]);
    }
}
