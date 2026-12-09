<?php
/**
 * Gedeelde bouwstenen voor berichttypes met ACF (projecten, artikelen):
 * kaartenoverzicht, ACF-afbeeldingen in blokken en verbergen van lege velden.
 *
 * Berichttypes, taxonomieën en velden staan in acf-json/ (ACF local JSON).
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Query Loop met kaarten.
 *
 * @param array $args {
 *     @type string $post_type  Berichttype.
 *     @type string $taxonomy   Taxonomie voor het label boven de titel.
 *     @type bool   $archief    true = volgt de archiefpagina (paginering, filter);
 *                              false = vaste lijst met de nieuwste berichten.
 *     @type int    $aantal     Aantal kaarten.
 *     @type int    $query_id   Uniek queryId.
 *     @type string $meta_blok  Extra blok-markup onder de titel (bijv. plaats of leestijd).
 *     @type string $leeg       Tekst als er niets is.
 *     @type int    $kolommen   Aantal kolommen.
 *     @type string $kaart      Eigen kaart-markup (vervangt de standaardkaart).
 * }
 * @return string
 */
function elrobv_blok_kaarten( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'post_type' => 'post',
			'taxonomy'  => 'category',
			'archief'   => true,
			'aantal'    => 9,
			'query_id'  => 10,
			'meta_blok' => '',
			'kaart'     => '',
			'leeg'      => 'Er is nog niets gepubliceerd.',
			'kolommen'  => 4,
		)
	);

	$query = array(
		'queryId'   => (int) $args['query_id'],
		'query'     => array(
			'perPage'  => (int) $args['aantal'],
			'pages'    => 0,
			'offset'   => 0,
			'postType' => $args['post_type'],
			'order'    => 'desc',
			'orderBy'  => 'date',
			'inherit'  => (bool) $args['archief'],
		),
		'align'     => 'wide',
		'className' => 'elro-kaarten',
	);

	$meta = $args['meta_blok'] ? "\n\n" . $args['meta_blok'] : '';

	$kaart = '<!-- wp:group {"className":"elro-post-card","layout":{"type":"default"}} -->
<div class="wp-block-group elro-post-card"><!-- wp:post-featured-image {"aspectRatio":"16/10","className":"elro-post-card__image"} /-->

<!-- wp:group {"className":"elro-post-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group elro-post-card__body"><!-- wp:post-terms {"term":"' . esc_attr( $args['taxonomy'] ) . '","separator":" · ","className":"elro-post-card__terms","fontSize":"x-small"} /-->

<!-- wp:post-title {"level":' . ( $args['archief'] ? 2 : 3 ) . ',"isLink":true,"className":"elro-post-card__title","fontSize":"medium"} /-->' . $meta . '

<!-- wp:post-excerpt {"excerptLength":16,"className":"elro-post-card__excerpt","textColor":"muted","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->';

	if ( $args['kaart'] ) {
		$kaart = $args['kaart'];
	}

	$paginering = $args['archief'] ? '

<!-- wp:query-pagination {"paginationArrow":"chevron","className":"elro-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous {"label":"Vorige"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"Volgende"} /-->
<!-- /wp:query-pagination -->' : '';

	return '<!-- wp:query ' . wp_json_encode( $query, JSON_UNESCAPED_SLASHES ) . ' -->
<div class="wp-block-query alignwide elro-kaarten"><!-- wp:post-template {"className":"elro-kaarten__grid","layout":{"type":"grid","columnCount":' . (int) $args['kolommen'] . ',"minimumColumnWidth":"15rem"}} -->
' . $kaart . '
<!-- /wp:post-template -->' . $paginering . '

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"elro-geen-resultaat","textColor":"muted"} -->
<p class="elro-geen-resultaat has-muted-color has-text-color">' . esc_html( $args['leeg'] ) . '</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->';
}

/**
 * Paragraaf gekoppeld aan een ACF-veld.
 *
 * @param string $veld   Veldnaam.
 * @param string $klasse Extra CSS-klasse(n).
 * @param bool   $verberg Verbergen als het veld leeg is.
 * @return string
 */
function elrobv_blok_acf_tekst( $veld, $klasse = '', $verberg = true ) {
	$klasse = trim( $klasse . ( $verberg ? ' elro-toon-als--' . $veld : '' ) );
	$attrs  = array(
		'metadata'  => array( 'bindings' => array( 'content' => array( 'source' => 'acf/field', 'args' => array( 'key' => $veld ) ) ) ),
		'className' => $klasse,
		'fontSize'  => 'x-small',
	);
	return '<!-- wp:paragraph ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES ) . ' -->
<p class="' . esc_attr( $klasse ) . ' has-x-small-font-size"></p>
<!-- /wp:paragraph -->';
}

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

/**
 * Standaardtermen voor "Soort werk" (projecten) en "Onderwerp" (artikelen).
 * Termen staan in de database, niet in acf-json; daarom bij themeactivatie
 * aanmaken als ze nog niet bestaan.
 */
function elrobv_maak_termen() {
	$diensten = array(
		'vochtwering'         => 'Vochtwering',
		'kelderafdichting'    => 'Kelderafdichting',
		'schimmelbestrijding' => 'Schimmelbestrijding',
		'optrekkend-vocht'    => 'Optrekkend vocht',
		'doorslaand-vocht'    => 'Doorslaand vocht',
		'condensproblemen'    => 'Condensproblemen',
	);

	$termen = array(
		'project_dienst'   => $diensten,
		'kennis_onderwerp' => $diensten + array( 'preventie-en-onderhoud' => 'Preventie en onderhoud' ),
	);

	foreach ( $termen as $taxonomie => $lijst ) {
		if ( ! taxonomy_exists( $taxonomie ) ) {
			continue;
		}
		foreach ( $lijst as $slug => $naam ) {
			if ( ! term_exists( $slug, $taxonomie ) ) {
				wp_insert_term( $naam, $taxonomie, array( 'slug' => $slug ) );
			}
		}
	}
}
add_action( 'after_switch_theme', 'elrobv_maak_termen', 20 );

/**
 * Filterrij met termen ("Alle projecten", "Vochtwering", ...).
 *
 * In een template staat een lege groep met de klassen
 * "elro-filter elro-filter--{taxonomie}"; die wordt hier bij het tonen gevuld
 * met links naar het overzicht en de termen die berichten hebben. Zo blijft
 * de rij actueel, ook als de template in de site-editor is aangepast.
 */
add_filter(
	'render_block',
	function ( $html, $block ) {
		$klassen = $block['attrs']['className'] ?? '';
		if ( 'core/group' !== $block['blockName'] || ! preg_match( '/elro-filter--([a-z0-9_]+)/', $klassen, $m ) ) {
			return $html;
		}

		$taxonomie = get_taxonomy( $m[1] );
		if ( ! $taxonomie || empty( $taxonomie->object_type[0] ) ) {
			return '';
		}

		$termen = get_terms(
			array(
				'taxonomy'   => $taxonomie->name,
				'hide_empty' => true,
			)
		);
		if ( is_wp_error( $termen ) || ! $termen ) {
			return '';
		}

		$post_type = get_post_type_object( $taxonomie->object_type[0] );
		$actief    = is_tax( $taxonomie->name ) ? get_queried_object_id() : 0;
		$alle_tekst = 'project' === $post_type->name ? 'Alle projecten' : 'Alle artikelen';

		$items   = array();
		$items[] = sprintf(
			'<li><a href="%s"%s>%s</a></li>',
			esc_url( get_post_type_archive_link( $post_type->name ) ),
			$actief ? '' : ' aria-current="page"',
			esc_html( $alle_tekst )
		);
		foreach ( $termen as $term ) {
			$items[] = sprintf(
				'<li><a href="%s"%s>%s</a></li>',
				esc_url( get_term_link( $term ) ),
				$actief === $term->term_id ? ' aria-current="page"' : '',
				esc_html( $term->name )
			);
		}

		return sprintf(
			'<nav class="elro-filter alignwide" aria-label="%s"><ul>%s</ul></nav>',
			esc_attr( 'Filter op ' . strtolower( $taxonomie->labels->singular_name ) ),
			implode( '', $items )
		);
	},
	10,
	2
);
