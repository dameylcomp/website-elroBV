<?php
/**
 * Hoofdmenu als bewerkbaar navigatiemenu (wp_navigation).
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

const ELROBV_MENU_SLUG = 'hoofdmenu';

/**
 * ID van het menu "Hoofdmenu", of 0 als het niet bestaat.
 *
 * @return int
 */
function elrobv_hoofdmenu_id() {
	$menu = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'name'           => ELROBV_MENU_SLUG,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $menu ? (int) $menu[0] : 0;
}

/**
 * Maakt het menu "Hoofdmenu" aan met de standaardlinks, als het nog niet bestaat.
 *
 * @return int Menu-ID.
 */
function elrobv_maak_hoofdmenu() {
	$id = elrobv_hoofdmenu_id();
	if ( $id ) {
		return $id;
	}

	$home = home_url( '/' );
	$link = static function ( $label, $path ) use ( $home ) {
		return sprintf(
			'<!-- wp:navigation-link %s /-->',
			wp_json_encode(
				array(
					'label' => $label,
					'url'   => $home . $path,
					'kind'  => 'custom',
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			)
		);
	};

	$diensten = array(
		'Vochtwering'         => 'diensten/vochtwering/',
		'Kelderafdichting'    => 'diensten/kelderafdichting/',
		'Schimmelbestrijding' => 'diensten/schimmelbestrijding/',
		'Optrekkend vocht'    => 'diensten/optrekkend-vocht/',
		'Doorslaand vocht'    => 'diensten/doorslaand-vocht/',
		'Condensproblemen'    => 'diensten/condensproblemen/',
	);

	$sub = array();
	foreach ( $diensten as $label => $path ) {
		$sub[] = $link( $label, $path );
	}

	$blocks = array(
		$link( 'Over ELRO', 'over-elro/' ),
		sprintf(
			"<!-- wp:navigation-submenu %s -->\n%s\n<!-- /wp:navigation-submenu -->",
			wp_json_encode(
				array(
					'label' => 'Diensten',
					'url'   => $home . 'diensten/',
					'kind'  => 'custom',
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			),
			implode( "\n", $sub )
		),
		$link( 'Projecten', 'projecten/' ),
		$link( 'Kenniscentrum', 'kenniscentrum/' ),
		$link( 'Reviews', 'reviews/' ),
		$link( 'Contact', 'contact/' ),
	);

	$id = wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_title'   => 'Hoofdmenu',
			'post_name'    => ELROBV_MENU_SLUG,
			'post_status'  => 'publish',
			'post_content' => implode( "\n\n", $blocks ),
		),
		true
	);

	return is_wp_error( $id ) ? 0 : (int) $id;
}

// Menu aanmaken zodra het theme geactiveerd wordt.
add_action( 'after_switch_theme', 'elrobv_maak_hoofdmenu' );
