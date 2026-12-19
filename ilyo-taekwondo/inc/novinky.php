<?php
/**
 * Stránka Novinky (zoznam všetkých článkov) a drobnosti okolo noviniek.
 *
 * Úvodná stránka webu je šablóna front-page.php, preto WordPress nemá kde
 * ukázať zoznam všetkých článkov a odkaz „Všetky novinky“ viedol späť na úvod.
 * Téma si preto sama vytvorí stránku /novinky/ so zoznamom článkov.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** ID stránky Novinky (vytvorí sa sama). */
function ilyo_nov_page_id() {
	$id = (int) get_option( 'ilyo_nov_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_nov_page_done' ) ) { return; }
	$p  = get_page_by_path( 'novinky' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Novinky', 'post_name' => 'novinky', 'post_content' => '' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_nov_page', (int) $id ); update_option( 'ilyo_nov_page_done', 1 ); }
} );

/** Adresa zoznamu všetkých noviniek. */
function ilyo_novinky_url() {
	if ( ilyo_mod( 'url_novinky' ) ) { return ilyo_mod( 'url_novinky' ); }
	if ( get_option( 'page_for_posts' ) ) { return get_permalink( get_option( 'page_for_posts' ) ); }
	$id = ilyo_nov_page_id();
	return $id ? get_permalink( $id ) : home_url( '/' );
}

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_nov_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-novinky.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

/**
 * Kategória, ktorá sa má ukázať na karte novinky. Predvolená kategória
 * („Nezaradené“) sa nezobrazuje, nič čitateľovi nehovorí.
 */
function ilyo_post_cat_name() {
	$def = (int) get_option( 'default_category' );
	foreach ( get_the_category() as $c ) {
		if ( (int) $c->term_id !== $def && ! in_array( $c->slug, array( 'nezaradene', 'uncategorized' ), true ) ) { return $c->name; }
	}
	return '';
}

/** Je zverejnený aspoň jeden oznam? (Inak odkaz na prázdnu stránku Oznamy nemá zmysel.) */
function ilyo_ma_oznamy() {
	$n = wp_count_posts( 'oznam' );
	return $n && ! empty( $n->publish );
}
