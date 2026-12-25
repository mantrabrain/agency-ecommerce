<?php
/**
 * Title: Shop by category (Ambikly)
 * Slug: agency-ecommerce/ambikly-categories
 * Categories: agency-ecommerce
 * Description: From your Ambikly store.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","className":"ae-section"} -->
<div class="wp-block-group alignfull ae-section"><!-- wp:group {"className":"ae-section-head"} -->
<div class="wp-block-group ae-section-head"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('Shop by category', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><a href="<?php echo esc_url(agency_ecommerce_store_page_url('shop') ? agency_ecommerce_store_page_url('shop') : home_url('/')); ?>"><?php esc_html_e('View all products', 'agency-ecommerce'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:ambikly/category-grid {"columns":3,"count":6} /--></div>
<!-- /wp:group -->
