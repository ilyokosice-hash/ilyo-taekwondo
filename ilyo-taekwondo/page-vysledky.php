<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$rk = function_exists( 'ilyo_rk_data' ) ? ilyo_rk_data() : null;
$sk = function ( $d ) { return $d ? date_i18n( 'j. n. Y', strtotime( $d ) ) : ''; };
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick">ILYO Ranking<?php echo $rk && $rk['do'] ? ' ' . esc_html( substr( $rk['do'], 0, 4 ) ) : ''; ?></span>
	<h1><?php the_title(); ?></h1>
	<?php if ( $rk ) : ?><p class="meta">Rebríček našich športovcov · turnaje od <?php echo esc_html( $sk( $rk['od'] ) ); ?> do <?php echo esc_html( $sk( $rk['do'] ) ); ?>. Kliknutím na meno sa zobrazia jednotlivé turnaje.</p><?php endif; ?>
</div></section>
<div class="wrap">
	<?php if ( $rk ) : ?>
	<div id="ilyo-rk"><noscript><p class="empty">Rebríček sa zobrazí po zapnutí JavaScriptu.</p></noscript></div>
	<div class="rk-notes">
		<div class="tile"><h3>Zápas</h3><p>Body podľa bodového hodnotenia SATKD (príloha č. 1 smernice č. 8): za umiestnenie, vyhraté zápasy a účasť podľa typu turnaja. Regionálna liga: 3 / 2 / 1 bod za umiestnenie a 0,5 bodu za vyhratý zápas. Športovec sám v kategórii nedostane medailu ani body. Pri rovnosti bodov rozhodujú medaily z turnajov G a E, potom ostatné medaily a výhry.</p></div>
		<div class="tile"><h3>Poomsae</h3><p>Body podľa prílohy č. 2 smernice č. 8: za umiestnenie podľa typu turnaja a 1 bod za každý vyhratý zápas. Ak bol športovec v kategórii sám, medaila sa počíta, ale za 1. miesto má polovicu bodov. Páry a tímy sa nerátajú. Pri rovnosti bodov rozhodujú medaily.</p></div>
	</div>
	<?php else : ?>
	<p class="empty" style="padding-bottom:80px">Rebríček zatiaľ nie je zverejnený.</p>
	<?php endif; ?>
	<?php if ( trim( get_the_content() ) ) : ?><div class="content"><?php the_content(); ?></div><?php endif; ?>
</div>
<?php endwhile;
get_footer();
