<?php
/**
 * Title: Footer
 * Slug: elrobv/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package elrobv
 */
?>
<!-- wp:group {"align":"full","className":"elro-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"navy-950","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull elro-footer has-navy-950-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
<p class="has-text-align-center has-muted-color has-text-color has-small-font-size">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Onderhoudsbedrijf ELRO B.V.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
