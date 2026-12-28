<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="aura" aria-hidden="true"><i></i><i></i></div>
<header><div class="w"><nav aria-label="Main">
<?php if ( has_custom_logo() ) { echo '<div class="logo">'; the_custom_logo(); echo '</div>'; } else { ?>
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo.svg' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="150"></a>
<?php }
if ( has_nav_menu( 'primary' ) ) {
	wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1 ) );
} else {
	foreach ( array( 'services' => 'Services', 'products' => 'Products', 'work' => 'Work', 'about' => 'About', 'faq' => 'FAQ', 'contact' => 'Contact' ) as $a => $l ) {
		if ( 'products' === $a && ! get_theme_mod( 'miluyi_show_products' ) ) { continue; }
		echo '<a class="l" href="' . esc_url( home_url( '/#' . $a ) ) . '">' . esc_html( $l ) . '</a>';
	}
} ?>
</nav></div></header>
