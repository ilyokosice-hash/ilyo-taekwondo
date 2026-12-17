<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$today = current_time( 'Y-m-d' );
$all = get_posts( array( 'post_type' => 'turnaj', 'numberposts' => 100, 'meta_key' => 'ilyo_datum', 'orderby' => 'meta_value', 'order' => 'ASC' ) );
$up = array(); $past = array();
foreach ( $all as $t ) { if ( ilyo_meta( "datum", $t->ID ) >= $today ) { $up[] = $t; } else { $past[] = $t; } }
$past = array_reverse( $past );
if ( ! function_exists( "ilyo_trow" ) ) { function ilyo_trow( $t, $is_past ) { $d = ilyo_meta( 'datum', $t->ID ); ?>
	<a class="tile trow<?php echo $is_past ? ' past' : ''; ?>" href="<?php echo esc_url( get_permalink( $t ) ); ?>">
		<div class="d"><?php echo esc_html( ilyo_date( $d ) ); ?><small><?php echo esc_html( ilyo_day_name( $d ) ); ?></small></div>
		<div><h3><?php echo esc_html( get_the_title( $t ) ); ?></h3><p><?php echo esc_html( ilyo_meta( 'miesto', $t->ID ) ); ?><?php if ( ! $is_past && ilyo_meta( 'uzavierka', $t->ID ) ) { echo ' · uzávierka ' . esc_html( ilyo_date( ilyo_meta( 'uzavierka', $t->ID ), false ) ); } ?></p></div>
		<?php echo $is_past ? ilyo_medals( $t->ID ) : '<span class="more">Detail</span>'; // phpcs:ignore ?>
	</a>
<?php } }
?>
<section class="page-hero"><div class="wrap"><span class="kick">Súťaže a akcie</span><h1>Kalendár</h1></div></section>
<div class="wrap">
	<?php if ( function_exists( 'ilyo_kal_data' ) && ilyo_kal_data() ) : ?>
	<div id="ilyo-kal"><noscript><p class="empty">Kalendár sa zobrazí po zapnutí JavaScriptu.</p></noscript></div>
	<?php else : ?>
	<h2 style="font-size:28px;margin-bottom:16px">Nadchádzajúce</h2>
	<div class="tlist" style="padding-bottom:40px"><?php if ( $up ) { foreach ( $up as $t ) { ilyo_trow( $t, false ); } } else { echo '<p class="empty">Zatiaľ žiadne naplánované akcie.</p>'; } ?></div>
	<?php endif; ?>
	<?php if ( $past ) : ?><h2 style="font-size:28px;margin:30px 0 16px">Výsledky</h2>
	<div class="tlist"><?php foreach ( $past as $t ) { ilyo_trow( $t, true ); } ?></div><?php elseif ( ! ( function_exists( 'ilyo_kal_data' ) && ilyo_kal_data() ) ) : ?><h2 style="font-size:28px;margin-bottom:16px">Výsledky</h2><p class="empty">Zatiaľ žiadne výsledky.</p><?php endif; ?>
</div>
<?php get_footer();
