<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$cats  = get_the_category();
	$album = function_exists( 'ilyo_je_album' ) && ilyo_je_album();
	$afoto = $album ? ilyo_album_fotky_ids() : array(); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick"><?php $cn = ( 'post' === get_post_type() && function_exists( 'ilyo_post_cat_name' ) ) ? ilyo_post_cat_name() : ( $cats ? $cats[0]->name : '' ); echo esc_html( $cn ? $cn : ( 'oznam' === get_post_type() ? 'Oznam' : 'Novinky' ) ); ?></span>
	<h1><?php the_title(); ?></h1>
	<div class="meta"><?php echo esc_html( get_the_date( 'j. n. Y' ) ); if ( $afoto ) { echo ' · ' . esc_html( ilyo_pocet_fotiek( count( $afoto ) ) ) . ' · fotku zväčšíte kliknutím'; } ?></div>
</div></section>
<div class="wrap">
	<?php if ( $album ) :
		add_filter( 'render_block', 'ilyo_album_skry_bloky', 10, 2 );
		add_filter( 'post_gallery', 'ilyo_album_bez_galerie' );
		$obsah = trim( apply_filters( 'the_content', get_the_content() ) );
		remove_filter( 'render_block', 'ilyo_album_skry_bloky', 10 );
		remove_filter( 'post_gallery', 'ilyo_album_bez_galerie' );
		$gal = ilyo_gal_page_id(); ?>
	<?php if ( $obsah ) : ?><div class="content gal-intro"><?php echo $obsah; // phpcs:ignore ?></div><?php endif; ?>
	<div class="gal-page"><?php ilyo_gal_mriezka( $afoto, get_the_title() ); ?>
		<p style="margin-top:40px"><a class="more" href="<?php echo esc_url( $gal ? get_permalink( $gal ) : home_url( '/' ) ); ?>">← Späť do galérie</a></p>
	</div>
	<?php else : ?>
	<?php if ( has_post_thumbnail() ) : ?><div class="featured"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
	<div class="content"><?php the_content(); ?>
		<p style="margin-top:40px"><a class="more" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/#novinky' ) ); ?>">← Späť na novinky</a></p>
	</div>
	<?php endif; ?>
</div>
<?php endwhile;
get_footer();
