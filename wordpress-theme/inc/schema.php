<?php
/**
 * JSON-LD Structured Data (LocalBusiness, FAQPage, BreadcrumbList).
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output LocalBusiness JSON-LD schema globally, plus FAQPage & BreadcrumbList where applicable.
 */
function jkt_output_json_ld() {
	$company  = jkt_get_company_info();
	$site_url = home_url( '/' );
	$logo_url = jkt_asset_url( 'images/logo-full.png' );
	$hero_url = jkt_asset_url( 'images/hero-scrap-yard.jpg' );

	$business_schema = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'LocalBusiness',
		'@id'                => $site_url . '#localbusiness',
		'name'               => $company['name'],
		'alternateName'      => $company['alt_name'],
		'description'        => 'Professional scrap buyer and metal recycling trader in Sarhaul, Sector 18, Gurugram (Gurgaon), Haryana. Buying copper scrap, AC scrap, inverter battery scrap, aluminum scrap, industrial material scrap, iron scrap, and machinery scrap.',
		'url'                => $site_url,
		'telephone'          => '+' . preg_replace( '/\D+/', '', $company['phone_display'] ),
		'email'              => $company['email'],
		'logo'               => $logo_url,
		'image'              => array( $hero_url, $logo_url ),
		'priceRange'         => 'Market Rates',
		'address'            => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'PLOT NO-100, Sarhaul, Sector 18, Sarhol',
			'addressLocality' => 'Gurugram',
			'addressRegion'   => 'Haryana',
			'postalCode'      => '122015',
			'addressCountry'  => 'IN',
		),
		'areaServed'         => array(
			array( '@type' => 'City', 'name' => 'Gurugram' ),
			array( '@type' => 'City', 'name' => 'Gurgaon' ),
			array( '@type' => 'Place', 'name' => 'Sector 18, Gurugram' ),
			array( '@type' => 'Place', 'name' => 'Udyog Vihar, Gurugram' ),
			array( '@type' => 'Place', 'name' => 'IMT Manesar, Gurugram' ),
		),
		'hasOfferCatalog'    => array(
			'@type'           => 'OfferCatalog',
			'name'            => 'Scrap Buying Services in Gurgaon',
			'itemListElement' => array(),
		),
	);

	foreach ( jkt_get_services() as $slug => $svc ) {
		$business_schema['hasOfferCatalog']['itemListElement'][] = array(
			'@type'       => 'Offer',
			'itemOffered' => array(
				'@type'       => 'Service',
				'name'        => $svc['title'],
				'description' => $svc['tagline'],
				'url'         => jkt_service_url( $slug ),
			),
		);
	}

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $business_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";

	// FAQPage schema on Home and Service Detail pages.
	$faqs = array();
	if ( is_front_page() ) {
		$faqs = jkt_get_home_faqs();
	} elseif ( jkt_current_service_slug() ) {
		$services = jkt_get_services();
		$slug     = jkt_current_service_slug();
		if ( isset( $services[ $slug ]['faqs'] ) ) {
			$faqs = $services[ $slug ]['faqs'];
		}
	}

	if ( ! empty( $faqs ) ) {
		$faq_entities = array();
		foreach ( $faqs as $item ) {
			$faq_entities[] = array(
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['a'],
				),
			);
		}
		$faq_schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $faq_entities,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}

	// BreadcrumbList schema on Service Detail pages.
	$svc_slug = jkt_current_service_slug();
	if ( $svc_slug ) {
		$services = jkt_get_services();
		if ( isset( $services[ $svc_slug ] ) ) {
			$breadcrumb = array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => 'Home',
						'item'     => home_url( '/' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => 'Services',
						'item'     => jkt_page_url( 'services' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 3,
						'name'     => $services[ $svc_slug ]['short_title'],
						'item'     => jkt_service_url( $svc_slug ),
					),
				),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $breadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
		}
	}
}
add_action( 'wp_head', 'jkt_output_json_ld', 30 );
