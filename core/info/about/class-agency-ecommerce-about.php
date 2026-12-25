<?php

class Agency_Ecommerce_About
{
	static $_instance;

	public $title;

	public $config;

	public $current_tab = '';

	public $url = '';

	public $from_plugin = false;

	static function get_instance($from_plugin = false)
	{
		if (is_null(self::$_instance)) {
			self::$_instance = new self();


			self::$_instance->url = admin_url('admin.php');
			self::$_instance->url = add_query_arg(
				array('page' => 'agency-ecommerce-options'),
				self::$_instance->url
			);


			self::$_instance->from_plugin = $from_plugin;

			self::$_instance->setup();

			add_action('admin_menu', array(self::$_instance, 'add_menu'), 5);

			add_action('admin_enqueue_scripts', array(self::$_instance, 'scripts'));

			add_action('agency_ecommerce_about_menu_tabs', array(self::$_instance, 'menu_tabs'), 5);
			add_action('agency_ecommerce_about_main', array(self::$_instance, 'box_links'), 15);
			add_action('agency_ecommerce_about_main', array(self::$_instance, 'premium_features'), 16);

			add_action('agency_ecommerce_about_sidebar', array(self::$_instance, 'box_ambikly'), 5);
			add_action('agency_ecommerce_about_sidebar', array(self::$_instance, 'box_plugins'), 10);
			add_action('agency_ecommerce_about_sidebar', array(self::$_instance, 'box_community'), 25);
			add_action('agency_ecommerce_about_sidebar', array(self::$_instance, 'box_documentation'), 30);

			add_action('admin_notices', array(self::$_instance, 'admin_notice'));
			add_action('admin_init', array(self::$_instance, 'admin_init'));


			add_action('wp_ajax_agency_ecommerce_getting_started', array(self::$_instance, 'getting_started'));

			// Tabs.
			add_action('agency_ecommerce_about_tab_changelog', array(self::$_instance, 'tab_changelog'));

		}
		return self::$_instance;
	}


	public function getting_started()
	{
		check_ajax_referer('agency_ecommerce_theme_starter_site_install_nonce', 'security');

		$agency_ecommerce_all_plugins = agency_ecommerce_get_recommanded_plugins();

		$installation_details = array(
			'total_plugins' => count($agency_ecommerce_all_plugins),
			'plugin' => array(),
			'redirect' => admin_url('/themes.php?page=agency-ecommerce-options')
		);
		if (class_exists('Mantrabrain_Starter_Sites')) {
			$installation_details['redirect'] = admin_url('/themes.php?page=starter-sites&browse=all');
		} else {
			$installation_details['redirect'] = admin_url('/themes.php?page=agency-ecommerce-options');
		}

		include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

		include_once ABSPATH . 'wp-admin/includes/plugin-install.php';

		foreach ($agency_ecommerce_all_plugins as $plugin_data) {

			$slug = isset($plugin_data['slug']) ? $plugin_data['slug'] : '';

			$installation_details['plugin'][$slug] = false;

			$plugin = $slug . '/' . $slug . '.php';

			if (current_user_can('install_plugins')) {

				if (is_plugin_active_for_network($plugin) || is_plugin_active($plugin)) {
					// Plugin is activated
					$installation_details['plugin'][$slug] = 'active';
				}

				if (file_exists(WP_PLUGIN_DIR . '/' . $slug)) {

					$plugin_data = get_plugin_data(WP_PLUGIN_DIR . '/' . $plugin);

					$status['plugin'] = $plugin;

					$status['pluginName'] = $plugin_data['Name'];

					if (current_user_can('activate_plugin', $plugin) && is_plugin_inactive($plugin)) {

						$result = activate_plugin($plugin);

						if (!is_wp_error($result)) {

							$installation_details['plugin'][$slug] = 'active';

						}
					} else if (is_plugin_active($plugin)) {

						$installation_details['plugin'][$slug] = 'active';
					}

				} else {

					$api = plugins_api(
						'plugin_information',
						array(
							'slug' => sanitize_key(wp_unslash($slug)),
							'fields' => array(
								'sections' => false,
							),
						)
					);

					if (!is_wp_error($api)) {

						$status['pluginName'] = $api->name;

						$skin = new WP_Ajax_Upgrader_Skin();

						$upgrader = new Plugin_Upgrader($skin);

						$result = $upgrader->install($api->download_link);

						if (!is_wp_error($result) && !is_wp_error($skin->result) && !is_null($result)) {

							$install_status = install_plugin_install_status($api);

							if (!is_wp_error($install_status)) {

								$installation_details['plugin'][$slug] = 'installed';

								if (current_user_can('activate_plugin', $install_status['file']) && is_plugin_inactive($install_status['file'])) {

									$result = activate_plugin($install_status['file']);

									if (!is_wp_error($result)) {

										$installation_details['plugin'][$slug] = 'active';
									}
								}
							}
						}
					}


				}
			}
		}

		if (
			isset($installation_details['plugin']['mantrabrain-starter-sites'])
			&&
			'active' === $installation_details['plugin']['mantrabrain-starter-sites']

		) {
			$installation_details['redirect'] = admin_url('/themes.php?page=starter-sites&browse=all');

		}

		$is_redirect = isset($_POST['redirect']) && $_POST['redirect'] == 'no' ? false : true;
		if (!$is_redirect) {
			unset ($installation_details['redirect']);
		}
		wp_send_json($installation_details);
	}


	function add_url_args($args = array())
	{
		return add_query_arg($args, self::$_instance->url);
	}

	/**
	 * Add admin notice when active theme.
	 */
	function admin_notice()
	{
		global $pagenow;

		if (is_admin() && ('themes.php' == $pagenow) && isset($_GET['activated'])) {
			?>
			<div
				class="agency-ecommerce-notice-wrapper notice notice-info is-dismissible agency-ecommerce-plugin-install-notice-wrap">
				<div class="agency-ecommerce-notice">
					<div class="agency-ecommerce-notice-content">
						<h3><?php
							echo sprintf(esc_html__('Thanks for installing %s. To fully take advantage of the best our theme can offer, click on get started ', 'agency-ecommerce'), $this->config['name']);
							?>
						</h3>
						<?php

						$agency_ecommerce_get_recommanded_plugins = agency_ecommerce_get_recommanded_plugins();

						$plugin_name_text = '';

						if (count($agency_ecommerce_get_recommanded_plugins) > 0) {

							$plugin_name_array = wp_list_pluck($agency_ecommerce_get_recommanded_plugins, 'name');

							$plugin_name_text = count($plugin_name_array) > 0 ? join(' & ', $plugin_name_array) : '';

							$plugin_name_text .= count($plugin_name_array) > 1 ? esc_html__(' plugins', 'agency-ecommerce') : esc_html__(' plugin', 'agency-ecommerce');
						}

						if (!empty($plugin_name_text)) {
							?>

							<p><?php echo sprintf(esc_html__('Clicking on get started will install & activate %s.', 'agency-ecommerce'), $plugin_name_text); ?></p>
						<?php } ?>
						<a href="#" class="button">
							<?php echo sprintf(esc_html__('Get started with %s', 'agency-ecommerce'), $this->config['name']); ?>
						</a>
					</div>
				</div>
			</div>
			<?php
		}
	}

	function menu_tabs()
	{
		$current_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : '';
		$menus = array(
			'' => esc_html__('General', 'agency-ecommerce'),
			'changelog' => esc_html__('Changelog', 'agency-ecommerce')

		);

		echo '<ul class="tab-menu">';

		foreach ($menus as $menu_key => $title) {

			$active_class = $current_tab == $menu_key ? 'active' : '';
			echo '<li class="' . esc_attr($active_class) . '">';

			?>
			<a class="mb-about-top-link"
			   href="<?php echo esc_url($this->add_url_args(array('tab' => $menu_key))); ?>"><?php echo esc_html($title); ?></a>
			<?php

			echo '</li>';
		}
		echo '<li><a target="_blank" class="mb-about-top-link" href="https://mantrabrain.com/themes/agency-ecommerce/?ref=agencyecommercepaneltablink" style="font-weight:bold;color:#000;">' . esc_html__('Learn more about Agency Ecommerce theme &#187;', 'agency-ecommerce') . '</a>';
		echo '</li>';

		echo '</ul>';
	}

	function add_menu()
	{
		// Not when the file loads: translations are not available that early.
		$this->title = esc_html__('Agency Ecommerce Options', 'agency-ecommerce');

		add_theme_page(
			$this->title,
			$this->title,
			'manage_options',
			'agency-ecommerce-options',
			array($this, 'page')
		);
	}

	/**
	 * Register scripts
	 *
	 * @param string $id
	 */
	function scripts($id)
	{

		if ($id == 'widgets.php') {
			wp_enqueue_style('agency-ecommerce-admin-about', esc_url(get_template_directory_uri()) . '/core/info/assets/css/widgets.css', false, AGENCY_ECOMMERCE_THEME_VERSION);

		}
		if (('appearance_page_agency-ecommerce-options' != $id && 'themes.php' != $id) && $id != 'toplevel_page_agency-ecommerce-options') {

			return;
		}

		wp_enqueue_style('agency-ecommerce-admin-about', esc_url(get_template_directory_uri()) . '/core/info/assets/css/about.css', false, AGENCY_ECOMMERCE_THEME_VERSION);

		wp_register_script('agency-ecommerce-admin-about-js', esc_url(get_template_directory_uri()) . '/core/info/assets/js/about.js', array('jquery'), AGENCY_ECOMMERCE_THEME_VERSION);
		$translation = array(
			'button_text' => esc_html__('Processing...', 'agency-ecommerce'),
			'nonce' => wp_create_nonce('agency_ecommerce_theme_starter_site_install_nonce'),
			'admin_url' => admin_url(),
			'starter_site_install_action' => 'agency_ecommerce_getting_started',
			'redirect' => admin_url('/themes.php?page=agency-ecommerce-options')
		);
		wp_localize_script('agency-ecommerce-admin-about-js', 'agency_ecommerce_about_obj', $translation);

		wp_enqueue_media();
		wp_enqueue_script('agency-ecommerce-admin-about-js');
		if ('themes' != $id) {
			wp_enqueue_style('plugin-install');
			wp_enqueue_script('plugin-install');
			wp_enqueue_script('updates');
			add_thickbox();
		}
	}

	function setup()
	{
		$theme = wp_get_theme();
		if (is_child_theme()) {
			$theme = $theme->parent();
		}
		$this->config = array(
			'name' => $theme->get('Name'),
			'theme_uri' => $theme->get('ThemeURI'),
			'desc' => $theme->get('Description'),
			'author' => $theme->get('Author'),
			'author_uri' => $theme->get('AuthorURI'),
			'version' => $theme->get('Version'),
		);

		$this->current_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : ''; // phpcs:ignore
	}

	function page()
	{
		$this->setup();
		$this->page_header();
		echo '<div class="wrap">';
		$cb = apply_filters('agency_ecommerce_about_content_cb', false);
		if (!is_callable($cb)) {
			$cb = array($this, 'page_inner');
		}

		if (is_callable($cb)) {
			call_user_func_array($cb, array($this));
		}

		echo '</div>';
	}

	public function page_header()
	{
		?>
		<div class="mb-about-header">
			<div class="mb-about-row">
				<div class="mb-about-header-inner">
					<h1><?php echo esc_html__('Agency Ecommerce', 'agency-ecommerce'); ?></h1>
					<span class="mb-about-version"><?php echo esc_html($this->config['version']); ?></span>
				</div>
			</div>
		</div>
		<?php
	}

	function tab_changelog()
	{
		global $wp_filesystem;
		WP_Filesystem();
		$file = get_template_directory() . '/changelog.txt';
		$file_contents = '';
		if (file_exists($file)) {
			$file_contents = $wp_filesystem->get_contents($file);
		}

		?>

		<?php
		do_action('agency_ecommerce_about_changelog_before');
		?>
		<div class="mb-about-box theme-changelog">
			<div class="mb-about-box-top"><?php _e('Changelog', 'agency-ecommerce'); ?></div>
			<div class="mb-about-box-content">
				<pre
					style="width: 100%; max-height: 60vh; overflow: auto"><?php echo esc_textarea($file_contents); ?></pre>
			</div>
		</div>
		<?php
		do_action('agency_ecommerce_about_changelog_after');
	}

	function admin_init()
	{
		// Action for copy options.
		// admin_init also runs for logged-out admin-ajax.php and admin-post.php
		// requests, so the capability and nonce checks are what protect this.
		if (isset($_POST['copy_from']) && isset($_POST['copy_to']) && current_user_can('edit_theme_options')) {
			check_admin_referer('agency_ecommerce_copy_options', 'agency_ecommerce_copy_nonce');

			$from = sanitize_text_field(wp_unslash($_POST['copy_from']));
			$to = sanitize_text_field(wp_unslash($_POST['copy_to']));
			if ($from && $to) {
				$mods = get_option('theme_mods_' . $from);
				update_option('theme_mods_' . $to, $mods);
				$url = wp_unslash($_SERVER['REQUEST_URI']);
				$url = add_query_arg(array('copied' => 1), $url);
				wp_safe_redirect($url);
				die();
			}
		}
	}


	function box_links()
	{
		$url = admin_url('customize.php');

		$links = array(
			array(
				'label' => esc_html__('Logo & Site Identity', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'title_tagline')), $url),
				'icon' => 'dashicons dashicons-format-image'
			),
			array(
				'label' => esc_html__('Global Layouts', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'section_layout')), $url),
				'icon' => 'dashicons dashicons-admin-site'
			),
			array(
				'label' => esc_html__('Breadcrumbs', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'section_breadcrumb')), $url),
				'icon' => 'dashicons dashicons-images-alt2'
			),
			array(
				'label' => esc_html__('Global Colors', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'colors')), $url),
				'icon' => 'dashicons dashicons-edit'
			),
			array(
				'label' => esc_html__('Top Header', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'section_header')), $url),
				'icon' => 'dashicons dashicons-editor-kitchensink'
			),
			array(
				'label' => esc_html__('Mid Header', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'section_mid_header')), $url),
				'icon' => 'dashicons dashicons-editor-kitchensink'
			),
			array(
				'label' => esc_html__('Bottom Header', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'section_bottom_header')), $url),
				'icon' => 'dashicons dashicons-editor-kitchensink'
			),
			array(
				'label' => esc_html__('Footer', 'agency-ecommerce'),
				'url' => add_query_arg(array('autofocus' => array('section' => 'section_footer')), $url),
				'icon' => 'dashicons dashicons-minus'
			),
		);

		$links = apply_filters('agency_ecommerce_about_links', $links);
		?>
		<div class="mb-about-box">
			<div class="mb-about-box-top">
				<span class="dashicons dashicons-admin-links"></span>
				<?php _e('Links to Customizer Settings', 'agency-ecommerce'); ?></div>
			<div class="mb-about-box-content">
				<ul class="mb-about-list-flex">
					<?php foreach ($links as $l) {
						$icon = isset($l['icon']) ? $l['icon'] : '';
						?>
						<li class="">
							<?php if (!empty($icon)) { ?>
								<span class="<?php echo esc_attr($icon); ?>"></span>
							<?php } ?>
							<a class="mb-about-quick-setting-link" href="<?php echo esc_url($l['url']); ?>"
							   target="_blank"><?php echo esc_html($l['label']); ?></a>
						</li>
					<?php } ?>
				</ul>
			</div>
		</div>
		<?php
	}

	/**
	 * Display community info
	 */
	function box_community()
	{
		?>
		<div class="mb-about-box">
			<div class="mb-about-box-top">
				<span class="dashicons dashicons-facebook-alt"></span>
				<?php _e('Join Mantra Brain Community!', 'agency-ecommerce'); ?></div>
			<div class="mb-about-box-content">
				<p><?php _e('Join our facebook community group so that you can post question and help each other.', 'agency-ecommerce'); ?></p>
				<a target="_blank"
				   href="https://www.facebook.com/groups/mantrabraincommunity/"><?php _e('Join our facebook community group', 'agency-ecommerce'); ?>
					&#187;</a>
			</div>
		</div>
		<?php
	}

	function box_documentation()
	{
		?>
		<div class="mb-about-box">
			<div class="mb-about-box-top">
				<span class="dashicons dashicons-edit"></span>
				<?php _e('Agency Ecommerce Documentation', 'agency-ecommerce'); ?></div>
			<div class="mb-about-box-content">
				<p><?php _e('Agency Ecommerce theme documentations and tutorial.', 'agency-ecommerce'); ?></p>
				<a target="_blank"
				   href="https://docs.mantrabrain.com/agency-ecommerce/?ref=agencyecommercethemepaneldocs"><?php _e('Agency Ecommerce Documentation', 'agency-ecommerce'); ?>
					&#187;</a>
			</div>
		</div>
		<?php
	}

	/**
	 * Recommend Ambikly as the store plugin.
	 *
	 * @since 2.2.0
	 */
	function box_ambikly()
	{
		?>
		<div class="mb-about-box box-plugins box-ambikly">
			<div class="mb-about-box-top">
				<span class="dashicons dashicons-cart"></span>
				<?php esc_html_e('Recommended: Ambikly eCommerce', 'agency-ecommerce'); ?></div>

			<div class="mb-about-box-content">
				<p><?php esc_html_e('Ambikly is a free store plugin that this theme is built to work with. The header cart, product search, homepage widgets, slider and colors all follow your Ambikly store.', 'agency-ecommerce'); ?></p>
				<?php if (agency_ecommerce_is_woocommerce_active() && !agency_ecommerce_is_ambikly_active()) { ?>
					<p><?php esc_html_e('Your store runs on WooCommerce, which this theme supports as before. You do not need both plugins.', 'agency-ecommerce'); ?></p>
				<?php }

				$this->plugin_button(
					'ambikly',
					esc_html__('Ambikly eCommerce', 'agency-ecommerce'),
					esc_html__('Install Ambikly', 'agency-ecommerce'),
					esc_html__('Open Ambikly', 'agency-ecommerce'),
					admin_url('admin.php?page=ambikly')
				);
				?>
			</div>
		</div>
		<?php
	}

	/**
	 * Display recommend plugins
	 */
	function box_plugins()
	{
		if (class_exists('Mantrabrain_Starter_Sites')) {
			$view_site_txt = esc_html__('View Site Library / Install Demo', 'agency-ecommerce');
			$sites_url = add_query_arg(array('page' => 'starter-sites'), admin_url('themes.php'));
		} else {
			$view_site_txt = esc_html__('Go to Agency Ecommerce Options', 'agency-ecommerce');
			$sites_url = add_query_arg(array('page' => 'agency-ecommerce-options'), admin_url('themes.php'));
		}
		?>
		<div class="mb-about-box box-plugins">
			<div class="mb-about-box-top">
				<span class="dashicons dashicons-admin-customizer"></span>
				<?php _e('Demo Import', 'agency-ecommerce'); ?></div>

			<div class="mb-about-box-content">
				<p><?php _e('<strong>Mantra Brain Starter Sites</strong> is free WordPress plugin from which you can import ready made site within few clicks.', 'agency-ecommerce'); ?></p>
				<?php $this->plugin_button('mantrabrain-starter-sites', esc_html__('Mantra Brain Starter Sites', 'agency-ecommerce'), esc_html__('Install Importer Plugin', 'agency-ecommerce'), $view_site_txt, $sites_url); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * A button that installs, activates or opens a plugin from WordPress.org.
	 *
	 * @param string $slug Plugin slug, also the name of its main file.
	 * @param string $name Plugin name.
	 * @param string $install_text Button text before it is installed.
	 * @param string $open_text Link text once it is active.
	 * @param string $open_url Where that link leads.
	 * @since 2.2.0
	 */
	private function plugin_button($slug, $name, $install_text, $open_text, $open_url)
	{
		$file = $slug . '/' . $slug . '.php';

		echo '<div class="rcp" data-sites-url="' . esc_url($open_url) . '" data-view-site-text="' . esc_attr($open_text) . '">';

		if (is_plugin_active($file)) {

			echo '<p><a href="' . esc_url($open_url) . '" data-slug="' . esc_attr($slug) . '" class="view-site-library">' . esc_html($open_text) . '</a></p>';

		} elseif (!current_user_can('install_plugins')) {

			echo '<p>' . esc_html__('Please contact the administrator of this site for help.', 'agency-ecommerce') . '</p>';

		} else {

			if (file_exists(WP_PLUGIN_DIR . '/' . $file)) {
				$button_url = wp_nonce_url(
					add_query_arg(array('action' => 'activate', 'plugin' => rawurlencode($file)), self_admin_url('plugins.php')),
					'activate-plugin_' . $file
				);
				$button_class = 'activate-now button button-primary';
				$button_text = esc_html__('Activate Now', 'agency-ecommerce');
			} else {
				$button_url = wp_nonce_url(
					add_query_arg(array('action' => 'install-plugin', 'plugin' => $slug), self_admin_url('update.php')),
					'install-plugin_' . $slug
				);
				$button_class = 'install-now button';
				$button_text = $install_text;
			}

			$detail_url = add_query_arg(
				array(
					'tab' => 'plugin-information',
					'plugin' => $slug,
					'TB_iframe' => 'true',
					'width' => '772',
					'height' => '349',
				),
				self_admin_url('plugin-install.php')
			);

			echo '<p class="action-btn plugin-card-' . esc_attr($slug) . '"><a href="' . esc_url($button_url) . '" data-slug="' . esc_attr($slug) . '" data-plugin="' . esc_attr($file) . '" data-name="' . esc_attr($name) . '" class="' . esc_attr($button_class) . '">' . esc_html($button_text) . '</a></p>';
			echo '<a class="plugin-detail thickbox open-plugin-details-modal" href="' . esc_url($detail_url) . '">' . esc_html__('Details', 'agency-ecommerce') . '</a>';
		}

		echo '</div>';
	}

	function get_plugin_file($plugin_slug)
	{
		$installed_plugins = get_plugins();
		foreach ((array)$installed_plugins as $plugin_file => $info) {
			if (strpos($plugin_file, $plugin_slug . '/') === 0) {
				return $plugin_file;
			}
		}
		return false;
	}

	function get_first_tag($content)
	{
		$content = wp_kses(
			$content,
			array(
				'a' => array(
					'href' => array(),
					'title' => array(),
				),
				'br' => array(),
				'p' => array(),
				'em' => array(),
				'strong' => array(),
			)
		);
		$content = substr($content, 0, strpos($content, '</p>') + 4);
		return $content;
	}


	function premium_features()
	{

		$modules = array(

			array(
				'name' => esc_html__('Parallax Footer', 'agency-ecommerce'),
				'desc' => esc_html__('Parallax footer', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Advanced Color Customization', 'agency-ecommerce'),
				'desc' => esc_html__('Advance color customization options.', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Typography Options', 'agency-ecommerce'),
				'desc' => esc_html__('Typography option', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Banner Widget', 'agency-ecommerce'),
				'desc' => esc_html__('Banner Widget', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Brands Widget', 'agency-ecommerce'),
				'desc' => esc_html__('Brands Widget', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Product Block Widget', 'agency-ecommerce'),
				'desc' => esc_html__('Product Block Widget', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Footer Credit', 'agency-ecommerce'),
				'desc' => esc_html__('You can change footer credit.', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Advanced Theme Hooks', 'agency-ecommerce'),
				'desc' => esc_html__('Theme Hooks for developer', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Flexible Container & Sidebar Width', 'agency-ecommerce'),
				'desc' => esc_html__('You can change sidebar & container width', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Header Color Customization', 'agency-ecommerce'),
				'desc' => esc_html__('You can customize header color', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Home Page Widget Title Layout', 'agency-ecommerce'),
				'desc' => esc_html__('Homepage widget title layout', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Box/Full width', 'agency-ecommerce'),
				'desc' => esc_html__('Box/Full width layout options', 'agency-ecommerce'),
				'url' => '',
			),
			array(
				'name' => esc_html__('Premium Support', 'agency-ecommerce'),
				'desc' => esc_html__('Premium support', 'agency-ecommerce'),
				'url' => '',
			)

		);

		?>
		<div class="mb-about-box pro">
			<div class="mb-about-box-top"><span
					class="dashicons dashicons-admin-plugins"></span> <?php _e('Agency Ecommerce Addons (Premium)', 'agency-ecommerce'); ?>
				<?php if (!defined('AGENCY_ECOMMERCE_ADDONS_VERSION')) { // Nothing to sell to someone who has it. ?>
				<a class="mb-about-upgrade" target="_blank"
				   href="https://mantrabrain.com/themes/agency-ecommerce-addons/?ref=themepanel-upgradenow"><?php _e('Upgrade Now &rarr;', 'agency-ecommerce'); ?></a>
				<?php } ?>
			</div>
			<div class="mb-about-box-content mb-about-modules">
				<?php foreach ($modules as $m) { ?>
					<div
						class="mb-about-module-item <?php echo isset($m['sub']) && $m['sub'] ? 'mb-about-sub-module' : ''; ?>">
						<div class="mb-about-module-info">
							<div class="mb-about-module-name"><?php echo esc_html($m['name']); ?></div>
							<?php if (isset($m['desc'])) { ?>
								<div class="mb-about-module-desc"><?php echo esc_html($m['desc']); ?></div>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>
		<?php
	}

	private function page_inner()
	{
		?>
		<div id="plugin-filter" class="mb-about-row metabox-holder">
			<hr class="wp-header-end">
			<?php

			do_action('agency_ecommerce_about_start', $this);

			?>
			<div class="mb-about-menu-tabs">
				<div class="mb-about-box">
					<?php do_action('agency_ecommerce_about_menu_tabs', $this); ?>
				</div>
			</div>
			<?php
			if ($this->current_tab && has_action('agency_ecommerce_about_tab_' . $this->current_tab)) {
				do_action('agency_ecommerce_about_tab_' . $this->current_tab, $this);
			} else {
				?>
				<div class="mb-about-main">
					<?php do_action('agency_ecommerce_about_main', $this); ?>
				</div>
				<div class="mb-about-sidebar">
					<?php do_action('agency_ecommerce_about_sidebar', $this); ?>
				</div>
				<?php
			}

			do_action('agency_ecommerce_about_end', $this);

			?>
		</div>
		<?php
	}

}

Agency_Ecommerce_About::get_instance();


