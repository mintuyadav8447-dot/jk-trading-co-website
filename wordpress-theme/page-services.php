<?php
/**
 * Template Name: Services Overview Page
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$services = jkt_get_services();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<span aria-current="page">Services</span>
		</nav>
		<p class="eyebrow eyebrow--light">All Scrap Categories</p>
		<h1>Scrap Buying Services Across All of Gurgaon</h1>
		<p class="page-hero__lead">J K Trading Co. purchases 7 core categories of residential, commercial, and industrial scrap across Gurugram with honest digital weighing and immediate payment.</p>
	</div>
</section>

<section class="section section--soft">
	<div class="container">
		<div class="services-list">
			<?php foreach ( $services as $slug => $svc ) : ?>
				<article class="service-row">
					<a class="service-row__media" href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>">
						<img src="<?php echo esc_url( jkt_asset_url( 'images/' . $svc['image'] ) ); ?>" alt="<?php echo esc_attr( $svc['image_alt'] ); ?>" loading="lazy" width="600" height="420">
					</a>
					<div class="service-row__body">
						<p class="eyebrow">Category</p>
						<h2><a href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>"><?php echo esc_html( $svc['title'] ); ?></a></h2>
						<p><?php echo esc_html( $svc['hero_lead'] ); ?></p>
						<ul class="mini-checks">
							<?php foreach ( array_slice( $svc['accepted_items'], 0, 3 ) as $item ) : ?>
								<li><?php echo jkt_icon( 'check', 15 ); ?> <span><?php echo esc_html( $item ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<div class="btn-row">
							<a class="btn btn--primary" href="<?php echo esc_url( jkt_service_url( $slug ) ); ?>">
								View Category Details
								<?php echo jkt_icon( 'arrow-right', 16 ); ?>
							</a>
							<a class="btn btn--outline-dark" href="<?php echo esc_url( jkt_page_url( 'contact' ) ); ?>#quote-form">Get Quote</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta-banner' );
get_footer();
