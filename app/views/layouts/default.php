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
    <?php if ($pageMeta['slug'] === 'recette-colzotto'): ?>
        <?php
        $recipeData = [
            '@context' => 'https://schema.org',
            '@type' => 'Recipe',
            'name' => 'Recette fictive du colzotto des champs',
            'description' => $pageMeta['description'],
            'url' => $canonicalUrl,
            'mainEntityOfPage' => $canonicalUrl,
            'image' => [
                '@type' => 'ImageObject',
                'url' => $siteUrl . '/assets/colzotto-illustration.svg',
                'width' => 1200,
                'height' => 900,
                'caption' => 'Illustration vectorielle du colzotto imaginé, et non photographie du plat.',
            ],
            'inLanguage' => 'fr-FR',
            'prepTime' => 'PT15M',
            'cookTime' => 'PT25M',
            'totalTime' => 'PT40M',
            'recipeYield' => '4 portions',
            'recipeIngredient' => [
                '300 g de riz rond',
                '1,1 l de bouillon de légumes chaud',
                '1 poireau moyen, émincé',
                '120 g de petits pois',
                '1 échalote, finement hachée',
                '2 cuillères à soupe d’huile d’olive',
                '40 g de crème fraîche',
                '2 cuillères à soupe de graines de colza alimentaires',
                'Persil frais, sel et poivre',
            ],
            'recipeInstructions' => [
                ['@type' => 'HowToStep', 'text' => 'Faites chauffer le bouillon et gardez-le chaud à feu doux.'],
                ['@type' => 'HowToStep', 'text' => 'Dans une sauteuse, faites revenir l’échalote et le poireau avec l’huile pendant environ 5 minutes.'],
                ['@type' => 'HowToStep', 'text' => 'Ajoutez le riz et remuez une minute pour enrober les grains.'],
                ['@type' => 'HowToStep', 'text' => 'Versez le bouillon chaud louche après louche, en remuant. Attendez qu’il soit absorbé avant d’en ajouter. Comptez environ 18 minutes et goûtez pour vérifier la cuisson.'],
                ['@type' => 'HowToStep', 'text' => 'Ajoutez les petits pois pour les 5 dernières minutes. Hors du feu, incorporez la crème, puis salez et poivrez.'],
                ['@type' => 'HowToStep', 'text' => 'Faites dorer brièvement les graines à sec dans une petite poêle et parsemez-en le plat avec le persil.'],
            ],
        ];
        ?>
        <script type="application/ld+json"><?= json_encode($recipeData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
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
