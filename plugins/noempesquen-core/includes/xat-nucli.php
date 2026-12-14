<?php
/**
 * Xat en directe (Tawk.to), part pura (sense WordPress).
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adreça del script del xat.
 *
 * Les dues claus són identificadors públics del giny (surten a la URL que veu qualsevol visitant).
 */
const NEP_XAT_PROPIETAT = '6b206b7387ab3a43f2c60fe3';
const NEP_XAT_GINY      = '1k9ra7f9e';

/**
 * Si cal posar el xat a la pàgina.
 *
 * No surt al simulador (pantalla completa i sense distraccions) ni a l'administració.
 *
 * @param bool $es_simulador La pàgina té el bloc del simulador.
 * @param bool $es_admin     És una pantalla d'administració.
 * @return bool
 */
function nep_xat_actiu( bool $es_simulador, bool $es_admin ): bool {
	return ! $es_simulador && ! $es_admin;
}

/**
 * Script que carrega el xat només quan hi ha consentiment de màrqueting.
 *
 * Llegeix la galeta de Complianz (`cmplz_marketing=allow`) i escolta els canvis de consentiment.
 * Sense consentiment no es fa cap petició a Tawk.to.
 *
 * @param string $propietat Identificador de la propietat.
 * @param string $giny      Identificador del giny.
 * @return string JavaScript.
 */
function nep_xat_script( string $propietat, string $giny ): string {
	$url = 'https://embed.tawk.to/' . rawurlencode( $propietat ) . '/' . rawurlencode( $giny );
	return '(function(){var carregat=false;'
		. 'function consentit(){return /(?:^|; )cmplz_marketing=allow(?:;|$)/.test(document.cookie);}'
		. 'function carrega(){if(carregat||!consentit()){return;}carregat=true;'
		. 'window.Tawk_API=window.Tawk_API||{};window.Tawk_LoadStart=new Date();'
		. 'var s=document.createElement("script");s.async=true;s.src=' . json_encode( $url, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . ';'
		. 's.charset="UTF-8";s.setAttribute("crossorigin","*");document.head.appendChild(s);}'
		. 'carrega();'
		. 'document.addEventListener("cmplz_status_change",function(){setTimeout(carrega,0);});'
		. 'document.addEventListener("cmplz_enable_category",function(){setTimeout(carrega,0);});'
		. '})();';
}
