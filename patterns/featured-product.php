<?php
/**
 * Title: One product in focus
 * Slug: agency-ecommerce/featured-product
 * Categories: agency-ecommerce, featured
 * Description: A photograph, the reasons to buy and a button.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$ae_shop = agency_ecommerce_store_page_url('shop') ? agency_ecommerce_store_page_url('shop') : home_url('/');
?>
<!-- wp:group {"align":"full","className":"ae-section ae-split ae-focus"} -->
<div class="wp-block-group alignfull ae-section ae-split ae-focus"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image -->
<figure class="wp-block-image"><img src="<?php echo esc_url(agency_ecommerce_pattern_image('kettles')); ?>" alt="<?php esc_attr_e('Copper kettles on a dark table', 'agency-ecommerce'); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"ae-kicker"} -->
<p class="ae-kicker"><?php esc_html_e('In focus', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('Name the product to push this month', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('Say who it is for and what it does better than the one it replaces.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"is-style-ae-ticks"} -->
<ul class="wp-block-list is-style-ae-ticks"><!-- wp:list-item -->
<li><?php esc_html_e('The first reason to buy it', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e('The second, with a number in it', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php esc_html_e('What comes in the box', 'agency-ecommerce'); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($ae_shop); ?>"><?php esc_html_e('See the product', 'agency-ecommerce'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
