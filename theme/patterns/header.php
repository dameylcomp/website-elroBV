<?php
/**
 * Title: Header
 * Slug: elrobv/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Logo, hoofdmenu (met hamburgermenu op mobiel) en oranje CTA-knop.
 *
 * @package elrobv
 */

$elrobv_home = home_url( '/' );
?>
<!-- wp:group {"align":"full","className":"elro-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"navy-950","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull elro-header has-navy-950-background-color has-background" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:group {"align":"wide","className":"elro-header__bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide elro-header__bar">
<!-- wp:group {"className":"elro-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group elro-brand">
<!-- wp:image {"width":"80px","sizeSlug":"full","linkDestination":"none","className":"elro-brand__mark"} -->
<figure class="wp-block-image size-full is-resized elro-brand__mark"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-mark.png' ) ); ?>" alt="" style="width:80px"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"elro-brand__name"} -->
<p class="elro-brand__name"><a href="<?php echo esc_url( $elrobv_home ); ?>">Onderhoudsbedrijf<br>ELRO B.V.</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"navy-950","overlayTextColor":"white","className":"elro-nav","style":{"typography":{"fontWeight":"600"},"spacing":{"blockGap":"var:preset|spacing|50"}},"fontSize":"small","layout":{"type":"flex","justifyContent":"center"},"ariaLabel":"Hoofdmenu"} -->
<!-- wp:navigation-link {"label":"Over ELRO","url":"<?php echo esc_url( $elrobv_home . 'over-elro/' ); ?>","kind":"custom"} /-->

<!-- wp:navigation-submenu {"label":"Diensten","url":"<?php echo esc_url( $elrobv_home . 'diensten/' ); ?>","kind":"custom"} -->
<!-- wp:navigation-link {"label":"Vochtwering","url":"<?php echo esc_url( $elrobv_home . 'diensten/vochtwering/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Kelderafdichting","url":"<?php echo esc_url( $elrobv_home . 'diensten/kelderafdichting/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Schimmelbestrijding","url":"<?php echo esc_url( $elrobv_home . 'diensten/schimmelbestrijding/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Optrekkend vocht","url":"<?php echo esc_url( $elrobv_home . 'diensten/optrekkend-vocht/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Doorslaand vocht","url":"<?php echo esc_url( $elrobv_home . 'diensten/doorslaand-vocht/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Condensproblemen","url":"<?php echo esc_url( $elrobv_home . 'diensten/condensproblemen/' ); ?>","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-link {"label":"Projecten","url":"<?php echo esc_url( $elrobv_home . 'projecten/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Kenniscentrum","url":"<?php echo esc_url( $elrobv_home . 'kenniscentrum/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Reviews","url":"<?php echo esc_url( $elrobv_home . 'reviews/' ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Contact","url":"<?php echo esc_url( $elrobv_home . 'contact/' ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:buttons {"className":"elro-header__cta"} -->
<div class="wp-block-buttons elro-header__cta">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $elrobv_home . 'contact/' ); ?>">Gratis inspectie aanvragen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
