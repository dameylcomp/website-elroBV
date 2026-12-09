<?php
/**
 * Dienstpagina's: gegevens en blok-bouwstenen.
 *
 * Wordt gebruikt door de patterns (pagina-intro, dienst-inhoud, werkwijze)
 * en om de dienstpagina's eenmalig aan te maken. Daarna is alle inhoud
 * gewoon in de editor aan te passen.
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

/**
 * De zes diensten. Teksten zijn concept en door de klant te controleren.
 *
 * @return array slug => gegevens.
 */
function elrobv_diensten() {
	return array(
		'vochtwering'         => array(
			'titel'    => 'Vochtwering',
			'icoon'    => 'druppel',
			'kleur'    => 'light',
			'lead'     => 'Een droge woning begint bij een goede vochtwering. Wij sporen de bron van het vocht op en lossen het probleem blijvend op.',
			'wat'      => array(
				'Vocht in muren, vloeren of kelders tast niet alleen uw woning aan, maar ook het binnenklimaat. Het kan leiden tot schimmel, loszittend stucwerk, houtrot en een muffe geur.',
				'Vochtwering is een verzamelnaam voor maatregelen die voorkomen dat vocht uw woning binnendringt of zich daarin ophoopt. Welke oplossing past, hangt af van de oorzaak. Daarom begint elke opdracht met een grondige inspectie.',
			),
			'signalen' => array(
				'Vochtplekken of kringen op muren en plafonds',
				'Bladderende verf of loszittend stucwerk',
				'Witte zoutuitslag op metselwerk',
				'Een muffe of vochtige geur in huis',
			),
			'aanpak'   => array(
				'Na de inspectie krijgt u een helder advies over de oorzaak en de beste oplossing. Denk aan het injecteren van muren tegen optrekkend vocht, het waterafstotend maken van gevels of het afdichten van kelders.',
				'We werken met bewezen technieken en duurzame materialen, zodat het resultaat jarenlang meegaat.',
			),
		),
		'kelderafdichting'    => array(
			'titel'    => 'Kelderafdichting',
			'icoon'    => 'huis',
			'kleur'    => 'orange',
			'lead'     => 'Een natte kelder is weer bruikbaar te maken. Wij dichten kelders van binnenuit waterdicht af, ook bij grondwaterdruk.',
			'wat'      => array(
				'Kelders liggen onder het maaiveld en staan daardoor voortdurend in contact met vocht en grondwater. Scheuren, naden en de overgang tussen vloer en wand zijn kwetsbare plekken waar water kan binnendringen.',
				'Met een kelderafdichting maken we de kelder weer droog en bruikbaar: als opslagruimte, hobbyruimte of zelfs als woonruimte.',
			),
			'signalen' => array(
				'Water of vochtplekken op de keldervloer',
				'Natte wanden of druppelende naden',
				'Schimmel en een muffe lucht in de kelder',
				'Roestende of aangetaste spullen in de kelder',
			),
			'aanpak'   => array(
				'We dichten de kelder af aan de binnenzijde, zodat er niet gegraven hoeft te worden. Scheuren en naden worden eerst gedicht, daarna brengen we een waterdichte afdichting aan op wanden, vloer en de kritieke hoek daartussen.',
				'Waar nodig combineren we dit met een afvoer of drainage, zodat ook bij hoog grondwater de kelder droog blijft.',
			),
		),
		'schimmelbestrijding' => array(
			'titel'    => 'Schimmelbestrijding',
			'icoon'    => 'schimmel',
			'kleur'    => 'orange',
			'lead'     => 'Schimmel is slecht voor uw gezondheid en uw woning. Wij verwijderen de schimmel én pakken de oorzaak aan, zodat hij niet terugkomt.',
			'wat'      => array(
				'Schimmel groeit waar het langere tijd vochtig is. De sporen verspreiden zich door de lucht en kunnen klachten geven aan de luchtwegen, zeker bij kinderen en mensen met astma of allergieën.',
				'Alleen de zichtbare schimmel wegpoetsen helpt niet: zolang de vochtbron blijft, komt de schimmel terug.',
			),
			'signalen' => array(
				'Zwarte of groene vlekken op muren, kitnaden of plafonds',
				'Schimmel achter kasten of in hoeken van kamers',
				'Een aanhoudende muffe geur',
				'Klachten zoals hoesten of benauwdheid in huis',
			),
			'aanpak'   => array(
				'We stellen eerst vast waar het vocht vandaan komt: condens, lekkage, doorslaand of optrekkend vocht. Daarna verwijderen en behandelen we de schimmel vakkundig.',
				'Tot slot nemen we maatregelen tegen de oorzaak, zoals betere ventilatie of het droogleggen van de muur. Zo voorkomen we dat de schimmel terugkomt.',
			),
		),
		'optrekkend-vocht'    => array(
			'titel'    => 'Optrekkend vocht',
			'icoon'    => 'optrekkend',
			'kleur'    => 'orange',
			'lead'     => 'Vocht dat vanuit de grond in de muren omhoog trekt, stoppen we met een waterkerende laag in het metselwerk.',
			'wat'      => array(
				'Metselwerk werkt als een spons: vocht uit de bodem trekt via de fundering omhoog in de muren. Bij oudere woningen ontbreekt vaak een goede waterkering, of is die in de loop der jaren verslechterd.',
				'Optrekkend vocht neemt zouten mee uit de grond. Als het vocht verdampt, blijven die zouten achter en tasten ze stucwerk en verf aan.',
			),
			'signalen' => array(
				'Vochtplekken onderaan de muur, tot ongeveer een meter hoogte',
				'Witte zoutranden of uitslag op de muur',
				'Loslatend behang of afbladderende plinten',
				'Een koude, klamme muur aan de binnenzijde',
			),
			'aanpak'   => array(
				'We brengen een horizontale waterkering aan door de muur op regelmatige afstand te injecteren met een waterafstotend middel. Dat vormt een barrière waar het vocht niet meer langs kan.',
				'Na het injecteren droogt de muur geleidelijk op. Waar nodig herstellen we het zoutbelaste stucwerk met een speciaal herstelpleister.',
			),
		),
		'doorslaand-vocht'    => array(
			'titel'    => 'Doorslaand vocht',
			'icoon'    => 'doorslaand',
			'kleur'    => 'blue',
			'lead'     => 'Regenwater dat door de gevel naar binnen trekt, houden we buiten. Zonder het karakter van uw gevel aan te tasten.',
			'wat'      => array(
				'Bij doorslaand vocht dringt regenwater door de gevel heen naar binnen. Dat gebeurt vooral bij muren aan de regenkant, bij poreuze stenen of bij slecht of beschadigd voegwerk.',
				'Een natte gevel isoleert slechter, waardoor uw energierekening stijgt en het binnenklimaat verslechtert.',
			),
			'signalen' => array(
				'Vochtplekken die groter worden na regen',
				'Plekken vooral op muren aan de wind- en regenkant',
				'Beschadigd of uitgesleten voegwerk',
				'Groene aanslag of mos op de buitengevel',
			),
			'aanpak'   => array(
				'We beoordelen de gevel en herstellen waar nodig eerst het voegwerk en eventuele scheuren. Daarna behandelen we de gevel met een dampopen, waterafstotende impregnatie.',
				'De gevel blijft er hetzelfde uitzien en kan blijven ademen, maar regenwater dringt niet meer naar binnen.',
			),
		),
		'condensproblemen'    => array(
			'titel'    => 'Condensproblemen',
			'icoon'    => 'condens',
			'kleur'    => 'blue',
			'lead'     => 'Beslagen ramen en vochtige hoeken? Wij zorgen voor de juiste balans tussen ventilatie en isolatie.',
			'wat'      => array(
				'Condens ontstaat wanneer warme, vochtige lucht in huis afkoelt tegen een koud oppervlak, zoals een raam, een koudebrug of een slecht geïsoleerde muur. Het vocht slaat neer en zorgt voor natte plekken.',
				'Door koken, douchen, wassen en ademen komt er dagelijks liters vocht in de lucht. Zonder goede ventilatie kan dat nergens heen.',
			),
			'signalen' => array(
				'Beslagen ramen, vooral in de ochtend',
				'Vochtige of zwarte hoeken bij plafonds en buitenmuren',
				'Schimmel in de badkamer of slaapkamer',
				'Een benauwd, vochtig gevoel in huis',
			),
			'aanpak'   => array(
				'We meten de luchtvochtigheid en sporen koudebruggen op. Op basis daarvan adviseren we over ventilatie, bijvoorbeeld met mechanische ventilatie of ventilatieroosters, en over het isoleren van koude plekken.',
				'Zo pakken we condens bij de bron aan en blijft uw woning gezond en droog.',
			),
		),
	);
}

/**
 * Paragraafblok.
 */
function elrobv_b_paragraph( $html, $attrs = array(), $class = '' ) {
	$classes = trim( $class . ' ' . ( isset( $attrs['textColor'] ) ? 'has-' . $attrs['textColor'] . '-color has-text-color' : '' ) . ' ' . ( isset( $attrs['fontSize'] ) ? 'has-' . $attrs['fontSize'] . '-font-size' : '' ) );
	if ( $class ) {
		$attrs = array( 'className' => $class ) + $attrs;
	}
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
	$cls  = $classes ? ' class="' . esc_attr( $classes ) . '"' : '';
	return "<!-- wp:paragraph{$json} -->\n<p{$cls}>{$html}</p>\n<!-- /wp:paragraph -->";
}

/**
 * Kopblok.
 */
function elrobv_b_heading( $html, $level = 2, $class = '' ) {
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs['level'] = $level;
	}
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES ) : '';
	$cls  = trim( 'wp-block-heading ' . $class );
	return "<!-- wp:heading{$json} -->\n<h{$level} class=\"{$cls}\">{$html}</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Lijst met vinkjes.
 */
function elrobv_b_checklist( $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . esc_html( $item ) . "</li>\n<!-- /wp:list-item -->";
	}
	return "<!-- wp:list {\"className\":\"is-style-check\"} -->\n<ul class=\"wp-block-list is-style-check\">" . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Knoppen: oranje CTA plus optioneel een omlijnde knop.
 */
function elrobv_b_buttons( $secundair_label = '', $secundair_url = '' ) {
	$out  = "<!-- wp:buttons {\"className\":\"elro-hero__buttons\"} -->\n<div class=\"wp-block-buttons elro-hero__buttons\">";
	$out .= "<!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( home_url( '/contact/' ) ) . "\">Gratis inspectie aanvragen</a></div>\n<!-- /wp:button -->";
	if ( $secundair_label ) {
		$out .= "\n\n<!-- wp:button {\"className\":\"is-style-ghost\"} -->\n<div class=\"wp-block-button is-style-ghost\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( $secundair_url ) . '">' . esc_html( $secundair_label ) . "</a></div>\n<!-- /wp:button -->";
	}
	return $out . "</div>\n<!-- /wp:buttons -->";
}

/**
 * Pagina-intro: eyebrow, H1, intro, knoppen en een icoontegel.
 */
function elrobv_blok_pagina_intro( $eyebrow, $titel, $lead, $icoon = '', $kleur = 'orange' ) {
	$links  = elrobv_b_paragraph( esc_html( $eyebrow ), array( 'textColor' => 'blue', 'fontSize' => 'small' ), 'elro-eyebrow' ) . "\n\n";
	$links .= elrobv_b_heading( esc_html( $titel ), 1, 'elro-page-hero__title' ) . "\n\n";
	$links .= elrobv_b_paragraph( esc_html( $lead ), array( 'textColor' => 'muted', 'fontSize' => 'large' ), 'elro-page-hero__lead' ) . "\n\n";
	$links .= elrobv_b_buttons( 'Onze werkwijze', '#werkwijze' );

	$rechts = '';
	if ( $icoon ) {
		$rechts = "\n\n<!-- wp:column {\"verticalAlignment\":\"center\",\"width\":\"30%\",\"className\":\"elro-page-hero__aside\"} -->\n<div class=\"wp-block-column is-vertically-aligned-center elro-page-hero__aside\" style=\"flex-basis:30%\">"
			. "<!-- wp:group {\"className\":\"elro-page-hero__icon\",\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n<div class=\"wp-block-group elro-page-hero__icon\"><!-- wp:html -->\n" . elrobv_icon( $icoon, $kleur ) . "\n<!-- /wp:html --></div>\n<!-- /wp:group -->"
			. "</div>\n<!-- /wp:column -->";
	}

	return "<!-- wp:group {\"align\":\"full\",\"className\":\"elro-page-hero\",\"style\":{\"spacing\":{\"padding\":{\"top\":\"var:preset|spacing|60\",\"bottom\":\"var:preset|spacing|60\"}}},\"gradient\":\"usp\",\"layout\":{\"type\":\"constrained\"}} -->\n"
		. "<div class=\"wp-block-group alignfull elro-page-hero has-usp-gradient-background has-background\" style=\"padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)\">"
		. "<!-- wp:columns {\"verticalAlignment\":\"center\",\"align\":\"wide\"} -->\n<div class=\"wp-block-columns alignwide are-vertically-aligned-center\">"
		. "<!-- wp:column {\"verticalAlignment\":\"center\",\"width\":\"70%\"} -->\n<div class=\"wp-block-column is-vertically-aligned-center\" style=\"flex-basis:70%\">"
		. $links
		. "</div>\n<!-- /wp:column -->"
		. $rechts
		. "</div>\n<!-- /wp:columns --></div>\n<!-- /wp:group -->";
}

/**
 * Dienst-inhoud: uitleg, signalen en aanpak, met een inspectiekaart ernaast.
 */
function elrobv_blok_dienst_inhoud( $d ) {
	$titel = $d['titel'];
	$main  = elrobv_b_heading( 'Wat is ' . esc_html( strtolower( $titel ) ) . '?' ) . "\n\n";
	foreach ( $d['wat'] as $p ) {
		$main .= elrobv_b_paragraph( esc_html( $p ) ) . "\n\n";
	}
	$main .= elrobv_b_heading( 'Herkent u dit?' ) . "\n\n" . elrobv_b_checklist( $d['signalen'] ) . "\n\n";
	$main .= elrobv_b_heading( 'Onze aanpak' ) . "\n\n";
	foreach ( $d['aanpak'] as $p ) {
		$main .= elrobv_b_paragraph( esc_html( $p ) ) . "\n\n";
	}

	$kaart = "<!-- wp:group {\"className\":\"elro-card\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group elro-card\">"
		. "<!-- wp:html -->\n" . elrobv_icon( 'schild', 'orange' ) . "\n<!-- /wp:html -->\n\n"
		. elrobv_b_heading( 'Gratis inspectie', 3 ) . "\n\n"
		. elrobv_b_paragraph( 'Twijfelt u over de oorzaak? We komen vrijblijvend langs en geven een eerlijk advies.', array( 'textColor' => 'muted' ) ) . "\n\n"
		. elrobv_b_checklist( array( 'Meer dan 25 jaar ervaring', 'Vrijblijvende inspectie', 'Duurzame resultaten' ) ) . "\n\n"
		. elrobv_b_buttons()
		. "</div>\n<!-- /wp:group -->";

	return "<!-- wp:group {\"align\":\"full\",\"className\":\"elro-section\",\"style\":{\"spacing\":{\"padding\":{\"top\":\"var:preset|spacing|60\",\"bottom\":\"var:preset|spacing|60\"}}},\"layout\":{\"type\":\"constrained\"}} -->\n"
		. "<div class=\"wp-block-group alignfull elro-section\" style=\"padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)\">"
		. "<!-- wp:columns {\"align\":\"wide\",\"className\":\"elro-dienst\"} -->\n<div class=\"wp-block-columns alignwide elro-dienst\">"
		. "<!-- wp:column {\"width\":\"62%\",\"className\":\"elro-dienst__tekst\"} -->\n<div class=\"wp-block-column elro-dienst__tekst\" style=\"flex-basis:62%\">" . $main . "</div>\n<!-- /wp:column -->\n\n"
		. "<!-- wp:column {\"width\":\"38%\",\"className\":\"elro-dienst__aside\"} -->\n<div class=\"wp-block-column elro-dienst__aside\" style=\"flex-basis:38%\">" . $kaart . "</div>\n<!-- /wp:column -->"
		. "</div>\n<!-- /wp:columns --></div>\n<!-- /wp:group -->";
}

/**
 * Werkwijze in vier stappen.
 */
function elrobv_blok_werkwijze() {
	$stappen = array(
		array( 'Inspectie', 'We komen vrijblijvend langs, meten het vocht en sporen de oorzaak op.' ),
		array( 'Advies en offerte', 'U krijgt een helder advies en een duidelijke offerte, zonder verrassingen achteraf.' ),
		array( 'Uitvoering', 'Onze vakmensen voeren het werk netjes en volgens afspraak uit.' ),
		array( 'Garantie en nazorg', 'Na afloop controleren we het resultaat. U krijgt garantie op ons werk.' ),
	);

	$items = array();
	foreach ( $stappen as $i => $stap ) {
		$items[] = "<!-- wp:group {\"className\":\"elro-step\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group elro-step\">"
			. elrobv_b_paragraph( sprintf( '%02d', $i + 1 ), array(), 'elro-step__nummer' ) . "\n\n"
			. elrobv_b_heading( esc_html( $stap[0] ), 3 ) . "\n\n"
			. elrobv_b_paragraph( esc_html( $stap[1] ), array( 'textColor' => 'muted', 'fontSize' => 'small' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return "<!-- wp:group {\"anchor\":\"werkwijze\",\"align\":\"full\",\"className\":\"elro-werkwijze\",\"style\":{\"spacing\":{\"padding\":{\"top\":\"var:preset|spacing|60\",\"bottom\":\"var:preset|spacing|60\"}}},\"backgroundColor\":\"navy-900\",\"layout\":{\"type\":\"constrained\"}} -->\n"
		. "<div id=\"werkwijze\" class=\"wp-block-group alignfull elro-werkwijze has-navy-900-background-color has-background\" style=\"padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)\">"
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">"
		. elrobv_b_paragraph( 'Zo werken wij', array( 'textColor' => 'blue', 'fontSize' => 'small' ), 'elro-eyebrow' ) . "\n\n"
		. elrobv_b_heading( 'In vier stappen naar een <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color">droog huis</mark>', 2, 'elro-werkwijze__title' ) . "\n\n"
		. "<!-- wp:group {\"className\":\"elro-steps\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group elro-steps\">" . implode( "\n\n", $items ) . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->";
}

/**
 * Sectiekop boven de diensttegels op een dienstpagina.
 */
function elrobv_blok_tegels_kop( $kop = 'Bekijk ook onze andere diensten' ) {
	return "<!-- wp:group {\"align\":\"full\",\"className\":\"elro-tiles-kop\",\"style\":{\"spacing\":{\"padding\":{\"top\":\"var:preset|spacing|60\"}}},\"layout\":{\"type\":\"constrained\"}} -->\n"
		. "<div class=\"wp-block-group alignfull elro-tiles-kop\" style=\"padding-top:var(--wp--preset--spacing--60)\">"
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">"
		. elrobv_b_heading( esc_html( $kop ) )
		. "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->";
}

/**
 * Maakt de pagina "Diensten" en de zes dienstpagina's aan als ze nog niet
 * bestaan. Bestaande pagina's blijven ongemoeid.
 *
 * @return array slug => pagina-ID.
 */
function elrobv_maak_dienstpaginas() {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$tegels   = $registry->get_registered( 'elrobv/diensten-tegels' );
	$tegels   = $tegels ? trim( $tegels['content'] ) : '';
	$ids      = array();

	$ouder = get_page_by_path( 'diensten' );
	if ( ! $ouder ) {
		$content = implode(
			"\n\n",
			array(
				elrobv_blok_pagina_intro( 'Onze diensten', 'Oplossingen voor elk vochtprobleem', 'Van natte kelders tot schimmel en condens: wij pakken vochtproblemen bij de bron aan. Kies hieronder de dienst die bij uw situatie past.', 'schild', 'orange' ),
				elrobv_blok_tegels_kop( 'Waar kunnen we u mee helpen?' ),
				$tegels,
				elrobv_blok_werkwijze(),
			)
		);
		$ouder_id = wp_insert_post(
			array(
				'post_type'     => 'page',
				'post_title'    => 'Diensten',
				'post_name'     => 'diensten',
				'post_status'   => 'publish',
				'post_content'  => $content,
				'page_template' => 'volle-breedte',
			)
		);
	} else {
		$ouder_id = $ouder->ID;
	}
	$ids['diensten'] = (int) $ouder_id;

	$volgorde = 0;
	foreach ( elrobv_diensten() as $slug => $d ) {
		++$volgorde;
		$bestaand = get_page_by_path( 'diensten/' . $slug );
		if ( $bestaand ) {
			$ids[ $slug ] = $bestaand->ID;
			continue;
		}
		$content      = implode(
			"\n\n",
			array(
				elrobv_blok_pagina_intro( 'Diensten', $d['titel'], $d['lead'], $d['icoon'], $d['kleur'] ),
				elrobv_blok_dienst_inhoud( $d ),
				elrobv_blok_werkwijze(),
				elrobv_blok_tegels_kop(),
				$tegels,
			)
		);
		$ids[ $slug ] = (int) wp_insert_post(
			array(
				'post_type'     => 'page',
				'post_title'    => $d['titel'],
				'post_name'     => $slug,
				'post_parent'   => (int) $ouder_id,
				'post_status'   => 'publish',
				'menu_order'    => $volgorde,
				'post_content'  => $content,
				'page_template' => 'volle-breedte',
			)
		);
	}

	return $ids;
}
