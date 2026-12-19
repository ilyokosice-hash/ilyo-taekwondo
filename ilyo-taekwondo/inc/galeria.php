<?php
/**
 * Galéria na úvodnej stránke.
 *
 * Fotky sa vyberajú vo Vzhľad › Prispôsobiť › ILYO – obsah stránky › Galéria.
 * Kým nie je vybraná žiadna, zobrazia sa posledné nahraté fotky, ale bez
 * log podporovateľov, fotiek trénerov, fotiek telocvične a plagátov k akciám.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Polia galérie v Prispôsobiť. */
function ilyo_gal_fields() {
	$f = array();
	for ( $i = 1; $i <= 5; $i++ ) {
		$f[ "gal{$i}_img" ] = array( "Fotka {$i}", 'image', 1 === $i ? 'Vyberte 5 fotiek z tréningov alebo súťaží. Prvá je najväčšia. Keď nevyberiete žiadnu, ukážu sa posledné nahraté fotky (okrem plagátov k akciám, log a fotiek trénerov).' : '' );
		$f[ "gal{$i}_t" ]   = array( "Fotka {$i} – popis", 'text', 1 === $i ? 'Krátky popis, napr. „Majstrovstvá SR 2026“. Môže ostať prázdny.' : '' );
	}
	$f['gal_url'] = array( 'Odkaz „Viac fotiek“', 'text', 'Napr. album na Facebooku alebo Google Fotky. Keď ostane prázdny, odkaz povedie na stránku Galéria na webe so všetkými fotkami.' );
	return $f;
}

/** ID obrázkov, ktoré do galérie nepatria (plagáty akcií, fotky telocvične). */
function ilyo_gal_vylucene( $s_telocvicnou = false ) {
	$ids = array( (int) get_option( 'site_icon' ), (int) get_theme_mod( 'custom_logo' ) );
	$ids = array_merge( $ids,
		function_exists( 'ilyo_podpor_logo_ids' ) ? ilyo_podpor_logo_ids() : array(),
		function_exists( 'ilyo_treneri_foto_ids' ) ? ilyo_treneri_foto_ids() : array()
	);
	$akcie = get_posts( array( 'post_type' => 'turnaj', 'numberposts' => -1, 'fields' => 'ids', 'post_status' => 'any' ) );
	foreach ( $akcie as $a ) {
		$t = get_post_thumbnail_id( $a );
		if ( $t ) { $ids[] = (int) $t; }
		$ids = array_merge( $ids, get_posts( array( 'post_type' => 'attachment', 'post_parent' => $a, 'numberposts' => -1, 'fields' => 'ids' ) ) );
	}
	for ( $i = 1; $i <= 6 && ! $s_telocvicnou; $i++ ) {
		$u = ilyo_mod( "kt{$i}_img" );
		if ( $u ) { $ids[] = (int) attachment_url_to_postid( $u ); }
	}
	return array_values( array_filter( array_unique( array_map( 'intval', $ids ) ) ) );
}

/**
 * Fotky galérie.
 *
 * @return array [ [ 'id' => int, 'url' => string, 'cap' => string ], … ]
 */
function ilyo_gal_photos() {
	$out = array();
	for ( $i = 1; $i <= 5; $i++ ) {
		$u = ilyo_mod( "gal{$i}_img" );
		if ( ! $u ) { continue; }
		$out[] = array( 'id' => (int) attachment_url_to_postid( $u ), 'url' => $u, 'cap' => trim( (string) ilyo_mod( "gal{$i}_t" ) ) );
	}
	if ( $out ) { return $out; }
	foreach ( ilyo_gal_fotky_ids( 5 ) as $id ) {
		$out[] = array( 'id' => $id, 'url' => '', 'cap' => trim( (string) get_post_field( 'post_excerpt', $id ) ) );
	}
	return $out;
}

/** Je obrázok fotka (nie ikona, logo, plagát či ilustrácia)? */
function ilyo_gal_je_fotka( $id ) {
	$f = strtolower( basename( (string) get_attached_file( $id ) ) );
	if ( preg_match( '/plagat|ilustr|bez-textu|logo|podporovatel|kolaz|ikona|icon|favicon|cropped|banner|grafika|pozadie/', $f ) ) { return false; }
	$m = wp_get_attachment_metadata( $id );
	// Malé obrázky nie sú fotky z tréningov.
	if ( is_array( $m ) && ! empty( $m['width'] ) && ( (int) $m['width'] < 800 || (int) $m['height'] < 500 ) ) { return false; }
	return true;
}

/**
 * ID fotiek z Médií, od najnovšej (bez ikon, log, plagátov, fotiek trénerov).
 *
 * @param int  $max         Najviac fotiek (0 = všetky).
 * @param bool $s_telocvicnou Zahrnúť aj fotky telocvične.
 */
function ilyo_gal_fotky_ids( $max = 0, $s_telocvicnou = false ) {
	$vyl = ilyo_gal_vylucene( $s_telocvicnou );
	$ids = get_posts( array(
		'post_type'      => 'attachment',
		// Len fotky (JPEG, WebP, HEIC). PNG, SVG a GIF sú takmer vždy ikony, logá alebo grafika.
		'post_mime_type' => array( 'image/jpeg', 'image/webp', 'image/heic' ),
		'post_status'    => 'inherit',
		'numberposts'    => -1,
		'fields'         => 'ids',
		'post__not_in'   => $vyl,
	) );
	$out = array();
	foreach ( $ids as $id ) {
		if ( ! ilyo_gal_je_fotka( $id ) ) { continue; }
		$out[] = (int) $id;
		if ( $max && count( $out ) >= $max ) { break; }
	}
	return $out;
}

/* ---- Stránka Galéria (/galeria/) so všetkými fotkami ---- */

function ilyo_gal_page_id() {
	$id = (int) get_option( 'ilyo_gal_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_gal_page_done' ) ) { return; }
	$p  = get_page_by_path( 'galeria' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Galéria', 'post_name' => 'galeria', 'post_content' => '' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_gal_page', (int) $id ); update_option( 'ilyo_gal_page_done', 1 ); }
} );

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_gal_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-galeria.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

/** Odkaz „Viac fotiek“: vlastný odkaz z Prispôsobiť, inak stránka Galéria na webe. */
function ilyo_gal_more_url() {
	if ( ilyo_mod( 'gal_url' ) ) { return ilyo_mod( 'gal_url' ); }
	$id = ilyo_gal_page_id();
	return $id ? get_permalink( $id ) : '';
}
