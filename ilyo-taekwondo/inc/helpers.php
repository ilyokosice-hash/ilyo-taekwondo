<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Hodnota z Prispôsobiť s predvolenou hodnotou. */
function ilyo_mod( $key ) {
	$defaults = ilyo_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/** Meta hodnota príspevku. */
function ilyo_meta( $key, $post_id = null ) {
	return get_post_meta( $post_id ? $post_id : get_the_ID(), 'ilyo_' . $key, true );
}

/** Dátum Y-m-d → 6. 12. 2026 */
function ilyo_date( $ymd, $with_year = true ) {
	if ( ! $ymd ) { return ''; }
	$t = strtotime( $ymd );
	if ( ! $t ) { return esc_html( $ymd ); }
	return $with_year ? date_i18n( 'j. n. Y', $t ) : date_i18n( 'j. n.', $t );
}

/** Skratka mesiaca, napr. „Jan“. */
function ilyo_mesiac_skratka( $ymd ) {
	$m = array( 'Jan', 'Feb', 'Mar', 'Apr', 'Máj', 'Jún', 'Júl', 'Aug', 'Sep', 'Okt', 'Nov', 'Dec' );
	$t = strtotime( (string) $ymd );
	return $t ? $m[ (int) date( 'n', $t ) - 1 ] : '';
}

/** Rozsah dátumov, napr. „9. – 10. 1. 2027“. */
function ilyo_rozsah( $od, $do = '' ) {
	$a = strtotime( (string) $od );
	$b = $do ? strtotime( (string) $do ) : 0;
	if ( ! $a ) { return ''; }
	if ( ! $b || $b <= $a ) { return ilyo_date( $od ); }
	if ( date( 'Y-m', $a ) === date( 'Y-m', $b ) ) { return date( 'j', $a ) . '. – ' . ilyo_date( $do ); }
	if ( date( 'Y', $a ) === date( 'Y', $b ) ) { return ilyo_date( $od, false ) . ' – ' . ilyo_date( $do ); }
	return ilyo_date( $od ) . ' – ' . ilyo_date( $do );
}

/** Koľko dní zostáva, napr. „o 3 dni“, „o 22 dní“, „zajtra“. */
function ilyo_za_dni( $ymd ) {
	$t = strtotime( (string) $ymd );
	if ( ! $t ) { return ''; }
	$n = (int) round( ( $t - strtotime( current_time( 'Y-m-d' ) ) ) / DAY_IN_SECONDS );
	if ( $n <= 0 ) { return 'dnes'; }
	if ( 1 === $n ) { return 'zajtra'; }
	return 'o ' . $n . ( $n < 5 ? ' dni' : ' dní' );
}

function ilyo_day_name( $ymd ) {
	$dni = array( 'nedeľa', 'pondelok', 'utorok', 'streda', 'štvrtok', 'piatok', 'sobota' );
	$t = strtotime( $ymd );
	return $t ? $dni[ (int) date( 'w', $t ) ] : '';
}

/** Iniciály z mena (bez titulov). */
function ilyo_initials( $name ) {
	$name  = preg_replace( '/\b(Ing|Mgr|Bc|PhDr|Dr|MUDr|PaedDr|RNDr|JUDr)\.\s*/u', '', $name );
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$out   = '';
	if ( $parts ) {
		$out .= mb_substr( $parts[0], 0, 1 );
		if ( count( $parts ) > 1 ) { $out .= mb_substr( end( $parts ), 0, 1 ); }
	}
	return mb_strtoupper( $out );
}

/** Text s červenou časťou: „ILYO Taekwondo *Košice*“ → Košice červeno. */
function ilyo_accent( $text ) {
	$text = esc_html( $text );
	return preg_replace( '/\*(.+?)\*/u', '<span>$1</span>', $text );
}

/** Farby opaskov pre tréningové skupiny. */
function ilyo_belt_colors() {
	return array(
		''         => '— bez prúžku —',
		'#f0f0f0'  => 'Biela',
		'#f5c518'  => 'Žltá',
		'#2e9e4f'  => 'Zelená',
		'#1d4ed8'  => 'Modrá',
		'#e0121b'  => 'Červená',
		'#15171c'  => 'Čierna',
	);
}

/** Farby kategórie podľa názvu skupiny: array( tmavšia, svetlejšia ). */
function ilyo_cat_colors( $name ) {
	$n = function_exists( 'mb_strtolower' ) ? mb_strtolower( $name ) : strtolower( $name );
	$map = array(
		'para'        => array( '#7b4fd8', '#eae3f9' ),
		'zápas'       => array( '#a50e16', '#f1d8da' ),
		'fitness'     => array( '#2a2f3a', '#dddedf' ),
		'kadet'       => array( '#1d4ed8', '#dbe3f9' ),
		'prípravka 2' => array( '#35a466', '#dff0e7' ),
		'prípravka'   => array( '#f2b335', '#fdf3df' ),
		'žiac'        => array( '#2b8fd6', '#ddedf8' ),
		'junior'      => array( '#e0121b', '#fad9db' ),
		'senior'      => array( '#e0121b', '#fad9db' ),
		'jun'         => array( '#e0121b', '#fad9db' ),
	);
	foreach ( $map as $k => $c ) {
		if ( false !== strpos( $n, $k ) ) { return $c; }
	}
	return null;
}

/** Odkaz na stránku tréningovej skupiny (Para vedie na stránku Para taekwondo). */
function ilyo_skupina_url( $post ) {
	$post = get_post( $post );
	if ( ! $post ) { return ''; }
	if ( preg_match( '/para/iu', $post->post_title ) && function_exists( 'ilyo_para_url' ) && ilyo_para_url() ) { return ilyo_para_url(); }
	return get_permalink( $post );
}

/** Fotka pre stránku skupiny: obrázok príspevku, inak klubová fotka podľa kategórie. */
function ilyo_skupina_foto( $post ) {
	$post = get_post( $post );
	if ( has_post_thumbnail( $post ) ) { return wp_get_attachment_image_url( get_post_thumbnail_id( $post ), 'large' ); }
	$n   = function_exists( 'mb_strtolower' ) ? mb_strtolower( $post->post_title ) : strtolower( $post->post_title );
	$map = array( 'para' => 'para', 'prípravka' => 'deti-trening', 'žiac' => 'deti-detail', 'kadet' => 'kop', 'zápas' => 'sparing', 'jun' => 'sparing', 'senior' => 'sparing', 'fitness' => 'kop' );
	$f   = 'deti-trening';
	foreach ( $map as $k => $v ) { if ( false !== strpos( $n, $k ) ) { $f = $v; break; } }
	return get_template_directory_uri() . '/assets/img/foto/' . $f . '.webp';
}

/** Dni a časy skupiny → zoznam „deň – čas“ (každý riadok jeden deň). */
function ilyo_casy_html( $txt ) {
	$lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $txt ) ) );
	if ( ! $lines ) { return ''; }
	$out = '<ul class="kt">';
	foreach ( $lines as $l ) {
		if ( preg_match( '/^(.*?)\s+(\d{1,2}[:.]\d{2}.*)$/u', $l, $m ) ) {
			$out .= '<li><b>' . esc_html( $m[1] ) . '</b><span>' . esc_html( $m[2] ) . '</span></li>';
		} else {
			$out .= '<li><b>' . esc_html( $l ) . '</b></li>';
		}
	}
	return $out . '</ul>';
}

/**
 * Kľúč kategórie podľa názvu, aby sa „Juniori/Seniori TKD“ z rozvrhu spárovalo
 * s kategóriou „Juniori a seniori“, „Seniori & Fitness“ s „Fitness TKD“ a pod.
 */
function ilyo_cat_key( $name ) {
	$n = function_exists( 'mb_strtolower' ) ? mb_strtolower( $name ) : strtolower( $name );
	if ( false !== strpos( $n, 'para' ) ) { return 'para'; }
	if ( false !== strpos( $n, 'zápas' ) ) { return 'zapas'; }
	if ( false !== strpos( $n, 'fitness' ) ) { return 'fitness'; }
	if ( false !== strpos( $n, 'kadet' ) ) { return 'kadeti'; }
	if ( preg_match( '/prípravka\s*(\d)/u', $n, $m ) ) { return 'pripravka' . $m[1]; }
	if ( false !== strpos( $n, 'žiac' ) ) { return 'ziaci'; }
	if ( preg_match( '/jun|senior/u', $n ) ) { return 'juniori'; }
	return trim( $n );
}

/**
 * Dni a časy na karte kategórie: pole „Dni a časy“ pri kategórii.
 * Ak je prázdne, použijú sa časy tejto skupiny z týždenného rozvrhu v Prispôsobiť.
 */
function ilyo_skupina_casy( $post ) {
	$post = get_post( $post );
	if ( ! $post ) { return ''; }
	$vlastne = trim( (string) ilyo_meta( 'casy', $post->ID ) );
	if ( '' !== $vlastne ) { return $vlastne; }
	$dni = array_flip( ilyo_dni() );
	$key = ilyo_cat_key( $post->post_title );
	$out = array();
	foreach ( ilyo_rozvrh_rows_mod() as $r ) {
		if ( ilyo_cat_key( $r[3] ) !== $key ) { continue; }
		$out[] = $dni[ $r[0] ] . ( '' !== $r[4] ? ' – ' . $r[4] : '' ) . ' ' . $r[1] . ' – ' . $r[2];
	}
	return implode( "\n", $out );
}

/** Celé názvy dní → skratky v rozvrhu. */
function ilyo_dni() {
	return array( 'Pondelok' => 'Po', 'Utorok' => 'Ut', 'Streda' => 'St', 'Štvrtok' => 'Št', 'Piatok' => 'Pi', 'Sobota' => 'So', 'Nedeľa' => 'Ne' );
}

/** Pole „Dni a časy“ (napr. „Pondelok – individuálny tréning 17:30 – 18:30“) → riadky rozvrhu. */
function ilyo_casy_rows( $txt, $label ) {
	$rows = array();
	$dni  = array();
	foreach ( ilyo_dni() as $cele => $skr ) { $dni[ mb_strtolower( $cele ) ] = $skr; $dni[ mb_strtolower( $skr ) ] = $skr; }
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $txt ) as $l ) {
		if ( ! preg_match( '/^\s*(\pL+)\.?\s*(?:[–-]\s*(.*?))?\s+(\d{1,2})[:.,](\d{2})\s*[–-]\s*(\d{1,2})[:.,](\d{2})\s*$/u', $l, $m ) ) { continue; }
		$d = mb_strtolower( $m[1] );
		if ( ! isset( $dni[ $d ] ) ) { continue; }
		$rows[] = array( $dni[ $d ], $m[3] . ':' . $m[4], $m[5] . ':' . $m[6], $label, trim( $m[2] ) );
	}
	return $rows;
}

/** Týždenný rozvrh tak, ako je zapísaný v Prispôsobiť. */
function ilyo_rozvrh_rows_mod() {
	$rows = array();
	$days = array_values( ilyo_dni() );
	foreach ( preg_split( '/\r\n|\r|\n/', (string) ilyo_mod( 'rozvrh' ) ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( count( $p ) < 3 || ! in_array( $p[0], $days, true ) ) { continue; }
		if ( ! preg_match( '/^(\d{1,2})[:.,](\d{2})\s*[-–]\s*(\d{1,2})[:.,](\d{2})$/u', $p[1], $m ) ) { continue; }
		$rows[] = array( $p[0], $m[1] . ':' . $m[2], $m[3] . ':' . $m[4], $p[2], isset( $p[3] ) ? $p[3] : '' );
	}
	return $rows;
}

/**
 * Týždenný rozvrh pre JS. Časy sa berú z kategórií (pole „Dni a časy“), takže ich stačí
 * upraviť na jednom mieste. Z rozvrhu v Prispôsobiť ostanú iba skupiny, ktoré v kategórii časy nemajú.
 */
function ilyo_rozvrh_rows() {
	$rows = array();
	$maju = array();
	foreach ( get_posts( array( 'post_type' => 'skupina', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $s ) {
		$r = ilyo_casy_rows( ilyo_meta( 'casy', $s->ID ), get_the_title( $s ) );
		if ( $r ) { $rows = array_merge( $rows, $r ); $maju[ ilyo_cat_key( $s->post_title ) ] = 1; }
	}
	foreach ( ilyo_rozvrh_rows_mod() as $r ) {
		if ( empty( $maju[ ilyo_cat_key( $r[3] ) ] ) ) { $rows[] = $r; }
	}
	$poradie = array_flip( array_values( ilyo_dni() ) );
	usort( $rows, function ( $a, $b ) use ( $poradie ) {
		$c = $poradie[ $a[0] ] - $poradie[ $b[0] ];
		return $c ? $c : strcmp( str_pad( $a[1], 5, '0', STR_PAD_LEFT ), str_pad( $b[1], 5, '0', STR_PAD_LEFT ) );
	} );
	return $rows;
}

/** Odkaz z Prispôsobiť alebo kotva. */
function ilyo_link( $key, $fallback = '#' ) {
	$v = ilyo_mod( $key );
	return $v ? $v : $fallback;
}

/** Predvolené menu, keď nie je priradené. */
function ilyo_fallback_menu() {
	// Poradie zodpovedá poradiu sekcií na úvodnej stránke.
	$items = array( 'O klube' => function_exists( 'ilyo_oklube_url' ) ? ilyo_oklube_url() : home_url( '/#top' ), 'Tréningy' => home_url( '/#treningy' ) );
	if ( function_exists( 'ilyo_poplatky_url' ) && ilyo_poplatky_url() ) { $items[ ilyo_mod( 'pop_title' ) ] = ilyo_poplatky_url(); }
	$items['Tréneri']  = home_url( '/#treneri' );
	$items['Kalendár'] = home_url( '/#turnaje' );
	if ( function_exists( 'ilyo_vys_url' ) && ilyo_vys_url() ) { $items['Výsledky'] = ilyo_vys_url(); }
	$items['Novinky'] = home_url( '/#novinky' );
	$items['Kontakt'] = home_url( '/#kontakt' );
	echo '<ul class="menu">';
	foreach ( $items as $label => $url ) {
		echo ilyo_nove_v_menu( '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>' ); // phpcs:ignore
	}
	echo '<li><a class="btn" href="' . esc_url( home_url( '/#zacat' ) ) . '">Prvý tréning zdarma</a></li>';
	echo '</ul>';
}

/** Dlaždica novinky. */
function ilyo_post_card( $big = false ) {
	$cat  = function_exists( 'ilyo_post_cat_name' ) ? ilyo_post_cat_name() : '';
	$has  = has_post_thumbnail();
	?>
	<a class="post tile<?php echo $big ? ' big' : ''; ?>" href="<?php the_permalink(); ?>"<?php echo get_the_ID() === ilyo_ma_nove() ? ' data-nove-karta' : ''; ?>>
		<div class="im<?php echo $has ? ' has-img' : ''; ?>"><?php if ( $has ) { the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => '' ) ); } ?></div>
		<div class="tx">
			<div class="meta"><?php if ( $cat ) : ?><span class="tag<?php echo $big ? ' r' : ''; ?>"><?php echo esc_html( $cat ); ?></span><?php endif; ?><?php echo esc_html( get_the_date( 'j. n. Y' ) ); ?></div>
			<h3><?php the_title(); ?></h3>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), $big ? 26 : 18 ) ); ?></p>
		</div>
	</a>
	<?php
}

/** Medaily turnaja. */
function ilyo_medals( $post_id ) {
	$g = (int) ilyo_meta( 'zlato', $post_id );
	$s = (int) ilyo_meta( 'striebro', $post_id );
	$b = (int) ilyo_meta( 'bronz', $post_id );
	if ( ! $g && ! $s && ! $b ) { return ''; }
	return '<div class="med" title="zlato / striebro / bronz"><i class="g">' . $g . '</i><i class="s">' . $s . '</i><i class="bz">' . $b . '</i></div>';
}

/**
 * Fotky telocvične zo sekcie Kde trénujeme (len vyplnené).
 *
 * @return array Zoznam [ 'full' => url, 'src' => url, 'srcset' => string, 'alt' => text ].
 */
function ilyo_kt_photos() {
	$out = array();
	for ( $i = 1; $i <= 6; $i++ ) {
		$url = ilyo_mod( "kt{$i}_img" );
		if ( ! $url ) { continue; }
		$cap = trim( (string) ilyo_mod( "kt{$i}_t" ) );
		$id  = attachment_url_to_postid( $url );
		$out[] = array(
			'full'   => $id ? wp_get_attachment_image_url( $id, 'large' ) : $url,
			'src'    => $id ? wp_get_attachment_image_url( $id, 'medium_large' ) : $url,
			'pos'    => function_exists( 'ilyo_ohnisko_css' ) ? ilyo_ohnisko_css( $id ) : '50% 40%',
			'srcset' => $id ? (string) wp_get_attachment_image_srcset( $id, 'large' ) : '',
			'cap'    => $cap,
			'alt'    => $cap ? $cap : 'Telocvičňa klubu, fotka ' . $i,
		);
	}
	return $out;
}
