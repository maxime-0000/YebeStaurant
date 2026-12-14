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

Google Search Console et Google Analytics sont deux services distincts. Analytics n’a pas besoin d’être configuré pour vérifier la propriété, envoyer le sitemap ou demander l’exploration dans Search Console.

Les contenus différencient explicitement l’invention culinaire des informations réelles sur la Beauce. Les champs entre crochets des mentions légales restent à compléter après validation de l’enseignant.

La page **Mentions légales** présente aussi la confidentialité : le site ne comporte pas de formulaire, de compte, de publicité ni d’outil d’audience. GitHub précise que GitHub Pages journalise l’adresse IP des visiteurs pour des raisons de sécurité ; un lien renvoie vers sa déclaration de confidentialité. L’identité de l’éditeur, le responsable de publication, l’établissement et la date de retrait restent à confirmer par l’enseignant. Ne pas publier les coordonnées personnelles d’un élève mineur sans validation.

La page d’accueil comprend un balisage structuré `WebSite`, ainsi que les métadonnées Open Graph et Twitter sur toutes les pages. Ce balisage décrit le site fictif et ne le présente pas comme un établissement commercial. Le sitemap et `robots.txt` sont générés par `build.php`. Ces éléments facilitent l’exploration et la compréhension du site, sans garantir son indexation ni son classement.

La propriété Search Console n’a pas encore été vérifiée depuis ce projet. Une fois la propriété validée par l’éditeur, envoyer le sitemap et surveiller les rapports d’indexation et les requêtes réellement affichées.
