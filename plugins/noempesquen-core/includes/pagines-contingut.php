<?php
/**
 * Contingut de les pàgines de la guia i les pàgines legals, en blocs de WordPress i per idioma.
 *
 * Es desa a `post_content` (no en un pattern del tema) perquè sigui editable des de wp-admin
 * i perquè Yoast el pugui analitzar. La migració (migracio-pagines.php) el fa servir només en
 * crear la pàgina: una pàgina ja existent no es toca.
 *
 * @package noempesquen-core
 */

defined( 'ABSPATH' ) || exit;

/** Plantilla comuna de les pàgines de contingut (templates/page-guia.html, registrada a theme.json). */
const NEP_PLANTILLA_GUIA = 'page-guia';

/**
 * Bloc de títol de secció.
 *
 * @param string $text Text.
 * @param string $id   Àncora opcional.
 * @return string
 */
function nep_bloc_h2( string $text, string $id = '' ): string {
	$ancora = '' === $id ? '' : ' id="' . esc_attr( $id ) . '"';
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\"{$ancora}>" . $text . "</h2>\n<!-- /wp:heading -->\n\n";
}

/**
 * Bloc de títol de tercer nivell.
 *
 * @param string $text Text.
 * @return string
 */
function nep_bloc_h3( string $text ): string {
	return "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . $text . "</h3>\n<!-- /wp:heading -->\n\n";
}

/**
 * Bloc de paràgraf (admet HTML en línia: enllaços i negretes).
 *
 * @param string $html Contingut.
 * @return string
 */
function nep_bloc_p( string $html ): string {
	return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Bloc de llista.
 *
 * @param string[] $items    Elements (HTML en línia).
 * @param bool     $ordenada Llista numerada.
 * @return string
 */
function nep_bloc_llista( array $items, bool $ordenada = false ): string {
	$etiqueta = $ordenada ? 'ol' : 'ul';
	$atribut  = $ordenada ? ' {"ordered":true}' : '';
	$fills    = '';
	foreach ( $items as $item ) {
		$fills .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
	}
	return "<!-- wp:list{$atribut} -->\n<{$etiqueta} class=\"wp-block-list\">" . $fills . "</{$etiqueta}>\n<!-- /wp:list -->\n\n";
}

/**
 * Bloc de nota destacada (classe `nep-nota` del tema).
 *
 * @param string $html Contingut.
 * @return string
 */
function nep_bloc_nota( string $html ): string {
	return "<!-- wp:group {\"className\":\"nep-nota\"} -->\n<div class=\"wp-block-group nep-nota\"><!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->\n\n";
}

/**
 * Bloc de cita.
 *
 * @param string $text Text.
 * @param string $font Atribució.
 * @return string
 */
function nep_bloc_cita( string $text, string $font ): string {
	return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph --><cite>" . $font . "</cite></blockquote>\n<!-- /wp:quote -->\n\n";
}

/**
 * Bloc desplegable (pregunta i resposta).
 *
 * @param string $resum    Pregunta.
 * @param string $resposta Resposta (HTML en línia).
 * @return string
 */
function nep_bloc_detalls( string $resum, string $resposta ): string {
	return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . $resum . "</summary><!-- wp:paragraph -->\n<p>" . $resposta . "</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n";
}

/**
 * Bloc de taula.
 *
 * @param string[]   $capcaleres Capçaleres.
 * @param string[][] $files      Files de cel·les.
 * @param string     $llegenda   Llegenda (també és el nom accessible de la taula).
 * @return string
 */
function nep_bloc_taula( array $capcaleres, array $files, string $llegenda ): string {
	$cap = '<tr>';
	foreach ( $capcaleres as $c ) {
		$cap .= '<th>' . $c . '</th>';
	}
	$cap  .= '</tr>';
	$cos   = '';
	foreach ( $files as $fila ) {
		$cos .= '<tr>';
		foreach ( $fila as $cella ) {
			$cos .= '<td>' . $cella . '</td>';
		}
		$cos .= '</tr>';
	}
	return "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table class=\"has-fixed-layout\"><thead>" . $cap . '</thead><tbody>' . $cos . '</tbody></table><figcaption class="wp-element-caption">' . $llegenda . "</figcaption></figure>\n<!-- /wp:table -->\n\n";
}

/**
 * Bloc d'imatge del tema (SVG propi).
 *
 * @param string $fitxer Nom del fitxer a `assets/img/`.
 * @param string $alt    Text alternatiu.
 * @return string
 */
function nep_bloc_imatge( string $fitxer, string $alt ): string {
	$url = function_exists( 'get_theme_file_uri' ) ? get_theme_file_uri( 'assets/img/' . $fitxer ) : '/wp-content/themes/noempesquen/assets/img/' . $fitxer;
	return "<!-- wp:image {\"sizeSlug\":\"large\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"" . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . "\"/></figure>\n<!-- /wp:image -->\n\n";
}

/**
 * Bloc de botó cap a una pàgina del web.
 *
 * @param string $clau  Clau de nep_pagines().
 * @param string $idioma `es`|`ca`.
 * @param string $text  Text del botó.
 * @return string
 */
function nep_bloc_boto( string $clau, string $idioma, string $text ): string {
	$url = nep_url( nep_ruta_pagina( $clau, $idioma ), $idioma );
	return "<!-- wp:paragraph {\"className\":\"nep-cta-fi\"} -->\n<p class=\"nep-cta-fi\"><a class=\"nep-btn nep-btn--mar nep-btn--gran\" href=\"" . esc_url( $url ) . '">' . $text . "</a></p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Enllaç extern (obre pestanya nova i ho diu als lectors de pantalla).
 *
 * @param string $url    Adreça.
 * @param string $text   Text visible.
 * @param string $idioma `es`|`ca`.
 * @return string
 */
function nep_enllac_extern( string $url, string $text, string $idioma ): string {
	$avis = 'ca' === $idioma ? ' (s\'obre en una pestanya nova)' : ' (se abre en una pestaña nueva)';
	return '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . $text . '<span class="screen-reader-text">' . $avis . '</span></a>';
}

/**
 * Dades de les pàgines de contingut: per clau de nep_pagines(), el títol, l'extracte
 * (entradeta i meta description), la frase clau de Yoast i el contingut en cada idioma.
 *
 * @return array<string, array<string, array<string, string>>>
 */
function nep_pagines_contingut(): array {
	$e = static fn( string $url, string $text, string $idioma ): string => nep_enllac_extern( $url, $text, $idioma );

	// Tipus d'estafes ------------------------------------------------------------------
	$tipus_ca = nep_bloc_p( 'Una estafa digital és un engany que arriba pel mòbil o per l\'ordinador i que busca els teus diners, les teves dades o el teu accés a un compte. Hi ha molts <strong>tipus d\'estafes digitals</strong>, però gairebé totes es reconeixen pel canal que fan servir i pel que et demanen. Aquí en tens les més habituals.' )
		. nep_bloc_imatge( 'guia-esquer.svg', 'Dibuix d\'un missatge de mòbil penjat d\'un ham de pesca.' )
		. nep_bloc_h2( 'Phishing: el correu que sembla de debò', 'phishing' )
		. nep_bloc_p( 'Reps un correu d\'un banc, d\'una empresa de paqueteria o d\'una administració. Et diu que hi ha un problema i que l\'has de resoldre ara. L\'enllaç et porta a una pàgina falsa que copia la d\'abans. Si hi escrius la contrasenya, la rep l\'estafador.' )
		. nep_bloc_h2( 'Smishing: l\'SMS que et fa córrer', 'smishing' )
		. nep_bloc_p( 'És el mateix engany, però per SMS o per missatgeria. Els missatges són curts i diuen coses com «el teu paquet està retingut» o «has de pagar una petita taxa». Com que el text és breu, costa més veure els errors.' )
		. nep_bloc_h2( 'Vishing: la trucada que et posa nerviós', 'vishing' )
		. nep_bloc_p( 'Algú et truca i diu que és del teu banc o de l\'assistència tècnica. Parla ràpid, et fa por i et demana un codi. Cap entitat seriosa et demanarà mai per telèfon una contrasenya o un codi de verificació.' )
		. nep_bloc_h2( 'Suplantació d\'un conegut', 'suplantacio' )
		. nep_bloc_p( 'T\'escriu un número nou i diu: «Hola, mare, he canviat de mòbil». Després et demana diners amb urgència. Abans de fer res, truca a la persona al número de sempre.' )
		. nep_bloc_h2( 'Falses inversions i compravendes', 'inversions' )
		. nep_bloc_p( 'Et prometen guanys enormes i sense risc, o et volen comprar un objecte i et fan pagar «una comissió» abans. Quan algú t\'assegura que els diners es multipliquen, és quasi segur que és un engany.' )
		. nep_bloc_h2( 'Comparació ràpida', 'comparacio' )
		. nep_bloc_taula(
			array( 'Tipus', 'Canal', 'Què et demanen' ),
			array(
				array( 'Phishing', 'Correu electrònic', 'Que entris a una pàgina i hi posis la contrasenya' ),
				array( 'Smishing', 'SMS o missatgeria', 'Que paguis una taxa petita o toquis un enllaç' ),
				array( 'Vishing', 'Trucada de telèfon', 'Un codi, una contrasenya o una transferència' ),
				array( 'Suplantació', 'Missatge d\'un número nou', 'Diners urgents per a un «familiar»' ),
				array( 'Falsa inversió', 'Xarxes i anuncis', 'Un primer ingrés per començar a guanyar' ),
			),
			'Els tipus d\'estafes digitals més comuns i què demanen.'
		)
		. nep_bloc_nota( '<strong>Practica-ho sense risc.</strong> Al simulador pots viure cada una d\'aquestes situacions amb marques i personatges inventats.' )
		. nep_bloc_boto( 'simulador', 'ca', 'Entra a jugar' );

	$tipus_es = nep_bloc_p( 'Una estafa digital es un engaño que llega por el móvil o por el ordenador y que busca tu dinero, tus datos o el acceso a una cuenta. Hay muchos <strong>tipos de estafas digitales</strong>, pero casi todas se reconocen por el canal que usan y por lo que te piden. Aquí tienes las más habituales.' )
		. nep_bloc_imatge( 'guia-esquer.svg', 'Dibujo de un mensaje de móvil colgado de un anzuelo de pesca.' )
		. nep_bloc_h2( 'Phishing: el correo que parece de verdad', 'phishing' )
		. nep_bloc_p( 'Recibes un correo de un banco, de una empresa de paquetería o de una administración. Te dice que hay un problema y que debes resolverlo ya. El enlace te lleva a una página falsa que copia la de siempre. Si escribes ahí tu contraseña, la recibe el estafador.' )
		. nep_bloc_h2( 'Smishing: el SMS que te mete prisa', 'smishing' )
		. nep_bloc_p( 'Es el mismo engaño, pero por SMS o por mensajería. Los mensajes son cortos y dicen cosas como «tu paquete está retenido» o «debes pagar una pequeña tasa». Como el texto es breve, cuesta más ver los errores.' )
		. nep_bloc_h2( 'Vishing: la llamada que te pone nervioso', 'vishing' )
		. nep_bloc_p( 'Alguien te llama y dice que es de tu banco o del soporte técnico. Habla deprisa, te asusta y te pide un código. Ninguna entidad seria te pedirá nunca por teléfono una contraseña o un código de verificación.' )
		. nep_bloc_h2( 'Suplantación de un conocido', 'suplantacion' )
		. nep_bloc_p( 'Te escribe un número nuevo y dice: «Hola, mamá, he cambiado de móvil». Después te pide dinero con urgencia. Antes de hacer nada, llama a esa persona a su número de siempre.' )
		. nep_bloc_h2( 'Falsas inversiones y compraventas', 'inversiones' )
		. nep_bloc_p( 'Te prometen ganancias enormes y sin riesgo, o quieren comprarte un objeto y te hacen pagar «una comisión» antes. Cuando alguien te asegura que el dinero se multiplica, casi seguro que es un engaño.' )
		. nep_bloc_h2( 'Comparación rápida', 'comparacion' )
		. nep_bloc_taula(
			array( 'Tipo', 'Canal', 'Qué te piden' ),
			array(
				array( 'Phishing', 'Correo electrónico', 'Que entres en una página y pongas tu contraseña' ),
				array( 'Smishing', 'SMS o mensajería', 'Que pagues una tasa pequeña o toques un enlace' ),
				array( 'Vishing', 'Llamada de teléfono', 'Un código, una contraseña o una transferencia' ),
				array( 'Suplantación', 'Mensaje de un número nuevo', 'Dinero urgente para un «familiar»' ),
				array( 'Falsa inversión', 'Redes y anuncios', 'Un primer ingreso para empezar a ganar' ),
			),
			'Los tipos de estafas digitales más comunes y qué piden.'
		)
		. nep_bloc_nota( '<strong>Practícalo sin riesgo.</strong> En el simulador puedes vivir cada una de estas situaciones con marcas y personajes inventados.' )
		. nep_bloc_boto( 'simulador', 'es', 'Entra a jugar' );

	// Senyals d'alerta -----------------------------------------------------------------
	$senyals_ca = nep_bloc_p( 'Les estafes canvien de cara, però gairebé sempre deixen les mateixes empremtes. Si aprens a veure aquests <strong>senyals d\'alerta</strong>, podràs aturar-te a temps. Tria dos minuts per llegir-los: et poden estalviar un disgust.' )
		. nep_bloc_h2( 'Vuit senyals que has de mirar', 'llista' )
		. nep_bloc_llista(
			array(
				'<strong>Pressa.</strong> Et diuen que ho has de fer avui, ara o en 24 hores.',
				'<strong>Por.</strong> T\'asseguren que han bloquejat el compte o que tens un virus.',
				'<strong>Remitent estrany.</strong> Un número o una adreça que no coneixes.',
				'<strong>Enllaç sospitós.</strong> L\'adreça s\'assembla a la de l\'empresa, però no és la mateixa.',
				'<strong>Diners o codis.</strong> Et demanen un pagament petit o el codi que t\'ha arribat per SMS.',
				'<strong>Massa bo per ser veritat.</strong> Premis, sortejos i inversions sense risc.',
				'<strong>Faltes i to estrany.</strong> Un text mal escrit o massa formal per a algú que et coneix.',
				'<strong>Et demanen secret.</strong> «No ho expliquis a ningú» és una mala senyal.',
			)
		)
		. nep_bloc_cita( 'Parar, mirar i preguntar: tres segons que valen més que tres mil euros.', 'Regla d\'or del projecte' )
		. nep_bloc_h2( 'Què fer quan en veus un', 'que-fer' )
		. nep_bloc_llista(
			array(
				'Para. No toquis cap enllaç ni responguis.',
				'Mira qui t\'escriu i comprova l\'adreça o el número.',
				'Pregunta a algú de confiança o contacta amb l\'empresa pel seu web oficial.',
				'Si dubtes, esborra el missatge o denuncia\'l.',
			),
			true
		)
		. nep_bloc_nota( '<strong>Ho pots entrenar.</strong> Al simulador pots inspeccionar cada missatge i veure quins senyals tenia.' )
		. nep_bloc_boto( 'missions', 'ca', 'Veure les missions' );

	$senyals_es = nep_bloc_p( 'Las estafas cambian de cara, pero casi siempre dejan las mismas huellas. Si aprendes a ver estas <strong>señales de alerta</strong>, podrás pararte a tiempo. Dedica dos minutos a leerlas: te pueden ahorrar un disgusto.' )
		. nep_bloc_h2( 'Ocho señales que debes mirar', 'lista' )
		. nep_bloc_llista(
			array(
				'<strong>Prisa.</strong> Te dicen que lo hagas hoy, ahora o en 24 horas.',
				'<strong>Miedo.</strong> Te aseguran que han bloqueado la cuenta o que tienes un virus.',
				'<strong>Remitente extraño.</strong> Un número o una dirección que no conoces.',
				'<strong>Enlace sospechoso.</strong> La dirección se parece a la de la empresa, pero no es la misma.',
				'<strong>Dinero o códigos.</strong> Te piden un pago pequeño o el código que te ha llegado por SMS.',
				'<strong>Demasiado bueno para ser verdad.</strong> Premios, sorteos e inversiones sin riesgo.',
				'<strong>Faltas y tono extraño.</strong> Un texto mal escrito o demasiado formal para alguien que te conoce.',
				'<strong>Te piden secreto.</strong> «No se lo cuentes a nadie» es mala señal.',
			)
		)
		. nep_bloc_cita( 'Parar, mirar y preguntar: tres segundos que valen más que tres mil euros.', 'Regla de oro del proyecto' )
		. nep_bloc_h2( 'Qué hacer cuando ves una', 'que-hacer' )
		. nep_bloc_llista(
			array(
				'Para. No toques ningún enlace ni respondas.',
				'Mira quién te escribe y comprueba la dirección o el número.',
				'Pregunta a alguien de confianza o contacta con la empresa por su web oficial.',
				'Si dudas, borra el mensaje o denúncialo.',
			),
			true
		)
		. nep_bloc_nota( '<strong>Lo puedes entrenar.</strong> En el simulador puedes inspeccionar cada mensaje y ver qué señales tenía.' )
		. nep_bloc_boto( 'missions', 'es', 'Ver las misiones' );

	// Què fer si et pesquen ------------------------------------------------------------
	$quefer_ca = nep_bloc_p( 'Si t\'han enganyat, no t\'ho retreguis: li passa a molta gent, també a persones que saben molt d\'informàtica. El que compta és <strong>què fer si et pesquen</strong> i fer-ho ràpid. Segueix aquests passos per ordre.' )
		. nep_bloc_imatge( 'guia-escut.svg', 'Dibuix d\'un escut amb una marca de verificació.' )
		. nep_bloc_h2( 'Els passos urgents', 'passos' )
		. nep_bloc_llista(
			array(
				'<strong>Truca al teu banc</strong> pel número que hi ha a la targeta o al web oficial. Demana que bloquegin la targeta i el compte si has donat dades.',
				'<strong>Canvia les contrasenyes</strong> del compte afectat i de qualsevol altre on facis servir la mateixa. Activa la verificació en dos passos.',
				'<strong>Guarda les proves</strong>: captures del missatge, el número, l\'enllaç i els justificants de pagament.',
				'<strong>Denuncia-ho</strong> a la policia. Amb les proves, el banc i l\'autoritat poden actuar millor.',
				'<strong>Avisa els teus contactes</strong> si l\'estafador ha fet servir el teu compte.',
			),
			true
		)
		. nep_bloc_nota( '<strong>Com més aviat, millor.</strong> Si els diners han sortit fa poques hores, el banc encara pot intentar aturar l\'operació.' )
		. nep_bloc_h2( 'On demanar ajuda', 'ajuda' )
		. nep_bloc_llista(
			array(
				$e( 'https://www.incibe.es/', 'INCIBE', 'ca' ) . ': línia d\'ajuda en ciberseguretat, el telèfon és el 017.',
				$e( 'https://mossos.gencat.cat/ca/', 'Mossos d\'Esquadra', 'ca' ) . ': denúncia a Catalunya.',
				$e( 'https://denuncias.policia.es/', 'Policia Nacional', 'ca' ) . ': denúncia en línia.',
			)
		)
		. nep_bloc_boto( 'recursos', 'ca', 'Més recursos i ajuda' );

	$quefer_es = nep_bloc_p( 'Si te han engañado, no te lo reproches: le pasa a mucha gente, también a personas que saben mucho de informática. Lo que cuenta es <strong>qué hacer si te pescan</strong> y hacerlo rápido. Sigue estos pasos por orden.' )
		. nep_bloc_imatge( 'guia-escut.svg', 'Dibujo de un escudo con una marca de verificación.' )
		. nep_bloc_h2( 'Los pasos urgentes', 'pasos' )
		. nep_bloc_llista(
			array(
				'<strong>Llama a tu banco</strong> al número que hay en la tarjeta o en la web oficial. Pide que bloqueen la tarjeta y la cuenta si has dado datos.',
				'<strong>Cambia las contraseñas</strong> de la cuenta afectada y de cualquier otra donde uses la misma. Activa la verificación en dos pasos.',
				'<strong>Guarda las pruebas</strong>: capturas del mensaje, el número, el enlace y los justificantes de pago.',
				'<strong>Denúncialo</strong> a la policía. Con las pruebas, el banco y la autoridad pueden actuar mejor.',
				'<strong>Avisa a tus contactos</strong> si el estafador ha usado tu cuenta.',
			),
			true
		)
		. nep_bloc_nota( '<strong>Cuanto antes, mejor.</strong> Si el dinero salió hace pocas horas, el banco todavía puede intentar frenar la operación.' )
		. nep_bloc_h2( 'Dónde pedir ayuda', 'ayuda' )
		. nep_bloc_llista(
			array(
				$e( 'https://www.incibe.es/', 'INCIBE', 'es' ) . ': línea de ayuda en ciberseguridad, el teléfono es el 017.',
				$e( 'https://mossos.gencat.cat/ca/', 'Mossos d\'Esquadra', 'es' ) . ': denuncia en Cataluña.',
				$e( 'https://denuncias.policia.es/', 'Policía Nacional', 'es' ) . ': denuncia en línea.',
			)
		)
		. nep_bloc_boto( 'recursos', 'es', 'Más recursos y ayuda' );

	// Preguntes freqüents --------------------------------------------------------------
	$faq_ca = nep_bloc_p( 'Aquí tens les <strong>preguntes freqüents</strong> sobre el simulador i sobre les estafes digitals. Si no hi trobes la teva, escriu-nos des de la pàgina de contacte.' )
		. nep_bloc_h2( 'Sobre el simulador', 'simulador' )
		. nep_bloc_detalls( 'És segur jugar-hi?', 'Sí. Tot és de mentida: les marques, els personatges i les pàgines són inventats. El que escrius als formularis falsos no es desa ni s\'envia enlloc.' )
		. nep_bloc_detalls( 'Cal crear un compte?', 'No. Pots jugar sense registrar-te. El compte només serveix per recordar el teu progrés en un altre dispositiu.' )
		. nep_bloc_detalls( 'Quant dura una missió?', 'Entre 4 i 6 minuts. No hi ha cronòmetre: pots llegir amb calma.' )
		. nep_bloc_detalls( 'Es pot jugar des del mòbil?', 'Sí. Algunes missions passen al mòbil i d\'altres a l\'ordinador, i pots jugar des de qualsevol dels dos.' )
		. nep_bloc_h2( 'Sobre les estafes', 'estafes' )
		. nep_bloc_detalls( 'Què és el phishing?', 'És un engany per correu que et porta a una pàgina falsa per robar-te la contrasenya o les dades de la targeta.' )
		. nep_bloc_detalls( 'Què faig si he fet clic en un enllaç dolent?', 'No introdueixis cap dada. Si ja n\'has posat, canvia la contrasenya i avisa el teu banc. Els passos són a la pàgina «Què fer si et pesquen».' )
		. nep_bloc_detalls( 'Els bancs em demanen mai un codi per telèfon?', 'Mai. Si algú et demana un codi, una contrasenya o que facis una transferència «per seguretat», és una estafa.' )
		. nep_bloc_boto( 'contacte', 'ca', 'Escriu-nos' );

	$faq_es = nep_bloc_p( 'Aquí tienes las <strong>preguntas frecuentes</strong> sobre el simulador y sobre las estafas digitales. Si no encuentras la tuya, escríbenos desde la página de contacto.' )
		. nep_bloc_h2( 'Sobre el simulador', 'simulador' )
		. nep_bloc_detalls( '¿Es seguro jugar?', 'Sí. Todo es de mentira: las marcas, los personajes y las páginas son inventados. Lo que escribes en los formularios falsos no se guarda ni se envía a ningún sitio.' )
		. nep_bloc_detalls( '¿Hace falta crear una cuenta?', 'No. Puedes jugar sin registrarte. La cuenta solo sirve para recordar tu progreso en otro dispositivo.' )
		. nep_bloc_detalls( '¿Cuánto dura una misión?', 'Entre 4 y 6 minutos. No hay cronómetro: puedes leer con calma.' )
		. nep_bloc_detalls( '¿Se puede jugar desde el móvil?', 'Sí. Algunas misiones pasan en el móvil y otras en el ordenador, y puedes jugar desde cualquiera de los dos.' )
		. nep_bloc_h2( 'Sobre las estafas', 'estafas' )
		. nep_bloc_detalls( '¿Qué es el phishing?', 'Es un engaño por correo que te lleva a una página falsa para robarte la contraseña o los datos de la tarjeta.' )
		. nep_bloc_detalls( '¿Qué hago si he pulsado un enlace malo?', 'No introduzcas ningún dato. Si ya los has puesto, cambia la contraseña y avisa a tu banco. Los pasos están en la página «Qué hacer si te pescan».' )
		. nep_bloc_detalls( '¿Los bancos me piden alguna vez un código por teléfono?', 'Nunca. Si alguien te pide un código, una contraseña o que hagas una transferencia «por seguridad», es una estafa.' )
		. nep_bloc_boto( 'contacte', 'es', 'Escríbenos' );

	// Recursos i ajuda -----------------------------------------------------------------
	$recursos_ca = nep_bloc_p( 'Aquests són els <strong>recursos i l\'ajuda</strong> que et recomanem si vols aprendre més o si has caigut en una estafa. Són organismes públics i projectes de confiança. Els enllaços s\'obren en una pestanya nova.' )
		. nep_bloc_h2( 'Ciberseguretat per a tothom', 'ciberseguretat' )
		. nep_bloc_llista(
			array(
				$e( 'https://www.incibe.es/', 'INCIBE', 'ca' ) . ': Institut Nacional de Ciberseguretat. Té una línia d\'ajuda gratuïta, el 017.',
				$e( 'https://www.osi.es/', 'Oficina de Seguretat de l\'Internauta', 'ca' ) . ': guies i avisos sobre les estafes del moment.',
				$e( 'https://www.is4k.es/', 'Internet Segura for Kids', 'ca' ) . ': consells per a famílies amb menors.',
			)
		)
		. nep_bloc_h2( 'Denúncies', 'denuncies' )
		. nep_bloc_llista(
			array(
				$e( 'https://mossos.gencat.cat/ca/', 'Mossos d\'Esquadra', 'ca' ) . ': policia de Catalunya.',
				$e( 'https://denuncias.policia.es/', 'Policia Nacional', 'ca' ) . ': portal de denúncies en línia.',
			)
		)
		. nep_bloc_h2( 'Les teves dades', 'dades' )
		. nep_bloc_llista(
			array(
				$e( 'https://apdcat.gencat.cat/ca/inici/', 'Autoritat Catalana de Protecció de Dades', 'ca' ) . ': drets sobre les teves dades personals.',
				$e( 'https://www.aepd.es/', 'Agència Espanyola de Protecció de Dades', 'ca' ) . ': reclamacions i drets.',
			)
		)
		. nep_bloc_h2( 'El concurs', 'concurs' )
		. nep_bloc_p( 'El projecte es presenta als ' . $e( 'https://wapps.cat/', 'Premis Wapps .cat', 'ca' ) . ' 2026/27.' )
		. nep_bloc_boto( 'simulador', 'ca', 'Entra a jugar' );

	$recursos_es = nep_bloc_p( 'Estos son los <strong>recursos y la ayuda</strong> que te recomendamos si quieres aprender más o si has caído en una estafa. Son organismos públicos y proyectos de confianza. Los enlaces se abren en una pestaña nueva.' )
		. nep_bloc_h2( 'Ciberseguridad para todos', 'ciberseguridad' )
		. nep_bloc_llista(
			array(
				$e( 'https://www.incibe.es/', 'INCIBE', 'es' ) . ': Instituto Nacional de Ciberseguridad. Tiene una línea de ayuda gratuita, el 017.',
				$e( 'https://www.osi.es/', 'Oficina de Seguridad del Internauta', 'es' ) . ': guías y avisos sobre las estafas del momento.',
				$e( 'https://www.is4k.es/', 'Internet Segura for Kids', 'es' ) . ': consejos para familias con menores.',
			)
		)
		. nep_bloc_h2( 'Denuncias', 'denuncias' )
		. nep_bloc_llista(
			array(
				$e( 'https://mossos.gencat.cat/ca/', 'Mossos d\'Esquadra', 'es' ) . ': policía de Cataluña.',
				$e( 'https://denuncias.policia.es/', 'Policía Nacional', 'es' ) . ': portal de denuncias en línea.',
			)
		)
		. nep_bloc_h2( 'Tus datos', 'datos' )
		. nep_bloc_llista(
			array(
				$e( 'https://apdcat.gencat.cat/ca/inici/', 'Autoridad Catalana de Protección de Datos', 'es' ) . ': derechos sobre tus datos personales.',
				$e( 'https://www.aepd.es/', 'Agencia Española de Protección de Datos', 'es' ) . ': reclamaciones y derechos.',
			)
		)
		. nep_bloc_h2( 'El concurso', 'concurso' )
		. nep_bloc_p( 'El proyecto se presenta a los ' . $e( 'https://wapps.cat/', 'Premios Wapps .cat', 'es' ) . ' 2026/27.' )
		. nep_bloc_boto( 'simulador', 'es', 'Entra a jugar' );

	// Política de privacitat -----------------------------------------------------------
	$priv_ca = nep_bloc_p( 'Aquesta és la <strong>política de privacitat</strong> de No em pesquen. Explica quines dades tractem, per a què, quant de temps les guardem i quins drets tens. Està escrita perquè s\'entengui.' )
		. nep_bloc_h2( 'Qui és el responsable', 'responsable' )
		. nep_bloc_p( 'El responsable del web és Eduardo Olivares Hernández, estudiant d\'ASIX, que el desenvolupa com a projecte per als Premis Wapps .cat 2026/27. Pots contactar-hi des del formulari de la pàgina de contacte.' )
		. nep_bloc_h2( 'Quines dades tractem', 'dades' )
		. nep_bloc_llista(
			array(
				'<strong>Si jugues sense compte:</strong> cap dada personal. El progrés es queda al teu navegador i el que escrius als formularis falsos no es desa ni s\'envia. Només es compten estadístiques anònimes de les partides (quina missió i quin resultat).',
				'<strong>Si crees un compte:</strong> el teu correu electrònic, el teu progrés i l\'idioma. Les contrasenyes es guarden xifrades.',
				'<strong>Si ens escrius pel formulari de contacte:</strong> el nom, el correu i el missatge. Arriben per correu a qui gestiona el web i no es desen al web.',
			)
		)
		. nep_bloc_h2( 'Per a què i amb quina base', 'finalitat' )
		. nep_bloc_p( 'Fem servir el correu per verificar el compte, recuperar la contrasenya i respondre els missatges. La base és el teu consentiment, que dones quan crees el compte o ens escrius, i que pots retirar quan vulguis.' )
		. nep_bloc_h2( 'Quant de temps ho guardem', 'conservacio' )
		. nep_bloc_p( 'Les dades del compte es guarden mentre el tinguis. Pots esborrar-lo en qualsevol moment i desapareix tot. Els missatges del formulari de contacte només s\'usen per respondre\'t.' )
		. nep_bloc_h2( 'Els teus drets', 'drets' )
		. nep_bloc_p( 'Pots accedir a les teves dades, rectificar-les, descarregar-les i esborrar-les des de «El meu compte». També pots demanar-nos qualsevol d\'aquests drets pel formulari de contacte. Si penses que no tractem bé les teves dades, pots reclamar a ' . $e( 'https://apdcat.gencat.cat/ca/inici/', 'l\'Autoritat Catalana de Protecció de Dades', 'ca' ) . '.' )
		. nep_bloc_h2( 'Galetes', 'galetes' )
		. nep_bloc_p( 'Tens el detall a la pàgina de la política de galetes.' )
		. nep_bloc_boto( 'cookies', 'ca', 'Política de galetes' );

	$priv_es = nep_bloc_p( 'Esta es la <strong>política de privacidad</strong> de No em pesquen. Explica qué datos tratamos, para qué, cuánto tiempo los guardamos y qué derechos tienes. Está escrita para que se entienda.' )
		. nep_bloc_h2( 'Quién es el responsable', 'responsable' )
		. nep_bloc_p( 'El responsable de la web es Eduardo Olivares Hernández, estudiante de ASIX, que la desarrolla como proyecto para los Premios Wapps .cat 2026/27. Puedes contactar con él desde el formulario de la página de contacto.' )
		. nep_bloc_h2( 'Qué datos tratamos', 'datos' )
		. nep_bloc_llista(
			array(
				'<strong>Si juegas sin cuenta:</strong> ningún dato personal. El progreso se queda en tu navegador y lo que escribes en los formularios falsos no se guarda ni se envía. Solo se cuentan estadísticas anónimas de las partidas (qué misión y qué resultado).',
				'<strong>Si creas una cuenta:</strong> tu correo electrónico, tu progreso y el idioma. Las contraseñas se guardan cifradas.',
				'<strong>Si nos escribes por el formulario de contacto:</strong> el nombre, el correo y el mensaje. Llegan por correo a quien gestiona la web y no se guardan en la web.',
			)
		)
		. nep_bloc_h2( 'Para qué y con qué base', 'finalidad' )
		. nep_bloc_p( 'Usamos el correo para verificar la cuenta, recuperar la contraseña y responder a los mensajes. La base es tu consentimiento, que das al crear la cuenta o al escribirnos, y que puedes retirar cuando quieras.' )
		. nep_bloc_h2( 'Cuánto tiempo lo guardamos', 'conservacion' )
		. nep_bloc_p( 'Los datos de la cuenta se guardan mientras la tengas. Puedes borrarla en cualquier momento y desaparece todo. Los mensajes del formulario de contacto solo se usan para responderte.' )
		. nep_bloc_h2( 'Tus derechos', 'derechos' )
		. nep_bloc_p( 'Puedes acceder a tus datos, rectificarlos, descargarlos y borrarlos desde «Mi cuenta». También puedes pedirnos cualquiera de estos derechos por el formulario de contacto. Si crees que no tratamos bien tus datos, puedes reclamar ante ' . $e( 'https://www.aepd.es/', 'la Agencia Española de Protección de Datos', 'es' ) . '.' )
		. nep_bloc_h2( 'Cookies', 'cookies' )
		. nep_bloc_p( 'Tienes el detalle en la página de la política de cookies.' )
		. nep_bloc_boto( 'cookies', 'es', 'Política de cookies' );

	// Política de galetes --------------------------------------------------------------
	$galetes_ca = nep_bloc_p( 'Aquesta <strong>política de galetes</strong> explica què desa No em pesquen al teu navegador. Fem servir molt poques galetes i cap serveix per fer-te seguiment ni per fer publicitat.' )
		. nep_bloc_h2( 'Què és una galeta', 'que-es' )
		. nep_bloc_p( 'Una galeta és un petit fitxer que el web desa al teu navegador. Algunes són necessàries perquè el web funcioni i d\'altres recorden preferències. El web també pot fer servir l\'emmagatzematge local del navegador per al mateix.' )
		. nep_bloc_h2( 'Què fem servir', 'llista' )
		. nep_bloc_taula(
			array( 'Nom', 'Per a què serveix', 'Durada' ),
			array(
				array( 'nep_idioma', 'Recorda que has triat el castellà', '1 any' ),
				array( 'wordpress_logged_in_…', 'Manté oberta la sessió si has entrat al teu compte', 'Sessió o 2 dies' ),
				array( 'noempesquen-progres-v2', 'Desa el teu progrés al navegador (emmagatzematge local)', 'Fins que l\'esborris' ),
				array( 'noempesquen-sons', 'Recorda si has activat els sons (emmagatzematge local)', 'Fins que l\'esborris' ),
				array( 'nep-compte-sessio', 'Indica que tens una sessió oberta (emmagatzematge local)', 'Fins que tanquis la sessió' ),
			),
			'Galetes i emmagatzematge local que fa servir el web.'
		)
		. nep_bloc_nota( '<strong>Cap galeta de publicitat ni de seguiment.</strong> Si en el futur s\'hi afegeix un servei de tercers, com un xat, es demanarà el teu consentiment abans.' )
		. nep_bloc_h2( 'Com les pots esborrar', 'esborrar' )
		. nep_bloc_p( 'Pots esborrar-les o bloquejar-les des de la configuració del teu navegador. Si ho fas, el web continua funcionant, però no recordarà el castellà ni el teu progrés.' )
		. nep_bloc_boto( 'privacitat', 'ca', 'Política de privacitat' );

	$galetes_es = nep_bloc_p( 'Esta <strong>política de cookies</strong> explica qué guarda No em pesquen en tu navegador. Usamos muy pocas cookies y ninguna sirve para hacerte seguimiento ni para publicidad.' )
		. nep_bloc_h2( 'Qué es una cookie', 'que-es' )
		. nep_bloc_p( 'Una cookie es un pequeño archivo que la web guarda en tu navegador. Algunas son necesarias para que la web funcione y otras recuerdan preferencias. La web también puede usar el almacenamiento local del navegador para lo mismo.' )
		. nep_bloc_h2( 'Qué usamos', 'lista' )
		. nep_bloc_taula(
			array( 'Nombre', 'Para qué sirve', 'Duración' ),
			array(
				array( 'nep_idioma', 'Recuerda que has elegido el castellano', '1 año' ),
				array( 'wordpress_logged_in_…', 'Mantiene abierta la sesión si has entrado en tu cuenta', 'Sesión o 2 días' ),
				array( 'noempesquen-progres-v2', 'Guarda tu progreso en el navegador (almacenamiento local)', 'Hasta que lo borres' ),
				array( 'noempesquen-sons', 'Recuerda si has activado los sonidos (almacenamiento local)', 'Hasta que lo borres' ),
				array( 'nep-compte-sessio', 'Indica que tienes una sesión abierta (almacenamiento local)', 'Hasta que cierres la sesión' ),
			),
			'Cookies y almacenamiento local que usa la web.'
		)
		. nep_bloc_nota( '<strong>Ninguna cookie de publicidad ni de seguimiento.</strong> Si en el futuro se añade un servicio de terceros, como un chat, se pedirá tu consentimiento antes.' )
		. nep_bloc_h2( 'Cómo puedes borrarlas', 'borrar' )
		. nep_bloc_p( 'Puedes borrarlas o bloquearlas desde la configuración de tu navegador. Si lo haces, la web sigue funcionando, pero no recordará el castellano ni tu progreso.' )
		. nep_bloc_boto( 'privacitat', 'es', 'Política de privacidad' );

	return array(
		'tipus'      => array(
			'titol'    => array(
				'es' => 'Tipos de estafas digitales',
				'ca' => 'Tipus d\'estafes digitals',
			),
			'extracte' => array(
				'es' => 'Phishing, smishing, vishing y otras estafas: cómo funcionan y qué te piden.',
				'ca' => 'Phishing, smishing, vishing i altres estafes: com funcionen i què et demanen.',
			),
			'focus'    => array(
				'es' => 'tipos de estafas digitales',
				'ca' => 'tipus d\'estafes digitals',
			),
			'contingut' => array(
				'es' => $tipus_es,
				'ca' => $tipus_ca,
			),
		),
		'senyals'    => array(
			'titol'    => array(
				'es' => 'Señales de alerta de una estafa',
				'ca' => 'Senyals d\'alerta d\'una estafa',
			),
			'extracte' => array(
				'es' => 'Ocho señales de alerta para reconocer una estafa antes de caer: prisa, miedo, enlaces raros y más.',
				'ca' => 'Vuit senyals d\'alerta per reconèixer una estafa abans de caure-hi: pressa, por, enllaços estranys i més.',
			),
			'focus'    => array(
				'es' => 'señales de alerta',
				'ca' => 'senyals d\'alerta',
			),
			'contingut' => array(
				'es' => $senyals_es,
				'ca' => $senyals_ca,
			),
		),
		'que-fer'    => array(
			'titol'    => array(
				'es' => 'Qué hacer si te pescan',
				'ca' => 'Què fer si et pesquen',
			),
			'extracte' => array(
				'es' => 'Los pasos urgentes si te han estafado y dónde pedir ayuda: banco, contraseñas, pruebas y denuncia.',
				'ca' => 'Els passos urgents si t\'han estafat i on demanar ajuda: banc, contrasenyes, proves i denúncia.',
			),
			'focus'    => array(
				'es' => 'qué hacer si te pescan',
				'ca' => 'què fer si et pesquen',
			),
			'contingut' => array(
				'es' => $quefer_es,
				'ca' => $quefer_ca,
			),
		),
		'preguntes'  => array(
			'titol'    => array(
				'es' => 'Preguntas frecuentes',
				'ca' => 'Preguntes freqüents',
			),
			'extracte' => array(
				'es' => 'Respuestas a las preguntas frecuentes sobre el simulador y las estafas digitales.',
				'ca' => 'Respostes a les preguntes freqüents sobre el simulador i les estafes digitals.',
			),
			'focus'    => array(
				'es' => 'preguntas frecuentes',
				'ca' => 'preguntes freqüents',
			),
			'contingut' => array(
				'es' => $faq_es,
				'ca' => $faq_ca,
			),
		),
		'recursos'   => array(
			'titol'    => array(
				'es' => 'Recursos y ayuda',
				'ca' => 'Recursos i ajuda',
			),
			'extracte' => array(
				'es' => 'Recursos y ayuda de confianza contra las estafas digitales: INCIBE, OSI, policía y protección de datos.',
				'ca' => 'Recursos i ajuda de confiança contra les estafes digitals: INCIBE, OSI, policia i protecció de dades.',
			),
			'focus'    => array(
				'es' => 'recursos y ayuda',
				'ca' => 'recursos i ajuda',
			),
			'contingut' => array(
				'es' => $recursos_es,
				'ca' => $recursos_ca,
			),
		),
		'privacitat' => array(
			'titol'    => array(
				'es' => 'Política de privacidad',
				'ca' => 'Política de privacitat',
			),
			'extracte' => array(
				'es' => 'Qué datos trata No em pesquen, para qué, cuánto tiempo los guarda y qué derechos tienes.',
				'ca' => 'Quines dades tracta No em pesquen, per a què, quant de temps les guarda i quins drets tens.',
			),
			'focus'    => array(
				'es' => 'política de privacidad',
				'ca' => 'política de privacitat',
			),
			'contingut' => array(
				'es' => $priv_es,
				'ca' => $priv_ca,
			),
		),
		'cookies'    => array(
			'titol'    => array(
				'es' => 'Política de cookies',
				'ca' => 'Política de galetes',
			),
			'extracte' => array(
				'es' => 'Qué cookies y almacenamiento local usa No em pesquen, para qué sirven y cómo borrarlas.',
				'ca' => 'Quines galetes i quin emmagatzematge local fa servir No em pesquen, per a què serveixen i com esborrar-les.',
			),
			'focus'    => array(
				'es' => 'política de cookies',
				'ca' => 'política de galetes',
			),
			'contingut' => array(
				'es' => $galetes_es,
				'ca' => $galetes_ca,
			),
		),
	);
}
