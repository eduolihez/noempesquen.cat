<?php
/**
 * Migració de pàgines a ES (arrel) + CA (filles de `/ca/`). Idempotent i versionada
 * (opció `nep_versio_pagines`), sense WP-CLI: corre a `init` quan la versió desada
 * no coincideix (també després de pujar el zip) i a l'activació.
 *
 * - Les pàgines catalanes antigues a l'arrel es reparenten a `ca` conservant ID i slug.
 * - El simulador (mateix slug als dos idiomes) es queda a l'arrel com a ES i se'n crea
 *   la còpia `ca/simulador`.
 * - Una pàgina que ja existeix al seu camí no es toca (contingut editat a mà).
 * - Els 301 de les URLs velles són a `.htaccess`, no aquí.
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/pagines-contingut.php';

/** Versió de la migració de pàgines (opció `nep_versio_pagines`). La 3 afegeix la guia i les pàgines legals. */
const NEP_VERSIO_PAGINES = 3;

/**
 * Títol i contingut de cada pàgina per idioma. El contingut només cal on la plantilla
 * pinta `post-content` (simulador, compte); la resta surt dels patterns del tema
 * (contacte inclou el bloc al pattern).
 *
 * @return array<string, array{titol: array{es: string, ca: string}, contingut: string}>
 */
function nep_pagines_dades(): array {
	$base = array(
		'inici'        => array(
			'titol'     => array(
				'es' => 'Inicio',
				'ca' => 'Inici',
			),
			'contingut' => '',
		),
		'simulador'    => array(
			'titol'     => array(
				'es' => 'Simulador',
				'ca' => 'Simulador',
			),
			'contingut' => '<!-- wp:noempesquen/simulador {"align":"wide"} /-->',
		),
		'com-funciona' => array(
			'titol'     => array(
				'es' => 'Cómo funciona',
				'ca' => 'Com funciona',
			),
			'contingut' => '',
		),
		'missions'     => array(
			'titol'     => array(
				'es' => 'Misiones',
				'ca' => 'Missions',
			),
			'contingut' => '',
		),
		'videos'       => array(
			'titol'     => array(
				'es' => 'Vídeos',
				'ca' => 'Vídeos',
			),
			'contingut' => '',
		),
		'compte'       => array(
			'titol'     => array(
				'es' => 'Mi cuenta',
				'ca' => 'El meu compte',
			),
			'contingut' => '<!-- wp:noempesquen/compte /-->',
		),
		'contacte'     => array(
			'titol'     => array(
				'es' => 'Contacto',
				'ca' => 'Contacte',
			),
			'contingut' => '',
		),
		'projecte'     => array(
			'titol'     => array(
				'es' => 'Sobre el proyecto',
				'ca' => 'Sobre el projecte',
			),
			'contingut' => '',
		),
	);
	return array_merge( $base, nep_pagines_contingut() );
}

/**
 * Crea una pàgina publicada.
 *
 * @param string $slug      Slug.
 * @param string $titol     Títol.
 * @param string $contingut Contingut de blocs.
 * @param int    $pare      ID de la pàgina pare (0 = arrel).
 * @param array  $extra     Camps addicionals de wp_insert_post (extracte, plantilla, meta_input…).
 * @return int ID o 0 si ha fallat.
 */
function nep_crea_pagina( string $slug, string $titol, string $contingut, int $pare, array $extra = array() ): int {
	// La plantilla de bloc (theme.json) no la valida wp_insert_post: es desa com a meta després.
	$plantilla = (string) ( $extra['page_template'] ?? '' );
	unset( $extra['page_template'] );
	$id = wp_insert_post(
		wp_slash(
			array_merge(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $titol,
					'post_content' => $contingut,
					'post_parent'  => $pare,
					'post_author'  => 0,
				),
				$extra
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	if ( '' !== $plantilla ) {
		update_post_meta( (int) $id, '_wp_page_template', $plantilla );
	}
	return (int) $id;
}

/**
 * Contingut d'una pàgina en un idioma (un text comú o un per idioma).
 *
 * @param array  $dades  Entrada de nep_pagines_dades().
 * @param string $idioma `es`|`ca`.
 * @return string
 */
function nep_pagina_contingut( array $dades, string $idioma ): string {
	$contingut = $dades['contingut'] ?? '';
	return is_array( $contingut ) ? (string) ( $contingut[ $idioma ] ?? '' ) : (string) $contingut;
}

/**
 * Camps addicionals en crear una pàgina de la guia: plantilla, extracte i metadades de Yoast
 * (descripció i frase clau). Les pàgines amb pattern al tema no en porten.
 *
 * @param array  $dades  Entrada de nep_pagines_dades().
 * @param string $idioma `es`|`ca`.
 * @return array
 */
function nep_pagina_extra( array $dades, string $idioma ): array {
	if ( empty( $dades['extracte'][ $idioma ] ) ) {
		return array();
	}
	return array(
		'post_excerpt'  => $dades['extracte'][ $idioma ],
		'page_template' => NEP_PLANTILLA_GUIA,
		'meta_input'    => array(
			'_yoast_wpseo_metadesc' => $dades['extracte'][ $idioma ],
			'_yoast_wpseo_focuskw'  => $dades['focus'][ $idioma ] ?? '',
		),
	);
}

/**
 * Meta description (Yoast) de les pàgines que ja existien, per clau de nep_pagines().
 *
 * @return array<string, array{es: string, ca: string}>
 */
function nep_metadescripcions_base(): array {
	return array(
		'inici'        => array(
			'es' => 'Simulador gratuito de estafas digitales: practica con mensajes, correos y páginas falsas y aprende a no caer. Sin riesgo.',
			'ca' => 'Simulador gratuït d\'estafes digitals: practica amb missatges, correus i pàgines falses i aprèn a no caure-hi. Sense risc.',
		),
		'simulador'    => array(
			'es' => 'Entra en el simulador: un ordenador y un móvil de mentira con mensajes que parecen reales. Decide qué haces y mira qué pasa.',
			'ca' => 'Entra al simulador: un ordinador i un mòbil de mentida amb missatges que semblen reals. Decideix què fas i mira què passa.',
		),
		'com-funciona' => array(
			'es' => 'Cómo funciona No em pesquen: elige una misión, mira los detalles del mensaje, decide y descubre las pistas de cada estafa.',
			'ca' => 'Com funciona No em pesquen: tria una missió, mira els detalls del missatge, decideix i descobreix les pistes de cada estafa.',
		),
		'missions'     => array(
			'es' => 'Diez misiones en tres niveles para practicar contra las estafas: correos, SMS, llamadas e inversiones falsas.',
			'ca' => 'Deu missions en tres nivells per practicar contra les estafes: correus, SMS, trucades i inversions falses.',
		),
		'videos'       => array(
			'es' => 'Vídeos cortos con subtítulos y transcripción para aprender a detectar estafas digitales antes de que te pesquen.',
			'ca' => 'Vídeos curts amb subtítols i transcripció per aprendre a detectar estafes digitals abans que et pesquin.',
		),
		'compte'       => array(
			'es' => 'Crea una cuenta opcional para guardar tu progreso, descargar tus datos o borrarlo todo cuando quieras.',
			'ca' => 'Crea un compte opcional per guardar el teu progrés, descarregar les teves dades o esborrar-ho tot quan vulguis.',
		),
		'contacte'     => array(
			'es' => 'Escríbenos si tienes una duda, una sugerencia o has encontrado un error en el simulador No em pesquen.',
			'ca' => 'Escriu-nos si tens un dubte, un suggeriment o has trobat un error al simulador No em pesquen.',
		),
		'projecte'     => array(
			'es' => 'Por qué existe No em pesquen, para quién es, cómo tratamos tus datos y el concurso Premios Wapps .cat 2026/27.',
			'ca' => 'Per què existeix No em pesquen, per a qui és, com tractem les teves dades i el concurs Premis Wapps .cat 2026/27.',
		),
	);
}

/**
 * Posa la meta description de Yoast a les pàgines que no en tenen (mai en trepitja una d'editada).
 *
 * @param int $id_pare ID de la pàgina `ca`.
 * @return string[] Registre (només claus).
 */
function nep_omple_metadescripcions( int $id_pare ): array {
	$registre = array();
	foreach ( nep_metadescripcions_base() as $clau => $textos ) {
		$slugs = nep_pagines()[ $clau ];
		foreach ( array( 'es', 'ca' ) as $idioma ) {
			if ( 'inici' === $clau ) {
				$pagina = 'ca' === $idioma ? get_post( $id_pare ) : get_post( (int) get_option( 'page_on_front' ) );
			} else {
				$pagina = get_page_by_path( ( 'ca' === $idioma ? 'ca/' : '' ) . $slugs[ $idioma ] );
			}
			if ( $pagina instanceof WP_Post && '' === (string) get_post_meta( $pagina->ID, '_yoast_wpseo_metadesc', true ) ) {
				update_post_meta( $pagina->ID, '_yoast_wpseo_metadesc', $textos[ $idioma ] );
				$registre[] = 'descripcio:' . $clau . ':' . $idioma;
			}
		}
	}
	return $registre;
}

/**
 * Migra les pàgines a l'estructura ES/CA. Retorna el registre d'accions (només slugs).
 *
 * @return string[]
 */
function nep_migra_pagines(): array {
	$registre = array();
	$dades    = nep_pagines_dades();

	// a) Pàgina pare `ca` (plantilla `page-ca.html` pel slug).
	$pare = get_page_by_path( 'ca' );
	if ( ! $pare ) {
		$id_pare = nep_crea_pagina( 'ca', $dades['inici']['titol']['ca'], '', 0 );
		if ( ! $id_pare || 'ca' !== get_post_field( 'post_name', $id_pare ) ) {
			$registre[] = 'error:ca';
			return $registre;
		}
		$registre[] = 'creada:ca';
	} else {
		$id_pare = (int) $pare->ID;
	}

	foreach ( nep_pagines() as $clau => $slugs ) {
		if ( 'inici' === $clau ) {
			continue;
		}
		$titols = $dades[ $clau ]['titol'];

		// b) Catalana: filla de `ca`. Si n'hi ha una d'antiga a l'arrel (i no és la ES), es reparenta.
		$cami_ca = 'ca/' . $slugs['ca'];
		if ( ! get_page_by_path( $cami_ca ) ) {
			$antiga = $slugs['ca'] !== $slugs['es'] ? get_page_by_path( $slugs['ca'] ) : null;
			if ( $antiga && 0 === (int) $antiga->post_parent ) {
				$ok         = wp_update_post(
					array(
						'ID'          => $antiga->ID,
						'post_parent' => $id_pare,
					),
					true
				);
				$registre[] = ( is_wp_error( $ok ) ? 'error:' : 'reparentada:' ) . $cami_ca;
			} else {
				$id         = nep_crea_pagina( $slugs['ca'], $titols['ca'], nep_pagina_contingut( $dades[ $clau ], 'ca' ), $id_pare, nep_pagina_extra( $dades[ $clau ], 'ca' ) );
				$registre[] = ( $id ? 'creada:' : 'error:' ) . $cami_ca;
			}
		} elseif ( $slugs['ca'] !== $slugs['es'] && get_page_by_path( $slugs['ca'] ) ) {
			$registre[] = 'duplicada:' . $slugs['ca'];
		}

		// c) Castellana a l'arrel, només si no existeix.
		if ( ! get_page_by_path( $slugs['es'] ) ) {
			$id         = nep_crea_pagina( $slugs['es'], $titols['es'], nep_pagina_contingut( $dades[ $clau ], 'es' ), 0, nep_pagina_extra( $dades[ $clau ], 'es' ) );
			$registre[] = ( $id ? 'creada:' : 'error:' ) . $slugs['es'];
		}
	}

	// d) Portada ES: pàgina `inicio`, només si el lloc no té ja una portada estàtica vàlida.
	$portada = (int) get_option( 'page_on_front' );
	if ( 'page' !== get_option( 'show_on_front' ) || ! $portada || ! get_post( $portada ) || $portada === $id_pare ) {
		$inicio = get_page_by_path( 'inicio' );
		$id     = $inicio ? (int) $inicio->ID : nep_crea_pagina( 'inicio', $dades['inici']['titol']['es'], '', 0 );
		if ( $id ) {
			update_option( 'page_on_front', $id );
			update_option( 'show_on_front', 'page' );
			$registre[] = 'portada:inicio';
		} else {
			$registre[] = 'error:inicio';
		}
	}

	// e) Meta description de Yoast a les pàgines que no en tenen.
	return array_merge( $registre, nep_omple_metadescripcions( (int) $id_pare ) );
}

/**
 * Executa la migració si la versió desada no és l'actual, amb un candau perquè dues
 * peticions simultànies no dupliquin pàgines. Fa flush de rewrites i buida la
 * memòria cau de patterns del tema.
 */
function nep_actualitza_pagines(): void {
	if ( (int) get_option( 'nep_versio_pagines', 0 ) >= NEP_VERSIO_PAGINES ) {
		return;
	}
	// Reintents amb marge: després d'un error no es repeteix a cada petició anònima.
	$espera = 'nep_migracio_pagines_espera';
	$estat  = get_option( $espera );
	$estat  = is_array( $estat ) ? $estat : array();
	if ( ! empty( $estat['intents'] ) && (int) $estat['intents'] >= 3 ) {
		return;
	}
	if ( ! empty( $estat['quan'] ) && time() - (int) $estat['quan'] < 600 ) {
		return;
	}
	$candau = 'nep_migracio_pagines_bloqueig';
	if ( ! nep_pren_candau( $candau, 300 ) ) {
		return;
	}
	global $wpdb;
	$meu_valor = (string) $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $candau ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	// Sense kses: si migra una petició anònima, reparentar no ha de filtrar el contingut existent.
	$kses_actiu = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	kses_remove_filters();
	try {
		$registre = nep_migra_pagines();
		$errors   = array_filter( $registre, static fn( $r ) => str_starts_with( $r, 'error:' ) );
		if ( ! $errors ) {
			update_option( 'nep_versio_pagines', NEP_VERSIO_PAGINES );
			delete_option( $espera );
			flush_rewrite_rules( false );
			$tema = wp_get_theme();
			if ( method_exists( $tema, 'delete_pattern_cache' ) ) {
				$tema->delete_pattern_cache();
			}
		} else {
			update_option(
				$espera,
				array(
					'quan'    => time(),
					'intents' => ( (int) ( $estat['intents'] ?? 0 ) ) + 1,
				),
				false
			);
		}
		if ( $registre ) {
			error_log( '[noempesquen] migració de pàgines: ' . implode( ', ', $registre ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Només slugs.
		}
	} finally {
		if ( $kses_actiu ) {
			kses_init();
		}
		// Només allibera el candau si encara és el nostre.
		$wpdb->delete( $wpdb->options, array( 'option_name' => $candau, 'option_value' => $meu_valor ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_cache_delete( $candau, 'options' );
		wp_cache_delete( 'notoptions', 'options' );
	}
}

/**
 * Pren un candau atòmic a la taula d'opcions (`add_option` fa `ON DUPLICATE KEY
 * UPDATE` i no serveix). Un candau més vell que `$caducitat` segons es pot robar.
 *
 * @param string $nom       Nom de l'opció.
 * @param int    $caducitat Segons.
 * @return bool Si s'ha pres.
 */
function nep_pren_candau( string $nom, int $caducitat ): bool {
	global $wpdb;
	$ara   = (string) time();
	$files = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'off')", $nom, $ara ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( 1 === $files ) {
		wp_cache_delete( $nom, 'options' );
		wp_cache_delete( 'notoptions', 'options' );
		return true;
	}
	$vell = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $nom ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( null === $vell || time() - (int) $vell < $caducitat ) {
		return false;
	}
	$files = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND option_value = %s", $ara, $nom, $vell ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	wp_cache_delete( $nom, 'options' );
	return 1 === $files;
}
add_action( 'init', 'nep_actualitza_pagines', 99 );

/*
 * Sense endevinar URLs als 404 de `/ca/…`: si una pàgina catalana encara no existeix,
 * `redirect_guess_404_permalink` podria enviar a la URL vella de l'arrel i el 301 de
 * `.htaccess` la tornaria a `/ca/…` (bucle).
 */
add_filter(
	'do_redirect_guess_404_permalink',
	static function ( $endevina ) {
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Només es compara.
		$base = (string) wp_parse_url( home_url(), PHP_URL_PATH );
		return 'ca' === nep_idioma_de_ruta( $uri, $base ) ? false : $endevina;
	}
);
