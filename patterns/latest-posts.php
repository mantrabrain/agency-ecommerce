<?php
/**
 * Title: Latest articles
 * Slug: agency-ecommerce/latest-posts
 * Categories: agency-ecommerce, posts
 * Description: The three newest posts with their pictures.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$ae_blog = get_option('page_for_posts') ? get_permalink(get_option('page_for_posts')) : home_url('/');
?>
<!-- wp:group {"align":"full","className":"ae-section ae-journal"} -->
<div class="wp-block-group alignfull ae-section ae-journal"><!-- wp:group {"className":"ae-section-head"} -->
<div class="wp-block-group ae-section-head"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('From the journal', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><a href="<?php echo esc_url($ae_blog); ?>"><?php esc_html_e('Read all articles', 'agency-ecommerce'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:latest-posts {"postsToShow":3,"displayPostContent":true,"excerptLength":18,"displayPostDate":true,"postLayout":"grid","displayFeaturedImage":true,"featuredImageSizeSlug":"medium_large","addLinkToFeaturedImage":true} /--></div>
<!-- /wp:group -->
