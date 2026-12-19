<?php
/**
 * Spoločné veci pre krátke formuláre na webe (Odber noviniek, Opýtajte sa).
 *
 * Formuláre sa odosielajú na úvodnú adresu webu (nie do /wp-admin), aby fungovali,
 * aj keď je administrácia chránená. S JavaScriptom sa odošlú bez obnovenia stránky,
 * bez neho sa stránka vráti späť so správou.
 *
 * Ochrana proti spamu (bez captchy a cookies):
 * - podpísaný časový údaj (formulár musel vzniknúť na tomto webe),
 * - skryté pole, ktoré vyplní len robot,
 * - od zobrazenia musia prejsť aspoň 3 sekundy,
 * - pole, ktoré vyplní až JavaScript pri práci s formulárom,
 * - obmedzenie počtu odoslaní z jednej adresy za hodinu.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Skryté polia ochrany proti spamu. */
function ilyo_form_ochrana() {
	return '<input type="hidden" name="ilyo_t" value="' . esc_attr( ilyo_prih_token( time() ) ) . '">'
		. '<input type="hidden" name="ilyo_js" value="">'
		. '<div class="pf-hp" aria-hidden="true"><label>Nechajte prázdne <input type="text" name="ilyo_hp" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true"></label></div>';
}

/** Hodnota z odoslaného formulára. */
function ilyo_form_in( $k, $textarea = false ) {
	if ( ! isset( $_POST[ $k ] ) || ! is_string( $_POST[ $k ] ) ) { return ''; } // phpcs:ignore
	$v = wp_unslash( $_POST[ $k ] ); // phpcs:ignore
	return trim( $textarea ? sanitize_textarea_field( $v ) : sanitize_text_field( $v ) );
}

/**
 * Kontrola proti spamu.
 *
 * @return string 'bot' = podvrhnuté (zahodiť), 'spam' = podozrivé, '' = v poriadku.
 */
function ilyo_form_kontrola() {
	$tok = ilyo_form_in( 'ilyo_t' );
	$t   = (int) strtok( $tok, '.' );
	if ( ! $t || ilyo_prih_token( $t ) !== $tok || $t > time() + 60 ) { return 'bot'; }
	if ( '' !== ilyo_form_in( 'ilyo_hp' ) || time() - $t < 3 || 'ok' !== ilyo_form_in( 'ilyo_js' ) ) { return 'spam'; }
	return '';
}

/** IP adresa návštevníka (len na obmedzenie počtu odoslaní, neukladá sa). */
function ilyo_form_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
}

/** Vráti true, ak z tejto adresy prišlo za hodinu už $max odoslaní; inak započíta ďalšie. */
function ilyo_form_limit( $co, $max ) {
	$key = 'ilyo_lim_' . $co . '_' . md5( ilyo_form_ip() );
	$n   = (int) get_transient( $key );
	if ( $n >= $max ) { return true; }
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	return false;
}

/** Adresa, kam sa vrátiť po odoslaní bez JavaScriptu. */
function ilyo_form_spat() {
	$r = wp_get_referer();
	$r = $r ? wp_validate_redirect( $r, home_url( '/' ) ) : home_url( '/' );
	return remove_query_arg( array( 'ilyo_f', 'ilyo_s' ), preg_replace( '/#.*$/', '', $r ) );
}

/**
 * Odpoveď formulára: JSON pre JavaScript, inak presmerovanie späť so správou.
 *
 * @param string $form   odber | otazka
 * @param string $kod    kód správy (pozri ilyo_form_spravy)
 * @param array  $chyby  pole => text chyby
 */
function ilyo_form_odpoved( $form, $kod, $chyby = array() ) {
	$spravy = ilyo_form_spravy( $form );
	$msg    = isset( $spravy[ $kod ] ) ? $spravy[ $kod ] : '';
	if ( $chyby && ! $msg ) { $msg = reset( $chyby ); }
	$ok = in_array( $kod, array( 'ok', 'uz' ), true );
	if ( ! empty( $_POST['ajax'] ) ) { // phpcs:ignore
		nocache_headers();
		wp_send_json( array( 'ok' => $ok, 'msg' => $msg, 'errors' => $chyby ) );
	}
	$kotva = sanitize_key( ilyo_form_in( 'kotva' ) );
	$url   = add_query_arg( array( 'ilyo_f' => $form, 'ilyo_s' => $kod ), ilyo_form_spat() );
	wp_safe_redirect( $url . ( $kotva ? '#' . $kotva : '' ), 303 );
	exit;
}

/** Texty správ pre formulár. */
function ilyo_form_spravy( $form ) {
	if ( 'odber' === $form ) {
		return array(
			'ok'     => ilyo_mod( 'odber_ok' ),
			'uz'     => 'Táto adresa už novinky odoberá. Ďakujeme!',
			'email'  => 'Zadajte e-mail v správnom tvare.',
			'suhlas' => 'Potvrďte, prosím, súhlas so zasielaním noviniek.',
			'limit'  => 'Z tohto pripojenia prišlo veľa žiadostí. Skúste to, prosím, neskôr.',
			'chyba'  => 'E-mail sa nepodarilo odoslať. Skúste to, prosím, neskôr alebo nám napíšte.',
		);
	}
	return array(
		'ok'     => ilyo_mod( 'otazka_ok' ),
		'email'  => 'Zadajte e-mail, na ktorý vám odpovieme.',
		'otazka' => 'Napíšte, prosím, vašu otázku.',
		'limit'  => 'Z tohto pripojenia prišlo veľa otázok. Skúste to, prosím, neskôr alebo nám zavolajte.',
		'chyba'  => 'Otázku sa nepodarilo odoslať. Skúste to, prosím, neskôr alebo nám zavolajte.',
	);
}

/** Správa po odoslaní bez JavaScriptu (z adresy ?ilyo_f=…&ilyo_s=…). */
function ilyo_form_sprava( $form, $kotva ) {
	if ( ! isset( $_GET['ilyo_f'], $_GET['ilyo_s'] ) || $form !== $_GET['ilyo_f'] ) { return ''; } // phpcs:ignore
	$kod    = sanitize_key( wp_unslash( $_GET['ilyo_s'] ) ); // phpcs:ignore
	$spravy = ilyo_form_spravy( $form );
	if ( ! isset( $spravy[ $kod ] ) ) { return ''; }
	$ok = in_array( $kod, array( 'ok', 'uz' ), true );
	return '<p class="fm-msg ' . ( $ok ? 'ok' : 'err' ) . '" role="status" data-kotva="' . esc_attr( $kotva ) . '">' . esc_html( $spravy[ $kod ] ) . '</p>';
}

/** Kam posielať správy klubu (zoznam adries). */
function ilyo_form_klub_email( $mod = '' ) {
	$komu = $mod && ilyo_mod( $mod ) ? ilyo_mod( $mod ) : ilyo_mod( 'email' );
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $komu ) ), 'is_email' ) );
}

/** Stránka so správou (potvrdenie odberu, odhlásenie) v dizajne webu. */
function ilyo_form_stranka( $kick, $nadpis, $html ) {
	nocache_headers();
	header( 'X-Robots-Tag: noindex' );
	add_filter( 'document_title_parts', function ( $p ) use ( $nadpis ) { $p['title'] = $nadpis; return $p; } );
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
	get_header();
	echo '<section class="page-hero"><div class="wrap"><span class="kick">' . esc_html( $kick ) . '</span><h1>' . esc_html( $nadpis ) . '</h1></div></section>';
	echo '<div class="wrap fm-page"><div class="tile fm-card">' . $html . '</div></div>'; // phpcs:ignore
	get_footer();
	exit;
}

/* Spracovanie odoslaných formulárov. */
add_action( 'init', function () {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['ilyo_form'] ) ) { return; } // phpcs:ignore
	$f = ilyo_form_in( 'ilyo_form' );
	if ( 'odber' === $f && function_exists( 'ilyo_odber_spracuj' ) ) { ilyo_odber_spracuj(); }
	if ( 'otazka' === $f && function_exists( 'ilyo_otazka_spracuj' ) ) { ilyo_otazka_spracuj(); }
}, 20 );
