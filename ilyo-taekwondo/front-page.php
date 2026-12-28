<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$today = current_time( 'Y-m-d' );
$belt  = '<div class="belt" aria-hidden="true"><div class="b"></div></div>';
?>

<!-- ÚVOD -->
<section class="hero dark" id="top"><div class="glow"></div><div class="wrap hgrid">
	<div>
		<span class="badge"><i><?php echo esc_html( ilyo_mod( 'hero_badge_a' ) ); ?></i><?php echo esc_html( ilyo_mod( 'hero_badge' ) ); ?></span>
		<h1><?php echo esc_html( ilyo_mod( 'hero_t1' ) ); ?><br><span><?php echo esc_html( ilyo_mod( 'hero_t2' ) ); ?></span></h1>
		<p><?php echo esc_html( ilyo_mod( 'hero_text' ) ); ?></p>
		<div class="stats">
			<?php for ( $i = 1; $i <= 3; $i++ ) : if ( ! ilyo_mod( "stat{$i}_n" ) ) { continue; } ?>
			<div class="tile"><b><?php echo esc_html( ilyo_mod( "stat{$i}_n" ) ); ?></b><span><?php echo esc_html( ilyo_mod( "stat{$i}_t" ) ); ?></span></div>
			<?php endfor; ?>
		</div>
		<div class="actions">
			<?php if ( ilyo_mod( 'btn1_t' ) ) : ?><a class="btn" href="<?php echo esc_url( ilyo_mod( 'btn1_u' ) ); ?>"><?php echo esc_html( ilyo_mod( 'btn1_t' ) ); ?></a><?php endif; ?>
			<?php if ( ilyo_mod( 'btn2_t' ) ) : ?><a class="btn o" href="<?php echo esc_url( ilyo_mod( 'btn2_u' ) ); ?>"><?php echo esc_html( ilyo_mod( 'btn2_t' ) ); ?></a><?php endif; ?>
		</div>
	</div>
	<?php $hi = ilyo_mod( 'hero_img' ); ?>
	<?php if ( $hi && ilyo_mod( 'hero_striedat' ) ) : echo ilyo_uvod_fotky_html( $hi ); // phpcs:ignore ?>
	<?php else : ?>
	<div class="photo<?php echo $hi ? ' has-img' : ''; ?>">
		<?php if ( $hi ) : ?><img src="<?php echo esc_url( $hi ); ?>" alt="<?php echo esc_attr( ilyo_mod( 'hero_t2' ) ); ?>"><?php else : ?><span>Hlavná fotka klubu<br>(Vzhľad › Prispôsobiť › Úvod)</span><?php endif; ?>
		<?php if ( ilyo_mod( 'hero_chip_t' ) ) : ?><div class="chip"><b><?php echo esc_html( ilyo_mod( 'hero_chip_t' ) ); ?></b><small><?php echo esc_html( ilyo_mod( 'hero_chip_s' ) ); ?></small></div><?php endif; ?>
		<?php if ( ilyo_mod( 'hero_badge2_t' ) ) : ?><div class="chip chip2"><b><?php echo esc_html( ilyo_mod( 'hero_badge2_t' ) ); ?></b><small style="color:#fff"><?php echo esc_html( ilyo_mod( 'hero_badge2_s' ) ); ?></small></div><?php endif; ?>
	</div>
	<?php endif; ?>
</div></section>

<?php
// OZNAMY – bez dátumu alebo s platnosťou do dnes a neskôr
$oznamy = new WP_Query( array(
	'post_type'      => 'oznam',
	'posts_per_page' => 3,
	'meta_query'     => array(
		'relation' => 'OR',
		array( 'key' => 'ilyo_platnost', 'compare' => 'NOT EXISTS' ),
		array( 'key' => 'ilyo_platnost', 'value' => $today, 'compare' => '>=', 'type' => 'DATE' ),
	),
) );
if ( $oznamy->have_posts() ) : ?>
<section class="alerts" style="padding-top:30px"><div class="wrap"><div class="ozn"><div class="ic">!</div><ul>
	<?php while ( $oznamy->have_posts() ) : $oznamy->the_post(); $lnk = ilyo_meta( 'odkaz' ); $txt = wp_strip_all_tags( get_the_content() ); ?>
	<li><b><?php the_title(); ?></b><?php if ( $txt ) : ?> <span><?php echo esc_html( wp_trim_words( $txt, 22 ) ); ?></span><?php endif; ?><?php if ( $lnk ) : ?> <a href="<?php echo esc_url( $lnk ); ?>">Viac</a><?php endif; ?></li>
	<?php endwhile; wp_reset_postdata(); ?>
</ul><a class="more" href="<?php echo esc_url( get_post_type_archive_link( 'oznam' ) ); ?>">Všetky oznamy</a></div></div></section>
<?php endif; ?>

<?php // TRÉNINGY
$kt      = ilyo_kt_photos();
$skupiny = get_posts( array( 'post_type' => 'skupina', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
?>
<section id="treningy" style="overflow:hidden">
	<div class="frag fill" data-p=".12" style="left:-2%;bottom:-10px;font-size:clamp(110px,19vw,260px)" aria-hidden="true">Taekwondo</div>
	<div class="wrap">
		<div class="sh"><div><span class="kick">Kategórie a rozvrh</span><h2><?php echo esc_html( ilyo_mod( 'tr_title' ) ); ?></h2></div><p><?php echo esc_html( ilyo_mod( 'tr_text' ) ); ?></p></div>
		<?php $rz = ilyo_rozvrh_rows(); if ( $rz ) : ?>
		<div class="rz-cta"><button type="button" class="rz-btn" data-rozvrh>Týždenný rozvrh tréningov</button><span>Presné časy všetkých skupín na tento týždeň</span></div>
		<script type="application/json" id="ilyo-rozvrh-data"><?php echo wp_json_encode( array( 'title' => ilyo_mod( 'rozvrh_title' ), 'note' => ilyo_mod( 'rozvrh_note' ), 'rows' => $rz, 'para' => function_exists( 'ilyo_para_url' ) ? ilyo_para_url() : '', 'links' => array_map( function ( $x ) { return array( get_the_title( $x ), ilyo_skupina_url( $x ) ); }, $skupiny ) ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?></script>
		<?php endif; ?>
		<div class="grid">
			<?php foreach ( $skupiny as $s ) :
				$vek = ilyo_meta( 'vek', $s->ID ); $st = ilyo_meta( 'styl', $s->ID ); $bc = ilyo_meta( 'opasok', $s->ID );
				$num = preg_match( '/^\d+(\s*[–-]\s*\d+|\s*\+)$/u', $vek ); ?>
			<?php $cc = ilyo_cat_colors( get_the_title( $s ) ); if ( $cc ) { $st = ''; $sty = '--bc:' . $cc[0] . ';--kb:' . $cc[1]; } else { $sty = $bc ? '--bc:' . $bc : ''; } ?>
			<a class="k <?php echo esc_attr( $st ); ?>" href="<?php echo esc_url( ilyo_skupina_url( $s ) ); ?>"<?php echo $sty ? ' style="' . esc_attr( $sty ) . '"' : ''; ?>>
				<div class="age"><?php echo esc_html( $vek ); ?><?php echo $num ? '<small> rokov</small>' : ''; ?></div>
				<div><b><?php echo esc_html( get_the_title( $s ) ); ?></b><?php echo ilyo_casy_html( ilyo_skupina_casy( $s ) ); // phpcs:ignore ?><em><?php echo esc_html( ilyo_meta( 'popis', $s->ID ) ); ?></em></div>
			</a>
			<?php endforeach; ?>
		</div>
		<?php if ( ilyo_mod( 'tr_addr' ) ) : ?><p class="addr">📍 <?php echo esc_html( ilyo_mod( 'tr_addr' ) ); ?><?php if ( $rz ) : ?> · <a href="#rozvrh" data-rozvrh>Celý týždenný rozvrh →</a><?php endif; ?><?php if ( $kt ) : ?> · <a href="#telocvicna">Fotky telocvične →</a><?php endif; ?></p><?php endif; ?>
	</div>
</section>

<!-- AKO ZAČAŤ -->
<section id="zacat" style="background:var(--bg2);overflow:hidden">
	<div class="fig" data-p=".08" style="right:-60px;top:-60px;width:min(380px,60vw);--o:.07" aria-hidden="true"></div>
	<div class="wrap">
		<div class="sh"><div><span class="kick">Nábor</span><h2>Ako začať</h2></div><p><?php echo esc_html( ilyo_mod( 'step_intro' ) ); ?></p></div>
		<div class="steps"><?php for ( $i = 1; $i <= 3; $i++ ) : ?><div class="step tile"><h3><?php echo esc_html( ilyo_mod( "step{$i}_t" ) ); ?></h3><p><?php echo esc_html( ilyo_mod( "step{$i}_p" ) ); ?></p></div><?php endfor; ?></div>
		<?php if ( function_exists( 'ilyo_prihlaska_url' ) && ilyo_prihlaska_url() ) : ?><div class="actions zacat-prih"><a class="btn" href="<?php echo esc_url( ilyo_prihlaska_url() ); ?>">Vyplniť prihlášku online</a></div><?php endif; ?>
	</div>
</section>

<?php // TRÉNERI
$coaches = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
usort( $coaches, function ( $a, $b ) { return (int) ilyo_meta( 'hlavny', $b->ID ) - (int) ilyo_meta( 'hlavny', $a->ID ); } );
if ( $coaches ) : ?>
<section id="treneri" style="overflow:hidden">
	<div class="frag" data-p=".12" style="right:-4%;top:10px;font-size:clamp(100px,16vw,230px)" aria-hidden="true">Taekwon<span style="-webkit-text-stroke-color:rgba(224,18,27,.2)">do</span></div>
	<div class="wrap"><div class="sh"><div><span class="kick">Náš tím</span><h2>Tréneri</h2></div></div>
		<?php
		$ilyo_coach = function ( $c, $head ) {
			$kv = (string) ilyo_meta( 'kvalifikacia', $c->ID );
			if ( $head ) { $kv = preg_replace( '/^\s*Hlavný tréner\s*[·,\-–]?\s*/u', '', $kv ); }
			?>
			<div class="coach<?php echo $head ? ' head' : ''; ?>">
				<div class="av"><?php echo has_post_thumbnail( $c ) ? get_the_post_thumbnail( $c, 'large', array( 'alt' => esc_attr( get_the_title( $c ) ), 'loading' => 'lazy', 'sizes' => $head ? '(max-width: 600px) 100vw, (max-width: 900px) 50vw, 340px' : '(max-width: 900px) 50vw, 300px' ) ) : esc_html( ilyo_initials( get_the_title( $c ) ) ); // phpcs:ignore ?></div>
				<div class="tx"><?php if ( $head ) : ?><span class="kk">Hlavný tréner</span><?php endif; ?><b><?php echo esc_html( get_the_title( $c ) ); ?></b><?php if ( ilyo_meta( 'dan', $c->ID ) ) : ?><span class="dan"><?php echo esc_html( ilyo_meta( 'dan', $c->ID ) ); ?></span><?php endif; ?><small><?php echo esc_html( $kv ); ?></small></div>
			</div>
			<?php
		};
		$hlavni = array_values( array_filter( $coaches, function ( $c ) { return (bool) ilyo_meta( 'hlavny', $c->ID ); } ) );
		$ostatni = array_values( array_filter( $coaches, function ( $c ) { return ! ilyo_meta( 'hlavny', $c->ID ); } ) );
		foreach ( $hlavni as $c ) { $ilyo_coach( $c, true ); }
		?>
		<div class="coaches">
			<?php foreach ( $ostatni as $c ) { $ilyo_coach( $c, false ); } ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php echo $belt; // phpcs:ignore ?>

<?php // TURNAJE
$akcie = get_posts( array( 'post_type' => 'turnaj', 'numberposts' => 3, 'meta_key' => 'ilyo_datum', 'orderby' => 'meta_value', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'ilyo_datum', 'value' => $today, 'compare' => '>=', 'type' => 'DATE' ) ) ) );
$kal   = ilyo_mod( 'url_kalendar' ) ? ilyo_mod( 'url_kalendar' ) : get_post_type_archive_link( 'turnaj' );
?>
<section id="turnaje" class="dark"><div class="glow"></div><div class="wrap">
	<div class="sh"><div><span class="kick">Súťaže a akcie</span><h2>Kalendár</h2></div><a class="more" href="<?php echo esc_url( $kal ); ?>">Celý kalendár →</a></div>
	<div class="tix">
	<?php if ( $akcie ) : foreach ( $akcie as $i => $t ) :
		$td  = ilyo_meta( 'datum', $t->ID );
		$td2 = ilyo_meta( 'datum_do', $t->ID );
		$mi  = ilyo_meta( 'miesto', $t->ID );
		$rng = ilyo_rozsah( $td, $td2 );
		$tm  = strtotime( (string) $td );
		$stub = '<div class="stub"><small>' . esc_html( ilyo_mesiac_skratka( $td ) ) . '</small><b>' . esc_html( $tm ? date( 'j', $tm ) : '' ) . '</b><em>' . esc_html( ilyo_day_name( $td ) ) . '</em></div>';
		if ( 0 === $i ) :
			$uz = ilyo_meta( 'uzavierka', $t->ID );
			$pa = function_exists( 'ilyo_pa_url' ) && $td && ( ! $uz || $uz >= $today );
			$pu = ( $pa && ilyo_pa_otvorena( $td ) ) ? ilyo_pa_url( get_the_title( $t ), $td ) : '';
			$po = ( $pa && ! $pu ) ? ilyo_pa_info_od( $td ) : '';
			?>
		<div class="tk top"><?php echo $stub; // phpcs:ignore ?>
			<div class="tbody"><small>Najbližšia akcia · <?php echo esc_html( $rng ); ?></small><h3><a href="<?php echo esc_url( get_permalink( $t ) ); ?>"><?php echo esc_html( get_the_title( $t ) ); ?></a></h3><?php if ( $mi ) : ?><div class="m"><?php echo esc_html( $mi ); ?></div><?php endif; ?>
				<div class="meta">
					<div><b data-countdown="<?php echo esc_attr( $td ); ?>">–</b>dní do štartu</div>
					<?php if ( $uz ) : ?><div><b><?php echo esc_html( ilyo_date( $uz, false ) ); ?></b>uzávierka</div><?php endif; ?>
					<?php if ( ilyo_meta( 'cas', $t->ID ) ) : ?><div><b><?php echo esc_html( ilyo_meta( 'cas', $t->ID ) ); ?></b>program</div><?php endif; ?>
				</div>
				<div class="act"><?php if ( $pu ) : ?><a class="btn" href="<?php echo esc_url( $pu ); ?>">Prihlásiť sa</a><?php endif; ?><a class="btn<?php echo $pu ? ' o' : ''; ?>" href="<?php echo esc_url( get_permalink( $t ) ); ?>">Detail akcie</a><?php if ( $po ) : ?><small class="pa-od"><?php echo esc_html( $po ); ?></small><?php endif; ?></div>
			</div>
		</div>
		<?php else : ?>
		<a class="tk" href="<?php echo esc_url( get_permalink( $t ) ); ?>"><?php echo $stub; // phpcs:ignore ?>
			<div class="tbody"><small><?php echo esc_html( ilyo_za_dni( $td ) ); ?></small><h3><?php echo esc_html( get_the_title( $t ) ); ?></h3><div class="m"><?php echo esc_html( implode( ' · ', array_filter( array( $mi, $td2 && $td2 !== $td ? $rng : '' ) ) ) ); ?></div></div>
			<div class="act"><span class="go">→</span></div>
		</a>
		<?php endif; endforeach; else : ?>
		<div class="tk top"><div class="stub"><small>Čoskoro</small><b>…</b><em>&nbsp;</em></div><div class="tbody"><small>Najbližšia akcia</small><h3>Pripravujeme</h3><div class="m">Termíny ďalších akcií čoskoro doplníme.</div></div></div>
	<?php endif; ?>
	</div>
</div></section>

<?php if ( function_exists( 'ilyo_rk_strip' ) ) { ilyo_rk_strip(); } ?>

<?php // NOVINKY
$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
$news_url = ilyo_novinky_url();
?>
<section id="novinky" style="overflow:hidden">
	<div class="frag" data-p=".12" style="right:-3%;top:20px;font-size:clamp(160px,30vw,420px)" aria-hidden="true">ILYO</div>
	<div class="wrap">
		<div class="sh"><div><span class="kick">Čo je nové</span><h2>Novinky</h2></div><a class="more" href="<?php echo esc_url( $news_url ); ?>">Všetky novinky →</a></div>
		<?php if ( $news->have_posts() ) : ?>
		<div class="news"><?php $i = 0; while ( $news->have_posts() ) : $news->the_post(); ilyo_post_card( 0 === $i++ ); endwhile; wp_reset_postdata(); ?></div>
		<?php else : ?><p class="empty">Zatiaľ tu nie sú žiadne novinky. Pridajte ich v administrácii cez Články › Pridať nový.</p><?php endif; ?>
	</div>
</section>

<?php // GALÉRIA – vybrané fotky (Vzhľad › Prispôsobiť › Galéria), inak posledné fotky bez plagátov a log
$gf   = ilyo_gal_photos();
$gurl = ilyo_gal_more_url();
?>
<section id="galeria" style="overflow:hidden">
	<div class="fig" data-p=".08" style="left:-80px;top:-40px;width:min(420px,65vw);--c:#e0121b;--o:.07" aria-hidden="true"></div>
	<div class="wrap"><div class="sh"><div><span class="kick">Zo života klubu</span><h2>Galéria</h2></div><?php if ( $gurl ) : ?><a class="more" href="<?php echo esc_url( $gurl ); ?>"<?php echo 0 === strpos( $gurl, home_url() ) ? '' : ' target="_blank" rel="noopener"'; ?>>Viac fotiek →</a><?php endif; ?></div>
		<div class="gal" data-lb>
			<?php for ( $i = 0; $i < 5; $i++ ) :
				if ( isset( $gf[ $i ] ) ) {
					$g   = $gf[ $i ];
					$alt = $g['cap'] ? $g['cap'] : 'Fotka z tréningu ILYO Taekwondo Košice';
					if ( $g['id'] ) {
						$full = wp_get_attachment_image_url( $g['id'], 'large' );
						$ia   = trim( (string) get_post_meta( $g['id'], '_wp_attachment_image_alt', true ) );
						echo '<a href="' . esc_url( $full ) . '" data-cap="' . esc_attr( $g['cap'] ) . '">' . ilyo_vyrez_img( $g['id'], 0 === $i ? '(max-width:700px) 100vw, 700px' : '(max-width:700px) 50vw, 340px', array( 'loading' => 'lazy', 'alt' => $ia ? $ia : $alt ) ) . '</a>'; // phpcs:ignore
					} else {
						echo '<a href="' . esc_url( $g['url'] ) . '" data-cap="' . esc_attr( $g['cap'] ) . '"><img src="' . esc_url( $g['url'] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy"></a>';
					}
				} else {
					$fb = array( 'deti-trening' => 'Tréning detí', 'sparing' => 'Zápasový tréning', 'para' => 'Para taekwondo', 'kop' => 'Kop vo výskoku', 'deti-detail' => 'Nácvik kopu' );
					$fk = array_keys( $fb )[ $i ];
					$fu = get_template_directory_uri() . '/assets/img/foto/' . $fk . '.webp';
					echo '<a href="' . esc_url( $fu ) . '"><img src="' . esc_url( $fu ) . '" alt="' . esc_attr( $fb[ $fk ] ) . '" loading="lazy"></a>';
				}
			endfor; ?>
		</div>
	</div>
</section>

<?php echo $belt; // phpcs:ignore ?>

<?php if ( function_exists( 'ilyo_faq_sekcia' ) ) { ilyo_faq_sekcia(); } ?>

<?php if ( function_exists( 'ilyo_rec_sekcia' ) ) { ilyo_rec_sekcia(); } ?>

<!-- KONTAKT -->
<section id="kontakt" style="background:var(--bg2);overflow:hidden">
	<div class="frag fill red" data-p=".12" style="right:-3%;bottom:-30px;font-size:clamp(150px,26vw,360px)" aria-hidden="true">ILYO</div>
	<div class="wrap"><div class="sh"><div><span class="kick">Kontakt</span><h2>Príďte za nami</h2></div></div>
		<div class="cgrid">
			<div class="tile info">
				<?php if ( ilyo_mod( 'gym' ) ) : ?><div><b>Telocvičňa</b><?php echo esc_html( ilyo_mod( 'gym' ) ); ?><?php if ( $kt ) : ?><br><a class="kg-link" href="#telocvicna">Fotky telocvične nižšie ↓</a><?php endif; ?></div><?php endif; ?>
				<?php if ( ilyo_mod( 'phone' ) ) : ?><div><b><?php echo esc_html( ilyo_mod( 'coach_name' ) ? 'Hlavný tréner' : 'Telefón' ); ?></b><?php echo esc_html( ilyo_mod( 'coach_name' ) ); ?> · <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', ilyo_mod( 'phone' ) ) ); ?>"><?php echo esc_html( ilyo_mod( 'phone' ) ); ?></a></div><?php endif; ?>
				<?php if ( ilyo_mod( 'email' ) ) : ?><div><b>E-mail</b><a href="mailto:<?php echo esc_attr( ilyo_mod( 'email' ) ); ?>"><?php echo esc_html( ilyo_mod( 'email' ) ); ?></a></div><?php endif; ?>
				<?php if ( ilyo_mod( 'seat' ) ) : ?><div><b>Sídlo klubu</b><?php echo esc_html( ilyo_mod( 'seat' ) ); ?></div><?php endif; ?>
				<?php if ( ilyo_mod( 'phone' ) ) : ?><div><a class="btn" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', ilyo_mod( 'phone' ) ) ); ?>">Zavolať trénerovi</a></div><?php endif; ?>
			</div>
			<?php
			$mq    = ilyo_mod( 'map_q' );
			$mlink = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $mq );
			$ll    = array_map( 'floatval', array_map( 'trim', explode( ',', (string) ilyo_mod( 'map_ll' ) ) ) );
			if ( 2 === count( $ll ) && $ll[0] && $ll[1] ) :
				// OpenStreetMap: zobrazí sa hneď a neukladá reklamné cookies (netreba súhlas).
				list( $lat, $lon ) = $ll;
				$bbox = implode( ',', array( $lon - 0.006, $lat - 0.0025, $lon + 0.006, $lat + 0.0025 ) );
				$osm  = 'https://www.openstreetmap.org/export/embed.html?bbox=' . rawurlencode( $bbox ) . '&layer=mapnik&marker=' . rawurlencode( $lat . ',' . $lon );
				?>
			<div class="map has-map map-osm">
				<iframe title="Mapa – <?php echo esc_attr( $mq ); ?>" loading="lazy" src="<?php echo esc_url( $osm ); ?>"></iframe>
				<a class="map-nav" href="<?php echo esc_url( $mlink ); ?>" target="_blank" rel="noopener">Navigovať →</a>
			</div>
			<?php else : ?>
			<div class="map<?php echo $mq ? ' map-off' : ''; ?>"<?php echo $mq ? ' data-map="' . esc_attr( 'https://maps.google.com/maps?q=' . rawurlencode( $mq ) . '&z=16&output=embed' ) . '"' : ''; ?>>
				<?php if ( $mq ) : ?>
				<div class="map-c">
					<b><?php echo esc_html( $mq ); ?></b>
					<button type="button" class="btn map-on">Zobraziť mapu</button>
					<a href="<?php echo esc_url( $mlink ); ?>" target="_blank" rel="noopener">Otvoriť v Mapách Google →</a>
					<small>Mapa sa načíta zo stránok Google až po kliknutí.</small>
				</div>
				<?php else : ?><span>Mapa</span><?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
		<?php if ( $kt || is_customize_preview() ) : $ktn = $kt ? count( $kt ) : 6; ?>
		<div id="telocvicna" class="kt-in">
			<div class="kt-h"><h3><?php echo esc_html( ilyo_mod( 'kt_title' ) ); ?></h3><?php if ( ilyo_mod( 'kt_text' ) ) : ?><p><?php echo esc_html( ilyo_mod( 'kt_text' ) ); ?></p><?php endif; ?></div>
			<div class="kg" data-n="<?php echo (int) $ktn; ?>" data-lb>
				<?php if ( $kt ) : foreach ( $kt as $i => $f ) : ?>
				<a href="<?php echo esc_url( $f['full'] ); ?>" data-cap="<?php echo esc_attr( $f['cap'] ); ?>"><img src="<?php echo esc_url( 0 === $i ? $f['full'] : $f['src'] ); ?>"<?php echo $f['srcset'] ? ' srcset="' . esc_attr( $f['srcset'] ) . '" sizes="' . ( 0 === $i ? '(max-width:700px) 100vw, 66vw' : '(max-width:700px) 50vw, 33vw' ) . '"' : ''; ?> style="object-position:<?php echo esc_attr( $f['pos'] ); ?>" alt="<?php echo esc_attr( $f['alt'] ); ?>" loading="lazy"><?php if ( $f['cap'] ) : ?><span><?php echo esc_html( $f['cap'] ); ?></span><?php endif; ?></a>
				<?php endforeach; else : for ( $i = 1; $i <= 6; $i++ ) : ?>
				<div class="ph">Fotka <?php echo (int) $i; ?><small>nahrajte ju vľavo v sekcii Kde trénujeme</small></div>
				<?php endfor; endif; ?>
			</div>
		</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer();
