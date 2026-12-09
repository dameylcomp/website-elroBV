<?php
/**
 * Title: Artikelen (overzicht)
 * Slug: elrobv/artikelen-archief
 * Categories: elrobv
 * Inserter: no
 * Description: Artikelkaarten met paginering, voor de archieftemplates van het Kenniscentrum.
 *
 * @package elrobv
 */
?>
<!-- wp:group {"align":"full","className":"elro-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull elro-section" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<?php echo elrobv_blok_artikelen( true, 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
