<?php
$recipeIllustration = ($GLOBALS['staticBuild'] ?? false)
    ? './assets/colzotto-illustration.svg'
    : '../assets/colzotto-illustration.svg';
?>

<section class="page-hero">
    <p class="eyebrow">Une recette imaginée</p>
    <h1>La recette du colzotto des champs</h1>
    <p class="lead">
        Un riz crémeux aux légumes verts et aux graines toastées. Cette
        préparation a été créée pour le projet : elle n’est pas une recette
        traditionnelle.
    </p>
</section>

<article class="content">
    <div class="callout">
        <p>
            <strong>Création pédagogique</strong>
            Les durées et proportions ci-dessous sont des estimations pour cette
            recette fictive. Utilisez des graines de colza alimentaires et adaptez
            les ingrédients à vos besoins.
        </p>
    </div>

    <figure class="recipe-illustration">
        <img
            src="<?= htmlspecialchars($recipeIllustration, ENT_QUOTES, 'UTF-8') ?>"
            alt="Illustration du colzotto fictif : riz crémeux, légumes verts et graines de colza alimentaires"
            width="1200"
            height="900"
            fetchpriority="high"
            decoding="async"
        >
        <figcaption>Illustration vectorielle originale du plat imaginé, pas une photographie.</figcaption>
    </figure>

    <h2>Temps et portions estimés</h2>
    <div class="recipe-meta" aria-label="Estimations de préparation">
        <span><b>15 min</b>préparation</span>
        <span><b>25 min</b>cuisson</span>
        <span><b>40 min</b>durée totale</span>
        <span><b>4 portions</b>quantité proposée</span>
    </div>

    <div class="two-col">
        <section aria-labelledby="ingredients-title">
            <h2 id="ingredients-title">Ingrédients imaginés</h2>
            <ul class="ingredients">
                <li>300 g de riz rond</li>
                <li>1,1 l de bouillon de légumes chaud</li>
                <li>1 poireau moyen, émincé</li>
                <li>120 g de petits pois</li>
                <li>1 échalote, finement hachée</li>
                <li>2 cuillères à soupe d’huile d’olive</li>
                <li>40 g de crème fraîche</li>
                <li>2 cuillères à soupe de graines de colza alimentaires</li>
                <li>Persil frais, sel et poivre</li>
            </ul>
        </section>

        <section aria-labelledby="preparation-title">
            <h2 id="preparation-title">Préparation pas à pas</h2>
            <ol class="steps">
                <li>Faites chauffer le bouillon et gardez-le chaud à feu doux.</li>
                <li>Dans une sauteuse, faites revenir l’échalote et le poireau avec l’huile pendant environ 5 minutes.</li>
                <li>Ajoutez le riz et remuez une minute pour enrober les grains.</li>
                <li>Versez le bouillon chaud louche après louche, en remuant. Attendez qu’il soit absorbé avant d’en ajouter. Comptez environ 18 minutes et goûtez pour vérifier la cuisson.</li>
                <li>Ajoutez les petits pois pour les 5 dernières minutes. Hors du feu, incorporez la crème, puis salez et poivrez.</li>
                <li>Faites dorer brièvement les graines à sec dans une petite poêle et parsemez-en le plat avec le persil.</li>
            </ol>
        </section>
    </div>

    <h2>Présentation et résultat attendu</h2>
    <p>
        Servez dans des assiettes creuses avec du persil et les graines toastées.
        Dans cette version imaginée, le riz est tendre et lié, le poireau fondant
        et les petits pois encore verts. Ajustez l’assaisonnement à votre goût.
    </p>

    <div class="site-map">
        <a href="?page=colzotto">Comprendre le plat imaginé →</a>
        <a href="?page=beauce-et-inspirations">Découvrir les inspirations beauceronnes →</a>
    </div>
</article>
