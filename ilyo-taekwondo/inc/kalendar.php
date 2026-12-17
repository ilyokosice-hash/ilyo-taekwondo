<?php
/**
 * Kalendár akcií a rebríček športovcov: dáta skopírované z klubovej evidencie (tlačidlo „Kopírovať pre web“)
 * sa vkladajú v administrácii cez menu „Z evidencie“. Kalendár sa zobrazí na stránke Celý kalendár,
 * rebríček na stránke Výsledky a najlepší športovci v páse na úvodnej stránke.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Vyčistí a overí vložené dáta. Vráti pole alebo WP_Error. */
function ilyo_kal_parse( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) { return array( 'akcie' => array(), 'prazdniny' => array() ); }
	$j = json_decode( $raw, true );
	if ( ! is_array( $j ) ) { return new WP_Error( 'json', 'Vložený text nie je kalendár z evidencie. Skopíruj ho znova tlačidlom „Kopírovať pre web“.' ); }
	$list = isset( $j['akcie'] ) ? $j['akcie'] : $j;
	$out  = array( 'akcie' => array(), 'prazdniny' => array(), 'aktualizovane' => isset( $j['aktualizovane'] ) ? sanitize_text_field( $j['aktualizovane'] ) : '' );
	$ok_d = function ( $d ) { return is_string( $d ) && preg_match( '/^\d{4}-\d\d-\d\d$/', $d ) ? $d : ''; };
	foreach ( (array) $list as $e ) {
		if ( ! is_array( $e ) || ! $ok_d( isset( $e['d'] ) ? $e['d'] : '' ) ) { continue; }
		$out['akcie'][] = array(
			'd'  => $e['d'],
			'd2' => $ok_d( isset( $e['d2'] ) ? $e['d2'] : '' ),
			'n'  => sanitize_text_field( isset( $e['n'] ) ? $e['n'] : '' ),
			'm'  => sanitize_text_field( isset( $e['m'] ) ? $e['m'] : '' ),
			'w'  => sanitize_text_field( isset( $e['w'] ) ? $e['w'] : '' ),
		);
	}
	if ( ! empty( $j['prazdniny'] ) && is_array( $j['prazdniny'] ) ) {
		foreach ( $j['prazdniny'] as $p ) {
			if ( is_array( $p ) && count( $p ) >= 3 && $ok_d( $p[0] ) && $ok_d( $p[1] ) ) {
				$out['prazdniny'][] = array( $p[0], $p[1], sanitize_text_field( $p[2] ) );
			}
		}
	}
	if ( ! empty( $j['rebricek'] ) && is_array( $j['rebricek'] ) ) {
		$rk = ilyo_rk_parse( $j['rebricek'] );
		if ( $rk ) { $out['rebricek'] = $rk; }
	}
	if ( ! $out['akcie'] && empty( $out['rebricek'] ) ) { return new WP_Error( 'empty', 'V texte sa nenašla žiadna akcia ani rebríček. Skopíruj ho znova tlačidlom „Kopírovať pre web“.' ); }
	return $out;
}

/** Vyčistí dáta rebríčka (len mená, pohlavie, turnaje a čísla). */
function ilyo_rk_parse( $j ) {
	$ok_d = function ( $d ) { return is_string( $d ) && preg_match( '/^\d{4}-\d\d-\d\d$/', $d ) ? $d : ''; };
	$rk = array( 'od' => $ok_d( isset( $j['od'] ) ? $j['od'] : '' ), 'do' => $ok_d( isset( $j['do'] ) ? $j['do'] : '' ), 'a' => array(), 't' => array(), 'r' => array() );
	foreach ( (array) ( isset( $j['a'] ) ? $j['a'] : array() ) as $a ) {
		$rk['a'][] = array( 'n' => sanitize_text_field( is_array( $a ) && isset( $a['n'] ) ? $a['n'] : '' ), 'g' => is_array( $a ) && isset( $a['g'] ) && 'F' === $a['g'] ? 'F' : 'M' );
	}
	foreach ( (array) ( isset( $j['t'] ) ? $j['t'] : array() ) as $x ) {
		$rk['t'][] = array( $ok_d( is_array( $x ) && isset( $x[0] ) ? $x[0] : '' ), sanitize_text_field( is_array( $x ) && isset( $x[1] ) ? $x[1] : '' ) );
	}
	$na = count( $rk['a'] ); $nt = count( $rk['t'] );
	foreach ( (array) ( isset( $j['r'] ) ? $j['r'] : array() ) as $x ) {
		if ( ! is_array( $x ) || count( $x ) < 9 ) { continue; }
		$a = (int) $x[0]; $tt = (int) $x[7];
		if ( $a < 0 || $a >= $na || $tt < 0 || $tt >= $nt ) { continue; }
		$rk['r'][] = array( $a, (int) $x[1] ? 1 : 0, (int) $x[2] ? 1 : 0, (int) $x[3], (int) $x[4], sanitize_text_field( (string) $x[5] ), round( (float) $x[6], 2 ), $tt, (int) $x[8] );
	}
	return $rk['r'] ? $rk : null;
}

/** Uložený rebríček (alebo null). */
function ilyo_rk_data() {
	$d = get_option( 'ilyo_kalendar' );
	return is_array( $d ) && ! empty( $d['rebricek']['r'] ) ? $d['rebricek'] : null;
}

/** Najlepší športovci v rebríčku: disciplína 0 = zápas, 1 = poomsae. */
function ilyo_rk_top( $disc, $n = 3 ) {
	$rk = ilyo_rk_data();
	if ( ! $rk ) { return array(); }
	$s = array();
	foreach ( $rk['r'] as $r ) {
		if ( $r[1] !== $disc ) { continue; }
		if ( ! isset( $s[ $r[0] ] ) ) { $s[ $r[0] ] = array( 'p' => 0, 'm' => 0 ); }
		$s[ $r[0] ]['p'] += $r[6];
		if ( $r[3] >= 1 && $r[3] <= 3 ) { $s[ $r[0] ]['m']++; }
	}
	$s = array_filter( $s, function ( $x ) { return $x['p'] > 0; } );
	uasort( $s, function ( $a, $b ) { return $b['p'] <=> $a['p'] ?: $b['m'] <=> $a['m']; } );
	$out = array();
	foreach ( array_slice( $s, 0, $n, true ) as $i => $x ) { $out[] = array( 'n' => $rk['a'][ $i ]['n'], 'p' => $x['p'], 'm' => $x['m'] ); }
	return $out;
}

/** Uložené dáta kalendára (alebo null, keď ešte neboli vložené). */
function ilyo_kal_data() {
	$d = get_option( 'ilyo_kalendar' );
	return is_array( $d ) && ! empty( $d['akcie'] ) ? $d : null;
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Kalendár a rebríček z evidencie', 'Z evidencie', 'edit_pages', 'ilyo-kalendar', 'ilyo_kal_admin', 'dashicons-calendar-alt', 21 );
} );

function ilyo_kal_admin() {
	if ( ! current_user_can( 'edit_pages' ) ) { return; }
	$msg = ''; $err = '';
	if ( isset( $_POST['ilyo_kal'] ) && check_admin_referer( 'ilyo_kal_save' ) ) {
		$res = ilyo_kal_parse( wp_unslash( $_POST['ilyo_kal'] ) );
		if ( is_wp_error( $res ) ) { $err = $res->get_error_message(); }
		else { $res['ulozene'] = current_time( 'mysql' ); update_option( 'ilyo_kalendar', $res, false ); $msg = 'Uložené: ' . count( $res['akcie'] ) . ' akcií v kalendári' . ( empty( $res['rebricek'] ) ? '' : ', ' . count( $res['rebricek']['a'] ) . ' športovcov v rebríčku' ) . '. Na webe sa to zobrazí hneď.'; }
	}
	$d   = ilyo_kal_data();
	$url = get_post_type_archive_link( 'turnaj' );
	?>
	<div class="wrap">
		<h1>Kalendár a rebríček z evidencie</h1>
		<?php if ( $msg ) : ?><div class="notice notice-success"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>
		<?php if ( $err ) : ?><div class="notice notice-error"><p><?php echo esc_html( $err ); ?></p></div><?php endif; ?>
		<ol style="font-size:14px;max-width:760px">
			<li>V klubovej evidencii otvor <b>Turnaje</b> (alebo <b>Rebríček</b>) a klikni na <b>Kopírovať pre web</b>. Skopíruje sa kalendár aj rebríček naraz.</li>
			<li>Sem do políčka vlož skopírovaný text (Ctrl+V, na mobile podržať prst › Vložiť). Starý text sa nahradí.</li>
			<li>Klikni na <b>Uložiť kalendár</b>.</li>
		</ol>
		<p><?php if ( $d ) : ?>Teraz je na webe <b><?php echo (int) count( $d['akcie'] ); ?> akcií</b>, naposledy uložené <?php echo esc_html( mysql2date( 'j. n. Y H:i', $d['ulozene'] ) ); ?>. <?php else : ?>Kalendár zatiaľ nie je vložený, stránka ukazuje len akcie pridané vo WordPresse. <?php endif; ?>
		<?php $rk = ilyo_rk_data(); echo $rk ? 'Rebríček: <b>' . (int) count( $rk['a'] ) . ' športovcov</b>. ' : 'Rebríček zatiaľ nie je vložený. '; ?>
		<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank">Pozrieť kalendár</a><?php endif; ?>
		<?php if ( ilyo_vys_page_id() ) : ?> · <a href="<?php echo esc_url( get_permalink( ilyo_vys_page_id() ) ); ?>" target="_blank">Pozrieť rebríček</a><?php endif; ?></p>
		<form method="post">
			<?php wp_nonce_field( 'ilyo_kal_save' ); ?>
			<textarea name="ilyo_kal" rows="10" style="width:100%;max-width:760px;font-family:monospace;font-size:12px" placeholder="Sem vlož text z evidencie…"></textarea>
			<p><button class="button button-primary button-large">Uložiť</button></p>
		</form>
	</div>
	<?php
}

/* ---- Stránka Výsledky (rebríček) ---- */

/** ID stránky Výsledky (vytvorí sa sama). */
function ilyo_vys_page_id() {
	$id = (int) get_option( 'ilyo_vys_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_vys_page_done' ) ) { return; }
	$p  = get_page_by_path( 'vysledky' );
	$id = $p ? $p->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Výsledky', 'post_name' => 'vysledky', 'post_content' => '' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_vys_page', (int) $id ); update_option( 'ilyo_vys_page_done', 1 ); }
} );

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_vys_page_id();
	if ( $id && is_page( $id ) ) { $t = get_template_directory() . '/page-vysledky.php'; if ( file_exists( $t ) ) { return $t; } }
	return $tpl;
} );

add_action( 'wp_enqueue_scripts', function () {
	$id = ilyo_vys_page_id();
	$rk = ilyo_rk_data();
	if ( ! $rk ) { return; }
	if ( ( $id && is_page( $id ) ) || is_front_page() ) {
		wp_enqueue_style( 'ilyo-rebricek', ILYO_URI . '/assets/css/rebricek.css', array( 'ilyo-main' ), ILYO_VER );
	}
	if ( $id && is_page( $id ) ) {
		wp_enqueue_script( 'ilyo-rebricek', ILYO_URI . '/assets/js/rebricek.js', array(), ILYO_VER, true );
		wp_add_inline_script( 'ilyo-rebricek', 'window.ILYO_RK=' . wp_json_encode( $rk ) . ';', 'before' );
	}
}, 20 );

/** URL stránky Výsledky, keď je rebríček vložený. */
function ilyo_vys_url() {
	$id = ilyo_vys_page_id();
	return $id && ilyo_rk_data() ? get_permalink( $id ) : '';
}

/** Odkaz Výsledky do hlavného menu hneď za Kalendár (len keď je rebríček vložený a odkaz v menu ešte nie je). */
add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	if ( empty( $args->theme_location ) || 'hlavne' !== $args->theme_location ) { return $items; }
	$url = ilyo_vys_url();
	$id  = ilyo_vys_page_id();
	if ( ! $url || false !== strpos( $items, 'href="' . esc_url( $url ) . '"' ) || false !== strpos( $items, 'menu-item-object-id-' . $id ) ) { return $items; }
	$li = '<li class="menu-item ilyo-vys' . ( is_page( $id ) ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( $url ) . '">Výsledky</a></li>';
	if ( preg_match_all( '/<li[^>]*>(?:(?!<li).)*?<\/li>/s', $items, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as $x ) {
			if ( preg_match( '/>\s*Kalend[aá]r\s*</u', $x[0] ) || false !== strpos( $x[0], '#turnaje' ) || false !== strpos( $x[0], '/turnaje/' ) ) {
				$pos = $x[1] + strlen( $x[0] );
				return substr( $items, 0, $pos ) . $li . substr( $items, $pos );
			}
		}
	}
	return $items . $li;
}, 9, 2 );

/** Pás s najlepšími športovcami (úvodná stránka). */
function ilyo_rk_strip() {
	$url = ilyo_vys_url();
	if ( ! $url ) { return; }
	$cols = array( 'Zápas (kyorugi)' => ilyo_rk_top( 0 ), 'Poomsae' => ilyo_rk_top( 1 ) );
	if ( ! array_filter( $cols ) ) { return; }
	$rk = ilyo_rk_data();
	$yr = $rk['do'] ? substr( $rk['do'], 0, 4 ) : current_time( 'Y' );
	?>
	<section id="rebricek" class="rk-strip"><div class="wrap">
		<div class="sh"><div><span class="kick">ILYO Ranking <?php echo esc_html( $yr ); ?></span><h2>Najlepší športovci</h2></div><a class="more" href="<?php echo esc_url( $url ); ?>">Celý rebríček →</a></div>
		<div class="rk-top">
			<?php foreach ( $cols as $label => $top ) : if ( ! $top ) { continue; } ?>
			<div class="tile"><h3><?php echo esc_html( $label ); ?></h3><ol>
				<?php foreach ( $top as $i => $x ) : ?>
				<li><i><?php echo (int) $i + 1; ?></i><span><?php echo esc_html( $x['n'] ); ?></span><b><?php echo esc_html( str_replace( '.', ',', (string) round( $x['p'], 1 ) ) ); ?> <small>b.</small></b></li>
				<?php endforeach; ?>
			</ol></div>
			<?php endforeach; ?>
		</div>
	</div></section>
	<?php
}
