<?php
/**
 * Title: Contact details
 * Slug: agency-ecommerce/contact-details
 * Categories: agency-ecommerce, contact
 * Description: Address, phone and email side by side.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","className":"ae-section ae-facts"} -->
<div class="wp-block-group alignfull ae-section ae-facts"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e('Visit us', 'agency-ecommerce'); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('Street, city and country', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e('Call us', 'agency-ecommerce'); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('Phone number and the hours you answer it', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e('Write to us', 'agency-ecommerce'); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('Email address', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
