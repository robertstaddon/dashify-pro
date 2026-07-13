<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Restore Dashify assets stripped by Flowmattic on its admin screens.
 *
 * Flowmattic dequeues third-party plugin CSS/JS at priority 99, so we
 * re-enqueue Dashify styles afterward.
 */
class Dashify_Pro_Flowmattic_Compat {
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'restore_assets' ), 101 );
	}

	public function restore_assets() {
		$screen = get_current_screen();
		if ( ! $screen || false === strpos( $screen->id, 'flowmattic' ) ) {
			return;
		}

		if ( 'no' !== get_option( 'dashify_navigation_enabled', 'yes' ) ) {
			$navigation_css = WP_PLUGIN_DIR . '/dashify/modules/navigation/navigation.css';
			if ( file_exists( $navigation_css ) ) {
				wp_enqueue_style(
					'dashify_navigation_styles',
					plugins_url( 'modules/navigation/navigation.css', 'dashify/dashify.php' ),
					array(),
					(string) filemtime( $navigation_css )
				);
			}
		}

		if ( class_exists( 'Dashify_Base' ) && Dashify_Base::dashify_on() ) {
			$pro_css = DASHIFY_PRO_PATH . 'admin/admin.css';
			if ( file_exists( $pro_css ) ) {
				wp_enqueue_style(
					'dashify_pro_admin_styles',
					plugins_url( 'admin/admin.css', DASHIFY_PRO_FILE ),
					array(),
					(string) filemtime( $pro_css )
				);
			}
		}
	}
}
