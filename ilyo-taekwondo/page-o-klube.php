<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$hlavny = get_posts( array( 'post_type' => 'trener', 'numberposts' => 1, 'meta_key' => 'ilyo_hlavny', 'meta_value' => '1' ) );
while ( have_posts() ) : the_post(); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick"><?php echo esc_html( ilyo_mod( 'hero_badge' ) ); ?></span>
	<h1><?php the_title(); ?></h1>
	<p class="meta"><?php echo esc_html( ilyo_mod( 'hero_t1' ) . ' ' . ilyo_mod( 'hero_t2' ) ); ?></p>
</div></section>
<div class="wrap ok-page">
	<div class="ok-stats">
		<div class="tile"><b>1993</b><span>rok založenia</span></div>
		<?php for ( $i = 1; $i <= 3; $i++ ) : if ( ! ilyo_mod( "stat{$i}_n" ) ) { continue; } ?>
		<div class="tile"><b><?php echo esc_html( ilyo_mod( "stat{$i}_n" ) ); ?></b><span><?php echo esc_html( ilyo_mod( "stat{$i}_t" ) ); ?></span></div>
		<?php endfor; ?>
	</div>
	<div class="ok-grid">
		<?php
		$obsah = apply_filters( 'the_content', get_the_content() );
		if ( $hlavny ) {
			// Na mobile je bočný stĺpec až pod textom, preto kartu trénera vložíme aj nad nadpis Hlavný tréner.
			$c     = $hlavny[0];
			$karta = '<div class="tile ok-coach ok-coach-m">' . ( has_post_thumbnail( $c ) ? get_the_post_thumbnail( $c, 'large', array( 'alt' => esc_attr( get_the_title( $c ) ), 'loading' => 'lazy' ) ) : '' ) . '<div><small>Hlavný tréner</small><b>' . esc_html( get_the_title( $c ) ) . '</b>' . ( ilyo_meta( 'dan', $c->ID ) ? '<span class="dan">' . esc_html( ilyo_meta( 'dan', $c->ID ) ) . '</span>' : '' ) . '</div></div>';
			$obsah = preg_replace( '#(<h2[^>]*>\s*Hlavný tréner\s*</h2>)#u', $karta . '$1', $obsah, 1 );
		}
		?>
		<?php $obsah = str_replace( '</strong> – ', '</strong><span class="ok-dash"> – </span>', $obsah ); // na mobile je rok nad textom, pomlčka sa skryje ?>
		<div class="content ok-content"><?php echo $obsah; // phpcs:ignore ?></div>
		<aside class="ok-side">
			<?php if ( $hlavny ) : $c = $hlavny[0]; ?>
			<div class="tile ok-coach">
				<?php if ( has_post_thumbnail( $c ) ) { echo get_the_post_thumbnail( $c, 'large', array( 'alt' => esc_attr( get_the_title( $c ) ), 'loading' => 'lazy' ) ); } // phpcs:ignore ?>
				<div><small>Hlavný tréner</small><b><?php echo esc_html( get_the_title( $c ) ); ?></b><?php if ( ilyo_meta( 'dan', $c->ID ) ) : ?><span class="dan"><?php echo esc_html( ilyo_meta( 'dan', $c->ID ) ); ?></span><?php endif; ?></div>
			</div>
			<?php endif; ?>
		</aside>
	</div>
</div>
<?php endwhile;
get_footer();
