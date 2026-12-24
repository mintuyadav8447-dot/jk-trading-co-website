<?php
/**
 * Template Name: Gallery Page
 * Filterable scrap photo gallery with accessible keyboard lightbox.
 *
 * @package JK_Trading_Co
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$filters = jkt_get_gallery_filters();
$items   = jkt_get_gallery_items();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span>/</span>
			<span aria-current="page">Gallery</span>
		</nav>
		<p class="eyebrow eyebrow--light">Our Work &amp; Scrap Lots</p>
		<h1>Scrap Gallery &mdash; J K Trading Co. Gurugram</h1>
		<p class="page-hero__lead">Filter by scrap category and click any photo for a full-size view of AC, battery, aluminum, iron rod, tin, computer e-scrap, copper, and machinery lots.</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<!-- Filter Tabs -->
		<div class="filter-bar" role="tablist" aria-label="Filter gallery by scrap category">
			<?php foreach ( $filters as $key => $label ) : ?>
				<button class="filter-btn <?php echo 'all' === $key ? 'is-active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo 'all' === $key ? 'true' : 'false'; ?>" data-filter="<?php echo esc_attr( $key ); ?>">
					<?php echo esc_html( $label ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<!-- Gallery Grid -->
		<div class="gallery-grid" id="gallery-grid">
			<?php foreach ( $items as $index => $item ) : ?>
				<figure class="gallery-tile" data-category="<?php echo esc_attr( $item['category'] ); ?>">
					<button
						class="gallery-tile__trigger"
						type="button"
						data-lightbox-index="<?php echo esc_attr( (string) $index ); ?>"
						data-src="<?php echo esc_url( jkt_asset_url( 'images/' . $item['file'] ) ); ?>"
						data-title="<?php echo esc_attr( $item['title'] ); ?>"
						data-caption="<?php echo esc_attr( $item['caption'] ); ?>"
						data-cat="<?php echo esc_attr( $item['cat_label'] ); ?>"
						aria-label="<?php echo esc_attr( 'View larger image: ' . $item['title'] ); ?>"
					>
						<img src="<?php echo esc_url( jkt_asset_url( 'images/' . $item['file'] ) ); ?>" alt="<?php echo esc_attr( $item['alt'] ); ?>" loading="lazy" width="520" height="390">
						<figcaption class="gallery-tile__cap">
							<span class="gallery-tile__tag"><?php echo esc_html( $item['cat_label'] ); ?></span>
							<strong><?php echo esc_html( $item['title'] ); ?></strong>
						</figcaption>
					</button>
				</figure>
			<?php endforeach; ?>
		</div>
		<p class="gallery-empty" id="gallery-empty" hidden>No images match this filter.</p>
	</div>
</section>

<!-- Lightbox Dialog -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title" hidden>
	<div class="lightbox__backdrop" data-lightbox-close></div>
	<div class="lightbox__dialog">
		<button class="lightbox__close" type="button" data-lightbox-close aria-label="Close image preview">
			<?php echo jkt_icon( 'close', 24 ); ?>
		</button>
		<button class="lightbox__nav lightbox__nav--prev" type="button" id="lightbox-prev" aria-label="Previous image">
			<?php echo jkt_icon( 'chevron-left', 26 ); ?>
		</button>
		<button class="lightbox__nav lightbox__nav--next" type="button" id="lightbox-next" aria-label="Next image">
			<?php echo jkt_icon( 'chevron-right', 26 ); ?>
		</button>
		<div class="lightbox__media">
			<img id="lightbox-img" src="" alt="">
		</div>
		<div class="lightbox__meta">
			<span class="gallery-tile__tag" id="lightbox-cat"></span>
			<h3 id="lightbox-title"></h3>
			<p id="lightbox-caption"></p>
		</div>
	</div>
</div>

<?php
get_template_part( 'template-parts/cta-banner' );
get_footer();
