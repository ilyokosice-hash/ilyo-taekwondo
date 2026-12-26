<?php
/**
 * Podporovatelia klubu: ministerstvo, mesto, firmy a nadácie, ktoré klub podporili.
 * Každý podporovateľ je samostatná položka (logo, rok, suma, rozpis).
 * Na úvodnej stránke a v päte sa zobrazia podporovatelia z najnovšieho roka.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'podporovatel', array(
		'labels'             => ilyo_labels( 'Podporovatelia', 'Podporovateľ', 'podporovateľa' ),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-heart',
		'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
		'has_archive'        => false,
		'publicly_queryable' => false,
		'rewrite'            => false,
	) );
} );

add_filter( 'enter_title_here', function ( $t, $post ) {
	return 'podporovatel' === $post->post_type ? 'Názov, napr. Ministerstvo vnútra SR' : $t;
}, 10, 2 );

/* Stĺpce v zozname a radenie podľa roka a poradia */
add_filter( 'manage_podporovatel_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_logo' => 'Logo', 'ilyo_rok' => 'Rok', 'ilyo_suma' => 'Suma', 'ilyo_poradie' => 'Poradie' ) + $c;
} );
add_action( 'manage_podporovatel_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_logo' === $col ) { echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'medium', array( 'style' => 'max-height:40px;max-width:120px;width:auto;height:auto' ) ) : '—'; } // phpcs:ignore
	if ( 'ilyo_rok' === $col ) { echo esc_html( ilyo_meta( 'rok', $id ) ); }
	if ( 'ilyo_suma' === $col ) { echo esc_html( ilyo_meta( 'suma', $id ) ); }
	if ( 'ilyo_poradie' === $col ) { echo (int) get_post_field( 'menu_order', $id ); }
}, 10, 2 );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'podporovatel' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', 'menu_order' );
		$q->set( 'order', 'ASC' );
	}
} );

/** Najnovší rok, za ktorý sú zadaní podporovatelia (0, ak nie je nikto). */
function ilyo_podpor_rok() {
	static $rok = null;
	if ( null !== $rok ) { return $rok; }
	$rok = 0;
	foreach ( get_posts( array( 'post_type' => 'podporovatel', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
		$rok = max( $rok, (int) get_post_meta( $id, 'ilyo_rok', true ) );
	}
	return $rok;
}

/** Podporovatelia z najnovšieho roka (bez vyplneného roka sa zobrazujú vždy). */
function ilyo_podporovatelia() {
	$rok = ilyo_podpor_rok();
	$all = get_posts( array( 'post_type' => 'podporovatel', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	return array_values( array_filter( $all, function ( $p ) use ( $rok ) {
		$r = (int) get_post_meta( $p->ID, 'ilyo_rok', true );
		return ! $r || $r === $rok;
	} ) );
}

/** ID obrázkov s logami podporovateľov, aby sa nezobrazovali v Galérii. */
function ilyo_podpor_logo_ids() {
	$pp = get_posts( array( 'post_type' => 'podporovatel', 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids' ) );
	if ( ! $pp ) { return array(); }
	$ids = array_filter( array_map( 'get_post_thumbnail_id', $pp ) );
	$ids = array_merge( $ids, get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids', 'post_parent__in' => $pp ) ) );
	return array_values( array_unique( array_map( 'intval', $ids ) ) );
}

/** Podporovatelia v päte: nadpis, po kliknutí sa rozbalia karty s logami a sumami. */
function ilyo_podpor_paticka() {
	$pp = ilyo_podporovatelia();
	if ( ! $pp ) { return false; }
	$rok = ilyo_podpor_rok();
	?>
	<details class="sp-box" id="podporovatelia">
		<summary><h4>Podporovatelia klubu<?php echo $rok ? ' ' . (int) $rok : ''; ?></h4><span class="sp-tog" aria-hidden="true"><i class="sp-o">Zobraziť</i><i class="sp-c">Skryť</i></span></summary>
		<div class="sp-panel">
			<p class="sp-dak">Ďakujeme, že stojíte pri nás.</p>
		<div class="pp" data-n="<?php echo (int) count( $pp ); ?>">
			<?php foreach ( $pp as $p ) :
				$odkaz = ilyo_meta( 'odkaz', $p->ID );
				$suma  = ilyo_meta( 'suma', $p->ID );
				$rozp  = array_filter( array_map( 'trim', preg_split( '/\R/', (string) ilyo_meta( 'rozpis', $p->ID ) ) ) );
				$tag   = $odkaz ? 'a' : 'div';
				?>
			<<?php echo $tag; // phpcs:ignore ?> class="pc"<?php echo $odkaz ? ' href="' . esc_url( $odkaz ) . '" target="_blank" rel="noopener"' : ''; ?>>
				<div class="pl">
					<?php if ( has_post_thumbnail( $p ) ) : ?>
						<?php echo get_the_post_thumbnail( $p, 'medium', array( 'alt' => esc_attr( get_the_title( $p ) ), 'loading' => 'lazy' ) ); // phpcs:ignore ?>
					<?php else : ?>
						<b><?php echo esc_html( get_the_title( $p ) ); ?></b>
					<?php endif; ?>
				</div>
				<?php if ( $rozp ) : ?>
				<ul class="pr">
					<?php foreach ( $rozp as $r ) :
						$parts = preg_split( '/\s+[–—-]\s+/u', $r, 2 ); ?>
					<li><?php if ( 2 === count( $parts ) ) : ?><b><?php echo esc_html( $parts[0] ); ?></b><span><?php echo esc_html( $parts[1] ); ?></span><?php else : ?><span><?php echo esc_html( $r ); ?></span><?php endif; ?></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
				<?php if ( $suma ) : ?><div class="ps"><?php echo $rozp ? '<small>Spolu</small>' : ''; ?><?php echo esc_html( $suma ); ?></div><?php endif; ?>
			</<?php echo $tag; // phpcs:ignore ?>>
			<?php endforeach; ?>
		</div>
		</div>
	</details>
	<?php
	return true;
}

/** Pri prvom otvorení administrácie po aktualizácii vytvorí podporovateľov za rok 2026 aj s logami. */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_podpor_seed' ) || ! current_user_can( 'upload_files' ) ) { return; }
	update_option( 'ilyo_podpor_seed', 1 );
	if ( get_posts( array( 'post_type' => 'podporovatel', 'numberposts' => 1, 'post_status' => 'any' ) ) ) { return; }

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$zoznam = array(
		array( 'Ministerstvo vnútra SR', 'mv-sr', '42 948 €', '', 'https://www.minv.sk/' ),
		array( 'Mesto Košice', 'kosice', '7 962 €', "5 962 € – Fond mládeže\n2 000 € – Fond aktivít", 'https://www.kosice.sk/' ),
		array( 'SPP', 'spp', '2 500 €', '', 'https://www.spp.sk/' ),
		array( 'Nadácia Tipsport', 'nadacia-tipsport', '1 000 €', '', 'https://www.nadaciatipsport.sk/' ),
	);
	foreach ( $zoznam as $i => $z ) {
		$id = wp_insert_post( array(
			'post_type'   => 'podporovatel',
			'post_status' => 'publish',
			'post_title'  => $z[0],
			'menu_order'  => $i + 1,
			'meta_input'  => array( 'ilyo_rok' => '2026', 'ilyo_suma' => $z[2], 'ilyo_rozpis' => $z[3], 'ilyo_odkaz' => $z[4] ),
		) );
		if ( ! $id || is_wp_error( $id ) ) { continue; }
		$src = get_template_directory() . '/assets/img/podporovatelia/' . $z[1] . '.png';
		if ( ! file_exists( $src ) ) { continue; }
		$up = wp_upload_bits( 'podporovatel-' . $z[1] . '.png', null, file_get_contents( $src ) ); // phpcs:ignore
		if ( ! empty( $up['error'] ) ) { continue; }
		$att = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => 'Logo – ' . $z[0], 'post_status' => 'inherit' ), $up['file'], $id );
		if ( ! $att || is_wp_error( $att ) ) { continue; }
		wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $up['file'] ) );
		set_post_thumbnail( $id, $att );
	}
} );
