<?php
/**
 * Plugin Name: ELRO Projecten
 * Description: Berichttype "Projecten" met indeling op soort werk. Staat los van het theme, zodat projecten blijven bestaan bij een themewissel.
 * Version: 1.0.0
 * Text Domain: elrobv
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'elrobv_registreer_projecten' );

/**
 * Registreert het berichttype "project" en de taxonomie "project_dienst".
 */
function elrobv_registreer_projecten() {
	register_post_type(
		'project',
		array(
			'labels'          => array(
				'name'                  => 'Projecten',
				'singular_name'         => 'Project',
				'menu_name'             => 'Projecten',
				'add_new'               => 'Nieuw project',
				'add_new_item'          => 'Nieuw project toevoegen',
				'edit_item'             => 'Project bewerken',
				'new_item'              => 'Nieuw project',
				'view_item'             => 'Project bekijken',
				'view_items'            => 'Projecten bekijken',
				'search_items'          => 'Projecten zoeken',
				'not_found'             => 'Geen projecten gevonden',
				'not_found_in_trash'    => 'Geen projecten in de prullenbak',
				'all_items'             => 'Alle projecten',
				'archives'              => 'Projectenoverzicht',
				'featured_image'        => 'Projectfoto',
				'set_featured_image'    => 'Projectfoto instellen',
				'remove_featured_image' => 'Projectfoto verwijderen',
				'use_featured_image'    => 'Gebruiken als projectfoto',
				'item_published'        => 'Project gepubliceerd.',
				'item_updated'          => 'Project bijgewerkt.',
			),
			'public'          => true,
			'show_in_rest'    => true,
			'menu_position'   => 5,
			'menu_icon'       => 'dashicons-portfolio',
			'has_archive'     => 'projecten',
			'rewrite'         => array(
				'slug'       => 'projecten',
				'with_front' => false,
			),
			'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			// Startopzet voor een nieuw project in de editor.
			'template'        => array(
				array(
					'core/heading',
					array( 'content' => 'De situatie' ),
				),
				array(
					'core/paragraph',
					array( 'placeholder' => 'Beschrijf het probleem dat de klant had…' ),
				),
				array(
					'core/heading',
					array( 'content' => 'Onze oplossing' ),
				),
				array(
					'core/paragraph',
					array( 'placeholder' => 'Wat hebben we gedaan en hoe?' ),
				),
				array(
					'core/heading',
					array( 'content' => 'Het resultaat' ),
				),
				array(
					'core/paragraph',
					array( 'placeholder' => 'Wat is het resultaat voor de klant?' ),
				),
			),
		)
	);

	register_taxonomy(
		'project_dienst',
		'project',
		array(
			'labels'            => array(
				'name'          => 'Soort werk',
				'singular_name' => 'Soort werk',
				'menu_name'     => 'Soort werk',
				'all_items'     => 'Alle soorten werk',
				'edit_item'     => 'Soort werk bewerken',
				'add_new_item'  => 'Nieuwe soort werk toevoegen',
				'search_items'  => 'Soort werk zoeken',
				'not_found'     => 'Niets gevonden',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'soort-werk',
				'with_front' => false,
			),
		)
	);
}

/**
 * Eenmalig: standaard soorten werk aanmaken en permalinks verversen.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'elrobv_projecten_versie' ) === '1' ) {
			return;
		}

		$soorten = array(
			'vochtwering'         => 'Vochtwering',
			'kelderafdichting'    => 'Kelderafdichting',
			'schimmelbestrijding' => 'Schimmelbestrijding',
			'optrekkend-vocht'    => 'Optrekkend vocht',
			'doorslaand-vocht'    => 'Doorslaand vocht',
			'condensproblemen'    => 'Condensproblemen',
		);

		foreach ( $soorten as $slug => $naam ) {
			if ( ! term_exists( $slug, 'project_dienst' ) ) {
				wp_insert_term( $naam, 'project_dienst', array( 'slug' => $slug ) );
			}
		}

		flush_rewrite_rules( false );
		update_option( 'elrobv_projecten_versie', '1' );
	},
	20
);
