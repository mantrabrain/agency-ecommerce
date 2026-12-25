<?php
/**
 * Agency_Ecommerce_Mid_Header_Hooks setup
 *
 * @package Agency_Ecommerce_Mid_Header_Hooks
 * @since   1.0.0
 */

/**
 * Main Agency_Ecommerce_Mid_Header_Hooks Class.
 *
 * @class Agency_Ecommerce_Mid_Header_Hooks
 */
class Agency_Ecommerce_Mid_Header_Hooks
{

    /**
     * The single instance of the class.
     *
     * @var Agency_Ecommerce_Mid_Header_Hooks
     * @since 1.0.0
     */
    protected static $_instance = null;


    /**
     * Main Agency_Ecommerce_Mid_Header_Hooks Instance.
     *
     * Ensures only one instance of Agency_Ecommerce_Mid_Header_Hooks is loaded or can be loaded.
     *
     * @return Agency_Ecommerce_Mid_Header_Hooks - Main instance.
     *@see mb_ae_addons()
     * @since 1.0.0
     * @static
     */
    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        self::$_instance->hooks();

        return self::$_instance;
    }

    public function hooks()
    {

        add_action('agency_ecommerce_before_mid_header', array($this, 'agency_ecommerce_before_mid_header_action'), 10);
        add_action('agency_ecommerce_after_mid_header', array($this, 'agency_ecommerce_after_mid_header_action'), 10);
        add_action('agency_ecommerce_mid_header', array($this, 'agency_ecommerce_mid_header_action'), 10);


    }
    public function agency_ecommerce_before_mid_header_action(){
    	$show_mid_header = (bool) agency_ecommerce_get_option('show_mid_header');
        if (!$show_mid_header) {
            return;
        }
        ?>
    <div class="mid-header">
        <div class="container">
            <?php
    }
    public function agency_ecommerce_after_mid_header_action(){
    	$show_mid_header = (bool) agency_ecommerce_get_option('show_mid_header');
        if (!$show_mid_header) {
            return;
        }
        echo '</div>'; #Container close
        echo '</div>'; # Mid Header Div Close
    }

    public function agency_ecommerce_mid_header_action()
    {
    	$show_mid_header = (bool) agency_ecommerce_get_option('show_mid_header');
        if (!$show_mid_header) {
            return;
        }
        ?>
        <div class="site-branding">
            <?php agency_ecommerce_branding(agency_ecommerce_get_option('mid_header_site_identity')); ?>
        </div><!-- .site-branding -->

        <div class="ae-search-holder">
            <?php
            $show_mid_search = (bool) agency_ecommerce_get_option('show_mid_search');
            if($show_mid_search){
                agency_ecommerce_product_searchbox();
            }
            ?>
        </div>
        <div class="ae-cart-wishlist">
            <?php

            // Cart details
            $show_cart = agency_ecommerce_get_option('show_mid_header_cart');
            $cart_icon = agency_ecommerce_get_option('mid_header_cart_icon');

            if (true == $show_cart && !empty($cart_icon) && '' !== agency_ecommerce_store_platform()) {

                $cart_config = array(
                    'icon' => $cart_icon
                );
                agency_ecommerce_cart($cart_config);
            }

              // Wishlist details
            $show_wishlist = agency_ecommerce_get_option('show_mid_header_wishlist');
            $wishlist_icon = agency_ecommerce_get_option('mid_header_wishlist_icon');

            if (true == $show_wishlist && !empty($wishlist_icon) && class_exists('YITH_WCWL')) {

                $wishlist_config = array(
                    'icon' => $wishlist_icon
                );
                agency_ecommerce_wishlist($wishlist_config);
            }
            ?>
        </div>
        <?php
    }

}

Agency_Ecommerce_Mid_Header_Hooks::instance();
