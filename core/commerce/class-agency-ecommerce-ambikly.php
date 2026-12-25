<?php
/**
 * Fits Ambikly's store pages into the theme.
 *
 * Works through Ambikly's public filters, body classes and design tokens. No
 * Ambikly template is copied, so its updates keep reaching the store.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!class_exists('Agency_Ecommerce_Ambikly')) :

    /**
     * Class Agency_Ecommerce_Ambikly
     *
     * @since 2.2.0
     */
    class Agency_Ecommerce_Ambikly
    {
        /**
         * @var Agency_Ecommerce_Ambikly
         */
        private static $instance = null;

        /**
         * @return Agency_Ecommerce_Ambikly
         * @since 2.2.0
         */
        public static function instance()
        {
            if (is_null(self::$instance)) {
                self::$instance = new self();
                self::$instance->hooks();
            }

            return self::$instance;
        }

        /**
         * @since 2.2.0
         */
        private function hooks()
        {
            add_action('ambikly_product_card_end', array($this, 'card_details'));
            add_filter('body_class', array($this, 'body_class'), 20);
            add_filter('breadcrumb_trail_items', array($this, 'breadcrumb_items'));
            add_filter('ambikly_needs_storefront_assets', array($this, 'needs_storefront_assets'));
            add_action('wp_enqueue_scripts', array($this, 'match_colors'), 20);
        }

        /**
         * Adds to Ambikly's product card what its list view has room for: the
         * category, a line or two of description, and the stock. The grid
         * shows the category in the Modern design and hides the rest.
         *
         * @param object $product Ambikly product.
         * @since 2.2.0
         */
        public function card_details($product)
        {
            $categories = agency_ecommerce_ambikly_categories();
            $category_id = (int) $product->category_id;

            if (isset($categories[$category_id])) {
                // Subcategories are named "— Name" in the list of choices.
                echo '<p class="ae-card-category">' . esc_html($this->category_name($categories[$category_id])) . '</p>';
            }

            $text = $product->short_description ? $product->short_description : $product->description;
            $text = wp_trim_words(wp_strip_all_tags(strip_shortcodes((string) $text)), 26);

            if ('' !== $text) {
                echo '<p class="ae-card-text">' . esc_html($text) . '</p>';
            }

            // A product with options has a stock for each of them.
            if ('variable' !== $product->sub_type && is_callable(array($product, 'isInStock'))) {
                $in_stock = $product->isInStock();

                printf(
                    '<p class="ae-card-stock %s">%s</p>',
                    $in_stock ? 'is-in-stock' : 'is-out-of-stock',
                    $in_stock ? esc_html__('In stock', 'agency-ecommerce') : esc_html__('Out of stock', 'agency-ecommerce')
                );
            }
        }

        /**
         * 'ambikly-no-breakout' is Ambikly's switch for themes whose content
         * column is already the right width. Without it the store widens itself
         * past the column and slides under the sidebar.
         *
         * @param array $classes Body classes.
         * @return array
         * @since 2.2.0
         */
        public function body_class($classes)
        {
            $classes[] = 'ambikly-no-breakout';
            $page = agency_ecommerce_ambikly_page();

            if ('' !== $page) {
                $classes[] = 'ae-ambikly-page';
                $classes[] = 'ae-ambikly-' . sanitize_html_class(str_replace('_', '-', $page));
            }

            // One breadcrumb is enough: the theme's, when it is on.
            if ('product' === $page && 'disable' !== agency_ecommerce_get_option('breadcrumb_type')) {
                $classes[] = 'ae-hide-ambikly-breadcrumb';
            }

            return $classes;
        }

        /**
         * Home / Shop / Category / Product. Ambikly shows products and
         * categories on the shop page, so the trail would stop at "Shop".
         *
         * @param array $items Trail items, as HTML.
         * @return array
         * @since 2.2.0
         */
        public function breadcrumb_items($items)
        {
            $page = agency_ecommerce_ambikly_page();

            if (('shop' !== $page && 'product' !== $page) || empty($items)) {
                return $items;
            }

            $product = agency_ecommerce_ambikly_current_product();
            $category_id = $product ? absint($product->category_id) : $this->requested_category();
            $categories = agency_ecommerce_ambikly_categories();
            $category = isset($categories[$category_id]) ? $this->category_name($categories[$category_id]) : '';

            if (!$product && '' === $category) {
                return $items;
            }

            array_pop($items);
            $items[] = sprintf('<a href="%s">%s</a>', esc_url(get_permalink()), esc_html(get_the_title()));

            if ('' !== $category) {
                $items[] = $product
                    ? sprintf('<a href="%s">%s</a>', esc_url(agency_ecommerce_ambikly_category_url($category_id)), esc_html($category))
                    : esc_html($category);
            }

            if ($product) {
                $items[] = esc_html($product->name);
            }

            return $items;
        }

        /**
         * The banner's title on a store page: the category being browsed, or
         * the product's category. Empty leaves the page's own title.
         *
         * @return string
         * @since 2.2.0
         */
        public function banner_title()
        {
            $product = agency_ecommerce_ambikly_current_product();

            if (!$product && 'shop' !== agency_ecommerce_ambikly_page()) {
                return '';
            }

            $category_id = $product ? absint($product->category_id) : $this->requested_category();
            $categories = agency_ecommerce_ambikly_categories();

            return isset($categories[$category_id]) ? $this->category_name($categories[$category_id]) : '';
        }

        /**
         * The category in the shop's address.
         *
         * @return int
         */
        private function requested_category()
        {
            return agency_ecommerce_ambikly_requested_category();
        }

        /**
         * A name without the dashes that indent it in a drop-down.
         *
         * @param string $name Category name.
         * @return string
         */
        private function category_name($name)
        {
            return preg_replace('/^(?:—\s)+/u', '', $name);
        }

        /**
         * Loads the store's assets in the head when a widget on the page draws
         * products, instead of after the widget has already been shown bare.
         *
         * @param bool $needed Ambikly's own answer.
         * @return bool
         * @since 2.2.0
         */
        public function needs_storefront_assets($needed)
        {
            if ($needed) {
                return $needed;
            }

            if ((is_404() || is_search()) && agency_ecommerce_is_modern()) {
                return true;
            }

            $home = array(
                'home-page-fullwidth-before-widget-area',
                'home-page-widget-area',
                'home-page-sidebar-widget-area',
                'home-page-fullwidth-after-widget-area',
            );
            $areas = array('top-footer-1', 'top-footer-2', 'top-footer-3', 'top-footer-4');

            if (is_page_template('templates/home-template.php')) {
                $areas = array_merge($areas, $home);
            } elseif ('no-sidebar' !== agency_ecommerce_get_current_layout()) {
                $areas[] = agency_ecommerce_current_sidebar();
            }

            $widgets = array('agency-ecommerce-ambikly-products', 'agency-ecommerce-ambikly-categories');

            if (!agency_ecommerce_is_woocommerce_active()) {
                $widgets[] = 'agency-ecommerce-advanced-products';
                $widgets[] = 'agency-ecommerce-woo-categories';
            }

            /**
             * Widgets that draw Ambikly products.
             *
             * @param array $widgets Widget id bases.
             * @since 2.2.0
             */
            $widgets = apply_filters('agency_ecommerce_ambikly_widgets', $widgets);

            $sidebars = wp_get_sidebars_widgets();

            foreach ($areas as $area) {
                foreach (isset($sidebars[$area]) ? (array) $sidebars[$area] : array() as $widget_id) {
                    if (in_array(preg_replace('/-\d+$/', '', $widget_id), $widgets, true)) {
                        return true;
                    }
                }
            }

            return $needed;
        }

        /**
         * Gives the store the theme's primary colour and square corners.
         *
         * A colour or corner the merchant has chosen in Ambikly wins. The
         * html:root selector makes these beat Ambikly's own :root values
         * whichever of the two is printed first.
         *
         * @since 2.2.0
         */
        public function match_colors()
        {
            if (!agency_ecommerce_get_option('ambikly_match_colors')) {
                return;
            }

            $saved = get_option('ambikly_settings_appearance', array());
            $saved = is_array($saved) ? $saved : array();
            $saved_color = isset($saved['accentColor']) ? strtolower((string) $saved['accentColor']) : '';
            $css = '';

            if ('' === $saved_color || '#ea580c' === $saved_color) {
                $color = sanitize_hex_color(agency_ecommerce_get_option('primary_color'));
                $color = $color ? $color : '#0188cc';

                if (4 === strlen($color)) {
                    $color = '#' . $color[1] . $color[1] . $color[2] . $color[2] . $color[3] . $color[3];
                }

                $contrast = '#ffffff';
                $text = $color;

                if (is_callable(array('\Ambikly\Support\Appearance', 'contrastColor')) && is_callable(array('\Ambikly\Support\Appearance', 'textColor'))) {
                    $contrast = \Ambikly\Support\Appearance::contrastColor($color);
                    $text = \Ambikly\Support\Appearance::textColor($color);
                }

                $css .= '--ambikly-accent:' . $color . ';';
                $css .= '--ambikly-accent-strong:' . $this->mix($color, 0, 0.18) . ';';
                $css .= '--ambikly-accent-soft:' . $this->mix($color, 255, 0.93) . ';';
                $css .= '--ambikly-accent-border:' . $this->mix($color, 255, 0.62) . ';';
                $css .= '--ambikly-accent-contrast:' . $contrast . ';';
                $css .= '--ambikly-accent-text:' . $text . ';';
            }

            if (!isset($saved['buttonRadius']) || 8 === (int) $saved['buttonRadius']) {
                foreach (array('', '-xs', '-sm', '-md', '-lg') as $size) {
                    $css .= '--ambikly-radius' . $size . ':0px;';
                }
            }

            $css = apply_filters('agency_ecommerce_ambikly_tokens', $css);

            if ('' !== $css) {
                wp_add_inline_style('agency-ecommerce-main-style', 'html:root{' . $css . '}');
            }
        }

        /**
         * Mixes a colour with black (0) or white (255).
         *
         * @param string $color Six-digit hex colour.
         * @param int $with 0 or 255.
         * @param float $amount How much of black or white, 0 to 1.
         * @return string
         */
        private function mix($color, $with, $amount)
        {
            $mixed = '#';

            foreach (str_split(substr($color, 1), 2) as $channel) {
                $mixed .= sprintf('%02x', (int) round(hexdec($channel) * (1 - $amount) + $with * $amount));
            }

            return $mixed;
        }
    }

endif;

if (agency_ecommerce_is_ambikly_active()) {
    Agency_Ecommerce_Ambikly::instance();
}
