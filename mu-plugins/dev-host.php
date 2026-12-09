<?php
/**
 * Alleen voor development: maakt de site bereikbaar via andere adressen dan
 * http://localhost:8080 (bijv. LAN-IP of Tailscale), zodat je op een telefoon
 * kunt testen. WordPress gebruikt dan het adres waarmee de site geopend wordt,
 * en URL's naar localhost:8080 in de uitvoer worden daarop aangepast.
 *
 * NIET op productie zetten.
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG || PHP_SAPI === 'cli' || empty( $_SERVER['HTTP_HOST'] ) ) {
	return;
}

/**
 * Geeft de origin (http://host:poort) terug als de request via een toegestaan
 * development-adres binnenkomt, anders null.
 */
function elrobv_dev_origin() {
	static $origin = false;

	if ( false !== $origin ) {
		return $origin;
	}

	$origin = null;
	$host   = strtolower( wp_unslash( $_SERVER['HTTP_HOST'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( ! preg_match( '/^([a-z0-9.-]+)(?::(\d{1,5}))?$/', $host, $m ) ) {
		return $origin;
	}

	$name    = $m[1];
	$allowed = 'localhost' === $name
		|| 'devbox' === $name
		|| str_ends_with( $name, '.ts.net' )
		|| preg_match( '/^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.|100\.(6[4-9]|[7-9]\d|1[01]\d|12[0-7])\.)/', $name );

	if ( $allowed ) {
		$origin = 'http://' . $host;
	}

	return $origin;
}

$elrobv_dev_origin = elrobv_dev_origin();

if ( ! $elrobv_dev_origin || 'http://localhost:8080' === $elrobv_dev_origin ) {
	return;
}

// Home- en site-URL volgen het adres van de request.
add_filter( 'option_home', 'elrobv_dev_origin' );
add_filter( 'option_siteurl', 'elrobv_dev_origin' );

// Vaste localhost-URL's in inhoud (pagina's, menu's, footer) omzetten.
ob_start(
	static function ( $html ) use ( $elrobv_dev_origin ) {
		return str_replace(
			array( 'http://localhost:8080', 'http:\/\/localhost:8080' ),
			array( $elrobv_dev_origin, str_replace( '/', '\/', $elrobv_dev_origin ) ),
			$html
		);
	}
);
