<?php
/**
 * WordPress Customizer settings so site owners can update contact details
 * easily from Appearance > Customize without touching code.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jkt_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'jkt_business_details',
		array(
			'title'       => __( 'J K Trading Co. Business Details', 'jk-trading-co' ),
			'description' => __( 'Update your contact phone, WhatsApp, email, address, hours, and Google Maps embed URL.', 'jk-trading-co' ),
			'priority'    => 30,
		)
	);

	$fields = array(
		'jkt_phone_display' => array(
			'label'   => __( 'Display Phone Number', 'jk-trading-co' ),
			'default' => '+91-8750157508',
			'type'    => 'text',
		),
		'jkt_phone_raw' => array(
			'label'   => __( 'Dialable Phone Digits (with country code)', 'jk-trading-co' ),
			'default' => '918750157508',
			'type'    => 'text',
		),
		'jkt_whatsapp' => array(
			'label'   => __( 'WhatsApp Number (digits only, with 91)', 'jk-trading-co' ),
			'default' => '918750157508',
			'type'    => 'text',
		),
		'jkt_email' => array(
			'label'   => __( 'Business Email', 'jk-trading-co' ),
			'default' => 'Jktradingco@gmail.com',
			'type'    => 'email',
		),
		'jkt_full_address' => array(
			'label'   => __( 'Full Street Address', 'jk-trading-co' ),
			'default' => 'PLOT NO-100, Sarhaul, Sector 18, Sarhol, Gurugram, Haryana 122015',
			'type'    => 'textarea',
		),
		'jkt_hours' => array(
			'label'   => __( 'Business Hours', 'jk-trading-co' ),
			'default' => 'Mon – Sun: 8:00 AM – 8:00 PM',
			'type'    => 'text',
		),
		'jkt_maps_embed' => array(
			'label'   => __( 'Google Maps Embed URL (iframe src)', 'jk-trading-co' ),
			'default' => 'https://maps.google.com/maps?q=PLOT%20NO-100%20Sarhaul%20Sector%2018%20Gurugram%20Haryana%20122015&t=&z=15&ie=UTF8&iwloc=&output=embed',
			'type'    => 'url',
		),
	);

	foreach ( $fields as $id => $field ) {
		$sanitize = 'sanitize_text_field';
		if ( 'email' === $field['type'] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'textarea' === $field['type'] ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'url' === $field['type'] ) {
			$sanitize = 'esc_url_raw';
		}

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field['label'],
				'section' => 'jkt_business_details',
				'type'    => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'jkt_customize_register' );
