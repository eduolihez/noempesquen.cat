<?php
/**
 * Title: Peu
 * Slug: noempesquen/peu
 * Inserter: no
 *
 * @package noempesquen
 */

defined( 'ABSPATH' ) || exit;

$nep_aprendre = array(
	array( nep_tema_url( 'simulador' ), _x( 'Simulador', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'com-funciona' ), _x( 'Com funciona', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'missions' ), _x( 'Missions', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'videos' ), _x( 'Vídeos', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'tipus' ), _x( 'Tipus d\'estafes', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'senyals' ), _x( 'Senyals d\'alerta', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'que-fer' ), _x( 'Què fer si et pesquen', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'preguntes' ), _x( 'Preguntes freqüents', 'tema', 'noempesquen' ) ),
);
$nep_projecte = array(
	array( nep_tema_url( 'projecte' ), _x( 'Sobre el projecte', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'recursos' ), _x( 'Recursos i ajuda', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'contacte' ), _x( 'Contacte', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'compte' ), _x( 'El meu compte', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'privacitat' ), _x( 'Política de privacitat', 'tema', 'noempesquen' ) ),
	array( nep_tema_url( 'cookies' ), _x( 'Política de galetes', 'tema', 'noempesquen' ) ),
);
// Entitats de confiança: enllaços externs. Si hi ha el logotip oficial a assets/img/entitats/<clau>.(svg|png|webp|gif) es mostra;
// si no, la marca en text.
$nep_entitats = array(
	array( 'https://www.incibe.es/', 'INCIBE', _x( 'Línia d\'ajuda en ciberseguretat 017', 'tema', 'noempesquen' ), 'incibe' ),
	array( 'https://www.incibe.es/ciudadania', 'OSI', _x( 'Oficina de Seguretat de l\'Internauta', 'tema', 'noempesquen' ), 'osi' ),
	array( 'https://mossos.gencat.cat/ca/', 'Mossos', _x( 'Mossos d\'Esquadra', 'tema', 'noempesquen' ), 'mossos' ),
	array( 'https://www.apdcat.cat/ca', 'APDCAT', _x( 'Autoritat Catalana de Protecció de Dades', 'tema', 'noempesquen' ), 'apdcat' ),
	array( 'https://wapps.cat/', 'Wapps .cat', _x( 'Premis Wapps .cat', 'tema', 'noempesquen' ), 'wapps' ),
);
$nep_nova = _x( '(s\'obre en una pestanya nova)', 'tema', 'noempesquen' );
?>
<!-- wp:html -->
<div class="nep-corda" aria-hidden="true"></div>
<footer class="nep-peu">
<div class="nep-dins nep-peu__dins">
<div>
<p class="nep-peu__marca">No em pesquen</p>
<p class="nep-peu__text"><?php echo esc_html_x( 'Tot el que veus al simulador és inventat: les marques, els personatges i les pàgines. Cap és real.', 'tema', 'noempesquen' ); ?></p>
</div>
<nav class="nep-peu__nav" aria-labelledby="nep-peu-aprendre">
<h2 class="nep-peu__titol" id="nep-peu-aprendre"><?php echo esc_html_x( 'Aprèn', 'tema', 'noempesquen' ); ?></h2>
<ul class="nep-peu__enllacos">
<?php foreach ( $nep_aprendre as $nep_enllac ) : ?>
<li><a href="<?php echo esc_url( $nep_enllac[0] ); ?>"><?php echo esc_html( $nep_enllac[1] ); ?></a></li>
<?php endforeach; ?>
</ul>
</nav>
<nav class="nep-peu__nav" aria-labelledby="nep-peu-projecte">
<h2 class="nep-peu__titol" id="nep-peu-projecte"><?php echo esc_html_x( 'El projecte', 'tema', 'noempesquen' ); ?></h2>
<ul class="nep-peu__enllacos">
<?php foreach ( $nep_projecte as $nep_enllac ) : ?>
<li><a href="<?php echo esc_url( $nep_enllac[0] ); ?>"><?php echo esc_html( $nep_enllac[1] ); ?></a></li>
<?php endforeach; ?>
</ul>
</nav>
<section class="nep-peu__entitats" aria-labelledby="nep-peu-entitats">
<h2 class="nep-peu__titol" id="nep-peu-entitats"><?php echo esc_html_x( 'Entitats de confiança', 'tema', 'noempesquen' ); ?></h2>
<ul class="nep-peu__logos">
<?php
foreach ( $nep_entitats as $nep_entitat ) :
	$nep_logo_url = '';
	foreach ( array( 'svg', 'png', 'webp', 'gif' ) as $nep_ext ) {
		$nep_rel = 'assets/img/entitats/' . $nep_entitat[3] . '.' . $nep_ext;
		if ( file_exists( get_theme_file_path( $nep_rel ) ) ) {
			$nep_logo_url = get_theme_file_uri( $nep_rel );
			break;
		}
	}
	?>
<li><a class="nep-logo" href="<?php echo esc_url( $nep_entitat[0] ); ?>" target="_blank" rel="noopener noreferrer"><?php if ( '' !== $nep_logo_url ) : ?><img class="nep-logo__img" src="<?php echo esc_url( $nep_logo_url ); ?>" alt="<?php echo esc_attr( $nep_entitat[1] ); ?>" height="40" loading="lazy" decoding="async"><?php else : ?><span class="nep-logo__marca" aria-hidden="true"><?php echo esc_html( $nep_entitat[1] ); ?></span><?php endif; ?><span class="nep-logo__nom"><?php echo esc_html( $nep_entitat[2] ); ?><span class="screen-reader-text"> <?php echo esc_html( $nep_nova ); ?></span></span></a></li>
<?php endforeach; ?>
</ul>
</section>
<p class="nep-peu__petit"><?php echo esc_html_x( 'Projecte per als Premis Wapps .cat 2026/27', 'tema', 'noempesquen' ); ?></p>
</div>
</footer>
<!-- /wp:html -->
