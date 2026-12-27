<?php get_header(); ?>
<main id="top"><div class="w hero"><div class="t"><h1><?php echo esc_html( miluyi( 'hero_1' ) ); ?><span><?php echo esc_html( miluyi( 'hero_2' ) ); ?></span></h1><p class="lead"><?php echo esc_html( miluyi( 'lead' ) ); ?></p><div class="cta"><a class="btn" href="#contact">Start a project</a><?php if ( get_theme_mod( 'miluyi_show_products' ) ) : ?><a class="btn g" href="#products">See our products</a><?php endif; ?></div></div>
<canvas class="globe" id="globe" role="img" aria-label="Globe showing connections from Ibadan to London and the United States"></canvas></div>
<?php $clients = array_filter( array_map( 'trim', explode( "\n", miluyi( 'clients' ) ) ) ); if ( $clients ) : ?>
<div class="mq" aria-label="Clients"><div><?php foreach ( array( false, true ) as $copy ) { foreach ( $clients as $n ) { echo '<span' . ( $copy ? ' aria-hidden="true"' : '' ) . '>' . esc_html( $n ) . '</span>'; } } ?></div></div>
<?php endif; ?>
<section id="services"><div class="w"><div class="head rv"><h2>One team, from first idea to live product</h2><p>Take one service or combine several into a single project.</p></div><div class="bento"><?php $spans = array( 's4', 's2', 's2', 's2', 's2', 's6' ); $icons = miluyi_icons();
foreach ( miluyi_items( 'miluyi_service' ) as $i => $p ) : $ic = (int) miluyi_meta( $p, 'icon' ); ?>
<article class="card svc <?php echo esc_attr( $spans[ $i % 6 ] ); ?> rv"><svg viewBox="0 0 24 24" aria-hidden="true"><path pathLength="1" d="<?php echo esc_attr( $icons[ $ic ] ?? $icons[0] ); ?>"/></svg><h3><?php echo esc_html( get_the_title( $p ) ); ?></h3><p><?php echo esc_html( $p->post_excerpt ); ?></p>
<ul><?php foreach ( array_filter( array_map( 'trim', explode( ',', miluyi_meta( $p, 'tags' ) ) ) ) as $tg ) { echo '<li>' . esc_html( $tg ) . '</li>'; } ?></ul></article>
<?php endforeach; ?></div></div></section>
<?php if ( get_theme_mod( 'miluyi_show_products' ) ) : ?><section id="products"><div class="w"><div class="head rv"><h2>Products we are building</h2><p>Screens drawn here are concept previews with sample data.</p></div>
<?php foreach ( miluyi_items( 'miluyi_product' ) as $p ) : $pv = miluyi_meta( $p, 'preview' ); ?>
<article class="prod rv"><div class="copy"><span class="pill"><?php echo esc_html( miluyi_meta( $p, 'status' ) ); ?></span><h3><?php echo esc_html( get_the_title( $p ) ); ?></h3><p><?php echo esc_html( $p->post_excerpt ); ?></p></div>
<div class="stage">
<?php if ( has_post_thumbnail( $p ) ) : echo get_the_post_thumbnail( $p, 'large', array( 'class' => 'prodimg' ) );
elseif ( 'home' === $pv ) : ?><div class="phone"><div class="scr"><h4>Find a home</h4><div class="finder">Search Bodija, Agbowo, Samonda</div><div class="list"><div></div><b>Sample listing</b>2 bedroom flat, Bodija</div><div class="list"><div></div><b>Sample listing</b>Self-contained, Agbowo</div></div></div><small>Concept preview with sample listings</small>
<?php elseif ( 'invite' === $pv ) : ?><div class="phone"><div class="scr inv">You are invited<h4>Ada &amp; Tunde</h4><div class="ring">&#10084;</div><p>Sample wedding invitation</p><div class="rsvp">RSVP</div></div></div><small>Concept preview with a sample event</small>
<?php endif; ?>
</div></article>
<?php endforeach; ?></div></section><?php endif; ?>
<section id="work"><div class="w"><div class="head rv"><h2>Work that is out in the world</h2></div><div class="filters" role="group" aria-label="Filter work"><button data-f="all" aria-pressed="true">All</button><button data-f="web" aria-pressed="false">Business</button><button data-f="education" aria-pressed="false">Education</button><button data-f="fintech" aria-pressed="false">Fintech</button><button data-f="community" aria-pressed="false">Community</button><button data-f="brand" aria-pressed="false">Events</button></div><div class="grid"><?php $colors = array( '#3d63ff', '#ff5c8a', '#12c9a0', '#ffb547', '#8b6cff', '#22b8e6', '#ff7a45' );
foreach ( miluyi_items( 'miluyi_project' ) as $i => $p ) : $url = miluyi_meta( $p, 'url' ); ?>
<article class="job rv" data-k="<?php echo esc_attr( miluyi_meta( $p, 'group' ) ); ?>" style="--c:<?php echo esc_attr( $colors[ $i % 7 ] ); ?>"><div class="win" aria-hidden="true"><div class="chrome"><i></i><i></i><i></i><em><?php echo esc_html( wp_parse_url( $url, PHP_URL_HOST ) ); ?></em></div>
<?php if ( has_post_thumbnail( $p ) ) { echo get_the_post_thumbnail( $p, 'large', array( 'class' => 'shot' ) ); } else {
	$f = '/assets/screenshots/' . trim( preg_replace( '#^https?://#', '', $url ), '/' ) . '.jpg';
	if ( $url && 0 === validate_file( $f ) && file_exists( get_theme_file_path( $f ) ) ) { echo '<img class="shot" alt="" loading="lazy" src="' . esc_url( get_theme_file_uri( $f ) ) . '">'; }
	else { echo '<div class="mock"><b></b><b></b><s></s><u></u><u></u><u></u></div>'; }
} ?></div>
<small><?php echo esc_html( miluyi_meta( $p, 'sector' ) ); ?></small><h3><?php echo esc_html( get_the_title( $p ) ); ?></h3><p><?php echo esc_html( $p->post_excerpt ); ?></p>
<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">Visit site &#8599;</a><?php endif; ?></article>
<?php endforeach; ?><article class="job rv" data-k="next" style="--c:var(--amber);align-content:center"><h3>Your project could be next</h3><p>Tell us what you want to build.</p><a href="#contact">Start a brief &#8599;</a></article></div></div></section>
<section id="social"><div class="w"><div class="head rv"><h2>Social media design</h2><p>Brands we have created social media designs for.</p></div><div class="grid brands">
<?php foreach ( miluyi_items( 'miluyi_brand' ) as $p ) : $l = array(); foreach ( array( 'facebook', 'instagram', 'linkedin', 'x', 'tiktok' ) as $k ) { $l[ $k ] = miluyi_meta( $p, $k ); } ?>
<article class="card brand rv"><h3><?php echo esc_html( get_the_title( $p ) ); ?></h3><?php miluyi_socials( get_the_title( $p ), $l ); ?></article>
<?php endforeach; ?></div></div></section>
<section><div class="w stats"><?php for ( $n = 1; $n <= 3; $n++ ) : $v = miluyi( "stat$n" ); if ( ! $v ) { continue; }
$attr = ''; if ( preg_match( '/^(.*?)(\d+(?:\.(\d+))?)(\D*)$/u', $v, $x ) ) { $attr = ' data-pre="' . esc_attr( $x[1] ) . '" data-to="' . esc_attr( $x[2] ) . '" data-dec="' . strlen( $x[3] ) . '" data-s="' . esc_attr( $x[4] ) . '"'; } ?>
<div class="card rv"><strong<?php echo $attr; ?>><?php echo esc_html( $v ); ?></strong><p><?php echo esc_html( miluyi( "stat{$n}_t" ) ); ?></p></div>
<?php endfor; ?></div></section>
<section id="company"><div class="w"><div class="head rv"><h2>From digital studio to technology company</h2><p>Client work is our base.<?php if ( get_theme_mod( 'miluyi_show_products' ) ) : ?> Our own products are where we are heading.<?php endif; ?></p></div><div class="road"><div class="card rv"><em>Today</em><h3>Client solutions</h3><p><?php echo esc_html( miluyi( 'road1' ) ); ?></p></div><?php if ( get_theme_mod( 'miluyi_show_products' ) ) : ?><div class="card rv"><em>Now building</em><h3>Our own products</h3><p><?php echo esc_html( miluyi( 'road2' ) ); ?></p></div><?php endif; ?><div class="card rv"><em>Next</em><h3>A technology company</h3><p><?php echo esc_html( miluyi( 'road3' ) ); ?></p></div></div></div></section>
<section><div class="w"><div class="head rv"><h2>How we work</h2></div><ol class="steps" style="list-style:none;padding:0;margin:0"><li class="card rv"><em>01</em><h3>Brief</h3><p>We agree on your goal, audience, scope, timeline and price.</p></li><li class="card rv"><em>02</em><h3>Design</h3><p>You see the look and the screens before anything is built.</p></li><li class="card rv"><em>03</em><h3>Build</h3><p>We build in milestones, and you review each one.</p></li><li class="card rv"><em>04</em><h3>Test</h3><p>Phones, forms, speed and security are checked.</p></li><li class="card rv"><em>05</em><h3>Launch and care</h3><p>We put it live and keep it working.</p></li></ol></div></section>
<section id="contact"><div class="w two"><div class="head rv" style="align-content:start"><h2>Let&#8217;s build it</h2><p>Fill in the brief and send it on WhatsApp, or copy it and send it any way you like.</p><p>Call or WhatsApp</p><p class="num"><?php echo esc_html( miluyi( 'phone' ) ); ?></p><p><a href="<?php echo esc_url( miluyi( 'linkedin' ) ); ?>" target="_blank" rel="noopener">Sunday Ademiluyi on LinkedIn &#8599;</a></p></div>
<form id="brief" class="card rv"><label for="nm">Your name<input id="nm" autocomplete="name"></label><label for="sv">Service<select id="sv"><?php foreach ( miluyi_items( 'miluyi_service' ) as $p ) { echo '<option>' . esc_html( get_the_title( $p ) ) . '</option>'; } ?></select></label><label for="ms">About the project<textarea id="ms" rows="4" placeholder="What should it do, and by when?"></textarea></label><output id="out"></output><div class="row"><a class="btn" id="wa" target="_blank" rel="noopener" href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', miluyi( 'phone' ) ) ); ?>" data-base="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', miluyi( 'phone' ) ) ); ?>">Open in WhatsApp</a><button type="button" class="btn g" id="cp">Copy brief</button></div></form></div></section></main>

<?php get_footer(); ?>
