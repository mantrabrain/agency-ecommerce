<?php
/**
 * Helper functions.
 *
 * @package Agency_Ecommerce
 */
require_once AGENCY_ECOMMERCE_THEME_DIR . '/core/helper/font-awesome-list.php';


if (!function_exists('agency_ecommerce_get_the_excerpt')) :

	/**
	 * Returns post excerpt.
	 *
	 * @param int $length Excerpt length in words.
	 * @param WP_Post $post_object The post object.
	 * @return string Post excerpt.
	 * @since 1.0.0
	 *
	 */
	function agency_ecommerce_get_the_excerpt()
	{
		$agency_excerpt = get_the_excerpt();

		return apply_filters('agency_ecommerce_excerpt', $agency_excerpt);

	}

endif;

if (!function_exists('agency_ecommerce_fonts_url')) {
	/**
	 * Register Google fonts.
	 *
	 * @return string Google fonts URL for the theme.
	 */
	function agency_ecommerce_fonts_url()
	{
		$fonts_url = '';
		$fonts = array();
		$subsets = 'latin,latin-ext';

		/* translators: If there are characters in your language that are not supported by Open Sans, translate this to 'off'. Do not translate into your own language. */
		if ('off' !== _x('on', 'Open Sans font: on or off', 'agency-ecommerce')) {
			$fonts[] = 'Open Sans:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i';
		}

		/* translators: If there are characters in your language that are not supported by Playfair Display, translate this to 'off'. Do not translate into your own language. */
		if ('off' !== _x('on', 'Playfair Display font: on or off', 'agency-ecommerce')) {
			$fonts[] = 'Playfair Display:400,400i,700,700i,900,900i';
		}

		if (agency_ecommerce_is_modern()) {
			$fonts = array();

			/* translators: If there are characters in your language that are not supported by Instrument Sans, translate this to 'off'. Do not translate into your own language. */
			if ('off' !== _x('on', 'Instrument Sans font: on or off', 'agency-ecommerce')) {
				$fonts[] = 'Instrument Sans:400,400i,500,600,700';
			}
		}

		/**
		 * Google fonts of the design, as 'Name:weights'.
		 *
		 * @since 2.2.0
		 */
		$fonts = array_filter((array) apply_filters('agency_ecommerce_google_fonts', $fonts));

		if ($fonts) {
			$fonts_url = add_query_arg(array(
				'family' => urlencode(implode('|', $fonts)),
				'subset' => urlencode($subsets),
				'display' => 'swap',
			), '//fonts.googleapis.com/css');
		}
		return $fonts_url;
	}
}

if (!function_exists('agency_ecommerce_get_woocommerce_pages')) :

	/**
	 * Returns WooCommerce pages.
	 *
	 * @return array Pages details.
	 * @since 1.0.0
	 *
	 */
	function agency_ecommerce_get_woocommerce_pages()
	{
		// WC pages to check against.
		$check_pages = array(
			esc_html_x('Shop base', 'page setting', 'agency-ecommerce') => array(
				'option' => 'woocommerce_shop_page_id',
				'shortcode' => '',
			),
			esc_html_x('Cart', 'page setting', 'agency-ecommerce') => array(
				'option' => 'woocommerce_cart_page_id',
				'shortcode' => '[' . apply_filters('woocommerce_cart_shortcode_tag', 'woocommerce_cart') . ']',
			),
			esc_html_x('Checkout', 'page setting', 'agency-ecommerce') => array(
				'option' => 'woocommerce_checkout_page_id',
				'shortcode' => '[' . apply_filters('woocommerce_checkout_shortcode_tag', 'woocommerce_checkout') . ']',
			),
			esc_html_x('My account', 'page setting', 'agency-ecommerce') => array(
				'option' => 'woocommerce_myaccount_page_id',
				'shortcode' => '[' . apply_filters('woocommerce_my_account_shortcode_tag', 'woocommerce_my_account') . ']',
			),
		);

		$pages_output = array();
		foreach ($check_pages as $page_name => $values) {
			$page_id = get_option($values['option']);
			$page_set = $page_exists = $page_visible = false;
			$shortcode_present = $shortcode_required = false;

			// Page checks.
			if ($page_id) {
				$page_set = true;
			}
			if (get_post($page_id)) {
				$page_exists = true;
			}
			if ('publish' === get_post_status($page_id)) {
				$page_visible = true;
			}

			// Shortcode checks.
			if ($values['shortcode'] && get_post($page_id)) {
				$shortcode_required = true;
				$page = get_post($page_id);
				if (strstr($page->post_content, $values['shortcode'])) {
					$shortcode_present = true;
				}
			}

			// Wrap up our findings into an output array.
			$pages_output[] = array(
				'page_name' => $page_name,
				'page_id' => $page_id,
				'page_set' => $page_set,
				'page_exists' => $page_exists,
				'page_visible' => $page_visible,
				'shortcode' => $values['shortcode'],
				'shortcode_required' => $shortcode_required,
				'shortcode_present' => $shortcode_present,
			);
		} // End foreach().

		return $pages_output;
	}

endif;

if (!function_exists('agency_ecommerce_woocommerce_pages_status')) :

	/**
	 * Returns WooCommerce pages status.
	 *
	 * @return bool Page status.
	 * @since 1.0.0
	 *
	 */
	function agency_ecommerce_woocommerce_pages_status()
	{
		$output = true;

		$pages = agency_ecommerce_get_woocommerce_pages();
		foreach ($pages as $page) {
			if (true === $page['page_set']) {
				if (true === $page['shortcode_required'] && true !== $page['shortcode_present']) {
					$output = false;
					break;
				}
			} else {
				$output = false;
				break;
			}
		}

		return $output;
	}

endif;

if (!function_exists('agency_ecommerce_woocommerce_pages_status_message')) :

	/**
	 * Returns WooCommerce pages status message.
	 *
	 * @return string Message.
	 * @since 1.0.0
	 *
	 */
	function agency_ecommerce_woocommerce_pages_status_message()
	{
		$output = '';

		$pages = agency_ecommerce_get_woocommerce_pages();

		foreach ($pages as $page) {
			if (true === $page['page_set']) {
				if (true === $page['shortcode_required'] && true !== $page['shortcode_present']) {

					/* translators: 1: page name, 2: shortcode */

					$output .= '<li>' . sprintf(esc_html__('%1$s page does not contain %2$s shortcode.', 'agency-ecommerce'), $page['page_name'], $page['shortcode']) . '</li>';
				}
			} else {
				/* translators: 1: page name */

				$output .= '<li>' . sprintf(esc_html__('%s page is not set.', 'agency-ecommerce'), $page['page_name']) . '</li>';
			}
		}

		if (!empty($output)) {
			$output = '<ul>' . $output . '</ul>';
		}

		return $output;
	}

endif;

if (!function_exists('agency_ecommerce_branding')) {

	/**
	 * Print the logo, or the site's name, with its tagline.
	 *
	 * On the front page the site's name is the page's heading; everywhere
	 * else that is the title of what the page shows. Classic keeps the tags it
	 * had before 2.2.0, which a site's own CSS may name.
	 *
	 * @param string $type logo-only, logo-desc or title-text.
	 * @since 2.2.0
	 */
	function agency_ecommerce_branding($type = 'title-text')
	{
		static $heading_printed = false;

		$is_heading = !$heading_printed && (is_page_template('templates/home-template.php') || (is_front_page() && is_home()));
		$is_tidy = agency_ecommerce_is_tidy();
		$is_heading = $is_heading && $is_tidy;
		$name_tag = $is_tidy ? 'p' : 'h2';
		$tagline_tag = $is_tidy ? 'p' : 'h3';
		$has_logo = in_array($type, array('logo-only', 'logo-desc'), true);

		if ($is_heading) {
			$heading_printed = true;
		}

		if ($has_logo) {

			if ($is_heading) {
				echo '<h1 class="screen-reader-text">' . esc_html(get_bloginfo('name')) . '</h1>';
			}

			agency_ecommerce_the_custom_logo();

		} else {

			printf(
				'<%1$s class="site-title"><a href="%2$s" rel="home">%3$s</a></%1$s>',
				$is_heading ? 'h1' : $name_tag, // phpcs:ignore WordPress.Security.EscapeOutput -- One of three tags.
				esc_url(home_url('/')),
				esc_html(get_bloginfo('name'))
			);
		}

		$description = get_bloginfo('description', 'display');

		if ('logo-only' !== $type && ($description || is_customize_preview())) {
			echo '<' . $tagline_tag . ' class="site-description">' . $description . '</' . $tagline_tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped by the 'display' filter.
		}
	}
}

if (!function_exists('agency_ecommerce_product_searchbox')) {

	function agency_ecommerce_product_searchbox($search_options = array())
	{
		$options_default = array(
			'css' => '',
			'class' => ''
		);
		$options = wp_parse_args($search_options, $options_default);
		$form = agency_ecommerce_product_search_form_data();
		?>
	<div class="search-box<?php echo !empty($options['class']) ? ' ' . esc_attr($options['class']) : ''; ?>"
		 style="<?php echo esc_attr($options['css']) ?>">

		<?php

		if (!empty($form)) {

			$search_products_text = agency_ecommerce_get_option('search_products_text');
			$select_category_text = agency_ecommerce_get_option('select_category_text');

			$search_products_text = !empty($search_products_text) ? $search_products_text : _x('Search Products &hellip;', 'placeholder', 'agency-ecommerce');
			$select_category_text = !empty($select_category_text) ? $select_category_text : __('Select Category', 'agency-ecommerce');

			ob_start();
			?>

			<search class="product-search-wrapper">

				<form method="get" action="<?php echo esc_url($form['action']); ?>">
					<?php foreach ($form['hidden'] as $name => $value) { ?>
						<input type="hidden" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($value); ?>"/>
					<?php } ?>
					<select class="product-cat" name="<?php echo esc_attr($form['category_name']); ?>"
							aria-label="<?php echo esc_attr($select_category_text); ?>">

						<option value=""><?php echo esc_html($select_category_text); ?></option>

						<?php foreach ($form['categories'] as $value => $label) { ?>
							<option value="<?php echo esc_attr($value); ?>"<?php selected((string) $value, $form['category']); ?>><?php echo esc_html($label); ?></option>
						<?php } ?>

					</select>

					<input type="text" class="search-field products-search"
						   placeholder="<?php echo esc_attr($search_products_text); ?>"
						   aria-label="<?php echo esc_attr($search_products_text); ?>"
						   value="<?php echo esc_attr($form['search']); ?>" name="<?php echo esc_attr($form['search_name']); ?>"/>


					<button type="submit" class="search-submit"><span
							class="screen-reader-text"><?php echo esc_html_x('Search', 'submit button', 'agency-ecommerce'); ?></span><i
							class="fa fa-search" aria-hidden="true"></i></button>
				</form>


			</search> <!-- .product-search-wrapper -->
			<?php

			/**
			 * The product search form of the header.
			 *
			 * @param string $html The form.
			 * @param array $form What it was made from, see agency_ecommerce_product_search_form_data().
			 * @since 2.2.0
			 */
			echo apply_filters('agency_ecommerce_product_search_form', ob_get_clean(), $form); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped above.
		} ?>

		</div><?php
	}
}

if (!function_exists('agency_ecommerce_product_search_form_data')) {

	/**
	 * What the product search form needs, for the store plugin in use.
	 *
	 * @return array action, hidden, search_name, search, category_name, category, categories. Empty without a store.
	 * @since 2.2.0
	 */
	function agency_ecommerce_product_search_form_data()
	{
		$platform = agency_ecommerce_store_platform();
		$data = array();

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only search parameters.
		if ('woocommerce' === $platform) {

			$categories = array();

			foreach (get_categories('taxonomy=product_cat') as $category) {
				$categories[$category->slug] = $category->name . ' (' . absint($category->count) . ')';
			}

			$data = array(
				'action' => home_url('/'),
				'hidden' => array('post_type' => 'product'),
				'search_name' => 's',
				'search' => get_search_query(false),
				'category_name' => 'product_cat',
				'category' => isset($_GET['product_cat']) && is_string($_GET['product_cat']) ? sanitize_text_field(wp_unslash($_GET['product_cat'])) : '',
				'categories' => $categories,
			);

		} elseif ('ambikly' === $platform) {

			// A GET form drops its action's query string, which holds the page
			// on a site with plain permalinks.
			$action = agency_ecommerce_store_page_url('shop');
			$hidden = array();
			wp_parse_str((string) wp_parse_url($action, PHP_URL_QUERY), $hidden);

			$data = array(
				'action' => $action,
				'hidden' => array_filter($hidden, 'is_scalar'),
				'search_name' => 'ambikly_s',
				'search' => isset($_GET['ambikly_s']) && is_string($_GET['ambikly_s']) ? sanitize_text_field(wp_unslash($_GET['ambikly_s'])) : '',
				'category_name' => 'category',
				'category' => (string) (agency_ecommerce_ambikly_requested_category() ? agency_ecommerce_ambikly_requested_category() : ''),
				'categories' => agency_ecommerce_ambikly_categories(),
			);
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		return apply_filters('agency_ecommerce_product_search_form_data', $data, $platform);
	}
}


if (!function_exists('agency_ecommerce_cart')) {

	function agency_ecommerce_cart($cart_config = array())
	{

		$cart_config_default = array(
			'icon' => 'shopping-cart' # font awesome cart icon
		);
		$cart_options = wp_parse_args($cart_config, $cart_config_default);
		$platform = agency_ecommerce_store_platform();

		if ('ambikly' === $platform) {
			agency_ecommerce_ambikly_cart($cart_options);
			return;
		}

		if ('woocommerce' !== $platform || is_null(WC()->cart)) {
			return;
		}
		?>
		<div class="ae-cart-wrapper">
			<div class="ae-icon-wrap">
				<a href="<?php echo esc_url(wc_get_cart_url()); ?>"
				   aria-label="<?php esc_attr_e('View your shopping cart', 'agency-ecommerce'); ?>">
					<i class="fa <?php echo esc_attr($cart_options['icon']); ?>" aria-hidden="true"></i>
					<span
						class="cart-value ae-cart-fragment"> <?php echo wp_kses_data(WC()->cart->get_cart_contents_count()); ?></span>
				</a>
			</div>
			<div class="ae-cart-content">
				<?php the_widget('WC_Widget_Cart', ''); ?>
			</div>
		</div>

	<?php }
}

if (!function_exists('agency_ecommerce_ambikly_cart')) {

	/**
	 * Header cart for an Ambikly store.
	 *
	 * A link to the cart page. Where Ambikly's script is loaded it opens the
	 * cart drawer instead, and keeps the count up to date.
	 *
	 * @param array $cart_options The icon.
	 * @since 2.2.0
	 */
	function agency_ecommerce_ambikly_cart($cart_options)
	{
		$count = 0;

		// peek() reads the visitor's cart without starting one.
		$cart = is_callable(array('\Ambikly\Services\CartService', 'peek')) ? \Ambikly\Services\CartService::peek() : null;

		if ($cart) {
			$totals = $cart->totals();
			$count = isset($totals['total_quantity']) ? absint($totals['total_quantity']) : 0;
		}

		// A page showing one shopper's count must not be cached for the next.
		if ($count > 0 && is_callable(array('\Ambikly\Support\PageCache', 'markPrivate'))) {
			\Ambikly\Support\PageCache::markPrivate('mini-cart');
		}

		$cart_url = agency_ecommerce_store_page_url('cart');
		?>
		<div class="ae-cart-wrapper ae-ambikly-cart ambikly-mini-cart"
			 data-cart-url="<?php echo esc_url($cart_url); ?>"
			 data-checkout-url="<?php echo esc_url(agency_ecommerce_store_page_url('checkout')); ?>">
			<div class="ae-icon-wrap">
				<a href="<?php echo esc_url($cart_url); ?>" class="ambikly-mini-cart__trigger"
				   aria-label="<?php esc_attr_e('View your shopping cart', 'agency-ecommerce'); ?>">
					<i class="fa <?php echo esc_attr($cart_options['icon']); ?>" aria-hidden="true"></i>
					<span class="cart-value ambikly-mini-cart__count"
						  data-count="<?php echo absint($count); ?>"><?php echo absint($count); ?></span>
				</a>
			</div>
		</div>
		<?php
	}
}

if (!function_exists('agency_ecommerce_wishlist')) {

	function agency_ecommerce_wishlist($wishlist_config = array())
	{
		$wishlist_config_default = array(
			'icon' => 'fa-heart' # font awesome wishlist icon
		);
		$wishlist_options = wp_parse_args($wishlist_config, $wishlist_config_default);

		$wishlist_page_id = yith_wcwl_object_id(get_option('yith_wcwl_wishlist_page_id'));

		if (absint($wishlist_page_id) > 0) : ?>
			<div class="ae-wishlist-wrapper">
				<div class="ae-icon-wrap">
					<a class="wishlist-btn"
					   href="<?php echo esc_url(get_permalink($wishlist_page_id)); ?>"
					   aria-label="<?php esc_attr_e('View your wishlist', 'agency-ecommerce'); ?>"><i
							class="fa <?php echo esc_attr($wishlist_options['icon']); ?>"
							aria-hidden="true"></i><span
							class="wish-value"><?php echo absint(yith_wcwl_count_products()); ?></span></a>
				</div>
			</div>
		<?php endif; ?>
	<?php }
}

if (!function_exists('agency_ecommerce_special_menu')) {

	function agency_ecommerce_special_menu()
	{
		$special_menu_text = agency_ecommerce_get_option('special_menu_text');

		$special_menu_dropdown_enable = (bool) agency_ecommerce_get_option('special_menu_dropdown_enable');

		$special_menu_wrapper_class = 'menu special-menu-wrapper';


		if ($special_menu_dropdown_enable) {
			$special_menu_wrapper_class .= ' dropdown-enable';
		}

		?>
		<ul class="<?php echo esc_attr($special_menu_wrapper_class); ?>">
			<li class="menu-item menu-item-has-children">
				<i class="fa fa-angle-down angle-down" aria-hidden="true"></i>
				<a href="#special-menu" class="special-menu" role="button" aria-expanded="false">
					<i class="fa fa-navicon toggle" aria-hidden="true"></i><?php echo esc_html($special_menu_text); ?>
				</a>
				<?php
				$special_menu = (string) wp_nav_menu(array(
					'theme_location' => 'special-menu',
					'menu_class' => 'sub-menu special-sub-menu',
					'container' => false,
					'fallback_cb' => false,
					'echo' => false,
				));

				// Also when every item of the menu is gone, e.g. a menu of
				// WooCommerce categories on a store that moved to Ambikly.
				if ('' !== trim($special_menu)) {
					echo $special_menu; // phpcs:ignore WordPress.Security.EscapeOutput -- Menu markup.
				} else {
					agency_ecommerce_special_navigation_fallback();
				}

				?>
				<div class="responsive-special-sub-menu clearfix"></div>
			</li>
		</ul>
		<?php

	}
}
if (!function_exists('agency_ecommerce_widget_not_found_message')) {

	function agency_ecommerce_widget_not_found_message($not_found_message = '')
	{
		$not_found_message = empty($not_found_message) ? esc_html__('No widgets found. Please add widgets to this widget area.', 'agency-ecommerce') : $not_found_message;

		echo '<div class="ae-empty-content">';

		if (current_user_can('edit_theme_options')) { ?>
			<p><?php
				echo esc_html($not_found_message);
				printf(
					wp_kses(
					/* translators: 1: link to WP admin new post page. */
						__('<a href="%1$s">Get started here</a>.', 'agency-ecommerce'),
						array(
							'a' => array(
								'href' => array(),
							),
						)
					),
					esc_url(admin_url('widgets.php'))
				);
				?></p>
			<?php
		} else { ?>

			<p><?php echo esc_html($not_found_message); ?></p>

			<?php

		}
		echo '</div>';
	}
}
if (!function_exists('agency_ecommerce_number_of_social_icon')) :

	function agency_ecommerce_number_of_social_icon()
	{
		return apply_filters('agency_ecommerce_number_of_social_icon', 5);
	}

endif;
