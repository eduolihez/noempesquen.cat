<?php
/**
 * Title: Pàgina no trobada
 * Slug: noempesquen/404
 * Inserter: no
 *
 * @package noempesquen
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:html -->
<section class="nep-rotul" aria-labelledby="nep-titol">
<div class="nep-dins nep-rotul__dins">
<h1 id="nep-titol"><?php echo esc_html_x( 'No s\'ha trobat la pàgina', 'tema', 'noempesquen' ); ?></h1>
<p><?php echo esc_html_x( 'L\'adreça no existeix o la pàgina s\'ha mogut. No passa res: torna a l\'inici o entra a jugar.', 'tema', 'noempesquen' ); ?></p>
</div>
</section>
<div class="nep-corda" aria-hidden="true"></div>
<div class="nep-dins nep-prosa">
<p><a class="nep-btn nep-btn--lot nep-btn--gran" href="<?php echo esc_url( nep_tema_url( 'simulador' ) ); ?>"><?php echo esc_html_x( 'Entra a jugar', 'tema', 'noempesquen' ); ?></a></p>
<p><a href="<?php echo esc_url( nep_tema_url( 'inici' ) ); ?>"><?php echo esc_html_x( 'Torna a l\'inici', 'tema', 'noempesquen' ); ?></a></p>
</div>
<!-- /wp:html -->
