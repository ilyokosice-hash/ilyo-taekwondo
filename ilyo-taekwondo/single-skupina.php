<?php
/**
 * Stránka tréningovej skupiny (kategórie): otvorí sa kliknutím na kartu v sekcii Tréningy.
 * Údaje (vek, časy, popis) a text sa upravujú v Tréningové skupiny › názov skupiny.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$vek = ilyo_meta( 'vek' );
	$num = preg_match( '/^\d+(\s*[–-]\s*\d+|\s*\+)$/u', $vek );
	$cc  = ilyo_cat_colors( get_the_title() );
	$bc  = ilyo_meta( 'opasok' );
	if ( ! $cc ) { $cc = array( $bc && '#f0f0f0' !== $bc ? $bc : '#e0121b', '#fad9db' ); }
	$foto  = ilyo_skupina_foto( get_the_ID() );
	$phone = ilyo_mod( 'phone' );
	$ine   = get_posts( array( 'post_type' => 'skupina', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'exclude' => array( get_the_ID() ) ) ); ?>
<section class="page-hero"><div class="wrap">
	<span class="kick">Tréningová kategória<?php echo $vek ? ' · ' . esc_html( $vek ) . ( $num ? ' rokov' : '' ) : ''; ?></span>
	<h1><?php the_title(); ?></h1>
</div></section>
<div class="wrap kat-page" style="<?php echo esc_attr( '--bc:' . $cc[0] . ';--kb:' . $cc[1] ); ?>">
	<div class="para kat">
		<div class="tile kq">
			<?php if ( $vek ) : ?><div class="age"><?php echo esc_html( $vek ); ?><?php echo $num ? '<small> rokov</small>' : ''; ?></div><?php endif; ?>
			<?php if ( ilyo_meta( 'popis' ) ) : ?><p class="lead"><?php echo esc_html( ilyo_meta( 'popis' ) ); ?></p><?php endif; ?>
			<?php $casy = ilyo_skupina_casy( get_the_ID() ); if ( $casy ) : ?><h4>Kedy trénujeme</h4><?php echo ilyo_casy_html( $casy ); // phpcs:ignore ?><?php endif; ?>
			<?php if ( ilyo_mod( 'tr_addr' ) ) : ?><p class="where">📍 <?php echo esc_html( ilyo_mod( 'tr_addr' ) ); ?></p><?php endif; ?>
			<div class="actions">
				<?php $prih = function_exists( 'ilyo_prihlaska_url' ) ? ilyo_prihlaska_url( get_the_ID() ) : ''; ?>
				<?php if ( $prih ) : ?><a class="btn" href="<?php echo esc_url( $prih ); ?>">Prihlásiť sa</a><?php endif; ?>
				<?php $para = function_exists( 'ilyo_prih_je_para' ) && ilyo_prih_je_para( get_the_ID() ); ?>
				<?php if ( $phone ) : ?><a class="btn<?php echo $prih ? ' o' : ''; ?>" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo $prih || $para ? 'Zavolať' : 'Prihlásiť sa'; ?> · <?php echo esc_html( $phone ); ?></a><?php elseif ( ! $prih && ! $para ) : ?><a class="btn" href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>">Prihlásiť sa</a><?php endif; ?>
				<a class="btn o" href="<?php echo esc_url( home_url( '/#treningy' ) ); ?>">Celý rozvrh</a>
			</div>
		</div>
		<div class="photo has-img"><img src="<?php echo esc_url( $foto ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>"></div>
	</div>
	<?php if ( trim( get_the_content() ) ) : ?><div class="content"><?php the_content(); ?></div><?php endif; ?>
	<?php if ( $ine ) : ?>
	<div class="kat-ine"><h4>Ďalšie kategórie</h4><div>
		<?php foreach ( $ine as $s ) : $c2 = ilyo_cat_colors( get_the_title( $s ) ); ?>
		<a href="<?php echo esc_url( ilyo_skupina_url( $s ) ); ?>"<?php echo $c2 ? ' style="' . esc_attr( '--bc:' . $c2[0] ) . '"' : ''; ?>><b><?php echo esc_html( get_the_title( $s ) ); ?></b><?php if ( ilyo_meta( 'vek', $s->ID ) ) : ?><span><?php echo esc_html( ilyo_meta( 'vek', $s->ID ) ); ?></span><?php endif; ?></a>
		<?php endforeach; ?>
	</div></div>
	<?php endif; ?>
</div>
<?php endwhile;
get_footer();
