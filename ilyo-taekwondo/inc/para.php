<?php
/**
 * Stránka Para taekwondo: citát, text a fotka sa upravujú vo Vzhľad › Prispôsobiť › Para taekwondo,
 * ďalší obsah (text, fotky, videá) priamo v stránke Para taekwondo v administrácii.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ilyo_para_page_id() {
	$id = (int) get_option( 'ilyo_para_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_para_page_done' ) ) { return; }
	$p  = get_page_by_path( 'para-taekwondo' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Para taekwondo', 'post_name' => 'para-taekwondo', 'post_content' => '' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_para_page', (int) $id ); update_option( 'ilyo_para_page_done', 1 ); }
} );

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_para_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-para.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

function ilyo_para_url() {
	$id = ilyo_para_page_id();
	return $id ? get_permalink( $id ) : '';
}
