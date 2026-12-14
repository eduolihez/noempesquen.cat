<?php
/**
 * Tema No em pesquen.
 */

defined( 'ABSPATH' ) || exit;

/*
 * Sense load_theme_textdomain(): els textos del tema comparteixen el domini
 * `noempesquen` i el catàleg del plugin (languages/ del plugin). Registrar aquí
 * una ruta buida per al mateix domini podria tapar-lo (docs/i18n-tema.md).
 */
add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$ruta = get_template_directory() . '/assets/tema.css';
		wp_enqueue_style(
			'noempesquen-tema',
			get_template_directory_uri() . '/assets/tema.css',
			array(),
			file_exists( $ruta ) ? (string) filemtime( $ruta ) : null
		);
		// Desplegable d'idioma de la capçalera (patterns/capcalera.php).
		$js_idioma = get_template_directory() . '/assets/idioma-desplegable.js';
		wp_enqueue_script(
			'noempesquen-idioma-desplegable',
			get_template_directory_uri() . '/assets/idioma-desplegable.js',
			array(),
			file_exists( $js_idioma ) ? (string) filemtime( $js_idioma ) : null,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		// Carrusel de la portada (patterns/portada.php).
		if ( is_front_page() || 'inici' === nep_tema_clau_actual() ) {
			$js_carrusel = get_template_directory() . '/assets/carrusel.js';
			wp_enqueue_script(
				'noempesquen-carrusel',
				get_template_directory_uri() . '/assets/carrusel.js',
				array(),
				file_exists( $js_carrusel ) ? (string) filemtime( $js_carrusel ) : null,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
		// Suggeriment d'idioma: només a la portada i el simulador en castellà (patterns/capcalera.php).
		if ( 'es' === nep_tema_idioma() && ( is_front_page() || 'simulador' === nep_tema_clau_actual() ) ) {
			$js = get_template_directory() . '/assets/suggeriment-idioma.js';
			wp_enqueue_script(
				'noempesquen-suggeriment-idioma',
				get_template_directory_uri() . '/assets/suggeriment-idioma.js',
				array(),
				file_exists( $js ) ? (string) filemtime( $js ) : null,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}
);

// Pantalla d'entrada a l'administració (/admin) amb l'estil del tema.
add_action(
	'login_enqueue_scripts',
	static function () {
		$ruta = get_template_directory() . '/assets/login.css';
		wp_enqueue_style(
			'noempesquen-login',
			get_template_directory_uri() . '/assets/login.css',
			array(),
			file_exists( $ruta ) ? (string) filemtime( $ruta ) : null
		);
	}
);
add_filter(
	'login_headerurl',
	static function () {
		return home_url( '/' );
	}
);
add_filter(
	'login_headertext',
	static function () {
		return get_bloginfo( 'name' );
	}
);

/**
 * Pàgines del web amb el slug de cada idioma (les catalanes són filles de `/ca/`).
 * La font és `nep_pagines()` del plugin; la llista d'aquí només és la reserva si
 * el plugin no està actiu.
 *
 * @return array<string, array{es: string, ca: string}>
 */
function nep_tema_pagines(): array {
	if ( function_exists( 'nep_pagines' ) ) {
		return nep_pagines();
	}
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
 * Idioma de la petició (`es`|`ca`); `es` si el plugin no hi és.
 *
 * @return string
 */
function nep_tema_idioma(): string {
	return function_exists( 'nep_idioma_actual' ) ? nep_idioma_actual() : 'es';
}

/**
 * URL d'una pàgina del web en un idioma.
 *
 * @param string      $clau   Clau de nep_tema_pagines().
 * @param string|null $idioma `es`|`ca`; per defecte, el de la petició.
 * @param string      $ancora Àncora sense `#` (opcional).
 * @return string
 */
function nep_tema_url( string $clau, ?string $idioma = null, string $ancora = '' ): string {
	$idioma  = 'ca' === $idioma || 'es' === $idioma ? $idioma : nep_tema_idioma();
	$pagines = nep_tema_pagines();
	$slug    = $pagines[ $clau ][ $idioma ] ?? '';
	$ruta    = '' === $slug ? '/' : '/' . $slug . '/';
	if ( function_exists( 'nep_url' ) ) {
		$url = nep_url( $ruta, $idioma );
	} else {
		$url = home_url( 'ca' === $idioma ? '/ca' . $ruta : $ruta );
	}
	return '' === $ancora ? $url : $url . '#' . $ancora;
}

/**
 * Clau de la pàgina actual (la portada i `/ca/` són `inici`; les desconegudes, també).
 *
 * @return string
 */
function nep_tema_clau_actual(): string {
	if ( is_front_page() ) {
		return 'inici';
	}
	$objecte = get_queried_object();
	if ( ! $objecte instanceof WP_Post || 'page' !== $objecte->post_type ) {
		return 'inici';
	}
	// Filla de `videos` (`/videos/<slug>/`, `/ca/videos/<slug>/`): és de `videos`, encara
	// que el seu slug coincideixi amb el d'una altra pàgina del mapa.
	if ( $objecte->post_parent ) {
		$pare  = get_post( $objecte->post_parent );
		$avi   = $pare instanceof WP_Post && $pare->post_parent ? get_post( $pare->post_parent ) : null;
		$arrel = $pare instanceof WP_Post && ( ! $pare->post_parent || ( $avi instanceof WP_Post && 'ca' === $avi->post_name && ! $avi->post_parent ) );
		if ( $arrel && in_array( $pare->post_name, nep_tema_pagines()['videos'], true ) ) {
			return 'videos';
		}
	}
	foreach ( nep_tema_pagines() as $clau => $slugs ) {
		if ( in_array( $objecte->post_name, $slugs, true ) ) {
			return $clau;
		}
	}
	return 'inici';
}

/**
 * `aria-current` a l'enllaç del menú de la pàgina actual: `page` si és ella mateixa, `true`
 * si és una filla de la secció (una pàgina de vídeo dins de «Vídeos»).
 */
add_filter(
	'render_block_core/navigation-link',
	static function ( $html, $bloc ) {
		$url = is_array( $bloc ) ? (string) ( $bloc['attrs']['url'] ?? '' ) : '';
		if ( '' === $url || ! is_string( $html ) || str_contains( $html, 'aria-current' ) || is_front_page() ) {
			return $html;
		}
		$clau = nep_tema_clau_actual();
		if ( 'inici' === $clau || untrailingslashit( $url ) !== untrailingslashit( nep_tema_url( $clau ) ) ) {
			return $html;
		}
		$objecte = get_queried_object();
		$valor   = $objecte instanceof WP_Post && $objecte->post_parent && 'videos' === $clau
			&& untrailingslashit( (string) get_permalink( $objecte ) ) !== untrailingslashit( $url ) ? 'true' : 'page';
		return (string) preg_replace( '/<a /', '<a aria-current="' . $valor . '" ', $html, 1 );
	},
	10,
	2
);

/**
 * URL de la pàgina actual en un altre idioma (selector d'idioma). Una filla de `videos`
 * va a la seva parella (mateix slug) o, si no n'hi ha, a la pàgina `videos` de l'idioma.
 *
 * @param string $idioma `es`|`ca`.
 * @return string
 */
function nep_tema_url_idioma( string $idioma ): string {
	$clau = nep_tema_clau_actual();
	if ( 'videos' === $clau && function_exists( 'nep_seo_url_fill_actual' ) ) {
		$url = nep_seo_url_fill_actual( $idioma );
		if ( $url ) {
			return $url;
		}
	}
	return nep_tema_url( $clau, $idioma );
}

/*
 * Un sol enllaç «Salta al contingut»: el del tema (patterns/capcalera.php, #contingut).
 * Es treu el del nucli per a temes de blocs (wp_footer fins a 6.3, wp_enqueue_scripts
 * des de 6.4), que quedava duplicat al Tab.
 */
remove_action( 'wp_footer', 'the_block_template_skip_link' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );

// Elimina soroll del <head>.
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Icona del web: si no n'hi ha cap configurada a l'Aparença, usa la del tema
 * (el mateix peix del logotip). Això també cobreix /favicon.ico, el login i
 * l'administració, que d'altra manera mostrarien el logotip de WordPress.
 */
add_filter(
	'get_site_icon_url',
	static function ( $url ) {
		// Un valor propi (Aparença) es respecta; el logotip per defecte de WordPress no.
		if ( ! empty( $url ) && false === strpos( $url, '/wp-includes/images/' ) ) {
			return $url;
		}
		return get_template_directory_uri() . '/assets/img/favicon-512.png';
	}
);

// Versió vectorial per als navegadors que la accepten (nítida a qualsevol mida).
add_action(
	'wp_head',
	static function () {
		printf(
			'<link rel="icon" href="%s" type="image/svg+xml" sizes="any">' . "\n",
			esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' )
		);
	},
	1
);
