<?php
/**
 * Title: Portada — Hero
 * Slug: afa-poveda/home-hero
 * Categories: featured, afa-poveda
 * Keywords: portada, hero, inicio
 * Description: Hero de la portada con ilustración, titular, texto de bienvenida y CTA móvil.
 *
 * @package afa-poveda
 */

$afa_hero_img = afa_poveda_asset_uri( 'assets/images/home-hero.svg' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $afa_hero_img ); ?>","dimRatio":100,"isUserOverlayColor":true,"customGradient":"linear-gradient(90deg,rgb(95,208,188) 0%,rgb(95,208,188) 46%,rgba(95,208,188,0.85) 54%,rgba(95,208,188,0) 72%)","focalPoint":{"x":1,"y":0.5},"minHeight":420,"minHeightUnit":"px","contentPosition":"center left","isDark":false,"align":"wide","className":"afa-home-hero","style":{"border":{"radius":"12px"},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
<div class="wp-block-cover alignwide afa-home-hero has-custom-content-position is-position-center-left" style="border-radius:12px;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60);min-height:420px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $afa_hero_img ); ?>" style="object-position:100% 50%" data-object-fit="cover" data-object-position="100% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(90deg,rgb(95,208,188) 0%,rgb(95,208,188) 46%,rgba(95,208,188,0.85) 54%,rgba(95,208,188,0) 72%)"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"afa-home-hero__content","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group afa-home-hero__content"><!-- wp:heading {"level":1,"textColor":"accent","fontSize":"huge","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-accent-color has-text-color has-heading-font-family has-huge-font-size"><?php esc_html_e( 'Construyendo juntos el futuro de nuestras hijas e hijos.', 'afa-poveda' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent","fontSize":"large"} -->
<p class="has-accent-color has-text-color has-large-font-size"><?php esc_html_e( 'Bienvenido al portal de la Asociación de Familias de Alumnos del CEIP Padre Poveda.', 'afa-poveda' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"afa-home-hero__cta"} -->
<div class="wp-block-buttons afa-home-hero__cta"><!-- wp:button {"backgroundColor":"accent","textColor":"base","className":"is-style-fill"} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-base-color has-accent-background-color has-text-color has-background wp-element-button" href="#afa-accesos"><?php esc_html_e( 'Descubre más', 'afa-poveda' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
