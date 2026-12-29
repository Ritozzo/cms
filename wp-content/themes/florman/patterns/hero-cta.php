<?php
/**
 * Title: Hero FLORMAN z wezwaniem do działania
 * Slug: florman/hero-cta
 * Categories: featured, banner
 * Description: Sekcja otwierająca FLORMAN: ciemna okładka, nagłówek H1, jedno zdanie korzyści i przycisk CTA.
 * Keywords: hero, okładka, cta, florman
 * Nakładka ma stały kolor #1C1F1E, żeby biały tekst był czytelny także w wariancie „Ciemny”.
 */

$cta = esc_html__( 'Wybierz okazję', 'florman' );
?>
<!-- wp:cover {"customOverlayColor":"#1C1F1E","dimRatio":80,"minHeight":480,"isDark":true,"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-dark" style="min-height:480px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-80 has-background-dim" style="background-color:#1C1F1E"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Kwiaty bez zgadywania', 'florman' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Wybierz okazję i budżet — resztę bierzemy na siebie. Bukiet z dostawą jutro w Poznaniu.', 'florman' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/okazje/' ) ); ?>"><?php echo $cta; ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
