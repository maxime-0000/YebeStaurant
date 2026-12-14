<?php
declare(strict_types=1);

$pageMeta = $page ?? [
    'slug' => 'home',
    'file' => 'index.html',
    'title' => 'Le Colzotto des Champs',
    'description' => 'Le colzotto des champs, un projet pédagogique imaginaire inspiré de la Beauce.',
];
$config = require __DIR__ . '/../../config/config.php';
$siteUrl = rtrim($config['site_url'], '/');
$canonicalUrl = $siteUrl . ($pageMeta['slug'] === 'home' ? '/' : '/' . $pageMeta['file']);
$staticBuild = $GLOBALS['staticBuild'] ?? false;
$stylesheet = $staticBuild ? './assets/style.css' : '../assets/style.css';
$escape = static fn (string $value): string => htmlspecialchars(
    $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$pageUrl = static function (array $item) use ($staticBuild): string {
    if ($staticBuild) {
        return './' . ($item['slug'] === 'home' ? '' : $item['file']);
    }

    return '?page=' . rawurlencode($item['slug']);
};
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= $escape($pageMeta['description']) ?>">
    <meta name="theme-color" content="#1E1B4B">
    <?php if ($pageMeta['slug'] === '404'): ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>
    <link rel="canonical" href="<?= $escape($canonicalUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= $escape($config['site_name']) ?>">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="<?= $escape($pageMeta['title']) ?>">
    <meta property="og:description" content="<?= $escape($pageMeta['description']) ?>">
    <meta property="og:url" content="<?= $escape($canonicalUrl) ?>">
    <meta name="twitter:card" content="summary">
    <title><?= $escape($pageMeta['title']) ?></title>
    <link rel="stylesheet" href="<?= $escape($stylesheet) ?>">
    <?php if ($pageMeta['slug'] === 'home'): ?>
        <?php
        $websiteData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $config['site_name'],
            'url' => $siteUrl . '/',
            'inLanguage' => 'fr-FR',
            'description' => $config['pages']['home']['description'],
        ];
        ?>
        <script type="application/ld+json"><?= json_encode($websiteData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <?php elseif ($pageMeta['slug'] !== '404'): ?>
        <?php
        $breadcrumbData = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Accueil',
                    'item' => $siteUrl . '/',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $pageMeta['heading'],
                    'item' => $canonicalUrl,
                ],
            ],
        ];
        ?>
        <script type="application/ld+json"><?= json_encode($breadcrumbData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <?php endif; ?>
</head>
<body>
    <a class="skip" href="#contenu">Aller au contenu</a>

    <header class="site-header">
        <a class="brand" href="<?= $pageUrl($config['pages']['home']) ?>" aria-label="Le Colzotto des Champs, accueil">
            <span class="brand-mark">✳</span>
            <span>Le Colzotto <small>des Champs</small></span>
        </a>

        <details class="nav-menu">
            <summary>Menu</summary>
            <nav class="nav-links" aria-label="Navigation principale">
                <?php foreach ($config['pages'] as $item): ?>
                    <?php if ($item['slug'] !== 'mentions-legales'): ?>
                        <a
                            href="<?= $pageUrl($item) ?>"
                            <?= $pageMeta['slug'] === $item['slug'] ? 'class="active" aria-current="page"' : '' ?>
                        ><?= $escape($item['slug'] === 'home' ? 'Accueil' : $item['heading']) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        </details>
    </header>

    <main id="contenu">
        <?php if ($pageMeta['slug'] !== 'home' && $pageMeta['slug'] !== '404'): ?>
            <nav class="breadcrumbs" aria-label="Fil d’Ariane">
                <ol>
                    <li><a href="<?= $pageUrl($config['pages']['home']) ?>">Accueil</a></li>
                    <li aria-current="page"><?= $escape($pageMeta['heading']) ?></li>
                </ol>
            </nav>
        <?php endif; ?>
        <?php $content(); ?>
    </main>

    <footer class="footer">
        <div class="footer-top">
            <a class="brand brand-footer" href="<?= $pageUrl($config['pages']['home']) ?>">
                <span class="brand-mark">✳</span>
                <span>Le Colzotto <small>des Champs</small></span>
            </a>
            <p>Un projet pédagogique inspiré<br>par les paysages de Beauce.</p>
            <nav aria-label="Liens de pied de page">
                <a href="<?= $pageUrl($config['pages']['colzotto']) ?>">Le plat</a>
                <a href="<?= $pageUrl($config['pages']['recette-colzotto']) ?>">La recette</a>
                <a href="<?= $pageUrl($config['pages']['beauce-et-inspirations']) ?>">Les inspirations</a>
                <a href="<?= $pageUrl($config['pages']['mentions-legales']) ?>">Mentions légales</a>
                <a href="<?= $pageUrl($config['pages']['mentions-legales']) ?>#donnees">Données et confidentialité</a>
            </nav>
        </div>

        <div class="footer-bottom">
            <span>© Projet pédagogique · 2026</span>
            <span>Restaurant fictif · Aucun service commercial</span>
        </div>

        <p class="transparency">
            Site fictif réalisé dans un cadre pédagogique. Le restaurant et le
            colzotto des champs sont des créations imaginaires.
        </p>
    </footer>
</body>
</html>
