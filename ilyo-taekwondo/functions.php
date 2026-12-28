<?php
/**
 * ILYO Taekwondo Košice – funkcie témy.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ILYO_VER', '1.39.0' );
define( 'ILYO_URI', get_template_directory_uri() );

require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/post-types.php';
require_once __DIR__ . '/inc/meta-boxes.php';
require_once __DIR__ . '/inc/customizer.php';
require_once __DIR__ . '/inc/poplatky.php';
require_once __DIR__ . '/inc/kalendar.php';
require_once __DIR__ . '/inc/para.php';
require_once __DIR__ . '/inc/dokumenty.php';
require_once __DIR__ . '/inc/podporovatelia.php';
require_once __DIR__ . '/inc/treneri-foto.php';
require_once __DIR__ . '/inc/recenzie.php';
require_once __DIR__ . '/inc/faq.php';
require_once __DIR__ . '/inc/prihlaska.php';
require_once __DIR__ . '/inc/prihlaska-akcia.php';
require_once __DIR__ . '/inc/formulare.php';
require_once __DIR__ . '/inc/odber.php';
require_once __DIR__ . '/inc/otazky-web.php';
require_once __DIR__ . '/inc/seed.php';
require_once __DIR__ . '/inc/aktualizacie.php';
require_once __DIR__ . '/inc/novinky.php';
require_once __DIR__ . '/inc/o-klube.php';
require_once __DIR__ . '/inc/galeria.php';
require_once __DIR__ . '/inc/ohnisko.php';
require_once __DIR__ . '/inc/socialne-siete.php';
require_once __DIR__ . '/inc/uvod-fotky.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_image_size( 'ilyo-card', 900, 600, true );
	add_image_size( 'ilyo-hero', 1400, 1150, true );
	add_image_size( 'ilyo-avatar', 200, 200, true );
	register_nav_menus( array(
		'hlavne'      => 'Hlavné menu',
		'pata-clenovia' => 'Päta – Pre členov',
		'pata-klub'   => 'Päta – Klub',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	// Písma sú uložené priamo v téme, návštevník sa nespája so serverom Google (GDPR).
	wp_enqueue_style( 'ilyo-fonts', ILYO_URI . '/assets/css/fonts.css', array(), ILYO_VER );
	wp_enqueue_style( 'ilyo-main', ILYO_URI . '/assets/css/main.css', array(), ILYO_VER );
	wp_enqueue_script( 'ilyo-main', ILYO_URI . '/assets/js/main.js', array(), ILYO_VER, true );
	if ( is_post_type_archive( 'turnaj' ) && function_exists( 'ilyo_kal_data' ) && ilyo_kal_data() ) {
		wp_enqueue_style( 'ilyo-kalendar', ILYO_URI . '/assets/css/kalendar.css', array( 'ilyo-main' ), ILYO_VER );
		wp_enqueue_script( 'ilyo-kalendar', ILYO_URI . '/assets/js/kalendar.js', array(), ILYO_VER, true );
		wp_add_inline_script( 'ilyo-kalendar', 'window.ILYO_KAL=' . wp_json_encode( ilyo_kal_data() + array( 'prih' => function_exists( 'ilyo_pa_url' ) ? ilyo_pa_url() : '', 'prih_do' => function_exists( 'ilyo_pa_hranica' ) ? ilyo_pa_hranica() : '' ) ) . ';', 'before' );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'ilyo-rozvrh', ILYO_URI . '/assets/css/rozvrh.css', array( 'ilyo-main' ), ILYO_VER );
		wp_enqueue_script( 'ilyo-rozvrh', ILYO_URI . '/assets/js/rozvrh.js', array(), ILYO_VER, true );
	}
} );

add_action( 'wp_head', function () {
	echo '<script>document.documentElement.classList.add("js")</script>' . "\n";
	if ( ! has_site_icon() ) {
		$ik = ILYO_URI . '/assets/img/ikona/';
		echo '<link rel="icon" href="' . esc_url( $ik . 'favicon.ico' ) . '" sizes="48x48">' . "\n";
		echo '<link rel="icon" href="' . esc_url( $ik . 'favicon-32.png' ) . '" type="image/png" sizes="32x32">' . "\n";
		echo '<link rel="icon" href="' . esc_url( $ik . 'icon-192.png' ) . '" type="image/png" sizes="192x192">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $ik . 'apple-touch-icon.png' ) . '" sizes="180x180">' . "\n";
	}
}, 1 );

/* Kratšie úryvky */
add_filter( 'excerpt_length', function () { return 24; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/* Archív turnajov: najprv nadchádzajúce, zoradené podľa dátumu */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) { return; }
	if ( $q->is_post_type_archive( 'turnaj' ) ) {
		$q->set( 'meta_key', 'ilyo_datum' );
		$q->set( 'orderby', 'meta_value' );
		$q->set( 'order', 'DESC' );
		$q->set( 'posts_per_page', 50 );
	}
	if ( $q->is_post_type_archive( 'oznam' ) ) {
		$q->set( 'posts_per_page', 30 );
	}
} );
