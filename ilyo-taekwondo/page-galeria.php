<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$na_str = 24;
$vsetky = ilyo_gal_fotky_ids( 0, true );
$strany = max( 1, (int) ceil( count( $vsetky ) / $na_str ) );
$str    = min( $strany, max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) ) );
$fotky  = array_slice( $vsetky, ( $str - 1 ) * $na_str, $na_str );
$albumy = 1 === $str ? ilyo_albumy() : array();
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick">Zo života klubu</span>
	<h1><?php the_title(); ?></h1>
	<p class="meta">Tréningy, súťaže a akcie klubu. Fotku zväčšíte kliknutím.</p>
</div></section>
<div class="wrap gal-page">
	<?php if ( trim( get_the_content() ) ) : ?><div class="content gal-intro"><?php the_content(); ?></div><?php endif; ?>
	<?php if ( $albumy ) : ?>
	<h2 class="gal-h">Albumy</h2>
	<div class="albs">
		<?php foreach ( $albumy as $a ) :
			$af  = ilyo_album_fotky_ids( $a );
			$cov = get_post_thumbnail_id( $a );
			$cov = $cov ? $cov : ( $af ? $af[0] : 0 );
			?>
		<a class="alb" href="<?php echo esc_url( get_permalink( $a ) ); ?>">
			<span class="alb-im"><?php if ( $cov ) { echo ilyo_vyrez_img( $cov, '(max-width:600px) 100vw, 420px', array( 'loading' => 'lazy', 'alt' => '' ) ); } // phpcs:ignore ?></span>
			<span class="alb-tx"><b><?php echo esc_html( get_the_title( $a ) ); ?></b><small><?php echo esc_html( get_the_date( 'j. n. Y', $a ) . ( $af ? ' · ' . ilyo_pocet_fotiek( count( $af ) ) : '' ) ); ?></small></span>
		</a>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php if ( $fotky ) : ?>
	<?php if ( $albumy ) : ?><h2 class="gal-h">Všetky fotky</h2><?php endif; ?>
	<div class="galp" data-lb>
		<?php foreach ( $fotky as $id ) :
			$cap = trim( (string) get_post_field( 'post_excerpt', $id ) );
			$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			?>
		<a href="<?php echo esc_url( wp_get_attachment_image_url( $id, 'large' ) ); ?>" data-cap="<?php echo esc_attr( $cap ); ?>"><?php echo ilyo_vyrez_img( $id, '(max-width:600px) 50vw, 320px', array( 'loading' => 'lazy', 'alt' => $alt ? $alt : ( $cap ? $cap : 'Fotka z klubu ILYO Taekwondo Košice' ) ) ); // phpcs:ignore ?></a>
		<?php endforeach; ?>
	</div>
	<?php if ( $strany > 1 ) : ?><div class="pager"><?php echo paginate_links( array( 'total' => $strany, 'current' => $str, 'prev_text' => '←', 'next_text' => '→' ) ); // phpcs:ignore ?></div><?php endif; ?>
	<?php else : ?>
	<p class="empty" style="padding-bottom:80px">Fotky pripravujeme.</p>
	<?php endif; ?>
</div>
<?php endwhile;
get_footer();
