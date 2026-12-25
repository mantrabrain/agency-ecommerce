<?php
/**
 * Template part: ways back into the store from a page that is not there.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!agency_ecommerce_is_modern() || !agency_ecommerce_is_ambikly_active()) {
    return;
}

$agency_ecommerce_grid = agency_ecommerce_ambikly_grid(array('number' => 4, 'type' => 'featured'));
$agency_ecommerce_grid = $agency_ecommerce_grid ? $agency_ecommerce_grid : agency_ecommerce_ambikly_grid(array('number' => 4));
$agency_ecommerce_shop = agency_ecommerce_store_page_url('shop');
$agency_ecommerce_categories = array_slice(agency_ecommerce_ambikly_categories(), 0, 8, true);

if ($agency_ecommerce_categories) { ?>
    <ul class="ae-store-links">
        <?php foreach ($agency_ecommerce_categories as $agency_ecommerce_id => $agency_ecommerce_name) { ?>
            <li><a href="<?php echo esc_url(agency_ecommerce_ambikly_category_url($agency_ecommerce_id)); ?>"><?php echo esc_html(preg_replace('/^[\s\x{2013}\x{2014}-]+/u', '', html_entity_decode($agency_ecommerce_name, ENT_QUOTES, 'UTF-8'))); ?></a></li>
        <?php } ?>
    </ul>
<?php }

if ($agency_ecommerce_grid) { ?>
    <div class="ae-store-results">
        <div class="ae-store-results__head">
            <h2><?php esc_html_e('From the shop', 'agency-ecommerce'); ?></h2>
            <?php if ($agency_ecommerce_shop) { ?>
                <a href="<?php echo esc_url($agency_ecommerce_shop); ?>"><?php esc_html_e('View all products', 'agency-ecommerce'); ?></a>
            <?php } ?>
        </div>
        <?php echo $agency_ecommerce_grid; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Ambikly's own block. ?>
    </div>
<?php }
