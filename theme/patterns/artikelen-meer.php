<?php
/**
 * Title: Meer artikelen
 * Slug: elrobv/artikelen-meer
 * Categories: elrobv
 * Inserter: no
 * Description: Drie andere artikelen onder een artikel (het huidige artikel wordt overgeslagen).
 *
 * @package elrobv
 */
?>
<!-- wp:group {"align":"full","className":"elro-section elro-meer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"navy-900","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull elro-section elro-meer has-navy-900-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","className":"elro-section__kop","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide elro-section__kop">
<!-- wp:heading -->
<h2 class="wp-block-heading">Meer uit het <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color">Kenniscentrum</mark></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/kenniscentrum/' ) ); ?>">Alle artikelen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<?php echo elrobv_blok_artikelen( false, 4, ELROBV_QUERY_MEER_ARTIKELEN ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
