<?php
/**
 * Agency Ecommerce functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Mantrabrain
 * @subpackage Agency Ecommerce
 * @since 1.0.0
 */

$current_theme = wp_get_theme('agency-ecommerce');

define('AGENCY_ECOMMERCE_THEME_VERSION', $current_theme->get('Version'));
define('AGENCY_ECOMMERCE_THEME_SETTINGS', 'agency-ecommerce-settings');

define('AGENCY_ECOMMERCE_THEME_DIR', trailingslashit(get_template_directory()));
define('AGENCY_ECOMMERCE_THEME_URI', trailingslashit(esc_url(get_template_directory_uri())));

if (!function_exists('agency_ecommerce_asset_version')) :

    /**
     * The theme's version and the time a file last changed, so that a browser
     * or a cache in front of the site never shows an old copy of it.
     *
     * @param string $file Path inside the theme.
     * @return string
     * @since 2.2.0
     */
    function agency_ecommerce_asset_version($file)
    {
        $path = AGENCY_ECOMMERCE_THEME_DIR . $file;

        return AGENCY_ECOMMERCE_THEME_VERSION . (is_file($path) ? '.' . filemtime($path) : '');
    }

endif;

// Theme Core file init
require_once AGENCY_ECOMMERCE_THEME_DIR . 'core/class-agency-ecommerce-core.php';

function Agency_Ecommerce()
{
	return Agency_Ecommerce_Core::get_instance();
}

Agency_Ecommerce();







