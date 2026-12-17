<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-hero"><div class="wrap"><span class="kick">Pre rodičov a členov</span><h1>Oznamy</h1></div></section>
<div class="wrap"><div class="tlist">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); $p = ilyo_meta( 'platnost' ); ?>
	<a class="tile trow<?php echo ( $p && $p < current_time( 'Y-m-d' ) ) ? ' past' : ''; ?>" href="<?php the_permalink(); ?>">
		<div class="d"><?php echo esc_html( get_the_date( 'j. n. Y' ) ); ?><small><?php echo $p ? 'platí do ' . esc_html( ilyo_date( $p ) ) : ''; ?></small></div>
		<div><h3><?php the_title(); ?></h3><p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 28 ) ); ?></p></div><span></span>
	</a>
<?php endwhile; else : ?><p class="empty">Žiadne oznamy.</p><?php endif; ?>
</div></div>
<?php get_footer();
