<?php
/**
 * Theme Footer — Global 4-column NAP footer + floating Call & WhatsApp buttons.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company  = jkt_get_company_info();
$services = jkt_get_services();
?>
</main><!-- #main-content -->

<footer class="site-footer">
	<div class="container footer__grid">
		<!-- Col 1: Brand -->
		<div class="footer__col">
			<a class="brand brand--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img class="brand__mark" src="<?php echo esc_url( jkt_asset_url( 'images/logo-icon-light.png' ) ); ?>" alt="J K Trading Co. Emblem" width="46" height="46">
				<span class="brand__text">
					<span class="brand__name">J K Trading Co.</span>
					<span class="brand__sub">Scrap Buyers &bull; Gurugram</span>
				</span>
			</a>
			<p class="footer__about">
				Trusted scrap buyers and metal traders serving all of Gurgaon (Gurugram), Haryana. Offering transparent digital weighing, fair live market rates, and prompt pickup for residential, commercial, and industrial scrap lots.
			</p>
			<div class="footer__badges">
				<span class="footer__pill"><?php echo jkt_icon( 'recycle', 14 ); ?> Responsible Recycling</span>
				<span class="footer__pill"><?php echo jkt_icon( 'scale', 14 ); ?> Digital Weighing</span>
			</div>
		</div>

		<!-- Col 2: Quick Links -->
		<div class="footer__col">
			<h3 class="footer__heading">Quick Links</h3>
			<ul class="footer__links">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
				<li><a href="<?php echo esc_url( jkt_page_url( 'about' ) ); ?>">About Us</a></li>
				<li><a href="<?php echo esc_url( jkt_page_url( 'services' ) ); ?>">All Services</a></li>
				<li><a href="<?php echo esc_url( jkt_page_url( 'gallery' ) ); ?>">Scrap Gallery</a></li>
				<li><a href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>">Contact &amp; Quote</a></li>
			</ul>
		</div>

		<!-- Col 3: Scrap Categories -->
		<div class="footer__col">
			<h3 class="footer__heading">Scrap Categories</h3>
			<ul class="footer__links">
				<?php foreach ( $services as $slug => $svc ) : ?>
					<li><a href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>"><?php echo esc_html( $svc['short_title'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- Col 4: Contact / NAP -->
		<div class="footer__col">
			<h3 class="footer__heading">Contact Details</h3>
			<ul class="footer__contact">
				<li>
					<?php echo jkt_icon( 'map-pin', 17 ); ?>
					<span><?php echo esc_html( $company['full_address'] ); ?></span>
				</li>
				<li>
					<?php echo jkt_icon( 'phone', 17 ); ?>
					<a href="<?php echo esc_url( $company['phone_tel'] ); ?>"><?php echo esc_html( $company['phone_display'] ); ?></a>
				</li>
				<li>
					<?php echo jkt_icon( 'mail', 17 ); ?>
					<a href="mailto:<?php echo esc_attr( $company['email'] ); ?>"><?php echo esc_html( $company['email'] ); ?></a>
				</li>
				<li>
					<?php echo jkt_icon( 'whatsapp', 16 ); ?>
					<a href="<?php echo esc_url( $company['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp for Today’s Rate</a>
				</li>
			</ul>
		</div>
	</div>

	<div class="footer__areas-strip">
		<div class="container">
			<p><strong>Service Areas Across Gurgaon:</strong> Sarhaul &bull; Sector 18 &bull; Udyog Vihar &bull; Cyber City &bull; DLF Phase 1–5 &bull; MG Road &bull; Golf Course Road &bull; Sohna Road &bull; Sushant Lok &bull; Palam Vihar &bull; Sector 14, 29, 37, 44, 48 &amp; 56 &bull; Hero Honda Chowk &bull; IMT Manesar</p>
		</div>
	</div>

	<div class="footer__bottom">
		<div class="container footer__bottom-inner">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $company['name'] ); ?> All rights reserved.</p>
			<p>Serving Gurugram, Haryana 122015 &mdash; Scrap metal &amp; industrial material trading.</p>
		</div>
	</div>
</footer>

<!-- Floating Action Buttons (Call & WhatsApp) -->
<div class="fab-stack" aria-label="Quick Contact Actions">
	<a class="fab fab--whatsapp" href="<?php echo esc_url( $company['whatsapp_url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp J K Trading Co.">
		<?php echo jkt_icon( 'whatsapp', 24 ); ?>
		<span class="fab__label">WhatsApp</span>
	</a>
	<a class="fab fab--call" href="<?php echo esc_url( $company['phone_tel'] ); ?>" aria-label="Call +91-8750157508">
		<?php echo jkt_icon( 'phone', 22 ); ?>
		<span class="fab__label">Call Now</span>
	</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
