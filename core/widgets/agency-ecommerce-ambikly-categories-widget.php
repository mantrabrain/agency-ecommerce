<?php
/**
 * Product categories of an Ambikly store.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!class_exists('Agency_Ecommerce_Ambikly_Categories_Widget')) :

    /**
     * @since 2.2.0
     */
    class Agency_Ecommerce_Ambikly_Categories_Widget extends Agency_Ecommerce_Widget_Base
    {

        function __construct()
        {
            $this->register(
                'agency-ecommerce-ambikly-categories',
                esc_html__('AE - Ambikly Categories', 'agency-ecommerce'),
                esc_html__('Widget to display categories of Ambikly.', 'agency-ecommerce')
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
                'classname' => 'agency_ecommerce_ambikly_categories_widget',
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
                    'default' => esc_html__('Product Category', 'agency-ecommerce'),
                ),
                'ambikly_parent' => array(
                    'name' => 'ambikly_parent',
                    'title' => esc_html__('Show the categories inside', 'agency-ecommerce'),
                    'type' => 'select',
                    'options' => array('' => esc_html__('Top level', 'agency-ecommerce')) + agency_ecommerce_ambikly_categories(),
                    'default' => '',
                ),
                'number_of_categories' => array(
                    'name' => 'number_of_categories',
                    'title' => esc_html__('Number of categories', 'agency-ecommerce'),
                    'type' => 'number',
                    'default' => 8,
                ),
                'show_counts' => array(
                    'name' => 'show_counts',
                    'title' => esc_html__('Show Counts', 'agency-ecommerce'),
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

        function widget($args, $instance)
        {
            if (!is_callable(array('\Ambikly\Frontend\Blocks', 'renderCategoryGrid')) || !count(agency_ecommerce_ambikly_categories())) {
                return;
            }

            $settings = Agency_Ecommerce_Widget_Validation::instance()->validate($instance, $this->widget_fields());
            $title = apply_filters('widget_title', $settings['title'], $settings, $this->id_base);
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

                // phpcs:ignore WordPress.Security.EscapeOutput -- Ambikly's own, escaped markup.
                echo \Ambikly\Frontend\Blocks::renderCategoryGrid(array(
                    'parent' => absint($settings['ambikly_parent']),
                    'count' => max(1, $settings['number_of_categories']),
                    'columns' => 4,
                    'showCount' => (bool) $settings['show_counts'],
                    'layout' => $is_narrow ? 'list' : 'grid',
                ));

                agency_ecommerce_widget_after($args);
                ?>

            </div><!-- .ae-ambikly-widget-wrapper -->

            <?php
            echo $args['after_widget'];
        }
    }

endif;

if (!class_exists('Agency_Ecommerce_Ambikly_Legacy_Categories_Widget')) :

    /**
     * Stands in for "AE - WOO Categories" on a site that moved from
     * WooCommerce to Ambikly.
     *
     * @since 2.2.0
     */
    class Agency_Ecommerce_Ambikly_Legacy_Categories_Widget extends Agency_Ecommerce_Ambikly_Categories_Widget
    {
        function __construct()
        {
            $this->register(
                'agency-ecommerce-woo-categories',
                esc_html__('AE - WOO Categories (now Ambikly)', 'agency-ecommerce'),
                esc_html__('Keeps category widgets made with WooCommerce working. Use AE - Ambikly Categories for new ones.', 'agency-ecommerce')
            );
        }
    }

endif;
