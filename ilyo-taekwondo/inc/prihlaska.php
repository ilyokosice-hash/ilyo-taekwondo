<?php
/**
 * Prihláška nových členov.
 *
 * - Stránka „Prihláška“ (/prihlaska/) sa vytvorí sama, formulár je v šablóne page-prihlaska.php.
 * - Odoslaná prihláška sa uloží do administrácie (menu Prihlášky) a príde e-mailom klubu.
 * - Prihlásený dostane potvrdenie e-mailom (aj zákonný zástupca).
 * - Texty a e-mail, kam chodia prihlášky: Vzhľad › Prispôsobiť › ILYO – obsah stránky › Prihláška.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Predvolené texty. */
function ilyo_prih_defaults() {
	return array(
		'prih_title' => 'Prihláška',
		'prih_kick'  => 'Nový člen klubu',
		'prih_intro' => 'Vyplňte krátku prihlášku a ozveme sa vám s ďalšími informáciami. Za dieťa (osobu mladšiu ako 18 rokov) vypĺňa prihlášku rodič alebo iný zákonný zástupca.',
		'prih_email' => '',
		'prih_gdpr'  => 'Súhlasím so spracovaním osobných údajov z tejto prihlášky Športovým klubom polície – ILYO Taekwondo Košice na účely prihlásenia a vedenia evidencie členov klubu.',
		'prih_platby' => 'Oboznámil(a) som sa s poplatkami a platobnými podmienkami klubu a súhlasím s nimi.',
		'prih_zz'    => 'Za osobu mladšiu ako 18 rokov udeľuje oba súhlasy jej zákonný zástupca.',
		'prih_ok'    => 'Ďakujeme, prihláška bola odoslaná. Ozveme sa vám čo najskôr. Potvrdenie sme vám poslali aj e-mailom.',
		'prih_mail'  => 'Ďakujeme za prihlášku do ŠKP ILYO Taekwondo Košice. Ozveme sa vám čo najskôr s ďalšími informáciami. Ak máte otázky, odpovedzte na tento e-mail.',
	);
}

/** Nové texty súhlasov: ak bol v Prispôsobiť uložený pôvodný text bez zmien, použije sa nový. */
add_action( 'init', function () {
	if ( get_theme_mod( 'prih_gdpr' ) === 'Súhlasím so spracovaním uvedených osobných údajov Športovým klubom polície ILYO Taekwondo Košice na účely prihlásenia a evidencie člena klubu. Za osobu mladšiu ako 18 rokov udeľuje súhlas jej zákonný zástupca.' ) { remove_theme_mod( 'prih_gdpr' ); }
} );

/** Polia pre Prispôsobiť (pridané do panelu ILYO v customizer.php). */
function ilyo_prih_fields() {
	return array(
		'prih_title' => array( 'Nadpis stránky', 'text' ),
		'prih_kick'  => array( 'Malý nadpis nad nadpisom', 'text' ),
		'prih_intro' => array( 'Úvodný text nad formulárom', 'textarea' ),
		'prih_email' => array( 'Kam posielať prihlášky (e-mail)', 'text', 'Nechajte prázdne – použije sa e-mail z časti Kontakt. Viac adries oddeľte čiarkou. Všetky prihlášky nájdete aj v menu Prihlášky v administrácii.' ),
		'prih_gdpr'  => array( 'Text súhlasu so spracovaním osobných údajov', 'textarea', 'Ak máte nastavenú stránku Ochrana osobných údajov (Nastavenia › Súkromie), odkaz na ňu sa pridá automaticky.' ),
		'prih_platby' => array( 'Text súhlasu s poplatkami a platobnými podmienkami', 'textarea', 'Odkaz na stránku Poplatky sa pridá automaticky. Prázdne pole = políčko sa nezobrazí.' ),
		'prih_zz'    => array( 'Poznámka pod súhlasmi (zákonný zástupca)', 'text' ),
		'prih_ok'    => array( 'Poďakovanie po odoslaní', 'textarea' ),
		'prih_mail'  => array( 'Text potvrdzujúceho e-mailu pre prihláseného', 'textarea' ),
	);
}

/* ---------- Stránka Prihláška ---------- */

function ilyo_prih_page_id() {
	$id = (int) get_option( 'ilyo_prih_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_prih_page_done' ) ) { return; }
	$p  = get_page_by_path( 'prihlaska' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Prihláška', 'post_name' => 'prihlaska', 'post_content' => '' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_prih_page', (int) $id ); update_option( 'ilyo_prih_page_done', 1 ); }
} );

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_prih_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-prihlaska.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

add_filter( 'document_title_parts', function ( $parts ) {
	$id = ilyo_prih_page_id();
	if ( $id && is_page( $id ) ) { $parts['title'] = ilyo_mod( 'prih_title' ); }
	return $parts;
} );

add_action( 'wp_enqueue_scripts', function () {
	$id = ilyo_prih_page_id();
	if ( ! $id || ! is_page( $id ) ) { return; }
	wp_enqueue_style( 'ilyo-prihlaska', ILYO_URI . '/assets/css/prihlaska.css', array( 'ilyo-main' ), ILYO_VER );
	wp_enqueue_script( 'ilyo-prihlaska', ILYO_URI . '/assets/js/prihlaska.js', array(), ILYO_VER, true );
} );

/* Stránka s formulárom sa nemá ukladať do cache (každé zobrazenie má vlastný časový údaj proti spamu). */
add_action( 'template_redirect', function () {
	$id = ilyo_prih_page_id();
	if ( $id && is_page( $id ) ) { nocache_headers(); if ( ! defined( 'DONOTCACHEPAGE' ) ) { define( 'DONOTCACHEPAGE', true ); } }
}, 1 );

/**
 * Odkaz na prihlášku, voliteľne s predvyplnenou kategóriou.
 *
 * @param WP_Post|int|null $skupina Tréningová skupina.
 */
function ilyo_prihlaska_url( $skupina = null ) {
	$id = ilyo_prih_page_id();
	if ( ! $id ) { return ''; }
	$url = get_permalink( $id );
	$s   = $skupina ? get_post( $skupina ) : null;
	if ( $s && ilyo_prih_je_para( $s ) ) { return ''; } // Na Para taekwondo sa cez web neprihlasuje.
	if ( $s && 'skupina' === $s->post_type ) { $url = add_query_arg( 'kategoria', $s->post_name, $url ); }
	return $url . '#formular';
}

/** Je skupina Para taekwondo? Na Para TKD sa cez web neprihlasuje (rozhodol Pavel 21. 12. 2026). */
function ilyo_prih_je_para( $s ) {
	$s = get_post( $s );
	return $s && preg_match( '/para/iu', $s->post_title );
}

/** Skupiny, do ktorých sa dá prihlásiť cez formulár (bez Para taekwondo). */
function ilyo_prih_skupiny() {
	return array_values( array_filter( get_posts( array( 'post_type' => 'skupina', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ), function ( $s ) { return ! ilyo_prih_je_para( $s ); } ) );
}

/* ---------- Uloženie v administrácii ---------- */

add_action( 'init', function () {
	register_post_type( 'prihlaska', array(
		'labels'          => array(
			'name'          => 'Prihlášky',
			'singular_name' => 'Prihláška',
			'menu_name'     => 'Prihlášky',
			'all_items'     => 'Všetky prihlášky',
			'edit_item'     => 'Prihláška',
			'search_items'  => 'Hľadať prihlášky',
			'not_found'     => 'Zatiaľ žiadne prihlášky',
			'not_found_in_trash' => 'V koši nič nie je',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'show_in_rest'    => false,
		'menu_position'   => 4,
		'menu_icon'       => 'dashicons-id-alt',
		'supports'        => array( 'title' ),
		'capability_type' => 'page',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
		'description'     => 'Prihlášky nových členov z formulára na webe.',
	) );
} );

/** Polia prihlášky: kľúč => popis. */
function ilyo_prih_labels() {
	return array(
		'meno'      => 'Meno a priezvisko',
		'narodenie' => 'Dátum narodenia',
		'vek'       => 'Vek',
		'kategoria' => 'Kategória',
		'email'     => 'E-mail',
		'telefon'   => 'Telefón',
		'zz_email'  => 'E-mail zákonného zástupcu',
		'poznamka'  => 'Poznámka',
		'suhlas'    => 'Súhlas so spracovaním osobných údajov',
		'platby'    => 'Súhlas s poplatkami a platobnými podmienkami',
	);
}

add_filter( 'manage_prihlaska_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Meno a priezvisko', 'ilyo_kat' => 'Kategória', 'ilyo_nar' => 'Narodenie (vek)', 'ilyo_kontakt' => 'Kontakt', 'date' => 'Prijatá' );
} );
add_action( 'manage_prihlaska_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_kat' === $col ) { echo esc_html( ilyo_meta( 'kategoria', $id ) ); if ( ilyo_meta( 'spam', $id ) ) { echo '<br><small style="color:#b32d2e">skontrolovať – možný spam</small>'; } }
	if ( 'ilyo_nar' === $col ) { echo esc_html( ilyo_date( ilyo_meta( 'narodenie', $id ) ) . ' (' . ilyo_meta( 'vek', $id ) . ')' ); }
	if ( 'ilyo_kontakt' === $col ) {
		foreach ( array( 'email' => '', 'zz_email' => 'zák. zástupca: ', 'telefon' => '' ) as $k => $pre ) {
			$v = ilyo_meta( $k, $id );
			if ( ! $v ) { continue; }
			$href = 'telefon' === $k ? 'tel:' . preg_replace( '/[^\d+]/', '', $v ) : 'mailto:' . $v;
			echo esc_html( $pre ) . '<a href="' . esc_attr( $href ) . '">' . esc_html( $v ) . '</a><br>';
		}
	}
}, 10, 2 );

/* Detail prihlášky (len na čítanie). */
add_action( 'add_meta_boxes_prihlaska', function () {
	remove_meta_box( 'submitdiv', 'prihlaska', 'side' );
	add_meta_box( 'ilyo_prih_detail', 'Údaje z prihlášky', function ( $post ) {
		echo '<table class="widefat striped" style="border:0"><tbody>';
		foreach ( ilyo_prih_labels() as $k => $label ) {
			$v = ilyo_meta( $k, $post->ID );
			if ( 'narodenie' === $k ) { $v = ilyo_date( $v ); }
			if ( '' === (string) $v ) { $v = '—'; }
			echo '<tr><th style="width:240px">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $v ) ) . '</td></tr>';
		}
		echo '<tr><th>Prijatá</th><td>' . esc_html( get_the_date( 'j. n. Y H:i', $post ) ) . '</td></tr>';
		if ( ilyo_meta( 'mail', $post->ID ) ) { echo '<tr><th>E-maily</th><td>' . nl2br( esc_html( ilyo_meta( 'mail', $post->ID ) ) ) . '</td></tr>'; }
		if ( ilyo_meta( 'spam', $post->ID ) ) { echo '<tr><th>Kontrola</th><td>Prihláška bola odoslaná nezvyčajne (veľmi rýchlo alebo automatickým vyplnením). Skontrolujte, či je skutočná.</td></tr>'; }
		echo '</tbody></table>';
		echo '<p><a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=prihlaska' ) ) . '">← Späť na všetky prihlášky</a> ';
		echo '<a class="button-link-delete" style="margin-left:12px" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">Presunúť do koša</a></p>';
	}, 'prihlaska', 'normal', 'high' );
} );
add_action( 'admin_head-post.php', function () {
	if ( 'prihlaska' === get_post_type() ) { echo '<style>#titlediv #title{pointer-events:none;background:#f6f7f7}</style>'; }
} );

/* Export do CSV (otvorí sa v Exceli). */
add_action( 'restrict_manage_posts', function ( $pt ) {
	if ( 'prihlaska' !== $pt ) { return; }
	echo '<a class="button" style="margin-left:6px" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ilyo_prih_csv' ), 'ilyo_prih_csv' ) ) . '">Stiahnuť všetky (Excel / CSV)</a>';
} );

/**
 * Kopírovať pre evidenciu: skopíruje prihlášky ako text, ktorý sa vloží v klubovej evidencii
 * (Športovci › Prihlášky z webu). Evidencia sama spozná, kto v nej už je.
 */
function ilyo_prih_export_text() {
	$posts = get_posts( array( 'post_type' => 'prihlaska', 'numberposts' => 300, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC' ) );
	$out   = array();
	foreach ( $posts as $p ) {
		$out[] = array(
			'id'        => 'web' . $p->ID,
			'prijata'   => get_the_date( 'Y-m-d', $p ),
			'meno'      => (string) ilyo_meta( 'meno', $p->ID ),
			'narodenie' => (string) ilyo_meta( 'narodenie', $p->ID ),
			'kategoria' => (string) ilyo_meta( 'kategoria', $p->ID ),
			'email'     => (string) ilyo_meta( 'email', $p->ID ),
			'telefon'   => (string) ilyo_meta( 'telefon', $p->ID ),
			'zz_email'  => (string) ilyo_meta( 'zz_email', $p->ID ),
			'poznamka'  => (string) ilyo_meta( 'poznamka', $p->ID ),
		);
	}
	return 'ILYO-PRIHLASKY ' . wp_json_encode( array( 'v' => 1, 'prihlasky' => $out ), JSON_UNESCAPED_UNICODE );
}
add_action( 'restrict_manage_posts', function ( $pt ) {
	if ( 'prihlaska' !== $pt || ! current_user_can( 'edit_pages' ) ) { return; }
	echo '<button type="button" class="button button-primary" id="ilyo-prih-copy" style="margin-left:6px" title="Skopíruje prihlášky na vloženie do klubovej evidencie">Kopírovať pre evidenciu</button>';
	echo '<textarea id="ilyo-prih-data" readonly hidden style="position:absolute;left:-9999px">' . esc_textarea( ilyo_prih_export_text() ) . '</textarea>';
}, 11 );
add_action( 'admin_footer-edit.php', function () {
	if ( 'prihlaska' !== get_current_screen()->post_type ) { return; }
	?>
	<script>
	(function () {
		var b = document.getElementById('ilyo-prih-copy'), t = document.getElementById('ilyo-prih-data');
		if (!b || !t) { return; }
		function ok() { b.textContent = 'Skopírované ✓ – v evidencii otvor Športovci › Prihlášky z webu a vlož'; setTimeout(function () { b.textContent = 'Kopírovať pre evidenciu'; }, 6000); }
		function zalozne() { t.hidden = false; t.select(); var r = false; try { r = document.execCommand('copy'); } catch (e) {} t.hidden = true; if (r) { ok(); } else { window.prompt('Skopírujte tento text (Ctrl+C / Cmd+C):', t.value); } }
		b.addEventListener('click', function () {
			if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(t.value).then(ok, zalozne); } else { zalozne(); }
		});
	})();
	</script>
	<?php
} );
add_action( 'admin_post_ilyo_prih_csv', function () {
	if ( ! current_user_can( 'edit_pages' ) ) { wp_die( 'Nemáte oprávnenie.' ); }
	check_admin_referer( 'ilyo_prih_csv' );
	$posts = get_posts( array( 'post_type' => 'prihlaska', 'numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC' ) );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=prihlasky-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" ); // aby Excel spoznal diakritiku
	$labels = ilyo_prih_labels();
	fputcsv( $out, array_merge( array( 'Prijatá' ), array_values( $labels ) ), ';' );
	foreach ( $posts as $p ) {
		$row = array( get_the_date( 'j. n. Y H:i', $p ) );
		foreach ( array_keys( $labels ) as $k ) {
			$v = (string) ilyo_meta( $k, $p->ID );
			if ( 'narodenie' === $k ) { $v = ilyo_date( $v ); }
			if ( preg_match( '/^[=+\-@]/', $v ) ) { $v = "'" . $v; } // ochrana pred vzorcami v Exceli
			$row[] = $v;
		}
		fputcsv( $out, $row, ';' );
	}
	fclose( $out );
	exit;
} );

/* ---------- Spracovanie formulára ---------- */

/** Vek v rokoch z dátumu Y-m-d (alebo -1 pri chybe). */
function ilyo_prih_vek( $ymd ) {
	$d = DateTime::createFromFormat( '!Y-m-d', (string) $ymd, wp_timezone() );
	if ( ! $d || $d->format( 'Y-m-d' ) !== $ymd ) { return -1; }
	$dnes = new DateTime( 'today', wp_timezone() );
	if ( $d > $dnes ) { return -1; }
	return (int) $d->diff( $dnes )->y;
}

/** Podpis časového údaju (ochrana proti robotom bez cookies). */
function ilyo_prih_token( $t ) {
	return $t . '.' . substr( wp_hash( 'ilyo_prih|' . $t ), 0, 16 );
}

/** Výsledok spracovania pre šablónu: [ 'errors' => [], 'data' => [] ]. */
$GLOBALS['ilyo_prih_state'] = array( 'errors' => array(), 'data' => array() );

add_action( 'template_redirect', function () {
	$id = ilyo_prih_page_id();
	if ( ! $id || ! is_page( $id ) || 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['ilyo_prihlaska'] ) ) { return; } // phpcs:ignore

	$in = function ( $k ) { return isset( $_POST[ $k ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) ) : ''; }; // phpcs:ignore
	$d  = array(
		'meno'      => $in( 'meno' ),
		'narodenie' => $in( 'narodenie' ),
		'kategoria' => $in( 'kategoria' ),
		'email'     => sanitize_email( $in( 'email' ) ),
		'telefon'   => $in( 'telefon' ),
		'zz_email'  => sanitize_email( $in( 'zz_email' ) ),
		'poznamka'  => isset( $_POST['poznamka'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['poznamka'] ) ) ) : '', // phpcs:ignore
		'suhlas'    => ! empty( $_POST['suhlas'] ), // phpcs:ignore
		'platby'    => ! empty( $_POST['platby'] ), // phpcs:ignore
	);
	$e = array();

	// Ochrana proti robotom: skryté pole musí zostať prázdne a od zobrazenia musia prejsť aspoň 3 sekundy.
	$tok = $in( 'ilyo_t' );
	$t   = (int) strtok( $tok, '.' );
	// Neplatný (podvrhnutý) údaj = robot, prihlášku zahodíme. Vyplnené skryté pole alebo príliš rýchle odoslanie
	// prihlášku neodmietne (mohol to spôsobiť automatický doplňovač v prehliadači), len ju označí na kontrolu.
	$bot  = ! $t || ilyo_prih_token( $t ) !== $tok;
	$spam = '' !== $in( 'ilyo_hp' ) || '' !== $in( 'web' ) || time() - $t < 3;
	if ( $bot ) {
		wp_safe_redirect( add_query_arg( 'odoslane', 1, get_permalink( $id ) ) . '#formular', 303 );
		exit;
	}
	if ( time() - $t > DAY_IN_SECONDS ) { $e['_'] = 'Formulár bol otvorený príliš dlho. Skontrolujte údaje a odošlite ho, prosím, znova.'; }

	if ( mb_strlen( $d['meno'] ) < 3 || ! preg_match( '/\S+\s+\S+/u', $d['meno'] ) ) { $e['meno'] = 'Napíšte meno aj priezvisko.'; }
	$vek = ilyo_prih_vek( $d['narodenie'] );
	if ( $vek < 0 || $vek > 110 ) { $e['narodenie'] = 'Zadajte platný dátum narodenia.'; }
	$mlady = $vek >= 0 && $vek < 18;
	if ( $mlady ) {
		if ( ! is_email( $d['zz_email'] ) ) { $e['zz_email'] = 'Pri osobe mladšej ako 18 rokov je e-mail zákonného zástupcu povinný.'; }
		if ( '' !== $in( 'email' ) && ! is_email( $d['email'] ) ) { $e['email'] = 'E-mail nie je v správnom tvare.'; }
	} else {
		if ( ! is_email( $d['email'] ) ) { $e['email'] = 'Zadajte e-mail v správnom tvare.'; }
		$d['zz_email'] = '';
	}
	$cislic = strlen( preg_replace( '/\D/', '', $d['telefon'] ) );
	if ( $cislic < 9 || $cislic > 15 || ! preg_match( '/^[\d\s+()\/.-]+$/', $d['telefon'] ) ) { $e['telefon'] = 'Zadajte telefónne číslo, napr. 0905 123 456.'; }
	$kat_ok = '' !== $d['kategoria'] && ( 'Neviem, poraďte mi' === $d['kategoria'] || in_array( $d['kategoria'], wp_list_pluck( ilyo_prih_skupiny(), 'post_title' ), true ) );
	if ( ! $kat_ok ) { $e['kategoria'] = 'Vyberte kategóriu.'; }
	if ( mb_strlen( $d['poznamka'] ) > 2000 ) { $d['poznamka'] = mb_substr( $d['poznamka'], 0, 2000 ); }
	if ( ! $d['suhlas'] ) { $e['suhlas'] = 'Bez súhlasu so spracovaním osobných údajov nemôžeme prihlášku prijať.'; }
	if ( ilyo_mod( 'prih_platby' ) && ! $d['platby'] ) { $e['platby'] = 'Bez súhlasu s poplatkami a platobnými podmienkami nemôžeme prihlášku prijať.'; }

	// Najviac 10 prihlášok za hodinu z jednej adresy.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'ilyo_prih_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( ! $e && $n >= 10 ) { $e['_'] = 'Z tohto pripojenia prišlo veľa prihlášok. Skúste to, prosím, neskôr alebo nám zavolajte.'; }

	if ( $e ) {
		// Pôvodný časový údaj ponecháme, aby rýchla oprava chyby nevyzerala ako robot.
		$GLOBALS['ilyo_prih_state'] = array( 'errors' => $e, 'data' => $d, 'token' => isset( $e['_'] ) && time() - $t > DAY_IN_SECONDS ? '' : $tok );
		return;
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$d['vek']    = $vek . ( 1 === $vek ? ' rok' : ( $vek >= 2 && $vek <= 4 ? ' roky' : ' rokov' ) );
	$d['suhlas'] = 'áno, ' . wp_date( 'j. n. Y H:i' );
	$d['platby'] = $d['platby'] ? 'áno, ' . wp_date( 'j. n. Y H:i' ) : '';
	$meta        = array();
	foreach ( array_keys( ilyo_prih_labels() ) as $k ) { $meta[ 'ilyo_' . $k ] = $d[ $k ]; }
	if ( $spam ) { $meta['ilyo_spam'] = 1; }
	$pid = wp_insert_post( array( 'post_type' => 'prihlaska', 'post_status' => 'publish', 'post_title' => $d['meno'], 'meta_input' => $meta ) );

	// Zapamätať si, či WordPress e-mail odoslal (zobrazí sa pri prihláške v administrácii).
	$chyby = array();
	$zachyt = function ( $err ) use ( &$chyby ) { $chyby[] = $err->get_error_message(); };
	add_action( 'wp_mail_failed', $zachyt );

	// E-mail klubu.
	$komu = ilyo_mod( 'prih_email' ) ? ilyo_mod( 'prih_email' ) : ilyo_mod( 'email' );
	$komu = array_filter( array_map( 'trim', explode( ',', (string) $komu ) ), 'is_email' );
	$odpoved = $mlady ? $d['zz_email'] : $d['email'];
	$riadky  = '';
	foreach ( ilyo_prih_labels() as $k => $label ) {
		$v = 'narodenie' === $k ? ilyo_date( $d[ $k ] ) : $d[ $k ];
		if ( '' !== (string) $v ) { $riadky .= $label . ': ' . $v . "\n"; }
	}
	$stav = array();
	if ( ! $komu ) { $stav[] = 'klubu: chýba e-mailová adresa (Prispôsobiť › Prihláška nových členov alebo Kontakt)'; }
	if ( $komu ) {
		$ok = wp_mail(
			$komu,
			( $spam ? '[skontrolovať] ' : '' ) . 'Nová prihláška: ' . $d['meno'] . ' (' . $d['kategoria'] . ')',
			"Na webe prišla nová prihláška.\n\n" . $riadky . "\nVšetky prihlášky: " . admin_url( 'edit.php?post_type=prihlaska' ),
			array( 'Reply-To: ' . $odpoved )
		);
		$stav[] = 'klubu (' . implode( ', ', $komu ) . '): ' . ( $ok ? 'odoslaný' : 'NEODOSLANÝ' );
	}

	// Potvrdenie prihlásenému (a zákonnému zástupcovi); pri podozrení na spam nie.
	$potvrdit = $spam ? array() : array_values( array_unique( array_filter( array( $d['email'], $d['zz_email'] ) ) ) );
	if ( $potvrdit ) {
		$hlavicky = $komu ? array( 'Reply-To: ' . reset( $komu ) ) : array();
		$ok = wp_mail( $potvrdit, 'Prihláška do ŠKP ILYO Taekwondo Košice', ilyo_mod( 'prih_mail' ) . "\n\nVaše údaje:\n" . $riadky, $hlavicky );
		$stav[] = 'potvrdenie (' . implode( ', ', $potvrdit ) . '): ' . ( $ok ? 'odoslané' : 'NEODOSLANÉ' );
	}
	remove_action( 'wp_mail_failed', $zachyt );
	if ( $chyby ) { $stav[] = 'chyba: ' . implode( ' | ', array_unique( $chyby ) ); }
	if ( $pid && ! is_wp_error( $pid ) ) { update_post_meta( $pid, 'ilyo_mail', implode( "\n", $stav ) ); }

	wp_safe_redirect( add_query_arg( 'odoslane', 1, get_permalink( $id ) ) . '#formular', 303 );
	exit;
} );
