<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
if ( is_home() ) { $title = 'Novinky'; $kick = 'Čo je nové'; }
elseif ( is_search() ) { $title = 'Hľadanie: ' . get_search_query(); $kick = 'Výsledky'; }
elseif ( is_archive() ) { $title = wp_strip_all_tags( get_the_archive_title() ); $kick = 'Archív'; }
else { $title = get_bloginfo( 'name' ); $kick = ''; }
?>
<section class="page-hero"><div class="wrap"><?php if ( $kick ) : ?><span class="kick"><?php echo esc_html( $kick ); ?></span><?php endif; ?><h1><?php echo esc_html( $title ); ?></h1></div></section>
<div class="wrap">
	<?php if ( have_posts() ) : ?>
	<div class="plist"><?php while ( have_posts() ) : the_post(); ilyo_post_card(); endwhile; ?></div>
	<div class="pager"><?php echo paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ); // phpcs:ignore ?></div>
	<?php else : ?><p class="empty" style="padding-bottom:80px">Nič sa nenašlo.</p><?php endif; ?>
</div>
<?php get_footer();
