<?php $l = array(); foreach ( array( "facebook", "instagram", "linkedin", "x", "tiktok" ) as $k ) { $l[ $k ] = miluyi( "social_" . $k ); } ?><footer><div class="w"><strong aria-hidden="true">MILUYI</strong><?php miluyi_socials( "Miluyi", $l ); ?>&#169; <?php echo esc_html( wp_date( 'Y' ) ); ?> Miluyi Digital Solutions, Ibadan, Nigeria. <?php echo esc_html( miluyi( 'legal' ) ); ?></div></footer>
<?php wp_footer(); ?>
</body>
</html>
