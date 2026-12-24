<?php
/**
 * J K Trading Co. WordPress Theme Functions and Definitions.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JKT_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/services-data.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/schema.php';
require_once get_template_directory() . '/inc/form-handler.php';
require_once get_template_directory() . '/inc/page-setup.php';

/**
 * Helper: Asset URL inside theme folder.
 */
function jkt_asset_url( $relative_path ) {
	return trailingslashit( get_template_directory_uri() ) . 'assets/' . ltrim( $relative_path, '/' );
}

/**
 * Helper: URL for top-level pages with graceful fallback.
 */
function jkt_page_url( $slug ) {
	if ( 'home' === $slug || '' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Helper: URL for each of the 7 service sub-pages.
 */
function jkt_service_url( $slug ) {
	$page = get_page_by_path( 'services/' . $slug );
	if ( $page ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/services/' . trim( $slug, '/' ) . '/' );
}

/**
 * Detect current service slug on the Service Detail template.
 */
function jkt_current_service_slug() {
	if ( ! is_page() ) {
		return '';
	}
	$post_id = get_queried_object_id();
	$meta    = get_post_meta( $post_id, '_jkt_service_slug', true );
	$services = jkt_get_services();
	if ( $meta && isset( $services[ $meta ] ) ) {
		return $meta;
	}
	$post = get_post( $post_id );
	if ( $post && isset( $services[ $post->post_name ] ) ) {
		return $post->post_name;
	}
	return '';
}

/**
 * Theme Setup.
 */
function jkt_theme_setup() {
	load_theme_textdomain( 'jk-trading-co', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Menu', 'jk-trading-co' ),
		)
	);
}
add_action( 'after_setup_theme', 'jkt_theme_setup' );

/**
 * Enqueue styles and scripts (fast loading, zero bloat).
 */
function jkt_enqueue_assets() {
	wp_enqueue_style(
		'jkt-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'jkt-main-style',
		jkt_asset_url( 'css/style.css' ),
		array( 'jkt-google-fonts' ),
		JKT_VERSION
	);

	wp_enqueue_script(
		'jkt-main-script',
		jkt_asset_url( 'js/main.js' ),
		array(),
		JKT_VERSION,
		true
	);

	$company = jkt_get_company_info();
	wp_localize_script(
		'jkt-main-script',
		'JKT_CONFIG',
		array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'jkt_quote_nonce' ),
			'whatsappNum' => $company['whatsapp_num'],
			'phoneDisp'   => $company['phone_display'],
			'companyName' => $company['name'],
		)
	);
}
add_action( 'wp_enqueue_scripts', 'jkt_enqueue_assets' );

/**
 * Clean SEO Document Title & Meta Description (respects Yoast/Rank Math if installed).
 */
function jkt_get_page_seo() {
	$seo = array(
		'title'       => 'J K Trading Co. | Trusted Scrap Buyers in Gurgaon (Gurugram)',
		'description' => 'Sell copper, AC, inverter battery, aluminum, iron, industrial & machinery scrap in Gurgaon to J K Trading Co., Sector 18. Best market rates, digital weighing & same-day pickup.',
	);

	if ( is_front_page() ) {
		return $seo;
	}

	$svc_slug = jkt_current_service_slug();
	if ( $svc_slug ) {
		$services = jkt_get_services();
		if ( isset( $services[ $svc_slug ] ) ) {
			return array(
				'title'       => $services[ $svc_slug ]['meta_title'],
				'description' => $services[ $svc_slug ]['meta_description'],
			);
		}
	}

	if ( is_page( 'about' ) || is_page_template( 'page-about.php' ) ) {
		return array(
			'title'       => 'About Us | J K Trading Co. — Scrap Dealers in Gurgaon',
			'description' => 'Learn about J K Trading Co. at Sarhaul, Sector 18, Gurugram. Reliable metal & industrial scrap buyers offering fair rates, honest digital weighing & eco-friendly recycling.',
		);
	}
	if ( is_page( 'services' ) || is_page_template( 'page-services.php' ) ) {
		return array(
			'title'       => 'Scrap Buying Services in Gurgaon | J K Trading Co.',
			'description' => 'Explore all 7 scrap buying categories in Gurugram: Copper, AC, Inverter Battery, Aluminum, Industrial Material, Iron & Machinery scrap. Call +91-8750157508.',
		);
	}
	if ( is_page( 'gallery' ) || is_page_template( 'page-gallery.php' ) ) {
		return array(
			'title'       => 'Scrap Gallery | J K Trading Co. Gurugram',
			'description' => 'Browse real photos of AC scrap, battery scrap, silver aluminum, iron rods, tin scrap, and computer e-scrap handled by J K Trading Co. across Gurgaon.',
		);
	}
	if ( is_page( 'contact' ) || is_page_template( 'page-contact.php' ) ) {
		return array(
			'title'       => 'Contact Us & Request Pickup | J K Trading Co. Gurgaon',
			'description' => 'Book scrap pickup in Gurgaon or visit J K Trading Co. at PLOT NO-100, Sarhaul, Sector 18, Gurugram 122015. Call/WhatsApp +91-8750157508 or email Jktradingco@gmail.com.',
		);
	}

	return $seo;
}

function jkt_filter_document_title( $title ) {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return $title;
	}
	$seo = jkt_get_page_seo();
	return $seo['title'];
}
add_filter( 'pre_get_document_title', 'jkt_filter_document_title' );

function jkt_output_seo_meta() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$seo     = jkt_get_page_seo();
	$og_img  = jkt_asset_url( 'images/hero-scrap-yard.jpg' );
	$cur_url = is_front_page() ? home_url( '/' ) : get_permalink();
	?>
	<meta name="description" content="<?php echo esc_attr( $seo['description'] ); ?>">
	<link rel="canonical" href="<?php echo esc_url( $cur_url ); ?>">
	<meta property="og:locale" content="en_IN">
	<meta property="og:type" content="website">
	<meta property="og:title" content="<?php echo esc_attr( $seo['title'] ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $seo['description'] ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $cur_url ); ?>">
	<meta property="og:site_name" content="J K Trading Co.">
	<meta property="og:image" content="<?php echo esc_url( $og_img ); ?>">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $seo['title'] ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $seo['description'] ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $og_img ); ?>">
	<link rel="icon" href="<?php echo esc_url( jkt_asset_url( 'images/favicon-512.png' ) ); ?>" sizes="512x512" type="image/png">
	<link rel="apple-touch-icon" href="<?php echo esc_url( jkt_asset_url( 'images/favicon-512.png' ) ); ?>">
	<?php
}
add_action( 'wp_head', 'jkt_output_seo_meta', 5 );

/**
 * Filter robots.txt cleanly for WordPress core virtual robots.
 */
function jkt_custom_robots_txt( $output, $public ) {
	if ( '0' === (string) $public ) {
		return $output;
	}
	$sitemap = home_url( '/wp-sitemap.xml' );
	$output .= "\nSitemap: " . esc_url_raw( $sitemap ) . "\n";
	return $output;
}
add_filter( 'robots_txt', 'jkt_custom_robots_txt', 10, 2 );

/**
 * Helper: Render clean SVG icons inline without external icon library bloat.
 */
function jkt_icon( $name, $size = 20 ) {
	$s = (int) $size;
	$attrs = 'width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
	switch ( $name ) {
		case 'phone':
			return '<svg ' . $attrs . '><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';
		case 'whatsapp':
			return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35M12.05 21.79a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26C2.17 6.45 6.6 2.02 12.05 2.02c2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.43 9.88-9.88 9.88m8.41-18.29A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.31-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.49-8.41"/></svg>';
		case 'mail':
			return '<svg ' . $attrs . '><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>';
		case 'map-pin':
			return '<svg ' . $attrs . '><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>';
		case 'clock':
			return '<svg ' . $attrs . '><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>';
		case 'scale':
			return '<svg ' . $attrs . '><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg>';
		case 'truck':
			return '<svg ' . $attrs . '><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>';
		case 'wallet':
			return '<svg ' . $attrs . '><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>';
		case 'trend':
			return '<svg ' . $attrs . '><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>';
		case 'factory':
			return '<svg ' . $attrs . '><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg>';
		case 'shield':
			return '<svg ' . $attrs . '><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>';
		case 'recycle':
			return '<svg ' . $attrs . '><path d="M7 19H4.815a1.83 1.83 0 0 1-1.57-.881 1.785 1.785 0 0 1-.004-1.784L7.196 9.5"/><path d="M11 19h8.2a1.8 1.8 0 0 0 1.55-.89 1.8 1.8 0 0 0 0-1.82l-3.95-6.78"/><path d="m14 16-3 3 3 3"/><path d="M8.293 13.596 7.196 9.5 3.1 10.598"/><path d="m9.344 5.811 1.093-1.892A1.83 1.83 0 0 1 11.985 3a1.784 1.784 0 0 1 1.546.888l3.943 6.843"/><path d="m13.378 9.633 4.096 1.098 1.097-4.096"/></svg>';
		case 'check':
			return '<svg ' . $attrs . '><polyline points="20 6 9 17 4 12"/></svg>';
		case 'arrow-right':
			return '<svg ' . $attrs . '><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
		case 'chevron-down':
			return '<svg ' . $attrs . '><path d="m6 9 6 6 6-6"/></svg>';
		case 'menu':
			return '<svg ' . $attrs . '><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>';
		case 'close':
			return '<svg ' . $attrs . '><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
		case 'chevron-left':
			return '<svg ' . $attrs . '><path d="m15 18-6-6 6-6"/></svg>';
		case 'chevron-right':
			return '<svg ' . $attrs . '><path d="m9 18 6-6-6-6"/></svg>';
		case 'upload':
			return '<svg ' . $attrs . '><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>';
		default:
			return '';
	}
}
