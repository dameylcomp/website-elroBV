<?php
/**
 * Projecten (berichttype "project", via ACF in acf-json/).
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Query Loop met projectkaarten.
 *
 * @param bool $archief true = archiefpagina (paginering, filter); false = nieuwste projecten.
 * @param int  $aantal  Aantal projecten.
 * @return string
 */
function elrobv_blok_projecten( $archief = true, $aantal = 12 ) {
	return elrobv_blok_kaarten(
		array(
			'post_type' => 'project',
			'taxonomy'  => 'project_dienst',
			'archief'   => $archief,
			'aantal'    => $aantal,
			'query_id'  => $archief ? 10 : 11,
			'meta_blok' => elrobv_blok_acf_tekst( 'plaats', 'elro-post-card__meta' ),
			'leeg'      => 'Binnenkort vindt u hier een selectie van onze projecten.',
		)
	);
}

/**
 * Startopzet in de editor voor een nieuw project. Het berichttype zelf wordt
 * door ACF geregistreerd (zie acf-json/); ACF kent geen blok-template.
 */
add_filter(
	'register_post_type_args',
	function ( $args, $post_type ) {
		if ( 'project' !== $post_type ) {
			return $args;
		}
		$args['template'] = array(
			array( 'core/heading', array( 'content' => 'De situatie' ) ),
			array( 'core/paragraph', array( 'placeholder' => 'Beschrijf het probleem dat de klant had…' ) ),
			array( 'core/heading', array( 'content' => 'Onze oplossing' ) ),
			array( 'core/paragraph', array( 'placeholder' => 'Wat hebben we gedaan en hoe?' ) ),
			array( 'core/heading', array( 'content' => 'Het resultaat' ) ),
			array( 'core/paragraph', array( 'placeholder' => 'Wat is het resultaat voor de klant?' ) ),
		);
		return $args;
	},
	10,
	2
);

