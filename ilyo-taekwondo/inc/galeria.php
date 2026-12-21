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

/* ---- Albumy: články v kategórii „Albumy“ ---- */

/** Kategória Albumy sa vytvorí sama (raz). */
add_action( 'init', function () {
	if ( get_option( 'ilyo_album_cat_done' ) ) { return; }
	if ( ! term_exists( 'albumy', 'category' ) ) {
		wp_insert_term( 'Albumy', 'category', array( 'slug' => 'albumy', 'description' => 'Fotoalbumy. Článok v tejto kategórii sa ukáže ako album na stránke Galéria.' ) );
	}
	update_option( 'ilyo_album_cat_done', 1 );
}, 20 );

/** Je článok album (kategória Albumy)? */
function ilyo_je_album( $post = null ) {
	$p = get_post( $post );
	return $p && 'post' === $p->post_type && has_category( 'albumy', $p );
}

/** Zoznam albumov, od najnovšieho. */
function ilyo_albumy() {
	return get_posts( array( 'post_type' => 'post', 'category_name' => 'albumy', 'numberposts' => -1, 'post_status' => 'publish' ) );
}

/** ID obrázkov z blokov Galéria a Obrázok (aj vnorených). */
function ilyo_album_block_ids( $blocks, &$ids ) {
	foreach ( $blocks as $b ) {
		if ( 'core/gallery' === $b['blockName'] && ! empty( $b['attrs']['ids'] ) ) {
			$ids = array_merge( $ids, (array) $b['attrs']['ids'] );
		}
		if ( 'core/image' === $b['blockName'] && ! empty( $b['attrs']['id'] ) ) {
			$ids[] = $b['attrs']['id'];
		}
		if ( ! empty( $b['innerBlocks'] ) ) { ilyo_album_block_ids( $b['innerBlocks'], $ids ); }
	}
}

/**
 * Fotky albumu: z bloku Galéria v článku, inak všetky fotky nahraté k článku.
 *
 * @return int[]
 */
function ilyo_album_fotky_ids( $post = null ) {
	$p = get_post( $post );
	if ( ! $p ) { return array(); }
	$ids = array();
	ilyo_album_block_ids( parse_blocks( $p->post_content ), $ids );
	if ( ! $ids && preg_match_all( '/\[gallery[^\]]*ids="([\d,\s]+)"/', $p->post_content, $m ) ) {
		foreach ( $m[1] as $s ) { $ids = array_merge( $ids, explode( ',', $s ) ); }
	}
	if ( ! $ids ) {
		$ids = get_posts( array( 'post_type' => 'attachment', 'post_parent' => $p->ID, 'post_mime_type' => 'image', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'menu_order ID', 'order' => 'ASC' ) );
	}
	return array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) );
}

/** „15 fotiek“ po slovensky. */
function ilyo_pocet_fotiek( $n ) {
	return $n . ' ' . ( 1 === $n ? 'fotka' : ( $n >= 2 && $n <= 4 ? 'fotky' : 'fotiek' ) );
}

/** Mriežka fotiek so zväčšením po kliknutí. */
function ilyo_gal_mriezka( $ids, $alt_def = 'Fotka z klubu ILYO Taekwondo Košice' ) {
	if ( ! $ids ) { return; }
	echo '<div class="galp" data-lb>';
	foreach ( $ids as $id ) {
		$big = wp_get_attachment_image_url( $id, 'large' );
		if ( ! $big ) { continue; }
		$cap = trim( (string) get_post_field( 'post_excerpt', $id ) );
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		echo '<a href="' . esc_url( $big ) . '" data-cap="' . esc_attr( $cap ) . '">' . ilyo_vyrez_img( $id, '(max-width:600px) 50vw, 320px', array( 'loading' => 'lazy', 'alt' => $alt ? $alt : ( $cap ? $cap : $alt_def ) ) ) . '</a>'; // phpcs:ignore
	}
	echo '</div>';
}

/** V albume sa fotky z blokov ukážu v mriežke témy, preto bloky Galéria a Obrázok skryjeme. */
function ilyo_album_skry_bloky( $html, $block ) {
	return in_array( $block['blockName'], array( 'core/gallery', 'core/image' ), true ) ? '' : $html;
}

/** Skratka [gallery] v albume nič nevypíše (fotky sú v mriežke témy). */
function ilyo_album_bez_galerie() {
	return ' ';
}
