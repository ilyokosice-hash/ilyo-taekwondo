<?php
/**
 * Stránka Novinky (zoznam všetkých článkov) a drobnosti okolo noviniek.
 *
 * Úvodná stránka webu je šablóna front-page.php, preto WordPress nemá kde
 * ukázať zoznam všetkých článkov a odkaz „Všetky novinky“ viedol späť na úvod.
 * Téma si preto sama vytvorí stránku /novinky/ so zoznamom článkov.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** ID stránky Novinky (vytvorí sa sama). */
function ilyo_nov_page_id() {
	$id = (int) get_option( 'ilyo_nov_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_nov_page_done' ) ) { return; }
	$p  = get_page_by_path( 'novinky' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Novinky', 'post_name' => 'novinky', 'post_content' => '' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_nov_page', (int) $id ); update_option( 'ilyo_nov_page_done', 1 ); }
} );

/** Adresa zoznamu všetkých noviniek. */
function ilyo_novinky_url() {
	if ( ilyo_mod( 'url_novinky' ) ) { return ilyo_mod( 'url_novinky' ); }
	if ( get_option( 'page_for_posts' ) ) { return get_permalink( get_option( 'page_for_posts' ) ); }
	$id = ilyo_nov_page_id();
	return $id ? get_permalink( $id ) : home_url( '/' );
}

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_nov_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-novinky.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

/**
 * Kategória, ktorá sa má ukázať na karte novinky. Predvolená kategória
 * („Nezaradené“) sa nezobrazuje, nič čitateľovi nehovorí.
 */
function ilyo_post_cat_name() {
	$def = (int) get_option( 'default_category' );
	foreach ( get_the_category() as $c ) {
		if ( (int) $c->term_id !== $def && ! in_array( $c->slug, array( 'nezaradene', 'uncategorized' ), true ) ) { return $c->name; }
	}
	return '';
}

/** Je zverejnený aspoň jeden oznam? (Inak odkaz na prázdnu stránku Oznamy nemá zmysel.) */
function ilyo_ma_oznamy() {
	$n = wp_count_posts( 'oznam' );
	return $n && ! empty( $n->publish );
}

/** ID najnovšej novinky, ak pribudla za posledných X dní, inak 0. (Prispôsobiť › Odkazy, 0 dní = vypnuté) */
function ilyo_ma_nove() {
	static $id = null;
	if ( null !== $id ) { return $id; }
	$dni = absint( ilyo_mod( 'nove_dni' ) );
	$ids = $dni ? get_posts( array(
		'post_type'   => 'post',
		'post_status' => 'publish',
		'numberposts' => 1,
		'fields'      => 'ids',
		'date_query'  => array( array( 'after' => $dni . ' days ago' ) ),
	) ) : array();
	$id  = $ids ? (int) $ids[0] : 0;
	return $id;
}

/**
 * Tlačidlo mobilného menu. Čas najnovšej novinky je v data-nove. Prehliadač si
 * pamätá čas poslednej prečítanej novinky a štítok ukáže, len keď je tu novšia.
 * Skript je hneď za tlačidlom, aby štítok pri načítaní nepreblikol.
 */
function ilyo_burger() {
	$id = ilyo_ma_nove();
	if ( ! $id ) {
		echo '<button class="burger" aria-label="Menu" aria-expanded="false">☰</button>';
		return;
	}
	echo '<button class="burger ma-nove" aria-label="Menu, pribudla novinka" aria-expanded="false" data-nove="' . (int) get_post_time( 'U', true, $id ) . '"' . ( is_single( $id ) ? ' data-nove-otvorena' : '' ) . '>☰</button>';
	?>
	<script>
	(function () {
		var b = document.querySelector('.burger'), t = +b.getAttribute('data-nove'), K = 'ilyo_novinka', tu = false;
		function stav() {
			var p = tu;
			try { p = p || +localStorage.getItem(K) >= t; } catch (e) {}
			document.documentElement.classList.toggle('nove-precitane', p);
			b.setAttribute('aria-label', p ? 'Menu' : 'Menu, pribudla novinka');
			return p;
		}
		window.ilyoNovePrecitane = function () {
			tu = true;
			try { if (!(+localStorage.getItem(K) >= t)) { localStorage.setItem(K, t); } } catch (e) {}
			stav();
		};
		if (b.hasAttribute('data-nove-otvorena')) { window.ilyoNovePrecitane(); } else { stav(); }
		window.addEventListener('pageshow', stav);
		window.addEventListener('storage', stav);
	})();
	</script>
	<?php
}

/** K položke Novinky v menu pridá štítok „Nové“. */
function ilyo_nove_v_menu( $html ) {
	if ( ! ilyo_ma_nove() ) { return $html; }
	return preg_replace( '~(<a\b[^>]*>\s*Novinky)(\s*</a>)~', '$1 <span class="nove">Nové</span>$2', $html, 1 );
}

add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	return isset( $args->theme_location ) && 'hlavne' === $args->theme_location ? ilyo_nove_v_menu( $items ) : $items;
}, 99, 2 );
