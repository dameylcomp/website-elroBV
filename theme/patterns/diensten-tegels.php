<?php
/**
 * Title: Diensttegels
 * Slug: elrobv/diensten-tegels
 * Categories: elrobv
 * Keywords: diensten, tegels, services
 * Description: Zes klikbare tegels met icoon voor de diensten.
 * Viewport Width: 1440
 *
 * @package elrobv
 */

$elrobv_home = home_url( '/' );
?>
<!-- wp:group {"anchor":"diensten","align":"full","className":"elro-tiles","layout":{"type":"constrained"}} -->
<div id="diensten" class="wp-block-group alignfull elro-tiles">
<!-- wp:group {"align":"wide","className":"elro-tiles__grid","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide elro-tiles__grid">
<!-- wp:group {"className":"elro-tile","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group elro-tile">
<!-- wp:html -->
<?php echo elrobv_icon( 'druppel', 'light' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"elro-tile__label"} -->
<p class="elro-tile__label"><a href="<?php echo esc_url( $elrobv_home . 'diensten/vochtwering/' ); ?>">Vochtwering</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"elro-tile","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group elro-tile">
<!-- wp:html -->
<?php echo elrobv_icon( 'huis', 'orange' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"elro-tile__label"} -->
<p class="elro-tile__label"><a href="<?php echo esc_url( $elrobv_home . 'diensten/kelderafdichting/' ); ?>">Kelderafdichting</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"elro-tile","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group elro-tile">
<!-- wp:html -->
<?php echo elrobv_icon( 'schimmel', 'orange' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"elro-tile__label"} -->
<p class="elro-tile__label"><a href="<?php echo esc_url( $elrobv_home . 'diensten/schimmelbestrijding/' ); ?>">Schimmelbestrijding</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"elro-tile","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group elro-tile">
<!-- wp:html -->
<?php echo elrobv_icon( 'optrekkend', 'orange' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"elro-tile__label"} -->
<p class="elro-tile__label"><a href="<?php echo esc_url( $elrobv_home . 'diensten/optrekkend-vocht/' ); ?>">Optrekkend vocht</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"elro-tile","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group elro-tile">
<!-- wp:html -->
<?php echo elrobv_icon( 'doorslaand', 'blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"elro-tile__label"} -->
<p class="elro-tile__label"><a href="<?php echo esc_url( $elrobv_home . 'diensten/doorslaand-vocht/' ); ?>">Doorslaand vocht</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"elro-tile","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group elro-tile">
<!-- wp:html -->
<?php echo elrobv_icon( 'condens', 'blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"elro-tile__label"} -->
<p class="elro-tile__label"><a href="<?php echo esc_url( $elrobv_home . 'diensten/condensproblemen/' ); ?>">Condensproblemen</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
