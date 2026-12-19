<?php
/**
 * Odkazy na sociálne siete klubu (Vzhľad › Prispôsobiť › ILYO – obsah stránky › Sociálne siete).
 * Ikonka sa zobrazí v hornom páse a v päte, len keď je odkaz vyplnený.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Siete: kľúč => [ názov, SVG ikonka ]. */
function ilyo_soc_siete() {
	return array(
		'soc_fb' => array( 'Facebook', '<path d="M14 8.5V6.8c0-.8.2-1.3 1.4-1.3H17V2.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v1.7H7.6v3.2h2.7V21H14v-9.3h2.7l.4-3.2H14z"/>' ),
		'soc_ig' => array( 'Instagram', '<path d="M12 7.2A4.8 4.8 0 1 0 12 16.8 4.8 4.8 0 0 0 12 7.2zm0 7.9a3.1 3.1 0 1 1 0-6.2 3.1 3.1 0 0 1 0 6.2zM17 5.9a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2z"/><path d="M12 2.5c-2.6 0-2.9 0-3.9.1-1 0-1.7.2-2.3.5a4.7 4.7 0 0 0-2.7 2.7c-.3.6-.4 1.3-.5 2.3 0 1-.1 1.3-.1 3.9s0 2.9.1 3.9c0 1 .2 1.7.5 2.3a4.7 4.7 0 0 0 2.7 2.7c.6.3 1.3.4 2.3.5 1 0 1.3.1 3.9.1s2.9 0 3.9-.1c1 0 1.7-.2 2.3-.5a4.7 4.7 0 0 0 2.7-2.7c.3-.6.4-1.3.5-2.3 0-1 .1-1.3.1-3.9s0-2.9-.1-3.9c0-1-.2-1.7-.5-2.3a4.7 4.7 0 0 0-2.7-2.7c-.6-.3-1.3-.4-2.3-.5-1 0-1.3-.1-3.9-.1zm0 1.7c2.5 0 2.8 0 3.8.1.9 0 1.4.2 1.8.3.4.2.7.4 1.1.7.3.3.6.7.7 1.1.1.3.3.8.3 1.8.1 1 .1 1.3.1 3.8s0 2.8-.1 3.8c0 .9-.2 1.4-.3 1.8-.2.4-.4.7-.7 1.1-.3.3-.7.6-1.1.7-.3.1-.8.3-1.8.3-1 .1-1.3.1-3.8.1s-2.8 0-3.8-.1c-.9 0-1.4-.2-1.8-.3-.4-.2-.7-.4-1.1-.7-.3-.3-.6-.7-.7-1.1-.1-.3-.3-.8-.3-1.8-.1-1-.1-1.3-.1-3.8s0-2.8.1-3.8c0-.9.2-1.4.3-1.8.2-.4.4-.7.7-1.1.3-.3.7-.6 1.1-.7.3-.1.8-.3 1.8-.3 1-.1 1.3-.1 3.8-.1z"/>' ),
		'soc_tt' => array( 'TikTok', '<path d="M16.6 2.5h-3.2v12.9a2.8 2.8 0 1 1-2-2.7V9.4a6 6 0 1 0 5.2 6V8.9a7.3 7.3 0 0 0 4.3 1.4V7.1a4.3 4.3 0 0 1-4.3-4.6z"/>' ),
		'soc_yt' => array( 'YouTube', '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3L10 15z"/>' ),
	);
}

add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'ilyo_social', array( 'title' => 'Sociálne siete', 'panel' => 'ilyo', 'priority' => 90, 'description' => 'Vložte celé adresy profilov klubu, napr. https://www.instagram.com/nazovklubu. Ikonka sa ukáže v hornom páse a v päte webu, len keď je adresa vyplnená.' ) );
	foreach ( ilyo_soc_siete() as $k => $s ) {
		$wp->add_setting( $k, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh' ) );
		$wp->add_control( $k, array( 'label' => $s[0], 'section' => 'ilyo_social', 'type' => 'url' ) );
	}
} );

/** Vyplnené siete: [ [ názov, url, svg ], … ]. */
function ilyo_soc_odkazy() {
	$out = array();
	foreach ( ilyo_soc_siete() as $k => $s ) {
		$u = trim( (string) get_theme_mod( $k, '' ) );
		if ( $u ) { $out[] = array( $s[0], $u, $s[1] ); }
	}
	return $out;
}

/** Ikonky sociálnych sietí. */
function ilyo_soc_html( $cls = '' ) {
	$l = ilyo_soc_odkazy();
	if ( ! $l ) { return ''; }
	$h = '<span class="soc ' . esc_attr( $cls ) . '">';
	foreach ( $l as $s ) {
		$h .= '<a href="' . esc_url( $s[1] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $s[0] ) . '" title="' . esc_attr( $s[0] ) . '"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">' . $s[2] . '</svg></a>';
	}
	return $h . '</span>';
}

/* Pre Google: odkazy na profily klubu ako súčasť údajov o organizácii. */
add_action( 'wp_head', function () {
	if ( ! is_front_page() ) { return; }
	$l = ilyo_soc_odkazy();
	if ( ! $l ) { return; }
	$d = array(
		'@context' => 'https://schema.org',
		'@type'    => 'SportsOrganization',
		'name'     => 'Športový klub polície ILYO Taekwondo Košice',
		'url'      => home_url( '/' ),
		'sameAs'   => wp_list_pluck( $l, 1 ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}, 20 );
