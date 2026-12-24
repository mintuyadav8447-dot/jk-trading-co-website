<?php
/**
 * Home Page Template (front-page.php).
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$company  = jkt_get_company_info();
$services = jkt_get_services();
$areas    = jkt_get_service_areas();
$faqs     = jkt_get_home_faqs();
$gallery  = array_slice( jkt_get_gallery_items(), 0, 8 );
?>

<!-- 1. Hero Section -->
<section class="hero">
	<img class="hero__bg-img" src="<?php echo esc_url( jkt_asset_url( 'images/hero-scrap-yard.jpg' ) ); ?>" alt="J K Trading Co. organized metal recycling and scrap yard in Gurugram" fetchpriority="high" decoding="async">
	<div class="hero__overlay"></div>
	<div class="container hero__inner">
		<div class="hero__content">
			<p class="eyebrow eyebrow--bar">J K Trading Co. &bull; Sarhaul, Sector 18, Gurugram</p>
			<h1 class="hero__title">Trusted Scrap Buyers in Gurgaon &mdash; Best Market Rates &amp; Same-Day Pickup</h1>
			<p class="hero__lead">
				Serving homes, offices, factories, and construction sites across Gurugram with transparent digital weighing and instant payment for copper, AC, inverter battery, aluminum, industrial, iron, and machinery scrap.
			</p>
			<div class="hero__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>#quote-form">
					Get Instant Quote
					<?php echo jkt_icon( 'arrow-right', 18 ); ?>
				</a>
				<a class="btn btn--outline-light btn--lg" href="<?php echo esc_url( $company['phone_tel'] ); ?>">
					<?php echo jkt_icon( 'phone', 18 ); ?>
					<span>Call <?php echo esc_html( $company['phone_display'] ); ?></span>
				</a>
			</div>
			<div class="hero__meta">
				<span><?php echo jkt_icon( 'check', 15 ); ?> Residential, Commercial &amp; Bulk Industrial</span>
				<span><?php echo jkt_icon( 'check', 15 ); ?> Cash, UPI &amp; Bank Transfer</span>
				<span><?php echo jkt_icon( 'check', 15 ); ?> All of Gurgaon &amp; IMT Manesar</span>
			</div>
		</div>
	</div>
</section>

<!-- 2. Trust Strip -->
<section class="trust-strip" aria-label="Key Service Guarantees">
	<div class="container trust-strip__grid">
		<div class="trust-item">
			<span class="trust-item__icon"><?php echo jkt_icon( 'trend', 22 ); ?></span>
			<div>
				<strong>Best Market Rates</strong>
				<span>Fair live quotes</span>
			</div>
		</div>
		<div class="trust-item">
			<span class="trust-item__icon"><?php echo jkt_icon( 'scale', 22 ); ?></span>
			<div>
				<strong>Accurate Digital Weighing</strong>
				<span>100% transparent</span>
			</div>
		</div>
		<div class="trust-item">
			<span class="trust-item__icon"><?php echo jkt_icon( 'truck', 22 ); ?></span>
			<div>
				<strong>Same-Day Pickup</strong>
				<span>Across all of Gurgaon</span>
			</div>
		</div>
		<div class="trust-item">
			<span class="trust-item__icon"><?php echo jkt_icon( 'wallet', 22 ); ?></span>
			<div>
				<strong>Instant Payment</strong>
				<span>Cash / UPI / Bank</span>
			</div>
		</div>
		<div class="trust-item">
			<span class="trust-item__icon"><?php echo jkt_icon( 'factory', 22 ); ?></span>
			<div>
				<strong>Bulk Specialists</strong>
				<span>Industrial &amp; office lots</span>
			</div>
		</div>
	</div>
</section>

<!-- 3. Our Scrap Categories (7 Services Grid) -->
<section class="section section--soft" id="services">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow">What We Buy</p>
			<h2>Scrap Categories We Purchase in Gurgaon</h2>
			<p class="section-lead">From high-grade copper cables and split ACs to factory surplus and heavy machinery scrap &mdash; select a category for accepted items, valuation factors, and fast pickup details.</p>
		</div>

		<div class="services-grid">
			<?php foreach ( $services as $slug => $svc ) : ?>
				<article class="service-card">
					<a class="service-card__media" href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>">
						<img src="<?php echo esc_url( jkt_asset_url( 'images/' . $svc['image'] ) ); ?>" alt="<?php echo esc_attr( $svc['image_alt'] ); ?>" loading="lazy" width="600" height="420">
					</a>
					<div class="service-card__body">
						<h3 class="service-card__title">
							<a href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>"><?php echo esc_html( $svc['short_title'] ); ?></a>
						</h3>
						<p class="service-card__text"><?php echo esc_html( $svc['tagline'] ); ?></p>
						<a class="text-link" href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>">
							Learn More
							<?php echo jkt_icon( 'arrow-right', 15 ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>

			<!-- Balanced 8th CTA Card -->
			<article class="service-card service-card--cta">
				<div class="service-card__cta-inner">
					<span class="service-card__cta-icon"><?php echo jkt_icon( 'whatsapp', 28 ); ?></span>
					<h3>Have Mixed or Bulk Scrap?</h3>
					<p>Share photos of your office, warehouse, or factory clearance lot on WhatsApp for a quick combined market valuation.</p>
					<a class="btn btn--primary" href="<?php echo esc_url( $company['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer">
						Send Photos on WhatsApp
					</a>
				</div>
			</article>
		</div>
	</div>
</section>

<!-- 4. How It Works (4 Steps) -->
<section class="section">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow">Simple 4-Step Process</p>
			<h2>How Scrap Pickup Works</h2>
			<p class="section-lead">Clear communication, honest digital weighing, and prompt payment &mdash; no hidden charges or delays.</p>
		</div>

		<div class="steps-grid">
			<div class="step-card">
				<span class="step-card__num">01</span>
				<h3>Call, WhatsApp or Form</h3>
				<p>Tell us your scrap type, rough weight, and Gurgaon sector &mdash; or send quick photos on +91-8750157508.</p>
			</div>
			<div class="step-card">
				<span class="step-card__num">02</span>
				<h3>Inspection &amp; Weighing</h3>
				<p>Our team arrives on schedule, separates material grades transparently, and weighs on calibrated digital scales.</p>
			</div>
			<div class="step-card">
				<span class="step-card__num">03</span>
				<h3>Instant Best-Price Offer</h3>
				<p>Receive a clear, competitive quote aligned with prevailing Gurugram market rates before anything is loaded.</p>
			</div>
			<div class="step-card">
				<span class="step-card__num">04</span>
				<h3>Pickup &amp; Payment</h3>
				<p>We load and clear your scrap safely and settle immediately via Cash, UPI, IMPS/NEFT, or RTGS bank transfer.</p>
			</div>
		</div>
	</div>
</section>

<!-- 5. Why Choose J K Trading Co. -->
<section class="section section--dark">
	<div class="container split-grid">
		<div class="split-grid__media">
			<img class="rounded-media" src="<?php echo esc_url( jkt_asset_url( 'images/about-weighing-bay.jpg' ) ); ?>" alt="Digital platform weighbridge and sorted scrap bundles at J K Trading Co. warehouse" loading="lazy" width="700" height="440">
		</div>
		<div class="split-grid__content">
			<p class="eyebrow eyebrow--light">Why Choose J K Trading Co.</p>
			<h2>Dependable Scrap Trading Backed by Honest Weighing</h2>
			<p class="lead-light">
				Operating directly from Plot No-100, Sarhaul, Sector 18, Gurugram, J K Trading Co. serves industrial corridors and residential neighborhoods alike with straightforward pricing and punctual pickups.
			</p>
			<ul class="benefit-list">
				<li>
					<span class="benefit-icon"><?php echo jkt_icon( 'scale', 20 ); ?></span>
					<div>
						<strong>Transparent Digital Weighing</strong>
						<span>On-site digital scales for small/high-value lots and authorized weighbridge slips for full truckloads.</span>
					</div>
				</li>
				<li>
					<span class="benefit-icon"><?php echo jkt_icon( 'truck', 20 ); ?></span>
					<div>
						<strong>Fast Turnaround Across Gurgaon</strong>
						<span>Centrally located near NH-48, Udyog Vihar, and Cyber City for prompt same-day or scheduled clearance.</span>
					</div>
				</li>
				<li>
					<span class="benefit-icon"><?php echo jkt_icon( 'recycle', 20 ); ?></span>
					<div>
						<strong>Responsible Material Handling</strong>
						<span>Metals, batteries, AC units, and industrial surplus are segregated carefully for downstream recycling.</span>
					</div>
				</li>
				<li>
					<span class="benefit-icon"><?php echo jkt_icon( 'shield', 20 ); ?></span>
					<div>
						<strong>Residential to Heavy Industrial</strong>
						<span>Whether it is two old ACs or a full factory machinery lot, every seller receives respectful, prompt service.</span>
					</div>
				</li>
			</ul>
			<div class="btn-row">
				<a class="btn btn--primary" href="<?php echo esc_url( jkt_page_url( 'about' ) ); ?>">More About Our Company</a>
				<a class="btn btn--outline-light" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>">Schedule Site Visit</a>
			</div>
		</div>
	</div>
</section>

<!-- 6. Featured Gallery Preview -->
<section class="section">
	<div class="container">
		<div class="section-head section-head--row">
			<div>
				<p class="eyebrow">Recent Scrap Lots</p>
				<h2>Featured Scrap Gallery</h2>
				<p class="section-lead">Real material lots handled by our team &mdash; from AC units and lead-acid batteries to aluminum bales and iron rods.</p>
			</div>
			<a class="btn btn--outline-dark" href="<?php echo esc_url( jkt_page_url( 'gallery' ) ); ?>">
				View Full Gallery
				<?php echo jkt_icon( 'arrow-right', 16 ); ?>
			</a>
		</div>

		<div class="gallery-grid gallery-grid--preview">
			<?php foreach ( $gallery as $item ) : ?>
				<figure class="gallery-tile">
					<a href="<?php echo esc_url( jkt_page_url( 'gallery' ) ); ?>" class="gallery-tile__link">
						<img src="<?php echo esc_url( jkt_asset_url( 'images/' . $item['file'] ) ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>" loading="lazy" width="480" height="360">
						<figcaption class="gallery-tile__cap">
							<span class="gallery-tile__tag"><?php echo esc_html( $item['cat_label'] ); ?></span>
							<strong><?php echo esc_html( $item['title'] ); ?></strong>
						</figcaption>
					</a>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 7. Areas We Serve in Gurgaon -->
<section class="section section--soft">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow">Local Service Coverage</p>
			<h2>Areas We Serve Across All of Gurgaon</h2>
			<p class="section-lead">Quick doorstep and industrial scrap pickup from our Sarhaul, Sector 18 hub across Gurugram and nearby industrial zones.</p>
		</div>
		<ul class="areas-grid">
			<?php foreach ( $areas as $area ) : ?>
				<li class="area-pill">
					<?php echo jkt_icon( 'map-pin', 14 ); ?>
					<span><?php echo esc_html( $area ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- 8. FAQs Accordion -->
<section class="section" id="faqs">
	<div class="container narrow">
		<div class="section-head section-head--center">
			<p class="eyebrow">Common Questions</p>
			<h2>Frequently Asked Questions</h2>
			<p class="section-lead">Everything you need to know about selling scrap to J K Trading Co. in Gurgaon.</p>
		</div>

		<div class="faq-list" data-accordion>
			<?php foreach ( $faqs as $idx => $faq ) : ?>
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
</section>

<!-- 9. Final CTA Banner -->
<?php get_template_part( 'template-parts/cta-banner' ); ?>

<?php
get_footer();
