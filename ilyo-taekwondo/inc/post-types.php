<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	$base = array( 'public' => true, 'show_in_rest' => true, 'menu_position' => 5 );

	register_post_type( 'oznam', $base + array(
		'labels'      => ilyo_labels( 'Oznamy', 'Oznam', 'nový oznam' ),
		'menu_icon'   => 'dashicons-megaphone',
		'supports'    => array( 'title', 'editor' ),
		'has_archive' => 'oznamy',
		'rewrite'     => array( 'slug' => 'oznam' ),
		'description' => 'Krátke dôležité správy (zrušený tréning, prázdniny, platby). Na úvodnej stránke sa zobrazujú v červenom pruhu.',
	) );

	register_post_type( 'turnaj', $base + array(
		'labels'      => ilyo_labels( 'Kalendár', 'Akcia', 'novú akciu' ),
		'menu_icon'   => 'dashicons-awards',
		'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'has_archive' => 'turnaje',
		'rewrite'     => array( 'slug' => 'turnaj' ),
	) );

	register_post_type( 'trener', array_merge( $base, array(
		'labels'       => ilyo_labels( 'Tréneri', 'Tréner', 'nového trénera' ),
		'menu_icon'    => 'dashicons-groups',
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'has_archive'  => false,
		// Tréneri nemajú vlastné stránky: nesmú byť verejní, inak sa dostanú do mapy webu (sitemap) ako ?trener=…
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'publicly_queryable' => false,
		'rewrite'      => false,
	) ) );

	register_post_type( 'skupina', $base + array(
		'labels'       => ilyo_labels( 'Tréningové skupiny', 'Skupina', 'novú skupinu' ),
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'trening', 'with_front' => false ),
	) );
} );

/* Po zmene adries (nová verzia témy) raz obnoviť trvalé odkazy, aby fungovali /trening/… */
add_action( 'init', function () {
	if ( get_option( 'ilyo_rewrite_ver' ) !== ILYO_VER ) {
		flush_rewrite_rules( false );
		update_option( 'ilyo_rewrite_ver', ILYO_VER );
	}
}, 99 );

function ilyo_labels( $plural, $singular, $new ) {
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $plural,
		'add_new'            => 'Pridať ' . $new,
		'add_new_item'       => 'Pridať ' . $new,
		'edit_item'          => 'Upraviť: ' . mb_strtolower( $singular ),
		'new_item'           => $singular,
		'view_item'          => 'Zobraziť',
		'search_items'       => 'Hľadať',
		'not_found'          => 'Nič sa nenašlo',
		'not_found_in_trash' => 'V koši nič nie je',
		'all_items'          => 'Všetky: ' . mb_strtolower( $plural ),
	);
}

/* Placeholder do poľa „Názov“ */
add_filter( 'enter_title_here', function ( $t, $post ) {
	$map = array(
		'oznam'   => 'Krátky oznam, napr. „Tréning v piatok 12. 12. sa ruší“',
		'turnaj'  => 'Názov akcie, napr. Jastreb OPEN 2026 alebo Vianočný tréning',
		'trener'  => 'Meno trénera, napr. Ing. Pavel Ižarik',
		'skupina' => 'Názov skupiny, napr. Prípravka 1',
	);
	return isset( $map[ $post->post_type ] ) ? $map[ $post->post_type ] : $t;
}, 10, 2 );

/* Stĺpce v zoznamoch administrácie */
add_filter( 'manage_turnaj_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_datum' => 'Dátum', 'ilyo_miesto' => 'Miesto', 'ilyo_med' => 'Medaily' ) + $c;
} );
add_action( 'manage_turnaj_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_datum' === $col ) { echo esc_html( ilyo_date( ilyo_meta( 'datum', $id ) ) ); }
	if ( 'ilyo_miesto' === $col ) { echo esc_html( ilyo_meta( 'miesto', $id ) ); }
	if ( 'ilyo_med' === $col ) { echo esc_html( (int) ilyo_meta( 'zlato', $id ) . ' / ' . (int) ilyo_meta( 'striebro', $id ) . ' / ' . (int) ilyo_meta( 'bronz', $id ) ); }
}, 10, 2 );
add_filter( 'manage_oznam_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_do' => 'Zobrazovať do' ) + $c;
} );
add_action( 'manage_oznam_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_do' === $col ) { $d = ilyo_meta( 'platnost', $id ); echo $d ? esc_html( ilyo_date( $d ) ) : '— stále —'; }
}, 10, 2 );
add_filter( 'manage_trener_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_dan' => 'Stupeň', 'ilyo_poradie' => 'Poradie' ) + $c;
} );
add_action( 'manage_trener_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_dan' === $col ) { echo esc_html( ilyo_meta( 'dan', $id ) ); }
	if ( 'ilyo_poradie' === $col ) { echo (int) get_post_field( 'menu_order', $id ); }
}, 10, 2 );
add_filter( 'manage_skupina_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_vek' => 'Vek', 'ilyo_casy' => 'Kedy', 'ilyo_poradie' => 'Poradie' ) + $c;
} );
add_action( 'manage_skupina_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_vek' === $col ) { echo esc_html( ilyo_meta( 'vek', $id ) ); }
	if ( 'ilyo_casy' === $col ) { echo esc_html( ilyo_meta( 'casy', $id ) ); }
	if ( 'ilyo_poradie' === $col ) { echo (int) get_post_field( 'menu_order', $id ); }
}, 10, 2 );

/* V administrácii radiť trénerov a skupiny podľa poradia */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && in_array( $q->get( 'post_type' ), array( 'trener', 'skupina' ), true ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', 'menu_order' );
		$q->set( 'order', 'ASC' );
	}
} );

/* Stránka skupiny Para presmeruje na samostatnú stránku Para taekwondo */
add_action( 'template_redirect', function () {
	if ( is_singular( 'skupina' ) ) {
		$u = ilyo_skupina_url( get_queried_object() );
		if ( $u && get_permalink( get_queried_object() ) !== $u ) { wp_safe_redirect( $u, 302 ); exit; }
	}
} );
