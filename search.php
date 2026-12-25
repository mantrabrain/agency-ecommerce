<?php
/**
 * The template for displaying search results pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Agency_Ecommerce
 */

get_header(); ?>

	<section id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

		<?php
		$agency_ecommerce_grid = agency_ecommerce_is_modern() && ! is_paged() ? agency_ecommerce_ambikly_grid( array( 'number' => 8, 'search' => get_search_query( false ) ) ) : '';

		get_template_part( 'template-parts/store', 'search', array( 'grid' => $agency_ecommerce_grid ) );

		if ( have_posts() ) : ?>

			<?php
			/* Start the Loop */
			while ( have_posts() ) : the_post();

				get_template_part( 'template-parts/content', 'search' );

			endwhile;

			the_posts_pagination();

		elseif ( ! $agency_ecommerce_grid ) :

			get_template_part( 'template-parts/content', 'none' );

		endif; ?>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
do_action( 'agency_ecommerce_action_sidebar' );
get_footer();
