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
	$f['gal_url'] = array( 'Odkaz „Viac fotiek“', 'text', 'Napr. album na Facebooku alebo Google Fotky. Keď ostane prázdny a máte vyplnený Instagram (sekcia Sociálne siete), odkaz povedie na Instagram.' );
	return $f;
}

/** ID obrázkov, ktoré do galérie nepatria (plagáty akcií, fotky telocvične). */
function ilyo_gal_vylucene() {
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
	for ( $i = 1; $i <= 6; $i++ ) {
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
	$imgs = get_posts( array(
		'post_type'      => 'attachment',
		// Len fotky (JPEG, WebP, HEIC). PNG, SVG a GIF sú takmer vždy ikony, logá alebo grafika.
		'post_mime_type' => array( 'image/jpeg', 'image/webp', 'image/heic' ),
		'post_status'    => 'inherit',
		'numberposts'    => 40,
		'post__not_in'   => ilyo_gal_vylucene(),
	) );
	foreach ( $imgs as $im ) {
		$f = strtolower( basename( (string) get_attached_file( $im->ID ) ) );
		// Ilustračné obrázky a plagáty z grafiky nepatria medzi fotky z tréningov.
		if ( preg_match( '/plagat|ilustr|bez-textu|logo|podporovatel|kolaz|ikona|icon|favicon|cropped|banner|grafika|pozadie/', $f ) ) { continue; }
		// Malé obrázky nie sú fotky z tréningov.
		$m = wp_get_attachment_metadata( $im->ID );
		if ( is_array( $m ) && ! empty( $m['width'] ) && ( (int) $m['width'] < 800 || (int) $m['height'] < 500 ) ) { continue; }
		$out[] = array( 'id' => $im->ID, 'url' => '', 'cap' => trim( (string) $im->post_excerpt ) );
		if ( count( $out ) >= 5 ) { break; }
	}
	return $out;
}

/** Odkaz „Viac fotiek“. */
function ilyo_gal_more_url() {
	if ( ilyo_mod( 'gal_url' ) ) { return ilyo_mod( 'gal_url' ); }
	return (string) get_theme_mod( 'soc_ig', '' );
}
