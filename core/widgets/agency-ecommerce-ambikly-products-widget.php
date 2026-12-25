<?php
/**
 * Products of an Ambikly store.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!class_exists('Agency_Ecommerce_Ambikly_Products_Widget')) :

    /**
     * Shows products with Ambikly's own product card, so prices, badges and
     * the add to cart button are the ones used in the shop.
     *
     * @since 2.2.0
     */
    class Agency_Ecommerce_Ambikly_Products_Widget extends Agency_Ecommerce_Widget_Base
    {

        function __construct()
        {
            $this->register(
                'agency-ecommerce-ambikly-products',
                esc_html__('AE - Ambikly Products', 'agency-ecommerce'),
                esc_html__('Widget to display Ambikly products with advance options.', 'agency-ecommerce')
            );
        }

        /**
         * @param string $id Widget id.
         * @param string $name Widget name.
         * @param string $description What it shows.
         */
        protected function register($id, $name, $description)
        {
            parent::__construct($id, $name, array(
                'classname' => 'agency_ecommerce_ambikly_products_widget',
                'description' => $description,
            ));
        }

        function widget_fields()
        {
            return array(
                'title' => array(
                    'name' => 'title',
                    'title' => esc_html__('Title', 'agency-ecommerce'),
                    'type' => 'text',
                    'default' => esc_html__('Products', 'agency-ecommerce'),
                ),
                'ambikly_category' => array(
                    'name' => 'ambikly_category',
                    'title' => esc_html__('Product Category', 'agency-ecommerce'),
                    'type' => 'select',
                    'options' => array('' => esc_html__('All Categories', 'agency-ecommerce')) + agency_ecommerce_ambikly_categories(),
                    'default' => '',
                ),
                'product_type' => array(
                    'name' => 'product_type',
                    'title' => esc_html__('Product Type', 'agency-ecommerce'),
                    'type' => 'select',
                    'options' => array(
                        'latest' => esc_html__('Latest', 'agency-ecommerce'),
                        'featured' => esc_html__('Featured', 'agency-ecommerce'),
                        'sale' => esc_html__('On Sale', 'agency-ecommerce'),
                    ),
                    'default' => 'latest',
                ),
                'number_of_products' => array(
                    'name' => 'number_of_products',
                    'title' => esc_html__('Number of products ', 'agency-ecommerce'),
                    'type' => 'number',
                    'default' => 8,
                ),
                'disable_carousel' => array(
                    'name' => 'disable_carousel',
                    'title' => esc_html__('Disable Carousel', 'agency-ecommerce'),
                    'type' => 'checkbox',
                ),
                'background_color' => array(
                    'name' => 'background_color',
                    'title' => esc_html__('Background Color', 'agency-ecommerce'),
                    'type' => 'color',
                    'default' => '#ffffff',
                ),
            );
        }

        /**
         * The Ambikly categories to show products from.
         *
         * @param array $instance Saved settings.
         * @return array
         */
        protected function category_ids($instance)
        {
            if (!empty($instance['ambikly_category'])) {
                return array(absint($instance['ambikly_category']));
            }

            // Picked while the store ran on WooCommerce.
            if (!isset($instance['ambikly_category']) && !empty($instance['product_category'])) {
                return agency_ecommerce_ambikly_ids_for_woo_categories($instance['product_category']);
            }

            return array();
        }

        /**
         * Shows the category a WooCommerce-era widget is really using, so
         * saving the form does not silently change it to all categories.
         *
         * @param array $instance Saved settings.
         */
        public function form($instance)
        {
            if (!isset($instance['ambikly_category'])) {
                $category_ids = $this->category_ids($instance);

                if (!empty($category_ids)) {
                    $instance['ambikly_category'] = reset($category_ids);
                }
            }

            return parent::form($instance);
        }

        function widget($args, $instance)
        {
            $settings = Agency_Ecommerce_Widget_Validation::instance()->validate($instance, $this->widget_fields());
            $title = apply_filters('widget_title', $settings['title'], $settings, $this->id_base);

            $products = agency_ecommerce_ambikly_products(array(
                'number' => $settings['number_of_products'],
                'categories' => $this->category_ids($instance),
                'type' => $settings['product_type'],
            ));

            // A heading over nothing helps no shopper; the site's owner is told why.
            if (empty($products) && !current_user_can('edit_theme_options')) {
                return;
            }

            $background_color = sanitize_hex_color($settings['background_color']);
            $is_narrow = isset($args['id']) && !in_array($args['id'], array('home-page-widget-area', 'home-page-fullwidth-before-widget-area', 'home-page-fullwidth-after-widget-area'), true);

            if ($background_color) {
                $args['before_widget'] = preg_replace('/class="/', 'style="background:' . $background_color . '" class="', $args['before_widget'], 1);
            }

            echo $args['before_widget'];
            ?>

            <div class="ae-ambikly-widget-wrapper">

                <?php
                agency_ecommerce_widget_before($args);

                if ($title) {
                    echo $args['before_title'] . esc_html($title) . $args['after_title'];
                }

                if (empty($products)) {

                    echo '<p class="ae-empty-content">' . esc_html__('This widget has no products to show yet. Visitors do not see it.', 'agency-ecommerce') . '</p>';

                } else {

                    // phpcs:ignore WordPress.Security.EscapeOutput -- Ambikly's own, escaped markup.
                    echo \Ambikly\Frontend\Blocks::renderProductGrid(array(
                        'ids' => implode(',', wp_list_pluck($products, 'id')),
                        'perPage' => count($products),
                        'columns' => $is_narrow ? 1 : 4,
                        'layout' => $settings['disable_carousel'] ? 'grid' : 'carousel',
                    ));
                }

                agency_ecommerce_widget_after($args);
                ?>

            </div><!-- .ae-ambikly-widget-wrapper -->

            <?php
            echo $args['after_widget'];
        }
    }

endif;

if (!class_exists('Agency_Ecommerce_Ambikly_Legacy_Products_Widget')) :

    /**
     * Stands in for "AE - WOO Products" on a site that moved from WooCommerce
     * to Ambikly: the same widget id, so placed widgets keep their settings.
     *
     * @since 2.2.0
     */
    class Agency_Ecommerce_Ambikly_Legacy_Products_Widget extends Agency_Ecommerce_Ambikly_Products_Widget
    {
        function __construct()
        {
            $this->register(
                'agency-ecommerce-advanced-products',
                esc_html__('AE - WOO Products (now Ambikly)', 'agency-ecommerce'),
                esc_html__('Keeps product widgets made with WooCommerce working. Use AE - Ambikly Products for new ones.', 'agency-ecommerce')
            );
        }
    }

endif;
