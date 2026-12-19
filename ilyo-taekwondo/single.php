<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$cats = get_the_category(); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick"><?php $cn = ( 'post' === get_post_type() && function_exists( 'ilyo_post_cat_name' ) ) ? ilyo_post_cat_name() : ( $cats ? $cats[0]->name : '' ); echo esc_html( $cn ? $cn : ( 'oznam' === get_post_type() ? 'Oznam' : 'Novinky' ) ); ?></span>
	<h1><?php the_title(); ?></h1>
	<div class="meta"><?php echo esc_html( get_the_date( 'j. n. Y' ) ); ?></div>
</div></section>
<div class="wrap">
	<?php if ( has_post_thumbnail() ) : ?><div class="featured"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
	<div class="content"><?php the_content(); ?>
		<p style="margin-top:40px"><a class="more" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/#novinky' ) ); ?>">← Späť na novinky</a></p>
	</div>
</div>
<?php endwhile;
get_footer();
