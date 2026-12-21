<?php
/**
 * Stránka Prihláška na akciu (spracovanie v inc/prihlaska-akcia.php).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$st    = $GLOBALS['ilyo_pa_state'];
$err   = $st['errors'];
$v     = $st['data'];
$ok    = ! $err && isset( $_GET['odoslane'] ); // phpcs:ignore
$akcie = ilyo_pa_akcie();
$sel   = isset( $v['akcia_k'] ) ? $v['akcia_k'] : '';
if ( ! $sel && isset( $_GET['akcia'] ) ) { // phpcs:ignore
	$an = sanitize_text_field( rawurldecode( wp_unslash( $_GET['akcia'] ) ) ); // phpcs:ignore
	$ad = isset( $_GET['d'] ) ? sanitize_text_field( wp_unslash( $_GET['d'] ) ) : ''; // phpcs:ignore
	foreach ( $akcie as $a ) { if ( $a['n'] === $an && ( ! $ad || $a['d'] === $ad ) ) { $sel = $a['k']; break; } }
}
$akt = null;
foreach ( $akcie as $a ) { if ( $a['k'] === $sel ) { $akt = $a; } }
$val = function ( $k ) use ( $v ) { return isset( $v[ $k ] ) ? $v[ $k ] : ''; };
$fe  = function ( $k ) use ( $err ) { return isset( $err[ $k ] ) ? '<span class="pf-err" id="e-' . esc_attr( $k ) . '">' . esc_html( $err[ $k ] ) . '</span>' : ''; };
$ia  = function ( $k ) use ( $err ) { return isset( $err[ $k ] ) ? ' aria-invalid="true" aria-describedby="e-' . esc_attr( $k ) . '"' : ''; };
$cal = get_post_type_archive_link( 'turnaj' );
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick">Súťaže a akcie</span>
	<h1>Prihláška na akciu</h1>
</div></section>
<div class="wrap prih-page" id="formular">
	<div class="prih">
		<div class="tile pf">
		<?php if ( $ok ) : ?>
			<div class="pf-ok" role="status"><b>✓</b><h2>Prihláška odoslaná</h2><p>Ďakujeme, prihlášku<?php echo isset( $_GET['akcia'] ) ? ' na akciu ' . esc_html( sanitize_text_field( rawurldecode( wp_unslash( $_GET['akcia'] ) ) ) ) : ''; // phpcs:ignore ?> sme prijali. Potvrdenie sme vám poslali e-mailom.</p>
				<div class="actions" style="justify-content:center"><?php if ( $akt ) : ?><a class="btn" href="<?php echo esc_url( ilyo_pa_url( $akt['n'], $akt['d'] ) ); ?>">Prihlásiť ďalšieho športovca</a><?php endif; ?><?php if ( $cal ) : ?><a class="btn o" href="<?php echo esc_url( $cal ); ?>">Kalendár</a><?php endif; ?></div></div>
		<?php elseif ( ! $akt ) : ?>
			<?php if ( isset( $_GET['akcia'] ) ) : // phpcs:ignore ?><div class="pf-alert" role="alert">Na túto akciu sa teraz nedá prihlásiť. Prihlasovanie sa otvára 1. deň mesiaca pred akciou, napr. na februárové akcie od 1. januára.</div><?php endif; ?>
			<p class="pf-intro">Na akciu sa prihlásite priamo z kalendára: pri akcii kliknite na <b>Prihlásiť sa</b>.<?php if ( $cal ) : ?> <a class="more" href="<?php echo esc_url( $cal ); ?>">Kalendár akcií →</a><?php endif; ?></p>
		<?php else : ?>
			
			<?php if ( $err ) : ?><div class="pf-alert" role="alert"><?php echo isset( $err['_'] ) ? esc_html( $err['_'] ) : 'Prihlášku sme neodoslali. Opravte, prosím, označené polia.'; ?></div><?php endif; ?>
			<form method="post" action="<?php echo esc_url( get_permalink() ); ?>#formular" novalidate>
				<input type="hidden" name="ilyo_pa" value="1">
				<input type="hidden" name="ilyo_t" value="<?php echo esc_attr( ! empty( $st['token'] ) ? $st['token'] : ilyo_prih_token( time() ) ); ?>">
				<div class="pf-hp" aria-hidden="true"><label>Nechajte prázdne <input type="text" name="ilyo_hp" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true"></label></div>

				<input type="hidden" name="akcia" value="<?php echo esc_attr( $akt['k'] ); ?>">
				<div class="pf-akcia"><span>Prihláška na akciu</span><b><?php echo esc_html( $akt['n'] ); ?></b><small><?php echo esc_html( ilyo_date( $akt['d'] ) . ( $akt['d2'] && $akt['d2'] !== $akt['d'] ? ' – ' . ilyo_date( $akt['d2'] ) : '' ) . ( $akt['m'] ? ' · ' . $akt['m'] : '' ) ); ?></small><?php echo $fe( 'akcia' ); // phpcs:ignore ?></div>

				<label class="pf-f"><span>Meno a priezvisko športovca *</span>
					<input type="text" name="meno" required maxlength="120" value="<?php echo esc_attr( $val( 'meno' ) ); ?>"<?php echo $ia( 'meno' ); // phpcs:ignore ?>><?php echo $fe( 'meno' ); // phpcs:ignore ?></label>

				<div class="pf-row">
					<label class="pf-f"><span>E-mail *</span>
						<input type="email" name="email" required autocomplete="email" maxlength="120" value="<?php echo esc_attr( $val( 'email' ) ); ?>"<?php echo $ia( 'email' ); // phpcs:ignore ?>><?php echo $fe( 'email' ); // phpcs:ignore ?></label>
					<label class="pf-f"><span>Telefónne číslo *</span>
						<input type="tel" name="telefon" required autocomplete="tel" maxlength="30" placeholder="0905 123 456" value="<?php echo esc_attr( $val( 'telefon' ) ); ?>"<?php echo $ia( 'telefon' ); // phpcs:ignore ?>><?php echo $fe( 'telefon' ); // phpcs:ignore ?></label>
				</div>

				<label class="pf-check"><input type="checkbox" name="suhlas" value="1" required<?php checked( ! empty( $v['suhlas'] ) ); ?><?php echo $ia( 'suhlas' ); // phpcs:ignore ?>>
					<span><?php echo esc_html( ilyo_mod( 'prih_gdpr' ) ); ?><?php if ( get_privacy_policy_url() ) : ?> <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" target="_blank" rel="noopener">Viac o ochrane osobných údajov</a><?php endif; ?> *</span></label>
				<?php echo $fe( 'suhlas' ); // phpcs:ignore ?>

				<div class="pf-send"><button class="btn" type="submit">Odoslať prihlášku</button><small>* povinné údaje</small></div>
			</form>
		<?php endif; ?>
		</div>
		<aside class="tile pf-aside">
			<h3>Dobré vedieť</h3>
			<ol>
				<li>Jedna prihláška = jeden športovec. Ďalšieho prihlásite po odoslaní.</li>
				<li>Prihláška príde trénerom klubu, ktorí sa vám ozvú s podrobnosťami.</li>
				<li>Uzávierky a propozície nájdete v kalendári akcií.</li>
			</ol>
			<?php if ( $cal ) : ?><p><a class="more" href="<?php echo esc_url( $cal ); ?>">Kalendár akcií →</a></p><?php endif; ?>
		</aside>
	</div>
</div>
<?php endwhile;
get_footer();
