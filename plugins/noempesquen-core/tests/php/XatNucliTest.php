<?php
/**
 * Proves del xat en directe (part pura).
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

use PHPUnit\Framework\TestCase;

/**
 * El xat no surt al simulador ni a l'admin, i només es carrega amb consentiment.
 */
final class XatNucliTest extends TestCase {

	/**
	 * Surt a les pàgines normals; no al simulador ni a l'admin.
	 */
	public function test_on_surt(): void {
		$this->assertTrue( nep_xat_actiu( false, false ) );
		$this->assertFalse( nep_xat_actiu( true, false ) );
		$this->assertFalse( nep_xat_actiu( false, true ) );
	}

	/**
	 * El script exigeix la galeta de consentiment i apunta a Tawk.to.
	 */
	public function test_script_condicionat_al_consentiment(): void {
		$js = nep_xat_script( 'abc123', 'def456' );
		$this->assertStringContainsString( 'cmplz_marketing=allow', $js );
		$this->assertStringContainsString( 'embed.tawk.to/abc123/def456', $js );
		$this->assertStringContainsString( 'cmplz_status_change', $js );
		$this->assertStringContainsString( 'if(carregat||!consentit()){return;}', $js );
	}
}
