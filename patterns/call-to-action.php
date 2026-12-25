<?php
/**
 * Title: Call to action
 * Slug: agency-ecommerce/call-to-action
 * Categories: agency-ecommerce, call-to-action
 * Description: A dark band with one button.
 *
 * @package Agency_Ecommerce
 * @since 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","className":"ae-section ae-cta"} -->
<div class="wp-block-group alignfull ae-section ae-cta"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e('Not sure which one to choose?', 'agency-ecommerce'); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e('Tell us what you need it for and we will suggest a few options.', 'agency-ecommerce'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact us', 'agency-ecommerce'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
