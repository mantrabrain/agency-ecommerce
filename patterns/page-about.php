<?php
/**
 * Title: About page
 * Slug: agency-ecommerce/page-about
 * Categories: agency-ecommerce
 * Description: The story, how ordering works and what customers say. Use it with the Landing Page template.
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
include __DIR__ . '/photo-and-text.php';
include __DIR__ . '/how-it-works.php';
include __DIR__ . '/customer-quotes.php';
include __DIR__ . '/call-to-action.php';
