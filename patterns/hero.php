<?php
/**
 * Title: Hero with photo
 * Slug: agency-ecommerce/hero
 * Categories: agency-ecommerce, banner
 * Description: The opening of a landing page.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","className":"ae-section ae-hero"} -->
<div class="wp-block-group alignfull ae-section ae-hero"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"className":"ae-hero__text"} -->
<div class="wp-block-column ae-hero__text"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e('Say what you sell in one line', 'agency-ecommerce'); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('Add a sentence on what makes it worth buying here.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(agency_ecommerce_store_page_url('shop') ? agency_ecommerce_store_page_url('shop') : home_url('/')); ?>"><?php esc_html_e('Shop now', 'agency-ecommerce'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->
<!-- wp:column {"className":"ae-hero__media"} -->
<div class="wp-block-column ae-hero__media"><!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url(agency_ecommerce_pattern_image('lamp')); ?>" alt="<?php esc_attr_e('Black floor lamp against a pale green wall', 'agency-ecommerce'); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
