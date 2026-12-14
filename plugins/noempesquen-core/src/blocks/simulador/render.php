<?php
/**
 * Contenidor del simulador. view.js hi munta l'aplicació.
 *
 * @var array $attributes
 */

defined( 'ABSPATH' ) || exit;

$config = array(
	'dispositiu' => $attributes['dispositiu'] ?? 'auto',
	'api'        => esc_url_raw( rest_url( 'noempesquen/v1/' ) ),
	'inici'      => esc_url_raw( nep_url( '/' ) ),
	'lang'       => nep_idioma_actual(),
);

// Previsualització d'una missió (també esborrany) des del panell: mai per a anònims.
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Només llegeix un id; la ruta REST torna a comprovar els permisos amb el nonce.
$nep_previsualitza = isset( $_GET['previsualitza'] ) ? absint( wp_unslash( $_GET['previsualitza'] ) ) : 0;
if ( $nep_previsualitza && current_user_can( 'nep_gestiona_missions' ) && current_user_can( 'edit_post', $nep_previsualitza ) ) {
	$config['previsualitza'] = $nep_previsualitza;
	$config['nonce']         = wp_create_nonce( 'wp_rest' );
} else {
	// Compte del jugador: sense nonce a l'HTML (la pàgina es pot desar a la memòria cau).
	// La ruta depende del idioma: `cuenta` en ES, `ca/compte` en CA.
	$nep_pagina_compte = get_page_by_path( ( 'ca' === nep_idioma_actual() ? 'ca/' : '' ) . trim( nep_ruta_pagina( 'compte', nep_idioma_actual() ), '/' ) );
	$config['compte']  = array(
		'ajaxUrl' => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
		'url'     => $nep_pagina_compte && 'publish' === $nep_pagina_compte->post_status ? esc_url_raw( get_permalink( $nep_pagina_compte ) ) : '',
	);
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'nep-sim' ) ); ?>
	data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
	<?php // El títol es queda a l'HTML servit; l'app el substitueix en muntar-se. ?>
	<h1 class="screen-reader-text"><?php echo esc_html( get_the_title() ); ?></h1>
	<noscript><?php esc_html_e( 'Cal JavaScript per fer servir el simulador.', 'noempesquen' ); ?></noscript>
</div>
