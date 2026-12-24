<?php
/**
 * Reusable Quote / Pickup Request Form.
 * Works via WordPress AJAX (saving to Scrap Inquiries CPT + wp_mail) and gracefully
 * offers a one-click WhatsApp quote builder in static preview mode.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services = jkt_get_services();
$selected = isset( $args['default_category'] ) ? $args['default_category'] : '';
?>
<form class="quote-form" id="quote-form" method="post" enctype="multipart/form-data" novalidate>
	<div class="form-head">
		<h2>Request a Free Quote or Pickup</h2>
		<p>Share your scrap details below for a quick market valuation anywhere in Gurugram.</p>
	</div>

	<!-- Honeypot spam trap -->
	<div class="sr-only" aria-hidden="true">
		<label for="jkt_website">Leave this field empty</label>
		<input type="text" id="jkt_website" name="jkt_website" tabindex="-1" autocomplete="off">
	</div>

	<div class="form-grid">
		<div class="form-field">
			<label for="jkt-name">Full Name <span class="req">*</span></label>
			<input type="text" id="jkt-name" name="full_name" placeholder="e.g., Rajesh Sharma" required autocomplete="name">
			<span class="field-error" data-error-for="jkt-name"></span>
		</div>

		<div class="form-field">
			<label for="jkt-phone">Phone / WhatsApp Number <span class="req">*</span></label>
			<input type="tel" id="jkt-phone" name="phone" placeholder="e.g., 98XXXXXXXX" required autocomplete="tel" pattern="[0-9+\-\s]{10,15}">
			<span class="field-error" data-error-for="jkt-phone"></span>
		</div>

		<div class="form-field">
			<label for="jkt-email">Email Address <span class="opt">(optional)</span></label>
			<input type="email" id="jkt-email" name="email" placeholder="you@company.com" autocomplete="email">
			<span class="field-error" data-error-for="jkt-email"></span>
		</div>

		<div class="form-field">
			<label for="jkt-category">Scrap Category <span class="req">*</span></label>
			<select id="jkt-category" name="category" required>
				<option value="">Select Scrap Category</option>
				<?php foreach ( $services as $slug => $svc ) : ?>
					<option value="<?php echo esc_attr( $svc['short_title'] ); ?>" <?php echo ( $selected === $slug || $selected === $svc['short_title'] ) ? 'selected' : ''; ?>>
						<?php echo esc_html( $svc['short_title'] ); ?>
					</option>
				<?php endforeach; ?>
				<option value="Mixed / Bulk Industrial Scrap">Mixed / Bulk Industrial Scrap</option>
				<option value="Computer / E-Waste Scrap">Computer / E-Waste Scrap</option>
			</select>
			<span class="field-error" data-error-for="jkt-category"></span>
		</div>

		<div class="form-field">
			<label for="jkt-qty">Estimated Weight / Quantity</label>
			<input type="text" id="jkt-qty" name="quantity" placeholder="e.g., 2 Split ACs or ~150 kg">
		</div>

		<div class="form-field">
			<label for="jkt-location">Sector / Area in Gurgaon <span class="req">*</span></label>
			<input type="text" id="jkt-location" name="location" placeholder="e.g., Sector 18, Udyog Vihar, DLF Phase 3" required>
			<span class="field-error" data-error-for="jkt-location"></span>
		</div>

		<div class="form-field form-field--full">
			<label for="jkt-photo">Upload Scrap Photo <span class="opt">(optional, JPG/PNG/WebP up to 5 MB)</span></label>
			<label class="file-drop" for="jkt-photo">
				<?php echo jkt_icon( 'upload', 20 ); ?>
				<span class="file-drop__label" id="jkt-file-label">Choose a photo to help us estimate faster</span>
				<input type="file" id="jkt-photo" name="scrap_photo" accept=".jpg,.jpeg,.png,.webp">
			</label>
		</div>

		<div class="form-field form-field--full">
			<label for="jkt-message">Additional Details / Preferred Pickup Time</label>
			<textarea id="jkt-message" name="message" rows="4" placeholder="Tell us about condition, dismantling needs, or convenient pickup timing..."></textarea>
		</div>
	</div>

	<div class="form-status" id="jkt-form-status" role="status" aria-live="polite" hidden></div>

	<div class="form-actions">
		<button class="btn btn--primary btn--lg" type="submit" id="jkt-submit-btn">
			Submit Pickup Request
			<?php echo jkt_icon( 'arrow-right', 18 ); ?>
		</button>
		<button class="btn btn--whatsapp btn--lg" type="button" id="jkt-send-whatsapp">
			<?php echo jkt_icon( 'whatsapp', 19 ); ?>
			<span>Send via WhatsApp</span>
		</button>
	</div>
	<p class="form-note">Competitive live market rates &mdash; zero obligation quote. We respond quickly across all Gurugram sectors.</p>
</form>
