<?php
/**
 * Title: Opening photo
 * Slug: agency-ecommerce/opening
 * Categories: agency-ecommerce, banner
 * Description: A wide photo with a heading and two buttons on it. Choose a photo with a quiet left side.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:cover {"url":"<?php echo esc_url(agency_ecommerce_pattern_image('lamp')); ?>","dimRatio":0,"isDark":false,"align":"full","className":"ae-opening"} -->
<div class="wp-block-cover alignfull is-light ae-opening"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(agency_ecommerce_pattern_image('lamp')); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e('Say what you sell in one line', 'agency-ecommerce'); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('Add a sentence on what makes it worth buying here.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(agency_ecommerce_store_page_url('shop') ? agency_ecommerce_store_page_url('shop') : home_url('/')); ?>"><?php esc_html_e('Shop now', 'agency-ecommerce'); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('About us', 'agency-ecommerce'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
