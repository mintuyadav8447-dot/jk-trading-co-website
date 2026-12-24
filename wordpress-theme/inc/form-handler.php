<?php
/**
 * Secure Quote / Pickup Request Form handler.
 * Registers a private 'jk_inquiry' Custom Post Type inside WP Admin so leads
 * are never lost even if SMTP email isn't configured yet, and sends email via wp_mail().
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register private Inquiries CPT in WordPress Admin.
 */
function jkt_register_inquiry_cpt() {
	register_post_type(
		'jk_inquiry',
		array(
			'labels'          => array(
				'name'          => __( 'Scrap Inquiries', 'jk-trading-co' ),
				'singular_name' => __( 'Scrap Inquiry', 'jk-trading-co' ),
				'menu_name'     => __( 'Scrap Inquiries', 'jk-trading-co' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'jkt_register_inquiry_cpt' );

/**
 * Process AJAX quote request.
 */
function jkt_handle_quote_submission() {
	$nonce = isset( $_POST['jkt_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['jkt_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'jkt_quote_nonce' ) ) {
		wp_send_json_error( array( 'message' => 'Security verification failed. Please refresh the page and try again.' ), 403 );
	}

	// Simple honeypot check against spam bots.
	if ( ! empty( $_POST['jkt_website'] ) ) {
		wp_send_json_success( array( 'message' => 'Thank you! Your inquiry has been received.' ) );
	}

	$name     = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$phone    = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$category = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';
	$quantity = isset( $_POST['quantity'] ) ? sanitize_text_field( wp_unslash( $_POST['quantity'] ) ) : '';
	$location = isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '';
	$message  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === $phone || '' === $category || '' === $location ) {
		wp_send_json_error( array( 'message' => 'Please fill in your name, phone number, scrap category, and Gurgaon location.' ), 400 );
	}

	$uploaded_url = '';
	if ( ! empty( $_FILES['scrap_photo']['name'] ) ) {
		$allowed_mimes = array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
		);
		$file_type = wp_check_filetype( sanitize_file_name( $_FILES['scrap_photo']['name'] ), $allowed_mimes );
		$max_bytes = 5 * 1024 * 1024; // 5 MB

		if ( empty( $file_type['ext'] ) ) {
			wp_send_json_error( array( 'message' => 'Please upload a valid JPG, PNG, or WebP photo.' ), 400 );
		}
		if ( (int) $_FILES['scrap_photo']['size'] > $max_bytes ) {
			wp_send_json_error( array( 'message' => 'Photo size must be 5 MB or smaller.' ), 400 );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		$upload = wp_handle_upload(
			$_FILES['scrap_photo'],
			array(
				'test_form' => false,
				'mimes'     => $allowed_mimes,
			)
		);
		if ( isset( $upload['url'] ) ) {
			$uploaded_url = esc_url_raw( $upload['url'] );
		}
	}

	$body  = "New Scrap Quote / Pickup Request — J K Trading Co.\n";
	$body .= "--------------------------------------------------\n";
	$body .= "Name: {$name}\n";
	$body .= "Phone: {$phone}\n";
	$body .= 'Email: ' . ( $email ? $email : 'Not provided' ) . "\n";
	$body .= "Scrap Category: {$category}\n";
	$body .= 'Estimated Qty/Weight: ' . ( $quantity ? $quantity : 'Not specified' ) . "\n";
	$body .= "Gurgaon Location / Sector: {$location}\n";
	$body .= 'Photo Attachment: ' . ( $uploaded_url ? $uploaded_url : 'None' ) . "\n";
	$body .= "Details:\n" . ( $message ? $message : 'No additional notes.' ) . "\n";

	// Save inquiry inside WordPress Admin.
	wp_insert_post(
		array(
			'post_type'    => 'jk_inquiry',
			'post_status'  => 'private',
			'post_title'   => $name . ' — ' . $category . ' (' . $location . ')',
			'post_content' => $body,
		)
	);

	// Send email notification.
	$company = jkt_get_company_info();
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $email ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}
	wp_mail(
		$company['email'],
		'New Scrap Quote Inquiry: ' . $category . ' — ' . $location,
		$body,
		$headers
	);

	wp_send_json_success(
		array(
			'message' => 'Thank you, ' . $name . '! Your pickup inquiry has been submitted. Our Gurgaon team will contact you shortly on ' . $phone . '.',
		)
	);
}
add_action( 'wp_ajax_jkt_submit_quote', 'jkt_handle_quote_submission' );
add_action( 'wp_ajax_nopriv_jkt_submit_quote', 'jkt_handle_quote_submission' );
