<?php
/**
 * Template Name: About Us Page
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
			<span aria-current="page">About Us</span>
		</nav>
		<p class="eyebrow eyebrow--light">Who We Are</p>
		<h1>About J K Trading Co. &mdash; Gurgaon’s Reliable Scrap Trading Partner</h1>
		<p class="page-hero__lead">Based at PLOT NO-100, Sarhaul, Sector 18, Gurugram, we help businesses, contractors, societies, and homeowners turn recyclable scrap into fair, immediate value.</p>
	</div>
</section>

<section class="section">
	<div class="container split-grid split-grid--light">
		<div class="split-grid__content">
			<p class="eyebrow">Local Roots, Professional Standards</p>
			<h2>Built on Honest Weighing &amp; Straightforward Market Pricing</h2>
			<p>
				J K Trading Co. (JK Trading Company) operates a dedicated scrap buying and trading yard in Sarhaul, Sector 18, Gurugram, Haryana. Strategically positioned close to Udyog Vihar, Cyber City, and NH-48, we provide responsive scrap collection and industrial clearance across every major sector of Gurgaon and nearby IMT Manesar.
			</p>
			<p>
				Selling scrap should never involve guesswork over weights or unclear deductions. Whether you are liquidating high-grade copper wire, commercial AC units, dead inverter batteries, aluminum extrusions, iron rods, tin surplus, or decommissioned machinery, our team grades every category openly, weighs items accurately in your presence, and pays promptly on completion.
			</p>
			<div class="info-callout">
				<?php echo jkt_icon( 'map-pin', 20 ); ?>
				<div>
					<strong>Yard &amp; Dispatch Office:</strong>
					<span><?php echo esc_html( $company['full_address'] ); ?></span>
				</div>
			</div>
		</div>
		<div class="split-grid__media">
			<img class="rounded-media shadow-md" src="<?php echo esc_url( jkt_asset_url( 'images/about-weighing-bay.jpg' ) ); ?>" alt="Industrial weighing scale and organized metal recycling warehouse at J K Trading Co. Gurugram" loading="lazy" width="700" height="440">
		</div>
	</div>
</section>

<section class="section section--soft">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow">Mission &amp; Core Values</p>
			<h2>What Guides Every Pickup &amp; Trade</h2>
		</div>
		<div class="values-grid">
			<article class="value-card">
				<span class="value-card__icon"><?php echo jkt_icon( 'trend', 24 ); ?></span>
				<h3>Fair Market Pricing</h3>
				<p>Every quote is aligned with prevailing domestic metal and scrap market rates so you receive genuine value without unnecessary middlemen.</p>
			</article>
			<article class="value-card">
				<span class="value-card__icon"><?php echo jkt_icon( 'scale', 24 ); ?></span>
				<h3>Honest Digital Weighing</h3>
				<p>Calibrated digital scales for precision metals and certified weighbridge (Dharam Kanta) weighing for bulk iron and machinery consignments.</p>
			</article>
			<article class="value-card">
				<span class="value-card__icon"><?php echo jkt_icon( 'truck', 24 ); ?></span>
				<h3>Prompt Service</h3>
				<p>Reliable arrival times, polite loading crews, and clean site clearance across residential, corporate, and factory locations in Gurgaon.</p>
			</article>
			<article class="value-card">
				<span class="value-card__icon"><?php echo jkt_icon( 'recycle', 24 ); ?></span>
				<h3>Responsible Recycling</h3>
				<p>Careful segregation of copper, aluminum, steel, lead-acid batteries, and industrial material streams to support safe downstream recovery.</p>
			</article>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head section-head--center">
			<p class="eyebrow">Who We Serve</p>
			<h2>Trusted by Sellers Across Residential &amp; Industrial Gurgaon</h2>
			<p class="section-lead">Our logistics and valuation workflow adapts cleanly to single-unit pickups as well as multi-ton factory clearances.</p>
		</div>
		<div class="sectors-grid">
			<div class="sector-box">
				<h3>Manufacturing Plants &amp; Factories</h3>
				<p>Regular clearance of production offcuts, tin scrap, aluminum rejects, cables, and obsolete machinery in Udyog Vihar, Sector 37, and IMT Manesar.</p>
			</div>
			<div class="sector-box">
				<h3>IT Parks &amp; Corporate Offices</h3>
				<p>Scheduled disposal of old split/cassette ACs, server UPS battery banks, computer CPUs, and interior renovation scrap.</p>
			</div>
			<div class="sector-box">
				<h3>Construction &amp; Demolition Sites</h3>
				<p>Bulk pickup of TMT iron rods (Saria), structural steel beams, GI ductwork, aluminum glazing, and electrical wiring remnants.</p>
			</div>
			<div class="sector-box">
				<h3>Warehouses &amp; Logistics Hubs</h3>
				<p>Fast liquidation of damaged steel racking, packaging drums, pallets, surplus spares, and mixed warehouse clearance lots.</p>
			</div>
			<div class="sector-box">
				<h3>Auto Workshops &amp; Garages</h3>
				<p>Responsible purchase of used starter batteries, cast aluminum parts, motors, iron scrap, and heavy workshop equipment.</p>
			</div>
			<div class="sector-box">
				<h3>Homes &amp; Housing Societies</h3>
				<p>Hassle-free pickup of old inverter batteries, window/split ACs, metal scrap, and RWA backup battery replacements.</p>
			</div>
		</div>
	</div>
</section>

<section class="section section--soft">
	<div class="container narrow">
		<div class="compliance-panel">
			<div class="compliance-panel__icon"><?php echo jkt_icon( 'shield', 28 ); ?></div>
			<div>
				<h2>Safety, Segregation &amp; Responsible Handling</h2>
				<p>
					J K Trading Co. prioritizes careful handling during loading, dismantling, and transport &mdash; especially for heavy machinery, sharp iron rods, cooling units, and spent lead-acid batteries. Material streams are separated before moving to appropriate downstream recycling channels.
				</p>
				<p class="muted-small">
					<em>Business documentation &amp; formal GST/billing details can be requested directly during commercial or industrial inquiry discussions.</em>
				</p>
			</div>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta-banner' );
get_footer();
