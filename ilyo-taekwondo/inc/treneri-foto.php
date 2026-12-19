<?php
/**
 * Fotky trénerov pribalené v téme (jednotné pozadie).
 * Pri otvorení administrácie po aktualizácii sa nahrajú do Médií
 * a nastavia sa ako „Prezentačný obrázok“ príslušného trénera.
 * Zmenená fotka v novej verzii témy nahradí starú (ak tréner nemá vlastnú).
 * Fotku potom môžete kedykoľvek zmeniť priamo v profile trénera.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Súbor v assets/img/treneri => časť mena, podľa ktorej sa nájde tréner. */
function ilyo_treneri_fotky() {
	return array(
		'izarik'    => 'Pavel Ižarik',
		'elisabeth' => 'Elisabeth',
		'lucia'     => 'Lucia',
		'frgolec'   => 'Frgolec',
		'sajko'     => 'Sajko',
		'kopcik'    => 'Kopčík',
		'pernischova' => 'Pernischov',
		'spak'      => 'Špak',
		'lisko'     => 'Liško',
		'dizarik'   => 'Daniel Ižarik',
	);
}

/** ID fotiek trénerov (nemajú sa ukazovať v galérii na úvodnej stránke). */
function ilyo_treneri_foto_ids() {
	$tt = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids' ) );
	if ( ! $tt ) { return array(); }
	$ids = array_filter( array_map( 'get_post_thumbnail_id', $tt ) );
	$ids = array_merge( $ids, get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids', 'post_parent__in' => $tt ) ) );
	return array_values( array_unique( array_map( 'intval', $ids ) ) );
}

/** Je prílohou fotka, ktorú nahrala téma pre daný súbor? */
function ilyo_treneri_je_nasa( $att, $subor ) {
	if ( ! $att ) { return false; }
	$f = get_attached_file( $att );
	return $f && 0 === strpos( basename( $f ), 'trener-' . $subor );
}

/*
 * Jednorazovo (1.31.3): pridá trénera Jaroslava Liška, ak ešte nie je v zozname.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_trener_lisko' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	update_option( 'ilyo_trener_lisko', 1 );
	$tt = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any' ) );
	$max = 0;
	foreach ( $tt as $t ) {
		if ( false !== mb_stripos( $t->post_title, 'Liško' ) ) { return; }
		$max = max( $max, (int) $t->menu_order );
	}
	wp_insert_post( array(
		'post_type' => 'trener', 'post_status' => 'publish', 'post_title' => 'Jaroslav Liško', 'menu_order' => $max + 1,
		'meta_input' => array( 'ilyo_dan' => '5. Dan', 'ilyo_kvalifikacia' => '2. kv. stupeň Taekwondo WT', 'ilyo_hlavny' => '' ),
	) );
}, 5 );

/* Jednorazovo (1.31.4): Jaroslav Liško – 5. Dan, 2. kv. stupeň (ak sú polia prázdne). */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_trener_lisko_dan' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	foreach ( get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any' ) ) as $t ) {
		if ( false === mb_stripos( $t->post_title, 'Liško' ) ) { continue; }
		if ( '' === (string) get_post_meta( $t->ID, 'ilyo_dan', true ) ) { update_post_meta( $t->ID, 'ilyo_dan', '5. Dan' ); }
		if ( '' === (string) get_post_meta( $t->ID, 'ilyo_kvalifikacia', true ) ) { update_post_meta( $t->ID, 'ilyo_kvalifikacia', '2. kv. stupeň Taekwondo WT' ); }
		update_option( 'ilyo_trener_lisko_dan', 1 );
	}
}, 6 );

/* Jednorazovo (1.31.5): Jaroslav Liško v zozname hneď za Dávidom Sajkom. */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_trener_lisko_poradie' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	$tt = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any', 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	$lisko = null;
	foreach ( $tt as $i => $t ) {
		if ( false !== mb_stripos( $t->post_title, 'Liško' ) ) { $lisko = $t; unset( $tt[ $i ] ); break; }
	}
	if ( ! $lisko ) { return; }
	$nove = array();
	$ok   = false;
	foreach ( $tt as $t ) {
		$nove[] = $t;
		if ( false !== mb_stripos( $t->post_title, 'Sajko' ) ) { $nove[] = $lisko; $ok = true; }
	}
	if ( ! $ok ) { return; }
	foreach ( $nove as $i => $t ) {
		if ( (int) $t->menu_order !== $i + 1 ) { wp_update_post( array( 'ID' => $t->ID, 'menu_order' => $i + 1 ) ); }
	}
	update_option( 'ilyo_trener_lisko_poradie', 1 );
}, 7 );

/*
 * Jednorazovo (1.31.6): pridá trénera Daniela Ižarika (1. Dan, 1. kv. stupeň),
 * ak ešte nie je v zozname, a zaradí ho hneď za Elisabeth.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_trener_dizarik' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	update_option( 'ilyo_trener_dizarik', 1 );
	$tt = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any', 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	foreach ( $tt as $t ) {
		if ( false !== mb_stripos( $t->post_title, 'Daniel' ) && false !== mb_stripos( $t->post_title, 'Ižarik' ) ) { return; }
	}
	$id = wp_insert_post( array(
		'post_type' => 'trener', 'post_status' => 'publish', 'post_title' => 'Daniel Ižarik', 'menu_order' => count( $tt ) + 1,
		'meta_input' => array( 'ilyo_dan' => '1. Dan', 'ilyo_kvalifikacia' => '1. kv. stupeň Taekwondo WT', 'ilyo_hlavny' => '' ),
	) );
	if ( ! $id || is_wp_error( $id ) ) { return; }
	$nove = array();
	$ok   = false;
	foreach ( $tt as $t ) {
		$nove[] = $t->ID;
		if ( ! $ok && false !== mb_stripos( $t->post_title, 'Elisabeth' ) ) { $nove[] = $id; $ok = true; }
	}
	if ( ! $ok ) { return; }
	foreach ( $nove as $i => $pid ) {
		wp_update_post( array( 'ID' => $pid, 'menu_order' => $i + 1 ) );
	}
}, 5 );

/* Jednorazovo (1.31.10): meno hlavného trénera bez titulu „Ing.“. */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_trener_bez_ing' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	update_option( 'ilyo_trener_bez_ing', 1 );
	foreach ( get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any' ) ) as $t ) {
		if ( preg_match( '/^\s*Ing\.\s*(Pavel\s+Ižarik.*)$/u', $t->post_title, $m ) ) {
			wp_update_post( array( 'ID' => $t->ID, 'post_title' => $m[1] ) );
		}
	}
}, 5 );

/* Jednorazovo (1.31.14): Elisabeth má 2. Dan a v zozname si vymení miesto so Simonou. */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_trener_elisabeth_2dan' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	$eli = null;
	$sim = null;
	foreach ( get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any' ) ) as $t ) {
		if ( false !== mb_stripos( $t->post_title, 'Elisabeth' ) ) { $eli = $t; }
		if ( false !== mb_stripos( $t->post_title, 'Pernischov' ) ) { $sim = $t; }
	}
	if ( ! $eli ) { return; }
	update_post_meta( $eli->ID, 'ilyo_dan', '2. Dan' );
	if ( $sim && (int) $eli->menu_order > (int) $sim->menu_order ) {
		wp_update_post( array( 'ID' => $eli->ID, 'menu_order' => (int) $sim->menu_order ) );
		wp_update_post( array( 'ID' => $sim->ID, 'menu_order' => (int) $eli->menu_order ) );
	}
	update_option( 'ilyo_trener_elisabeth_2dan', 1 );
}, 8 );

/* Jednorazovo (1.31.15): poradie Frgolec, Elisabeth, Simona, Lucia (2. Dan pred 1. Danom). */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_treneri_poradie_2dan' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	$tt    = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any', 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	$chcem = array( 'Frgolec', 'Elisabeth', 'Pernischov', 'Lucia' );
	$najdi = array();
	$zvys  = array();
	$kam   = null;
	foreach ( $tt as $t ) {
		$k = false;
		foreach ( $chcem as $i => $m ) {
			if ( false !== mb_stripos( $t->post_title, $m ) ) { $k = $i; break; }
		}
		if ( false === $k ) { $zvys[] = $t->ID; continue; }
		if ( null === $kam ) { $kam = count( $zvys ); }
		$najdi[ $k ] = $t->ID;
	}
	if ( count( $najdi ) < 4 ) { return; }
	ksort( $najdi );
	array_splice( $zvys, $kam, 0, array_values( $najdi ) );
	foreach ( $zvys as $i => $id ) {
		wp_update_post( array( 'ID' => $id, 'menu_order' => $i + 1 ) );
	}
	update_option( 'ilyo_treneri_poradie_2dan', 1 );
}, 9 );

/*
 * Pri otvorení administrácie nastaví trénerom pribalené fotky.
 * Ak sa fotka v téme zmení (nová verzia), vymení ju – ale len vtedy,
 * keď tréner nemá vlastnú fotku nahratú ručne.
 */
add_action( 'admin_init', function () {
	if ( ! current_user_can( 'upload_files' ) ) { return; }
	$stav   = (array) get_option( 'ilyo_treneri_foto2', array() );
	$zoznam = ilyo_treneri_fotky();
	$zmena  = false;
	foreach ( $zoznam as $subor => $meno ) {
		$src = get_template_directory() . '/assets/img/treneri/' . $subor . '.jpg';
		if ( ! file_exists( $src ) ) { continue; }
		$md5 = md5_file( $src );
		if ( isset( $stav[ $subor ]['md5'] ) && $stav[ $subor ]['md5'] === $md5 ) { continue; }
		$zmena = true;
		break;
	}
	if ( ! $zmena ) { return; }
	$treneri = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any' ) );
	if ( ! $treneri ) { return; }
	require_once ABSPATH . 'wp-admin/includes/image.php';
	foreach ( $zoznam as $subor => $meno ) {
		$src = get_template_directory() . '/assets/img/treneri/' . $subor . '.jpg';
		if ( ! file_exists( $src ) ) { continue; }
		$md5 = md5_file( $src );
		if ( isset( $stav[ $subor ]['md5'] ) && $stav[ $subor ]['md5'] === $md5 ) { continue; }
		$trener = null;
		foreach ( $treneri as $t ) {
			if ( false !== mb_stripos( $t->post_title, $meno ) ) { $trener = $t; break; }
		}
		if ( ! $trener ) { continue; }
		$stav[ $subor ] = array( 'md5' => $md5, 'att' => isset( $stav[ $subor ]['att'] ) ? $stav[ $subor ]['att'] : 0 );
		update_option( 'ilyo_treneri_foto2', $stav );
		$teraz = (int) get_post_thumbnail_id( $trener );
		if ( $teraz && ! ilyo_treneri_je_nasa( $teraz, $subor ) ) { continue; } // vlastná fotka – nemeniť
		$up = wp_upload_bits( 'trener-' . $subor . '-' . substr( $md5, 0, 6 ) . '.jpg', null, file_get_contents( $src ) ); // phpcs:ignore
		if ( ! empty( $up['error'] ) ) { continue; }
		$att = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => 'Tréner – ' . $trener->post_title, 'post_status' => 'inherit' ), $up['file'], $trener->ID );
		if ( ! $att || is_wp_error( $att ) ) { continue; }
		wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $up['file'] ) );
		set_post_thumbnail( $trener->ID, $att );
		if ( $teraz ) { wp_delete_attachment( $teraz, true ); }
		$stav[ $subor ]['att'] = (int) $att;
		update_option( 'ilyo_treneri_foto2', $stav );
	}
} );

/*
 * Jednorazovo (1.27.1): zjednotí zápis kvalifikácie trénerov na
 * „X. kv. stupeň Taekwondo WT“. Text bez čísla (napr. licencia) nechá tak.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_treneri_stupne_wt' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	update_option( 'ilyo_treneri_stupne_wt', 1 );
	foreach ( get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids' ) ) as $id ) {
		$kv = (string) get_post_meta( $id, 'ilyo_kvalifikacia', true );
		if ( $kv && ! preg_match( '/Taekwondo WT/u', $kv ) ) {
			$nove = preg_replace( '/(\d+)\s*\.\s*kv\.?\s*stupe[ňn]/iu', '$1. kv. stupeň Taekwondo WT', $kv );
			if ( $nove !== $kv ) { update_post_meta( $id, 'ilyo_kvalifikacia', $nove ); }
		}
	}
} );

/* Jednorazovo (1.27.2): technický stupeň v tvare „X. Dan“. */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_treneri_dan_v2' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	update_option( 'ilyo_treneri_dan_v2', 1 );
	foreach ( get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids' ) ) as $id ) {
		$dan = (string) get_post_meta( $id, 'ilyo_dan', true );
		if ( preg_match( '/(\d+)\s*\.\s*dan/iu', $dan, $m ) ) {
			update_post_meta( $id, 'ilyo_dan', $m[1] . '. Dan' );
		}
	}
} );
