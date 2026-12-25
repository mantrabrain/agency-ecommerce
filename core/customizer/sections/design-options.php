<?php
// Design Section.
$wp_customize->add_section('section_design',
    array(
        'title' => esc_html__('Design Style', 'agency-ecommerce'),
        'priority' => 5,
        'panel' => 'agency_ecommerce_theme_option_panel',
    )
);

// Setting design_style.
$wp_customize->add_setting('agency_ecommerce_theme_options[design_style]',
    array(
        'default' => $default['design_style'],
        'sanitize_callback' => 'agency_ecommerce_sanitize_select',
    )
);
$wp_customize->add_control('agency_ecommerce_theme_options[design_style]',
    array(
        'label' => esc_html__('Design Style', 'agency-ecommerce'),
        'description' => esc_html__('Modern has a calmer header, larger type and more space. Classic is the design from before version 2.2.0. Your content and settings stay the same in both.', 'agency-ecommerce'),
        'section' => 'section_design',
        'type' => 'radio',
        'choices' => agency_ecommerce_designs(),
    )
);

// Setting classic_tidy.
$wp_customize->add_setting('agency_ecommerce_theme_options[classic_tidy]',
    array(
        'default' => $default['classic_tidy'],
        'sanitize_callback' => 'agency_ecommerce_sanitize_checkbox',
    )
);
$wp_customize->add_control('agency_ecommerce_theme_options[classic_tidy]',
    array(
        'label' => esc_html__('Classic: use the layout corrections', 'agency-ecommerce'),
        'description' => esc_html__('A shorter header on phones, no blank column beside an empty sidebar, and nothing shown for sliders, product widgets and social icons that have no content. Modern always has these.', 'agency-ecommerce'),
        'section' => 'section_design',
        'type' => 'checkbox',
    )
);
