<?php
declare(strict_types=1);

use App\Controllers\PageController;

$config = require __DIR__ . '/app/config/config.php';
$siteUrl = rtrim($config['site_url'], '/');
$siteHost = parse_url($siteUrl, PHP_URL_HOST);
$outputDirectories = [__DIR__, __DIR__ . '/docs'];

require_once __DIR__ . '/app/core/View.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/models/PageModel.php';
require_once __DIR__ . '/app/controllers/PageController.php';

foreach ($outputDirectories as $directory) {
    $assetDirectory = $directory . '/assets';

    foreach ([$directory, $assetDirectory] as $path) {
        if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
            throw new RuntimeException('Impossible de créer le dossier : ' . $path);
        }
    }
}

$GLOBALS['staticBuild'] = true;
$controller = new PageController();
$urlReplacements = [];

foreach ($config['pages'] as $slug => $page) {
    $urlReplacements['href="?page=' . $slug . '"'] = 'href="./' . ($slug === 'home' ? '' : $page['file']) . '"';
}

foreach ($config['pages'] as $slug => $page) {
    ob_start();
    $controller->show($slug);
    $html = str_replace(
        array_keys($urlReplacements),
        array_values($urlReplacements),
        (string) ob_get_clean()
    );

    foreach ($outputDirectories as $directory) {
        if (file_put_contents($directory . '/' . $page['file'], $html) === false) {
            throw new RuntimeException('Impossible de générer la page : ' . $page['file']);
        }
    }
}

ob_start();
$controller->show('page-inconnue');
$notFoundPage = str_replace(
    array_keys($urlReplacements),
    array_values($urlReplacements),
    (string) ob_get_clean()
);

$sitemapEntries = [];
foreach ($config['pages'] as $page) {
    $path = $page['slug'] === 'home' ? '/' : '/' . $page['file'];
    $sitemapEntries[] = '    <url><loc>' . $siteUrl . $path . '</loc></url>';
}

$sitemap = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
    . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
    . implode("\n", $sitemapEntries)
    . "\n</urlset>\n";
$robots = "User-agent: *\nAllow: /\n\nSitemap: " . $siteUrl . "/sitemap.xml\n";

foreach ($outputDirectories as $directory) {
    if (!copy(__DIR__ . '/public/assets/style.css', $directory . '/assets/style.css')) {
        throw new RuntimeException('Impossible de copier la feuille de style.');
    }

    if (!copy(__DIR__ . '/public/assets/colzotto-illustration.svg', $directory . '/assets/colzotto-illustration.svg')) {
        throw new RuntimeException('Impossible de copier l’illustration du colzotto.');
    }

    file_put_contents($directory . '/404.html', $notFoundPage);
    file_put_contents($directory . '/sitemap.xml', $sitemap);
    file_put_contents($directory . '/robots.txt', $robots);
    file_put_contents($directory . '/CNAME', $siteHost);
}

file_put_contents(__DIR__ . '/docs/.nojekyll', '');

echo 'Génération terminée : pages statiques créées à la racine et dans docs/.' . PHP_EOL;
