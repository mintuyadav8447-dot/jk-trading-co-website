<?php
/**
 * One-click automatic WordPress page & menu setup when theme is activated.
 * Creates Home, About Us, Services + 7 nested SEO category sub-pages, Gallery,
 * and Contact Us idempotently without overwriting existing user content.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jkt_setup_pages_on_activation() {
	$top_pages = array(
		'home'     => array( 'title' => 'Home', 'template' => '' ),
		'about'    => array( 'title' => 'About Us', 'template' => 'page-about.php' ),
		'services' => array( 'title' => 'Services', 'template' => 'page-services.php' ),
		'gallery'  => array( 'title' => 'Gallery', 'template' => 'page-gallery.php' ),
		'contact'  => array( 'title' => 'Contact Us', 'template' => 'page-contact.php' ),
	);

	$page_ids = array();

	foreach ( $top_pages as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_title'  => $cfg['title'],
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'page',
				)
			);
			if ( ! is_wp_error( $id ) ) {
				$page_ids[ $slug ] = $id;
				if ( $cfg['template'] ) {
					update_post_meta( $id, '_wp_page_template', $cfg['template'] );
				}
			}
		}
	}

	// Set Home as the static front page.
	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	// Create all 7 nested category sub-pages under /services/.
	$services_parent = ! empty( $page_ids['services'] ) ? $page_ids['services'] : 0;
	$service_ids     = array();
	foreach ( jkt_get_services() as $slug => $svc ) {
		$existing = get_page_by_path( 'services/' . $slug );
		if ( $existing ) {
			$service_ids[ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_title'  => $svc['title'],
				'post_name'   => $slug,
				'post_parent' => $services_parent,
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);
		if ( ! is_wp_error( $id ) ) {
			$service_ids[ $slug ] = $id;
			update_post_meta( $id, '_wp_page_template', 'page-service-detail.php' );
			update_post_meta( $id, '_jkt_service_slug', $slug );
		}
	}

	// Create default Primary Navigation Menu if none is assigned yet.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu_name = 'Primary Navigation — J K Trading Co.';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( ! is_wp_error( $menu_id ) ) {
				foreach ( array( 'home' => 'Home', 'about' => 'About Us' ) as $slug => $label ) {
					if ( ! empty( $page_ids[ $slug ] ) ) {
						wp_update_nav_menu_item(
							$menu_id,
							0,
							array(
								'menu-item-title'     => $label,
								'menu-item-object-id' => $page_ids[ $slug ],
								'menu-item-object'    => 'page',
								'menu-item-type'      => 'post_type',
								'menu-item-status'    => 'publish',
							)
						);
					}
				}
				if ( ! empty( $page_ids['services'] ) ) {
					$svc_menu_parent = wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => 'Services',
							'menu-item-object-id' => $page_ids['services'],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
					foreach ( jkt_get_services() as $slug => $svc ) {
						if ( ! empty( $service_ids[ $slug ] ) ) {
							wp_update_nav_menu_item(
								$menu_id,
								0,
								array(
									'menu-item-title'     => $svc['short_title'],
									'menu-item-object-id' => $service_ids[ $slug ],
									'menu-item-object'    => 'page',
									'menu-item-type'      => 'post_type',
									'menu-item-parent-id' => $svc_menu_parent,
									'menu-item-status'    => 'publish',
								)
							);
						}
					}
				}
				foreach ( array( 'gallery' => 'Gallery', 'contact' => 'Contact Us' ) as $slug => $label ) {
					if ( ! empty( $page_ids[ $slug ] ) ) {
						wp_update_nav_menu_item(
							$menu_id,
							0,
							array(
								'menu-item-title'     => $label,
								'menu-item-object-id' => $page_ids[ $slug ],
								'menu-item-object'    => 'page',
								'menu-item-type'      => 'post_type',
								'menu-item-status'    => 'publish',
							)
						);
					}
				}
				$locations['primary'] = $menu_id;
				set_theme_mod( 'nav_menu_locations', $locations );
			}
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'jkt_setup_pages_on_activation' );
