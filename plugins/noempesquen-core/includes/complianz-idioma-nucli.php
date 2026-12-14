<?php
/**
 * Banner de cookies en castellà, part pura (sense WordPress).
 *
 * Complianz gratuït només té un idioma per lloc (el del WordPress: català). Aquí hi ha els
 * textos castellans i la funció que els posa damunt la configuració del banner.
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Textos del banner en castellà, amb la clau que fa servir Complianz.
 *
 * @return array<string, string>
 */
function nep_complianz_textos_es(): array {
	return array(
		'manage_consent'            => 'Gestionar el consentimiento',
		'header'                    => 'Gestionar el consentimiento',
		'accept_optin'              => 'Aceptar',
		'accept_optout'             => 'Aceptar',
		'dismiss'                   => 'Denegar',
		'manage_options'            => 'Ver preferencias',
		'save_settings'             => 'Guardar preferencias',
		'message_optin'             => 'Usamos cookies técnicas y, solo si lo aceptas, otras para mejorar la experiencia. Puedes aceptarlas, denegarlas o elegir cuáles quieres.',
		'message_optout'            => 'Usamos cookies técnicas y, solo si lo aceptas, otras para mejorar la experiencia. Puedes aceptarlas, denegarlas o elegir cuáles quieres.',
		'category_functional'       => 'Funcional',
		'category_statistics'       => 'Estadísticas',
		'category_marketing'        => 'Marketing',
		'functional_text'           => 'El almacenamiento o acceso técnico es estrictamente necesario para permitir el uso de un servicio que has solicitado.',
		'statistics_text'           => 'El almacenamiento o acceso técnico que se usa exclusivamente con fines estadísticos.',
		'statistics_text_anonymous' => 'El almacenamiento o acceso técnico que se usa exclusivamente con fines estadísticos anónimos.',
		'marketing_text'            => 'El almacenamiento o acceso técnico es necesario para crear perfiles de usuario para enviar publicidad o para hacer un seguimiento del usuario.',
	);
}

/**
 * Posa els textos castellans (i els enllaços de les polítiques) damunt la configuració.
 *
 * Només toca les claus que ja hi són: no n'inventa cap.
 *
 * @param array<string, mixed>  $configuracio Configuració que dóna Complianz.
 * @param array<string, string> $enllacos     URL castellanes: `cookies` i `privacitat`.
 * @return array<string, mixed>
 */
function nep_complianz_a_es( array $configuracio, array $enllacos ): array {
	foreach ( nep_complianz_textos_es() as $clau => $text ) {
		if ( array_key_exists( $clau, $configuracio ) ) {
			$configuracio[ $clau ] = $text;
		}
	}

	$titols = array(
		'cookie-statement'  => array( 'Política de cookies', $enllacos['cookies'] ?? '' ),
		'privacy-statement' => array( 'Política de privacidad', $enllacos['privacitat'] ?? '' ),
	);
	if ( isset( $configuracio['page_links'] ) && is_array( $configuracio['page_links'] ) ) {
		foreach ( $configuracio['page_links'] as $regio => $pagines ) {
			if ( ! is_array( $pagines ) ) {
				continue;
			}
			foreach ( $titols as $clau => $dades ) {
				if ( isset( $pagines[ $clau ] ) && is_array( $pagines[ $clau ] ) && '' !== $dades[1] ) {
					$configuracio['page_links'][ $regio ][ $clau ]['title'] = $dades[0];
					$configuracio['page_links'][ $regio ][ $clau ]['url']   = $dades[1];
				}
			}
		}
	}

	return $configuracio;
}
