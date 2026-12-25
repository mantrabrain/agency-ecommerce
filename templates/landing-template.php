<?php
/**
 * Template Name: Landing Page (full width, no title)
 *
 * The page's blocks from edge to edge, between the header and the footer.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

			<?php
			while ( have_posts() ) : the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<div class="entry-content">
						<?php the_content(); ?>
					</div><!-- .entry-content -->
				</article><!-- #post-<?php the_ID(); ?> -->
				<?php
			endwhile;
			?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();
