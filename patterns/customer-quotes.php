<?php
/**
 * Title: Customer quotes
 * Slug: agency-ecommerce/customer-quotes
 * Categories: agency-ecommerce, testimonials
 * Description: What three customers wrote.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","className":"ae-section ae-section--soft ae-quotes"} -->
<div class="wp-block-group alignfull ae-section ae-section--soft ae-quotes"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('What customers say', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e('Paste what a customer wrote to you, in their own words.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e('Name of the customer', 'agency-ecommerce'); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e('Pick one that names the product and what it is like to use.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e('Name of the customer', 'agency-ecommerce'); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e('Ask before you publish a name. A first name is enough.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e('Name of the customer', 'agency-ecommerce'); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
