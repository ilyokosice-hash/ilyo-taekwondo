<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>
<footer class="dark"><div class="wrap">
	<?php $fn = explode( '|', ilyo_mod( 'foot_name' ) ); ?>
	<div class="fname"><?php echo implode( '<br>', array_map( 'ilyo_accent', $fn ) ); // phpcs:ignore ?></div>
	<div class="fgrid">
		<div><img src="<?php echo esc_url( ILYO_URI . '/assets/img/logo-white.png' ); ?>" alt="ILYO" style="height:52px;width:auto"><p style="margin-top:12px"><?php echo esc_html( ilyo_mod( 'foot_about' ) ); ?></p></div>
		<div><h4>Pre členov</h4>
			<?php
			if ( has_nav_menu( 'pata-clenovia' ) ) {
				wp_nav_menu( array( 'theme_location' => 'pata-clenovia', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul><li><a href="' . esc_url( get_post_type_archive_link( 'turnaj' ) ) . '">Kalendár akcií</a></li><li><a href="' . esc_url( get_post_type_archive_link( 'oznam' ) ) . '">Oznamy</a></li>' . ( ilyo_poplatky_url() ? '<li><a href="' . esc_url( ilyo_poplatky_url() ) . '">' . esc_html( ilyo_mod( 'pop_title' ) ) . '</a></li>' : '' ) . '</ul>';
				if ( current_user_can( 'edit_theme_options' ) ) { echo '<p style="font-size:12px;opacity:.6;margin-top:6px">Doplňte cez Vzhľad › Menu › „Päta – Pre členov“.</p>'; }
			}
			?>
		</div>
		<div><h4>Klub</h4>
			<?php
			if ( has_nav_menu( 'pata-klub' ) ) {
				wp_nav_menu( array( 'theme_location' => 'pata-klub', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul><li><a href="' . esc_url( home_url( '/#top' ) ) . '">O klube</a></li><li><a href="' . esc_url( home_url( '/#kontakt' ) ) . '">Kontakt</a></li></ul>';
			}
			?>
		</div>
		<div><h4>Fakturačné údaje</h4><p><?php echo nl2br( esc_html( ilyo_mod( 'billing' ) ) ); ?></p></div>
	</div>
	<?php $sp = array_filter( array_map( 'trim', explode( ',', ilyo_mod( 'sponsors' ) ) ) ); if ( $sp ) : ?>
	<div class="spons"><?php foreach ( $sp as $s ) { echo '<span>' . esc_html( $s ) . '</span>'; } ?></div>
	<?php endif; ?>
	<div class="copy"><span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span><span><?php echo esc_html( ilyo_mod( 'sponsors_t' ) ); ?></span></div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
