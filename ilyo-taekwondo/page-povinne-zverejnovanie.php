<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="page-hero dok-hero"><div class="wrap">
	<div class="kick">Dokumenty klubu</div>
	<h1><?php the_title(); ?></h1>
	<?php if ( trim( get_the_content() ) ) : ?>
		<div class="content dok-intro"><?php the_content(); ?></div>
	<?php else : ?>
		<p class="dok-lead">Dokumenty, ktoré Športový klub polície – ILYO Taekwondo Košice zverejňuje podľa zákona o športe a ako prijímateľ verejných prostriedkov.</p>
	<?php endif; ?>
</div></section>
<div class="wrap dok-wrap">
	<?php echo ilyo_dok_render(); // phpcs:ignore ?>
</div>
<?php endwhile;
get_footer();
