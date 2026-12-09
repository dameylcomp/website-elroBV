<?php
/**
 * Title: Recente projecten
 * Slug: elrobv/projecten-recent
 * Categories: elrobv
 * Keywords: projecten, portfolio, referenties
 * Description: De drie nieuwste projecten met een link naar het overzicht.
 * Viewport Width: 1440
 *
 * @package elrobv
 */
?>
<!-- wp:group {"align":"full","className":"elro-section elro-projecten-recent","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull elro-section elro-projecten-recent" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","className":"elro-section__kop","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide elro-section__kop">
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"elro-eyebrow","textColor":"blue","fontSize":"small"} -->
<p class="elro-eyebrow has-blue-color has-text-color has-small-font-size">Projecten</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Recent <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color">uitgevoerd</mark></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/projecten/' ) ); ?>">Alle projecten</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<?php echo elrobv_blok_projecten( false, 4 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</div>
<!-- /wp:group -->
