<?php
/**
 * Stránka Prihláška: formulár pre nových členov (spracovanie v inc/prihlaska.php).
 * Texty: Vzhľad › Prispôsobiť › ILYO – obsah stránky › Prihláška nových členov.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$st   = $GLOBALS['ilyo_prih_state'];
$err  = $st['errors'];
$v    = $st['data'];
$ok   = ! $err && isset( $_GET['odoslane'] ); // phpcs:ignore
$kat  = isset( $v['kategoria'] ) ? $v['kategoria'] : '';
$skup = ilyo_prih_skupiny();
if ( ! $kat && isset( $_GET['kategoria'] ) ) { // phpcs:ignore
	$slug = sanitize_title( wp_unslash( $_GET['kategoria'] ) ); // phpcs:ignore
	foreach ( $skup as $s ) { if ( $s->post_name === $slug ) { $kat = $s->post_title; } }
}
$val = function ( $k ) use ( $v ) { return isset( $v[ $k ] ) ? $v[ $k ] : ''; };
$fe  = function ( $k ) use ( $err ) { return isset( $err[ $k ] ) ? '<span class="pf-err" id="e-' . esc_attr( $k ) . '">' . esc_html( $err[ $k ] ) . '</span>' : ''; };
$ia  = function ( $k ) use ( $err ) { return isset( $err[ $k ] ) ? ' aria-invalid="true" aria-describedby="e-' . esc_attr( $k ) . '"' : ''; };
$phone = ilyo_mod( 'phone' );
$t     = time();
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<?php if ( ilyo_mod( 'prih_kick' ) ) : ?><span class="kick"><?php echo esc_html( ilyo_mod( 'prih_kick' ) ); ?></span><?php endif; ?>
	<h1><?php echo esc_html( ilyo_mod( 'prih_title' ) ); ?></h1>
</div></section>
<div class="wrap prih-page" id="formular">
	<div class="prih">
		<div class="tile pf">
		<?php if ( $ok ) : ?>
			<div class="pf-ok" role="status"><b>✓</b><h2>Prihláška odoslaná</h2><p><?php echo esc_html( ilyo_mod( 'prih_ok' ) ); ?></p><a class="btn o" href="<?php echo esc_url( home_url( '/' ) ); ?>">Späť na úvod</a></div>
		<?php else : ?>
			<?php if ( ilyo_mod( 'prih_intro' ) ) : ?><p class="pf-intro"><?php echo esc_html( ilyo_mod( 'prih_intro' ) ); ?></p><?php endif; ?>
			<?php if ( $err ) : ?><div class="pf-alert" role="alert"><?php echo isset( $err['_'] ) ? esc_html( $err['_'] ) : 'Prihlášku sme neodoslali. Opravte, prosím, označené polia.'; ?></div><?php endif; ?>
			<form method="post" action="<?php echo esc_url( get_permalink() ); ?>#formular" novalidate>
				<input type="hidden" name="ilyo_prihlaska" value="1">
				<input type="hidden" name="ilyo_t" value="<?php echo esc_attr( ! empty( $st['token'] ) ? $st['token'] : ilyo_prih_token( $t ) ); ?>">
				<div class="pf-hp" aria-hidden="true"><label>Nechajte prázdne <input type="text" name="ilyo_hp" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true"></label></div>

				<div class="pf-row">
					<label class="pf-f pf-wide"><span>Meno a priezvisko člena *</span>
						<input type="text" name="meno" required autocomplete="name" maxlength="120" value="<?php echo esc_attr( $val( 'meno' ) ); ?>"<?php echo $ia( 'meno' ); // phpcs:ignore ?>><?php echo $fe( 'meno' ); // phpcs:ignore ?></label>
					<label class="pf-f"><span>Dátum narodenia *</span>
						<input type="date" name="narodenie" required max="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" min="1910-01-01" value="<?php echo esc_attr( $val( 'narodenie' ) ); ?>" data-dnes="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"<?php echo $ia( 'narodenie' ); // phpcs:ignore ?>><?php echo $fe( 'narodenie' ); // phpcs:ignore ?></label>
					<label class="pf-f"><span>Kategória *</span>
						<select name="kategoria" required<?php echo $ia( 'kategoria' ); // phpcs:ignore ?>>
							<option value="">Vyberte…</option>
							<?php foreach ( $skup as $s ) : $vek = ilyo_meta( 'vek', $s->ID ); ?>
							<option value="<?php echo esc_attr( $s->post_title ); ?>"<?php selected( $kat, $s->post_title ); ?>><?php echo esc_html( $s->post_title . ( $vek && preg_match( '/\d/', $vek ) ? ' (' . $vek . ( preg_match( '/^\d+(\s*[–-]\s*\d+|\s*\+)$/u', $vek ) ? ' r.' : '' ) . ')' : '' ) ); ?></option>
							<?php endforeach; ?>
							<option value="Neviem, poraďte mi"<?php selected( $kat, 'Neviem, poraďte mi' ); ?>>Neviem, poraďte mi</option>
						</select><?php echo $fe( 'kategoria' ); // phpcs:ignore ?></label>
				</div>

				<div class="pf-zz" data-zz>
					<p class="pf-note">Člen je mladší ako 18 rokov – vyplňte, prosím, e-mail rodiča alebo iného zákonného zástupcu.</p>
					<label class="pf-f"><span>E-mail zákonného zástupcu *</span>
						<input type="email" name="zz_email" autocomplete="email" maxlength="120" value="<?php echo esc_attr( $val( 'zz_email' ) ); ?>"<?php echo $ia( 'zz_email' ); // phpcs:ignore ?>><?php echo $fe( 'zz_email' ); // phpcs:ignore ?></label>
				</div>

				<div class="pf-row">
					<label class="pf-f"><span>E-mail člena <em data-email-req>*</em><small data-email-opt>(nepovinné)</small></span>
						<input type="email" name="email" maxlength="120" value="<?php echo esc_attr( $val( 'email' ) ); ?>"<?php echo $ia( 'email' ); // phpcs:ignore ?>><?php echo $fe( 'email' ); // phpcs:ignore ?></label>
					<label class="pf-f"><span>Telefónne číslo *</span>
						<input type="tel" name="telefon" required autocomplete="tel" maxlength="30" placeholder="0905 123 456" value="<?php echo esc_attr( $val( 'telefon' ) ); ?>"<?php echo $ia( 'telefon' ); // phpcs:ignore ?>><?php echo $fe( 'telefon' ); // phpcs:ignore ?></label>
				</div>

				<label class="pf-f"><span>Poznámka <small>(nepovinné)</small></span>
					<textarea name="poznamka" rows="3" maxlength="2000" placeholder="Napr. predchádzajúce skúsenosti s bojovými umeniami, otázky…"><?php echo esc_textarea( $val( 'poznamka' ) ); ?></textarea></label>

				<label class="pf-check"><input type="checkbox" name="suhlas" value="1" required<?php checked( ! empty( $v['suhlas'] ) ); ?><?php echo $ia( 'suhlas' ); // phpcs:ignore ?>>
					<span><?php echo esc_html( ilyo_mod( 'prih_gdpr' ) ); ?><?php if ( get_privacy_policy_url() ) : ?> <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" target="_blank" rel="noopener">Viac o ochrane osobných údajov</a><?php endif; ?> *</span></label>
				<?php echo $fe( 'suhlas' ); // phpcs:ignore ?>
				<?php if ( ilyo_mod( 'prih_platby' ) ) : $pop_url = function_exists( 'ilyo_poplatky_url' ) ? ilyo_poplatky_url() : ''; ?>
				<label class="pf-check"><input type="checkbox" name="platby" value="1" required<?php checked( ! empty( $v['platby'] ) ); ?><?php echo $ia( 'platby' ); // phpcs:ignore ?>>
					<span><?php echo esc_html( ilyo_mod( 'prih_platby' ) ); ?><?php if ( $pop_url ) : ?> <a href="<?php echo esc_url( $pop_url ); ?>" target="_blank" rel="noopener">Poplatky a platobné podmienky</a><?php endif; ?> *</span></label>
				<?php echo $fe( 'platby' ); // phpcs:ignore ?>
				<?php endif; ?>
				<?php if ( ilyo_mod( 'prih_zz' ) ) : ?><p class="pf-zznote"><?php echo esc_html( ilyo_mod( 'prih_zz' ) ); ?></p><?php endif; ?>

				<div class="pf-send"><button class="btn" type="submit">Odoslať prihlášku</button><small>* povinné údaje</small></div>
			</form>
		<?php endif; ?>
		</div>
		<aside class="tile pf-aside">
			<h3>Čo bude ďalej</h3>
			<ol>
				<li>Prihláška príde trénerom klubu.</li>
				<li>Ozveme sa vám e-mailom alebo telefonicky a dohodneme prvý tréning.</li>
				<li>Prvý tréning je zadarmo. Stačí tepláky, tričko a pitie, cvičí sa naboso na tatami.</li>
			</ol>
			<?php if ( $phone ) : ?><p>Radšej telefonicky?<br><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><b><?php echo esc_html( $phone ); ?></b></a><?php echo ilyo_mod( 'coach_name' ) ? ' · ' . esc_html( ilyo_mod( 'coach_name' ) ) : ''; ?></p><?php endif; ?>
			<?php if ( function_exists( 'ilyo_poplatky_url' ) && ilyo_poplatky_url() ) : ?><p><a class="more" href="<?php echo esc_url( ilyo_poplatky_url() ); ?>">Poplatky →</a></p><?php endif; ?>
		</aside>
	</div>
	<?php if ( trim( get_the_content() ) ) : ?><div class="content"><?php the_content(); ?></div><?php endif; ?>
</div>
<?php endwhile;
get_footer();
