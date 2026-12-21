<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$d  = ilyo_meta( 'datum' ); $d2 = ilyo_meta( 'datum_do' );
	$past = $d && ( $d2 ? $d2 : $d ) < current_time( 'Y-m-d' );
	$has_med = ilyo_meta( 'zlato' ) || ilyo_meta( 'striebro' ) || ilyo_meta( 'bronz' ); ?>
<section class="page-hero dark" style="padding-bottom:50px"><div class="glow"></div><div class="wrap">
	<span class="kick"><?php echo $past ? 'Prebehnutá akcia' : 'Kalendár'; ?></span>
	<h1><?php the_title(); ?></h1>
	<div class="facts">
		<div><b><?php echo esc_html( ilyo_date( $d ) . ( $d2 ? ' – ' . ilyo_date( $d2 ) : '' ) ); ?></b><?php echo esc_html( ilyo_day_name( $d ) ); ?></div>
		<?php if ( ilyo_meta( 'miesto' ) ) : ?><div><b><?php echo esc_html( ilyo_meta( 'miesto' ) ); ?></b>miesto</div><?php endif; ?>
		<?php if ( ilyo_meta( 'cas' ) ) : ?><div><b><?php echo esc_html( ilyo_meta( 'cas' ) ); ?></b>program</div><?php endif; ?>
		<?php if ( ! $past && ilyo_meta( 'uzavierka' ) ) : ?><div><b><?php echo esc_html( ilyo_date( ilyo_meta( 'uzavierka' ) ) ); ?></b>uzávierka prihlášok</div><?php endif; ?>
		<?php if ( ! $past && $d ) : ?><div><b data-countdown="<?php echo esc_attr( $d ); ?>">–</b>dní do štartu</div><?php endif; ?>
		<?php if ( $has_med ) : ?><div><b><?php echo ilyo_medals( get_the_ID() ); // phpcs:ignore ?></b>zlato · striebro · bronz</div><?php endif; ?>
	</div>
	<?php $uz = ilyo_meta( 'uzavierka' ); $pa = ! $past && $d && ( ! $uz || $uz >= current_time( 'Y-m-d' ) ) && function_exists( 'ilyo_pa_url' ); $pu = ( $pa && ilyo_pa_otvorena( $d ) ) ? ilyo_pa_url( get_the_title(), $d ) : ''; $po = ( $pa && ! $pu ) ? ilyo_pa_info_od( $d ) : ''; ?>
	<div class="actions">
		<?php if ( $pu ) : ?><a class="btn" href="<?php echo esc_url( $pu ); ?>">Prihlásiť sa na akciu</a><?php endif; ?>
		<?php if ( ilyo_meta( 'odkaz' ) ) : ?><a class="btn<?php echo $pu ? ' o' : ''; ?>" href="<?php echo esc_url( ilyo_meta( 'odkaz' ) ); ?>" target="_blank" rel="noopener">Propozície / viac informácií</a><?php endif; ?>
		<?php if ( $po ) : ?><small class="pa-od"><?php echo esc_html( $po ); ?></small><?php endif; ?>
	</div>
</div></section>
<div class="wrap" style="padding-top:40px">
	<?php if ( has_post_thumbnail() ) : ?><div class="featured"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
	<div class="content"><?php the_content(); ?>
		<p style="margin-top:40px"><a class="more" href="<?php echo esc_url( get_post_type_archive_link( 'turnaj' ) ); ?>">← Celý kalendár</a></p>
	</div>
</div>
<?php endwhile;
get_footer();
