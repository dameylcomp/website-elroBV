<?php
/**
 * Kenniscentrum (berichttype "artikel", via ACF in acf-json/).
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

const ELROBV_QUERY_MEER_ARTIKELEN = 21;

/**
 * Query Loop met artikelkaarten.
 *
 * @param bool $archief  true = archiefpagina (paginering, filter); false = nieuwste artikelen.
 * @param int  $aantal   Aantal artikelen.
 * @param int  $query_id Uniek queryId (gebruik ELROBV_QUERY_MEER_ARTIKELEN om het huidige artikel over te slaan).
 * @return string
 */
function elrobv_blok_artikelen( $archief = true, $aantal = 12, $query_id = 0 ) {
	$leestijd = '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"elrobv/leestijd"}}},"className":"elro-post-card__meta","fontSize":"x-small"} -->
<p class="elro-post-card__meta has-x-small-font-size"></p>
<!-- /wp:paragraph -->';

	return elrobv_blok_kaarten(
		array(
			'post_type' => 'artikel',
			'taxonomy'  => 'kennis_onderwerp',
			'archief'   => $archief,
			'aantal'    => $aantal,
			'query_id'  => $query_id ? $query_id : ( $archief ? 20 : 22 ),
			'meta_blok' => $leestijd,
			'leeg'      => 'Binnenkort vindt u hier artikelen en tips over vocht, schimmel en kelders.',
		)
	);
}

/**
 * Leestijd in minuten: het ACF-veld, of berekend uit de tekst (200 woorden per minuut).
 *
 * @param int $post_id Bericht-ID.
 * @return int
 */
function elrobv_leestijd( $post_id ) {
	$handmatig = function_exists( 'get_field' ) ? (int) get_field( 'leestijd', $post_id ) : 0;
	if ( $handmatig > 0 ) {
		return $handmatig;
	}
	$woorden = str_word_count( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $post_id ) ) ) );
	return max( 1, (int) ceil( $woorden / 200 ) );
}

/**
 * Blok-koppelingen:
 * - elrobv/leestijd: "5 min leestijd".
 * - elrobv/dienst: URL en knoptekst van de gekoppelde dienstpagina (ACF-veld dienst_pagina).
 */
add_action(
	'init',
	function () {
		if ( ! function_exists( 'register_block_bindings_source' ) ) {
			return;
		}

		register_block_bindings_source(
			'elrobv/leestijd',
			array(
				'label'              => 'Leestijd',
				'uses_context'       => array( 'postId' ),
				'get_value_callback' => function ( $args, $block ) {
					$post_id = $block->context['postId'] ?? get_the_ID();
					return $post_id ? sprintf( '%d min leestijd', elrobv_leestijd( $post_id ) ) : '';
				},
			)
		);

		register_block_bindings_source(
			'elrobv/dienst',
			array(
				'label'              => 'Bijbehorende dienst',
				'uses_context'       => array( 'postId' ),
				'get_value_callback' => function ( $args, $block, $attribuut ) {
					$post_id = $block->context['postId'] ?? get_the_ID();
					$url     = ( $post_id && function_exists( 'get_field' ) ) ? get_field( 'dienst_pagina', $post_id ) : '';
					if ( ! $url ) {
						return '';
					}
					if ( 'url' === $attribuut ) {
						return $url;
					}
					$pagina = url_to_postid( $url );
					return $pagina ? 'Meer over ' . strtolower( get_the_title( $pagina ) ) : 'Meer over deze dienst';
				},
			)
		);
	}
);

/**
 * "Meer artikelen": het artikel dat je leest niet nog eens tonen.
 */
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		if ( ( $block->context['queryId'] ?? 0 ) === ELROBV_QUERY_MEER_ARTIKELEN && is_singular( 'artikel' ) ) {
			$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), array( get_queried_object_id() ) );
		}
		return $query;
	},
	10,
	2
);

/**
 * Startopzet in de editor voor een nieuw artikel.
 */
add_filter(
	'register_post_type_args',
	function ( $args, $post_type ) {
		if ( 'artikel' !== $post_type ) {
			return $args;
		}
		$args['template'] = array(
			array( 'core/paragraph', array( 'placeholder' => 'Begin met een korte inleiding: welk probleem of welke vraag behandelt dit artikel?' ) ),
			array( 'core/heading', array( 'placeholder' => 'Tussenkop' ) ),
			array( 'core/paragraph', array( 'placeholder' => 'Uitleg…' ) ),
		);
		return $args;
	},
	10,
	2
);
