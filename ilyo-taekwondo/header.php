<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#obsah">Preskočiť na obsah</a>
<div class="topbar"><div class="wrap">
	<div class="r">
		<?php if ( ilyo_mod( 'gym' ) ) : ?><span class="gym">📍 <?php echo esc_html( strtok( ilyo_mod( 'gym' ), '(' ) ); ?></span><?php endif; ?>
		<?php if ( ilyo_mod( 'phone' ) ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', ilyo_mod( 'phone' ) ) ); ?>">☎ <?php echo esc_html( ilyo_mod( 'phone' ) ); ?></a><?php endif; ?>
		<?php if ( ilyo_mod( 'email' ) ) : ?><a href="mailto:<?php echo esc_attr( ilyo_mod( 'email' ) ); ?>"><?php echo esc_html( ilyo_mod( 'email' ) ); ?></a><?php endif; ?>
		<?php echo function_exists( 'ilyo_soc_html' ) ? ilyo_soc_html( 'soc-top' ) : ''; // phpcs:ignore ?>
	</div>
</div></div>
<header><div class="wrap nav">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
		<img src="<?php echo esc_url( ILYO_URI . '/assets/img/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="81" height="42">
		<span class="brandtx"><b><?php echo ilyo_accent( ilyo_mod( 'brand_big' ) ); // phpcs:ignore ?></b><small><?php echo esc_html( ilyo_mod( 'brand_small' ) ); ?></small></span>
	</a>
	<?php $nove = ilyo_ma_nove(); ?>
	<button class="burger<?php echo $nove ? ' ma-nove' : ''; ?>" aria-label="<?php echo $nove ? 'Menu, pribudla novinka' : 'Menu'; ?>" aria-expanded="false">☰</button>
	<?php
	if ( has_nav_menu( 'hlavne' ) ) {
		wp_nav_menu( array( 'theme_location' => 'hlavne', 'container' => false, 'menu_class' => 'menu', 'depth' => 1 ) );
	} else {
		ilyo_fallback_menu();
	}
	?>
</div></header>
<main id="obsah">
