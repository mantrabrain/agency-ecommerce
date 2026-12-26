<?php
/**
 * Title: Photo and text
 * Slug: agency-ecommerce/photo-and-text
 * Categories: agency-ecommerce, about
 * Description: A photograph beside a short text and a button.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","className":"ae-section ae-split"} -->
<div class="wp-block-group alignfull ae-section ae-split"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url(agency_ecommerce_pattern_image('living-room')); ?>" alt="<?php esc_attr_e('Bright living room with a chair and plants', 'agency-ecommerce'); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('Tell the story behind the shop', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('A few sentences about what you sell, how you choose it and who it is for.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(agency_ecommerce_store_page_url('shop') ? agency_ecommerce_store_page_url('shop') : home_url('/')); ?>"><?php esc_html_e('Browse the shop', 'agency-ecommerce'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
