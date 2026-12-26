<?php
/**
 * Title: Two linked photographs
 * Slug: agency-ecommerce/linked-photos
 * Categories: agency-ecommerce, banner
 * Description: Two collections side by side, each with a link.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

$ae_shop = agency_ecommerce_store_page_url('shop') ? agency_ecommerce_store_page_url('shop') : home_url('/');
?>
<!-- wp:group {"align":"full","className":"ae-section ae-tiles"} -->
<div class="wp-block-group alignfull ae-section ae-tiles"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"<?php echo esc_url(agency_ecommerce_pattern_image('plants')); ?>","dimRatio":30,"isDark":true} -->
<div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(agency_ecommerce_pattern_image('plants')); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('First collection', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><a href="<?php echo esc_url($ae_shop); ?>"><?php esc_html_e('Shop the first collection', 'agency-ecommerce'); ?></a></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"<?php echo esc_url(agency_ecommerce_pattern_image('pottery')); ?>","dimRatio":30,"isDark":true} -->
<div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(agency_ecommerce_pattern_image('pottery')); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('Second collection', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><a href="<?php echo esc_url($ae_shop); ?>"><?php esc_html_e('Shop the second collection', 'agency-ecommerce'); ?></a></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
