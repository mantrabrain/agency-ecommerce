<?php
/**
 * Title: Brands in the shop
 * Slug: agency-ecommerce/brands
 * Categories: agency-ecommerce
 * Description: The names of the brands, in one row.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","className":"ae-section ae-brands"} -->
<div class="wp-block-group alignfull ae-section ae-brands"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('Brands in the shop', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:list {"className":"ae-brands__list"} -->
<ul class="wp-block-list ae-brands__list"><!-- wp:list-item -->
<li><?php esc_html_e('First brand', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e('Second brand', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e('Third brand', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e('Fourth brand', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e('Fifth brand', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
