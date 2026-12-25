<?php
// Ambikly Section.
$wp_customize->add_section('section_ambikly',
    array(
        'title' => esc_html__('Ambikly Store', 'agency-ecommerce'),
        'priority' => 65,
        'panel' => 'agency_ecommerce_theme_option_panel',
    )
);

// Setting store_platform. A choice only while both plugins are active.
if (agency_ecommerce_is_woocommerce_active()) {

    $wp_customize->add_setting('agency_ecommerce_theme_options[store_platform]',
        array(
            'default' => $default['store_platform'],
            'sanitize_callback' => 'agency_ecommerce_sanitize_select',
        )
    );
    $wp_customize->add_control('agency_ecommerce_theme_options[store_platform]',
        array(
            'label' => esc_html__('Store used by the header and slider', 'agency-ecommerce'),
            'description' => esc_html__('WooCommerce and Ambikly are both active. This decides which one the cart, product search, account link and featured slider use.', 'agency-ecommerce'),
            'section' => 'section_ambikly',
            'type' => 'select',
            'priority' => 10,
            'choices' => array(
                'auto' => esc_html__('Automatic (WooCommerce)', 'agency-ecommerce'),
                'woocommerce' => esc_html__('WooCommerce', 'agency-ecommerce'),
                'ambikly' => esc_html__('Ambikly', 'agency-ecommerce'),
            ),
        )
    );
}

// Setting ambikly_shop_layout.
$wp_customize->add_setting('agency_ecommerce_theme_options[ambikly_shop_layout]',
    array(
        'default' => $default['ambikly_shop_layout'],
        'sanitize_callback' => 'agency_ecommerce_sanitize_select',
    )
);
$wp_customize->add_control('agency_ecommerce_theme_options[ambikly_shop_layout]',
    array(
        'label' => esc_html__('Shop Sidebar', 'agency-ecommerce'),
        'description' => esc_html__('For the shop and product pages. Ambikly shows its own product filters beside the products when there is no sidebar. The sidebar appears once the Shop Sidebar widget area has widgets.', 'agency-ecommerce'),
        'section' => 'section_ambikly',
        'type' => 'radio',
        'priority' => 20,
        'choices' => array(
            'left-sidebar' => esc_html__('Left Sidebar', 'agency-ecommerce'),
            'right-sidebar' => esc_html__('Right Sidebar', 'agency-ecommerce'),
            'no-sidebar' => esc_html__('No Sidebar', 'agency-ecommerce'),
        ),
    )
);

// Setting ambikly_match_colors.
$wp_customize->add_setting('agency_ecommerce_theme_options[ambikly_match_colors]',
    array(
        'default' => $default['ambikly_match_colors'],
        'sanitize_callback' => 'agency_ecommerce_sanitize_checkbox',
    )
);
$wp_customize->add_control('agency_ecommerce_theme_options[ambikly_match_colors]',
    array(
        'label' => esc_html__('Use the theme\'s primary color and corners', 'agency-ecommerce'),
        'description' => esc_html__('A color or corner size changed in Ambikly\'s Storefront Appearance settings is kept.', 'agency-ecommerce'),
        'section' => 'section_ambikly',
        'type' => 'checkbox',
        'priority' => 30,
    )
);
