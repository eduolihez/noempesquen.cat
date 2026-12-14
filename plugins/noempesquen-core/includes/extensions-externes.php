<?php
/**
 * Convivència amb extensions de tercers a les pàgines amb el simulador.
 *
 * El simulador va a pantalla completa i aïlla el focus: un interruptor flotant de mode nit
 * o un xat per sobre el trenquen, i la inversió de colors fa malbé les il·lustracions SVG i el
 * contrast. WP Dark Mode només deixa excloure pàgines a la versió de pagament, així que aquí
 * se li treuen els fitxers i l'interruptor quan la pàgina conté el bloc del simulador.
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Indica si la pàgina actual té el bloc del simulador.
 *
 * @return bool
 */
function nep_es_pagina_simulador(): bool {
	return is_singular() && has_block( 'noempesquen/simulador', get_queried_object_id() );
}

/**
 * Treu WP Dark Mode (fitxers i interruptor) de les pàgines del simulador.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! nep_es_pagina_simulador() ) {
			return;
		}
		foreach ( array( 'wp-dark-mode', 'wp-dark-mode-automatic' ) as $handle ) {
			wp_dequeue_script( $handle );
			wp_dequeue_style( $handle );
		}
	},
	100
);

/**
 * Amaga l'interruptor flotant (el pinta PHP al peu, no depèn del JS que s'ha tret).
 */
add_action(
	'wp_head',
	static function () {
		if ( nep_es_pagina_simulador() ) {
			echo '<style id="nep-sense-mode-nit">.wp-dark-mode-floating-switch{display:none!important}</style>' . "\n";
		}
	},
	100
);
