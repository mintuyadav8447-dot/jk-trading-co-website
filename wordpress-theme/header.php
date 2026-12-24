<?php
/**
 * Theme Header — Sticky topbar, branded logo, accessible navigation with Services dropdown.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company  = jkt_get_company_info();
$services = jkt_get_services();
$cur_svc  = jkt_current_service_slug();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'jk-trading-co' ); ?></a>

<!-- Top Utility Strip -->
<div class="topbar">
	<div class="container topbar__inner">
		<div class="topbar__left">
			<span class="topbar__item">
				<?php echo jkt_icon( 'map-pin', 14 ); ?>
				<span>Sarhaul, Sector 18, Gurugram, Haryana 122015</span>
			</span>
		</div>
		<div class="topbar__right">
			<a class="topbar__link" href="mailto:<?php echo esc_attr( $company['email'] ); ?>">
				<?php echo jkt_icon( 'mail', 14 ); ?>
				<span><?php echo esc_html( $company['email'] ); ?></span>
			</a>
			<a class="topbar__link topbar__link--strong" href="<?php echo esc_url( $company['phone_tel'] ); ?>">
				<?php echo jkt_icon( 'phone', 14 ); ?>
				<span><?php echo esc_html( $company['phone_display'] ); ?></span>
			</a>
		</div>
	</div>
</div>

<!-- Sticky Main Header -->
<header class="site-header" id="site-header">
	<div class="container header__inner">
		<!-- Brand Logo -->
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $company['name'] . ' — Home' ); ?>">
			<?php if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) : ?>
				<?php
				$logo_id  = get_theme_mod( 'custom_logo' );
				$logo_src = wp_get_attachment_image_url( $logo_id, 'full' );
				if ( $logo_src ) :
					?>
					<img class="brand__custom-logo" src="<?php echo esc_url( $logo_src ); ?>" alt="<?php echo esc_attr( $company['name'] ); ?>">
				<?php endif; ?>
			<?php else : ?>
				<img class="brand__mark" src="<?php echo esc_url( jkt_asset_url( 'images/logo-icon.png' ) ); ?>" alt="J K Trading Co. Logo" width="44" height="44">
				<span class="brand__text">
					<span class="brand__name">J K Trading Co.</span>
					<span class="brand__sub">Scrap Buyers &bull; Gurugram</span>
				</span>
			<?php endif; ?>
		</a>

		<!-- Primary Desktop Navigation -->
		<nav class="main-nav" aria-label="Primary Navigation">
			<ul class="nav-list">
				<li class="nav-item">
					<a class="nav-link <?php echo is_front_page() ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ( is_page( 'about' ) || is_page_template( 'page-about.php' ) ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_page_url( 'about' ) ); ?>">About Us</a>
				</li>
				<li class="nav-item nav-item--dropdown <?php echo ( is_page( 'services' ) || is_page_template( 'page-services.php' ) || $cur_svc ) ? 'is-active' : ''; ?>">
					<a class="nav-link nav-link--dropdown <?php echo ( is_page( 'services' ) || is_page_template( 'page-services.php' ) || $cur_svc ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_page_url( 'services' ) ); ?>" aria-haspopup="true" aria-expanded="false">
						Services
						<?php echo jkt_icon( 'chevron-down', 15 ); ?>
					</a>
					<ul class="dropdown-menu" aria-label="Scrap Services Sub-menu">
						<li class="dropdown-menu__overview">
							<a href="<?php echo esc_url( jkt_page_url( 'services' ) ); ?>">
								<span>All Scrap Services</span>
								<?php echo jkt_icon( 'arrow-right', 14 ); ?>
							</a>
						</li>
						<?php foreach ( $services as $slug => $svc ) : ?>
							<li>
								<a class="<?php echo ( $cur_svc === $slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>">
									<?php echo esc_html( $svc['short_title'] ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ( is_page( 'gallery' ) || is_page_template( 'page-gallery.php' ) ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_page_url( 'gallery' ) ); ?>">Gallery</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ( is_page( 'contact' ) || is_page_template( 'page-contact.php' ) ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>">Contact Us</a>
				</li>
			</ul>
		</nav>

		<!-- Header CTAs -->
		<div class="header__actions">
			<a class="btn btn--call-sm" href="<?php echo esc_url( $company['phone_tel'] ); ?>" aria-label="Call J K Trading Co.">
				<?php echo jkt_icon( 'phone', 16 ); ?>
				<span>Call Now</span>
			</a>
			<a class="btn btn--primary btn--sm" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>#quote-form">
				Get Free Quote
			</a>
			<button class="mobile-toggle" id="mobile-toggle" type="button" aria-label="Open navigation menu" aria-controls="mobile-drawer" aria-expanded="false">
				<?php echo jkt_icon( 'menu', 24 ); ?>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Slide-Out Drawer -->
<div class="mobile-backdrop" id="mobile-backdrop" hidden></div>
<aside class="mobile-drawer" id="mobile-drawer" aria-label="Mobile Navigation" aria-hidden="true">
	<div class="mobile-drawer__head">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img class="brand__mark" src="<?php echo esc_url( jkt_asset_url( 'images/logo-icon.png' ) ); ?>" alt="J K Trading Co. Logo" width="38" height="38">
			<span class="brand__text">
				<span class="brand__name">J K Trading Co.</span>
				<span class="brand__sub">Gurugram, Haryana</span>
			</span>
		</a>
		<button class="mobile-close" id="mobile-close" type="button" aria-label="Close navigation menu">
			<?php echo jkt_icon( 'close', 24 ); ?>
		</button>
	</div>
	<nav class="mobile-nav">
		<a class="mobile-nav__link <?php echo is_front_page() ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
		<a class="mobile-nav__link <?php echo ( is_page( 'about' ) || is_page_template( 'page-about.php' ) ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_page_url( 'about' ) ); ?>">About Us</a>
		<div class="mobile-nav__group">
			<div class="mobile-nav__row">
				<a class="mobile-nav__link" href="<?php echo esc_url( jkt_page_url( 'services' ) ); ?>">Services</a>
				<button class="mobile-sub-toggle" type="button" aria-label="Toggle scrap services list" aria-expanded="false">
					<?php echo jkt_icon( 'chevron-down', 18 ); ?>
				</button>
			</div>
			<div class="mobile-subnav" hidden>
				<?php foreach ( $services as $slug => $svc ) : ?>
					<a class="mobile-subnav__link <?php echo ( $cur_svc === $slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>">
						<?php echo esc_html( $svc['short_title'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<a class="mobile-nav__link <?php echo ( is_page( 'gallery' ) || is_page_template( 'page-gallery.php' ) ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_page_url( 'gallery' ) ); ?>">Gallery</a>
		<a class="mobile-nav__link <?php echo ( is_page( 'contact' ) || is_page_template( 'page-contact.php' ) ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>">Contact Us</a>
	</nav>
	<div class="mobile-drawer__foot">
		<a class="btn btn--primary btn--block" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>#quote-form">Get Instant Quote</a>
		<a class="btn btn--whatsapp btn--block" href="<?php echo esc_url( $company['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo jkt_icon( 'whatsapp', 18 ); ?>
			<span>WhatsApp Pickup</span>
		</a>
		<a class="btn btn--outline-dark btn--block" href="<?php echo esc_url( $company['phone_tel'] ); ?>">
			<?php echo jkt_icon( 'phone', 17 ); ?>
			<span><?php echo esc_html( $company['phone_display'] ); ?></span>
		</a>
	</div>
</aside>

<main id="main-content" class="site-main">
