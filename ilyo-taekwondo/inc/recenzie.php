<?php
/**
 * Recenzie: čo o klube napísali rodičia a členovia na Google.
 * Každá recenzia je samostatná položka v menu Recenzie (meno, text, hviezdičky).
 * Na úvodnej stránke sa zobrazia pred Častými otázkami, spolu s hodnotením z Googlu
 * a odkazom na všetky recenzie. Kým nie je zadaná žiadna recenzia, ukáže sa aspoň výzva s odkazom na Google.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'recenzia', array(
		'labels'             => array_merge( ilyo_labels( 'Recenzie', 'Recenzia', 'recenziu' ), array( 'all_items' => 'Všetky recenzie' ) ),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => false, // jednoduchý editor, recenzia je krátky text
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-star-filled',
		'supports'           => array( 'title', 'editor', 'page-attributes' ),
		'has_archive'        => false,
		'publicly_queryable' => false,
		'rewrite'            => false,
	) );
} );

add_filter( 'enter_title_here', function ( $t, $post ) {
	return 'recenzia' === $post->post_type ? 'Meno autora, ako je na Google, napr. Jana K.' : $t;
}, 10, 2 );

add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'recenzia' !== $post->post_type ) { return; }
	echo '<p style="margin:14px 0 0;color:#50575e">Do textu nižšie skopírujte text recenzie z Google. Dlhšiu recenziu môžete skrátiť, ale nemeňte jej zmysel. Poradie na webe nastavíte vpravo v poli <b>Poradie</b> (menšie číslo = skôr).</p>';
} );

/* Stĺpce v zozname a radenie podľa poradia */
add_filter( 'manage_recenzia_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_hviezdy' => 'Hviezdičky', 'ilyo_kto' => 'Kto', 'ilyo_poradie' => 'Poradie' ) + $c;
} );
add_action( 'manage_recenzia_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_hviezdy' === $col ) { echo esc_html( str_repeat( '★', ilyo_rec_hviezdy( $id ) ) ); }
	if ( 'ilyo_kto' === $col ) { echo esc_html( ilyo_meta( 'kto', $id ) ); }
	if ( 'ilyo_poradie' === $col ) { echo (int) get_post_field( 'menu_order', $id ); }
}, 10, 2 );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'recenzia' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', 'menu_order' );
		$q->set( 'order', 'ASC' );
	}
} );

/** Počet hviezdičiek recenzie (1 až 5, prázdne = 5). */
function ilyo_rec_hviezdy( $id ) {
	$h = (int) ilyo_meta( 'hviezdy', $id );
	return $h >= 1 && $h <= 5 ? $h : 5;
}

/** Publikované recenzie v nastavenom poradí. */
function ilyo_recenzie() {
	static $r = null;
	if ( null === $r ) {
		$r = get_posts( array( 'post_type' => 'recenzia', 'numberposts' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
	}
	return $r;
}

/** Odkaz na recenzie klubu na Google. */
function ilyo_rec_url() {
	$u = trim( (string) ilyo_mod( 'rec_url' ) );
	return $u ? $u : 'https://www.google.com/maps?cid=18382048206117081167';
}

/** Hviezdičky ako HTML (plné a prázdne). */
function ilyo_rec_stars( $n, $label = true ) {
	$n   = max( 0, min( 5, (float) $n ) );
	$pct = round( $n / 5 * 100, 1 );
	$aria = $label ? ' role="img" aria-label="' . esc_attr( str_replace( '.', ',', (string) $n ) . ' z 5 hviezdičiek' ) . '"' : ' aria-hidden="true"';
	return '<span class="rv-st"' . $aria . '><span class="rv-st-f" style="width:' . esc_attr( $pct ) . '%">★★★★★</span>★★★★★</span>';
}

/** Iniciály z mena (napr. „Jana Kováčová“ → „JK“). */
function ilyo_rec_inicialy( $meno ) {
	$out = '';
	foreach ( preg_split( '/[\s.\-]+/u', trim( $meno ), -1, PREG_SPLIT_NO_EMPTY ) as $w ) {
		$out .= mb_strtoupper( mb_substr( $w, 0, 1 ) );
		if ( mb_strlen( $out ) >= 2 ) { break; }
	}
	return $out ? $out : '?';
}

/** Sekcia na úvodnej stránke. */
function ilyo_rec_sekcia() {
	$rr = ilyo_recenzie();
	$url   = ilyo_rec_url();
	$hod   = trim( (string) ilyo_mod( 'rec_hodnotenie' ) );
	$hodn  = (float) str_replace( ',', '.', $hod );
	$pocet = (int) preg_replace( '/\D/', '', (string) ilyo_mod( 'rec_pocet' ) );
	// Bez recenzií aj bez hodnotenia by sekcia bola len veta s tlačidlom: odkaz na Google je potom v Častých otázkach.
	if ( ! $rr && $hodn <= 0 ) { return; }
	?>
<section id="recenzie" class="rcz">
	<div class="wrap">
		<div class="sh rv-h">
			<div>
				<span class="kick"><?php echo esc_html( ilyo_mod( 'rec_kick' ) ); ?></span>
				<h2><?php echo esc_html( ilyo_mod( 'rec_title' ) ); ?></h2>
			</div>
			<?php if ( $hodn > 0 ) : ?>
			<a class="rv-g" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
				<span class="rv-gl" aria-hidden="true">G</span>
				<span class="rv-gn"><?php echo esc_html( number_format( min( 5, $hodn ), 1, ',', '' ) ); ?></span>
				<span class="rv-gs"><?php echo ilyo_rec_stars( $hodn ); // phpcs:ignore ?><small><?php echo $pocet ? esc_html( $pocet . ' ' . ilyo_rec_slovo( $pocet ) . ' na Google' ) : 'Hodnotenie na Google'; ?></small></span>
			</a>
			<?php endif; ?>
		</div>
		<?php if ( ! $rr ) : ?>
		<div class="rv-e">
			<p>Rodičia a členovia klubu o nás píšu na Google. Prečítajte si ich skúsenosti s tréningami a trénermi a ak k nám chodíte, budeme radi aj za vašu recenziu.</p>
			<a class="btn" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">Prečítať recenzie na Google</a>
		</div>
		<?php else : ?>
		<div class="rv-l" data-n="<?php echo (int) min( 3, count( $rr ) ); ?>">
			<?php foreach ( $rr as $r ) :
				$meno = get_the_title( $r );
				$kto  = ilyo_meta( 'kto', $r->ID );
				$kedy = ilyo_meta( 'kedy', $r->ID );
				?>
			<figure class="rv-c">
				<?php echo ilyo_rec_stars( ilyo_rec_hviezdy( $r->ID ) ); // phpcs:ignore ?>
				<blockquote><?php echo wpautop( esc_html( wp_strip_all_tags( $r->post_content ) ) ); // phpcs:ignore ?></blockquote>
				<figcaption>
					<span class="rv-av" aria-hidden="true"><?php echo esc_html( ilyo_rec_inicialy( $meno ) ); ?></span>
					<span><b><?php echo esc_html( $meno ); ?></b><?php if ( $kto || $kedy ) : ?><small><?php echo esc_html( implode( ' · ', array_filter( array( $kto, $kedy ) ) ) ); ?></small><?php endif; ?></span>
				</figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
		<div class="rv-more"><a class="more" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">Všetky recenzie na Google</a></div>
		<?php endif; ?>
	</div>
</section>
	<?php
}

/** 1 recenzia, 2 recenzie, 5 recenzií */
function ilyo_rec_slovo( $n ) {
	if ( 1 === $n ) { return 'recenzia'; }
	return ( $n >= 2 && $n <= 4 ) ? 'recenzie' : 'recenzií';
}

/** Ukazuje sa na úvode samostatná sekcia recenzií? */
function ilyo_rec_ma_sekciu() {
	return ilyo_recenzie() || (float) str_replace( ',', '.', trim( (string) ilyo_mod( 'rec_hodnotenie' ) ) ) > 0;
}

/**
 * Jednorazovo (1.33.0): pridá vybrané skutočné recenzie z Google profilu klubu
 * (texty skrátené, zmysel nezmenený) a hodnotenie 5,0 z 25 recenzií.
 * Tri sú zverejnené, dve kratšie sú uložené ako koncept na výmenu.
 * Nič neprepíše: ak už nejaká recenzia existuje, nepridá nič.
 */
add_action( 'init', function () {
	if ( get_option( 'ilyo_rec_seed_1330' ) ) { return; }
	update_option( 'ilyo_rec_seed_1330', 1 );

	if ( '' === trim( (string) get_theme_mod( 'rec_hodnotenie', '' ) ) ) { set_theme_mod( 'rec_hodnotenie', '5,0' ); }
	if ( '' === trim( (string) get_theme_mod( 'rec_pocet', '' ) ) ) { set_theme_mod( 'rec_pocet', '25' ); }

	$uz = get_posts( array( 'post_type' => 'recenzia', 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids' ) );
	if ( $uz ) { return; }

	$zoznam = array(
		array( 'Peter L.', 'rodič a člen klubu', 'publish', 'Klub Taekwondo môžem len odporučiť. Výborný klub pre deti aj dospelých. Ako rodič oceňujem trpezlivosť trénerov s deťmi, ich priateľský prístup a to, že kladú dôraz nielen na techniku, ale aj na disciplínu a slušnosť. Moje deti chodia na tréningy s radosťou a vidím, ako sa postupne zlepšujú.' ),
		array( 'Zuzana T.', 'rodič', 'publish', 'S klubom Ilyo Taekwondo máme dlhoročné pozitívne skúsenosti. Naše deti trénujú v klube už takmer 10 rokov. Okrem zlepšovania fyzickej kondície, pravidelné tréningy výrazne prispievajú k celkovému rozvoju ich osobnosti. Veľká vďaka patrí nielen hlavnému trénerovi klubu, ale aj pomocným trénerom a asistentom. Rozhodne odporúčam.' ),
		array( 'Peter Š.', 'rodič', 'publish', 'Náš syn navštevuje prípravku pre deti a bolo to veľmi dobré rozhodnutie prihlásiť ho do klubu. Pán tréner a jeho kolegovia to naozaj s deťmi vedia. Náš syn a aj jeho kamaráti v klube získavajú tréningom zdravú disciplínu a vzájomný rešpekt (čo v tejto dobe nie je samozrejmosť).' ),
		array( 'Dominika F.', 'rodič', 'draft', 'Syn chodí na taekwondo už rok. Sme veľmi spokojní. Výborný tréner a trénerka, priestranné priestory na počet detí, parkovanie. Ďakujem za takýto dobrý krúžok pre naše deti.' ),
		array( 'Dávid R.', '', 'draft', 'Klub na vysokej úrovni, čo sa týka výučby trénerov a prístupu. Kľud, aký vyžarujú tréneri, je neuveriteľný.' ),
	);
	foreach ( $zoznam as $i => $r ) {
		$id = wp_insert_post( array(
			'post_type'    => 'recenzia',
			'post_status'  => $r[2],
			'post_title'   => $r[0],
			'post_content' => $r[3],
			'menu_order'   => ( $i + 1 ) * 10,
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'ilyo_hviezdy', '5' );
			if ( $r[1] ) { update_post_meta( $id, 'ilyo_kto', $r[1] ); }
		}
	}
}, 20 );
