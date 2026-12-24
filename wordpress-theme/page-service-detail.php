<?php
/**
 * Template Name: Scrap Service Detail Page
 * Reusable template powering all 7 dedicated SEO category sub-pages under /services/.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services = jkt_get_services();
$slug     = jkt_current_service_slug();
if ( ! $slug || ! isset( $services[ $slug ] ) ) {
	$slug = 'copper-scrap-buyer-gurgaon';
}
$svc     = $services[ $slug ];
$company = jkt_get_company_info();

get_header();
?>

<!-- Category Hero -->
<section class="page-hero service-hero">
	<img class="hero__bg-img" src="<?php echo esc_url( jkt_asset_url( 'images/' . $svc['image'] ) ); ?>" alt="<?php echo esc_attr( $svc['image_alt'] ); ?>" fetchpriority="high" decoding="async">
	<div class="service-hero__overlay"></div>
	<div class="container service-hero__inner">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<a href="<?php echo esc_url( jkt_page_url( 'services' ) ); ?>">Services</a>
			<span>/</span>
			<span aria-current="page"><?php echo esc_html( $svc['short_title'] ); ?></span>
		</nav>
		<p class="eyebrow eyebrow--light">Serving All of Gurugram &bull; Sector 18 Hub</p>
		<h1><?php echo esc_html( $svc['h1'] ); ?></h1>
		<p class="page-hero__lead"><?php echo esc_html( $svc['hero_lead'] ); ?></p>
		<div class="hero__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>#quote-form">
				Get Live <?php echo esc_html( $svc['short_title'] ); ?> Quote
				<?php echo jkt_icon( 'arrow-right', 18 ); ?>
			</a>
			<a class="btn btn--whatsapp btn--lg" href="<?php echo esc_url( 'https://wa.me/' . $company['whatsapp_num'] . '?text=' . rawurlencode( 'Hello J K Trading Co., I want to sell ' . $svc['short_title'] . ' in Gurgaon. Please share today\'s market rate.' ) ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo jkt_icon( 'whatsapp', 19 ); ?>
				<span>WhatsApp Photos</span>
			</a>
		</div>
	</div>
</section>

<!-- Main Detail Content + Sticky Sidebar -->
<section class="section">
	<div class="container detail-layout">
		<div class="detail-main">
			<!-- Overview -->
			<div class="detail-block">
				<h2>Overview &mdash; <?php echo esc_html( $svc['title'] ); ?></h2>
				<?php foreach ( $svc['overview'] as $para ) : ?>
					<p><?php echo esc_html( $para ); ?></p>
				<?php endforeach; ?>
			</div>

			<!-- Featured Image -->
			<figure class="detail-figure">
				<img src="<?php echo esc_url( jkt_asset_url( 'images/' . $svc['image'] ) ); ?>" alt="<?php echo esc_attr( $svc['image_alt'] ); ?>" loading="lazy" width="840" height="540">
				<figcaption><?php echo esc_html( $svc['short_title'] ); ?> handled by J K Trading Co. across Gurgaon &amp; IMT Manesar.</figcaption>
			</figure>

			<!-- Accepted Items -->
			<div class="detail-block">
				<h2>Accepted <?php echo esc_html( $svc['short_title'] ); ?> Items</h2>
				<ul class="check-grid">
					<?php foreach ( $svc['accepted_items'] as $item ) : ?>
						<li>
							<span class="check-grid__icon"><?php echo jkt_icon( 'check', 16 ); ?></span>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<!-- Factors Affecting Scrap Value -->
			<div class="detail-block">
				<h2>Factors That Determine Your Scrap Value</h2>
				<div class="factors-grid">
					<?php foreach ( $svc['pricing_factors'] as $factor ) : ?>
						<div class="factor-card">
							<h3><?php echo esc_html( $factor['label'] ); ?></h3>
							<p><?php echo esc_html( $factor['desc'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="rate-note">
					<strong>Note on live rates:</strong> Metal and scrap rates shift daily with market demand. Contact <a href="<?php echo esc_url( $company['phone_tel'] ); ?>"><?php echo esc_html( $company['phone_display'] ); ?></a> for today’s competitive live quote &mdash; no fixed stale prices published.
				</p>
			</div>

			<!-- Pickup Process -->
			<div class="detail-block">
				<h2>Our Pickup Process in Gurgaon</h2>
				<ol class="inline-steps">
					<li><strong>1. Share Details:</strong> Call or WhatsApp photos, rough weight, and your Gurgaon sector.</li>
					<li><strong>2. Inspection:</strong> Our pickup team arrives, inspects grade purity, and weighs accurately.</li>
					<li><strong>3. Quote Approval:</strong> Confirm the transparent market-linked payout before loading.</li>
					<li><strong>4. Payment &amp; Loading:</strong> Immediate Cash, UPI, or Bank Transfer and safe removal.</li>
				</ol>
			</div>

			<!-- Who Typically Sells -->
			<div class="detail-block">
				<h2>Who Typically Sells This Scrap to Us</h2>
				<div class="tag-cloud">
					<?php foreach ( $svc['typical_sellers'] as $seller ) : ?>
						<span class="seller-tag"><?php echo esc_html( $seller ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Category FAQs -->
			<div class="detail-block">
				<h2><?php echo esc_html( $svc['short_title'] ); ?> FAQs</h2>
				<div class="faq-list" data-accordion>
					<?php foreach ( $svc['faqs'] as $idx => $faq ) : ?>
						<div class="faq-item <?php echo 0 === $idx ? 'is-open' : ''; ?>">
							<button class="faq-trigger" type="button" aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
								<span><?php echo esc_html( $faq['q'] ); ?></span>
								<?php echo jkt_icon( 'chevron-down', 18 ); ?>
							</button>
							<div class="faq-panel" <?php echo 0 === $idx ? '' : 'hidden'; ?>>
								<p><?php echo esc_html( $faq['a'] ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<!-- Sticky Inquiry Sidebar -->
		<aside class="detail-sidebar">
			<div class="sidebar-card sidebar-card--dark">
				<h3>Sell <?php echo esc_html( $svc['short_title'] ); ?> Today</h3>
				<p>Fast doorstep &amp; industrial pickup across Sector 18, Sarhaul, Udyog Vihar, Cyber City, DLF, Sohna Road, and Manesar.</p>
				<a class="btn btn--primary btn--block" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>#quote-form">Request Free Quote</a>
				<a class="btn btn--whatsapp btn--block" href="<?php echo esc_url( 'https://wa.me/' . $company['whatsapp_num'] . '?text=' . rawurlencode( 'Hello J K Trading Co., I have ' . $svc['short_title'] . ' to sell in Gurgaon.' ) ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo jkt_icon( 'whatsapp', 18 ); ?>
					<span>WhatsApp Photo</span>
				</a>
				<a class="btn btn--outline-light btn--block" href="<?php echo esc_url( $company['phone_tel'] ); ?>">
					<?php echo jkt_icon( 'phone', 17 ); ?>
					<span><?php echo esc_html( $company['phone_display'] ); ?></span>
				</a>
			</div>

			<div class="sidebar-card">
				<h3>All Scrap Categories</h3>
				<ul class="sidebar-links">
					<?php foreach ( $services as $s_slug => $s_item ) : ?>
						<li>
							<a class="<?php echo ( $s_slug === $slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( jkt_service_url( $s_slug ) ); ?>">
								<span><?php echo esc_html( $s_item['short_title'] ); ?></span>
								<?php echo jkt_icon( 'arrow-right', 14 ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</aside>
	</div>
</section>

<!-- Related Scrap Services -->
<section class="section section--soft">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow">Explore More</p>
			<h2>Related Scrap Buying Services</h2>
		</div>
		<div class="services-grid services-grid--three">
			<?php foreach ( $svc['related'] as $r_slug ) : ?>
				<?php if ( isset( $services[ $r_slug ] ) ) : $r = $services[ $r_slug ]; ?>
					<article class="service-card">
						<a class="service-card__media" href="<?php echo esc_url( jkt_service_url( $r_slug ) ); ?>">
							<img src="<?php echo esc_url( jkt_asset_url( 'images/' . $r['image'] ) ); ?>" alt="<?php echo esc_attr( $r['image_alt'] ); ?>" loading="lazy" width="520" height="360">
						</a>
						<div class="service-card__body">
							<h3 class="service-card__title"><a href="<?php echo esc_url( jkt_service_url( $r_slug ) ); ?>"><?php echo esc_html( $r['short_title'] ); ?></a></h3>
							<p class="service-card__text"><?php echo esc_html( $r['tagline'] ); ?></p>
							<a class="text-link" href="<?php echo esc_url( jkt_service_url( $r_slug ) ); ?>">Learn More <?php echo jkt_icon( 'arrow-right', 15 ); ?></a>
						</div>
					</article>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta-banner' );
get_footer();
