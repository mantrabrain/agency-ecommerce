<?php
/**
 * Template part: the store's products on the site's search page.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

$agency_ecommerce_grid = isset($args['grid']) ? $args['grid'] : '';
$agency_ecommerce_shop = agency_ecommerce_store_page_url('shop');

if (!$agency_ecommerce_grid) {
    return;
}
?>
<div class="ae-store-results">
    <div class="ae-store-results__head">
        <h2><?php esc_html_e('Products', 'agency-ecommerce'); ?></h2>
        <?php if ($agency_ecommerce_shop) { ?>
            <a href="<?php echo esc_url(add_query_arg('ambikly_s', rawurlencode(get_search_query(false)), $agency_ecommerce_shop)); ?>"><?php esc_html_e('Search in the shop', 'agency-ecommerce'); ?></a>
        <?php } ?>
    </div>
    <?php echo $agency_ecommerce_grid; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Ambikly's own block. ?>
</div>
<?php if (have_posts()) { ?>
    <h2 class="ae-store-results__more"><?php esc_html_e('Pages and articles', 'agency-ecommerce'); ?></h2>
<?php }
