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
            $this->view('errors/404', [
                'page' => [
                    'slug' => '404',
                    'file' => '404.html',
                    'title' => 'Page introuvable | Le Colzotto des Champs',
                    'description' => 'La page demandée n’existe pas ou a été déplacée.',
                ],
            ]);
            return;
        }

        $this->view('pages/' . $slug, ['page' => $page]);
    }
}
