<?php
/**
 * Projecten: blok-bouwstenen voor overzichten.
 *
 * Het berichttype zelf staat in mu-plugins/elrobv-projecten.php.
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Query Loop met projectkaarten.
 *
 * @param bool $archief true = volgt de archiefpagina (paginering, filter op soort werk);
 *                      false = vaste lijst met de nieuwste projecten.
 * @param int  $aantal  Aantal projecten.
 * @return string
 */
function elrobv_blok_projecten( $archief = true, $aantal = 9 ) {
	$query = array(
		'queryId'  => $archief ? 10 : 11,
		'query'    => array(
			'perPage'  => $aantal,
			'pages'    => 0,
			'offset'   => 0,
			'postType' => 'project',
			'order'    => 'desc',
			'orderBy'  => 'date',
			'inherit'  => $archief,
		),
		'align'    => 'wide',
		'className' => 'elro-projecten',
	);

	$kaart = '<!-- wp:group {"className":"elro-project-card","layout":{"type":"default"}} -->
<div class="wp-block-group elro-project-card"><!-- wp:post-featured-image {"aspectRatio":"4/3","className":"elro-project-card__image"} /-->

<!-- wp:group {"className":"elro-project-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group elro-project-card__body"><!-- wp:post-terms {"term":"project_dienst","separator":" · ","className":"elro-project-card__terms","fontSize":"x-small"} /-->

<!-- wp:post-title {"level":' . ( $archief ? 2 : 3 ) . ',"isLink":true,"className":"elro-project-card__title","fontSize":"large"} /-->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"acf/field","args":{"key":"plaats"}}}},"className":"elro-project-card__plaats elro-toon-als--plaats","fontSize":"x-small"} -->
<p class="elro-project-card__plaats elro-toon-als--plaats has-x-small-font-size"></p>
<!-- /wp:paragraph -->

<!-- wp:post-excerpt {"excerptLength":22,"className":"elro-project-card__excerpt","textColor":"muted","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->';

	$paginering = $archief ? '

<!-- wp:query-pagination {"paginationArrow":"chevron","className":"elro-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"Vorige"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Volgende"} /-->
<!-- /wp:query-pagination -->' : '';

	return '<!-- wp:query ' . wp_json_encode( $query, JSON_UNESCAPED_SLASHES ) . ' -->
<div class="wp-block-query alignwide elro-projecten"><!-- wp:post-template {"className":"elro-projecten__grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
' . $kaart . '
<!-- /wp:post-template -->' . $paginering . '

<!-- wp:query-no-results -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Binnenkort vindt u hier een selectie van onze projecten.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->';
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

/**
 * ACF-afbeeldingsvelden in een gekoppeld afbeeldingsblok: ACF geeft voor een
 * afbeelding (array) geen waarde door, dus hier leveren we URL en alt-tekst.
 */
add_filter(
	'acf/blocks/binding_value',
	function ( $value, $source_attrs, $block_instance, $attribute_name ) {
		if ( ! in_array( $attribute_name, array( 'url', 'alt' ), true ) || empty( $source_attrs['key'] ) || ! function_exists( 'get_field' ) ) {
			return $value;
		}

		$afbeelding = get_field( $source_attrs['key'] );
		if ( ! is_array( $afbeelding ) || empty( $afbeelding['url'] ) ) {
			return $value;
		}

		if ( 'url' === $attribute_name ) {
			return $afbeelding['sizes']['large'] ?? $afbeelding['url'];
		}

		return $afbeelding['alt'] ?? '';
	},
	10,
	4
);

/**
 * Blokken verbergen als een ACF-veld leeg is.
 *
 * Geef een blok de CSS-klasse "elro-toon-als--{veldnaam}" (meerdere mag). Het
 * blok wordt alleen getoond als minstens één van die velden gevuld is.
 */
add_filter(
	'render_block',
	function ( $html, $block ) {
		$klassen = $block['attrs']['className'] ?? '';
		if ( ! $klassen || false === strpos( $klassen, 'elro-toon-als--' ) || ! function_exists( 'get_field' ) ) {
			return $html;
		}

		preg_match_all( '/elro-toon-als--([a-z0-9_]+)/', $klassen, $m );
		foreach ( $m[1] as $veld ) {
			$waarde = get_field( $veld );
			if ( ! empty( $waarde ) ) {
				return $html;
			}
		}

		return '';
	},
	10,
	2
);
