<?php
/**
 * Title: Opinie klientów
 * Slug: florman/opinie
 * Categories: testimonials
 * Description: Nagłówek H2 i cytat klienta (opinia przykładowa) jako dowód społeczny.
 * Keywords: opinie, cytat, referencje, florman
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Opinie', 'florman' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( '„Zamówiłem w trzy minuty, w drodze z pracy. Żona do dziś myśli, że sam to wymyśliłem.”', 'florman' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Marek, klient (opinia przykładowa)', 'florman' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->
