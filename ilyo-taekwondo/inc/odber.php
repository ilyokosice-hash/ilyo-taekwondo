<?php
/**
 * Odber noviniek e-mailom (od verzie 1.27).
 *
 * - Formulár je v päte každej stránky a pod Novinkami na úvode.
 * - Po prihlásení príde potvrdzovací e-mail (dvojité potvrdenie, ako to vyžaduje GDPR).
 *   Nepotvrdené adresy sa po 7 dňoch samy zmažú.
 * - Pri zverejnení novinky, akcie (alebo oznamu, ak to zaškrtnete) sa odberateľom pošle e-mail.
 *   Posiela sa po dávkach (20 e-mailov za minútu) cez wp_mail, teda cez WP Mail SMTP.
 * - V každom e-maile je odkaz na odhlásenie. Odhlásením sa adresa úplne zmaže.
 * - Zoznam odberateľov: menu Odberatelia v administrácii.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Typy obsahu, z ktorých sa dá posielať, a či je posielanie predvolene zapnuté. */
function ilyo_odber_typy() {
	return array( 'post' => true, 'turnaj' => true, 'oznam' => false );
}

const ILYO_ODBER_DAVKA = 20;

function ilyo_odber_defaults() {
	return array(
		'odber_title' => 'Novinky e-mailom',
		'odber_text'  => 'Nové články a akcie klubu vám pošleme e-mailom. Žiadna reklama, odhlásiť sa dá jedným klikom.',
		'odber_gdpr'  => 'Súhlasím so zasielaním noviniek Športového klubu polície ILYO Taekwondo Košice na tento e-mail. Súhlas môžem kedykoľvek odvolať odkazom v každom e-maile.',
		'odber_ok'    => 'Skoro hotovo! Poslali sme vám e-mail. Kliknite v ňom na tlačidlo a odber potvrďte.',
		'odber_on'    => 1,
	);
}

function ilyo_odber_fields() {
	return array(
		'odber_on'    => array( 'Zobraziť formulár na odber noviniek', 'checkbox', 'Formulár je v päte každej stránky a pod Novinkami na úvode. Odberateľov nájdete v menu Odberatelia.' ),
		'odber_title' => array( 'Nadpis', 'text' ),
		'odber_text'  => array( 'Text pri formulári', 'textarea' ),
		'odber_gdpr'  => array( 'Text súhlasu', 'textarea', 'Ak máte nastavenú stránku Ochrana osobných údajov (Nastavenia › Súkromie), odkaz na ňu sa pridá automaticky.' ),
		'odber_ok'    => array( 'Správa po odoslaní formulára', 'textarea' ),
	);
}

/* ---------- Odberatelia v administrácii ---------- */

add_action( 'init', function () {
	register_post_type( 'odberatel', array(
		'labels'          => array(
			'name'               => 'Odberatelia noviniek',
			'singular_name'      => 'Odberateľ',
			'menu_name'          => 'Odberatelia',
			'all_items'          => 'Odberatelia noviniek',
			'edit_item'          => 'Odberateľ',
			'search_items'       => 'Hľadať e-mail',
			'not_found'          => 'Zatiaľ sa nikto neprihlásil na odber noviniek',
			'not_found_in_trash' => 'V koši nič nie je',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'show_in_rest'    => false,
		'menu_position'   => 4,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title' ),
		'capability_type' => 'page',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

/** E-mail → ID odberateľa (alebo 0). */
function ilyo_odber_najdi( $email ) {
	$p = get_posts( array(
		'post_type'   => 'odberatel',
		'post_status' => array( 'publish', 'pending' ),
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => 'ilyo_email',
		'meta_value'  => strtolower( $email ),
	) );
	return $p ? (int) $p[0] : 0;
}

/** ID potvrdených odberateľov. */
function ilyo_odber_potvrdeni() {
	return array_map( 'intval', get_posts( array( 'post_type' => 'odberatel', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'ASC' ) ) );
}

/** 1 e-mail, 2 e-maily, 5 e-mailov. */
function ilyo_odber_emailov( $n ) {
	return $n . ( 1 === $n ? ' e-mail' : ( $n >= 2 && $n <= 4 ? ' e-maily' : ' e-mailov' ) );
}

function ilyo_odber_url( $akcia, $id ) {
	return add_query_arg( array( 'ilyo_odber' => $akcia, 'id' => (int) $id, 'k' => get_post_meta( $id, 'ilyo_kluc', true ) ), home_url( '/' ) );
}

add_filter( 'manage_odberatel_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'E-mail', 'ilyo_stav' => 'Stav', 'date' => 'Prihlásený' );
} );
add_action( 'manage_odberatel_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_stav' !== $col ) { return; }
	if ( 'publish' === get_post_status( $id ) ) {
		$t = (int) get_post_meta( $id, 'ilyo_potvrdene', true );
		echo '<span style="color:#2e7d32">✓ Potvrdený</span>' . ( $t ? ' <small>' . esc_html( wp_date( 'j. n. Y', $t ) ) . '</small>' : '' );
	} else {
		echo '<span style="color:#996800">Čaká na potvrdenie e-mailom</span><br><small>Ak ho do 7 dní nepotvrdí, adresa sa sama zmaže.</small>';
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $a, $post ) {
	if ( 'odberatel' !== $post->post_type ) { return $a; }
	$out = array();
	if ( isset( $a['trash'] ) ) { $out['trash'] = str_replace( 'Presunúť do koša', 'Odhlásiť (do koša)', $a['trash'] ); }
	if ( isset( $a['delete'] ) ) { $out['delete'] = $a['delete']; }
	if ( isset( $a['untrash'] ) ) { $out['untrash'] = $a['untrash']; }
	return $out;
}, 10, 2 );
/* Názvy stavov v zozname: Potvrdení / Čakajú na potvrdenie. */
add_filter( 'views_edit-odberatel', function ( $v ) {
	foreach ( array( 'publish' => 'Potvrdení', 'pending' => 'Čakajú na potvrdenie' ) as $k => $t ) {
		if ( isset( $v[ $k ] ) ) { $v[ $k ] = preg_replace( '/>[^<(]+\s*(<span|\()/u', '>' . $t . ' $1', $v[ $k ], 1 ); }
	}
	return $v;
} );
add_action( 'admin_notices', function () {
	$s = get_current_screen();
	if ( ! $s || 'edit-odberatel' !== $s->id ) { return; }
	$n = count( ilyo_odber_potvrdeni() );
	echo '<div class="notice notice-info"><p><b>Novinky e-mailom dostáva ' . (int) $n . ' ' . ( 1 === $n ? 'odberateľ' : ( $n >= 2 && $n <= 4 ? 'odberatelia' : 'odberateľov' ) ) . '.</b> ';
	echo 'E-mail sa im pošle sám, keď zverejníte novinku alebo akciu (pri oznamoch len ak to zaškrtnete). Pri každom príspevku to nájdete v okienku <i>Poslať odberateľom</i> vpravo. ';
	echo 'Kto sa odhlási, zmaže sa zo zoznamu. Odberateľa odhlásite aj ručne cez <i>Odhlásiť (do koša)</i>.</p></div>';
} );
/* Detail odberateľa (len na čítanie). */
add_action( 'add_meta_boxes_odberatel', function () {
	remove_meta_box( 'submitdiv', 'odberatel', 'side' );
	add_meta_box( 'ilyo_odber_detail', 'Odberateľ noviniek', function ( $post ) {
		$t = (int) get_post_meta( $post->ID, 'ilyo_potvrdene', true );
		$r = array(
			'E-mail'     => get_post_meta( $post->ID, 'ilyo_email', true ),
			'Stav'       => 'publish' === $post->post_status ? 'Potvrdený' . ( $t ? ' ' . wp_date( 'j. n. Y H:i', $t ) : '' ) : 'Čaká na potvrdenie e-mailom',
			'Prihlásený' => get_the_date( 'j. n. Y H:i', $post ),
			'Súhlas'     => get_post_meta( $post->ID, 'ilyo_suhlas', true ),
			'Odkiaľ'     => get_post_meta( $post->ID, 'ilyo_zdroj', true ),
		);
		echo '<table class="widefat striped" style="border:0"><tbody>';
		foreach ( $r as $k => $v ) { echo '<tr><th style="width:160px">' . esc_html( $k ) . '</th><td>' . esc_html( $v ? $v : '—' ) . '</td></tr>'; }
		echo '</tbody></table><p><a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=odberatel' ) ) . '">← Späť na odberateľov</a>';
		echo '<a class="button-link-delete" style="margin-left:12px" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">Odhlásiť (do koša)</a></p>';
	}, 'odberatel', 'normal', 'high' );
} );
add_action( 'admin_head-post.php', function () {
	if ( 'odberatel' === get_post_type() ) { echo '<style>#titlediv #title{pointer-events:none;background:#f6f7f7}</style>'; }
} );

/* Export do CSV. */
add_action( 'restrict_manage_posts', function ( $pt ) {
	if ( 'odberatel' !== $pt ) { return; }
	echo '<a class="button" style="margin-left:6px" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ilyo_odber_csv' ), 'ilyo_odber_csv' ) ) . '">Stiahnuť potvrdených (Excel / CSV)</a>';
} );
add_action( 'admin_post_ilyo_odber_csv', function () {
	if ( ! current_user_can( 'edit_pages' ) ) { wp_die( 'Nemáte oprávnenie.' ); }
	check_admin_referer( 'ilyo_odber_csv' );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=odberatelia-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array( 'E-mail', 'Prihlásený', 'Potvrdený' ), ';' );
	foreach ( ilyo_odber_potvrdeni() as $id ) {
		$t = (int) get_post_meta( $id, 'ilyo_potvrdene', true );
		fputcsv( $out, array( get_post_meta( $id, 'ilyo_email', true ), get_the_date( 'j. n. Y H:i', $id ), $t ? wp_date( 'j. n. Y H:i', $t ) : '' ), ';' );
	}
	fclose( $out );
	exit;
} );

/* Nepotvrdené adresy po 7 dňoch zmazať. */
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'ilyo_odber_upratat' ) ) { wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ilyo_odber_upratat' ); }
} );
add_action( 'ilyo_odber_upratat', function () {
	$stare = get_posts( array( 'post_type' => 'odberatel', 'post_status' => 'pending', 'numberposts' => 200, 'fields' => 'ids', 'date_query' => array( array( 'before' => '7 days ago' ) ) ) );
	foreach ( $stare as $id ) { wp_delete_post( $id, true ); }
} );

/* ---------- Formulár ---------- */

/**
 * Formulár na odber.
 *
 * @param string $kde pata | novinky
 */
function ilyo_odber_form( $kde = 'pata' ) {
	if ( ! ilyo_mod( 'odber_on' ) ) { return; }
	$kotva = 'odber' . ( 'pata' === $kde ? '' : '-' . $kde );
	$msg   = ilyo_form_sprava( 'odber', $kotva );
	$gdpr  = esc_html( ilyo_mod( 'odber_gdpr' ) );
	if ( get_privacy_policy_url() ) { $gdpr .= ' <a href="' . esc_url( get_privacy_policy_url() ) . '" target="_blank" rel="noopener">Ochrana osobných údajov</a>'; }
	?>
	<div class="odber odber-<?php echo esc_attr( $kde ); ?>" id="<?php echo esc_attr( $kotva ); ?>">
		<div class="odber-h">
			<span class="odber-ic" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
			<div><h3><?php echo esc_html( ilyo_mod( 'odber_title' ) ); ?></h3><?php if ( ilyo_mod( 'odber_text' ) ) : ?><p><?php echo esc_html( ilyo_mod( 'odber_text' ) ); ?></p><?php endif; ?></div>
		</div>
		<form class="fm" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-ilyo-form novalidate>
			<input type="hidden" name="ilyo_form" value="odber">
			<input type="hidden" name="kotva" value="<?php echo esc_attr( $kotva ); ?>">
			<?php echo ilyo_form_ochrana(); // phpcs:ignore ?>
			<div class="fm-body">
				<div class="odber-row">
					<label class="fm-sr" for="<?php echo esc_attr( $kotva ); ?>-email">E-mail</label>
					<input type="email" name="email" id="<?php echo esc_attr( $kotva ); ?>-email" required autocomplete="email" maxlength="120" placeholder="váš@e-mail.sk">
					<button class="btn" type="submit">Odoberať</button>
				</div>
				<label class="fm-check"><input type="checkbox" name="suhlas" value="1" required><span><?php echo $gdpr; // phpcs:ignore ?></span></label>
			</div>
			<div data-out><?php echo $msg; // phpcs:ignore ?></div>
		</form>
	</div>
	<?php
}

/** Spracovanie formulára (volá inc/formulare.php). */
function ilyo_odber_spracuj() {
	$email = strtolower( sanitize_email( ilyo_form_in( 'email' ) ) );
	$chyby = array();
	if ( ! is_email( $email ) ) { $chyby['email'] = ilyo_form_spravy( 'odber' )['email']; }
	if ( empty( $_POST['suhlas'] ) ) { $chyby['suhlas'] = ilyo_form_spravy( 'odber' )['suhlas']; } // phpcs:ignore
	$kontrola = ilyo_form_kontrola();
	if ( 'bot' === $kontrola ) { ilyo_form_odpoved( 'odber', 'ok' ); }
	if ( $chyby ) { ilyo_form_odpoved( 'odber', isset( $chyby['email'] ) ? 'email' : 'suhlas', $chyby ); }
	// Podozrivé odoslanie: tvárime sa, že je všetko v poriadku, ale nič neposielame.
	if ( 'spam' === $kontrola ) { ilyo_form_odpoved( 'odber', 'ok' ); }
	if ( ilyo_form_limit( 'odber', 5 ) ) { ilyo_form_odpoved( 'odber', 'limit' ); }

	$id = ilyo_odber_najdi( $email );
	if ( $id && 'publish' === get_post_status( $id ) ) { ilyo_form_odpoved( 'odber', 'uz' ); }
	if ( $id ) {
		// Už čaká na potvrdenie: e-mail pošleme znova najskôr po 10 minútach.
		if ( time() - (int) get_post_meta( $id, 'ilyo_poslane', true ) < 10 * MINUTE_IN_SECONDS ) { ilyo_form_odpoved( 'odber', 'ok' ); }
	} else {
		$id = wp_insert_post( array(
			'post_type'   => 'odberatel',
			'post_status' => 'pending',
			'post_title'  => $email,
			'meta_input'  => array(
				'ilyo_email'  => $email,
				'ilyo_kluc'   => wp_generate_password( 32, false ),
				'ilyo_suhlas' => wp_date( 'j. n. Y H:i' ) . ' – ' . ilyo_mod( 'odber_gdpr' ),
				'ilyo_zdroj'  => ilyo_form_spat(),
			),
		) );
		if ( ! $id || is_wp_error( $id ) ) { ilyo_form_odpoved( 'odber', 'chyba' ); }
	}
	update_post_meta( $id, 'ilyo_poslane', time() );

	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$html = ilyo_odber_mail_html(
		'Potvrďte odber noviniek',
		'<p style="margin:0 0 16px">Dobrý deň,</p><p style="margin:0 0 16px">na webe klubu ' . esc_html( $site ) . ' ste požiadali o zasielanie noviniek na adresu <b>' . esc_html( $email ) . '</b>. Odber potvrďte kliknutím na tlačidlo:</p>',
		ilyo_odber_url( 'potvrdit', $id ),
		'Potvrdiť odber',
		'Ak ste o odber nežiadali, tento e-mail ignorujte. Bez potvrdenia vám nič posielať nebudeme a adresu do 7 dní zmažeme.'
	);
	$ok = wp_mail( $email, 'Potvrďte odber noviniek – ' . $site, $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
	ilyo_form_odpoved( 'odber', $ok ? 'ok' : 'chyba' );
}

/* ---------- Potvrdenie a odhlásenie (odkazy z e-mailov) ---------- */

add_action( 'template_redirect', function () {
	if ( empty( $_GET['ilyo_odber'] ) ) { return; } // phpcs:ignore
	$akcia = sanitize_key( wp_unslash( $_GET['ilyo_odber'] ) ); // phpcs:ignore
	$id    = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore
	$k     = isset( $_GET['k'] ) ? sanitize_text_field( wp_unslash( $_GET['k'] ) ) : ''; // phpcs:ignore
	$p     = $id ? get_post( $id ) : null;
	$platny = $p && 'odberatel' === $p->post_type && in_array( $p->post_status, array( 'publish', 'pending' ), true ) && $k && hash_equals( (string) get_post_meta( $id, 'ilyo_kluc', true ), $k );
	$domov  = '<p><a class="btn" href="' . esc_url( home_url( '/' ) ) . '">Na úvodnú stránku</a></p>';

	if ( 'potvrdit' === $akcia ) {
		if ( ! $platny ) {
			ilyo_form_stranka( 'Novinky e-mailom', 'Odkaz už neplatí', '<p>Tento odkaz už neplatí. Možno ste odber medzitým zrušili alebo ste ho nepotvrdili do 7 dní. Prihláste sa, prosím, znova cez formulár v päte stránky.</p>' . $domov );
		}
		if ( 'pending' === $p->post_status ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
			update_post_meta( $id, 'ilyo_potvrdene', time() );
		}
		ilyo_form_stranka( 'Novinky e-mailom', 'Odber je potvrdený', '<p class="fm-big">✓</p><p>Ďakujeme! Na adresu <b>' . esc_html( get_post_meta( $id, 'ilyo_email', true ) ) . '</b> vám odteraz pošleme novinky a akcie klubu. Odhlásiť sa môžete odkazom v každom e-maile.</p>' . $domov );
	}

	if ( 'odhlasit' === $akcia ) {
		$post = 'POST' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ); // phpcs:ignore
		if ( ! $platny ) {
			if ( $post && ! empty( $_POST['List-Unsubscribe'] ) ) { status_header( 200 ); exit; } // phpcs:ignore
			ilyo_form_stranka( 'Novinky e-mailom', 'Ste odhlásený', '<p>Táto adresa už novinky nedostáva.</p>' . $domov );
		}
		if ( $post ) {
			wp_delete_post( $id, true );
			if ( ! empty( $_POST['List-Unsubscribe'] ) ) { status_header( 200 ); exit; } // jedným klikom z Gmailu a pod.
			ilyo_form_stranka( 'Novinky e-mailom', 'Boli ste odhlásený', '<p>Hotovo. Novinky vám už posielať nebudeme a vašu adresu sme zmazali.</p><p>Ak si to rozmyslíte, prihlásiť sa môžete znova cez formulár v päte stránky.</p>' . $domov );
		}
		// Odkaz z e-mailu len otvorí stránku s tlačidlom, aby odber nezrušil antivírus, ktorý odkazy skúša.
		ilyo_form_stranka( 'Novinky e-mailom', 'Odhlásiť sa z odberu', '<p>Chcete zrušiť zasielanie noviniek na adresu <b>' . esc_html( get_post_meta( $id, 'ilyo_email', true ) ) . '</b>?</p><form method="post" action="' . esc_url( ilyo_odber_url( 'odhlasit', $id ) ) . '"><input type="hidden" name="potvrdit" value="1"><button class="btn" type="submit">Áno, odhlásiť</button></form>' );
	}
}, 0 );

/* ---------- Posielanie noviniek ---------- */

/** HTML e-mailu v farbách klubu. */
function ilyo_odber_mail_html( $nadpis, $telo, $url = '', $tlacidlo = '', $pata = '', $obrazok = '', $nad = '' ) {
	$site = esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
	$logo = esc_url( ILYO_URI . '/assets/img/logo.png' );
	$h    = '<!doctype html><html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . esc_html( $nadpis ) . '</title></head>';
	$h   .= '<body style="margin:0;padding:0;background:#f5f6f9;font-family:Arial,Helvetica,sans-serif;color:#15171c">';
	$h   .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f6f9"><tr><td align="center" style="padding:24px 12px">';
	$h   .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;border-top:6px solid #e0121b">';
	$h   .= '<tr><td style="padding:22px 28px 6px"><a href="' . esc_url( home_url( '/' ) ) . '"><img src="' . $logo . '" alt="' . $site . '" height="48" style="height:48px;width:auto;border:0;display:block"></a></td></tr>';
	if ( $obrazok ) { $h .= '<tr><td style="padding:14px 28px 0"><img src="' . esc_url( $obrazok ) . '" alt="" width="544" style="width:100%;max-width:544px;height:auto;border-radius:10px;display:block;border:0"></td></tr>'; }
	$h .= '<tr><td style="padding:18px 28px 8px">';
	if ( $nad ) { $h .= '<div style="font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#e0121b;font-weight:bold;margin-bottom:6px">' . esc_html( $nad ) . '</div>'; }
	$h .= '<h1 style="margin:0 0 14px;font-size:24px;line-height:1.25;color:#15171c">' . esc_html( $nadpis ) . '</h1>';
	$h .= '<div style="font-size:16px;line-height:1.55;color:#33373f">' . $telo . '</div>';
	if ( $url && $tlacidlo ) {
		$h .= '<p style="margin:22px 0 8px"><a href="' . esc_url( $url ) . '" style="display:inline-block;background:#e0121b;color:#ffffff;text-decoration:none;font-weight:bold;padding:13px 26px;border-radius:999px;font-size:16px">' . esc_html( $tlacidlo ) . '</a></p>';
	}
	$h .= '</td></tr><tr><td style="padding:18px 28px 24px;font-size:13px;line-height:1.5;color:#5b6270;border-top:1px solid #e2e5eb">' . $pata . '<br>' . $site . '</td></tr>';
	$h .= '</table></td></tr></table></body></html>';
	return $h;
}

/** Pripraví nadpis, text a obrázok e-mailu pre príspevok. */
function ilyo_odber_obsah( $post ) {
	$typ  = $post->post_type;
	$nad  = array( 'post' => 'Novinka', 'turnaj' => 'Kalendár akcií', 'oznam' => 'Oznam' );
	$telo = '';
	if ( 'turnaj' === $typ ) {
		$kedy   = ilyo_rozsah( ilyo_meta( 'datum', $post->ID ), ilyo_meta( 'datum_do', $post->ID ) );
		$miesto = ilyo_meta( 'miesto', $post->ID );
		if ( $kedy || $miesto ) {
			$telo .= '<p style="margin:0 0 14px;font-weight:bold">' . esc_html( trim( $kedy . ( $kedy && $miesto ? ' · ' : '' ) . $miesto ) ) . '</p>';
		}
	}
	$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $post->post_content ) ) );
	$text = wp_trim_words( $text, 70, '…' );
	if ( '' !== trim( $text ) ) { $telo .= '<p style="margin:0">' . esc_html( $text ) . '</p>'; }
	$img = has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'large' ) : '';
	return array(
		'nad'      => isset( $nad[ $typ ] ) ? $nad[ $typ ] : 'Novinka',
		'telo'     => $telo,
		'obrazok'  => $img ? $img : '',
		'tlacidlo' => 'turnaj' === $typ ? 'Viac o akcii' : 'Čítať na webe',
	);
}

/** Pošle e-mail o príspevku jednému odberateľovi. */
function ilyo_odber_posli( $post, $odb_id ) {
	$email = get_post_meta( $odb_id, 'ilyo_email', true );
	if ( ! is_email( $email ) ) { return false; }
	$o     = ilyo_odber_obsah( $post );
	$odhl  = ilyo_odber_url( 'odhlasit', $odb_id );
	$pata  = 'Tento e-mail dostávate, lebo ste sa prihlásili na odber noviniek na webe klubu. <a href="' . esc_url( $odhl ) . '" style="color:#5b6270">Odhlásiť sa z odberu</a>';
	$html  = ilyo_odber_mail_html( get_the_title( $post ), $o['telo'], get_permalink( $post ), $o['tlacidlo'], $pata, $o['obrazok'], $o['nad'] );
	$pred  = array( 'post' => '', 'turnaj' => 'Akcia: ', 'oznam' => 'Oznam: ' );
	return wp_mail(
		$email,
		( isset( $pred[ $post->post_type ] ) ? $pred[ $post->post_type ] : '' ) . wp_specialchars_decode( get_the_title( $post ), ENT_QUOTES ),
		$html,
		array( 'Content-Type: text/html; charset=UTF-8', 'List-Unsubscribe: <' . esc_url_raw( $odhl ) . '>', 'List-Unsubscribe-Post: List-Unsubscribe=One-Click' )
	);
}

/* Okienko „Poslať odberateľom“ pri novinke, akcii a oznamu. */
add_action( 'add_meta_boxes', function () {
	foreach ( array_keys( ilyo_odber_typy() ) as $t ) {
		add_meta_box( 'ilyo_odber_box', 'Poslať odberateľom', 'ilyo_odber_box', $t, 'side', 'high' );
	}
} );

function ilyo_odber_box( $post ) {
	wp_nonce_field( 'ilyo_odber_box', 'ilyo_odber_nonce' );
	$n       = count( ilyo_odber_potvrdeni() );
	$odosl   = get_post_meta( $post->ID, 'ilyo_odber_odoslane', true );
	$fronta  = get_post_meta( $post->ID, 'ilyo_odber_fronta', true );
	$typy    = ilyo_odber_typy();
	$pocet   = $n . ' ' . ( 1 === $n ? 'odberateľovi' : 'odberateľom' );
	if ( $odosl ) {
		echo '<p style="color:#2e7d32">✓ Odoslané ' . esc_html( $odosl ) . '.</p>';
		return;
	}
	if ( is_array( $fronta ) && $fronta ) {
		echo '<p>Posiela sa… Zostáva ' . esc_html( ilyo_odber_emailov( count( $fronta ) ) ) . ' (20 za minútu).</p>';
		return;
	}
	$ulozene = get_post_meta( $post->ID, 'ilyo_odber_poslat', true );
	$zverej  = 'publish' === $post->post_status;
	$on      = '' === $ulozene ? ( ! $zverej && ! empty( $typy[ $post->post_type ] ) ) : '1' === $ulozene;
	if ( $zverej && wp_next_scheduled( 'ilyo_odber_rozoslat', array( $post->ID ) ) ) {
		echo '<p>E-mail sa pošle o chvíľu ' . esc_html( $pocet ) . '. Ak ste si to rozmysleli, odškrtnite a uložte.</p>';
	}
	echo '<label><input type="checkbox" name="ilyo_odber_poslat" value="1"' . checked( $on, true, false ) . '> ';
	echo esc_html( $zverej ? 'Poslať e-mail odberateľom po uložení' : 'Pri zverejnení poslať e-mail odberateľom' ) . '</label>';
	echo '<p class="description">Dostane ho ' . esc_html( $pocet ) . ' noviniek (nadpis, úvod textu, obrázok a odkaz na web). Posiela sa raz, asi minútu po zverejnení.</p>';
}

add_action( 'save_post', function ( $id, $post ) {
	if ( ! isset( $_POST['ilyo_odber_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ilyo_odber_nonce'] ) ), 'ilyo_odber_box' ) ) { return; }
	if ( wp_is_post_revision( $id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	if ( ! array_key_exists( $post->post_type, ilyo_odber_typy() ) || get_post_meta( $id, 'ilyo_odber_odoslane', true ) ) { return; }
	$on = ! empty( $_POST['ilyo_odber_poslat'] );
	update_post_meta( $id, 'ilyo_odber_poslat', $on ? '1' : '0' );
	if ( $on && 'publish' === $post->post_status ) { ilyo_odber_naplanuj( $id ); }
}, 20, 2 );

/* Naplánovaný príspevok (zverejní sa sám neskôr). */
add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( 'publish' === $new && 'future' === $old && array_key_exists( $post->post_type, ilyo_odber_typy() ) && '1' === get_post_meta( $post->ID, 'ilyo_odber_poslat', true ) ) {
		ilyo_odber_naplanuj( $post->ID );
	}
}, 10, 3 );

function ilyo_odber_naplanuj( $id ) {
	if ( ! wp_next_scheduled( 'ilyo_odber_rozoslat', array( (int) $id ) ) ) {
		wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'ilyo_odber_rozoslat', array( (int) $id ) );
	}
}

/* Minútu po zverejnení: pripraviť zoznam adries a začať posielať. */
add_action( 'ilyo_odber_rozoslat', function ( $id ) {
	$p = get_post( $id );
	if ( ! $p || 'publish' !== $p->post_status || $p->post_password ) { return; }
	if ( '1' !== get_post_meta( $id, 'ilyo_odber_poslat', true ) || get_post_meta( $id, 'ilyo_odber_odoslane', true ) || get_post_meta( $id, 'ilyo_odber_fronta', true ) ) { return; }
	$komu = ilyo_odber_potvrdeni();
	if ( ! $komu ) { update_post_meta( $id, 'ilyo_odber_odoslane', wp_date( 'j. n. Y H:i' ) . ' (zatiaľ žiadni odberatelia)' ); return; }
	update_post_meta( $id, 'ilyo_odber_fronta', $komu );
	update_post_meta( $id, 'ilyo_odber_pocet', array( 'ok' => 0, 'chyba' => 0 ) );
	do_action( 'ilyo_odber_davka' );
} );

/* Jedna dávka e-mailov; ak ešte niečo zostáva, ďalšia o minútu. */
add_action( 'ilyo_odber_davka', function () {
	if ( get_transient( 'ilyo_odber_zamok' ) ) { return; }
	set_transient( 'ilyo_odber_zamok', 1, 5 * MINUTE_IN_SECONDS );
	$zostava = ILYO_ODBER_DAVKA;
	$prispevky = get_posts( array( 'post_type' => array_keys( ilyo_odber_typy() ), 'post_status' => 'any', 'numberposts' => 10, 'meta_key' => 'ilyo_odber_fronta', 'orderby' => 'date', 'order' => 'ASC' ) );
	foreach ( $prispevky as $p ) {
		$fronta = get_post_meta( $p->ID, 'ilyo_odber_fronta', true );
		$pocet  = (array) get_post_meta( $p->ID, 'ilyo_odber_pocet', true ) + array( 'ok' => 0, 'chyba' => 0 );
		$fronta = is_array( $fronta ) ? $fronta : array();
		while ( $fronta && $zostava > 0 ) {
			$odb = (int) array_shift( $fronta );
			$zostava--;
			if ( 'publish' !== get_post_status( $odb ) ) { continue; } // medzitým sa odhlásil
			ilyo_odber_posli( $p, $odb ) ? $pocet['ok']++ : $pocet['chyba']++;
		}
		update_post_meta( $p->ID, 'ilyo_odber_pocet', $pocet );
		if ( $fronta ) {
			update_post_meta( $p->ID, 'ilyo_odber_fronta', $fronta );
		} else {
			delete_post_meta( $p->ID, 'ilyo_odber_fronta' );
			update_post_meta( $p->ID, 'ilyo_odber_odoslane', wp_date( 'j. n. Y H:i' ) . ' – ' . ilyo_odber_emailov( $pocet['ok'] ) . ( $pocet['chyba'] ? ', ' . $pocet['chyba'] . ' sa nepodarilo odoslať (pozrite WP Mail SMTP › Záznam e-mailov)' : '' ) );
		}
		if ( $zostava <= 0 ) { break; }
	}
	delete_transient( 'ilyo_odber_zamok' );
	$este = get_posts( array( 'post_type' => array_keys( ilyo_odber_typy() ), 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => 'ilyo_odber_fronta' ) );
	if ( $este && ! wp_next_scheduled( 'ilyo_odber_davka' ) ) { wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'ilyo_odber_davka' ); }
} );
