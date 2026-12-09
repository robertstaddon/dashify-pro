<?php
/**
 * Plugin Name: Dashify Pro
 * Description: A modern WooCommerce admin experience—orders, products, settings, navigation, order search, and more in one plugin.
 * Version: 2.0.15
 * Author: Abundant Designs
 * Author URI: https://www.abundantdesigns.com
 * Plugin URI: https://github.com/robertstaddon/dashify-pro
 * Requires at least: 7.2
 * Requires PHP: 7.2.24
 * Requires Plugins: woocommerce
 * Update URI: https://manage.abundantdesigns.com/wp-json/update-server/dashify-pro/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DASHIFY_PRO_PATH', plugin_dir_path( __FILE__ ) );
define( 'DASHIFY_PRO_FILE', __FILE__ );
define( 'DASHIFY_BASE_FILE', DASHIFY_PRO_FILE );
define( 'DASHIFY_PATH', DASHIFY_PRO_PATH );
define( 'DASHIFY_BASENAME', plugin_basename( DASHIFY_PRO_FILE ) );

/**
 * Free Dashify is still a separate plugin on this site. Loading both would
 * redeclare Dashify_Base. Ask the admin to remove free Dashify and bail.
 */
function dashify_pro_free_plugin_active() {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	return is_plugin_active( 'dashify/dashify.php' );
}

if ( dashify_pro_free_plugin_active() ) {
	add_action(
		'admin_notices',
		static function () {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}
			echo '<div class="notice notice-error"><p>';
			echo esc_html(
				'Dashify Pro 2.0+ includes the Dashify admin experience. Deactivate and delete the free Dashify plugin, then Dashify Pro will load normally.'
			);
			echo '</p></div>';
		}
	);
	return;
}

require_once DASHIFY_PRO_PATH . 'base.php';
new Dashify_Base();

class Dashify_Pro {
	const VERSION = '2.0.0';

	public function __construct() {
		add_action( 'init', array( $this, 'init' ) );
	}

	public function init() {
		// If not viewing the admin, or if on the frontend and cannot see the
		// admin bar, there’s no need to load Dashify.
		if ( ! is_admin() && ! is_admin_bar_showing() ) {
			return;
		}

		add_action(
			'admin_enqueue_scripts',
			array( $this, 'dashify_pro_additional_globals' )
		);
		add_action(
			'admin_enqueue_scripts',
			array( $this, 'enqueue_admin_styles' )
		);
		add_action(
			'admin_enqueue_scripts',
			array( $this, 'enqueue_acp_smart_filter_styles' ),
			20
		);
		add_action(
			'admin_enqueue_scripts',
			array( $this, 'enqueue_list_screen_options' ),
			20
		);
		add_action(
			'ac/table_scripts/editing',
			array( $this, 'enqueue_acp_inline_edit_bridge' )
		);

		require_once DASHIFY_PRO_PATH . 'modules/sortable-sku.php';

		require_once DASHIFY_PRO_PATH . 'modules/sortable-menu-order/sortable-menu-order.php';
		new Dashify_Pro_Sortable_Menu_Order();

		require_once DASHIFY_PRO_PATH . 'modules/search/search.php';
		new Dashify_Pro_Search();

		require_once DASHIFY_PRO_PATH . 'modules/product-list-restyle.php';
		require_once DASHIFY_PRO_PATH . 'modules/custom-fields/custom-fields.php';
		new Dashify_Pro_Custom_Fields();

		require_once DASHIFY_PRO_PATH . 'modules/wc-settings/wc-settings.php';
		new Dashify_Pro_WC_Settings();

		require_once DASHIFY_PRO_PATH . 'modules/flowmattic-compat/flowmattic-compat.php';
		new Dashify_Pro_Flowmattic_Compat();

		require_once DASHIFY_PRO_PATH . 'modules/clarity-compat/clarity-compat.php';
		new Dashify_Pro_Clarity_Compat();

		require_once DASHIFY_PRO_PATH . 'modules/order-timeline.php';
		new Dashify_Pro_Order_Timeline();
	}

	/**
	 * Enqueues admin-wide styles when the Dashify theme is active.
	 */
	public function enqueue_admin_styles() {
		if ( ! class_exists( 'Dashify_Base' ) || ! Dashify_Base::dashify_on() ) {
			return;
		}

		$css_path = DASHIFY_PRO_PATH . 'admin/admin.css';
		wp_enqueue_style(
			'dashify_pro_admin_styles',
			plugins_url( 'admin/admin.css', DASHIFY_PRO_FILE ),
			array(),
			file_exists( $css_path ) ? (string) filemtime( $css_path ) : self::VERSION
		);
	}

	/**
	 * Restyles Admin Columns Pro Smart Filtering and bridges filter submit for Dashify.
	 */
	public function enqueue_acp_smart_filter_styles() {
		if ( ! class_exists( 'Dashify_Base' ) || ! Dashify_Base::dashify_on() ) {
			return;
		}

		if ( ! wp_style_is( 'dashify_table_styles', 'queue' ) && ! wp_style_is( 'dashify_table_styles', 'enqueued' ) ) {
			return;
		}

		$style_deps = array( 'dashify_table_styles' );
		if ( wp_style_is( 'aca-search-table-css', 'registered' ) ) {
			$style_deps[] = 'aca-search-table-css';
		}

		$css_path = DASHIFY_PRO_PATH . 'modules/product-table/acp-smart-filters.css';
		wp_enqueue_style(
			'dashify_pro_acp_smart_filters',
			plugins_url( 'modules/product-table/acp-smart-filters.css', DASHIFY_PRO_FILE ),
			$style_deps,
			file_exists( $css_path ) ? (string) filemtime( $css_path ) : self::VERSION
		);

		$script_deps = array( 'dashify_table_script' );
		if ( wp_script_is( 'aca-search-table-js', 'registered' ) ) {
			$script_deps[] = 'aca-search-table-js';
		}

		$js_path = DASHIFY_PRO_PATH . 'modules/product-table/acp-smart-filters.js';
		$inline_edit_deps = $script_deps;
		if ( wp_script_is( 'acp-editing-table', 'registered' ) ) {
			$inline_edit_deps[] = 'acp-editing-table';
		}

		wp_enqueue_script(
			'dashify_pro_acp_smart_filters',
			plugins_url( 'modules/product-table/acp-smart-filters.js', DASHIFY_PRO_FILE ),
			$inline_edit_deps,
			file_exists( $js_path ) ? (string) filemtime( $js_path ) : self::VERSION,
			true
		);
	}

	/**
	 * Shows WordPress Screen Options (columns and pagination) on Dashify list tables.
	 */
	public function enqueue_list_screen_options() {
		if ( ! class_exists( 'Dashify_Base' ) || ! Dashify_Base::dashify_on() ) {
			return;
		}

		if ( ! wp_style_is( 'dashify_table_styles', 'queue' ) && ! wp_style_is( 'dashify_table_styles', 'enqueued' ) ) {
			return;
		}

		$css_path = DASHIFY_PRO_PATH . 'modules/list-table/screen-options.css';
		wp_enqueue_style(
			'dashify_pro_list_screen_options',
			plugins_url( 'modules/list-table/screen-options.css', DASHIFY_PRO_FILE ),
			array( 'dashify_table_styles' ),
			file_exists( $css_path ) ? (string) filemtime( $css_path ) : self::VERSION
		);

		$js_path = DASHIFY_PRO_PATH . 'modules/list-table/screen-options.js';
		wp_enqueue_script(
			'dashify_pro_list_screen_options',
			plugins_url( 'modules/list-table/screen-options.js', DASHIFY_PRO_FILE ),
			array( 'dashify_table_script' ),
			file_exists( $js_path ) ? (string) filemtime( $js_path ) : self::VERSION,
			true
		);
	}

	/**
	 * Restores Admin Columns Pro Inline Edit toggle on Dashify list tables.
	 */
	public function enqueue_acp_inline_edit_bridge() {
		if ( ! class_exists( 'Dashify_Base' ) || ! Dashify_Base::dashify_on() ) {
			return;
		}

		if ( ! wp_style_is( 'dashify_table_styles', 'queue' ) && ! wp_style_is( 'dashify_table_styles', 'enqueued' ) ) {
			return;
		}

		$style_deps = array( 'dashify_table_styles' );
		if ( wp_style_is( 'acp-editing-table-css', 'registered' ) ) {
			$style_deps[] = 'acp-editing-table-css';
		}

		$css_path = DASHIFY_PRO_PATH . 'modules/product-table/acp-inline-edit.css';
		wp_enqueue_style(
			'dashify_pro_acp_inline_edit',
			plugins_url( 'modules/product-table/acp-inline-edit.css', DASHIFY_PRO_FILE ),
			$style_deps,
			file_exists( $css_path ) ? (string) filemtime( $css_path ) : self::VERSION
		);
	}

	/**
	 * Enqueues shared Dashify assets on the product list (Pro theme pages).
	 */
	public function dashify_pro_additional_globals() {
		if ( ! in_array( get_current_screen()->id, array( 'edit-product' ), true ) ) {
			return;
		}

		Dashify_Base::dashify_enqueue_screen_options_files( Dashify_Base::dashify_on() );

		if ( ! Dashify_Base::dashify_on() ) {
			return;
		}

		wp_enqueue_script(
			'dashify_util_script',
			plugins_url( '/admin/js/util.js', DASHIFY_BASE_FILE ),
			array(),
			filemtime( plugin_dir_path( DASHIFY_BASE_FILE ) . '/admin/js/util.js' )
		);

		Dashify_Base::enqueue_dismissible();
	}
}

new Dashify_Pro();
