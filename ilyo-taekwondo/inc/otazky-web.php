<?php
/**
 * Opýtajte sa (od verzie 1.27): krátka otázka z webu pre tých, čo nechcú volať.
 *
 * - Formulár je pod Častými otázkami na úvodnej stránke (#opytat-sa).
 * - Na mobile je v rohu obrazovky tlačidlo „Opýtať sa“, ktoré naň vedie.
 * - Otázka príde e-mailom klubu; odpoveď napíšete priamo z pošty (Odpovedať ide na adresu pýtajúceho).
 * - Všetky otázky sú v administrácii v menu Časté otázky › Otázky z webu. Odtiaľ sa dá otázka
 *   jedným klikom pridať medzi Časté otázky.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ilyo_otazka_defaults() {
	return array(
		'otazka_on'    => 1,
		'otazka_title' => 'Nenašli ste odpoveď? Opýtajte sa',
		'otazka_text'  => 'Napíšte nám krátku otázku. Odpovieme vám e-mailom, zvyčajne do dvoch dní.',
		'otazka_email' => '',
		'otazka_ok'    => 'Ďakujeme, otázku sme dostali. Odpovieme vám e-mailom čo najskôr.',
		'otazka_btn'   => 1,
	);
}

function ilyo_otazka_fields() {
	return array(
		'otazka_on'    => array( 'Zobraziť formulár „Opýtajte sa“ pod Častými otázkami', 'checkbox' ),
		'otazka_btn'   => array( 'Na mobile ukázať v rohu tlačidlo „Opýtať sa“', 'checkbox' ),
		'otazka_title' => array( 'Nadpis formulára', 'text' ),
		'otazka_text'  => array( 'Text nad formulárom', 'textarea' ),
		'otazka_email' => array( 'Kam posielať otázky (e-mail)', 'text', 'Nechajte prázdne – použije sa e-mail z časti Kontakt. Viac adries oddeľte čiarkou. Všetky otázky nájdete aj v menu Časté otázky › Otázky z webu.' ),
		'otazka_ok'    => array( 'Poďakovanie po odoslaní', 'textarea' ),
	);
}

/* ---------- Otázky v administrácii ---------- */

add_action( 'init', function () {
	register_post_type( 'dotaz', array(
		'labels'          => array(
			'name'               => 'Otázky z webu',
			'singular_name'      => 'Otázka z webu',
			'menu_name'          => 'Otázky z webu',
			'all_items'          => 'Otázky z webu',
			'edit_item'          => 'Otázka z webu',
			'search_items'       => 'Hľadať otázky',
			'not_found'          => 'Zatiaľ žiadne otázky z webu',
			'not_found_in_trash' => 'V koši nič nie je',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'edit.php?post_type=otazka',
		'show_in_rest'    => false,
		'supports'        => array( 'title' ),
		'capability_type' => 'page',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

/** Počet nezodpovedaných otázok (bublina v menu). */
function ilyo_otazka_nove() {
	return count( get_posts( array( 'post_type' => 'dotaz', 'post_status' => 'publish', 'numberposts' => 100, 'fields' => 'ids', 'meta_query' => array( array( 'key' => 'ilyo_zodpovedane', 'compare' => 'NOT EXISTS' ) ) ) ) );
}
add_action( 'admin_menu', function () {
	global $menu, $submenu;
	$n = ilyo_otazka_nove();
	if ( ! $n ) { return; }
	$b = ' <span class="awaiting-mod"><span class="pending-count">' . (int) $n . '</span></span>';
	foreach ( (array) $menu as $i => $m ) {
		if ( isset( $m[2] ) && 'edit.php?post_type=otazka' === $m[2] ) { $menu[ $i ][0] .= $b; } // phpcs:ignore
	}
	if ( isset( $submenu['edit.php?post_type=otazka'] ) ) {
		foreach ( $submenu['edit.php?post_type=otazka'] as $i => $m ) {
			if ( 'edit.php?post_type=dotaz' === $m[2] ) { $submenu['edit.php?post_type=otazka'][ $i ][0] .= $b; } // phpcs:ignore
		}
	}
}, 99 );

/** Odkaz „Odpovedať e-mailom“. */
function ilyo_otazka_mailto( $id ) {
	$email = get_post_meta( $id, 'ilyo_email', true );
	$q     = get_post_meta( $id, 'ilyo_otazka', true );
	$body  = "\n\n---\nVaša otázka z webu:\n" . $q;
	return 'mailto:' . $email . '?subject=' . rawurlencode( 'Re: Vaša otázka – ILYO Taekwondo Košice' ) . '&body=' . rawurlencode( $body );
}

function ilyo_otazka_akcia_url( $akcia, $id ) {
	return wp_nonce_url( admin_url( 'admin-post.php?action=ilyo_dotaz&co=' . $akcia . '&id=' . (int) $id ), 'ilyo_dotaz_' . $id );
}

add_filter( 'manage_dotaz_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Otázka', 'ilyo_od' => 'Od', 'ilyo_stav' => 'Stav', 'date' => 'Prijatá' );
} );
add_action( 'manage_dotaz_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_od' === $col ) {
		$m = get_post_meta( $id, 'ilyo_meno', true );
		$e = get_post_meta( $id, 'ilyo_email', true );
		echo ( $m ? esc_html( $m ) . '<br>' : '' ) . '<a href="' . esc_attr( ilyo_otazka_mailto( $id ) ) . '">' . esc_html( $e ) . '</a>';
		if ( get_post_meta( $id, 'ilyo_spam', true ) ) { echo '<br><small style="color:#b32d2e">skontrolovať – možný spam</small>'; }
	}
	if ( 'ilyo_stav' === $col ) {
		$z = get_post_meta( $id, 'ilyo_zodpovedane', true );
		echo $z ? '<span style="color:#2e7d32">✓ Zodpovedaná</span>' : '<b style="color:#b32d2e">Nová</b>';
		echo '<br><a href="' . esc_url( ilyo_otazka_akcia_url( $z ? 'nova' : 'zodpovedana', $id ) ) . '">' . ( $z ? 'Označiť ako novú' : 'Označiť ako zodpovedanú' ) . '</a>';
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $a, $post ) {
	if ( 'dotaz' !== $post->post_type ) { return $a; }
	unset( $a['inline hide-if-no-js'], $a['view'] );
	if ( 'trash' !== $post->post_status ) {
		$a = array(
			'odpovedat' => '<a href="' . esc_attr( ilyo_otazka_mailto( $post->ID ) ) . '">Odpovedať e-mailom</a>',
			'faq'       => '<a href="' . esc_url( ilyo_otazka_akcia_url( 'faq', $post->ID ) ) . '">Pridať do Častých otázok</a>',
		) + $a;
	}
	return $a;
}, 10, 2 );
/* Celý text otázky v zozname (nadpis je len začiatok). */
add_action( 'admin_notices', function () {
	$s = get_current_screen();
	if ( ! $s || 'edit-dotaz' !== $s->id ) { return; }
	echo '<div class="notice notice-info"><p>Otázky z formulára <b>Opýtajte sa</b> pod Častými otázkami. Každá príde aj e-mailom; keď v pošte kliknete na <i>Odpovedať</i>, odpoveď pôjde priamo pýtajúcemu. ';
	echo 'Po odpovedi otázku označte ako zodpovedanú. Ak sa niečo pýtajú často, kliknite na <i>Pridať do Častých otázok</i>, doplňte odpoveď a zverejnite.</p></div>';
} );

/* Detail otázky. */
add_action( 'add_meta_boxes_dotaz', function () {
	remove_meta_box( 'submitdiv', 'dotaz', 'side' );
	add_meta_box( 'ilyo_dotaz_detail', 'Otázka z webu', function ( $post ) {
		$z = get_post_meta( $post->ID, 'ilyo_zodpovedane', true );
		$r = array(
			'Meno'    => get_post_meta( $post->ID, 'ilyo_meno', true ),
			'E-mail'  => get_post_meta( $post->ID, 'ilyo_email', true ),
			'Otázka'  => get_post_meta( $post->ID, 'ilyo_otazka', true ),
			'Odkiaľ'  => get_post_meta( $post->ID, 'ilyo_zdroj', true ),
			'Prijatá' => get_the_date( 'j. n. Y H:i', $post ),
			'Stav'    => $z ? 'Zodpovedaná ' . $z : 'Nová',
			'E-mail klubu' => get_post_meta( $post->ID, 'ilyo_mail', true ),
		);
		echo '<table class="widefat striped" style="border:0"><tbody>';
		foreach ( $r as $k => $v ) { echo '<tr><th style="width:160px">' . esc_html( $k ) . '</th><td>' . nl2br( esc_html( $v ? $v : '—' ) ) . '</td></tr>'; }
		if ( get_post_meta( $post->ID, 'ilyo_spam', true ) ) { echo '<tr><th>Kontrola</th><td>Otázka bola odoslaná nezvyčajne (veľmi rýchlo, automaticky alebo s veľa odkazmi). Skontrolujte, či je skutočná.</td></tr>'; }
		echo '</tbody></table><p>';
		echo '<a class="button button-primary" href="' . esc_attr( ilyo_otazka_mailto( $post->ID ) ) . '">Odpovedať e-mailom</a> ';
		echo '<a class="button" href="' . esc_url( ilyo_otazka_akcia_url( $z ? 'nova' : 'zodpovedana', $post->ID ) ) . '">' . ( $z ? 'Označiť ako novú' : 'Označiť ako zodpovedanú' ) . '</a> ';
		echo '<a class="button" href="' . esc_url( ilyo_otazka_akcia_url( 'faq', $post->ID ) ) . '">Pridať do Častých otázok</a> ';
		echo '<a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=dotaz' ) ) . '">← Späť na otázky</a>';
		echo '<a class="button-link-delete" style="margin-left:12px" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">Presunúť do koša</a></p>';
	}, 'dotaz', 'normal', 'high' );
} );
add_action( 'admin_head-post.php', function () {
	if ( 'dotaz' === get_post_type() ) { echo '<style>#titlediv #title{pointer-events:none;background:#f6f7f7}</style>'; }
} );

/* Označiť ako zodpovedanú / novú, pridať do Častých otázok. */
add_action( 'admin_post_ilyo_dotaz', function () {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore
	$co = isset( $_GET['co'] ) ? sanitize_key( wp_unslash( $_GET['co'] ) ) : ''; // phpcs:ignore
	check_admin_referer( 'ilyo_dotaz_' . $id );
	if ( ! $id || 'dotaz' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) { wp_die( 'Nemáte oprávnenie.' ); }
	if ( 'zodpovedana' === $co ) { update_post_meta( $id, 'ilyo_zodpovedane', wp_date( 'j. n. Y H:i' ) ); }
	if ( 'nova' === $co ) { delete_post_meta( $id, 'ilyo_zodpovedane' ); }
	if ( 'faq' === $co && current_user_can( 'edit_pages' ) ) {
		$q   = get_post_meta( $id, 'ilyo_otazka', true );
		$faq = wp_insert_post( array( 'post_type' => 'otazka', 'post_status' => 'draft', 'post_title' => wp_trim_words( $q, 40, '…' ), 'menu_order' => 50 ) );
		if ( $faq && ! is_wp_error( $faq ) ) { wp_safe_redirect( admin_url( 'post.php?post=' . (int) $faq . '&action=edit' ) ); exit; }
	}
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'edit.php?post_type=dotaz' ) );
	exit;
} );

/* ---------- Formulár ---------- */

/** Formulár pod Častými otázkami. */
function ilyo_otazka_form() {
	if ( ! ilyo_mod( 'otazka_on' ) ) { return; }
	$msg = ilyo_form_sprava( 'otazka', 'opytat-sa' );
	?>
	<div class="tile ask" id="opytat-sa">
		<h3><?php echo esc_html( ilyo_mod( 'otazka_title' ) ); ?></h3>
		<?php if ( ilyo_mod( 'otazka_text' ) ) : ?><p class="ask-t"><?php echo esc_html( ilyo_mod( 'otazka_text' ) ); ?></p><?php endif; ?>
		<form class="fm" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-ilyo-form novalidate>
			<input type="hidden" name="ilyo_form" value="otazka">
			<input type="hidden" name="kotva" value="opytat-sa">
			<?php echo ilyo_form_ochrana(); // phpcs:ignore ?>
			<div class="fm-body">
				<div class="ask-row">
					<label class="fm-f"><span>Meno <small>(nepovinné)</small></span><input type="text" name="meno" autocomplete="name" maxlength="80"></label>
					<label class="fm-f"><span>E-mail na odpoveď *</span><input type="email" name="email" required autocomplete="email" maxlength="120"></label>
				</div>
				<label class="fm-f"><span>Vaša otázka *</span><textarea name="otazka" rows="3" required maxlength="1500" placeholder="Napr. Môže dieťa prísť na tréning aj v strede školského roka?"></textarea></label>
				<div class="ask-send">
					<button class="btn" type="submit">Odoslať otázku</button>
					<small>E-mail použijeme len na odpoveď na vašu otázku.<?php if ( get_privacy_policy_url() ) : ?> <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" target="_blank" rel="noopener">Ochrana osobných údajov</a><?php endif; ?></small>
				</div>
			</div>
			<div data-out><?php echo $msg; // phpcs:ignore ?></div>
		</form>
	</div>
	<?php
}

/** Spracovanie formulára (volá inc/formulare.php). */
function ilyo_otazka_spracuj() {
	$meno   = mb_substr( ilyo_form_in( 'meno' ), 0, 80 );
	$email  = sanitize_email( ilyo_form_in( 'email' ) );
	$otazka = mb_substr( ilyo_form_in( 'otazka', true ), 0, 1500 );
	$sp     = ilyo_form_spravy( 'otazka' );
	$chyby  = array();
	if ( ! is_email( $email ) ) { $chyby['email'] = $sp['email']; }
	if ( mb_strlen( $otazka ) < 5 ) { $chyby['otazka'] = $sp['otazka']; }
	$kontrola = ilyo_form_kontrola();
	if ( 'bot' === $kontrola ) { ilyo_form_odpoved( 'otazka', 'ok' ); }
	if ( $chyby ) { ilyo_form_odpoved( 'otazka', isset( $chyby['email'] ) ? 'email' : 'otazka', $chyby ); }
	if ( ilyo_form_limit( 'otazka', 5 ) ) { ilyo_form_odpoved( 'otazka', 'limit' ); }
	$spam = 'spam' === $kontrola || preg_match_all( '#https?://|www\.#i', $otazka ) > 2;

	$zdroj = ilyo_form_spat();
	$meta  = array( 'ilyo_meno' => $meno, 'ilyo_email' => $email, 'ilyo_otazka' => $otazka, 'ilyo_zdroj' => $zdroj );
	if ( $spam ) { $meta['ilyo_spam'] = 1; }
	$pid = wp_insert_post( array( 'post_type' => 'dotaz', 'post_status' => 'publish', 'post_title' => wp_trim_words( $otazka, 12, '…' ), 'meta_input' => $meta ) );

	$komu = ilyo_form_klub_email( 'otazka_email' );
	$ok   = false;
	if ( $komu ) {
		$chyba  = array();
		$zachyt = function ( $err ) use ( &$chyba ) { $chyba[] = $err->get_error_message(); };
		add_action( 'wp_mail_failed', $zachyt );
		$telo  = "Na webe niekto položil otázku.\n\n";
		$telo .= ( $meno ? 'Meno: ' . $meno . "\n" : '' ) . 'E-mail: ' . $email . "\n\nOtázka:\n" . $otazka . "\n\n";
		$telo .= "Odpovedzte priamo na tento e-mail – odpoveď pôjde na adresu " . $email . ".\n";
		$telo .= 'Po odpovedi môžete otázku označiť ako zodpovedanú: ' . admin_url( 'edit.php?post_type=dotaz' ) . "\n";
		$ok    = wp_mail( $komu, ( $spam ? '[skontrolovať] ' : '' ) . 'Otázka z webu: ' . wp_trim_words( $otazka, 9, '…' ), $telo, array( 'Reply-To: ' . $email ) );
		remove_action( 'wp_mail_failed', $zachyt );
		if ( $pid && ! is_wp_error( $pid ) ) { update_post_meta( $pid, 'ilyo_mail', ( $ok ? 'odoslaný na ' : 'NEODOSLANÝ na ' ) . implode( ', ', $komu ) . ( $chyba ? ' – ' . implode( ' | ', $chyba ) : '' ) ); }
	}
	// Otázka je uložená v administrácii, aj keď sa e-mail nepodarilo poslať.
	ilyo_form_odpoved( 'otazka', ( $pid && ! is_wp_error( $pid ) ) || $ok ? 'ok' : 'chyba' );
}

/* Plávajúce tlačidlo „Opýtať sa“ na mobile. */
add_action( 'wp_footer', function () {
	if ( ! ilyo_mod( 'otazka_on' ) || ! ilyo_mod( 'otazka_btn' ) || ! function_exists( 'ilyo_faq' ) || ! ilyo_faq() ) { return; }
	$url = is_front_page() ? '#opytat-sa' : home_url( '/#opytat-sa' );
	echo '<a class="ask-fab" href="' . esc_url( $url ) . '" aria-label="Opýtať sa klubu"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg><span>Opýtať sa</span></a>' . "\n";
}, 5 );
