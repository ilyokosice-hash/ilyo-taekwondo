<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap"><h1><?php the_title(); ?></h1></div></section>
<div class="wrap">
	<?php if ( has_post_thumbnail() ) : ?><div class="featured"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
	<div class="content"><?php the_content(); ?></div>
</div>
<?php endwhile;
get_footer();
