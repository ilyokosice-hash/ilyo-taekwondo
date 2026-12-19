<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<footer class="dark"><div class="wrap">
	<?php if ( function_exists( 'ilyo_odber_form' ) ) { ilyo_odber_form( 'pata' ); } ?>
	<div class="ftop">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flogo"><img src="<?php echo esc_url( ILYO_URI . '/assets/img/logo-white.png' ); ?>" alt="ILYO Taekwondo" width="120" height="62"></a>
		<div>
			<?php $fn = explode( '|', ilyo_mod( 'foot_name' ) ); ?>
			<div class="fname"><?php echo implode( '<br class="fbr"> ', array_map( 'ilyo_accent', array_map( 'trim', $fn ) ) ); // phpcs:ignore ?></div>
			<?php if ( ilyo_mod( 'foot_about' ) ) : ?><p class="fabout"><?php echo esc_html( ilyo_mod( 'foot_about' ) ); ?></p><?php endif; ?>
			<?php echo function_exists( 'ilyo_soc_html' ) ? ilyo_soc_html( 'soc-foot' ) : ''; // phpcs:ignore ?>
		</div>
	</div>
	<div class="fgrid">
		<div><h4>Pre členov</h4>
			<?php
			if ( has_nav_menu( 'pata-clenovia' ) ) {
				wp_nav_menu( array( 'theme_location' => 'pata-clenovia', 'container' => false, 'depth' => 1 ) );
			} else {
				$l = array( 'Kalendár akcií' => get_post_type_archive_link( 'turnaj' ) );
				if ( function_exists( 'ilyo_vys_url' ) && ilyo_vys_url() ) { $l['Výsledky'] = ilyo_vys_url(); }
				if ( ! function_exists( 'ilyo_ma_oznamy' ) || ilyo_ma_oznamy() ) { $l['Oznamy'] = get_post_type_archive_link( 'oznam' ); }
				if ( ilyo_poplatky_url() ) { $l[ ilyo_mod( 'pop_title' ) ] = ilyo_poplatky_url(); }
				if ( function_exists( 'ilyo_prihlaska_url' ) && ilyo_prihlaska_url() ) { $l['Prihláška do klubu'] = ilyo_prihlaska_url(); }
				echo '<ul>';
				foreach ( $l as $t => $u ) { echo '<li><a href="' . esc_url( $u ) . '">' . esc_html( $t ) . '</a></li>'; }
				echo '</ul>';
			}
			?>
		</div>
		<div><h4>Klub</h4>
			<?php
			if ( has_nav_menu( 'pata-klub' ) ) {
				wp_nav_menu( array( 'theme_location' => 'pata-klub', 'container' => false, 'depth' => 1 ) );
			} else {
				$l = array( 'O klube' => function_exists( 'ilyo_oklube_url' ) ? ilyo_oklube_url() : home_url( '/#top' ), 'Tréningy' => home_url( '/#treningy' ), 'Tréneri' => home_url( '/#treneri' ) );
				if ( function_exists( 'ilyo_para_url' ) && ilyo_para_url() ) { $l['Para taekwondo'] = ilyo_para_url(); }
				if ( function_exists( 'ilyo_faq_url' ) && ilyo_faq_url() ) { $l['Časté otázky'] = ilyo_faq_url(); }
				$l['Kontakt'] = home_url( '/#kontakt' );
				echo '<ul>';
				foreach ( $l as $t => $u ) { echo '<li><a href="' . esc_url( $u ) . '">' . esc_html( $t ) . '</a></li>'; }
				echo '</ul>';
			}
			?>
		</div>
		<?php if ( function_exists( 'ilyo_dok_url' ) && ilyo_dok_url() ) : ?>
		<div><h4>Povinné zverejňovanie</h4>
			<ul>
				<?php foreach ( array_slice( ilyo_dok_kategorie( false ), 0, 5 ) as $t ) : ?>
					<li><a href="<?php echo esc_url( ilyo_dok_url() . '#k-' . $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></a></li>
				<?php endforeach; ?>
				<li><a class="fmore" href="<?php echo esc_url( ilyo_dok_url() ); ?>">Všetky dokumenty →</a></li>
			</ul>
		</div>
		<?php endif; ?>
		<div class="fbill"><h4>Fakturačné údaje</h4>
			<?php
			foreach ( preg_split( '/\R\s*\R/', trim( (string) ilyo_mod( 'billing' ) ) ) as $blk ) {
				$lines = array_map( 'trim', preg_split( '/\R/', $blk ) );
				$first = array_shift( $lines );
				if ( '' === $first ) { continue; }
				echo '<p><b>' . esc_html( $first ) . '</b>' . ( $lines ? '<br>' . implode( '<br>', array_map( 'esc_html', $lines ) ) : '' ) . '</p>';
			}
			?>
		</div>
	</div>
	<?php
	$sp  = array_filter( array_map( 'trim', explode( ',', ilyo_mod( 'sponsors' ) ) ) );
	$spt = ilyo_mod( 'sponsors_t' );
	if ( function_exists( 'ilyo_podporovatelia' ) && ilyo_podporovatelia() ) {
		$sp  = wp_list_pluck( ilyo_podporovatelia(), 'post_title' );
		$spt = 'Podporovatelia' . ( ilyo_podpor_rok() ? ' ' . ilyo_podpor_rok() : '' );
	}
	if ( $sp ) : ?>
	<div class="spons">
		<?php $spu = ( function_exists( 'ilyo_podporovatelia' ) && ilyo_podporovatelia() ) ? home_url( '/#podporovatelia' ) : ''; ?>
		<?php if ( $spt ) : ?><h4><?php echo $spu ? '<a href="' . esc_url( $spu ) . '">' . esc_html( $spt ) . '</a>' : esc_html( $spt ); // phpcs:ignore ?></h4><?php endif; ?>
		<div><?php foreach ( $sp as $s ) { echo $spu ? '<a href="' . esc_url( $spu ) . '">' . esc_html( $s ) . '</a>' : '<span>' . esc_html( $s ) . '</span>'; } // phpcs:ignore ?></div>
	</div>
	<?php endif; ?>
	<div class="copy">
		<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
		<span class="clinks">
			<?php if ( function_exists( 'ilyo_dok_url' ) && ilyo_dok_url() ) : ?><a href="<?php echo esc_url( ilyo_dok_url() ); ?>">Povinné zverejňovanie</a><?php endif; ?>
			<?php if ( get_privacy_policy_url() ) : ?><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Ochrana osobných údajov</a><?php endif; ?>
			<a href="#" class="ftotop">Hore ↑</a>
		</span>
	</div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
