![Saito Mini Cart](.wordpress-org/assets/banner-1544x500.png)

# Saito Mini Cart

Plugin WordPress / WooCommerce de la famille Saito : améliore le mini-panier (tiroir du panier ouvert depuis l'en-tête), pour les thèmes en blocs (bloc Mini-Cart) comme pour les thèmes classiques (widget panier).

- **Barre de livraison gratuite** : « Plus que 12,50 € pour profiter de la livraison gratuite », dans le mini-panier et au-dessus de la page panier. Seuil lu dans la méthode « Livraison gratuite » de WooCommerce (zone du client) ou saisi à la main. Montant calculé côté serveur comme WooCommerce. Shortcode `[saito_mini_cart_progress]`.
- **Produits recommandés** : carrousel en bas du mini-panier (ventes croisées, produits suggérés, sélection manuelle, meilleures ventes), ajout en un clic pour les produits simples.
- **Boutons** : texte et adresse de « Voir le panier » et « Commander ».

Réglages : **Saito → Mini-panier**. Reprend automatiquement, à l'activation, les réglages des modules « Barre de livraison » et « Redirection mini-panier » de Saito Dev Toolkit.

📖 **Documentation et téléchargement : [lucas-troteseil.fr/saito/saito-mini-cart](https://lucas-troteseil.fr/saito/saito-mini-cart)**

## Développement

```
composer install && vendor/bin/phpcs      # WordPress Coding Standards
for t in tests/test-*.php; do php "$t"; done
npm install && npm run lint                 # ESLint + Stylelint
./scripts/build-wporg-release.sh            # zip WordPress.org dans build/
```

Le menu « Saito » commun vient de [saito-hub](https://github.com/Lucas-tsl/saito-hub) (`includes/saito-hub/`, ne pas modifier ici).

## Structure

```
saito-mini-cart.php          Point d'entrée, déclaration au menu Saito
includes/settings.php        Réglages, WPML, reprise de Saito Dev Toolkit
includes/progress.php        Barre de livraison gratuite (calcul + rendu + emplacements)
includes/recommendations.php Produits recommandés
includes/buttons.php         Boutons du mini-panier classique
includes/frontend.php        Assets et route REST saito-mini-cart/v1/fragments
includes/admin.php           Page Saito > Mini-panier
assets/js/mini-cart.js       Mini-panier en blocs, carrousel, ajout au panier
```

## Publier sur WordPress.org

`.github/workflows/wordpress-org.yml` envoie la version dans le SVN
(`trunk/`, `tags/<version>/` et les visuels de `.wordpress-org/assets/`) :

1. Sur chaque pull request : Plugin Check et simulation, rien n'est envoyé.
2. Une fusion ou un tag seul n'envoie rien.
3. Release GitHub `v<version>` publiée depuis `main` : contrôle, puis attente
   de l'accord dans l'environnement `wordpress-org`, puis envoi.

Réglage à faire une fois, dans **Settings > Environments** : créer
`wordpress-org`, cocher **Required reviewers**, y ajouter le secret
`SVN_PASSWORD` (mot de passe SVN généré dans le profil WordPress.org). Sans
relecteur obligatoire, l'envoi est refusé. Tant que le plugin n'a pas de dépôt
SVN, le workflow n'envoie rien.

Simulation en local, après `build-wporg-release.sh` : `./scripts/deploy-wporg.sh saito-mini-cart`.

## Licence

GPLv2 ou ultérieure.
