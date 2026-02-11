<?php

require_once ABSPATH . 'wp-admin/includes/plugin.php';

class Dashify_Pro_Update {
	public function __construct() {
		add_filter(
			'update_plugins_account.getdashify.com',
			array( $this, 'dashify_pro_check_for_updates' ),
			10,
			3
		);
	}

	public function dashify_pro_check_for_updates( $update, $plugin_data, $plugin_file ) {
		// See https://www.php.net/manual/en/language.variables.scope.php#language.variables.scope.static
		// for how a static variable behaves. In this function, it can cache the
		// response if the function is called multiple times in a short period.
		static $response = false;

		if ( empty( $plugin_data['UpdateURI'] ) || ! empty( $update ) ) {
			return $update;
		}

		if ( $response === false ) {
			$response = wp_remote_get( $plugin_data['UpdateURI'] );
		}

		if ( empty( $response['body'] ) ) {
			return $update;
		}

		$new_plugin_info = json_decode( $response['body'], true );

		if ( ! empty( $new_plugin_info ) ) {
			return $new_plugin_info;
		} else {
			return $update;
		}
	}
}
