<?php
/**
 * Reusable Final Conversion CTA Banner.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company = jkt_get_company_info();
?>
<section class="cta-banner">
	<div class="container cta-banner__inner">
		<div class="cta-banner__copy">
			<p class="eyebrow eyebrow--light">Fast Pickup Across All of Gurgaon</p>
			<h2>Ready to Sell Scrap at Today’s Best Market Rate?</h2>
			<p>Send a photo on WhatsApp or request a callback. Our Sector 18, Sarhaul team arranges accurate digital weighing and immediate payment via Cash, UPI, or Bank Transfer.</p>
		</div>
		<div class="cta-banner__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>#quote-form">
				Request Free Pickup
				<?php echo jkt_icon( 'arrow-right', 18 ); ?>
			</a>
			<a class="btn btn--whatsapp btn--lg" href="<?php echo esc_url( $company['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo jkt_icon( 'whatsapp', 20 ); ?>
				<span>WhatsApp Quote</span>
			</a>
			<a class="btn btn--outline-light btn--lg" href="<?php echo esc_url( $company['phone_tel'] ); ?>">
				<?php echo jkt_icon( 'phone', 18 ); ?>
				<span><?php echo esc_html( $company['phone_display'] ); ?></span>
			</a>
		</div>
	</div>
</section>
