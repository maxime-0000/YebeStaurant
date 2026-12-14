# Le Colzotto des Champs

**Site publié :** [yebestaurant.online](https://yebestaurant.online/)

Le projet utilise un MVC PHP pour organiser les pages, puis génère une version HTML/CSS statique pour GitHub Pages. PHP sert seulement à la génération ; le site hébergé ne dépend pas de PHP ni de JavaScript.

## Architecture

- `app/config/config.php` regroupe les URL, titres et descriptions de chaque page.
- `app/models/PageModel.php` lit les données du site.
- `app/controllers/PageController.php` choisit la page et sa vue.
- `app/views/layouts/` contient le gabarit commun.
- `app/views/pages/` contient le contenu de chaque page.
- `public/index.php` est le point d’entrée pour le rendu local en PHP.
- `build.php` utilise le MVC pour fabriquer les fichiers HTML publiables à la racine et dans `docs/`.

## Générer la version GitHub Pages

À la racine du dépôt, exécuter :

```powershell
php build.php
```

Le site statique complet est généré aux deux emplacements : à la racine du dépôt et dans `docs/`. Chaque version contient les pages HTML, les styles, `robots.txt`, `sitemap.xml`, le domaine personnalisé et une page 404.

## Publier

Dans les paramètres GitHub du dépôt, ouvrir **Settings → Pages** et choisir la branche principale. Le générateur prépare à la fois la racine et `/docs`, afin de fonctionner avec l’une ou l’autre source de publication. Le domaine prévu est `https://yebestaurant.online/` ; le fichier `CNAME` est généré aux deux emplacements. Le fichier `_config.yml` exclut les sources PHP de la version publiée depuis la racine.

## Faire découvrir le site à Google

1. Publier le site et confirmer que l’URL publique fonctionne en HTTPS.
2. Ajouter `https://yebestaurant.online/` comme propriété URL-prefix dans Google Search Console, puis valider la propriété avec la méthode fournie par Google.
3. Envoyer `https://yebestaurant.online/sitemap.xml` dans la rubrique **Sitemaps**.
4. Dans **Inspection de l’URL**, demander l’exploration de la page d’accueil et des pages principales.
5. Consulter ensuite les rapports d’indexation. Google ne garantit ni l’indexation ni une position donnée après l’envoi d’un sitemap ou d’une demande d’exploration.

Les contenus différencient explicitement l’invention culinaire des informations réelles sur la Beauce. Les champs entre crochets des mentions légales restent à compléter après validation de l’enseignant.

La propriété Search Console n’a pas encore été vérifiée depuis ce projet. Une fois la propriété validée par l’éditeur, envoyer le sitemap et surveiller les rapports d’indexation et les requêtes réellement affichées.
