<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Agency_Ecommerce
 */

?>

<aside id="sidebar-primary" class="widget-area sidebar primary-sidebar" role="complementary">
	<?php

	dynamic_sidebar( agency_ecommerce_current_sidebar() );

	?>
</aside><!-- #secondary -->
