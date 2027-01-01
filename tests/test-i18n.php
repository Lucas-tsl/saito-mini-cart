<?php
/**
 * Textes anglais : chaque texte du code doit avoir sa traduction dans
 * includes/i18n.php, avec les mêmes marqueurs (%s, {amount}, balises).
 * Sans WordPress : php tests/test-i18n.php
 *
 * @package SaitoMiniCart
 */

define( 'ABSPATH', __DIR__ . '/' );

$locale = 'fr_FR';

function add_filter() {}
function determine_locale() {
	return $GLOBALS['locale'];
}

$root = dirname( __DIR__ );
require dirname( __DIR__ ) . '/includes/i18n.php';

// Fichiers du plugin, sans les tests ni le code recopié d'ailleurs.
function saito_mc_test_files( $root, $extension, $skip ) {
	$files = array();
	foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
		$path = str_replace( '\\', '/', $file->getPathname() );
		if ( $extension === $file->getExtension() && ! preg_match( $skip, substr( $path, strlen( $root ) ) ) ) {
			$files[] = $path;
		}
	}
	return $files;
}

// Textes passés à __(), esc_html_e(), _n()... : un tableau d'un ou deux textes par appel.
function saito_mc_test_strings( $file ) {
	$functions = array( '__', '_e', 'esc_html__', 'esc_html_e', 'esc_attr__', 'esc_attr_e', '_n' );
	$tokens    = array();
	foreach ( token_get_all( file_get_contents( $file ) ) as $token ) {
		if ( ! is_array( $token ) || ! in_array( $token[0], array( T_WHITESPACE, T_COMMENT, T_DOC_COMMENT ), true ) ) {
			$tokens[] = $token;
		}
	}
	$calls = array();
	foreach ( $tokens as $i => $token ) {
		if ( ! is_array( $token ) || T_STRING !== $token[0] || ! in_array( $token[1], $functions, true ) || '(' !== ( $tokens[ $i + 1 ] ?? '' ) ) {
			continue;
		}
		$call = array();
		foreach ( '_n' === $token[1] ? array( 2, 4 ) : array( 2 ) as $offset ) {
			$argument = $tokens[ $i + $offset ] ?? null;
			if ( is_array( $argument ) && T_CONSTANT_ENCAPSED_STRING === $argument[0] ) {
				$body   = substr( $argument[1], 1, -1 );
				$call[] = "'" === $argument[1][0] ? str_replace( array( "\\'", '\\\\' ), array( "'", '\\' ), $body ) : stripcslashes( $body );
			}
		}
		// Textes de WooCommerce (domaine « woocommerce ») : traduits par WooCommerce.
		$domain = $tokens[ $i + 4 ] ?? null;
		if ( '_n' !== $token[1] && is_array( $domain ) && "'woocommerce'" === $domain[1] ) {
			continue;
		}
		if ( $call ) {
			$calls[] = $call;
		}
	}
	return $calls;
}

function saito_mc_test_placeholders( $text ) {
	preg_match_all( '#%(?:\d\$)?[sd]|\{\w+\}|<[^>]+>|\[\w+#', $text, $found );
	sort( $found[0] );
	return $found[0];
}

$skip         = '#/(includes/saito-hub|tests|vendor|node_modules|build)/#';
$dictionary   = saito_mc_dictionary_en();
$failures     = array();
$used         = array();
$plural_pairs = array();
$js_checked   = 0;

foreach ( saito_mc_test_files( $root, 'php', $skip ) as $file ) {
	foreach ( saito_mc_test_strings( $file ) as $call ) {
		foreach ( $call as $string ) {
			$used[ $string ] = true;
		}
		if ( 2 === count( $call ) ) {
			$plural_pairs[] = $call;
		}
	}
}

// Description du plugin : WordPress la traduit sur la page Extensions.
preg_match( '/^[ *]*Description:\s*(.+?)\s*$/m', file_get_contents( $root . '/saito-mini-cart.php' ), $header );
$used[ $header[1] ] = true;

unset( $used[''] );
foreach ( array_keys( $used ) as $string ) {
	if ( ! isset( $dictionary[ $string ] ) ) {
		$failures[] = 'sans traduction : ' . $string;
	}
}
foreach ( $dictionary as $french => $english ) {
	if ( ! isset( $used[ $french ] ) ) {
		$failures[] = 'plus utilisé dans le code : ' . $french;
	}
	if ( saito_mc_test_placeholders( $french ) !== saito_mc_test_placeholders( $english ) ) {
		$failures[] = 'marqueurs différents : ' . $french;
	}
}

// Le filtre ne traduit qu'en anglais, que ce text domain, et laisse passer une autre traduction.
$french  = array_key_first( array_diff_assoc( $dictionary, array_combine( array_keys( $dictionary ), array_keys( $dictionary ) ) ) );
$english = $dictionary[ $french ];
$cases   = array(
	array( 'fr_FR', $french, 'saito-mini-cart', $french ),
	array( 'en_US', $french, 'saito-mini-cart', $english ),
	array( 'en_GB', $french, 'saito-mini-cart', $english ),
	array( 'en_US', $french, 'autre-domaine', $french ),
	array( 'en_US', 'Autre traduction', 'saito-mini-cart', 'Autre traduction' ),
);
foreach ( $cases as $case ) {
	$locale = $case[0];
	if ( saito_mc_translate( $case[1], $french, $case[2] ) !== $case[3] ) {
		$failures[] = 'filtre : ' . implode( ' | ', $case );
	}
}

if ( $failures ) {
	fwrite( STDERR, implode( "\n", $failures ) . "\n\n" . count( $failures ) . " échec(s).\n" );
	exit( 1 );
}
echo 'OK : ' . count( $used ) . " textes traduits en anglais.\n";
