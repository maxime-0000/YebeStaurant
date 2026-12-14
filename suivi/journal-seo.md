# Journal de suivi SEO

Les effets de référencement ne sont pas mesurés dans l’environnement de développement. Compléter les relevés après mise en ligne avec des preuves datées. Ne pas déduire un lien de causalité automatique entre une modification et une évolution observée.

| Date | Problème ou hypothèse | Action réalisée | Effet attendu | Résultat observé |
|---|---|---|---|---|
| 9 novembre 2026 | Le projet démarre sans pages ni architecture de contenu. | Création de six pages distinctes, titres et métadescriptions uniques, maillage interne et contenus originaux. | Répondre aux intentions de recherche autour du colzotto et faciliter la navigation. | À mesurer après publication. |
| 14 décembre 2026 | Réponses courtes absentes sur le plat et liens aux faits sur la Beauce peu visibles dans le contenu. | Ajout d’une FAQ visible sur la page du colzotto, de liens internes vers des sources institutionnelles sur la page Beauce, et suppression de la police chargée depuis un service externe. Génération HTML/CSS statique pour GitHub Pages. | Clarifier les requêtes de définition, améliorer la découverte des pages et réduire les dépendances externes. | Publication vérifiée : pages principales, `robots.txt` et `sitemap.xml` répondent en HTTP 200 ; FAQ visible, liens sources présents et six URL dans le sitemap. Search Console demande une connexion ; propriété et état d’indexation non vérifiés. |
| 14 décembre 2026 | Informations légales et traitement des données techniques de l’hébergeur insuffisamment détaillés ; métadonnées sociales et données structurées absentes. | Refonte de la page légale avec hébergement, confidentialité, transparence pédagogique, assistance IA et champs à valider ; ajout Open Graph, carte Twitter, balisage structuré `WebSite` et lien pied de page vers la confidentialité. | Clarifier les informations de confiance, les partages sociaux et la description du site par les moteurs. | Génération statique et contrôles PHP réussis. Après publication, l’accueil et la page légale répondent en HTTP 200 ; le balisage `WebSite` et les informations de confidentialité sont visibles. L’éditeur, l’établissement, le directeur de publication et la date de retrait restent à confirmer par l’enseignant. |
| 14 décembre 2026 | Le titre et l’extrait de la page principale du plat pouvaient couvrir plus clairement la définition, la recette et les ingrédients. | Ajustement du titre et de la méta-description de `/colzotto.html` pour annoncer ces trois informations tout en précisant que le plat est imaginaire. | Faire correspondre plus précisément le résultat de recherche aux intentions de recherche réelles. | Publication vérifiée : la page et le sitemap répondent en HTTP 200, le nouveau titre est en ligne et `robots.txt` référence le sitemap. Les résultats consultés ne font pas apparaître le domaine pour la requête ; Search Console reste nécessaire pour connaître l’indexation avec certitude et demander l’exploration. |

## Relevés à effectuer

- Lancement : date, requête « Le colzotto des champs », meilleure URL, présence dans les 50 premiers résultats, état d’exploration/indexation et capture d’écran.
- Point intermédiaire : répéter le relevé avec la même méthode et noter les changements techniques ou éditoriaux.
- Fin du projet : répéter le relevé, comparer les constats et décrire les limites.
- Pour Google Search Console et les citations d’assistants avec recherche Web, conserver uniquement des preuves vérifiables et datées.

Exploration, indexation et positionnement sont des états différents. Une page accessible aux robots n’est pas nécessairement indexée ni bien positionnée.
