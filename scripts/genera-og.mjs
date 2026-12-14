/* eslint-disable no-console -- Script de línea de comandos. */
/**
 * Genera la imagen social por defecto (1200x630) con Chromium de Playwright:
 * themes/noempesquen/assets/og-noempesquen.png
 *
 *   node scripts/genera-og.mjs
 *
 * Usa la paleta y las fuentes del tema (assets/fonts). El HTML es temporal (no se
 * guarda). Solo hace falta volver a ejecutarlo si cambia el diseño.
 */
import { readFileSync, statSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from '@playwright/test';

const ARREL = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const TEMA = join( ARREL, 'themes', 'noempesquen', 'assets' );
const SORTIDA = join( TEMA, 'og-noempesquen.png' );

const font = ( fitxer ) =>
	readFileSync( join( TEMA, 'fonts', fitxer ) ).toString( 'base64' );

const html = `<!doctype html><html lang="ca"><head><meta charset="utf-8"><style>
@font-face{font-family:BS;font-weight:900;src:url(data:font/woff2;base64,${ font( 'big-shoulders-display-latin-900-normal.woff2' ) }) format('woff2')}
@font-face{font-family:AH;font-weight:700;src:url(data:font/woff2;base64,${ font( 'atkinson-hyperlegible-latin-700-normal.woff2' ) }) format('woff2')}
*{margin:0;box-sizing:border-box}
body{width:1200px;height:630px;background:#F2F6FB;position:relative;overflow:hidden}
h1{position:absolute;left:80px;top:100px;font:900 185px/0.92 BS,'Arial Narrow',Impact,sans-serif;color:#0B1E3F;letter-spacing:-1px;text-transform:uppercase}
h1 span{color:#C8201E}
.url{position:absolute;left:80px;bottom:44px;font:700 44px AH,sans-serif;color:#fff;letter-spacing:.5px}
svg{position:absolute;left:0;top:0}
</style></head><body>
<svg width="1200" height="630" viewBox="0 0 1200 630" aria-hidden="true">
 <path d="M0 520 C150 470 260 570 420 530 C580 490 680 580 850 540 C980 510 1100 550 1200 520 V630 H0 Z" fill="#0D3FA6"/>
 <path d="M0 565 C160 525 280 610 440 575 C600 540 700 620 860 585 C990 560 1100 595 1200 570 V630 H0 Z" fill="#07245E"/>
 <g fill="none" stroke="#0B1E3F" stroke-width="16" stroke-linecap="round" stroke-linejoin="round">
  <path d="M1075 -10 V150"/>
  <circle cx="1075" cy="172" r="22"/>
  <path d="M1075 194 V370 C1075 460 985 480 955 420"/>
  <path d="M955 420 L978 388"/>
 </g>
</svg>
<h1>No et deixis<br><span>pescar.</span></h1>
<p class="url">noempesquen.cat</p>
</body></html>`;

const navegador = await chromium.launch();
const pagina = await navegador.newPage( {
	viewport: { width: 1200, height: 630 },
	deviceScaleFactor: 1,
} );
await pagina.setContent( html, { waitUntil: 'load' } );
await pagina.evaluate( () => document.fonts.ready );
await pagina.screenshot( { path: SORTIDA, type: 'png' } );
await navegador.close();
console.log( `${ SORTIDA }: ${ ( statSync( SORTIDA ).size / 1024 ).toFixed( 1 ) } KB` );
