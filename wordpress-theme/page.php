<?php
/**
 * Standard Page fallback template (Block Editor / Elementor compatible).
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="page-hero page-hero--compact">
	<div class="container">
		<p class="eyebrow eyebrow--light">J K Trading Co. &bull; Gurugram</p>
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="section">
	<div class="container content-prose">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta-banner' );
get_footer();
