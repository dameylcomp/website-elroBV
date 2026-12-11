<?php
/**
 * Title: Hero
 * Slug: elrobv/hero
 * Categories: elrobv, banner
 * Keywords: hero, header, intro
 * Description: Grote openingssectie met kop, voordelen, knoppen en callout op een foto.
 * Viewport Width: 1440
 *
 * @package elrobv
 */

$elrobv_home = home_url( '/' );
?>
<!-- wp:group {"align":"full","className":"elro-hero","backgroundColor":"navy-950","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull elro-hero has-navy-950-background-color has-background">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"elro-hero__photo"} -->
<figure class="wp-block-image size-full elro-hero__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-placeholder.webp' ) ); ?>" alt="Medewerker van ELRO meet het vochtgehalte van een kelderwand met schimmel"/></figure>
<!-- /wp:image -->

<!-- wp:columns {"align":"wide","className":"elro-hero__inner"} -->
<div class="wp-block-columns alignwide elro-hero__inner">
<!-- wp:column {"width":"60%","className":"elro-hero__content"} -->
<div class="wp-block-column elro-hero__content" style="flex-basis:60%">
<!-- wp:heading {"level":1,"className":"elro-hero__title"} -->
<h1 class="wp-block-heading elro-hero__title">Specialist in <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color">vochtwering, kelderafdichting</mark> en <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color">schimmel</mark>bestrijding</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"elro-hero__lead","textColor":"muted","fontSize":"large"} -->
<p class="elro-hero__lead has-muted-color has-text-color has-large-font-size">Duurzame oplossingen voor een gezond en droog huis</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-horizontaal elro-hero__checks"} -->
<ul class="wp-block-list is-style-horizontaal elro-hero__checks"><!-- wp:list-item -->
<li>Meer dan 25 jaar ervaring</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Vrijblijvende inspectie</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Duurzame resultaten</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"elro-hero__buttons"} -->
<div class="wp-block-buttons elro-hero__buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $elrobv_home . 'contact/' ); ?>">Gratis inspectie aanvragen</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="#diensten">Onze diensten</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"40%","className":"elro-hero__aside"} -->
<div class="wp-block-column is-vertically-aligned-bottom elro-hero__aside" style="flex-basis:40%">
<!-- wp:group {"className":"elro-callout","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group elro-callout">
<!-- wp:html -->
<?php echo elrobv_icon( 'schild', 'orange' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<!-- /wp:html -->

<!-- wp:group {"className":"elro-callout__text","layout":{"type":"default"}} -->
<div class="wp-block-group elro-callout__text">
<!-- wp:paragraph {"className":"elro-callout__title"} -->
<p class="elro-callout__title">Vochtproblemen?</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Wij helpen u snel en vakkundig.<br>Vraag een gratis inspectie aan!</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
