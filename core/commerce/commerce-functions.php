<?php
/**
 * Which store plugin runs the shop, and where its pages are.
 *
 * The rest of the theme asks these functions instead of testing for a plugin,
 * so the header, the sidebars and the widgets work with either store.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!function_exists('agency_ecommerce_is_woocommerce_active')) :

    /**
     * @return bool
     * @since 2.2.0
     */
    function agency_ecommerce_is_woocommerce_active()
    {
        return class_exists('WooCommerce');
    }

endif;

if (!function_exists('agency_ecommerce_is_ambikly_active')) :

    /**
     * @return bool
     * @since 2.2.0
     */
    function agency_ecommerce_is_ambikly_active()
    {
        return defined('AMBIKLY_VERSION')
            && class_exists('\Ambikly\Frontend\Storefront')
            && class_exists('\Ambikly\Services\Settings');
    }

endif;

if (!function_exists('agency_ecommerce_store_platform')) :

    /**
     * The store plugin the header's cart, search and account links use.
     *
     * With both plugins active WooCommerce keeps the header unless the
     * Customizer says otherwise, so activating Ambikly on a running
     * WooCommerce store changes nothing for its shoppers.
     *
     * @return string 'woocommerce', 'ambikly', or '' without a store plugin.
     * @since 2.2.0
     */
    function agency_ecommerce_store_platform()
    {
        $woocommerce = agency_ecommerce_is_woocommerce_active();
        $ambikly = agency_ecommerce_is_ambikly_active();

        if ($woocommerce && $ambikly) {
            $platform = 'ambikly' === agency_ecommerce_get_option('store_platform') ? 'ambikly' : 'woocommerce';
        } elseif ($woocommerce) {
            $platform = 'woocommerce';
        } else {
            $platform = $ambikly ? 'ambikly' : '';
        }

        return apply_filters('agency_ecommerce_store_platform', $platform);
    }

endif;

if (!function_exists('agency_ecommerce_store_page_url')) :

    /**
     * Address of one of the store's pages.
     *
     * @param string $page shop, cart, checkout or account.
     * @return string Empty when the store has no such page.
     * @since 2.2.0
     */
    function agency_ecommerce_store_page_url($page)
    {
        $url = '';
        $platform = agency_ecommerce_store_platform();

        if ('woocommerce' === $platform) {
            $woocommerce_page = 'account' === $page ? 'myaccount' : $page;
            $page_id = wc_get_page_id($woocommerce_page);
            $url = $page_id > 0 ? get_permalink($page_id) : '';
        } elseif ('ambikly' === $platform) {
            $url = \Ambikly\Services\Settings::pageUrl($page);
        }

        return apply_filters('agency_ecommerce_store_page_url', (string) $url, $page, $platform);
    }

endif;

if (!function_exists('agency_ecommerce_account_url')) :

    /**
     * Where "Login / Register" leads: the store's account page, or the
     * WordPress login screen on a site without one.
     *
     * @return string
     * @since 2.2.0
     */
    function agency_ecommerce_account_url()
    {
        $url = agency_ecommerce_store_page_url('account');

        return '' !== $url ? $url : wp_login_url();
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_page')) :

    /**
     * The Ambikly page this request shows.
     *
     * @return string shop, product, cart, checkout, account, thank_you, or ''.
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_page()
    {
        if (!agency_ecommerce_is_ambikly_active() || !is_singular() || !is_callable(array('\Ambikly\Support\Storefront', 'currentStorePage'))) {
            return '';
        }

        if (agency_ecommerce_ambikly_current_product()) {
            return 'product';
        }

        return (string) \Ambikly\Support\Storefront::currentStorePage();
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_current_product')) :

    /**
     * The Ambikly product being viewed.
     *
     * @return object|null
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_current_product()
    {
        if (!agency_ecommerce_is_ambikly_active() || !is_singular() || !is_callable(array('\Ambikly\Frontend\Storefront', 'currentProduct'))) {
            return null;
        }

        return \Ambikly\Frontend\Storefront::currentProduct();
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_categories')) :

    /**
     * Ambikly's published categories.
     *
     * @return array Category id => name, indented under its parent.
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_categories()
    {
        static $categories = null;

        if (null === $categories) {
            $categories = array();

            if (agency_ecommerce_is_ambikly_active() && is_callable(array('\Ambikly\Builders\Catalog', 'categoryChoices'))) {
                $categories = \Ambikly\Builders\Catalog::categoryChoices();
            }
        }

        return $categories;
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_category_url')) :

    /**
     * The shop, filtered to one category.
     *
     * @param int $category_id Ambikly category id.
     * @return string
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_category_url($category_id)
    {
        // Ambikly 1.2.1 gave categories an address of their own.
        if (is_callable(array('\Ambikly\Frontend\Permalinks', 'categoryUrl'))) {
            return \Ambikly\Frontend\Permalinks::categoryUrl(absint($category_id));
        }

        return add_query_arg('category', absint($category_id), \Ambikly\Services\Settings::pageUrl('shop'));
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_requested_category')) :

    /**
     * The category being browsed: from ?category=, or from the page's own
     * address since Ambikly 1.2.1.
     *
     * @return int Ambikly category id, 0 for none.
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_requested_category()
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only view parameter.
        $category = isset($_GET['category']) && is_scalar($_GET['category']) ? absint($_GET['category']) : 0;

        if (!$category && is_callable(array('\Ambikly\Frontend\Permalinks', 'current'))) {
            $route = \Ambikly\Frontend\Permalinks::current();

            if (is_array($route) && isset($route['kind'], $route['id']) && 'category' === $route['kind']) {
                $category = absint($route['id']);
            }
        }

        return $category;
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_ids_for_woo_categories')) :

    /**
     * The Ambikly categories that match categories picked in a widget while
     * the store still ran on WooCommerce.
     *
     * The two plugins number their categories separately, but a migrated
     * category keeps its slug, and WooCommerce's terms stay in the database
     * after it is switched off.
     *
     * @param array $term_ids WooCommerce term ids.
     * @return array Ambikly category ids; empty when nothing matches.
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_ids_for_woo_categories($term_ids)
    {
        static $matched = array();

        $term_ids = array_values(array_filter(array_map('absint', (array) $term_ids)));

        if (empty($term_ids) || !agency_ecommerce_is_ambikly_active()) {
            return array();
        }

        $key = implode(',', $term_ids);

        if (!isset($matched[$key])) {
            global $wpdb;

            $in = implode(',', $term_ids); // Integers, from absint() above.

            // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $ids = $wpdb->get_col("SELECT DISTINCT c.id FROM {$wpdb->terms} t INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id AND tt.taxonomy = 'product_cat' INNER JOIN {$wpdb->prefix}ambikly_categories c ON CONVERT(c.slug USING utf8mb4) = CONVERT(t.slug USING utf8mb4) AND c.status = 'published' WHERE t.term_id IN ({$in})");

            $matched[$key] = array_map('absint', (array) $ids);
        }

        return $matched[$key];
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_products')) :

    /**
     * Published Ambikly products, newest first.
     *
     * @param array $args {
     *     @type int    $number     How many.
     *     @type array  $categories Ambikly category ids; empty for all.
     *     @type string $type       latest, featured or sale.
     *     @type string $search     Words to look for.
     * }
     * @return array Rows with at least id, name, slug and image.
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_products($args = array())
    {
        if (!agency_ecommerce_is_ambikly_active() || !class_exists('\Ambikly\Repositories\ProductRepository')) {
            return array();
        }

        $args = wp_parse_args($args, array('number' => 6, 'categories' => array(), 'type' => 'latest', 'search' => ''));
        $number = min(100, max(1, absint($args['number'])));
        $categories = array_filter(array_map('absint', (array) $args['categories']));

        $query = array(
            'per_page' => $number,
            'page' => 1,
            'status' => 'published',
            'orderby' => 'created_at',
            'order' => 'DESC',
        );

        if ('featured' === $args['type']) {
            $query['featured'] = 1;
        } elseif ('sale' === $args['type']) {
            $query['on_sale'] = 1;
        }

        if ('' !== trim((string) $args['search'])) {
            $query['search'] = trim((string) $args['search']);
        }

        // The store's own rule for leaving sold-out products off the shop.
        if (is_callable(array('\Ambikly\Services\StockSettings', 'filterShopQuery'))) {
            $query = \Ambikly\Services\StockSettings::filterShopQuery($query);
        }

        $repository = new \Ambikly\Repositories\ProductRepository();
        $products = array();

        foreach (empty($categories) ? array(0) : $categories as $category_id) {
            if ($category_id) {
                $query['category_id'] = $category_id;
            }

            $result = $repository->paginate($query);

            foreach (isset($result['data']) ? (array) $result['data'] : array() as $row) {
                $row = (array) $row;
                $products[(int) $row['id']] = $row;
            }
        }

        // Several categories were read one after another: put them in one order.
        if (count($categories) > 1) {
            uasort($products, 'agency_ecommerce_compare_newest');
        }

        return array_slice(array_values($products), 0, $number);
    }

endif;

if (!function_exists('agency_ecommerce_compare_newest')) :

    /**
     * Sorts product rows newest first.
     *
     * @param array $a Product row.
     * @param array $b Product row.
     * @return int
     * @since 2.2.0
     */
    function agency_ecommerce_compare_newest($a, $b)
    {
        $order = strcmp((string) $b['created_at'], (string) $a['created_at']);

        return 0 !== $order ? $order : (int) $b['id'] - (int) $a['id'];
    }

endif;

if (!function_exists('agency_ecommerce_sidebar_has_widgets')) :

    /**
     * Whether a sidebar would print anything.
     *
     * is_active_sidebar() also counts widgets whose plugin is gone, e.g.
     * WooCommerce's filters after the store has moved to Ambikly.
     *
     * @param string $sidebar_id Sidebar id.
     * @return bool
     * @since 2.2.0
     */
    function agency_ecommerce_sidebar_has_widgets($sidebar_id)
    {
        global $wp_registered_widgets;

        $has_widgets = false;

        if (is_active_sidebar($sidebar_id)) {
            $sidebars = wp_get_sidebars_widgets();

            foreach (isset($sidebars[$sidebar_id]) ? (array) $sidebars[$sidebar_id] : array() as $widget_id) {
                if (isset($wp_registered_widgets[$widget_id])) {
                    $has_widgets = true;
                    break;
                }
            }
        }

        return (bool) apply_filters('agency_ecommerce_sidebar_has_widgets', $has_widgets, $sidebar_id);
    }

endif;

if (!function_exists('agency_ecommerce_current_sidebar')) :

    /**
     * The sidebar this page shows beside its content.
     *
     * @return string Sidebar id.
     * @since 2.2.0
     */
    function agency_ecommerce_current_sidebar()
    {
        $is_shop = (agency_ecommerce_is_woocommerce_active() && is_woocommerce())
            || in_array(agency_ecommerce_ambikly_page(), array('shop', 'product'), true);

        return apply_filters('agency_ecommerce_current_sidebar', $is_shop ? 'shop-sidebar' : 'sidebar-1');
    }

endif;

if (!function_exists('agency_ecommerce_ambikly_grid')) :

    /**
     * Ambikly's own product cards, for pages of the theme that show products.
     *
     * @param array $args See agency_ecommerce_ambikly_products().
     * @return string HTML, empty when there is nothing to show.
     * @since 2.2.0
     */
    function agency_ecommerce_ambikly_grid($args)
    {
        if (!agency_ecommerce_is_ambikly_active() || !WP_Block_Type_Registry::get_instance()->is_registered('ambikly/product-grid')) {
            return '';
        }

        $ids = wp_list_pluck(agency_ecommerce_ambikly_products($args), 'id');

        if (empty($ids)) {
            return '';
        }

        return render_block(array(
            'blockName' => 'ambikly/product-grid',
            'attrs' => array(
                'ids' => implode(',', array_map('absint', $ids)),
                'columns' => 4,
                'perPage' => count($ids),
            ),
            'innerBlocks' => array(),
            'innerHTML' => '',
            'innerContent' => array(),
        ));
    }

endif;
