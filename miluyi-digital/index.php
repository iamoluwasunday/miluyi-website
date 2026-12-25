<?php get_header(); ?>
<main class="w entry">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article <?php post_class(); ?>>
<h2><?php if ( is_singular() ) { the_title(); } else { echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>'; } ?></h2>
<?php if ( is_singular() ) { the_content(); wp_link_pages(); } else { the_excerpt(); } ?>
</article>
<?php endwhile; the_posts_pagination(); else : ?>
<h2>Page not found</h2><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Return to the home page</a></p>
<?php endif; ?>
</main>
<?php get_footer(); ?>
