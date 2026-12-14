<?php
/**
 * Funcions pures de l'idioma per petició (sense WordPress).
 *
 * L'idioma només surt de l'URL: `/` → castellà (`es`), `/ca/…` → català (`ca`).
 * Fora de les pàgines (REST, admin-ajax), de `?lang=` o de la capçalera `X-Nep-Lang`.
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Idiomes del lloc; el primer és el de l'arrel.
 *
 * @return string[]
 */
function nep_idiomes(): array {
	return array( 'es', 'ca' );
}

/**
 * Valida un idioma contra la llista blanca.
 *
 * @param mixed $valor Valor rebut (paràmetre, capçalera...).
 * @return string|null Idioma vàlid o null.
 */
function nep_idioma_valid( $valor ): ?string {
	if ( ! is_string( $valor ) ) {
		return null;
	}
	$valor = strtolower( trim( $valor ) );
	return in_array( $valor, nep_idiomes(), true ) ? $valor : null;
}

/**
 * Ruta de la petició relativa a la base del lloc (sempre comença per `/`).
 *
 * @param string $uri  REQUEST_URI.
 * @param string $base Ruta de home_url() (p. ex. `/` o `/wp`).
 * @return string
 */
function nep_ruta_relativa( string $uri, string $base = '/' ): string {
	$ruta = parse_url( $uri, PHP_URL_PATH ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- Funció pura, sense WordPress.
	$ruta = is_string( $ruta ) && '' !== $ruta ? $ruta : '/';
	$base = rtrim( $base, '/' );
	if ( '' !== $base && ( $ruta === $base || str_starts_with( $ruta, $base . '/' ) ) ) {
		$ruta = substr( $ruta, strlen( $base ) );
	}
	return '' === $ruta ? '/' : $ruta;
}

/**
 * Idioma segons la ruta: `ca` si comença pel segment `/ca`, si no `es`.
 *
 * A propòsit, la comparació és literal: `/CA/…` i rutes amb %-encoding
 * (`/%63a/…`) donen `es` (les URLs canòniques catalanes són sempre `/ca/`).
 *
 * @param string $uri  REQUEST_URI.
 * @param string $base Ruta de home_url().
 * @return string `es`|`ca`.
 */
function nep_idioma_de_ruta( string $uri, string $base = '/' ): string {
	$ruta = nep_ruta_relativa( $uri, $base );
	return ( '/ca' === $ruta || str_starts_with( $ruta, '/ca/' ) ) ? 'ca' : 'es';
}

/**
 * Indica si la URI és de l'API REST (`/wp-json/…` o `?rest_route=`).
 *
 * @param string $uri         REQUEST_URI.
 * @param string $base        Ruta de home_url().
 * @param string $prefix_rest Prefix de rest_get_url_prefix().
 * @return bool
 */
function nep_es_ruta_rest( string $uri, string $base = '/', string $prefix_rest = 'wp-json' ): bool {
	$ruta   = nep_ruta_relativa( $uri, $base );
	$prefix = '/' . trim( $prefix_rest, '/' );
	if ( $ruta === $prefix || str_starts_with( $ruta, $prefix . '/' ) ) {
		return true;
	}
	$consulta = parse_url( $uri, PHP_URL_QUERY ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- Funció pura, sense WordPress.
	if ( ! is_string( $consulta ) ) {
		return false;
	}
	parse_str( $consulta, $params );
	return isset( $params['rest_route'] );
}

/**
 * Idioma d'una petició.
 *
 * A les pàgines mana la ruta; a REST i admin-ajax, `?lang=` i després `X-Nep-Lang`
 * (llista blanca), i si no n'hi ha, `es`.
 *
 * @param string      $uri       REQUEST_URI.
 * @param string      $base      Ruta de home_url().
 * @param bool        $es_api    Petició REST o admin-ajax.
 * @param mixed       $param     Valor de `?lang=`.
 * @param string|null $capcalera Valor de la capçalera `X-Nep-Lang`.
 * @return string `es`|`ca`.
 */
function nep_idioma_de_peticio( string $uri, string $base, bool $es_api, $param = null, ?string $capcalera = null ): string {
	if ( ! $es_api ) {
		return nep_idioma_de_ruta( $uri, $base );
	}
	return nep_idioma_valid( $param ) ?? nep_idioma_valid( $capcalera ) ?? 'es';
}

/**
 * Locale de WordPress per a un idioma.
 *
 * @param string $idioma `es`|`ca`.
 * @return string
 */
function nep_locale_idioma( string $idioma ): string {
	return 'ca' === $idioma ? 'ca' : 'es_ES';
}

/**
 * Ruta amb el prefix de l'idioma: `es` → `/ruta/`, `ca` → `/ca/ruta/`.
 *
 * @param string $ruta   Ruta del lloc (amb o sense `/` inicial).
 * @param string $idioma `es`|`ca`.
 * @return string
 */
function nep_ruta_idioma( string $ruta, string $idioma ): string {
	$ruta = '/' . ltrim( $ruta, '/' );
	return 'ca' === $idioma ? '/ca' . $ruta : $ruta;
}

/**
 * Indica si cal respectar el locale de l'usuari: `?_locale=user` (editor de
 * blocs) sense `?lang=` ni `X-Nep-Lang`.
 *
 * @param mixed       $locale_param Valor de `?_locale=`.
 * @param mixed       $lang         Valor de `?lang=`.
 * @param string|null $capcalera    Valor de la capçalera `X-Nep-Lang`.
 * @return bool
 */
function nep_respecta_locale_usuari( $locale_param, $lang = null, ?string $capcalera = null ): bool {
	return 'user' === $locale_param && null === $lang && null === $capcalera;
}

/**
 * Valor de `<html lang>` per a un locale de WordPress (`es_ES` → `es-ES`).
 *
 * @param string $locale Locale.
 * @return string
 */
function nep_lang_html( string $locale ): string {
	return str_replace( '_', '-', $locale );
}

/**
 * Pàgines del web amb el slug de cada idioma: font única per al plugin i el tema.
 *
 * Les castellanes són a l'arrel; les catalanes, filles de la pàgina `ca`.
 * `inici` té slug buit (portada `/` i `/ca/`).
 *
 * @return array<string, array{es: string, ca: string}>
 */
function nep_pagines(): array {
	return array(
		'inici'        => array(
			'es' => '',
			'ca' => '',
		),
		'simulador'    => array(
			'es' => 'simulador',
			'ca' => 'simulador',
		),
		'com-funciona' => array(
			'es' => 'como-funciona',
			'ca' => 'com-funciona',
		),
		'missions'     => array(
			'es' => 'misiones',
			'ca' => 'missions',
		),
		'videos'       => array(
			'es' => 'videos',
			'ca' => 'videos',
		),
		'compte'       => array(
			'es' => 'cuenta',
			'ca' => 'compte',
		),
		'contacte'     => array(
			'es' => 'contacto',
			'ca' => 'contacte',
		),
		'projecte'     => array(
			'es' => 'sobre-el-proyecto',
			'ca' => 'sobre-el-projecte',
		),
		'tipus'        => array(
			'es' => 'tipos-de-estafas-digitales',
			'ca' => 'tipus-destafes-digitals',
		),
		'senyals'      => array(
			'es' => 'senales-de-alerta',
			'ca' => 'senyals-dalerta',
		),
		'que-fer'      => array(
			'es' => 'que-hacer-si-te-pescan',
			'ca' => 'que-fer-si-et-pesquen',
		),
		'preguntes'    => array(
			'es' => 'preguntas-frecuentes',
			'ca' => 'preguntes-frequents',
		),
		'recursos'     => array(
			'es' => 'recursos-y-ayuda',
			'ca' => 'recursos-i-ajuda',
		),
		'privacitat'   => array(
			'es' => 'politica-de-privacidad',
			'ca' => 'politica-de-privacitat',
		),
		'cookies'      => array(
			'es' => 'politica-de-cookies',
			'ca' => 'politica-de-galetes',
		),
	);
}

/**
 * Ruta (sense prefix d'idioma) d'una pàgina del lloc segons l'idioma.
 *
 * Claus de nep_pagines(); `inici` dóna `/`. Una clau desconeguda dóna el simulador.
 *
 * @param string $clau   Clau de la pàgina.
 * @param string $idioma `es`|`ca`.
 * @return string Ruta amb barres inicial i final.
 */
function nep_ruta_pagina( string $clau, string $idioma ): string {
	$pagines = nep_pagines();
	$slugs   = $pagines[ $clau ] ?? $pagines['simulador'];
	$slug    = $slugs['ca' === $idioma ? 'ca' : 'es'];
	return '' === $slug ? '/' : '/' . $slug . '/';
}

/**
 * Ruta catalana equivalent a una ruta castellana de les pàgines del web.
 *
 * Només les pàgines de `nep_pagines()` (llista blanca): `/cuenta/` → `/ca/compte/`,
 * `/` → `/ca/`. Qualsevol altra ruta (fills de `videos`, sitemaps, robots...) dóna null.
 *
 * @param string $uri  REQUEST_URI.
 * @param string $base Ruta de home_url().
 * @return string|null Ruta amb barres inicial i final, o null si no n'hi ha.
 */
function nep_ruta_ca_equivalent( string $uri, string $base = '/' ): ?string {
	if ( 'es' !== nep_idioma_de_ruta( $uri, $base ) ) {
		return null;
	}
	$ruta = trim( nep_ruta_relativa( $uri, $base ), '/' );
	$ruta = '' === $ruta ? '/' : '/' . $ruta . '/';
	foreach ( array_keys( nep_pagines() ) as $clau ) {
		if ( nep_ruta_pagina( $clau, 'es' ) === $ruta ) {
			return nep_ruta_idioma( nep_ruta_pagina( $clau, 'ca' ), 'ca' );
		}
	}
	return null;
}

/**
 * Indica si l'agent d'usuari és un robot (o no n'hi ha): no es redirigeix mai,
 * perquè les pàgines en castellà han de seguir indexables.
 *
 * @param string $agent Capçalera User-Agent.
 * @return bool
 */
function nep_es_robot( string $agent ): bool {
	return '' === trim( $agent ) || 1 === preg_match( '/bot|crawl|spider|slurp|google|bing|lighthouse|facebookexternalhit|embedly|preview|headless|python-requests|curl|wget/i', $agent );
}

/**
 * Destí (ruta + consulta, relatiu al lloc) si cal portar el visitant a la versió
 * catalana, o null si no. El català és l'idioma per defecte: es redirigeix la
 * pàgina castellana (GET/HEAD) llevat que el visitant hagi triat el castellà
 * al selector (galeta `nep_idioma=es`), sigui un robot o l'enllaç porti un
 * paràmetre que el lliga a un idioma (verificació de compte, previsualització...).
 *
 * @param string      $uri    REQUEST_URI.
 * @param string      $base   Ruta de home_url().
 * @param string      $metode Mètode HTTP.
 * @param string|null $galeta Valor de la galeta `nep_idioma`.
 * @param string      $agent  Capçalera User-Agent.
 * @return string|null
 */
function nep_desti_redireccio_ca( string $uri, string $base, string $metode, ?string $galeta, string $agent ): ?string {
	if ( ! in_array( strtoupper( $metode ), array( 'GET', 'HEAD' ), true ) || 'es' === $galeta || nep_es_robot( $agent ) ) {
		return null;
	}
	$desti = nep_ruta_ca_equivalent( $uri, $base );
	if ( null === $desti ) {
		return null;
	}
	$consulta = parse_url( $uri, PHP_URL_QUERY ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- Funció pura, sense WordPress.
	if ( is_string( $consulta ) && '' !== $consulta ) {
		parse_str( $consulta, $params );
		foreach ( array( 'verifica', 'restableix', 'previsualitza', 'preview', 'lang', '_locale' ) as $clau ) {
			if ( isset( $params[ $clau ] ) ) {
				return null;
			}
		}
		$desti .= '?' . $consulta;
	}
	return $desti;
}

/**
 * Tria d'idioma del selector sense JavaScript: un enllaç amb `?nep_idioma=es|ca`
 * desa la preferència (galeta) i continua a la mateixa URL sense aquest paràmetre.
 *
 * @param string $uri    REQUEST_URI.
 * @param string $base   Ruta de home_url().
 * @param string $metode Mètode HTTP.
 * @return array{idioma: string, desti: string}|null `desti` és relatiu a home_url().
 */
function nep_tria_idioma( string $uri, string $base, string $metode ): ?array {
	if ( ! in_array( strtoupper( $metode ), array( 'GET', 'HEAD' ), true ) ) {
		return null;
	}
	$consulta = parse_url( $uri, PHP_URL_QUERY ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- Funció pura, sense WordPress.
	if ( ! is_string( $consulta ) || '' === $consulta ) {
		return null;
	}
	$idioma = null;
	$resta  = array();
	foreach ( explode( '&', $consulta ) as $parell ) {
		if ( 'nep_idioma=es' === $parell || 'nep_idioma=ca' === $parell ) {
			$idioma = substr( $parell, -2 );
		} elseif ( '' !== $parell && 0 !== strpos( $parell, 'nep_idioma=' ) ) {
			$resta[] = $parell;
		}
	}
	if ( null === $idioma ) {
		return null;
	}
	$desti = nep_ruta_relativa( $uri, $base );
	if ( $resta ) {
		$desti .= '?' . implode( '&', $resta );
	}
	return array(
		'idioma' => $idioma,
		'desti'  => $desti,
	);
}

/**
 * Idioma d'un compte a partir de la seva meta `nep_idioma`: sense meta o amb un
 * valor no vàlid, `ca` (els comptes anteriors al canvi d'idiomes eren catalans).
 *
 * @param mixed $meta Valor de la meta.
 * @return string `es`|`ca`.
 */
function nep_idioma_de_meta_usuari( $meta ): string {
	return nep_idioma_valid( $meta ) ?? 'ca';
}
