<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Časy kategórie Juniori / seniori – zápas (podľa týždenného rozvrhu). */
const ILYO_ZAPAS_CASY = "Pondelok – individuálny tréning 17:30 – 18:30\nUtorok 18:35 – 19:35\nStreda 17:30 – 18:45\nŠtvrtok 18:35 – 19:35\nPiatok 17:40 – 19:00";

/**
 * Jednorazová úprava na existujúcom webe (1.17.0): piatkový zápas sa presúva
 * z Juniori a seniori do novej kategórie Juniori / seniori – zápas.
 */
add_action( 'init', function () {
	if ( get_option( 'ilyo_zapas_kat_done' ) ) { return; }
	$vsetky = get_posts( array( 'post_type' => 'skupina', 'numberposts' => -1, 'post_status' => 'any', 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	if ( ! $vsetky ) { return; } // Nový web: skupiny ešte vytvorí úvodné naplnenie.
	update_option( 'ilyo_zapas_kat_done', 1 );

	$jun    = null;
	foreach ( $vsetky as $p ) {
		$t = mb_strtolower( $p->post_title );
		if ( false !== mb_strpos( $t, 'zápas' ) ) { return; } // Kategória už existuje.
		if ( ! $jun && false !== mb_strpos( $t, 'junior' ) && 'publish' === $p->post_status ) { $jun = $p; }
	}

	$poradie = 0;
	if ( $jun ) {
		$casy = preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $jun->ID, 'ilyo_casy', true ) );
		$casy = array_filter( $casy, function ( $l ) { return ! preg_match( '/^\s*piatok\b.*zápas/iu', $l ); } );
		update_post_meta( $jun->ID, 'ilyo_casy', implode( "\n", $casy ) );
		$poradie = (int) $jun->menu_order + 1;
		// Uvoľní miesto hneď za Juniormi a seniormi.
		foreach ( $vsetky as $p ) {
			if ( (int) $p->menu_order >= $poradie ) { wp_update_post( array( 'ID' => $p->ID, 'menu_order' => (int) $p->menu_order + 1 ) ); }
		}
	}

	wp_insert_post( array(
		'post_type' => 'skupina', 'post_status' => 'publish', 'post_title' => 'Juniori / seniori – zápas', 'menu_order' => $poradie,
		'meta_input' => array( 'ilyo_vek' => '14+', 'ilyo_casy' => ILYO_ZAPAS_CASY, 'ilyo_popis' => 'Športový zápas (kyorugi) pre juniorov a seniorov.', 'ilyo_opasok' => '#e0121b', 'ilyo_styl' => '' ),
	) );
} );

/**
 * Pri prvej aktivácii témy vytvorí skupiny, trénerov a najbližší turnaj,
 * aby stránka hneď vyzerala ako náhľad. Nič sa nevytvorí, ak už existujú.
 */
add_action( 'after_switch_theme', function () {
	if ( get_option( 'ilyo_seeded' ) ) { return; }

	$skupiny = array(
		array( 'Prípravka 1', '4–6', "Utorok 16:35 – 17:25\nŠtvrtok 16:35 – 17:25", 'Hravý rozvoj pohybu a koordinácie.', '#f0f0f0', 'r' ),
		array( 'Prípravka 2', '7–8', "Pondelok 16:35 – 17:25\nStreda 16:35 – 17:25", 'Základné techniky taekwonda.', '#f5c518', '' ),
		array( 'Žiaci', '9–10', "Utorok 17:30 – 18:30\nŠtvrtok 17:30 – 18:30\nPiatok 16:35 – 17:35", 'Technika, sebaobrana, základy zápasu.', '#2e9e4f', '' ),
		array( 'Kadeti', '11–13', "Pondelok 15:30 – 16:30\nStreda 15:30 – 16:30\nPiatok 15:30 – 16:30", 'Poomsae, kyorugi, hosinsul.', '#1d4ed8', '' ),
		array( 'Juniori a seniori', '14+', "Pondelok 17:30 – 18:30\nUtorok 18:35 – 19:35\nStreda 17:30 – 18:30\nŠtvrtok 18:35 – 19:35", 'Zápas, poomsae, technika a sebaobrana.', '#e0121b', '' ),
		array( 'Juniori / seniori – zápas', '14+', ILYO_ZAPAS_CASY, 'Športový zápas (kyorugi) pre juniorov a seniorov.', '#e0121b', '' ),
		array( 'Fitness TKD', '18+', "Streda 18:45 – 19:45", 'Kondícia a sebaobrana.', '#15171c', '' ),
		array( 'Para taekwondo', 'Para', "Pondelok 13:30 – 14:20\nŠtvrtok 15:20 – 16:10", 'Pre športovcov s hendikepom.', '', 'b' ),
	);
	if ( ! get_posts( array( 'post_type' => 'skupina', 'numberposts' => 1, 'post_status' => 'any' ) ) ) {
		foreach ( $skupiny as $i => $s ) {
			wp_insert_post( array(
				'post_type' => 'skupina', 'post_status' => 'publish', 'post_title' => $s[0], 'menu_order' => $i + 1,
				'meta_input' => array( 'ilyo_vek' => $s[1], 'ilyo_casy' => $s[2], 'ilyo_popis' => $s[3], 'ilyo_opasok' => $s[4], 'ilyo_styl' => $s[5] ),
			) );
		}
	}

	$treneri = array(
		array( 'Ing. Pavel Ižarik', '7. Dan', 'Hlavný tréner · 3. kv. stupeň Taekwondo WT', '1' ),
		array( 'Dávid Sajko', '5. Dan', '2. kv. stupeň Taekwondo WT', '' ),
		array( 'Jaroslav Liško', '5. Dan', '2. kv. stupeň Taekwondo WT', '' ),
		array( 'Ján Kopčík', '4. Dan', '2. kv. stupeň Taekwondo WT', '' ),
		array( 'Miroslav Frgolec', '2. Dan', '2. kv. stupeň Taekwondo WT', '' ),
		array( 'Simona Emma Pernischová', '2. Dan', '1. kv. stupeň Taekwondo WT', '' ),
		array( 'Lucia Gečanová', '1. Dan', '1. kv. stupeň Taekwondo WT', '' ),
		array( 'Elisabeth Šuk', '1. Dan', '1. kv. stupeň Taekwondo WT', '' ),
		array( 'Daniel Ižarik', '1. Dan', '1. kv. stupeň Taekwondo WT', '' ),
		array( 'Aurel Špak', '1. Dan', 'Licencia coach SATKD', '' ),
	);
	if ( ! get_posts( array( 'post_type' => 'trener', 'numberposts' => 1, 'post_status' => 'any' ) ) ) {
		foreach ( $treneri as $i => $t ) {
			wp_insert_post( array(
				'post_type' => 'trener', 'post_status' => 'publish', 'post_title' => $t[0], 'menu_order' => $i + 1,
				'meta_input' => array( 'ilyo_dan' => $t[1], 'ilyo_kvalifikacia' => $t[2], 'ilyo_hlavny' => $t[3] ),
			) );
		}
	}

	if ( ! get_posts( array( 'post_type' => 'turnaj', 'numberposts' => 1, 'post_status' => 'any' ) ) ) {
		wp_insert_post( array(
			'post_type' => 'turnaj', 'post_status' => 'publish', 'post_title' => 'Jastreb OPEN 2026',
			'post_content' => 'Medzinárodný turnaj v chorvátskom Zaboku.',
			'meta_input' => array( 'ilyo_datum' => '2026-12-06', 'ilyo_cas' => '9:30 – 19:00', 'ilyo_miesto' => 'Zabok, Chorvátsko' ),
		) );
	}

	update_option( 'ilyo_seeded', 1 );
} );
