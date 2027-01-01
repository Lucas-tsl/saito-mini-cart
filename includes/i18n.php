<?php
/**
 * Textes anglais. Les textes du code sont en français : sur un site (ou pour un
 * utilisateur) en anglais, ils sont remplacés par ceux du dictionnaire ci-dessous.
 * Une traduction déjà fournie par WordPress ou une extension de traduction reste
 * prioritaire.
 *
 * À compléter à chaque nouveau texte : tests/test-i18n.php échoue s'il en manque un.
 *
 * @package SaitoMiniCart
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * La langue affichée est-elle l'anglais ? Dans l'administration, c'est celle du
 * profil de l'utilisateur ; sur le site, celle du site (WPML et Polylang compris).
 *
 * @return bool
 */
function saito_mc_is_english() {
	return 0 === strpos( determine_locale(), 'en' );
}

add_filter( 'gettext', 'saito_mc_translate', 10, 3 );
/**
 * Traduit un texte du plugin.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $text        Texte d'origine.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_mc_translate( $translation, $text, $domain ) {
	if ( 'saito-mini-cart' !== $domain || $translation !== $text || ! saito_mc_is_english() ) {
		return $translation;
	}
	$dictionary = saito_mc_dictionary_en();
	return isset( $dictionary[ $text ] ) ? $dictionary[ $text ] : $translation;
}

/**
 * Dictionnaire français => anglais.
 *
 * @return array<string,string>
 */
function saito_mc_dictionary_en() {
	return array(
		'Mini-panier' => 'Mini cart',
		'Réglages' => 'Settings',
		'Saito Mini Cart a repris les réglages de Saito Dev Toolkit (barre de livraison gratuite, boutons du mini-panier).' => 'Saito Mini Cart has imported the settings from Saito Dev Toolkit (free shipping bar, mini cart buttons).',
		'Saito Dev Toolkit est encore actif : désactivez ses modules « Barre de livraison » et « Redirection mini-panier » pour ne pas afficher deux barres ou deux jeux de boutons.' => 'Saito Dev Toolkit is still active: disable its "Free Shipping Bar" and "Mini Cart Redirect" modules to avoid displaying two bars or two sets of buttons.',
		'Livraison gratuite' => 'Free shipping',
		'Produits recommandés' => 'Recommended products',
		'Boutons' => 'Buttons',
		'Onglets du mini-panier' => 'Mini cart tabs',
		'Affiche « Plus que 12,50 € pour profiter de la livraison gratuite » avec une barre de progression, dans le mini-panier et la page panier. Le montant est calculé comme le fait WooCommerce pour sa méthode « Livraison gratuite ».' => 'Displays "Only €12.50 left to get free shipping" with a progress bar, in the mini cart and on the cart page. The amount is calculated the same way WooCommerce does for its "Free shipping" method.',
		'Barre de livraison gratuite' => 'Free shipping bar',
		'Afficher la barre' => 'Display the bar',
		'Montant de la livraison gratuite' => 'Free shipping amount',
		'Celui de la méthode « Livraison gratuite » de WooCommerce (zone de livraison du client)' => 'The one from the WooCommerce "Free shipping" method (customer\'s shipping zone)',
		'Méthode détectée : livraison gratuite à partir de %s (zone la plus favorable).' => 'Method detected: free shipping from %s (most favorable zone).',
		'Aucune méthode « Livraison gratuite » avec montant minimum n\'est configurée dans WooCommerce > Réglages > Expédition : le montant ci-dessous est utilisé.' => 'No "Free shipping" method with a minimum amount is configured in WooCommerce > Settings > Shipping: the amount below is used.',
		'Ce montant :' => 'This amount:',
		'Emplacements' => 'Locations',
		'En haut du mini-panier' => 'At the top of the mini cart',
		'Au-dessus du panier (page Panier)' => 'Above the cart (Cart page)',
		'Pour la placer vous-même, décochez « En haut du mini-panier » et utilisez le shortcode <code>[saito_mini_cart_progress]</code>, par exemple dans le modèle du mini-panier (Apparence > Éditeur > Compositions > Mini-panier, bloc Code court) ou sur n\'importe quelle page. Il se met à jour à chaque modification du panier.' => 'To place it yourself, uncheck "At the top of the mini cart" and use the <code>[saito_mini_cart_progress]</code> shortcode, for example in the mini cart template (Appearance > Editor > Patterns > Mini-Cart, Shortcode block) or on any page. It updates each time the cart changes.',
		'Message' => 'Message',
		'Plus que {amount} pour profiter de la livraison gratuite.' => 'Only {amount} left to get free shipping.',
		'{amount} est remplacé par le montant restant. Laisser vide pour le texte par défaut.' => '{amount} is replaced with the remaining amount. Leave empty for the default text.',
		'Message une fois le montant atteint' => 'Message once the amount is reached',
		'Bonne nouvelle : la livraison est offerte !' => 'Good news: shipping is free!',
		'Carrousel en bas du mini-panier, avec ajout au panier en un clic pour les produits simples. Ordre : ventes croisées des produits du panier, produits suggérés, votre sélection ci-dessous, puis les meilleures ventes. Les produits déjà dans le panier, épuisés ou non visibles ne sont jamais proposés.' => 'Carousel at the bottom of the mini cart, with one-click add to cart for simple products. Order: cross-sells of the products in the cart, upsells, your selection below, then best sellers. Products already in the cart, out of stock or hidden are never suggested.',
		'Activer les produits recommandés' => 'Enable recommended products',
		'Les insérer automatiquement en bas du mini-panier' => 'Insert them automatically at the bottom of the mini cart',
		'Pour les placer vous-même, décochez l\'insertion automatique et utilisez le shortcode <code>[saito_mini_cart_recommendations]</code>, par exemple dans le modèle du mini-panier (Apparence > Éditeur > Compositions > Mini-panier, bloc Code court).' => 'To place them yourself, uncheck automatic insertion and use the <code>[saito_mini_cart_recommendations]</code> shortcode, for example in the mini cart template (Appearance > Editor > Patterns > Mini-Cart, Shortcode block).',
		'Titre' => 'Title',
		'Vous aimerez aussi' => 'You may also like',
		'Nombre de produits' => 'Number of products',
		'Votre sélection' => 'Your selection',
		'Rechercher un produit…' => 'Search for a product…',
		'Proposés quand les produits du panier n\'ont pas (assez) de ventes croisées ni de produits suggérés.' => 'Suggested when the products in the cart do not have (enough) cross-sells or upsells.',
		'Compléter avec' => 'Fill in with',
		'Les meilleures ventes de la boutique' => 'The store\'s best sellers',
		'Bouton « Voir le panier »' => '"View cart" button',
		'Voir le panier' => 'View cart',
		'Bouton « Commander »' => '"Checkout" button',
		'Commander' => 'Checkout',
		'Texte et adresse des deux boutons du mini-panier (mini-panier en blocs et classique). Laisser vide pour garder ceux de WooCommerce. Traduisibles avec WPML (String Translation, domaine saito-mini-cart).' => 'Text and address of the two mini cart buttons (block and classic mini cart). Leave empty to keep the WooCommerce ones. Translatable with WPML (String Translation, saito-mini-cart domain).',
		'Texte' => 'Text',
		'Adresse' => 'Address',
		'Ajouté ✓' => 'Added ✓',
		'Réessayer' => 'Try again',
		'Progression vers la livraison gratuite' => 'Progress toward free shipping',
		'Produits précédents' => 'Previous products',
		'Produits suivants' => 'Next products',
		'Ajouter « %s » au panier' => 'Add "%s" to cart',
		'Ajouter' => 'Add',
		'Choisir' => 'Choose',
		'Mini-panier WooCommerce : barre de livraison gratuite, carrousel de produits recommandés et boutons « Voir le panier » / « Commander » personnalisés.' => 'WooCommerce mini cart: free shipping bar, recommended products carousel and custom "View cart" / "Checkout" buttons.',
	);
}
