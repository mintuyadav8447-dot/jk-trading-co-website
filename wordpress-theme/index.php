<?php
/**
 * Main Index fallback template required by WordPress.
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
		<p class="eyebrow eyebrow--light">J K Trading Co.</p>
		<h1><?php bloginfo( 'name' ); ?></h1>
		<p class="page-hero__lead"><?php bloginfo( 'description' ); ?></p>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'card' ); ?>>
						<div class="card__body">
							<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="card__text"><?php the_excerpt(); ?></div>
							<a class="text-link" href="<?php the_permalink(); ?>">Read more <?php echo jkt_icon( 'arrow-right', 15 ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>No content found.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
