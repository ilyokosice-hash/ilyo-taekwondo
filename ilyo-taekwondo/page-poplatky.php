<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="page-hero pop-hero"><div class="wrap">
	<?php if ( ilyo_mod( 'pop_kick' ) ) : ?><div class="kick"><?php echo esc_html( ilyo_mod( 'pop_kick' ) ); ?></div><?php endif; ?>
	<h1><?php echo ilyo_accent( ilyo_mod( 'pop_title' ) ); // phpcs:ignore ?></h1>
	<?php if ( ilyo_mod( 'pop_sub' ) ) : ?><p class="pvalid"><?php echo esc_html( ilyo_mod( 'pop_sub' ) ); ?></p><?php endif; ?>
	<?php if ( ilyo_mod( 'pop_intro' ) ) : ?><p class="pintro"><?php echo esc_html( ilyo_mod( 'pop_intro' ) ); ?></p><?php endif; ?>
</div></section>
<div class="wrap pop-wrap">
	<?php echo ilyo_poplatky_render(); // phpcs:ignore ?>
	<?php if ( trim( get_the_content() ) ) : ?><div class="content pout"><?php the_content(); ?></div><?php endif; ?>
</div>
<?php endwhile;
get_footer();
