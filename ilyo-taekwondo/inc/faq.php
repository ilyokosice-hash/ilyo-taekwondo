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

/* Jednorazovo (1.22.1): ak je odpoveď o veku ešte pôvodná z 1.22.0, nahradí ju novou. */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_faq_vek_1221' ) ) { return; }
	update_option( 'ilyo_faq_vek_1221', 1 );
	foreach ( get_posts( array( 'post_type' => 'otazka', 'numberposts' => -1, 'post_status' => 'any' ) ) as $q ) {
		if ( 0 === strpos( $q->post_content, 'Deti prijímame už od 4 rokov do skupiny Prípravka 1.' ) ) {
			wp_update_post( array( 'ID' => $q->ID, 'post_content' => ILYO_FAQ_VEK ) );
		}
	}
}, 5 );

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

/** Pri prvom otvorení administrácie po aktualizácii vytvorí úvodné otázky. */
add_action( 'admin_init', function () {
	if ( get_option( 'ilyo_faq_seed' ) || ! current_user_can( 'edit_posts' ) ) { return; }
	update_option( 'ilyo_faq_seed', 1 );
	if ( get_posts( array( 'post_type' => 'otazka', 'numberposts' => 1, 'post_status' => 'any' ) ) ) { return; }

	$a = function ( $url, $text ) { return $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>' : esc_html( $text ); };
	$tel   = ilyo_mod( 'phone' );
	$mail  = ilyo_mod( 'email' );
	$kon   = trim( ( $tel ? $a( 'tel:' . preg_replace( '/\s+/', '', $tel ), $tel ) : '' ) . ( $tel && $mail ? ' alebo ' : '' ) . ( $mail ? $a( 'mailto:' . $mail, $mail ) : '' ) );
	$pop   = function_exists( 'ilyo_poplatky_url' ) ? ilyo_poplatky_url() : '';
	$prih  = function_exists( 'ilyo_prihlaska_url' ) ? ilyo_prihlaska_url() : '';
	$para  = function_exists( 'ilyo_para_url' ) ? ilyo_para_url() : '';
	$adr   = ilyo_mod( 'gym' ) ? ilyo_mod( 'gym' ) : 'Popradská 1, Košice';
	$fam   = function_exists( 'ilyo_pipe_rows' ) ? ilyo_pipe_rows( ilyo_mod( 'pop_family' ) ) : array();
	$famt  = $fam ? ' Rodiny majú zľavu: ' . implode( ', ', array_map( function ( $r ) { return $r[0] . ' ' . $r[1]; }, $fam ) ) . '.' : '';

	$zoznam = array(
		array(
			'Od koľkých rokov môže dieťa začať?',
			ILYO_FAQ_VEK,
		),
		array(
			'Je prvý tréning naozaj zadarmo?',
			'Áno. Prvý tréning je zadarmo a netreba naň žiadne skúsenosti ani registráciu vopred. Dieťa si taekwondo vyskúša a až potom sa rozhodnete, či chce pokračovať.',
		),
		array(
			'Ako sa prihlásiť na prvý tréning?',
			'Zavolajte alebo napíšte trénerovi' . ( $kon ? ' (' . $kon . ')' : '' ) . '. Poradí vám vhodnú skupinu a čas, kedy prísť. Ak sa tréning páči, vyplníte krátku ' . $a( $prih, 'prihlášku do klubu' ) . '.',
		),
		array(
			'Čo si priniesť na prvý tréning?',
			'Stačia tepláky, tričko, šľapky do šatne a niečo na pitie. Cvičí sa naboso na tatami. Príďte aspoň 10 minút pred začiatkom tréningu, aby ste sa stihli v pokoji prezliecť a zoznámiť s trénerom.',
		),
		array(
			'Kedy a kde sú tréningy?',
			'Všetky tréningy sú v našej telocvični s tatami: ' . esc_html( $adr ) . '. Presné časy každej skupiny nájdete v ' . $a( home_url( '/#treningy' ), 'týždennom rozvrhu tréningov' ) . '. Počas sviatkov a turnajov sa rozvrh môže zmeniť, zmeny uverejňujeme v oznamoch.',
		),
		array(
			'Koľko stojí členstvo v klube?',
			'Mesačný poplatok je ' . esc_html( ilyo_mod( 'pop_m_price' ) ) . '.' . esc_html( $famt ) . ' Raz ročne sa platí členský poplatok do Športového klubu polície a cvičenci, ktorí idú na súťaže alebo skúšky, platia aj ročný poplatok do Slovenskej asociácie taekwondo WT. Všetky sumy a číslo účtu nájdete v ' . $a( $pop, 'cenníku klubu' ) . '.',
		),
		array(
			'Čo ak dieťa v niektorom mesiaci nemôže chodiť?',
			'Ak cvičenec v mesiaci absolvuje najviac 3 tréningy, platí sa len minimálny mesačný poplatok ' . esc_html( ilyo_mod( 'pop_min_price' ) ) . '. Rovnako sa platí aj cez letné prázdniny v júli a auguste. Ak chcete s tréningami skončiť, dajte nám vopred vedieť a zrušíme registráciu.',
		),
		array(
			'Môžu trénovať aj dospelí a rodičia?',
			'Áno. Pre dospelých máme skupiny Juniori a seniori (od 14 rokov) a Fitness TKD (od 18 rokov) zamerané na kondíciu a sebaobranu. Ak trénuje rodič spolu s dieťaťom, platí rodinná zľava.',
		),
		array(
			'Môžu u vás trénovať aj ľudia s hendikepom?',
			'Áno. Od roku 2018 trénujeme aj športovcov s mentálnym či telesným hendikepom v skupine ' . $a( $para, 'Para taekwondo' ) . '. Ozvite sa trénerovi a spoločne nájdeme vhodný tréning.',
		),
	);
	foreach ( $zoznam as $i => $z ) {
		wp_insert_post( array(
			'post_type'    => 'otazka',
			'post_status'  => 'publish',
			'post_title'   => $z[0],
			'post_content' => $z[1],
			'menu_order'   => ( $i + 1 ) * 10,
		) );
	}
} );
