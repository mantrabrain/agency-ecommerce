<?php
/**
 * Dynamic Options hook.
 *
 * This file contains option values from customizer
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Agency_Ecommerce
 */

if (!function_exists('agency_ecommerce_dynamic_options')) :

    function agency_ecommerce_dynamic_options()
    {

        $primary_color = agency_ecommerce_get_option('primary_color');

        $special_menu_max_height = agency_ecommerce_get_option('special_menu_max_height');

        $disable_focus_outline = (bool) agency_ecommerce_get_option('disable_focus_outline');


        ?>

        <style type="text/css">
            <?php if ('#0188cc' != $primary_color) { ?>
            /* The stylesheet reads the primary colour from these. */
            :root {
                --ae-primary: <?php echo esc_attr($primary_color); ?>;
                --ae-primary-light: <?php echo esc_attr(agency_ecommerce_sass_lighten($primary_color, 10)); ?>;
                --ae-primary-dark: <?php echo esc_attr(agency_ecommerce_sass_darken($primary_color, 10)); ?>;
                --ae-primary-darker: <?php echo esc_attr(agency_ecommerce_sass_darken($primary_color, 20)); ?>;
            }

            /* Parts that take the primary colour only once it has been changed. */
            .comment-reply-link,
            .main-slider .slider-caption .caption-wrap .button,
            #primary .page-header .page-title:after,
            .woocommerce .ae-carousel-wrap .product span.onsale,
            li.product .product-thumb-wrap:before,
            #add_payment_method .wc-proceed-to-checkout a.checkout-button,
            .woocommerce-checkout .wc-proceed-to-checkout a.checkout-button,
            .call-to-action-wrap a.button.cta-button.cta-button-primary,
            .woocommerce #payment #place_order,
            .woocommerce-page #payment #place_order,
            .woocommerce div.product .woocommerce-tabs ul.tabs li,
            .ae-homepage-wrap .agency_ecommerce_widget_call_to_action .cta-widget-default .call-to-action-button a.button {
                background: var(--ae-primary);
            }

            .single-post-meta > span::before,
            .comment-meta .comment-author a.url,
            .comment-meta .comment-metadata a,
            .comment .comment-body .comment-content a,
            .comments-area form#commentform p.logged-in-as a,
            .product .price,
            .product_meta .posted_in a,
            .product_meta .tagged_as a,
            .woocommerce-product-rating a.woocommerce-review-link,
            .woocommerce p.stars a::before,
            .woocommerce-message::before,
            .woocommerce-info::before,
            .shop_table .product-name a,
            .woocommerce-info a.showcoupon,
            .single-product .yith-wcwl-add-to-wishlist a {
                color: var(--ae-primary);
            }

            .woocommerce-message,
            .woocommerce-info {
                border-top-color: var(--ae-primary);
            }

            .woocommerce div.product .woocommerce-tabs ul.tabs li,
            .ae-homepage-wrap .agency_ecommerce_widget_call_to_action .cta-widget-default .call-to-action-button a.button {
                border-color: var(--ae-primary);
            }

            #add_payment_method .wc-proceed-to-checkout a.checkout-button,
            .woocommerce-cart .wc-proceed-to-checkout a.checkout-button,
            .woocommerce-checkout .wc-proceed-to-checkout a.checkout-button,
            .woocommerce #payment #place_order,
            .woocommerce-page #payment #place_order,
            .main-slider .slider-caption .caption-wrap .button {
                border: 1px solid var(--ae-primary);
            }

            .woocommerce div.product .woocommerce-tabs ul.tabs::before {
                border-bottom: 1px solid var(--ae-primary);
            }

            .mid-header .ae-cart-wrapper .ae-icon-wrap .cart-value,
            .special-menu-container ul.special-menu-wrapper ul.special-sub-menu li:hover,
            .woocommerce .woocommerce #review_form #respond .form-submit input.woocommerce #respond input#submit.alt {
                background-color: var(--ae-primary);
            }

            <?php }
            if( (int)$special_menu_max_height != 433 && (int)$special_menu_max_height>=0 && !empty($special_menu_max_height)) { ?>
            .special-menu-container ul.special-menu-wrapper ul.special-sub-menu {
                max-height: <?php echo (int)$special_menu_max_height == 0 ? 'unset;': (int)$special_menu_max_height.'px;'; ?>
            }

            <?php }
            if($disable_focus_outline){
                ?>
            a:focus,
            button:focus,
            input[type="text"]:focus,
            input[type="email"]:focus,
            input[type="url"]:focus,
            input[type="password"]:focus,
            input[type="search"]:focus,
            textarea:focus,
            input[type="button"]:focus,
            input[type="reset"]:focus,
            input[type="submit"]:focus,
            .slick-slider .slick-slide:focus,
            .search-box .product-search-wrapper form select:focus {
                outline: none !important;

            }

            <?php
        }
        ?>

        </style>

        <?php
    }

endif;

add_action('wp_head', 'agency_ecommerce_dynamic_options', 10);

