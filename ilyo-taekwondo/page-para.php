<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick"><?php echo esc_html( ilyo_mod( 'para_kick' ) ); ?></span>
	<h1><?php the_title(); ?></h1>
</div></section>
<div class="wrap para-page">
	<div class="para">
		<div class="tile pq"><q><?php echo esc_html( ilyo_mod( 'para_quote' ) ); ?></q><small><?php echo esc_html( ilyo_mod( 'para_src' ) ); ?></small><p><?php echo esc_html( ilyo_mod( 'para_text' ) ); ?></p><?php if ( function_exists( 'ilyo_prihlaska_url' ) && ilyo_prihlaska_url() ) : ?><div class="actions"><a class="btn" href="<?php echo esc_url( ilyo_prihlaska_url( ilyo_prih_para_skupina() ) ); ?>">Prihlásiť sa</a></div><?php endif; ?></div>
		<?php $pi = ilyo_mod( 'para_img' ); ?>
		<div class="photo<?php echo $pi ? ' has-img' : ''; ?>"><?php if ( $pi ) : ?><img src="<?php echo esc_url( $pi ); ?>" alt="Para taekwondo"><?php else : ?><span>Fotka z tréningu Para TKD</span><?php endif; ?></div>
	</div>
	<?php if ( trim( get_the_content() ) ) : ?><div class="content"><?php the_content(); ?></div><?php endif; ?>
</div>
<?php endwhile;
get_footer();
