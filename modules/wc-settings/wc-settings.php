<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashify_Pro_WC_Settings {
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'init' ) );
	}

	public function init() {
		if ( ! $this->is_woocommerce_settings_page() ) {
			return;
		}

		wp_enqueue_style(
			'dashify_pro_wc_settings_styles',
			plugins_url( 'wc-settings.css', __FILE__ ),
			array(),
			filemtime( plugin_dir_path( __FILE__ ) . 'wc-settings.css' )
		);
		wp_enqueue_script(
			'dashify_pro_wc_settings_script',
			plugins_url( 'wc-settings.js', __FILE__ ),
			array(),
			filemtime( plugin_dir_path( __FILE__ ) . 'wc-settings.js' )
		);

		add_action( 'admin_footer', array( $this, 'render_loading_indicator' ) );
		add_action( 'admin_footer', array( $this, 'render_store_info' ) );
		add_action( 'admin_footer', array( $this, 'render_user_info' ) );
	}

	public function render_loading_indicator() {
		echo <<<HTML
		<div class="dashify-loading-container">
			<div class="dashify-loader"></div>
		</div>
HTML;
	}

	public function render_store_info() {
		$store_name = get_bloginfo( 'name' );
		$url        = get_bloginfo( 'url' );
		$url        = str_replace( parse_url( $url, PHP_URL_SCHEME ) . '://', '', $url );

		$icon_url = get_site_icon_url();
		$img      = $icon_url ? "<img src='$icon_url' height='30' width='30'>" : '';

		echo <<<HTML
		<div id="dashify-store-info">
			$img
			<div>
				<h3>$store_name</h3>
				<div>$url</div>
			</div>
		</div>
HTML;
	}

	public function render_user_info() {
		$wp_user          = wp_get_current_user();
		$avatar_url       = get_avatar_url( $wp_user );
		$img              = $avatar_url ? "<img src='$avatar_url' height='30' width='30'>" : '';
		$email            = $wp_user->user_email;
		$edit_profile_url = get_edit_profile_url();

		$name = $wp_user->user_login;
		if ( ! empty( $wp_user->first_name ) || ! empty( $wp_user->last_name ) ) {
			$name = $wp_user->first_name . ' ' . $wp_user->last_name;
		}

		echo <<<HTML
		<div id="dashify-user-info">
			<a href="$edit_profile_url">
				$img
				<div>
					<div class="dashify-user-info-name">$name</div>
					$email
				</div>
			</a>
		</div>
HTML;
	}

	private function is_woocommerce_settings_page() {
		return isset( $_GET['page'] ) && str_starts_with( $_GET['page'], 'wc-settings' );
	}
}
