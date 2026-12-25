<?php
/**
 * Title: Store home page
 * Slug: agency-ecommerce/page-home
 * Categories: agency-ecommerce
 * Description: A whole home page for a shop. Use it with the Landing Page template.
 * Block Types: core/post-content
 * Post Types: page
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

include __DIR__ . '/hero.php';
include __DIR__ . '/benefits.php';

if (agency_ecommerce_is_ambikly_active()) {
    include __DIR__ . '/ambikly-categories.php';
    include __DIR__ . '/ambikly-products.php';
}

include __DIR__ . '/featured-product.php';
include __DIR__ . '/customer-quotes.php';
include __DIR__ . '/latest-posts.php';
include __DIR__ . '/call-to-action.php';
