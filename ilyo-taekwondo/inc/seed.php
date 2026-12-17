<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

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
		array( 'Juniori a seniori', '14+', "Pondelok 17:30 – 18:30\nUtorok 18:35 – 19:35\nStreda 17:30 – 18:30\nŠtvrtok 18:35 – 19:35\nPiatok – zápas 17:40 – 19:00", 'Zápas, poomsae, technika a sebaobrana.', '#e0121b', '' ),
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
		array( 'Ing. Pavel Ižarik', '7. dan WT', 'Hlavný tréner · 3. kv. stupeň', '1' ),
		array( 'Dávid Sajko', '5. dan', '2. kv. stupeň', '' ),
		array( 'Ján Kopčík', '4. dan', '2. kv. stupeň', '' ),
		array( 'Miroslav Frgolec', '2. dan', '2. kv. stupeň', '' ),
		array( 'Simona Emma Pernischová', '2. dan', '1. kv. stupeň', '' ),
		array( 'Lucia Gečanová', '1. dan', '1. kv. stupeň', '' ),
		array( 'Elisabeth Šuk', '1. dan', '1. kv. stupeň', '' ),
		array( 'Aurel Špak', '1. dan', 'Licencia coach SATKD', '' ),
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
