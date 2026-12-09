<?php
/**
 * Projecten (berichttype "project", via ACF in acf-json/).
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

const ELROBV_QUERY_MEER_PROJECTEN = 12;

/**
 * Query Loop met projectkaarten.
 *
 * @param bool $archief true = archiefpagina (paginering, filter); false = nieuwste projecten.
 * @param int  $aantal  Aantal projecten.
 * @return string
 */
function elrobv_blok_projecten( $archief = true, $aantal = 12, $query_id = 0 ) {
	return elrobv_blok_kaarten(
		array(
			'post_type' => 'project',
			'taxonomy'  => 'project_dienst',
			'archief'   => $archief,
			'aantal'    => $aantal,
			'query_id'  => $query_id ? $query_id : ( $archief ? 10 : 11 ),
			'kaart'     => elrobv_projectkaart( $archief ? 2 : 3 ),
			'kolommen'  => 3,
			'leeg'      => 'Binnenkort vindt u hier een selectie van onze projecten.',
		)
	);
}

/**
 * Projectkaart: foto, titel, soort werk, projectgegevens en "Project bekijken".
 * De hele kaart is klikbaar via de titel.
 *
 * @param int $kop Kopniveau van de titel.
 * @return string
 */
function elrobv_projectkaart( $kop = 2 ) {
	$feit = function ( $veld, $label ) {
		$waarde = array(
			'metadata'  => array( 'bindings' => array( 'content' => array( 'source' => 'acf/field', 'args' => array( 'key' => $veld ) ) ) ),
			'className' => 'elro-kaartfeit__waarde',
		);
		return '<!-- wp:group {"className":"elro-kaartfeit elro-toon-als--' . $veld . '","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group elro-kaartfeit elro-toon-als--' . $veld . '"><!-- wp:paragraph {"className":"elro-kaartfeit__label"} -->
<p class="elro-kaartfeit__label">' . esc_html( $label ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph ' . wp_json_encode( $waarde, JSON_UNESCAPED_SLASHES ) . ' -->
<p class="elro-kaartfeit__waarde"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->';
	};

	return '<!-- wp:group {"className":"elro-post-card elro-projectkaart","layout":{"type":"default"}} -->
<div class="wp-block-group elro-post-card elro-projectkaart"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"elro-post-card__image"} /-->

<!-- wp:group {"className":"elro-post-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group elro-post-card__body"><!-- wp:post-title {"level":' . (int) $kop . ',"isLink":true,"className":"elro-post-card__title","fontSize":"large"} /-->

<!-- wp:post-terms {"term":"project_dienst","separator":" · ","className":"elro-post-card__terms","fontSize":"x-small"} /-->

<!-- wp:group {"className":"elro-kaartfeiten","layout":{"type":"default"}} -->
<div class="wp-block-group elro-kaartfeiten">' . $feit( 'plaats', 'Plaats' ) . "\n\n" . $feit( 'type_pand', 'Type pand' ) . "\n\n" . $feit( 'jaar', 'Uitgevoerd' ) . '</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"elro-post-card__more"} -->
<p class="elro-post-card__more">Project bekijken</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->';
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
			array( 'core/heading', array( 'content' => 'Foto\'s van het project' ) ),
			array(
				'core/gallery',
				array(
					'linkTo'   => 'lightbox',
					'columns'  => 3,
					'sizeSlug' => 'large',
				),
			),
		);
		return $args;
	},
	10,
	2
);


/**
 * "Meer projecten": het project dat je bekijkt niet nog eens tonen.
 */
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		if ( ( $block->context['queryId'] ?? 0 ) === ELROBV_QUERY_MEER_PROJECTEN && is_singular( 'project' ) ) {
			$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), array( get_queried_object_id() ) );
		}
		return $query;
	},
	10,
	2
);
