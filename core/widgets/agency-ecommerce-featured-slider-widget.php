<?php
/**
 * Custom widgets.
 *
 * @package Agency_Ecommerce
 */

if (!class_exists('Agency_Ecommerce_Featured_Slider_Widget')) :

    /**
     * Latest Products widget class.
     *
     * @since 1.0.0
     */
    class Agency_Ecommerce_Featured_Slider_Widget extends Agency_Ecommerce_Widget_Base
    {

        function __construct()
        {
            $opts = array(
                'classname' => 'agency_ecommerce_featured_slider_widget',
                'description' => esc_html__('This widget will show slider on your website and it is compatible with Slider Widget Area', 'agency-ecommerce'),
            );

            parent::__construct('agency-ecommerce-featured-slider', esc_html__('AE - Featured Slider', 'agency-ecommerce'), $opts);

        }


        function widget_fields()
        {

            $product_type_choices = array(
                'latest' => esc_html__('Latest', 'agency-ecommerce'),
                'featured' => esc_html__('Featured', 'agency-ecommerce'),
            );
            $fields = array(
                'left_product_category' => array(
                    'name' => 'left_product_category',
                    'title' => esc_html__('Product Category for Left Slider', 'agency-ecommerce'),
                    'type' => 'dropdown_categories',
                    'args' => array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => true,
                        'orderby' => 'name',
                        'multiple' => true
                    ),
                ), 'left_number_of_products' => array(
                    'name' => 'left_number_of_products',
                    'title' => esc_html__('Number of products for Left Slider', 'agency-ecommerce'),
                    'type' => 'number',
                    'default' => 6,
                ), 'right_product_category' => array(
                    'name' => 'right_product_category',
                    'title' => esc_html__('Product Category for Right Slider', 'agency-ecommerce'),
                    'type' => 'dropdown_categories',
                    'args' => array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => true,
                        'orderby' => 'name',
                        'multiple' => true
                    ),
                ), 'right_number_of_products' => array(
                    'name' => 'right_number_of_products',
                    'title' => esc_html__('Number of products for Right Slider', 'agency-ecommerce'),
                    'type' => 'number',
                    'default' => 6,
                ), 'right_number_of_rows' => array(
                    'name' => 'right_number_of_rows',
                    'title' => esc_html__('Number of rows for Right Slider', 'agency-ecommerce'),
                    'type' => 'select',
                    'default' => 'two',
                    'options' => array(
                        'one' => esc_html__('One', 'agency-ecommerce'),
                        'two' => esc_html__('Two', 'agency-ecommerce'),
                        'three' => esc_html__('Three', 'agency-ecommerce')
                    )
                ), 'shop_now_text' => array(
                    'name' => 'shop_now_text',
                    'title' => esc_html__('Shop Now Text', 'agency-ecommerce'),
                    'type' => 'text',
                    'default' => esc_html__('Shop Now', 'agency-ecommerce'),
                ),
                'flip_slider' => array(
                    'name' => 'flip_slider',
                    'title' => esc_html__('Flip right slider to left and left to right', 'agency-ecommerce'),
                    'type' => 'checkbox',
                ),
                'hide_right_slider' => array(
                    'name' => 'hide_right_slider',
                    'title' => esc_html__('Hide right slider', 'agency-ecommerce'),
                    'type' => 'checkbox',
                ),
                'disable_slider_mode' => array(
                    'name' => 'disable_slider_mode',
                    'title' => esc_html__('Disable Slider Mode', 'agency-ecommerce'),
                    'type' => 'checkbox',
                )


            );

            if ('ambikly' === agency_ecommerce_store_platform()) {

                $categories = array('' => esc_html__('All Categories', 'agency-ecommerce')) + agency_ecommerce_ambikly_categories();

                // Ambikly's categories take the place of WooCommerce's. Those
                // stay saved: update() only writes the fields listed here.
                $ambikly_fields = array(
                    'ambikly_left_category' => array(
                        'name' => 'ambikly_left_category',
                        'title' => esc_html__('Product Category for Left Slider', 'agency-ecommerce'),
                        'type' => 'select',
                        'options' => $categories,
                        'default' => '',
                    ),
                    'ambikly_right_category' => array(
                        'name' => 'ambikly_right_category',
                        'title' => esc_html__('Product Category for Right Slider', 'agency-ecommerce'),
                        'type' => 'select',
                        'options' => $categories,
                        'default' => '',
                    ),
                );

                unset($fields['left_product_category'], $fields['right_product_category']);

                $fields = $ambikly_fields + $fields;
            }

            return $fields;
        }

        /**
         * Shows the Ambikly category that stands in for a saved WooCommerce one.
         *
         * @param array $instance Saved settings.
         */
        public function form($instance)
        {
            if ('ambikly' === agency_ecommerce_store_platform()) {

                foreach (array('left', 'right') as $side) {

                    if (!isset($instance['ambikly_' . $side . '_category']) && !empty($instance[$side . '_product_category'])) {

                        $category_ids = agency_ecommerce_ambikly_ids_for_woo_categories($instance[$side . '_product_category']);
                        $instance['ambikly_' . $side . '_category'] = empty($category_ids) ? '' : reset($category_ids);
                    }
                }
            }

            return parent::form($instance);
        }

        function widget($args, $instance)
        {
            $valid_widget_instance = Agency_Ecommerce_Widget_Validation::instance()->validate($instance, $this->widget_fields());

            $title = apply_filters('widget_title', empty($valid_widget_instance['title']) ? '' : $valid_widget_instance['title'], $valid_widget_instance, $this->id_base);

            $right_number_of_rows = $valid_widget_instance['right_number_of_rows'];

            $hide_right_slider = $valid_widget_instance['hide_right_slider'];

            $flip_slider = $valid_widget_instance['flip_slider'];

            $right_rows = 2;

            switch ($right_number_of_rows) {
                case "one":
                    $right_rows = 1;
                    break;
                case "two":
                    $right_rows = 2;
                    break;
                case "three":
                    $right_rows = 3;
                    break;

            }

            $disable_slider_mode = $valid_widget_instance['disable_slider_mode'];

            $feature_slider_wrap_class = 'feature-slider-wrap';

            if ($hide_right_slider) {

                $feature_slider_wrap_class .= ' hide-right-slider';
            }

            if ($flip_slider) {

                $feature_slider_wrap_class .= ' flipped';
            }

            $left_slides = $this->get_slides($valid_widget_instance, $instance, 'left');

            $right_slides = $hide_right_slider ? array() : $this->get_slides($valid_widget_instance, $instance, 'right');

            // Without products the site's owner sees sample slides; visitors see no slider.
            if (empty($left_slides) && empty($right_slides) && agency_ecommerce_is_tidy() && !current_user_can('edit_theme_options')) {
                return;
            }

            echo $args['before_widget'];
            ?>
            <div class="<?php echo esc_attr($feature_slider_wrap_class); ?>">
                <?php agency_ecommerce_widget_before($args); ?>

                <div class="main-slider-wrap">
                    <div class="main-slider" data-disable="<?php echo $disable_slider_mode ? true : false ?>">

                        <?php $this->print_slides($left_slides, $valid_widget_instance, 2); ?>
                    </div>
                </div>
                <?php if (!(bool) $hide_right_slider) { ?>
                    <div class="slider-section-right">
                        <div class="verticle-slider row-<?php echo esc_attr($right_number_of_rows) ?>"
                             data-rows="<?php echo absint($right_rows) ?>"
                             data-disable="<?php echo $disable_slider_mode ? true : false ?>">
                            <?php $this->print_slides($right_slides, $valid_widget_instance, 3); ?>
                        </div>
                    </div>
                <?php } ?>
                <?php agency_ecommerce_widget_after($args); ?>

            </div>

            <?php
            echo $args['after_widget'];

        }

        /**
         * The slides of one side, from the store plugin in use.
         *
         * @param array $settings Validated settings.
         * @param array $instance Settings as saved.
         * @param string $side left or right.
         * @return array Each with title, url and image.
         * @since 2.2.0
         */
        public function get_slides($settings, $instance, $side)
        {
            $slides = array();
            $platform = agency_ecommerce_store_platform();

            if ('ambikly' === $platform) {

                $categories = array();
                $category_key = 'ambikly_' . $side . '_category';

                if (!empty($instance[$category_key])) {
                    $categories = array($instance[$category_key]);
                } elseif (!isset($instance[$category_key]) && !empty($instance[$side . '_product_category'])) {
                    $categories = agency_ecommerce_ambikly_ids_for_woo_categories($instance[$side . '_product_category']);
                }

                $products = agency_ecommerce_ambikly_products(array(
                    'number' => $settings[$side . '_number_of_products'],
                    'categories' => $categories,
                ));

                foreach ($products as $product) {
                    $slides[] = array(
                        'title' => $product['name'],
                        'url' => \Ambikly\Frontend\Storefront::productUrl($product),
                        'image' => (string) $product['image'],
                    );
                }

            } elseif ('woocommerce' === $platform) {

                $query = new WP_Query($this->get_query_args($settings, $side . '_product'));

                while ($query->have_posts()) {
                    $query->the_post();

                    $image = has_post_thumbnail() ? wp_get_attachment_image_src(get_post_thumbnail_id(), 'full') : false;

                    $slides[] = array(
                        'title' => get_the_title(),
                        'url' => get_permalink(),
                        'image' => $image ? $image[0] : '',
                    );
                }

                wp_reset_postdata();
            }

            return apply_filters('agency_ecommerce_featured_slider_slides', $slides, $side, $settings);
        }

        /**
         * @param array $slides Slides from get_slides().
         * @param array $settings Validated settings.
         * @param int $samples How many sample slides stand in for none.
         * @since 2.2.0
         */
        private function print_slides($slides, $settings, $samples)
        {
            foreach ($slides as $slide) {
                $this->slide($slide, $settings);
            }

            if (empty($slides) && (!agency_ecommerce_is_tidy() || current_user_can('edit_theme_options'))) {
                for ($i = 0; $i < $samples; $i++) {
                    $this->default_slider_item($settings);
                }
            }
        }

        public function get_query_args($valid_widget_instance, $type = 'left_product')
        {
            $query_args = array();

            $query_args = array(
                'post_status' => 'publish',
                'post_type' => 'product',
                'no_found_rows' => 1,
                'meta_query' => array(),
                'tax_query' => array(
                    'relation' => 'AND',
                )
            );
            switch ($type) {
                case "left_product":

                    $query_args['posts_per_page'] = $valid_widget_instance['left_number_of_products'];
                    if (0 < count($valid_widget_instance['left_product_category'])) {
                        $query_args['tax_query'][] = array(
                            'taxonomy' => 'product_cat',
                            'field' => 'term_id',
                            'terms' => $valid_widget_instance['left_product_category'],
                        );

                    }
                    break;
                case "right_product":
                    $query_args['posts_per_page'] = $valid_widget_instance['right_number_of_products'];
                    if (0 < count($valid_widget_instance['right_product_category'])) {
                        $query_args['tax_query'][] = array(
                            'taxonomy' => 'product_cat',
                            'field' => 'term_id',
                            'terms' => $valid_widget_instance['right_product_category'],
                        );

                    }
                    break;
            }


            return $query_args;
        }

        /**
         * Prints the current post of the loop as a slide.
         *
         * @param array $valid_widget_instance Validated settings.
         */
        public function slider_item($valid_widget_instance)
        {
            $image = has_post_thumbnail() ? wp_get_attachment_image_src(get_post_thumbnail_id(), 'full') : false;

            $this->slide(array(
                'title' => get_the_title(),
                'url' => get_permalink(),
                'image' => $image ? $image[0] : '',
            ), $valid_widget_instance);
        }

        public function default_slider_item($valid_widget_instance)
        {
            $this->slide(array(
                'title' => esc_html__('Slider Title', 'agency-ecommerce'),
                'url' => '#',
                'image' => '',
            ), $valid_widget_instance);
        }

        /**
         * @param array $slide title, url and image.
         * @param array $valid_widget_instance Validated settings.
         * @since 2.2.0
         */
        private function slide($slide, $valid_widget_instance)
        {
            $image_url = !empty($slide['image']) ? $slide['image'] : get_template_directory_uri() . '/assets/images/placeholder/agency-ecommerce-1400-653.jpg';

            $bg_image_style = 'background-image:url(' . esc_url($image_url) . ');background-repeat:no-repeat;background-size:cover;background-position:center;';
            ?>
            <div class="slide-item" style="<?php echo esc_attr($bg_image_style); ?>">
                <a class="ae-overlay" href="<?php echo esc_url($slide['url']); ?>" tabindex="-1" aria-hidden="true"></a>
                <div class="slider-desc">
                    <div class="slider-details">
                        <div class="slide-title">
                            <a href="<?php echo esc_url($slide['url']); ?>"><?php echo wp_kses_post($slide['title']); ?></a>
                        </div>
                    </div>
                    <?php if (!empty($valid_widget_instance['shop_now_text'])) { ?>
                        <div class="slider-buttons">
                            <a href="<?php echo esc_url($slide['url']); ?>" class="slider-button primary"
                               aria-label="<?php echo esc_attr($valid_widget_instance['shop_now_text'] . ': ' . wp_strip_all_tags($slide['title'])); ?>">
                                <?php echo esc_html($valid_widget_instance['shop_now_text']) ?></a>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php
        }

    }

endif;