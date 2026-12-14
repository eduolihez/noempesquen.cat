<?php
/**
 * Proves del banner de cookies en castellà (part pura).
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

use PHPUnit\Framework\TestCase;

/**
 * Textos castellans damunt la configuració de Complianz.
 */
final class ComplianzIdiomaNucliTest extends TestCase {

	/**
	 * Canvia els textos que existeixen i no n'afegeix de nous.
	 */
	public function test_substitueix_nomes_les_claus_existents(): void {
		$sortida = nep_complianz_a_es(
			array(
				'accept_optin' => 'Accepta',
				'dismiss'      => 'Denega',
				'altra'        => 'res',
			),
			array()
		);
		$this->assertSame( 'Aceptar', $sortida['accept_optin'] );
		$this->assertSame( 'Denegar', $sortida['dismiss'] );
		$this->assertSame( 'res', $sortida['altra'] );
		$this->assertArrayNotHasKey( 'header', $sortida );
	}

	/**
	 * Els enllaços de les polítiques passen a les pàgines castellanes.
	 */
	public function test_enllacos_de_politiques(): void {
		$sortida = nep_complianz_a_es(
			array(
				'page_links' => array(
					'eu' => array(
						'cookie-statement'  => array(
							'title' => 'Política de galetes',
							'url'   => 'https://x.cat/ca/politica-de-galetes/',
						),
						'privacy-statement' => array(
							'title' => 'Política de privacitat',
							'url'   => 'https://x.cat/ca/politica-de-privacitat/',
						),
					),
				),
			),
			array(
				'cookies'    => 'https://x.cat/politica-de-cookies/',
				'privacitat' => 'https://x.cat/politica-de-privacidad/',
			)
		);
		$this->assertSame( 'https://x.cat/politica-de-cookies/', $sortida['page_links']['eu']['cookie-statement']['url'] );
		$this->assertSame( 'Política de privacidad', $sortida['page_links']['eu']['privacy-statement']['title'] );
	}

	/**
	 * Sense URL castellana, l'enllaç original es queda.
	 */
	public function test_sense_url_no_toca_l_enllac(): void {
		$sortida = nep_complianz_a_es(
			array( 'page_links' => array( 'eu' => array( 'cookie-statement' => array( 'title' => 'a', 'url' => 'u' ) ) ) ),
			array()
		);
		$this->assertSame( 'u', $sortida['page_links']['eu']['cookie-statement']['url'] );
	}
}
