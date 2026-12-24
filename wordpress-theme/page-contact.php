<?php
/**
 * Template Name: Contact Us Page
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$company = jkt_get_company_info();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<span aria-current="page">Contact Us</span>
		</nav>
		<p class="eyebrow eyebrow--light">Get In Touch</p>
		<h1>Contact J K Trading Co. &mdash; Book Scrap Pickup in Gurgaon</h1>
		<p class="page-hero__lead">Call, WhatsApp, email, or send your pickup request online. Our Sector 18, Sarhaul team serves all Gurugram sectors and industrial belts.</p>
	</div>
</section>

<section class="section">
	<div class="container contact-grid">
		<!-- Left Column: Direct Contact Cards -->
		<div class="contact-cards">
			<h2>Direct Contact Details</h2>
			<p class="contact-intro">Reach us directly for today’s live scrap rates, site surveys, or same-day pickup scheduling across Gurgaon.</p>

			<a class="contact-card" href="<?php echo esc_url( $company['phone_tel'] ); ?>">
				<span class="contact-card__icon"><?php echo jkt_icon( 'phone', 22 ); ?></span>
				<div>
					<span class="contact-card__label">Call Us Directly</span>
					<strong class="contact-card__value"><?php echo esc_html( $company['phone_display'] ); ?></strong>
					<span class="contact-card__sub">Tap to call now</span>
				</div>
			</a>

			<a class="contact-card contact-card--whatsapp" href="<?php echo esc_url( $company['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer">
				<span class="contact-card__icon"><?php echo jkt_icon( 'whatsapp', 22 ); ?></span>
				<div>
					<span class="contact-card__label">WhatsApp Quick Quote</span>
					<strong class="contact-card__value"><?php echo esc_html( $company['phone_display'] ); ?></strong>
					<span class="contact-card__sub">Send scrap photos for fast pricing</span>
				</div>
			</a>

			<a class="contact-card" href="mailto:<?php echo esc_attr( $company['email'] ); ?>">
				<span class="contact-card__icon"><?php echo jkt_icon( 'mail', 22 ); ?></span>
				<div>
					<span class="contact-card__label">Email Address</span>
					<strong class="contact-card__value"><?php echo esc_html( $company['email'] ); ?></strong>
					<span class="contact-card__sub">For industrial tenders &amp; bulk inquiries</span>
				</div>
			</a>

			<div class="contact-card">
				<span class="contact-card__icon"><?php echo jkt_icon( 'map-pin', 22 ); ?></span>
				<div>
					<span class="contact-card__label">Yard &amp; Office Address</span>
					<strong class="contact-card__value"><?php echo esc_html( $company['full_address'] ); ?></strong>
					<a class="contact-card__sub contact-card__link" href="<?php echo esc_url( $company['maps_link'] ); ?>" target="_blank" rel="noopener noreferrer">Open in Google Maps &rarr;</a>
				</div>
			</div>

			<div class="contact-card">
				<span class="contact-card__icon"><?php echo jkt_icon( 'clock', 22 ); ?></span>
				<div>
					<span class="contact-card__label">Working Hours</span>
					<strong class="contact-card__value"><?php echo esc_html( $company['hours'] ); ?></strong>
					<span class="contact-card__sub">Call ahead for Sunday or after-hours factory clearances</span>
				</div>
			</div>
		</div>

		<!-- Right Column: Quote / Pickup Request Form -->
		<div class="contact-form-wrap">
			<?php get_template_part( 'template-parts/quote-form' ); ?>
		</div>
	</div>
</section>

<!-- Embedded Google Map -->
<section class="map-section" aria-label="J K Trading Co. Location Map">
	<div class="container">
		<div class="section-head section-head--row">
			<div>
				<p class="eyebrow">Find Our Yard</p>
				<h2>Sarhaul, Sector 18, Gurugram</h2>
			</div>
			<a class="btn btn--outline-dark" href="<?php echo esc_url( $company['maps_link'] ); ?>" target="_blank" rel="noopener noreferrer">
				Get Directions
				<?php echo jkt_icon( 'arrow-right', 16 ); ?>
			</a>
		</div>
	</div>
	<div class="map-frame">
		<iframe
			title="Map of J K Trading Co., PLOT NO-100, Sarhaul, Sector 18, Sarhol, Gurugram, Haryana 122015"
			src="<?php echo esc_url( $company['maps_embed'] ); ?>"
			width="100%"
			height="420"
			style="border:0;"
			allowfullscreen=""
			loading="lazy"
			referrerpolicy="no-referrer-when-downgrade"
		></iframe>
	</div>
</section>

<?php
get_footer();
