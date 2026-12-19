<?php
/**
 * Fotky trénerov pribalené v téme (jednotné pozadie).
 * Pri prvom otvorení administrácie po aktualizácii sa nahrajú do Médií
 * a nastavia sa ako „Prezentačný obrázok“ príslušného trénera.
 * Fotku potom môžete kedykoľvek zmeniť priamo v profile trénera.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Súbor v assets/img/treneri => časť mena, podľa ktorej sa nájde tréner. */
function ilyo_treneri_fotky() {
	return array(
		'izarik'    => 'Ižarik',
		'elisabeth' => 'Elisabeth',
		'lucia'     => 'Lucia',
		'frgolec'   => 'Frgolec',
		'sajko'     => 'Sajko',
		'kopcik'    => 'Kopčík',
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

add_action( 'admin_init', function () {
	$hotove = (array) get_option( 'ilyo_treneri_foto', array() );
	if ( ! current_user_can( 'upload_files' ) ) { return; }
	$treneri = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'post_status' => 'any' ) );
	if ( ! $treneri ) { return; }
	require_once ABSPATH . 'wp-admin/includes/image.php';
	foreach ( ilyo_treneri_fotky() as $subor => $meno ) {
		if ( in_array( $subor, $hotove, true ) ) { continue; }
		$src = get_template_directory() . '/assets/img/treneri/' . $subor . '.jpg';
		if ( ! file_exists( $src ) ) { continue; }
		$trener = null;
		foreach ( $treneri as $t ) {
			if ( false !== mb_stripos( $t->post_title, $meno ) ) { $trener = $t; break; }
		}
		if ( ! $trener ) { continue; }
		$hotove[] = $subor;
		update_option( 'ilyo_treneri_foto', $hotove );
		$up = wp_upload_bits( 'trener-' . $subor . '.jpg', null, file_get_contents( $src ) ); // phpcs:ignore
		if ( ! empty( $up['error'] ) ) { continue; }
		$att = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => 'Tréner – ' . $trener->post_title, 'post_status' => 'inherit' ), $up['file'], $trener->ID );
		if ( ! $att || is_wp_error( $att ) ) { continue; }
		wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $up['file'] ) );
		set_post_thumbnail( $trener->ID, $att );
	}
} );
