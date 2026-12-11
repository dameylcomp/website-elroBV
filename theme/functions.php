<?php
/**
 * Elro BV theme functies.
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme-ondersteuning.
 */
add_action( 'after_setup_theme', function () {
	add_editor_style( 'assets/css/theme.css' );
} );

/**
 * Eigen CSS laden op de voorkant (aanvullend op theme.json).
 */
add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style(
		'elrobv',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		$version . '-' . filemtime( get_theme_file_path( 'assets/css/theme.css' ) )
	);
} );

/**
 * Patterncategorie voor de secties van de site.
 */
add_action( 'init', function () {
	register_block_pattern_category(
		'elrobv',
		array(
			'label'       => __( 'ELRO secties', 'elrobv' ),
			'description' => __( 'Secties uit het ELRO-ontwerp.', 'elrobv' ),
		)
	);
} );

/**
 * Blokstijlen die in de patterns gebruikt worden.
 */
add_action( 'init', function () {
	register_block_style( 'core/list', array( 'name' => 'check', 'label' => __( 'Vinkjes', 'elrobv' ) ) );
	register_block_style( 'core/list', array( 'name' => 'horizontaal', 'label' => __( 'Horizontaal', 'elrobv' ) ) );
	register_block_style( 'core/button', array( 'name' => 'ghost', 'label' => __( 'Omlijnd wit', 'elrobv' ) ) );
} );

require_once get_theme_file_path( 'inc/icons.php' );
require_once get_theme_file_path( 'inc/navigation.php' );
require_once get_theme_file_path( 'inc/diensten.php' );
require_once get_theme_file_path( 'inc/kaarten.php' );
require_once get_theme_file_path( 'inc/projecten.php' );
require_once get_theme_file_path( 'inc/kennis.php' );

/**
 * Pagina's standaard openen met de template zichtbaar ("Toon template").
 * De editor toont dan de pagina zoals op de site, zonder los titelveld;
 * de paginanaam staat in de zijbalk. Pagina's met de standaardtemplate
 * tonen de titel gewoon als bewerkbaar titelblok.
 */
add_action( 'init', function () {
	add_post_type_support( 'page', 'editor', array( 'default-mode' => 'template-locked' ) );
} );
