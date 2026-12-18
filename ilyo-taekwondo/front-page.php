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
	<div class="photo<?php echo $hi ? ' has-img' : ''; ?>">
		<?php if ( $hi ) : ?><img src="<?php echo esc_url( $hi ); ?>" alt="<?php echo esc_attr( ilyo_mod( 'hero_t2' ) ); ?>"><?php else : ?><span>Hlavná fotka klubu<br>(Vzhľad › Prispôsobiť › Úvod)</span><?php endif; ?>
		<?php if ( ilyo_mod( 'hero_chip_t' ) ) : ?><div class="chip"><b><?php echo esc_html( ilyo_mod( 'hero_chip_t' ) ); ?></b><small><?php echo esc_html( ilyo_mod( 'hero_chip_s' ) ); ?></small></div><?php endif; ?>
		<?php if ( ilyo_mod( 'hero_badge2_t' ) ) : ?><div class="chip chip2"><b><?php echo esc_html( ilyo_mod( 'hero_badge2_t' ) ); ?></b><small style="color:#fff"><?php echo esc_html( ilyo_mod( 'hero_badge2_s' ) ); ?></small></div><?php endif; ?>
	</div>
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

<?php // NOVINKY
$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
$news_url = ilyo_mod( 'url_novinky' ) ? ilyo_mod( 'url_novinky' ) : ( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/?post_type=post' ) );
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

<?php // TURNAJE
$next = get_posts( array( 'post_type' => 'turnaj', 'numberposts' => 3, 'meta_key' => 'ilyo_datum', 'orderby' => 'meta_value', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'ilyo_datum', 'value' => $today, 'compare' => '>=', 'type' => 'DATE' ) ) ) );
$past = get_posts( array( 'post_type' => 'turnaj', 'numberposts' => 3, 'meta_key' => 'ilyo_datum', 'orderby' => 'meta_value', 'order' => 'DESC', 'meta_query' => array( array( 'key' => 'ilyo_datum', 'value' => $today, 'compare' => '<', 'type' => 'DATE' ) ) ) );
$kal  = ilyo_mod( 'url_kalendar' ) ? ilyo_mod( 'url_kalendar' ) : get_post_type_archive_link( 'turnaj' );
$first = $next ? array_shift( $next ) : null;
?>
<section id="turnaje" class="dark"><div class="glow"></div><div class="wrap">
	<div class="sh"><div><span class="kick">Súťaže a akcie</span><h2>Kalendár</h2></div><a class="more" href="<?php echo esc_url( $kal ); ?>">Celý kalendár →</a></div>
	<?php if ( $first ) :
		$fd  = ilyo_meta( 'datum', $first->ID );
		$fd2 = ilyo_meta( 'datum_do', $first->ID );
		$fuz = ilyo_meta( 'uzavierka', $first->ID );
		$fpu = ( $fd && ( ! $fuz || $fuz >= $today ) && function_exists( 'ilyo_pa_url' ) ) ? ilyo_pa_url( get_the_title( $first ), $fd ) : '';
		$fim = has_post_thumbnail( $first ) ? wp_get_attachment_image_url( get_post_thumbnail_id( $first ), 'large' ) : '';
		$fdt = ilyo_day_name( $fd ) . ' ' . ilyo_date( $fd ) . ( $fd2 && $fd2 !== $fd ? ' – ' . ilyo_date( $fd2 ) : '' );
		?>
	<div class="kfeat">
		<a class="kimg<?php echo $fim ? '' : ' foto'; ?>" href="<?php echo esc_url( get_permalink( $first ) ); ?>">
			<img src="<?php echo esc_url( $fim ? $fim : get_template_directory_uri() . '/assets/img/foto/sparing.webp' ); ?>" alt="" loading="lazy">
			<span class="kbadge">Najbližšia akcia</span>
		</a>
		<div class="kinfo">
			<div class="kdate"><div class="kcal"><i><?php echo esc_html( ilyo_mesiac_skratka( $fd ) ); ?></i><b><?php echo esc_html( $fd ? date( 'j', strtotime( $fd ) ) : '' ); ?></b></div>
				<div><strong><?php echo esc_html( $fdt ); ?></strong><?php if ( ilyo_meta( 'cas', $first->ID ) ) : ?><small>začiatok o <?php echo esc_html( ilyo_meta( 'cas', $first->ID ) ); ?></small><?php endif; ?></div></div>
			<h3><?php echo esc_html( get_the_title( $first ) ); ?></h3>
			<?php if ( ilyo_meta( 'miesto', $first->ID ) ) : ?><div class="kplace"><?php echo esc_html( ilyo_meta( 'miesto', $first->ID ) ); ?></div><?php endif; ?>
			<div class="kfacts">
				<div class="hot"><b data-countdown="<?php echo esc_attr( $fd ); ?>">–</b>dní do štartu</div>
				<?php if ( $fuz ) : ?><div><b><?php echo esc_html( ilyo_date( $fuz, false ) ); ?></b>uzávierka</div><?php endif; ?>
				<?php if ( ilyo_meta( 'cas', $first->ID ) ) : ?><div><b><?php echo esc_html( ilyo_meta( 'cas', $first->ID ) ); ?></b>program</div><?php endif; ?>
			</div>
			<div class="kacts">
				<?php if ( $fpu ) : ?><a class="btn" href="<?php echo esc_url( $fpu ); ?>">Prihlásiť sa</a><?php endif; ?>
				<a class="btn<?php echo $fpu ? ' o' : ' w'; ?>" href="<?php echo esc_url( get_permalink( $first ) ); ?>">Detail akcie</a>
			</div>
		</div>
	</div>
	<?php else : ?>
	<div class="kfeat kempty"><div class="kinfo"><span class="kbadge">Najbližšia akcia</span><h3>Pripravujeme</h3><div class="kplace">Termíny ďalších akcií čoskoro doplníme.</div></div></div>
	<?php endif; ?>
	<div class="krow">
		<div class="kups">
			<?php foreach ( $next as $t ) : $td = ilyo_meta( 'datum', $t->ID ); $tim = has_post_thumbnail( $t ) ? wp_get_attachment_image_url( get_post_thumbnail_id( $t ), 'medium' ) : ''; ?>
			<a class="kuc" href="<?php echo esc_url( get_permalink( $t ) ); ?>">
				<?php if ( $tim ) : ?><img src="<?php echo esc_url( $tim ); ?>" alt="" loading="lazy"><?php else : ?><span class="kmini"><i><?php echo esc_html( ilyo_mesiac_skratka( $td ) ); ?></i><b><?php echo esc_html( $td ? date( 'j', strtotime( $td ) ) : '' ); ?></b></span><?php endif; ?>
				<div><small><?php echo esc_html( ilyo_date( $td ) . ' · ' . ilyo_day_name( $td ) ); ?></small><b><?php echo esc_html( get_the_title( $t ) ); ?></b><?php if ( ilyo_meta( 'miesto', $t->ID ) ) : ?><span><?php echo esc_html( ilyo_meta( 'miesto', $t->ID ) ); ?></span><?php endif; ?></div>
			</a>
			<?php endforeach; ?>
			<?php if ( count( $next ) < 2 ) : ?><div class="kuc empty">Ďalšie akcie čoskoro doplníme</div><?php endif; ?>
		</div>
		<div class="kpast"><h4>Posledné akcie</h4>
			<?php if ( $past ) : foreach ( $past as $t ) : ?>
			<a href="<?php echo esc_url( get_permalink( $t ) ); ?>"><span class="n"><?php echo esc_html( get_the_title( $t ) ); ?></span><?php echo ilyo_medals( $t->ID ); // phpcs:ignore ?><span class="d"><?php echo esc_html( ilyo_date( ilyo_meta( 'datum', $t->ID ), false ) ); ?></span></a>
			<?php endforeach; else : ?><p>Tu sa zobrazia akcie, ktoré už prebehli.</p><?php endif; ?>
		</div>
	</div>
</div></section>

<?php if ( function_exists( 'ilyo_rk_strip' ) ) { ilyo_rk_strip(); } ?>

<?php echo $belt; // phpcs:ignore ?>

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
				<div><b><?php echo esc_html( get_the_title( $s ) ); ?></b><?php echo ilyo_casy_html( ilyo_meta( 'casy', $s->ID ) ); // phpcs:ignore ?><em><?php echo esc_html( ilyo_meta( 'popis', $s->ID ) ); ?></em></div>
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

<?php // KDE TRÉNUJEME – fotky telocvične (Vzhľad › Prispôsobiť › Kde trénujeme)
if ( $kt || is_customize_preview() ) : $ktn = $kt ? count( $kt ) : 6; ?>
<section id="telocvicna" style="overflow:hidden">
	<div class="wrap">
		<div class="sh"><div><span class="kick"><?php echo esc_html( ilyo_mod( 'kt_kick' ) ); ?></span><h2><?php echo esc_html( ilyo_mod( 'kt_title' ) ); ?></h2></div><p><?php echo esc_html( ilyo_mod( 'kt_text' ) ); ?></p></div>
		<div class="kg" data-n="<?php echo (int) $ktn; ?>" data-lb>
			<?php if ( $kt ) : foreach ( $kt as $i => $f ) : ?>
			<a href="<?php echo esc_url( $f['full'] ); ?>" data-cap="<?php echo esc_attr( $f['cap'] ); ?>"><img src="<?php echo esc_url( 0 === $i ? $f['full'] : $f['src'] ); ?>"<?php echo $f['srcset'] ? ' srcset="' . esc_attr( $f['srcset'] ) . '" sizes="' . ( 0 === $i ? '(max-width:700px) 100vw, 66vw' : '(max-width:700px) 50vw, 33vw' ) . '"' : ''; ?> alt="<?php echo esc_attr( $f['alt'] ); ?>" loading="lazy"><?php if ( $f['cap'] ) : ?><span><?php echo esc_html( $f['cap'] ); ?></span><?php endif; ?></a>
			<?php endforeach; else : for ( $i = 1; $i <= 6; $i++ ) : ?>
			<div class="ph">Fotka <?php echo (int) $i; ?><small>nahrajte ju vľavo v sekcii Kde trénujeme</small></div>
			<?php endfor; endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php // TRÉNERI
$coaches = get_posts( array( 'post_type' => 'trener', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
usort( $coaches, function ( $a, $b ) { return (int) ilyo_meta( 'hlavny', $b->ID ) - (int) ilyo_meta( 'hlavny', $a->ID ); } );
if ( $coaches ) : ?>
<section id="treneri" style="background:var(--bg2);overflow:hidden">
	<div class="frag" data-p=".12" style="right:-4%;top:10px;font-size:clamp(100px,16vw,230px)" aria-hidden="true">Taekwon<span style="-webkit-text-stroke-color:rgba(224,18,27,.2)">do</span></div>
	<div class="wrap"><div class="sh"><div><span class="kick">Náš tím</span><h2>Tréneri</h2></div></div>
		<div class="coaches">
			<?php foreach ( $coaches as $c ) : $head = ilyo_meta( 'hlavny', $c->ID ); ?>
			<div class="coach<?php echo $head ? ' head' : ''; ?>">
				<div class="av"><?php echo has_post_thumbnail( $c ) ? get_the_post_thumbnail( $c, 'ilyo-avatar', array( 'alt' => '' ) ) : esc_html( ilyo_initials( get_the_title( $c ) ) ); // phpcs:ignore ?></div>
				<div><b><?php echo esc_html( get_the_title( $c ) ); ?></b><?php if ( ilyo_meta( 'dan', $c->ID ) ) : ?><span class="dan"><?php echo esc_html( ilyo_meta( 'dan', $c->ID ) ); ?></span><?php endif; ?><small><?php echo esc_html( ilyo_meta( 'kvalifikacia', $c->ID ) ); ?></small></div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php // GALÉRIA – posledné fotky z médií
$imgs = get_posts( array( 'post_type' => 'attachment', 'post_mime_type' => 'image', 'post_status' => 'inherit', 'numberposts' => 5 ) );
$gurl = ilyo_mod( 'gal_url' );
?>
<section style="overflow:hidden">
	<div class="fig" data-p=".08" style="left:-80px;top:-40px;width:min(420px,65vw);--c:#e0121b;--o:.07" aria-hidden="true"></div>
	<div class="wrap"><div class="sh"><div><span class="kick">Albumy</span><h2>Galéria</h2></div><?php if ( $gurl ) : ?><a class="more" href="<?php echo esc_url( $gurl ); ?>">Všetky albumy →</a><?php endif; ?></div>
		<div class="gal" data-lb>
			<?php for ( $i = 0; $i < 5; $i++ ) :
				if ( isset( $imgs[ $i ] ) ) {
					$full = wp_get_attachment_image_url( $imgs[ $i ]->ID, 'large' );
					echo '<a href="' . esc_url( $full ) . '">' . wp_get_attachment_image( $imgs[ $i ]->ID, 0 === $i ? 'large' : 'ilyo-card', false, array( 'loading' => 'lazy' ) ) . '</a>'; // phpcs:ignore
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

<!-- KONTAKT -->
<section id="kontakt" style="background:var(--bg2);overflow:hidden">
	<div class="frag fill red" data-p=".12" style="right:-3%;bottom:-30px;font-size:clamp(150px,26vw,360px)" aria-hidden="true">ILYO</div>
	<div class="wrap"><div class="sh"><div><span class="kick">Kontakt</span><h2>Príďte za nami</h2></div></div>
		<div class="cgrid">
			<div class="tile info">
				<?php if ( ilyo_mod( 'gym' ) ) : ?><div><b>Telocvičňa</b><?php echo esc_html( ilyo_mod( 'gym' ) ); ?><?php if ( $kt ) : ?><br><a class="kg-link" href="#telocvicna">Pozrieť fotky telocvične →</a><?php endif; ?></div><?php endif; ?>
				<?php if ( ilyo_mod( 'phone' ) ) : ?><div><b><?php echo esc_html( ilyo_mod( 'coach_name' ) ? 'Hlavný tréner' : 'Telefón' ); ?></b><?php echo esc_html( ilyo_mod( 'coach_name' ) ); ?> · <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', ilyo_mod( 'phone' ) ) ); ?>"><?php echo esc_html( ilyo_mod( 'phone' ) ); ?></a></div><?php endif; ?>
				<?php if ( ilyo_mod( 'email' ) ) : ?><div><b>E-mail</b><a href="mailto:<?php echo esc_attr( ilyo_mod( 'email' ) ); ?>"><?php echo esc_html( ilyo_mod( 'email' ) ); ?></a></div><?php endif; ?>
				<?php if ( ilyo_mod( 'seat' ) ) : ?><div><b>Sídlo klubu</b><?php echo esc_html( ilyo_mod( 'seat' ) ); ?></div><?php endif; ?>
				<?php if ( ilyo_mod( 'phone' ) ) : ?><div><a class="btn" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', ilyo_mod( 'phone' ) ) ); ?>">Zavolať trénerovi</a></div><?php endif; ?>
			</div>
			<div class="map<?php echo ilyo_mod( 'map_q' ) ? ' has-map' : ''; ?>">
				<?php if ( ilyo_mod( 'map_q' ) ) : ?>
				<iframe title="Mapa" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?php echo rawurlencode( ilyo_mod( 'map_q' ) ); ?>&amp;z=16&amp;output=embed"></iframe>
				<?php else : ?><span>Mapa</span><?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer();
