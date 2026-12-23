<?php
/**
 * Stránka O klube: história, úspechy, hlavný tréner a čo je taekwondo.
 *
 * Téma si stránku vytvorí sama a vloží do nej úvodný text. Text sa potom
 * upravuje bežne v Stránky › O klube. Riadky zoznamov v tvare „rok – text“
 * sa na webe zobrazia ako časová os (rok je hrubým písmom).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Riadky časovej osi hlavného trénera. */
function ilyo_oklube_trener_riadky() {
	return array(
			array( '1984 – 1991', 'člen karate klubu v Liptovskom Mikuláši' ),
			array( '1991', 'začiatok trénovania taekwonda' ),
			array( '1992', 'spoluzakladateľ taekwondo klubu v Liptovskom Mikuláši' ),
			array( '1993', '1. Dan taekwondo' ),
			array( '1993', 'založenie klubu a vstup do Športového klubu polície Košice' ),
			array( '1995', 'majster SR na 1. otvorených MSR v Bratislave', 'ok-hl' ),
			array( '1996', 'rozhodcovská kvalifikácia A, národný rozhodca' ),
			array( '1996 – 1997', 'predseda komisie rozhodcov SATKD' ),
			array( '1997', '3. kvalifikačný stupeň Taekwondo WT' ),
			array( '1999 – 2009', 'člen Výkonného výboru SATKD vo funkciách TMK a reprezentácie SR' ),
			array( '2000 – 2008', 'tréner reprezentácie SR v disciplíne kyorugi', 'ok-hl' ),
			array( '2005', 'TKD Training Program WT, Soul, Kórea' ),
			array( '2005', 'International Instructor, Suwon, Kórea' ),
			array( '2009', 'účastník World Youth Taekwondo Camp, Soul a Muju, Kórea' ),
			array( '2010', '5. Dan taekwondo WT' ),
			array( '2011', 'Taekwondo Hall of Fame member, Soul, Kórea' ),
			array( '2011', 'viceprezident a člen Rady ŠKP Košice' ),
			array( '2012 – 2024', 'prezident Slovenskej asociácie taekwondo WT', 'ok-hl' ),
			array( '2014', 'ETU Coach License' ),
			array( '2014 – 2022', 'člen Rady UNITOP SR' ),
			array( '2018', '6. Dan taekwondo WT' ),
			array( '2022', 'WT Level II Coach Para TKD' ),
			array( '2023', 'WTE Level II Coach TKD' ),
			array( '2023', 'World Para Taekwondo Coach Course' ),
			array( '2026', 'WT Kyorugi Coach Course' ),
			array( '2026', 'WT Poomsae Coach Course' ),
			array( '2026', '7. Dan taekwondo WT', 'ok-hl' ),
	);
}

/**
 * Jeden riadok časovej osi ako blok zoznamu. Trieda ok-top riadok zvýrazní
 * ako najväčší úspech klubu (so štítkom), ok-hl ako dôležitú udalosť.
 * V editore je trieda v Rozšírené › Ďalšie CSS triedy.
 */
function ilyo_oklube_li( $rok, $text, $trieda = '' ) {
	if ( $trieda ) {
		return '<!-- wp:list-item {"className":"' . $trieda . '"} --><li class="' . $trieda . '"><strong>' . $rok . '</strong> – ' . $text . '</li><!-- /wp:list-item -->';
	}
	return '<!-- wp:list-item --><li><strong>' . $rok . '</strong> – ' . $text . '</li><!-- /wp:list-item -->';
}

/** Úvodný obsah stránky (z podkladov klubu, december 2026). */
function ilyo_oklube_obsah() {
	$li = function ( $rows ) {
		$h = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
		foreach ( $rows as $r ) { $h .= ilyo_oklube_li( $r[0], $r[1], isset( $r[2] ) ? $r[2] : '' ); }
		return $h . "</ul>\n<!-- /wp:list -->\n\n";
	};
	$p = function ( $t ) { return "<!-- wp:paragraph -->\n<p>" . $t . "</p>\n<!-- /wp:paragraph -->\n\n"; };
	$h = function ( $t ) { return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $t . "</h2>\n<!-- /wp:heading -->\n\n"; };

	return $p( 'Oddiel ILYO Taekwondo je v súčasnosti najväčší klub Slovenskej asociácie taekwondo WT. Nejde nám však len o počet, ale aj o kvalitu. Tú podčiarkuje 10 titulov „Klub roka Slovenskej asociácie taekwondo“ a fakt, že klub pod vedením trénera Ing. Pavla Ižarika je už dlhé roky výrazným dodávateľom pretekárov do reprezentačných tímov.' )
		. $p( 'Klub oficiálne vznikol v roku 1993 vstupom do Športového klubu polície Košice. Spočiatku pracoval len s juniormi a seniormi, od roku 1996 aj s deťmi. Dnes má klub približne 300 cvičencov rozdelených do 8 kategórií podľa veku a technickej vyspelosti.' )
		. $p( 'Okrem tréningov a účasti na turnajoch klub organizuje sústredenia, školenia a letné tábory.' )
		. $h( 'Úspechy klubu' )
		. $li( array(
			array( '2026', 'Majstrovstvá SR: absolútny majster Slovenska (obhajoba titulu)', 'ok-hl' ),
			array( '2026', 'Majstrovstvá SR: 2. miesto v kyorugi tímov' ),
			array( '2026', 'Liga a Extraliga SATKD v kyorugi: 1. miesto' ),
			array( '2026', 'Liga SATKD v poomsae: 3. miesto' ),
			array( '2025', 'Majstrovstvá Európy juniorov, Aigle (Švajčiarsko): Richard Hanušovský bronzová medaila', 'ok-top' ),
			array( '2025', 'Majstrovstvá SR v kyorugi a poomsae: absolútny majster Slovenska' ),
			array( '2025', 'Liga SATKD v kyorugi: 1. miesto' ),
			array( '2015', 'Majstrovstvá SR: 3. miesto v celkovom hodnotení klubov' ),
			array( '2015', 'Univerzitné majstrovstvá Európy, Opatija: Dávid Sajko 2. miesto, Boris Lieskovský 3. miesto', 'ok-hl' ),
			array( '2015', 'Spanish Open, Castellón: Sára Sekelová 3. miesto' ),
			array( '2014', 'Majstrovstvá SR: 1. miesto v celkovom hodnotení klubov' ),
			array( '2014', 'Majstrovstvá Európy do 21 rokov: Gabriela Bohušová a Dávid Sajko 5. miesto', 'ok-hl' ),
			array( '2010', 'British A-Class Open, Manchester: Boris Lieskovský 1. miesto' ),
			array( '2009', 'Majstrovstvá Európy juniorov, Trelleborg: Boris Lieskovský postup do štvrťfinále (5. miesto)' ),
			array( '2009', 'A-Class turnaje, Boris Lieskovský: Dutch Open 1. miesto, Austrian Open 2. miesto, Belgian Open 3. miesto' ),
			array( '2003', 'Majstrovstvá Európy juniorov, Atény: Helena Kalafusová postup do štvrťfinále' ),
			array( '2000 – 2008', 'Klub roka Slovenskej asociácie taekwondo' ),
			array( '1999', 'Klub roka: 2. miesto' ),
		) )
		. $h( 'História klubu' )
		. $li( array(
			array( '1993', 'vstup do Športového klubu polície Košice, oficiálny vznik klubu' ),
			array( '1995', 'účasť na 1. otvorených Majstrovstvách SR v Bratislave' ),
			array( '1996', 'začiatok spolupráce s kórejským majstrom Chang Jae Hee, prví detskí cvičenci' ),
			array( '2000', 'organizácia 3. Slovak Open v Košiciach' ),
			array( '2002', 'vytvorenie Centra talentovanej mládeže' ),
			array( '2004 – 2025', 'letný tábor Ilyo Camp' ),
			array( '2005', 'tréningový pobyt na Kyung Hee University v Kórei' ),
			array( '2005, 2006', 'organizácia medzinárodného turnaja olympijských nádejí CEFTA' ),
			array( '2007 – 2026', 'organizácia medzinárodného turnaja Ilyo Cup' ),
			array( '2018', 'začiatok tréningov para taekwonda pre športovcov s hendikepom' ),
		) )
		. $h( 'Hlavný tréner' )
		. $p( 'Trénerom klubu je od jeho vzniku Ing. Pavel Ižarik, držiteľ 7. Danu taekwondo WT. Bojovým umeniam sa venuje od 11 rokov. Začínal s karate a približne po 10 rokoch prešiel na taekwondo. Už popri štúdiu sa venoval taekwondu ako tréner a v prvých rokoch aj ako pretekár. Na 1. otvorených Majstrovstvách SR v Bratislave v roku 1995 získali jeho zverenci tri medaily a on sám zvíťazil vo svojej kategórii. Významná bola jeho účasť na tréningovom programe na Kyung Hee University v Kórei. V rokoch 2000 až 2008 bol trénerom reprezentácie SR v disciplíne kyorugi. V rokoch 2012 až 2024 bol prezidentom Slovenskej asociácie taekwondo WT. Je držiteľom licencií Coach Para Poomsae WT a Level II Coach Kyorugi WT.' )
		. $li( ilyo_oklube_trener_riadky() )
		. $h( 'Čo je taekwondo' )
		. $p( '<strong>Tae</strong> znamená kop, <strong>kwon</strong> päsť a <strong>do</strong> cestu, metódu či filozofiu života. Taekwondo teda znamená „umenie kopu a úderu“, „umenie neozbrojeného boja“.' )
		. $p( 'Cvičenec sa učí techniky sebaobrany: údery, kopy, bloky, úskoky, úhyby a výskoky. Taekwondo je však viac ako fyzický dril. Na základe disciplíny buduje spôsob myslenia a vzor pre život. Rozvíja telo aj ducha a veľký dôraz kladie na morálny charakter cvičenca.' )
		. $p( 'Ako forma sebaobrany vzniklo spojením bojových štýlov, ktoré v Kórei existovali posledných 2000 rokov, a niektorých štýlov z okolitých krajín. Prevzalo prudké priamočiare pohyby a údery z karate a kruhové pohyby z kung-fu a spojilo ich s prirodzenými technikami kopov.' );
}

/** ID stránky O klube. */
function ilyo_oklube_page_id() {
	$id = (int) get_option( 'ilyo_oklube_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) { return $id; }
	return 0;
}

/** Adresa stránky O klube (inak začiatok úvodnej stránky). */
function ilyo_oklube_url() {
	$id = ilyo_oklube_page_id();
	return $id ? get_permalink( $id ) : home_url( '/#top' );
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_page_done' ) ) { return; }
	$p = get_page_by_path( 'o-klube' );
	if ( $p ) {
		$id = $p->ID;
		// Existujúcu stránku neprepisujeme, len prázdnu doplníme.
		if ( '' === trim( (string) $p->post_content ) ) { wp_update_post( array( 'ID' => $id, 'post_content' => ilyo_oklube_obsah() ) ); }
	} else {
		$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'O klube', 'post_name' => 'o-klube', 'post_content' => ilyo_oklube_obsah() ) );
	}
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_oklube_page', (int) $id ); update_option( 'ilyo_oklube_page_done', 1 ); }
} );

/* 1.29.1: doplnenie už vytvorenej stránky (tábor, Ilyo Cup, licencie trénera). Mení len pôvodné znenie. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v2_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( ! $id ) { return; }
	$c = (string) get_post_field( 'post_content', $id );
	$n = str_replace(
		array(
			'<strong>2004 – 2015</strong> – letný tábor Ilyo Camp',
			'<strong>2007 – 2022</strong> – organizácia medzinárodného turnaja Ilyo Cup',
			'V rokoch 2000 až 2008 bol trénerom reprezentácie SR.</p>',
		),
		array(
			'<strong>2004 – 2025</strong> – letný tábor Ilyo Camp',
			'<strong>2007 – 2026</strong> – organizácia medzinárodného turnaja Ilyo Cup',
			'V rokoch 2000 až 2008 bol trénerom reprezentácie SR. Je držiteľom licencií Coach Para Poomsae WT a Level II Coach Kyorugi WT.</p>',
		),
		$c
	);
	if ( $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
	update_option( 'ilyo_oklube_v2_done', 1 );
}, 20 );

/* 1.29.2: kurzy trénera (2023, 2026) do už vytvorenej stránky, za riadok 2009. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v3_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( ! $id ) { return; }
	$c   = (string) get_post_field( 'post_content', $id );
	$kot = 'účastník World Youth Taekwondo Camp, Soul a Muju, Kórea</li><!-- /wp:list-item -->';
	if ( false !== strpos( $c, $kot ) && false === strpos( $c, 'World Para Taekwondo Coach Course' ) ) {
		$li = function ( $r, $t ) { return '<!-- wp:list-item --><li><strong>' . $r . '</strong> – ' . $t . '</li><!-- /wp:list-item -->'; };
		$c  = str_replace( $kot, $kot . $li( '2023', 'World Para Taekwondo Coach Course' ) . $li( '2026', 'WT Kyorugi Coach Course' ) . $li( '2026', 'WT Poomsae Coach Course' ), $c );
		wp_update_post( array( 'ID' => $id, 'post_content' => $c ) );
	}
	update_option( 'ilyo_oklube_v3_done', 1 );
}, 21 );

/* 1.29.3: 5. dan (2010) a 7. dan (2026) do už vytvorenej stránky. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v4_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( ! $id ) { return; }
	$c  = (string) get_post_field( 'post_content', $id );
	$o  = $c;
	$li = function ( $r, $t ) { return '<!-- wp:list-item --><li><strong>' . $r . '</strong> – ' . $t . '</li><!-- /wp:list-item -->'; };
	$k1 = 'účastník World Youth Taekwondo Camp, Soul a Muju, Kórea</li><!-- /wp:list-item -->';
	$k2 = 'WT Poomsae Coach Course</li><!-- /wp:list-item -->';
	if ( false !== strpos( $c, $k1 ) && false === stripos( $c, '5. dan taekwondo WT' ) ) { $c = str_replace( $k1, $k1 . $li( '2010', '5. dan taekwondo WT' ), $c ); }
	if ( false !== strpos( $c, $k2 ) && false === stripos( $c, '7. dan taekwondo WT' ) ) { $c = str_replace( $k2, $k2 . $li( '2026', '7. dan taekwondo WT' ), $c ); }
	if ( $c !== $o ) { wp_update_post( array( 'ID' => $id, 'post_content' => $c ) ); }
	update_option( 'ilyo_oklube_v4_done', 1 );
}, 22 );

/* 1.29.4: 6. dan (2018) do už vytvorenej stránky, za riadok 5. dan. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v5_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( ! $id ) { return; }
	$c = (string) get_post_field( 'post_content', $id );
	$k = '5. dan taekwondo WT</li><!-- /wp:list-item -->';
	if ( false !== strpos( $c, $k ) && false === stripos( $c, '6. dan taekwondo WT' ) ) {
		wp_update_post( array( 'ID' => $id, 'post_content' => str_replace( $k, $k . '<!-- wp:list-item --><li><strong>2018</strong> – 6. dan taekwondo WT</li><!-- /wp:list-item -->', $c ) ) );
	}
	update_option( 'ilyo_oklube_v5_done', 1 );
}, 23 );

/* 1.29.5: „Dan“ s veľkým D a preštylizovaná veta o MSR 1995 (stránka O klube aj text na úvode). */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v6_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		$n = str_replace( 'získali jeho pretekári 3 medaily a sám vyhral.', 'získali jeho zverenci tri medaily a on sám zvíťazil vo svojej kategórii.', $c );
		$n = preg_replace( '/(\d)\. dan/u', '$1. Dan', $n );
		if ( $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
	}
	$h = get_theme_mod( 'hero_text' );
	if ( is_string( $h ) && preg_match( '/\d\. dan/u', $h ) ) { set_theme_mod( 'hero_text', preg_replace( '/(\d)\. dan/u', '$1. Dan', $h ) ); }
	update_option( 'ilyo_oklube_v6_done', 1 );
}, 24 );

/* 1.29.7: 3. kvalifikačný stupeň (1997) do už vytvorenej stránky, za riadok 1995. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v7_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( ! $id ) { return; }
	$c = (string) get_post_field( 'post_content', $id );
	$k = 'majster SR na 1. otvorených MSR v Bratislave</li><!-- /wp:list-item -->';
	if ( false !== strpos( $c, $k ) && false === strpos( $c, '3. kvalifikačný stupeň' ) ) {
		wp_update_post( array( 'ID' => $id, 'post_content' => str_replace( $k, $k . '<!-- wp:list-item --><li><strong>1997</strong> – 3. kvalifikačný stupeň Taekwondo WT</li><!-- /wp:list-item -->', $c ) ) );
	}
	update_option( 'ilyo_oklube_v7_done', 1 );
}, 25 );

/* 1.29.8: odstránený riadok 1998 – II. trénerská trieda z už vytvorenej stránky. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v8_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		$n = preg_replace( '#<!-- wp:list-item --><li><strong>1998</strong> – II\. trénerská trieda[^<]*</li><!-- /wp:list-item -->#u', '', $c );
		if ( is_string( $n ) && $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
	}
	update_option( 'ilyo_oklube_v8_done', 1 );
}, 26 );

/* 1.29.9: tréner reprezentácie SR v disciplíne kyorugi (už vytvorená stránka). */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v9_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		$n = str_replace(
			array( '– tréner reprezentácie SR</li>', 'bol trénerom reprezentácie SR.' ),
			array( '– tréner reprezentácie SR v disciplíne kyorugi</li>', 'bol trénerom reprezentácie SR v disciplíne kyorugi.' ),
			$c
		);
		if ( $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
	}
	update_option( 'ilyo_oklube_v9_done', 1 );
}, 27 );

/* 1.30.1: prezident SATKD 2012 – 2024 (už vytvorená stránka). */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v10_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		$n = $c;
		if ( false === stripos( $n, 'prezident' ) ) {
			$n = preg_replace( '#(<strong>2010</strong> – 5\. Dan taekwondo WT</li><!-- /wp:list-item -->)#u', '$1<!-- wp:list-item --><li><strong>2012 – 2024</strong> – prezident Slovenskej asociácie taekwondo WT</li><!-- /wp:list-item -->', $n, 1 );
			$n = str_replace( 'bol trénerom reprezentácie SR v disciplíne kyorugi.', 'bol trénerom reprezentácie SR v disciplíne kyorugi. V rokoch 2012 až 2024 bol prezidentom Slovenskej asociácie taekwondo WT.', $n );
		}
		if ( is_string( $n ) && $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
	}
	update_option( 'ilyo_oklube_v10_done', 1 );
}, 28 );

/* 1.30.4: úplný zoznam funkcií a kvalifikácií hlavného trénera (nahradí zoznam pod Hlavným trénerom). */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v11_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		$h = strpos( $c, 'Hlavný tréner</h2>' );
		$a = false !== $h ? strpos( $c, '<!-- wp:list -->', $h ) : false;
		$b = false !== $a ? strpos( $c, '<!-- /wp:list -->', $a ) : false;
		if ( false !== $b && false !== stripos( substr( $c, $a, $b - $a ), '7. Dan' ) ) {
			$l = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
			foreach ( ilyo_oklube_trener_riadky() as $r ) { $l .= '<!-- wp:list-item --><li><strong>' . $r[0] . '</strong> – ' . $r[1] . '</li><!-- /wp:list-item -->'; }
			$l .= "</ul>\n";
			wp_update_post( array( 'ID' => $id, 'post_content' => substr( $c, 0, $a ) . $l . substr( $c, $b ) ) );
		}
	}
	update_option( 'ilyo_oklube_v11_done', 1 );
}, 29 );

/* 1.33.1: bronz Richarda Hanušovského z ME juniorov 2025 (najväčší úspech klubu, zvýraznený) do už vytvorenej stránky. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v12_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		if ( false === strpos( $c, 'Hanušovský' ) ) {
			$r = ilyo_oklube_li( '2025', 'Majstrovstvá Európy juniorov, Aigle (Švajčiarsko): Richard Hanušovský bronzová medaila', 'ok-top' );
			// Pred prvý riadok roka 2025, inak pred prvý riadok roka 2015.
			$n = preg_replace( '#(<!-- wp:list-item -->\s*<li><strong>2025</strong>)#u', $r . '$1', $c, 1 );
			if ( is_string( $n ) && $n === $c ) { $n = preg_replace( '#(<!-- wp:list-item -->\s*<li><strong>2015</strong>)#u', $r . '$1', $c, 1 ); }
			if ( is_string( $n ) && $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
		}
	}
	update_option( 'ilyo_oklube_v12_done', 1 );
}, 30 );

/* 1.35.2: zvýraznenie dôležitých udalostí (ok-hl) v už vytvorenej stránke. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v13_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		$n = $c;
		$riadky = array(
			array( '2026', 'Majstrovstvá SR: absolútny majster Slovenska' ),
			array( '2015', 'Univerzitné majstrovstvá Európy' ),
			array( '1995', 'majster SR na 1. otvorených MSR' ),
			array( '2000 – 2008', 'tréner reprezentácie SR' ),
			array( '2026', '7. Dan taekwondo WT' ),
		);
		foreach ( $riadky as $r ) {
			$v = '#<!-- wp:list-item -->(\s*)<li><strong>(' . preg_quote( $r[0], '#' ) . ')</strong>(\s*–\s*' . preg_quote( $r[1], '#' ) . ')#u';
			$x = preg_replace( $v, '<!-- wp:list-item {"className":"ok-hl"} -->$1<li class="ok-hl"><strong>$2</strong>$3', $n, 1 );
			if ( is_string( $x ) ) { $n = $x; }
		}
		if ( $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
	}
	update_option( 'ilyo_oklube_v13_done', 1 );
}, 31 );

/* 1.35.3: ďalšie zvýraznené udalosti (ME do 21 rokov 2014, prezident SATKD). */
add_action( 'init', function () {
	if ( get_option( 'ilyo_oklube_v14_done' ) ) { return; }
	$id = ilyo_oklube_page_id();
	if ( $id ) {
		$c = (string) get_post_field( 'post_content', $id );
		$n = $c;
		$riadky = array(
			array( '2014', 'Majstrovstvá Európy do 21 rokov' ),
			array( '2012 – 2024', 'prezident Slovenskej asociácie' ),
		);
		foreach ( $riadky as $r ) {
			$v = '#<!-- wp:list-item -->(\s*)<li><strong>(' . preg_quote( $r[0], '#' ) . ')</strong>(\s*–\s*' . preg_quote( $r[1], '#' ) . ')#u';
			$x = preg_replace( $v, '<!-- wp:list-item {"className":"ok-hl"} -->$1<li class="ok-hl"><strong>$2</strong>$3', $n, 1 );
			if ( is_string( $x ) ) { $n = $x; }
		}
		if ( $n !== $c ) { wp_update_post( array( 'ID' => $id, 'post_content' => $n ) ); }
	}
	update_option( 'ilyo_oklube_v14_done', 1 );
}, 32 );

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_oklube_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-o-klube.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

/* 1.31.7: 10 trénerov a 4 asistenti (čísla na stránke O klube a na úvode). */
add_action( 'init', function () {
	if ( get_option( 'ilyo_stat_treneri_10' ) ) { return; }
	if ( in_array( (string) get_theme_mod( 'stat3_n', '' ), array( '8', '9' ), true ) ) { set_theme_mod( 'stat3_n', '10' ); }
	update_option( 'ilyo_stat_treneri_10', 1 );
}, 27 );

/* 1.31.8: text na úvode – hlavný tréner, 9 ďalších trénerov a 4 asistenti. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_hero_9_trenerov' ) ) { return; }
	$t = (string) get_theme_mod( 'hero_text', '' );
	if ( $t ) {
		$n = preg_replace( '/vedie\s+\d+\s+kvalifikovaných\s+trénerov/u', 'vedie 9 kvalifikovaných trénerov', $t );
		if ( is_string( $n ) && $n !== $t ) { set_theme_mod( 'hero_text', $n ); }
	}
	if ( in_array( (string) get_theme_mod( 'stat3_n', '' ), array( '7', '8', '9' ), true ) ) { set_theme_mod( 'stat3_n', '10' ); }
	update_option( 'ilyo_hero_9_trenerov', 1 );
}, 28 );
