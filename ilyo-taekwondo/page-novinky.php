<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$q     = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 12, 'paged' => $paged, 'ignore_sticky_posts' => true ) );
?>
<section class="page-hero"><div class="wrap"><span class="kick">Čo je nové</span><h1><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></h1></div></section>
<div class="wrap">
	<?php if ( $q->have_posts() ) : ?>
	<div class="plist"><?php while ( $q->have_posts() ) : $q->the_post(); ilyo_post_card(); endwhile; wp_reset_postdata(); ?></div>
	<div class="pager"><?php echo paginate_links( array( 'total' => $q->max_num_pages, 'current' => $paged, 'prev_text' => '←', 'next_text' => '→' ) ); // phpcs:ignore ?></div>
	<?php else : ?><p class="empty" style="padding-bottom:80px">Zatiaľ tu nie sú žiadne novinky.</p><?php endif; ?>
</div>
<?php get_footer();
