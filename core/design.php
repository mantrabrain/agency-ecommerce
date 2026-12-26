<?php
/**
 * Design styles.
 *
 * Classic is the look every site had before 2.2.0 and stays the default for
 * them. Modern loads one more stylesheet on top; a new site starts with it.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!function_exists('agency_ecommerce_designs')) :

    /**
     * The designs a site can choose from.
     *
     * A plugin can add one. It builds on Modern: the site gets Modern's
     * stylesheet and body class, and the plugin adds its own after them.
     *
     * @return array Design => label.
     * @since 2.2.0
     */
    function agency_ecommerce_designs()
    {
        $designs = apply_filters('agency_ecommerce_designs', array(
            'modern' => esc_html__('Modern', 'agency-ecommerce'),
            'classic' => esc_html__('Classic', 'agency-ecommerce'),
        ));

        return is_array($designs) ? $designs : array();
    }

endif;

if (!function_exists('agency_ecommerce_design')) :

    /**
     * The design in use. When the plugin that brought the saved design is
     * off, that is Modern, the design it was built on.
     *
     * @return string
     * @since 2.2.0
     */
    function agency_ecommerce_design()
    {
        $design = (string) agency_ecommerce_get_option('design_style');

        if ('' === $design || 'classic' === $design) {
            return 'classic';
        }

        return array_key_exists($design, agency_ecommerce_designs()) ? $design : 'modern';
    }

endif;

if (!function_exists('agency_ecommerce_is_modern')) :

    /**
     * Whether the Modern design, or one built on it, is on.
     *
     * @return bool
     * @since 2.2.0
     */
    function agency_ecommerce_is_modern()
    {
        return 'classic' !== agency_ecommerce_design();
    }

endif;

if (!function_exists('agency_ecommerce_is_tidy')) :

    /**
     * Whether the layout corrections of 2.2.0 apply: the header on phones, no
     * blank columns, nothing shown for widgets that have no products.
     *
     * Modern always has them. A site on Classic looks as it did before 2.2.0
     * until its owner turns them on.
     *
     * @return bool
     * @since 2.2.0
     */
    function agency_ecommerce_is_tidy()
    {
        return agency_ecommerce_is_modern() || (bool) agency_ecommerce_get_option('classic_tidy');
    }

endif;

if (!function_exists('agency_ecommerce_start_modern')) :

    /**
     * Starts a new site with Modern. A site that has used the theme before
     * keeps Classic, the look it was built with, even if it never saved an
     * option: WordPress stores a theme's widgets under 'sidebars_widgets' when
     * the site switches away from it, so that is there on the way back.
     *
     * Runs before WordPress restores those widgets at priority 10.
     *
     * @since 2.2.0
     */
    function agency_ecommerce_start_modern()
    {
        if (false !== get_theme_mod('agency_ecommerce_theme_options', false) || false !== get_theme_mod('sidebars_widgets', false)) {
            return;
        }

        // A child theme on a site that already used this theme.
        if (is_child_theme() && false !== get_option('theme_mods_' . get_template())) {
            return;
        }

        set_theme_mod('agency_ecommerce_theme_options', array('design_style' => 'modern', 'classic_tidy' => true));
    }

endif;
add_action('after_switch_theme', 'agency_ecommerce_start_modern', 1);

if (!function_exists('agency_ecommerce_start_from_preview')) :

    /**
     * The same for a site that activates the theme from the Live Preview: it
     * gets the design the preview showed.
     *
     * Decided before the switch, because WordPress takes the old widgets out
     * of the theme's settings during it. Written after the save, which would
     * otherwise put the changes of the preview in place of it.
     *
     * @param WP_Customize_Manager $wp_customize Customizer.
     * @since 2.2.1
     */
    function agency_ecommerce_start_from_preview($wp_customize)
    {
        if ($wp_customize->is_theme_active() || is_child_theme()) {
            return;
        }

        $is_new = agency_ecommerce_is_new_here();
        $start = array('design_style' => $is_new ? 'modern' : 'classic', 'classic_tidy' => $is_new);

        add_action('switch_theme', function () use ($start) {
            add_action('customize_save_after', function () use ($start) {
                $saved = get_theme_mod('agency_ecommerce_theme_options', array());
                set_theme_mod('agency_ecommerce_theme_options', array_merge($start, is_array($saved) ? $saved : array()));
            });
        });
    }

endif;
add_action('customize_register', 'agency_ecommerce_start_from_preview');

if (!function_exists('agency_ecommerce_pattern_image')) :

    /**
     * Address of a photo that comes with the theme, for its patterns.
     *
     * @param string $name File name without the ending.
     * @return string
     * @since 2.2.1
     */
    function agency_ecommerce_pattern_image($name)
    {
        return get_template_directory_uri() . '/assets/images/patterns/' . $name . '.jpg';
    }

endif;

if (!function_exists('agency_ecommerce_starter_content')) :

    /**
     * A home page and a menu for a new, empty site. WordPress offers them in
     * the Customizer, and nothing is saved until the owner publishes.
     *
     * @since 2.2.1
     */
    function agency_ecommerce_starter_content()
    {
        if (!is_customize_preview()) {
            return;
        }

        ob_start();
        foreach (array('hero', 'benefits', 'linked-photos', 'featured-product', 'photo-and-text', 'latest-posts', 'call-to-action') as $pattern) {
            include get_template_directory() . '/patterns/' . $pattern . '.php';
        }
        $home = ob_get_clean();

        add_theme_support('starter-content', array(
            'posts' => array(
                'home' => array(
                    'post_type' => 'page',
                    'post_title' => __('Home', 'agency-ecommerce'),
                    'post_content' => $home,
                    'template' => 'templates/landing-template.php',
                ),
                'about',
                'contact',
                'blog',
            ),
            'options' => array(
                'show_on_front' => 'page',
                'page_on_front' => '{{home}}',
                'page_for_posts' => '{{blog}}',
            ),
            'nav_menus' => array(
                'primary-menu' => array(
                    'name' => __('Main menu', 'agency-ecommerce'),
                    'items' => array('link_home', 'page_about', 'page_blog', 'page_contact'),
                ),
            ),
        ));
    }

endif;
add_action('after_setup_theme', 'agency_ecommerce_starter_content', 20);

if (!function_exists('agency_ecommerce_design_body_class')) :

    /**
     * @param array $classes Body classes.
     * @return array
     * @since 2.2.0
     */
    function agency_ecommerce_design_body_class($classes)
    {
        if (agency_ecommerce_is_modern()) {
            $classes[] = 'ae-modern';

            if ('modern' !== agency_ecommerce_design()) {
                $classes[] = 'ae-' . sanitize_html_class(agency_ecommerce_design());
            }
        }

        if (agency_ecommerce_is_tidy()) {
            $classes[] = 'ae-tidy';
        }

        if (is_page_template('templates/landing-template.php')) {
            $classes[] = 'ae-landing';
        }

        return $classes;
    }

endif;
add_filter('body_class', 'agency_ecommerce_design_body_class');

if (!function_exists('agency_ecommerce_design_styles')) :

    /**
     * The sections of the theme's patterns, and the Modern design.
     *
     * @since 2.2.0
     */
    function agency_ecommerce_design_styles()
    {
        $uri = get_template_directory_uri() . '/assets/css/';
        $styles = array('agency-ecommerce-sections' => 'sections');

        if (agency_ecommerce_is_modern()) {
            $styles['agency-ecommerce-modern'] = 'modern';
        }

        foreach ($styles as $handle => $file) {
            wp_enqueue_style($handle, $uri . $file . '.css', array('agency-ecommerce-main-style'), agency_ecommerce_asset_version('assets/css/' . $file . '.css'));
            wp_style_add_data($handle, 'rtl', 'replace');
        }
    }

endif;
add_action('wp_enqueue_scripts', 'agency_ecommerce_design_styles', 15);

if (!function_exists('agency_ecommerce_modern_corners')) :

    /**
     * Modern has softly rounded controls; Classic keeps square ones.
     *
     * @param string $css Design tokens for Ambikly.
     * @return string
     * @since 2.2.0
     */
    function agency_ecommerce_modern_corners($css)
    {
        if (!agency_ecommerce_is_modern()) {
            return $css;
        }

        return preg_replace('/(--ambikly-radius(?:-xs|-sm|-md|-lg)?):0px;/', '$1:4px;', $css);
    }

endif;
add_filter('agency_ecommerce_ambikly_tokens', 'agency_ecommerce_modern_corners', 5);

if (!function_exists('agency_ecommerce_pattern_setup')) :

    /**
     * WordPress 6.0 and later registers the files in /patterns by itself.
     *
     * @since 2.2.0
     */
    function agency_ecommerce_pattern_setup()
    {
        if (function_exists('register_block_pattern_category')) {
            register_block_pattern_category('agency-ecommerce', array(
                'label' => esc_html__('Agency Ecommerce', 'agency-ecommerce'),
            ));
        }
    }

endif;
add_action('init', 'agency_ecommerce_pattern_setup', 9);

if (!function_exists('agency_ecommerce_block_styles')) :

    /**
     * Looks to choose from in the Styles panel of WordPress's own blocks.
     * Their CSS is in assets/scss/sections.scss.
     *
     * @since 2.2.0
     */
    function agency_ecommerce_block_styles()
    {
        if (!function_exists('register_block_style')) {
            return;
        }

        $styles = array(
            array('core/button', 'ae-link', __('Text link', 'agency-ecommerce')),
            array('core/list', 'ae-ticks', __('Ticks', 'agency-ecommerce')),
            array('core/list', 'ae-plain', __('Lines, no bullets', 'agency-ecommerce')),
            array('core/table', 'ae-lines', __('Thin lines', 'agency-ecommerce')),
            array('core/quote', 'ae-large', __('Large', 'agency-ecommerce')),
            array('core/image', 'ae-portrait', __('Portrait', 'agency-ecommerce')),
            array('core/image', 'ae-square', __('Square', 'agency-ecommerce')),
            array('core/group', 'ae-panel', __('Soft panel', 'agency-ecommerce')),
            array('core/group', 'ae-frame', __('Thin frame', 'agency-ecommerce')),
            array('core/separator', 'ae-short', __('Short', 'agency-ecommerce')),
        );

        foreach ($styles as $style) {
            register_block_style($style[0], array(
                'name' => $style[1],
                'label' => $style[2],
            ));
        }
    }

endif;
add_action('init', 'agency_ecommerce_block_styles');

if (!function_exists('agency_ecommerce_drop_store_patterns')) :

    /**
     * Store patterns are made of Ambikly's blocks; without it they are empty.
     *
     * @since 2.2.0
     */
    function agency_ecommerce_drop_store_patterns()
    {
        if (agency_ecommerce_is_ambikly_active() || !class_exists('WP_Block_Patterns_Registry')) {
            return;
        }

        foreach (array('agency-ecommerce/ambikly-products', 'agency-ecommerce/ambikly-categories') as $pattern) {
            if (WP_Block_Patterns_Registry::get_instance()->is_registered($pattern)) {
                unregister_block_pattern($pattern);
            }
        }
    }

endif;
add_action('init', 'agency_ecommerce_drop_store_patterns', 20);

if (!function_exists('agency_ecommerce_editor_styles')) :

    /**
     * Shows pattern sections in the editor as they look on the site.
     *
     * @since 2.2.0
     */
    function agency_ecommerce_editor_styles()
    {
        add_theme_support('editor-styles');

        // A site on Classic keeps the size its videos have now.
        if (agency_ecommerce_is_tidy()) {
            add_theme_support('responsive-embeds');
        }

        add_editor_style('assets/css/sections.css');
    }

endif;
add_action('after_setup_theme', 'agency_ecommerce_editor_styles', 11);

if (!function_exists('agency_ecommerce_editor_font')) :

    /**
     * With editor styles on, WordPress leaves its default font out, and the
     * text would be in the browser's own serif.
     *
     * @param array $settings Editor settings.
     * @return array
     * @since 2.2.0
     */
    function agency_ecommerce_editor_font($settings)
    {
        $font = agency_ecommerce_is_modern() ? '"Instrument Sans", "Helvetica Neue", Arial, sans-serif' : '"Open Sans", sans-serif';
        $font = apply_filters('agency_ecommerce_editor_font_family', $font);

        if (!isset($settings['styles']) || !is_array($settings['styles'])) {
            $settings['styles'] = array();
        }

        // First, so that any other style wins over it.
        array_unshift($settings['styles'], array(
            'css' => 'body { font-family: ' . $font . '; font-size: 16px; line-height: 1.6; }',
            '__unstableType' => 'theme',
        ));

        return $settings;
    }

endif;
add_filter('block_editor_settings_all', 'agency_ecommerce_editor_font');

if (!function_exists('agency_ecommerce_modern_post_trail')) :

    /**
     * Home / Journal / Article. With dates in the permalinks the trail is
     * otherwise a year, a month and a day.
     *
     * @param array $items Trail items, as HTML.
     * @return array
     * @since 2.2.0
     */
    function agency_ecommerce_modern_post_trail($items)
    {
        $blog = (int) get_option('page_for_posts');

        if (!agency_ecommerce_is_modern() || !is_singular('post') || !$blog || count($items) < 3) {
            return $items;
        }

        return array(
            reset($items),
            sprintf('<a href="%s">%s</a>', esc_url(get_permalink($blog)), esc_html(get_the_title($blog))),
            end($items),
        );
    }

endif;
add_filter('breadcrumb_trail_items', 'agency_ecommerce_modern_post_trail');
