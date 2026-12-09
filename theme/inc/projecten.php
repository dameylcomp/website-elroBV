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
