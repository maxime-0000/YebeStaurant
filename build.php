<?php
declare(strict_types=1);

use App\Controllers\PageController;

$config = require __DIR__ . '/app/config/config.php';
$outputDirectory = __DIR__ . '/docs';
$assetDirectory = $outputDirectory . '/assets';

require_once __DIR__ . '/app/core/View.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/models/PageModel.php';
require_once __DIR__ . '/app/controllers/PageController.php';

foreach ([$outputDirectory, $assetDirectory] as $directory) {
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Impossible de créer le dossier : ' . $directory);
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
    $html = (string) ob_get_clean();
    $html = str_replace(array_keys($urlReplacements), array_values($urlReplacements), $html);

    if (file_put_contents($outputDirectory . '/' . $page['file'], $html) === false) {
        throw new RuntimeException('Impossible de générer la page : ' . $page['file']);
    }
}

if (!copy(__DIR__ . '/public/assets/style.css', $assetDirectory . '/style.css')) {
    throw new RuntimeException('Impossible de copier la feuille de style.');
}

copy(__DIR__ . '/404.html', $outputDirectory . '/404.html');

$siteUrl = rtrim($config['site_url'], '/');
$siteHost = parse_url($siteUrl, PHP_URL_HOST);
$sitemapEntries = [];

foreach ($config['pages'] as $page) {
    $path = $page['slug'] === 'home' ? '/' : '/' . $page['file'];
    $sitemapEntries[] = '    <url><loc>' . $siteUrl . $path . '</loc></url>';
}

$sitemap = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
    . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
    . implode("\n", $sitemapEntries)
    . "\n</urlset>\n";

file_put_contents($outputDirectory . '/sitemap.xml', $sitemap);
file_put_contents(
    $outputDirectory . '/robots.txt',
    "User-agent: *\nAllow: /\n\nSitemap: " . $siteUrl . "/sitemap.xml\n"
);
file_put_contents($outputDirectory . '/CNAME', $siteHost . PHP_EOL);
file_put_contents($outputDirectory . '/.nojekyll', '');

echo 'Génération terminée : les pages statiques sont dans docs/.' . PHP_EOL;
