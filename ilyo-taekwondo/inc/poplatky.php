<?php
/**
 * Stránka Poplatky: obsah sa upravuje vo Vzhľad › Prispôsobiť › ILYO – obsah stránky › Poplatky.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Predvolené texty (podľa cenníka platného od 1. 1. 2025). */
function ilyo_poplatky_defaults() {
	return array(
		'pop_title'    => 'Poplatky',
		'pop_kick'     => 'Cenník klubu',
		'pop_sub'      => 'Platné od 1. januára 2025',
		'pop_intro'    => 'Všetky poplatky platíte prevodom na účet klubu. Údaje k platbe nájdete v rámčeku Ako zaplatiť.',
		'pop_acc'      => 'Športový klub polície – ILYO Taekwondo Košice',
		'pop_iban'     => 'SK23 8330 0000 0026 0144 9566',
		'pop_menu_auto' => 1,
		'pop_m_price'  => '60 €',
		'pop_m_unit'   => 'mesačne',
		'pop_m_text'   => 'Bežný mesačný poplatok za tréningy v klube.',
		'pop_family'   => "2 členovia rodiny | 100 €\n3 členovia rodiny | 150 €\n4. člen rodiny | zdarma",
		'pop_family_note' => 'Rodinná zľava platí pre súrodencov aj pre rodiča s dieťaťom.',
		'pop_m_vs'     => 'meno cvičencov a mesiac, za ktorý platíte',
		'pop_min_price' => '20 €',
		'pop_min_title' => 'Minimálny mesačný poplatok',
		'pop_min_text' => "Platí cvičenec, ktorý sa v mesiaci zúčastní 0 až 3 tréningov a vopred nezrušil svoju registráciu v klube.\nPlatí aj v čase, keď tréningy nemôžu prebiehať z dôvodov, ktoré nespôsobil klub, a počas prázdnin v júli a auguste.",
		'pop_min_ask'  => 'Znížený poplatok sa neuplatňuje automaticky. Ak ste v mesiaci boli najviac na 3 tréningoch, požiadajte oň trénera alebo nám napíšte e-mail.',
		'pop_min_vs'   => 'variabilný symbol zo systému Paysy, meno cvičenca a mesiac',
		'pop_ind_price' => '20 €',
		'pop_ind_unit' => '1 tréning',
		'pop_ind_title' => 'Individuálny tréning',
		'pop_ind_text' => 'Tréning, kde jeden tréner vedie najviac 2 cvičencov. Zameranie si určíte vy (alebo rodič), prípadne ho odporučí tréner. Individuálny prístup pomáha rýchlejšie napredovať.',
		'pop_ind_vs'   => 'meno cvičenca a „ind. tréning“',
		'pop_year'     => "10 € | ŠKP | Ročný poplatok do Športového klubu polície | Povinný pre každého člena klubu.\n35 € | SATKD WT | Ročný poplatok do Slovenskej asociácie taekwondo WT | Platí každý člen, ktorý ide na akciu SATKD alebo na skúšky.",
		'pop_year_vs'  => 'meno cvičenca a „ročné poplatky“ a rok',
		'pop_exam'     => "30 € | 9. – 5. gup | bielo-žltý až zeleno-modrý opasok\n35 € | od 4. gupu | od modrého opasku\n50 € | skúška o 2 stupne | biely → žltý alebo žltý → zelený",
		'pop_exam_note' => 'Opasok nie je zahrnutý v poplatku za skúšky.',
		'pop_exam_vs'  => 'meno cvičenca a „skúšky“',
		'pop_outro'    => '',
	);
}

/** Polia pre Prispôsobiť (pridané do panelu ILYO v customizer.php). */
function ilyo_poplatky_fields() {
	return array(
		'pop_title'     => array( 'Nadpis stránky a názov v menu', 'text', 'Napr. Poplatky, Cenník, Členské príspevky.' ),
		'pop_menu_auto' => array( 'Pridať odkaz do hlavného menu automaticky', 'checkbox', 'Ak si menu skladáte sami (Vzhľad › Menu), môžete toto vypnúť a stránku pridať ručne.' ),
		'pop_kick'      => array( 'Malý nadpis nad nadpisom', 'text' ),
		'pop_sub'       => array( 'Platnosť cenníka', 'text', 'Napr. Platné od 1. januára 2027.' ),
		'pop_intro'     => array( 'Úvodný text', 'textarea' ),
		'pop_acc'       => array( 'Platba – názov účtu', 'text' ),
		'pop_iban'      => array( 'Platba – IBAN', 'text' ),
		'pop_m_price'   => array( 'Mesačný poplatok – suma', 'text', 'Prázdne pole = časť sa nezobrazí. Platí pre všetky sumy nižšie.' ),
		'pop_m_unit'    => array( 'Mesačný poplatok – za čo', 'text' ),
		'pop_m_text'    => array( 'Mesačný poplatok – text', 'textarea' ),
		'pop_family'    => array( 'Rodinná zľava', 'textarea', 'Jeden riadok = jedna položka: popis | suma. Príklad: 2 členovia rodiny | 100 €' ),
		'pop_family_note' => array( 'Rodinná zľava – poznámka', 'text' ),
		'pop_m_vs'      => array( 'Mesačný poplatok – čo napísať do poznámky k platbe', 'text', 'Zobrazí sa v rámčeku Ako zaplatiť. Prázdne pole = riadok sa nezobrazí.' ),
		'pop_min_title' => array( 'Minimálny poplatok – nadpis', 'text' ),
		'pop_min_price' => array( 'Minimálny poplatok – suma', 'text' ),
		'pop_min_text'  => array( 'Minimálny poplatok – kedy sa platí', 'textarea', 'Každý riadok sa zobrazí ako samostatná odrážka.' ),
		'pop_min_ask'   => array( 'Minimálny poplatok – upozornenie (žiadosť)', 'textarea', 'Zvýraznená posledná odrážka. Prázdne pole = nezobrazí sa.' ),
		'pop_min_vs'    => array( 'Minimálny poplatok – čo napísať do poznámky k platbe', 'text', 'Zobrazí sa v rámčeku Ako zaplatiť. Prázdne pole = riadok sa nezobrazí.' ),
		'pop_ind_title' => array( 'Individuálny tréning – nadpis', 'text' ),
		'pop_ind_price' => array( 'Individuálny tréning – suma', 'text' ),
		'pop_ind_unit'  => array( 'Individuálny tréning – za čo', 'text' ),
		'pop_ind_text'  => array( 'Individuálny tréning – text', 'textarea' ),
		'pop_ind_vs'    => array( 'Individuálny tréning – čo napísať do poznámky k platbe', 'text', 'Zobrazí sa v rámčeku Ako zaplatiť. Prázdne pole = riadok sa nezobrazí.' ),
		'pop_year'      => array( 'Ročné poplatky', 'textarea', 'Jeden riadok = jeden poplatok: suma | skratka | popis | kto platí. Prázdne pole = časť sa nezobrazí.' ),
		'pop_year_vs'   => array( 'Ročné poplatky – čo napísať do poznámky k platbe', 'text', 'Zobrazí sa v rámčeku Ako zaplatiť. Prázdne pole = riadok sa nezobrazí.' ),
		'pop_exam'      => array( 'Skúšky technickej vyspelosti', 'textarea', 'Jeden riadok = jedna skúška: suma | stupeň | opasky. Prázdne pole = časť sa nezobrazí.' ),
		'pop_exam_note' => array( 'Skúšky – poznámka', 'text' ),
		'pop_exam_vs'   => array( 'Skúšky – čo napísať do poznámky k platbe', 'text', 'Zobrazí sa v rámčeku Ako zaplatiť. Prázdne pole = riadok sa nezobrazí.' ),
		'pop_outro'     => array( 'Text na konci stránky (nepovinné)', 'textarea', 'Ďalší text môžete napísať aj priamo do stránky Poplatky (Stránky › Poplatky), zobrazí sa pod cenníkom.' ),
	);
}

/** Riadky „a | b | c“ → pole polí. */
function ilyo_pipe_rows( $txt, $min = 2 ) {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $txt ) as $line ) {
		if ( '' === trim( $line ) ) { continue; }
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( count( $p ) < $min ) { continue; }
		$rows[] = $p;
	}
	return $rows;
}

/** ID stránky Poplatky (vytvorí ju, ak ešte neexistuje). */
function ilyo_poplatky_page_id() {
	$id = (int) get_option( 'ilyo_pop_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) { return $id; }
	return 0;
}

add_action( 'init', function () {
	if ( get_option( 'ilyo_pop_page_done' ) ) { return; }
	$p = get_page_by_path( 'poplatky' );
	$id = $p ? $p->ID : wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Poplatky',
		'post_name'    => 'poplatky',
		'post_content' => '',
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'ilyo_pop_page', (int) $id );
		update_option( 'ilyo_pop_page_done', 1 );
	}
} );

/** Stránka Poplatky použije vlastnú šablónu. */
add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_poplatky_page_id();
	if ( $id && is_page( $id ) ) {
		$t = get_template_directory() . '/page-poplatky.php';
		if ( file_exists( $t ) ) { return $t; }
	}
	return $tpl;
} );

/** Nadpis v záložke prehliadača podľa Prispôsobiť. */
add_filter( 'document_title_parts', function ( $parts ) {
	$id = ilyo_poplatky_page_id();
	if ( $id && is_page( $id ) ) { $parts['title'] = ilyo_mod( 'pop_title' ); }
	return $parts;
} );

/** Odkaz do hlavného menu, ak tam ešte nie je. */
add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
	if ( empty( $args->theme_location ) || 'hlavne' !== $args->theme_location ) { return $items; }
	if ( ! ilyo_mod( 'pop_menu_auto' ) ) { return $items; }
	$id = ilyo_poplatky_page_id();
	if ( ! $id ) { return $items; }
	$url = get_permalink( $id );
	if ( false !== strpos( $items, 'href="' . esc_url( $url ) . '"' ) || false !== strpos( $items, 'page-item-' . $id ) || false !== strpos( $items, 'menu-item-object-id-' . $id ) ) { return $items; }
	$cls = is_page( $id ) ? ' current-menu-item' : '';
	$li  = '<li class="menu-item ilyo-pop' . $cls . '"><a href="' . esc_url( $url ) . '">' . esc_html( ilyo_mod( 'pop_title' ) ) . '</a></li>';
	// pred tlačidlo (posledná položka s triedou btn), inak na koniec
	if ( preg_match( '/<li[^>]*>(?:(?!<li).)*class="[^"]*\bbtn\b[^"]*"(?:(?!<li).)*<\/li>\s*$/s', $items, $m, PREG_OFFSET_CAPTURE ) ) {
		return substr( $items, 0, $m[0][1] ) . $li . substr( $items, $m[0][1] );
	}
	return $items . $li;
}, 10, 2 );

/** URL stránky Poplatky (pre predvolené menu). */
function ilyo_poplatky_url() {
	$id = ilyo_poplatky_page_id();
	return $id ? get_permalink( $id ) : '';
}

/** Riadok „Do poznámky k platbe napíšte…“. */
function ilyo_pop_note( $key ) {
	$v = ilyo_mod( $key );
	if ( ! $v ) { return ''; }
	return '<p class="pnote"><b>Do poznámky k platbe:</b> ' . esc_html( $v ) . '</p>';
}

/** Celý cenník (HTML). */
function ilyo_poplatky_render() {
	ob_start();
	$iban = ilyo_mod( 'pop_iban' );
	$acc  = ilyo_mod( 'pop_acc' );
	?>
	<div class="pop">
		<div class="pop-main">
			<?php if ( ilyo_mod( 'pop_m_price' ) ) : $fam = ilyo_pipe_rows( ilyo_mod( 'pop_family' ) ); ?>
			<div class="pcard pbig tile">
				<div class="plead">
					<span class="plbl"><?php echo esc_html( ilyo_mod( 'pop_m_unit' ) ); ?></span>
					<b class="pprice"><?php echo esc_html( ilyo_mod( 'pop_m_price' ) ); ?></b>
					<p><?php echo esc_html( ilyo_mod( 'pop_m_text' ) ); ?></p>
				</div>
				<?php if ( $fam ) : ?>
				<div class="pfam">
					<h3>Rodinná zľava</h3>
					<ul><?php foreach ( $fam as $r ) { echo '<li><span>' . esc_html( $r[0] ) . '</span><b>' . esc_html( $r[1] ) . '</b></li>'; } ?></ul>
					<?php if ( ilyo_mod( 'pop_family_note' ) ) : ?><small><?php echo esc_html( ilyo_mod( 'pop_family_note' ) ); ?></small><?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
			<?php endif; ?>

			<div class="pduo">
				<?php if ( ilyo_mod( 'pop_min_price' ) ) : ?>
				<div class="pcard tile">
					<h3><?php echo esc_html( ilyo_mod( 'pop_min_title' ) ); ?></h3>
					<b class="pprice sm"><?php echo esc_html( ilyo_mod( 'pop_min_price' ) ); ?> <small>/ mesiac</small></b>
					<ul class="pdots"><?php foreach ( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', ilyo_mod( 'pop_min_text' ) ) ) ) as $l ) { echo '<li>' . esc_html( $l ) . '</li>'; } if ( ilyo_mod( 'pop_min_ask' ) ) { echo '<li class="pask">' . esc_html( ilyo_mod( 'pop_min_ask' ) ) . '</li>'; } ?></ul>
				</div>
				<?php endif; ?>
				<?php if ( ilyo_mod( 'pop_ind_price' ) ) : ?>
				<div class="pcard tile">
					<h3><?php echo esc_html( ilyo_mod( 'pop_ind_title' ) ); ?></h3>
					<b class="pprice sm"><?php echo esc_html( ilyo_mod( 'pop_ind_price' ) ); ?> <small>/ <?php echo esc_html( ilyo_mod( 'pop_ind_unit' ) ); ?></small></b>
					<p><?php echo esc_html( ilyo_mod( 'pop_ind_text' ) ); ?></p>
				</div>
				<?php endif; ?>
			</div>

			<?php $yr = ilyo_pipe_rows( ilyo_mod( 'pop_year' ) ); if ( $yr ) : ?>
			<div class="pblock">
				<h2 class="ph2">Ročné poplatky</h2>
				<div class="prow">
					<?php foreach ( $yr as $r ) : ?>
					<div class="pcard tile pmini">
						<b class="pprice sm"><?php echo esc_html( $r[0] ); ?></b>
						<h3><?php echo esc_html( $r[1] ); ?></h3>
						<?php if ( isset( $r[2] ) ) : ?><p><?php echo esc_html( $r[2] ); ?></p><?php endif; ?>
						<?php if ( isset( $r[3] ) ) : ?><p class="pwho"><?php echo esc_html( $r[3] ); ?></p><?php endif; ?>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>

			<?php $ex = ilyo_pipe_rows( ilyo_mod( 'pop_exam' ) ); if ( $ex ) : ?>
			<div class="pblock">
				<h2 class="ph2">Skúšky technickej vyspelosti</h2>
				<div class="prow">
					<?php foreach ( $ex as $r ) : ?>
					<div class="pcard tile pmini">
						<b class="pprice sm"><?php echo esc_html( $r[0] ); ?></b>
						<h3><?php echo esc_html( $r[1] ); ?></h3>
						<?php if ( isset( $r[2] ) ) : ?><p><?php echo esc_html( $r[2] ); ?></p><?php endif; ?>
					</div>
					<?php endforeach; ?>
				</div>
				<?php if ( ilyo_mod( 'pop_exam_note' ) ) : ?><p class="pex"><?php echo esc_html( ilyo_mod( 'pop_exam_note' ) ); ?></p><?php endif; ?>
			</div>
			<?php endif; ?>
		</div>

		<?php if ( $iban ) : ?>
		<aside class="ppay dark">
			<h3>Ako zaplatiť</h3>
			<p class="ppl">Prevodom na účet</p>
			<?php if ( $acc ) : ?><p class="pacc"><?php echo esc_html( $acc ); ?></p><?php endif; ?>
			<div class="piban"><code><?php echo esc_html( $iban ); ?></code>
				<button type="button" class="pcopy" data-copy="<?php echo esc_attr( preg_replace( '/\s+/', '', $iban ) ); ?>">Kopírovať</button></div>
			<?php
			$vs = array(
				'pop_m_vs'    => 'Mesačný poplatok',
				'pop_min_vs'  => ilyo_mod( 'pop_min_title' ),
				'pop_ind_vs'  => ilyo_mod( 'pop_ind_title' ),
				'pop_year_vs' => 'Ročné poplatky',
				'pop_exam_vs' => 'Skúšky',
			);
			$vs = array_filter( $vs, function ( $k ) { return '' !== trim( (string) ilyo_mod( $k ) ); }, ARRAY_FILTER_USE_KEY );
			?>
			<p class="ptip">Do poznámky k platbe vždy uveďte <b>meno cvičenca</b> a za čo platíte:</p>
			<?php if ( $vs ) : ?>
			<ul class="pvs"><?php foreach ( $vs as $k => $lbl ) { echo '<li><b>' . esc_html( $lbl ) . '</b><span>' . esc_html( ilyo_mod( $k ) ) . '</span></li>'; } ?></ul>
			<?php endif; ?>
			<?php if ( ilyo_mod( 'phone' ) || ilyo_mod( 'email' ) ) : ?>
			<p class="pcontact">Otázky k platbám:<br>
				<?php if ( ilyo_mod( 'phone' ) ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', ilyo_mod( 'phone' ) ) ); ?>"><?php echo esc_html( ilyo_mod( 'phone' ) ); ?></a><br><?php endif; ?>
				<?php if ( ilyo_mod( 'email' ) ) : ?><a href="mailto:<?php echo esc_attr( ilyo_mod( 'email' ) ); ?>"><?php echo esc_html( ilyo_mod( 'email' ) ); ?></a><?php endif; ?>
			</p>
			<?php endif; ?>
		</aside>
		<?php endif; ?>
	</div>
	<?php if ( ilyo_mod( 'pop_outro' ) ) : ?><div class="content pout"><?php echo wpautop( esc_html( ilyo_mod( 'pop_outro' ) ) ); // phpcs:ignore ?></div><?php endif; ?>
	<script>document.querySelectorAll('.pcopy').forEach(function(b){b.addEventListener('click',function(){var t=b.getAttribute('data-copy');(navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).then(function(){b.textContent='Skopírované ✓';setTimeout(function(){b.textContent='Kopírovať'},2000)}).catch(function(){prompt('IBAN:',t)})})})</script>
	<?php
	return ob_get_clean();
}
