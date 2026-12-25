<?php
/**
 * Title: Notice
 * Slug: agency-ecommerce/notice
 * Categories: agency-ecommerce, banner
 * Description: One line across the page, with a link.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$ae_shop = agency_ecommerce_store_page_url('shop') ? agency_ecommerce_store_page_url('shop') : home_url('/');
?>
<!-- wp:group {"align":"full","className":"ae-section ae-notice"} -->
<div class="wp-block-group alignfull ae-section ae-notice"><!-- wp:paragraph -->
<p><?php esc_html_e('Say what is new: a sale, holiday opening times, free delivery.', 'agency-ecommerce'); ?> <a href="<?php echo esc_url($ae_shop); ?>"><?php esc_html_e('Shop now', 'agency-ecommerce'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
