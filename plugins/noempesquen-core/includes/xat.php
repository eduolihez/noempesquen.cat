<?php
/**
 * Xat en directe (Tawk.to) amb consentiment de Complianz.
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/xat-nucli.php';

add_action(
	'wp_footer',
	static function (): void {
		if ( ! nep_xat_actiu( has_block( 'noempesquen/simulador' ), is_admin() ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JavaScript propi, sense dades de l'usuari.
		echo '<script id="nep-xat">' . nep_xat_script( NEP_XAT_PROPIETAT, NEP_XAT_GINY ) . '</script>' . "\n";
	},
	30
);
