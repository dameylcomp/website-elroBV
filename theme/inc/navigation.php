<?php
/**
 * Bewerkbare navigatiemenu's (wp_navigation) voor header en footer.
 *
 * Beheer: Weergave > Editor > Navigatie.
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Standaardmenu's van het theme: slug => titel + items.
 * Een item met 'sub' wordt een submenu.
 *
 * @return array
 */
function elrobv_standaard_menus() {
	$diensten = array(
		array( 'Vochtwering', 'diensten/vochtwering/' ),
		array( 'Kelderafdichting', 'diensten/kelderafdichting/' ),
		array( 'Schimmelbestrijding', 'diensten/schimmelbestrijding/' ),
		array( 'Optrekkend vocht', 'diensten/optrekkend-vocht/' ),
		array( 'Doorslaand vocht', 'diensten/doorslaand-vocht/' ),
		array( 'Condensproblemen', 'diensten/condensproblemen/' ),
	);

	$bedrijf = array(
		array( 'Over ELRO', 'over-elro/' ),
		array( 'Projecten', 'projecten/' ),
		array( 'Kenniscentrum', 'kenniscentrum/' ),
		array( 'Reviews', 'reviews/' ),
		array( 'Contact', 'contact/' ),
	);

	return array(
		'hoofdmenu'       => array(
			'title' => 'Hoofdmenu',
			'items' => array(
				$bedrijf[0],
				array( 'Diensten', 'diensten/', 'sub' => $diensten ),
				$bedrijf[1],
				$bedrijf[2],
				$bedrijf[3],
				$bedrijf[4],
			),
		),
		'footer-diensten' => array(
			'title' => 'Footer – Diensten',
			'items' => $diensten,
		),
		'footer-elro'     => array(
			'title' => 'Footer – ELRO',
			'items' => $bedrijf,
		),
	);
}

/**
 * ID van een menu op slug, of 0 als het niet bestaat.
 *
 * @param string $slug Menu-slug.
 * @return int
 */
function elrobv_menu_id( $slug ) {
	$menu = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'name'           => $slug,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $menu ? (int) $menu[0] : 0;
}

/**
 * ID van het hoofdmenu (gebruikt in de header).
 *
 * @return int
 */
function elrobv_hoofdmenu_id() {
	return elrobv_menu_id( 'hoofdmenu' );
}

/**
 * Zet menu-items om naar navigatieblok-markup.
 *
 * @param array $items Items uit elrobv_standaard_menus().
 * @return string
 */
function elrobv_menu_blocks( $items ) {
	$home   = home_url( '/' );
	$blocks = array();

	foreach ( $items as $item ) {
		$attrs = wp_json_encode(
			array(
				'label' => $item[0],
				'url'   => $home . $item[1],
				'kind'  => 'custom',
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		);

		if ( ! empty( $item['sub'] ) ) {
			$blocks[] = sprintf(
				"<!-- wp:navigation-submenu %s -->\n%s\n<!-- /wp:navigation-submenu -->",
				$attrs,
				elrobv_menu_blocks( $item['sub'] )
			);
		} else {
			$blocks[] = sprintf( '<!-- wp:navigation-link %s /-->', $attrs );
		}
	}

	return implode( "\n", $blocks );
}

/**
 * Maakt de standaardmenu's aan die nog niet bestaan. Bestaande menu's
 * (en wijzigingen daarin) blijven ongemoeid.
 *
 * @return array slug => menu-ID.
 */
function elrobv_maak_menus() {
	$ids = array();

	foreach ( elrobv_standaard_menus() as $slug => $menu ) {
		$id = elrobv_menu_id( $slug );

		if ( ! $id ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'wp_navigation',
					'post_title'   => $menu['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_content' => elrobv_menu_blocks( $menu['items'] ),
				),
				true
			);
			$id = is_wp_error( $id ) ? 0 : (int) $id;
		}

		$ids[ $slug ] = $id;
	}

	return $ids;
}

// Menu's aanmaken zodra het theme geactiveerd wordt.
add_action( 'after_switch_theme', 'elrobv_maak_menus' );
