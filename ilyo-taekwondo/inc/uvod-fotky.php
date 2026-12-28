<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Striedanie fotiek v úvode (od verzie 1.39.0).
 * Prvá je vždy Hlavná fotka z Prispôsobiť, ďalšie sú v assets/img/uvod/.
 * s = pre koho (deti / starsi), x a y = bod fotky, ktorý má ostať vo výreze (0 až 1).
 */
function ilyo_uvod_fotky() {
	return array(
		array( 'f' => 'majster-kop', 's' => 'starsi', 'x' => .51, 'y' => .6, 'alt' => 'Kórejský majster vedie vysoký kop cvičenca' ),
		array( 'f' => 'figurina-uder', 's' => 'deti', 'x' => .58, 'y' => 0, 'alt' => 'Dieťa pri výskoku kope do tréningovej figuríny' ),
		array( 'f' => 'vysoky-kop', 's' => 'starsi', 'x' => .38, 'y' => .5, 'alt' => 'Cvičenky trénujú vysoký kop' ),
		array( 'f' => 'kop-do-lapy', 's' => 'deti', 'x' => .63, 'y' => .6, 'alt' => 'Deti trénujú kop do lapy' ),
		array( 'f' => 'kop-dvojica', 's' => 'starsi', 'x' => .54, 'y' => .4, 'alt' => 'Nácvik vysokého kopu vo dvojici' ),
		array( 'f' => 'chlapec-postoj', 's' => 'deti', 'x' => .48, 'y' => .8, 'alt' => 'Deti trénujú postoje' ),
		array( 'f' => 'kop-nad-hlavu', 's' => 'starsi', 'x' => .5, 'y' => .75, 'alt' => 'Cvičenka pri kope nad hlavu' ),
		array( 'f' => 'figurina-kop', 's' => 'deti', 'x' => .47, 'y' => .4, 'alt' => 'Dieťa kope na hlavu tréningovej figuríny' ),
		array( 'f' => 'kop-na-lapu', 's' => 'starsi', 'x' => .5, 'y' => .8, 'alt' => 'Ukážka kopu na lapu' ),
		array( 'f' => 'postoj-uder', 's' => 'deti', 'x' => .445, 'y' => .9, 'alt' => 'Dievča trénuje úder v nízkom postoji' ),
		array( 'f' => 'spolocny-trening', 's' => 'deti', 'x' => .6, 'y' => .5, 'alt' => 'Deti cvičia podľa staršej cvičenky' ),
	);
}

/** Fotky v úvode: prvá sa načíta hneď, ostatné postupne cez assets/js/main.js. */
function ilyo_uvod_fotky_html( $hlavna ) {
	$sizes = '(max-width: 900px) 130vw, 1100px';
	$id    = attachment_url_to_postid( $hlavna );
	$set   = $id ? wp_get_attachment_image_srcset( $id, 'full' ) : '';
	$h     = '<div class="photo has-img uf" data-uvod-fotky data-skupina="deti">';
	$h    .= '<div class="uf-okno"><img class="on" data-s="deti" src="' . esc_url( $hlavna ) . '"' . ( $set ? ' srcset="' . esc_attr( $set ) . '" sizes="' . esc_attr( $sizes ) . '"' : '' ) . ' alt="Deti na tréningu taekwonda" fetchpriority="high">';
	foreach ( ilyo_uvod_fotky() as $f ) {
		$u  = ILYO_URI . '/assets/img/uvod/' . $f['f'];
		$h .= '<img data-s="' . esc_attr( $f['s'] ) . '" data-src="' . esc_url( $u . '.webp' ) . '" data-srcset="' . esc_attr( esc_url( $u . '-800.webp' ) . ' 800w, ' . esc_url( $u . '.webp' ) . ' 1600w' ) . '" sizes="' . esc_attr( $sizes ) . '" alt="' . esc_attr( $f['alt'] ) . '" style="--x:' . esc_attr( $f['x'] ) . ';--y:' . esc_attr( $f['y'] * 100 ) . '%">';
	}
	$h .= '</div><div class="uf-lista">';
	$h .= '<button type="button" class="uf-t" data-s="deti"><b>Deti</b><small>od 4 rokov</small></button>';
	$h .= '<button type="button" class="uf-t" data-s="starsi"><b>Mládež a dospelí</b><small>kadeti, juniori, seniori</small></button>';
	$h .= '<button type="button" class="uf-p" aria-label="Zastaviť striedanie fotiek"></button>';
	return $h . '</div></div>';
}
