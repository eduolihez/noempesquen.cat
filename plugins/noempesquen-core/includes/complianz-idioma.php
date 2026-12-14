<?php
/**
 * Banner de cookies de Complianz en castellà a les pàgines castellanes.
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/complianz-idioma-nucli.php';

add_filter(
	'cmplz_cookiebanner_settings',
	static function ( $configuracio ) {
		if ( ! is_array( $configuracio ) || 'es' !== nep_idioma_actual() ) {
			return $configuracio;
		}
		return nep_complianz_a_es(
			$configuracio,
			array(
				'cookies'    => nep_url_pagina( 'cookies', 'es' ),
				'privacitat' => nep_url_pagina( 'privacitat', 'es' ),
			)
		);
	}
);
