<?php
/**
 * Časté otázky (FAQ): každá otázka je samostatná položka v menu Časté otázky.
 * Nadpis = otázka, text = odpoveď, Poradie = poradie na webe.
 * Na úvodnej stránke sa zobrazia ako rozbaľovacie otázky tesne pred Kontaktom.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	register_post_type( 'otazka', array(
		'labels'             => array_merge( ilyo_labels( 'Časté otázky', 'Otázka', 'otázku' ), array( 'all_items' => 'Všetky otázky' ) ),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => false, // jednoduchý editor, odpoveď je krátky text
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-editor-help',
		'supports'           => array( 'title', 'editor', 'page-attributes' ),
		'has_archive'        => false,
		'publicly_queryable' => false,
		'rewrite'            => false,
	) );
} );

add_filter( 'enter_title_here', function ( $t, $post ) {
	return 'otazka' === $post->post_type ? 'Otázka, napr. Od koľkých rokov môže dieťa začať?' : $t;
}, 10, 2 );

add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'otazka' !== $post->post_type ) { return; }
	echo '<p style="margin:14px 0 0;color:#50575e">Do textu nižšie napíšte odpoveď. Poradie na webe nastavíte vpravo v poli <b>Poradie</b> (menšie číslo = vyššie). Otázka sa na webe nezobrazí, kým nie je publikovaná.</p>';
} );

/* Stĺpec Poradie v zozname a radenie podľa neho */
add_filter( 'manage_otazka_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_poradie' => 'Poradie' ) + $c;
} );
add_action( 'manage_otazka_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_poradie' === $col ) { echo (int) get_post_field( 'menu_order', $id ); }
}, 10, 2 );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'otazka' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', 'menu_order' );
		$q->set( 'order', 'ASC' );
	}
} );

/** Odpoveď na otázku o veku (upravená vo verzii 1.22.1). */
const ILYO_FAQ_VEK = 'Naša najmladšia kategória sú deti od 4 do 6 rokov (Prípravka 1). Pri 4-ročných deťoch je dôležité, ako bude dieťa tréning zvládať. Preto je dobré vopred sa dohodnúť s trénerom a prebrať vek dieťaťa. Potom si dieťa vyskúša jeden tréning a tréner odporučí, či je na tréningy už spôsobilé.';

/** Publikované otázky v nastavenom poradí. */
function ilyo_faq() {
	static $f = null;
	if ( null === $f ) {
		$f = get_posts( array( 'post_type' => 'otazka', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	}
	return $f;
}

/** Odkaz na sekciu (prázdny, ak nie sú žiadne otázky). */
function ilyo_faq_url() {
	return ilyo_faq() ? home_url( '/#faq' ) : '';
}

/** Sekcia na úvodnej stránke. */
function ilyo_faq_sekcia() {
	$ff = ilyo_faq();
	if ( ! $ff ) { return; }
	$schema = array();
	?>
<section id="faq" class="faq">
	<div class="wrap fq">
		<div class="fq-h">
			<span class="kick"><?php echo esc_html( ilyo_mod( 'faq_kick' ) ); ?></span>
			<h2><?php echo esc_html( ilyo_mod( 'faq_title' ) ); ?></h2>
			<?php if ( ilyo_mod( 'faq_text' ) ) : ?><p><?php echo esc_html( ilyo_mod( 'faq_text' ) ); ?></p><?php endif; ?>
			<?php if ( ilyo_mod( 'phone' ) ) : ?><a class="btn" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', ilyo_mod( 'phone' ) ) ); ?>">Zavolať trénerovi</a><?php endif; ?>
			<?php if ( ilyo_mod( 'otazka_on' ) ) : ?><a class="more fq-ask" href="#opytat-sa">Opýtať sa písomne</a><?php endif; ?>
			<?php if ( function_exists( 'ilyo_rec_ma_sekciu' ) && ! ilyo_rec_ma_sekciu() ) : ?><p class="fq-rec"><a href="<?php echo esc_url( ilyo_rec_url() ); ?>" target="_blank" rel="noopener">Prečítajte si recenzie rodičov na Google →</a></p><?php endif; ?>
		</div>
		<div class="fq-l">
			<?php foreach ( $ff as $i => $q ) :
				$odp = wpautop( wp_kses_post( $q->post_content ) );
				$schema[] = array(
					'@type'          => 'Question',
					'name'           => get_the_title( $q ),
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $odp ) ),
				);
				?>
			<details class="fq-i"<?php echo 0 === $i ? ' open' : ''; ?>>
				<summary><?php echo esc_html( get_the_title( $q ) ); ?></summary>
				<div class="fq-a"><?php echo $odp; // phpcs:ignore ?></div>
			</details>
			<?php endforeach; ?>
			<?php if ( function_exists( 'ilyo_otazka_form' ) ) { ilyo_otazka_form(); } ?>
		</div>
	</div>
	<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ); ?></script>
</section>
	<?php
}

/* Odkaz „Časté otázky“ aj v päte, keď si stĺpec Klub skladáte sami vo Vzhľad › Menu. */
add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	if ( empty( $args->theme_location ) || 'pata-klub' !== $args->theme_location || ! ilyo_faq_url() || false !== strpos( $items, '#faq' ) ) { return $items; }
	return $items . '<li class="menu-item"><a href="' . esc_url( ilyo_faq_url() ) . '">Časté otázky</a></li>';
}, 10, 2 );

/** Úvodné otázky a odpovede (texty od Pavla, verzia 1.23.0). */
function ilyo_faq_zoznam() {
	$a    = function ( $url, $text ) { return $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>' : esc_html( $text ); };
	$tel  = ilyo_mod( 'phone' );
	$kon  = $tel ? ' (' . $a( 'tel:' . preg_replace( '/\s+/', '', $tel ), $tel ) . ')' : '';
	$pop  = function_exists( 'ilyo_poplatky_url' ) ? ilyo_poplatky_url() : '';
	return array(
		array( 'Od koľkých rokov môže dieťa začať?', ILYO_FAQ_VEK ),
		array(
			'Ako postupovať, keď chceme prísť vyskúšať tréning?',
			'Najlepšie je najprv sa ozvať trénerovi' . $kon . ', ktorý vám odporučí, kedy je najvhodnejšie prísť. Prvý tréning je zadarmo, môžete si ho vyskúšať alebo sa len pozrieť. Ak sa vám bude páčiť, tréner vám vysvetlí ďalší postup.',
		),
		array(
			'Čo si treba priniesť na prvý tréning?',
			'Stačí cvičebný úbor (tepláky, tričko) a niečo na pitie. Obuv netreba, cvičí sa naboso na tatami. Na presun zo šatne do telocvične si prineste šľapky.',
		),
		array(
			'Koľko sa u vás platí?',
			'Mesačný poplatok za tréningy je 60 €. Ak v danom mesiaci cvičia viacerí členovia rodiny (súrodenci alebo rodič s dieťaťom), majú rodinnú zľavu a platia 50 € na osobu. Ak cvičenec absolvuje v mesiaci 0 až 3 tréningy, platí len minimálny mesačný poplatok 20 €. Všetky poplatky a číslo účtu nájdete v ' . $a( $pop, 'cenníku klubu' ) . '.',
		),
		array(
			'Nie je taekwondo pre deti nebezpečné alebo nevhodné?',
			'Tréningy prebiehajú v špecializovanej telocvični s tatami pod vedením kvalifikovaných trénerov, preto je riziko úrazu nízke a určite nie väčšie ako pri iných športoch. Taekwondo, rovnako ako iné bojové umenia, je pre deti a mládež výborné nielen pre fyzickú prípravu a kondíciu, ale má veľký vplyv aj na celkový rozvoj osobnosti. Na tréningoch kladieme veľký dôraz na disciplínu, rešpekt a sebaovládanie.',
		),
		array(
			'Môžem začať cvičiť taekwondo, aj keď som nikdy netrénoval?',
			'Samozrejme. Tréningy majú spočiatku nižšiu intenzitu a zameriavajú sa na zlepšenie kondície a nácvik základných techník taekwonda.',
		),
		array(
			'Mám 30 a viac rokov. Nie som už na taekwondo starý?',
			'Nie, na bojové umenia nie je nikto starý. Cvičenci v zrelšom veku často dokážu lepšie pochopiť princípy a filozofiu taekwonda. Odporúčame kategóriu Fitness taekwondo, kde je tréning zameraný na celkové zlepšenie kondície, nácvik techník taekwonda a sebaobranu.',
		),
		array(
			'Aký je rozdiel medzi taekwondom a inými bojovými umeniami?',
			'Taekwondo je známe najmä vyspelými a atraktívnymi technikami kopov. Kopy sa síce nacvičujú aj v iných bojových umeniach, no systém výučby kopov je v taekwonde najprepracovanejší.',
		),
	);
}

/** Text porovnaný bez ohľadu na veľké písmená, HTML entity a medzery. */
function ilyo_faq_norm( $t ) {
	$t = html_entity_decode( wp_strip_all_tags( (string) $t ), ENT_QUOTES, 'UTF-8' );
	if ( class_exists( 'Normalizer' ) ) { $t = Normalizer::normalize( $t, Normalizer::FORM_C ); }
	return mb_strtolower( trim( preg_replace( '/\s+/u', ' ', $t ) ) );
}

/**
 * Jednorazovo (1.23.1): na webe nechá len otázky zo zoznamu vyššie.
 * Všetky ostatné otázky presunie do koša (dajú sa obnoviť) a chýbajúce pridá.
 * Beží pri najbližšom načítaní webu, netreba otvárať administráciu.
 * Ak sa niečo nepodarí, skúsi to znova (najviac 3-krát).
 */
add_action( 'init', function () {
	if ( get_option( 'ilyo_faq_v3_done' ) ) { return; }
	$pokus = (int) get_option( 'ilyo_faq_v3_pokus' );
	if ( $pokus >= 3 ) { return; }
	update_option( 'ilyo_faq_v3_pokus', $pokus + 1 );
	update_option( 'ilyo_faq_seed', 1 );
	update_option( 'ilyo_faq_seed_v2', 1 );

	$zoznam = ilyo_faq_zoznam();
	$nove   = array();
	foreach ( $zoznam as $i => $z ) { $nove[ ilyo_faq_norm( $z[0] ) ] = $i; }

	$mame = array();
	foreach ( get_posts( array( 'post_type' => 'otazka', 'numberposts' => -1, 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ) ) ) as $q ) {
		$k = ilyo_faq_norm( $q->post_title );
		if ( isset( $nove[ $k ] ) && ! isset( $mame[ $k ] ) && 'publish' === $q->post_status ) {
			$i = $nove[ $k ];
			$mame[ $k ] = 1;
			wp_update_post( array( 'ID' => $q->ID, 'post_title' => $zoznam[ $i ][0], 'post_content' => $zoznam[ $i ][1], 'menu_order' => ( $i + 1 ) * 10 ) );
		} else {
			wp_trash_post( $q->ID );
		}
	}
	foreach ( $zoznam as $i => $z ) {
		if ( isset( $mame[ ilyo_faq_norm( $z[0] ) ] ) ) { continue; }
		wp_insert_post( array(
			'post_type'    => 'otazka',
			'post_status'  => 'publish',
			'post_title'   => $z[0],
			'post_content' => $z[1],
			'menu_order'   => ( $i + 1 ) * 10,
		) );
	}

	$hotovo = get_posts( array( 'post_type' => 'otazka', 'numberposts' => -1, 'post_status' => 'publish' ) );
	if ( count( $hotovo ) === count( $zoznam ) ) { update_option( 'ilyo_faq_v3_done', 1 ); }
}, 20 );

/* Jednorazovo (1.24.4): ak bol nadpis sekcie uložený s pôvodným textom, zmení ho na nový. */
add_action( 'init', function () {
	if ( get_option( 'ilyo_faq_title_1244' ) ) { return; }
	update_option( 'ilyo_faq_title_1244', 1 );
	if ( 'Na čo sa rodičia pýtajú' === get_theme_mod( 'faq_title' ) ) { set_theme_mod( 'faq_title', 'Na čo sa nás pýtate' ); }
} );
