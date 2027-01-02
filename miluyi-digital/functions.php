<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function miluyi_settings() { return array('hero_1'=>array('Headline, first line','Technology built in Ibadan.'),
'hero_2'=>array('Headline, coloured line','Made to travel.'),
'lead'=>array('Introduction','Miluyi designs brands, websites and apps for businesses in Nigeria, the UK and the US.'),
'phone'=>array('Phone and WhatsApp number','+234 705 636 4242'),
'linkedin'=>array('LinkedIn address','https://linkedin.com/in/ademiluyisunday'),
'clients'=>array('Client names, one per line','Care Wise Academy
Apex Education Services
The Olabisi Adelokiki Foundation
RAETH LLC
RAETH Practice Solutions
Apex Staff UK
Funtasia Events Management
EGS Entertainment
Provest
SaveVest
Comecari
AECC Global Nigeria
Wave Fitness and Wellness
Provest Limited
SaveVest Limited
The BeeGees Lounge
Nicole Earle
Dominion Community Development Corporation
Apex Care Plus
Audrey Hulburd'),
'stat1'=>array('Figure 1','99.9%'),
'stat1_t'=>array('Figure 1 caption','Uptime kept across websites we have designed and managed.'),
'stat2'=>array('Figure 2','40–50%'),
'stat2_t'=>array('Figure 2 caption','Higher SEO engagement on selected sites after adding Google tools.'),
'stat3'=>array('Figure 3','30–40%'),
'stat3_t'=>array('Figure 3 caption','Better visibility on some sites after a UI/UX redesign.'),
'road1'=>array('Roadmap: today','Brands, websites, apps and support for businesses in three countries.'),
'road2'=>array('Roadmap: now building','Naija Homes, our property discovery and rental platform.'),
'road3'=>array('Roadmap: next','Products that solve everyday problems, supported by the same team standards.'),
'about'=>array('About: introduction','Miluyi Digital Solutions is a registered business in Ibadan, Nigeria (BN 3774770). We design and build websites, apps and digital products for clients globally. We have incredible clients in Nigeria, the UK and the US.'),
'founder'=>array('About: the founder','Sunday Ademiluyi is an IT professional who works across digital project management, brand design and content strategy. He started Miluyi Digital Solutions out of his interest in graphic content, and over the years has grown the skills he acquired into a service-providing agency in the design space.'),
'education'=>array('About: education, one per line','HND in Computer Science, The Polytechnic Ibadan, 2022
ND in Computer Science, The Polytechnic Ibadan, 2016'),
'social_facebook'=>array('Miluyi Facebook link',''),
'social_instagram'=>array('Miluyi Instagram link',''),
'social_linkedin'=>array('Miluyi LinkedIn link',''),
'social_x'=>array('Miluyi X link',''),
'social_tiktok'=>array('Miluyi TikTok link',''),
'legal'=>array('Footer registration line','Registered business name, BN 3774770.')); }
function miluyi( $k ) { $d = miluyi_settings(); return get_theme_mod( 'miluyi_' . $k, $d[ $k ][1] ); }
function miluyi_icons() { return array('M12 3l9 9-9 9-9-9z M12 8l4 4-4 4-4-4z','M3 5h18v14H3z M3 9h18 M6 7h.01 M9 7h.01','M7 2h10v20H7z M11 18h2','M4 20l4-1L19 8l-3-3L5 16z M14 7l3 3','M4 5h16v11H9l-5 4z M8 9h8 M8 12h5','M4 19V5 M4 19h16 M7 15l4-5 3 3 5-7'); }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => 'Header menu' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'miluyi', get_template_directory_uri() . '/assets/theme.css', array(), $v );
	wp_enqueue_script( 'miluyi', get_template_directory_uri() . '/assets/theme.js', array(), $v, true );
} );

function miluyi_types() {
	$types = array(
		'miluyi_service' => array( 'Service', 'Services', 'dashicons-hammer' ),
		'miluyi_project' => array( 'Project', 'Projects', 'dashicons-portfolio' ),
		'miluyi_product' => array( 'Product', 'Products', 'dashicons-smartphone' ),
		'miluyi_brand'   => array( 'Social brand', 'Social brands', 'dashicons-share' ),
		'miluyi_case'    => array( 'Case study', 'Case studies', 'dashicons-analytics' ),
		'miluyi_faq'     => array( 'Question', 'FAQ', 'dashicons-editor-help' ),
	);
	foreach ( $types as $slug => $t ) {
		register_post_type( $slug, array(
			'labels'       => array( 'name' => $t[1], 'singular_name' => $t[0], 'add_new_item' => 'Add ' . $t[0], 'edit_item' => 'Edit ' . $t[0] ),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => $t[2],
			'supports'     => 'miluyi_product' === $slug ? array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ) : array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		) );
	}
}
add_action( 'init', 'miluyi_types' );

function miluyi_fields( $type ) {
	$f = array(
		'miluyi_service' => array( 'tags' => 'Tags, separated by commas', 'icon' => 'Icon' ),
		'miluyi_project' => array( 'sector' => 'Sector and location', 'url' => 'Website address', 'group' => 'Filter group' ),
		'miluyi_product' => array( 'status' => 'Status label', 'preview' => 'Preview when there is no featured image' ),
		'miluyi_brand'   => array( 'facebook' => 'Facebook link', 'instagram' => 'Instagram link', 'linkedin' => 'LinkedIn link', 'x' => 'X link', 'tiktok' => 'TikTok link' ),
		'miluyi_case'    => array( 'url' => 'Website address', 'challenge' => 'Challenge', 'approach' => 'Approach', 'delivered' => 'What we delivered, one per line' ),
		'miluyi_faq'     => array(),
	);
	return $f[ $type ];
}
function miluyi_choices( $key ) {
	if ( 'icon' === $key ) { return array('Brand identity','Websites','UI/UX and apps','Graphic design','Social media','Growth and support'); }
	if ( 'group' === $key ) { return array( 'web' => 'Business', 'education' => 'Education', 'fintech' => 'Fintech', 'community' => 'Community', 'brand' => 'Events' ); }
	if ( 'preview' === $key ) { return array( 'home' => 'Property app', 'invite' => 'Invitation', 'none' => 'None' ); }
	return null;
}

add_action( 'add_meta_boxes', function () {
	foreach ( array( 'miluyi_service', 'miluyi_project', 'miluyi_product', 'miluyi_brand', 'miluyi_case', 'miluyi_faq' ) as $type ) {
		add_meta_box( 'miluyi_details', 'Details (put the description in Excerpt)', function ( $post ) {
			wp_nonce_field( 'miluyi_save', 'miluyi_nonce' );
			foreach ( miluyi_fields( $post->post_type ) as $key => $label ) {
				$val = get_post_meta( $post->ID, '_miluyi_' . $key, true );
				echo '<p><label><strong>' . esc_html( $label ) . '</strong><br>';
				$choices = miluyi_choices( $key );
				if ( $choices ) {
					echo '<select name="miluyi_' . esc_attr( $key ) . '">';
					foreach ( $choices as $cv => $cl ) {
						echo '<option value="' . esc_attr( $cv ) . '"' . selected( (string) $val, (string) $cv, false ) . '>' . esc_html( $cl ) . '</option>';
					}
					echo '</select>';
				} elseif ( in_array( $key, array( 'challenge', 'approach', 'delivered' ), true ) ) {
					echo '<textarea class="widefat" rows="4" name="miluyi_' . esc_attr( $key ) . '">' . esc_textarea( $val ) . '</textarea>';
				} else {
					echo '<input class="widefat" name="miluyi_' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
				}
				echo '</label></p>';
			}
		}, $type, 'normal', 'high' );
	}
} );

add_action( 'save_post', function ( $id, $post ) {
	if ( ! isset( $_POST['miluyi_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['miluyi_nonce'] ), 'miluyi_save' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	if ( 0 !== strpos( $post->post_type, 'miluyi_' ) ) { return; }
	foreach ( miluyi_fields( $post->post_type ) as $key => $label ) {
		if ( ! isset( $_POST[ 'miluyi_' . $key ] ) ) { continue; }
		$raw = wp_unslash( $_POST[ 'miluyi_' . $key ] );
		update_post_meta( $id, '_miluyi_' . $key, in_array( $key, array( 'url', 'facebook', 'instagram', 'linkedin', 'x', 'tiktok' ), true ) ? esc_url_raw( $raw ) : sanitize_textarea_field( $raw ) );
	}
}, 10, 2 );

add_action( 'customize_register', function ( $wpc ) {
	$wpc->add_section( 'miluyi', array( 'title' => 'Miluyi home page', 'priority' => 30 ) );
	foreach ( miluyi_settings() as $k => $s ) {
		$long = in_array( $k, array( 'lead', 'clients', 'about', 'founder', 'education' ), true ) || false !== strpos( $k, 'road' ) || '_t' === substr( $k, -2 );
		$wpc->add_setting( 'miluyi_' . $k, array( 'default' => $s[1], 'sanitize_callback' => ( 'linkedin' === $k || 0 === strpos( $k, 'social_' ) ) ? 'esc_url_raw' : 'sanitize_textarea_field' ) );
		$wpc->add_control( 'miluyi_' . $k, array( 'label' => $s[0], 'section' => 'miluyi', 'type' => $long ? 'textarea' : 'text' ) );
	}
	$wpc->add_setting( 'miluyi_show_products', array( 'default' => '1', 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wpc->add_control( 'miluyi_show_products', array( 'label' => 'Show the products section', 'section' => 'miluyi', 'type' => 'checkbox' ) );
} );

/* Bring untouched starter products up to date on sites that already had the theme. */
add_action( 'init', function () {
	if ( get_option( 'miluyi_products_v2' ) || ! get_option( 'miluyi_seeded' ) ) { return; }
	foreach ( get_posts( array( 'post_type' => 'miluyi_product', 'post_status' => 'publish', 'numberposts' => -1 ) ) as $p ) {
		if ( 'Naija Homes' === $p->post_title && 'A property discovery platform starting in Ibadan, built to help people find, check and follow up on places to live. Sunday is a co-creator and Miluyi is the engineering partner. Android app first.' === $p->post_excerpt ) {
			wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_excerpt' => 'Property discovery, built for Nigeria.', 'post_content' => '<p>Naija Homes is a property discovery and rental platform being developed by Miluyi Digital Solutions.</p><p>The product is designed to help people discover rental properties across all 33 Local Government Areas of Oyo State, with clearer property information, transparent pricing and a more organised way to connect property seekers with owners and agents.</p><h4>What we’re building</h4><ul><li>Property discovery across Oyo State.</li><li>Structured location and property information.</li><li>Clearer visibility of rent and associated fees.</li><li>Property enquiries and viewing-request workflows.</li><li>Trust-focused listing verification and moderation.</li></ul><p class="status"><strong>Development status:</strong> Under active development. The platform is not yet a fully operational statewide property marketplace.</p><p class="status"><strong>Built by:</strong> Miluyi Digital Solutions, Ibadan, Nigeria.</p>' ) ) );
			update_post_meta( $p->ID, '_miluyi_status', 'Under active development' );
		} elseif ( 'EveryDay Events by Miluyi' === $p->post_title && 'Digital invitations, RSVPs and guest coordination for weddings, birthdays, naming ceremonies and family celebrations.' === $p->post_excerpt ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
		}
	}
	update_option( 'miluyi_products_v2', 1 );
}, 20 );

/* Starter content, added once on first activation so it can be edited. */
add_action( 'after_switch_theme', function () {
	if ( get_option( 'miluyi_seeded' ) ) { return; }
	miluyi_types();
	$add = function ( $type, $title, $text, $order, $meta ) {
		$id = wp_insert_post( wp_slash( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => $title, 'post_excerpt' => $text, 'menu_order' => $order ) ) );
		foreach ( $meta as $k => $v ) { update_post_meta( $id, '_miluyi_' . $k, $v ); }
	};
	foreach ( array(
array('Brand identity','Logos, colour, type and a guide your team can follow.','Logo system, Brand guide, Stationery',0),
array('Websites','Fast, responsive business sites and online stores on WordPress or custom code.','WordPress, WooCommerce, Next.js',1),
array('UI/UX and apps','Screens people understand, then web and Android apps built from them.','Wireframes, Prototypes, Android',2),
array('Graphic design','Flyers, banners, decks and print pieces that are ready for the printer.','Flyers, Banners, Pitch decks',3),
array('Social media','Post designs and a content plan that keep your pages active.','Content plan, Carousels, Campaigns',4),
array('Growth and support','SEO, analytics, email marketing, hosting help and maintenance.','SEO, Analytics, Maintenance',5),
	) as $i => $r ) { $add( 'miluyi_service', $r[0], $r[1], $i, array( 'tags' => $r[2], 'icon' => $r[3] ) ); }
	foreach ( array(
array('Naija Homes','Property discovery, built for Nigeria.','Under active development','home'),
	) as $i => $r ) { $add( 'miluyi_product', $r[0], $r[1], $i, array( 'status' => $r[2], 'preview' => $r[3] ) ); }
	foreach ( get_posts( array( 'post_type' => 'miluyi_product', 'title' => 'Naija Homes', 'post_status' => 'publish' ) ) as $p ) { wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => '<p>Naija Homes is a property discovery and rental platform being developed by Miluyi Digital Solutions.</p><p>The product is designed to help people discover rental properties across all 33 Local Government Areas of Oyo State, with clearer property information, transparent pricing and a more organised way to connect property seekers with owners and agents.</p><h4>What we’re building</h4><ul><li>Property discovery across Oyo State.</li><li>Structured location and property information.</li><li>Clearer visibility of rent and associated fees.</li><li>Property enquiries and viewing-request workflows.</li><li>Trust-focused listing verification and moderation.</li></ul><p class="status"><strong>Development status:</strong> Under active development. The platform is not yet a fully operational statewide property marketplace.</p><p class="status"><strong>Built by:</strong> Miluyi Digital Solutions, Ibadan, Nigeria.</p>' ) ) ); }
	update_option( 'miluyi_products_v2', 1 );
	update_option( 'miluyi_seeded', 1 );
} );

function miluyi_items( $type ) {
	return get_posts( array( 'post_type' => $type, 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
}
function miluyi_meta( $p, $k ) { return get_post_meta( $p->ID, '_miluyi_' . $k, true ); }

/* Icons: Font Awesome Free brands, CC BY 4.0, https://fontawesome.com/license/free */
function miluyi_socials( $owner, $links ) {
	echo '<div class="soc">';
	foreach ( array('facebook'=>array('Facebook','0 0 320 512','M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z'),'instagram'=>array('Instagram','0 0 448 512','M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z'),'linkedin'=>array('LinkedIn','0 0 448 512','M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z'),'x'=>array('X','0 0 512 512','M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z'),'tiktok'=>array('TikTok','0 0 448 512','M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z')) as $k => $i ) {
		$u = $links[ $k ] ?? '';
		echo '<a aria-label="' . esc_attr( $owner . ' on ' . $i[0] ) . '"' . ( $u ? ' href="' . esc_url( $u ) . '" target="_blank" rel="noopener"' : '' ) . '><svg viewBox="' . esc_attr( $i[1] ) . '" aria-hidden="true"><path d="' . esc_attr( $i[2] ) . '"/></svg></a>';
	}
	echo '</div>';
}

/* Replaces the previous company number once, if it was saved in the Customizer. */
add_action( 'init', function () {
	if ( get_option( 'miluyi_phone_v2' ) ) { return; }
	update_option( 'miluyi_phone_v2', 1 );
	if ( '2348141995827' === preg_replace( '/\D/', '', (string) get_theme_mod( 'miluyi_phone' ) ) ) { remove_theme_mod( 'miluyi_phone' ); }
} );

/* Corrects two project addresses once, leaving any you have edited. */
add_action( 'init', function () {
	if ( (int) get_option( 'miluyi_urls' ) >= 1 || ! get_option( 'miluyi_seeded' ) ) { return; }
	update_option( 'miluyi_urls', 1 );
	$fix = array( 'https://funtasiaevents.com' => 'https://funtasiaatoz.com/', 'https://egsentertainments.com' => 'https://egsentertainment.com/' );
	foreach ( miluyi_items( 'miluyi_project' ) as $p ) {
		$u = untrailingslashit( get_post_meta( $p->ID, '_miluyi_url', true ) );
		if ( isset( $fix[ $u ] ) ) { update_post_meta( $p->ID, '_miluyi_url', $fix[ $u ] ); }
	}
}, 30 );

/* Adds missing projects and brands once, including on sites that ran version 1.0. */
add_action( 'init', function () {
	if ( (int) get_option( 'miluyi_content' ) >= 2 || ! get_option( 'miluyi_seeded' ) ) { return; }
	update_option( 'miluyi_content', 2 );
	$have = array();
	foreach ( miluyi_items( 'miluyi_project' ) as $p ) { $have[ $p->post_title ] = $p->ID; }
	foreach ( array(
array('RAETH LLC','Corporate website presenting cloud, data and security services.','IT and security, United States','https://raethllc.com','web'),
array('RAETH Practice Solutions','Practice management website with 50 state pages and demo booking.','Healthcare, United States','https://raethpracticesolutions.com','web'),
array('Apex Education Services','Multi-page website with tuition and exam registration forms, SEO and analytics.','Education, London','https://apexeducationservices.co.uk','education'),
array('Apex Staffing','Job board with candidate and employer accounts, CV submission and location filters.','Recruitment, London','https://apexstaff.co.uk','web'),
array('Apex Care Plus','Website designed by Miluyi.','Website design','https://apexcareplus.co.uk','web'),
array('The Olabisi Adelokiki Foundation','Website designed for the foundation.','Foundation','https://theolabisiadelokikifoundation.com','community'),
array('Care Wise Academy','Online training website for health and social care staff.','Care training, United Kingdom','https://carewiseacademy.co.uk','education'),
array('Provest Limited','Website with a loan calculator and an application flow.','Lending, Lagos','https://provesting.com','fintech'),
array('SaveVest','Web presence for a savings company, with savings products and calculators.','Fintech','https://savevesting.com','fintech'),
array('Funtasia Events','Website for an events management business.','Events','https://funtasiaatoz.com/','brand'),
array('EGS Entertainment','Website with event galleries, testimonials and enquiry forms.','Events, Nigeria and USA','https://egsentertainment.com/','brand'),
array('Audrey Hulburd','Portfolio website presenting paintings, collections and biography.','Artist portfolio, Colorado','https://audrey-hulburd.art','web'),
	) as $i => $r ) {
		$id = $have[ $r[0] ] ?? wp_insert_post( wp_slash( array( 'post_type' => 'miluyi_project', 'post_status' => 'publish', 'post_title' => $r[0], 'post_excerpt' => $r[1], 'menu_order' => $i ) ) );
		if ( ! isset( $have[ $r[0] ] ) || 'EGS Entertainment' === $r[0] ) {
			foreach ( array( 'sector' => $r[2], 'url' => $r[3], 'group' => $r[4] ) as $k => $v ) { update_post_meta( $id, '_miluyi_' . $k, $v ); }
		}
	}
	foreach ( array( 'AECC Global Nigeria','Wave Fitness and Wellness','Provest Limited','SaveVest Limited','EGS Entertainment','The BeeGees Lounge','Nicole Earle','Dominion Community Development Corporation','Care Wise Academy' ) as $i => $b ) {
		wp_insert_post( wp_slash( array( 'post_type' => 'miluyi_brand', 'post_status' => 'publish', 'post_title' => $b, 'menu_order' => $i ) ) );
	}
}, 20 );

/* Adds the case studies and questions once. */
add_action( 'init', function () {
	if ( get_option( 'miluyi_pages' ) || ! get_option( 'miluyi_seeded' ) ) { return; }
	update_option( 'miluyi_pages', 1 );
	$add = function ( $type, $title, $text, $order ) {
		return wp_insert_post( wp_slash( array( 'post_type' => $type, 'post_status' => 'publish', 'post_title' => $title, 'post_excerpt' => $text, 'menu_order' => $order ) ) );
	};
	foreach ( array(
array('Apex Staffing','A recruitment and job board platform for a London staffing business, delivered from January 2024 to March 2025.','https://apexstaff.co.uk','Candidates and employers needed one place to find each other, apply and manage vacancies.','We built a job board with separate candidate and employer accounts using a premium WordPress theme. We then incorporated Tutor LMS into the platform so that applicants can get discounted certifications for jobs that require them (where applicable).','Candidate and employer accounts
CV submission
Job search with location filters'),
array('RAETH Practice Solutions','A WordPress website for a US company that supports medical and dental practices, delivered from March to November 2024.','https://raethpracticesolutions.com','Explain a wide range of practice services and reach practices searching in their own state.','We organised the services clearly, created pages for each state and added a direct way to book a demo.','WordPress website with over 80 pages
50 state pages built for search
Demo booking through Calendly'),
array('EGS Entertainment','A WordPress website for a Maryland-based events business focused on Nigerian and African entertainment, delivered from April to June 2023.','https://egsentertainment.com/','Show past events and services in one place, and make it easy for people to get in touch.','We built the site around the company’s services, event photos and testimonials.','WordPress website
Event photo gallery
Testimonials section
Contact form'),
	) as $i => $r ) {
		$id = $add( 'miluyi_case', $r[0], $r[1], $i );
		foreach ( array( 'url' => $r[2], 'challenge' => $r[3], 'approach' => $r[4], 'delivered' => $r[5] ) as $k => $v ) { update_post_meta( $id, '_miluyi_' . $k, wp_slash( $v ) ); }
	}
	foreach ( array(
array('What services do you offer?','We design and build websites, web apps and digital products. We also handle graphic design, digital marketing, SEO, email marketing, IT support, project management and process automation.'),
array('Do you work with clients outside Nigeria?','Yes. We serve clients in Nigeria, the UK and the US.'),
array('Can I hire you for a single project?','Yes. You can hire us for one-off projects, such as a website, a set of designs, or mobile and web app designs.'),
array('Do you offer ongoing support?','Yes. We can support and maintain your website after launch. This is a post-launch service we provide monthly.'),
array('How do we get started?','Fill in the project brief on this website, or message us on WhatsApp at +234 705 636 4242. We will discuss what you need, your timeline and your budget.'),
array('How long does a project take?','It depends on the complexity of the project. We agree a timeline with you after reviewing your requirements. We give you a run-through of what it would involve, then assess the requirements against third-party services where applicable. As a result, some projects run for weeks, while others run into months.'),
	) as $i => $r ) { $add( 'miluyi_faq', $r[0], $r[1], $i ); }
}, 25 );

/* Brand favicon, until a Site Icon is set in the Customizer. */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) { echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ) . '">'; }
} );
