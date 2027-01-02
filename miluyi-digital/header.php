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
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="lg-d" src="<?php echo esc_url( get_theme_file_uri( 'assets/logo.svg' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="190"><img class="lg-l" src="<?php echo esc_url( get_theme_file_uri( 'assets/logo-light.svg' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="190"></a>
<?php }
echo '<div class="navwrap" id="menu">';
if ( has_nav_menu( 'primary' ) ) {
	wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1 ) );
} else {
	foreach ( array( 'services' => 'Services', 'products' => 'Products', 'work' => 'Work', 'about' => 'About', 'faq' => 'FAQ', 'contact' => 'Contact' ) as $a => $l ) {
		if ( 'products' === $a && ! get_theme_mod( 'miluyi_show_products', true ) ) { continue; }
		echo '<a class="l" href="' . esc_url( home_url( '/#' . $a ) ) . '">' . esc_html( $l ) . '</a>';
	}
}
echo '</div>'; ?>
<button type="button" class="tool mode" aria-label="Switch to light mode"><svg class="sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/></svg><svg class="moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z"/></svg></button><button type="button" class="tool burger" aria-label="Menu" aria-expanded="false" aria-controls="menu"><i></i><i></i><i></i></button>
</nav></div></header>
