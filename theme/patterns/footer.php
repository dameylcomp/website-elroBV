<?php
/**
 * Title: Footer
 * Slug: elrobv/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: CTA-balk, bedrijfsgegevens, menu's en copyrightregel.
 *
 * @package elrobv
 */

$elrobv_home = home_url( '/' );
?>
<!-- wp:group {"align":"full","className":"elro-footer","backgroundColor":"navy-950","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull elro-footer has-navy-950-background-color has-background">
<!-- wp:group {"align":"wide","className":"elro-footer__cta","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide elro-footer__cta">
<!-- wp:group {"className":"elro-footer__cta-text","layout":{"type":"default"}} -->
<div class="wp-block-group elro-footer__cta-text">
<!-- wp:heading {"className":"elro-footer__cta-title"} -->
<h2 class="wp-block-heading elro-footer__cta-title">Last van <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color">vocht of schimmel</mark>?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Wij komen vrijblijvend langs voor een inspectie en een eerlijk advies.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $elrobv_home . 'contact/' ); ?>">Gratis inspectie aanvragen</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"elro-footer__cols"} -->
<div class="wp-block-columns alignwide elro-footer__cols">
<!-- wp:column {"width":"34%","className":"elro-footer__col elro-footer__col--brand"} -->
<div class="wp-block-column elro-footer__col elro-footer__col--brand" style="flex-basis:34%">
<!-- wp:group {"className":"elro-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group elro-brand">
<!-- wp:image {"width":"64px","sizeSlug":"full","linkDestination":"none","className":"elro-brand__mark"} -->
<figure class="wp-block-image size-full is-resized elro-brand__mark"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-mark.png' ) ); ?>" alt="" style="width:64px"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"elro-brand__name"} -->
<p class="elro-brand__name"><a href="<?php echo esc_url( $elrobv_home ); ?>">Onderhoudsbedrijf<br>ELRO B.V.</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size">Al meer dan 25 jaar specialist in vochtwering, kelderafdichting en schimmelbestrijding. Duurzame oplossingen voor een gezond en droog huis.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"elro-footer__col"} -->
<div class="wp-block-column elro-footer__col">
<!-- wp:heading {"className":"elro-footer__heading"} -->
<h2 class="wp-block-heading elro-footer__heading">Diensten</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"elro-footer__links"} -->
<ul class="wp-block-list elro-footer__links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'diensten/vochtwering/' ); ?>">Vochtwering</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'diensten/kelderafdichting/' ); ?>">Kelderafdichting</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'diensten/schimmelbestrijding/' ); ?>">Schimmelbestrijding</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'diensten/optrekkend-vocht/' ); ?>">Optrekkend vocht</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'diensten/doorslaand-vocht/' ); ?>">Doorslaand vocht</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'diensten/condensproblemen/' ); ?>">Condensproblemen</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"elro-footer__col"} -->
<div class="wp-block-column elro-footer__col">
<!-- wp:heading {"className":"elro-footer__heading"} -->
<h2 class="wp-block-heading elro-footer__heading">ELRO</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"elro-footer__links"} -->
<ul class="wp-block-list elro-footer__links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'over-elro/' ); ?>">Over ELRO</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'projecten/' ); ?>">Projecten</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'kenniscentrum/' ); ?>">Kenniscentrum</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'reviews/' ); ?>">Reviews</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $elrobv_home . 'contact/' ); ?>">Contact</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"elro-footer__col elro-footer__col--contact"} -->
<div class="wp-block-column elro-footer__col elro-footer__col--contact">
<!-- wp:heading {"className":"elro-footer__heading"} -->
<h2 class="wp-block-heading elro-footer__heading">Contact</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"elro-footer__contact-item","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group elro-footer__contact-item">
<!-- wp:html -->
<?php echo elrobv_icon( 'locatie', 'orange' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph -->
<p>[Straat en huisnummer]<br>[Postcode en plaats]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"elro-footer__contact-item","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group elro-footer__contact-item">
<!-- wp:html -->
<?php echo elrobv_icon( 'telefoon', 'orange' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph -->
<p>[Telefoonnummer]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"elro-footer__contact-item","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group elro-footer__contact-item">
<!-- wp:html -->
<?php echo elrobv_icon( 'mail', 'orange' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:paragraph -->
<p>[E-mailadres]</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"elro-footer__bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide elro-footer__bottom">
<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Onderhoudsbedrijf ELRO B.V. · KvK [nummer]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"elro-footer__legal","fontSize":"x-small"} -->
<p class="elro-footer__legal has-x-small-font-size"><a href="<?php echo esc_url( $elrobv_home . 'privacyverklaring/' ); ?>">Privacyverklaring</a> <a href="<?php echo esc_url( $elrobv_home . 'algemene-voorwaarden/' ); ?>">Algemene voorwaarden</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
