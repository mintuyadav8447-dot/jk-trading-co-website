<?php
/**
 * Branded 404 Template.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="section section--centered">
	<div class="container narrow">
		<p class="eyebrow">Error 404</p>
		<h1>Page Not Found</h1>
		<p class="section-lead">The page you are looking for may have moved. Browse our scrap buying services in Gurgaon or contact J K Trading Co. directly.</p>
		<div class="btn-row btn-row--center">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to Home</a>
			<a class="btn btn--outline-dark btn--lg" href="<?php echo esc_url( jkt_page_url( 'services' ) ); ?>">View All Services</a>
		</div>
	</div>
</section>
<?php
get_footer();
