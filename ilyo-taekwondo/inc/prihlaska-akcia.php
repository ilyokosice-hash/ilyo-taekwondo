<?php
/**
 * Prihláška na akciu (turnaj, seminár, tábor…).
 *
 * - Stránka „Prihláška na akciu“ (/prihlaska-na-akciu/) sa vytvorí sama, formulár je v page-prihlaska-akcia.php.
 * - Akcie sa berú z kalendára z evidencie (menu Z evidencie) aj z menu Kalendár; ponúkajú sa len nadchádzajúce,
 *   a to len v tomto a budúcom kalendárnom mesiaci (ilyo_pa_hranica). Neskoršie akcie ukazujú „Prihlasovanie od …“.
 * - Prihlášky sa ukladajú v administrácii (Prihlášky › Na akcie) a prídu e-mailom na adresu z Prihlášky nových členov.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ilyo_pa_page_id() {
	$id = (int) get_option( 'ilyo_pa_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_pa_page_done' ) ) { return; }
	$p  = get_page_by_path( 'prihlaska-na-akciu' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Prihláška na akciu', 'post_name' => 'prihlaska-na-akciu', 'post_content' => '' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_pa_page', (int) $id ); update_option( 'ilyo_pa_page_done', 1 ); }
} );

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_pa_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-prihlaska-akcia.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

add_action( 'wp_enqueue_scripts', function () {
	$id = ilyo_pa_page_id();
	if ( ! $id || ! is_page( $id ) ) { return; }
	wp_enqueue_style( 'ilyo-prihlaska', ILYO_URI . '/assets/css/prihlaska.css', array( 'ilyo-main' ), ILYO_VER );
} );

add_action( 'template_redirect', function () {
	$id = ilyo_pa_page_id();
	if ( $id && is_page( $id ) ) { nocache_headers(); if ( ! defined( 'DONOTCACHEPAGE' ) ) { define( 'DONOTCACHEPAGE', true ); } }
}, 1 );

/**
 * Posledný deň, na ktorý sa dá začínajúca akcia prihlásiť: koniec nasledujúceho kalendárneho mesiaca.
 * Prihlasovanie je otvorené len na akcie v tomto a budúcom mesiaci (21. 12. 2026 teda do 31. 1. 2027),
 * hranica sa posúva sama 1. dňa v mesiaci.
 */
function ilyo_pa_hranica() {
	$dt = new DateTime( 'first day of next month', wp_timezone() );
	return $dt->format( 'Y-m-t' );
}

/** Dá sa na akciu so začiatkom $d už prihlásiť (podľa mesiaca)? */
function ilyo_pa_otvorena( $d ) {
	return $d && (string) $d <= ilyo_pa_hranica();
}

/** Odkedy sa dá na akciu so začiatkom $d prihlásiť: 1. deň mesiaca pred mesiacom akcie (Y-m-d). */
function ilyo_pa_otvori_sa( $d ) {
	$dt = DateTime::createFromFormat( '!Y-m-d', substr( (string) $d, 0, 7 ) . '-01', wp_timezone() );
	return $dt ? $dt->modify( '-1 month' )->format( 'Y-m-d' ) : '';
}

/** Krátka informácia pre akciu, na ktorú sa ešte nedá prihlásiť, napr. „Prihlasovanie od 1. 2. 2027“. */
function ilyo_pa_info_od( $d ) {
	$od = ilyo_pa_otvori_sa( $d );
	return $od ? 'Prihlasovanie od ' . ilyo_date( $od ) : '';
}

/**
 * Nadchádzajúce akcie (zatiaľ neskončené) v tomto a budúcom mesiaci, zoradené podľa dátumu.
 *
 * @return array Zoznam [ 'k' => kľúč, 'n' => názov, 'd' => Y-m-d, 'd2' => Y-m-d, 'm' => miesto, 'uz' => uzávierka ].
 */
function ilyo_pa_akcie() {
	$dnes = current_time( 'Y-m-d' );
	$out  = array();
	$kal  = function_exists( 'ilyo_kal_data' ) ? ilyo_kal_data() : null;
	if ( $kal ) {
		foreach ( $kal['akcie'] as $e ) {
			$d2 = $e['d2'] ? $e['d2'] : $e['d'];
			if ( $d2 < $dnes || '' === $e['n'] ) { continue; }
			$out[ $e['d'] . '|' . $e['n'] ] = array( 'n' => $e['n'], 'd' => $e['d'], 'd2' => $d2, 'm' => $e['m'], 'uz' => '' );
		}
	}
	foreach ( get_posts( array( 'post_type' => 'turnaj', 'numberposts' => 100, 'meta_key' => 'ilyo_datum', 'meta_value' => $dnes, 'meta_compare' => '>=', 'orderby' => 'meta_value', 'order' => 'ASC' ) ) as $t ) {
		$d = ilyo_meta( 'datum', $t->ID );
		if ( ! $d ) { continue; }
		$k = $d . '|' . get_the_title( $t );
		$uz = (string) ilyo_meta( 'uzavierka', $t->ID );
		if ( $uz && $uz < $dnes ) { unset( $out[ $k ] ); continue; }
		$out[ $k ] = array( 'n' => get_the_title( $t ), 'd' => $d, 'd2' => ilyo_meta( 'datum_do', $t->ID ) ? ilyo_meta( 'datum_do', $t->ID ) : $d, 'm' => (string) ilyo_meta( 'miesto', $t->ID ), 'uz' => $uz );
	}
	$hr = ilyo_pa_hranica();
	foreach ( $out as $k => $v ) { if ( $v['d'] > $hr ) { unset( $out[ $k ] ); } }
	ksort( $out );
	foreach ( $out as $k => $v ) { $out[ $k ]['k'] = $k; }
	return array_values( $out );
}

/** Popis akcie do zoznamu, napr. „Jastreb OPEN 2026 · 6. 12. 2026 · Zabok“. */
function ilyo_pa_label( $a ) {
	$t = ilyo_date( $a['d'] ) . ( $a['d2'] && $a['d2'] !== $a['d'] ? ' – ' . ilyo_date( $a['d2'] ) : '' );
	return $a['n'] . ' · ' . $t . ( $a['m'] ? ' · ' . $a['m'] : '' );
}

/** Odkaz na prihlášku s predvybranou akciou (názov + dátum začiatku). */
function ilyo_pa_url( $nazov = '', $datum = '' ) {
	$id = ilyo_pa_page_id();
	if ( ! $id ) { return ''; }
	$url = get_permalink( $id );
	if ( $nazov && $datum ) { $url = add_query_arg( array( 'akcia' => rawurlencode( $nazov ), 'd' => $datum ), $url ); }
	return $url . '#formular';
}

/* ---------- Uloženie v administrácii (Prihlášky › Na akcie) ---------- */

add_action( 'init', function () {
	register_post_type( 'prihlaska_akcia', array(
		'labels'          => array(
			'name'          => 'Prihlášky na akcie',
			'singular_name' => 'Prihláška na akciu',
			'menu_name'     => 'Na akcie',
			'all_items'     => 'Na akcie',
			'edit_item'     => 'Prihláška na akciu',
			'search_items'  => 'Hľadať',
			'not_found'     => 'Zatiaľ žiadne prihlášky na akcie',
			'not_found_in_trash' => 'V koši nič nie je',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'edit.php?post_type=prihlaska',
		'show_in_rest'    => false,
		'supports'        => array( 'title' ),
		'capability_type' => 'page',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

function ilyo_pa_labels() {
	return array(
		'akcia'       => 'Akcia',
		'akcia_datum' => 'Dátum akcie',
		'meno'        => 'Meno a priezvisko športovca',
		'email'       => 'E-mail',
		'telefon'     => 'Telefón',
		'suhlas'      => 'Súhlas so spracovaním osobných údajov',
	);
}

add_filter( 'manage_prihlaska_akcia_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Športovec', 'ilyo_akcia' => 'Akcia', 'ilyo_kontakt' => 'Kontakt', 'date' => 'Prijatá' );
} );
add_action( 'manage_prihlaska_akcia_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_akcia' === $col ) {
		echo '<b>' . esc_html( ilyo_meta( 'akcia', $id ) ) . '</b><br>' . esc_html( ilyo_date( ilyo_meta( 'akcia_datum', $id ) ) );
		if ( ilyo_meta( 'spam', $id ) ) { echo '<br><small style="color:#b32d2e">skontrolovať – možný spam</small>'; }
	}
	if ( 'ilyo_kontakt' === $col ) {
		$e = ilyo_meta( 'email', $id ); $t = ilyo_meta( 'telefon', $id );
		if ( $e ) { echo '<a href="' . esc_attr( 'mailto:' . $e ) . '">' . esc_html( $e ) . '</a><br>'; }
		if ( $t ) { echo '<a href="' . esc_attr( 'tel:' . preg_replace( '/[^\d+]/', '', $t ) ) . '">' . esc_html( $t ) . '</a>'; }
	}
}, 10, 2 );

/* Filter podľa akcie a export. */
add_action( 'restrict_manage_posts', function ( $pt ) {
	if ( 'prihlaska_akcia' !== $pt ) { return; }
	global $wpdb;
	$akcie = $wpdb->get_col( "SELECT DISTINCT meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = 'ilyo_akcia' AND p.post_type = 'prihlaska_akcia' AND p.post_status = 'publish' ORDER BY meta_value" ); // phpcs:ignore
	$sel   = isset( $_GET['ilyo_akcia'] ) ? sanitize_text_field( wp_unslash( $_GET['ilyo_akcia'] ) ) : ''; // phpcs:ignore
	echo '<select name="ilyo_akcia"><option value="">Všetky akcie</option>';
	foreach ( $akcie as $a ) { echo '<option value="' . esc_attr( $a ) . '"' . selected( $sel, $a, false ) . '>' . esc_html( $a ) . '</option>'; }
	echo '</select>';
	echo '<a class="button" style="margin-left:6px" href="' . esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'ilyo_pa_csv', 'ilyo_akcia' => rawurlencode( $sel ) ), admin_url( 'admin-post.php' ) ), 'ilyo_pa_csv' ) ) . '">Stiahnuť ' . ( $sel ? 'túto akciu' : 'všetky' ) . ' (Excel / CSV)</a>';
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || 'prihlaska_akcia' !== $q->get( 'post_type' ) || empty( $_GET['ilyo_akcia'] ) ) { return; } // phpcs:ignore
	$q->set( 'meta_key', 'ilyo_akcia' );
	$q->set( 'meta_value', sanitize_text_field( wp_unslash( $_GET['ilyo_akcia'] ) ) ); // phpcs:ignore
} );
add_action( 'admin_post_ilyo_pa_csv', function () {
	if ( ! current_user_can( 'edit_pages' ) ) { wp_die( 'Nemáte oprávnenie.' ); }
	check_admin_referer( 'ilyo_pa_csv' );
	$sel  = isset( $_GET['ilyo_akcia'] ) ? sanitize_text_field( rawurldecode( wp_unslash( $_GET['ilyo_akcia'] ) ) ) : ''; // phpcs:ignore
	$args = array( 'post_type' => 'prihlaska_akcia', 'numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'ASC' );
	if ( $sel ) { $args['meta_key'] = 'ilyo_akcia'; $args['meta_value'] = $sel; }
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=prihlasky-na-akcie-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );
	$labels = ilyo_pa_labels();
	fputcsv( $out, array_merge( array( 'Prijatá' ), array_values( $labels ) ), ';' );
	foreach ( get_posts( $args ) as $p ) {
		$row = array( get_the_date( 'j. n. Y H:i', $p ) );
		foreach ( array_keys( $labels ) as $k ) {
			$v = (string) ilyo_meta( $k, $p->ID );
			if ( 'akcia_datum' === $k ) { $v = ilyo_date( $v ); }
			if ( preg_match( '/^[=+\-@]/', $v ) ) { $v = "'" . $v; }
			$row[] = $v;
		}
		fputcsv( $out, $row, ';' );
	}
	fclose( $out );
	exit;
} );

add_action( 'add_meta_boxes_prihlaska_akcia', function () {
	remove_meta_box( 'submitdiv', 'prihlaska_akcia', 'side' );
	add_meta_box( 'ilyo_pa_detail', 'Údaje z prihlášky', function ( $post ) {
		echo '<table class="widefat striped" style="border:0"><tbody>';
		foreach ( ilyo_pa_labels() + array( 'mail' => 'E-maily' ) as $k => $label ) {
			$v = ilyo_meta( $k, $post->ID );
			if ( 'akcia_datum' === $k ) { $v = ilyo_date( $v ); }
			echo '<tr><th style="width:240px">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( '' === (string) $v ? '—' : $v ) ) . '</td></tr>';
		}
		echo '<tr><th>Prijatá</th><td>' . esc_html( get_the_date( 'j. n. Y H:i', $post ) ) . '</td></tr></tbody></table>';
		echo '<p><a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=prihlaska_akcia' ) ) . '">← Späť</a> <a class="button-link-delete" style="margin-left:12px" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">Presunúť do koša</a></p>';
	}, 'prihlaska_akcia', 'normal', 'high' );
} );

/* ---------- Spracovanie formulára ---------- */

$GLOBALS['ilyo_pa_state'] = array( 'errors' => array(), 'data' => array() );

add_action( 'template_redirect', function () {
	$id = ilyo_pa_page_id();
	if ( ! $id || ! is_page( $id ) || 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['ilyo_pa'] ) ) { return; } // phpcs:ignore

	$in = function ( $k ) { return isset( $_POST[ $k ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) ) : ''; }; // phpcs:ignore
	$d  = array( 'akcia_k' => $in( 'akcia' ), 'meno' => $in( 'meno' ), 'email' => sanitize_email( $in( 'email' ) ), 'telefon' => $in( 'telefon' ), 'suhlas' => ! empty( $_POST['suhlas'] ) ); // phpcs:ignore
	$e  = array();

	$tok  = $in( 'ilyo_t' );
	$t    = (int) strtok( $tok, '.' );
	if ( ! $t || ilyo_prih_token( $t ) !== $tok ) {
		wp_safe_redirect( add_query_arg( 'odoslane', 1, get_permalink( $id ) ) . '#formular', 303 );
		exit;
	}
	$spam = '' !== $in( 'ilyo_hp' ) || time() - $t < 3;
	if ( time() - $t > DAY_IN_SECONDS ) { $e['_'] = 'Formulár bol otvorený príliš dlho. Skontrolujte údaje a odošlite ho, prosím, znova.'; }

	$akcia = null;
	foreach ( ilyo_pa_akcie() as $a ) { if ( $a['k'] === $d['akcia_k'] ) { $akcia = $a; } }
	if ( ! $akcia ) { $e['akcia'] = 'Na túto akciu sa už nedá prihlásiť.'; }
	if ( mb_strlen( $d['meno'] ) < 3 || ! preg_match( '/\S+\s+\S+/u', $d['meno'] ) ) { $e['meno'] = 'Napíšte meno aj priezvisko športovca.'; }
	if ( ! is_email( $d['email'] ) ) { $e['email'] = 'Zadajte e-mail v správnom tvare.'; }
	$cislic = strlen( preg_replace( '/\D/', '', $d['telefon'] ) );
	if ( $cislic < 9 || $cislic > 15 || ! preg_match( '/^[\d\s+()\/.-]+$/', $d['telefon'] ) ) { $e['telefon'] = 'Zadajte telefónne číslo, napr. 0905 123 456.'; }
	if ( ! $d['suhlas'] ) { $e['suhlas'] = 'Bez súhlasu so spracovaním osobných údajov nemôžeme prihlášku prijať.'; }

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'ilyo_pa_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( ! $e && $n >= 20 ) { $e['_'] = 'Z tohto pripojenia prišlo veľa prihlášok. Skúste to, prosím, neskôr alebo nám zavolajte.'; }

	if ( $e ) {
		$GLOBALS['ilyo_pa_state'] = array( 'errors' => $e, 'data' => $d, 'token' => isset( $e['_'] ) ? '' : $tok );
		return;
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$rec  = array( 'akcia' => $akcia['n'], 'akcia_datum' => $akcia['d'], 'meno' => $d['meno'], 'email' => $d['email'], 'telefon' => $d['telefon'], 'suhlas' => 'áno, ' . wp_date( 'j. n. Y H:i' ) );
	$meta = array();
	foreach ( $rec as $k => $v ) { $meta[ 'ilyo_' . $k ] = $v; }
	if ( $spam ) { $meta['ilyo_spam'] = 1; }
	$pid = wp_insert_post( array( 'post_type' => 'prihlaska_akcia', 'post_status' => 'publish', 'post_title' => $d['meno'], 'meta_input' => $meta ) );

	$riadky = '';
	foreach ( ilyo_pa_labels() as $k => $label ) { $riadky .= $label . ': ' . ( 'akcia_datum' === $k ? ilyo_date( $rec[ $k ] ) : $rec[ $k ] ) . "\n"; }
	$chyby  = array();
	$zachyt = function ( $err ) use ( &$chyby ) { $chyby[] = $err->get_error_message(); };
	add_action( 'wp_mail_failed', $zachyt );
	$komu = ilyo_mod( 'prih_email' ) ? ilyo_mod( 'prih_email' ) : ilyo_mod( 'email' );
	$komu = array_filter( array_map( 'trim', explode( ',', (string) $komu ) ), 'is_email' );
	$stav = array();
	if ( $komu ) {
		$ok = wp_mail( $komu, ( $spam ? '[skontrolovať] ' : '' ) . 'Prihláška na akciu: ' . $akcia['n'] . ' – ' . $d['meno'], "Na webe prišla prihláška na akciu.\n\n" . $riadky . "\nVšetky prihlášky na akcie: " . admin_url( 'edit.php?post_type=prihlaska_akcia' ), array( 'Reply-To: ' . $d['email'] ) );
		$stav[] = 'klubu (' . implode( ', ', $komu ) . '): ' . ( $ok ? 'odoslaný' : 'NEODOSLANÝ' );
	} else {
		$stav[] = 'klubu: chýba e-mailová adresa';
	}
	if ( ! $spam ) {
		$ok = wp_mail( $d['email'], 'Prihláška na akciu: ' . $akcia['n'], "Ďakujeme, prihlášku na akciu sme prijali. Ďalšie informácie vám pošleme pred akciou.\n\n" . $riadky, $komu ? array( 'Reply-To: ' . reset( $komu ) ) : array() );
		$stav[] = 'potvrdenie (' . $d['email'] . '): ' . ( $ok ? 'odoslané' : 'NEODOSLANÉ' );
	}
	remove_action( 'wp_mail_failed', $zachyt );
	if ( $chyby ) { $stav[] = 'chyba: ' . implode( ' | ', array_unique( $chyby ) ); }
	if ( $pid && ! is_wp_error( $pid ) ) { update_post_meta( $pid, 'ilyo_mail', implode( "\n", $stav ) ); }

	wp_safe_redirect( add_query_arg( array( 'odoslane' => 1, 'akcia' => rawurlencode( $akcia['n'] ), 'd' => $akcia['d'] ), get_permalink( $id ) ) . '#formular', 303 );
	exit;
} );
