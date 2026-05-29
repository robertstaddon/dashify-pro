<?php
/**
 * Plugin Name: Dashify Pro
 * Description: Dashify Pro extends the Dashify theme to the entire WooCommerce admin and adds features like order search from the admin toolbar, the ability to hide custom fields, and more.
 * Version: 1.5.9
 * Author: Abundant Designs
 * Requires Plugins: dashify, woocommerce
 * Update URI: https://manage.abundantdesigns.com/wp-json/update-server/dashify-pro/
 * Plugin URI: https://getdashify.com/releases?tab=pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DASHIFY_PRO_PATH', plugin_dir_path( __FILE__ ) );
define( 'DASHIFY_PRO_FILE', __FILE__ );

$polyfill = WP_PLUGIN_DIR . '/dashify/polyfill.php';
if ( file_exists( $polyfill ) ) {
	include_once $polyfill;
}

class Dashify_Pro {
	const VERSION = '1.5.9';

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

		require_once DASHIFY_PRO_PATH . 'update.php';
		new Dashify_Pro_Update();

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
	 * Enqueues global files to just Dashify Pro pages.
	 */
	public function dashify_pro_additional_globals() {
		if ( ! in_array( get_current_screen()->id, array( 'edit-product' ) ) ) {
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

$dashify_pro = new Dashify_Pro();
