<?php

namespace Dashify_Pro\Modules;

/**
 * Provides functions for checking the status of the license key against the
 * remote license server.
 */
class License {
	const LOCAL_API_URL      = 'http://host.docker.internal';
	const PRODUCTION_API_URL = 'https://account.getdashify.com';

	const LOCAL_LOGIN_URL      = 'http://localhost/login';
	const PRODUCTION_LOGIN_URL = 'https://account.getdashify.com/login';

	/**
	 * Checks the status of the license and displays an appropriate notice if
	 * the license is either not entered yet or invalid.
	 *
	 * @return bool true if the license is valid, false otherwise.
	 */
	public static function check_license(): bool {
		if ( self::key_empty() ) {
			add_action( 'admin_notices', array( __CLASS__, 'show_license_notice' ) );
			return false;
		}
		if ( ! self::is_valid() ) {
			add_action( 'admin_notices', array( __CLASS__, 'show_invalid_license_notice' ) );
			return false;
		}
		return true;
	}

	/**
	 * Checks if there is no license key saved on the site.
	 */
	public static function key_empty(): bool {
		return ! get_option( 'dashify_pro_license_key' );
	}

	/**
	 * Displays an admin notice intended to be shown after someone has just
	 * installed and activated the Dashify Pro plugin.
	 */
	public static function show_license_notice() {
		$in_dashify_pro_settings =
			get_current_screen()->id === 'woocommerce_page_wc-settings'
			&& isset( $_GET['tab'] )
			&& 'dashify-pro' === $_GET['tab'];

		if ( $in_dashify_pro_settings ) {
			return;
		}

		$settings_url = admin_url( 'admin.php?page=wc-settings&tab=dashify-pro' );
		?>
		<div class="notice notice-info">
			<p>Thank you for purchasing Dashify Pro! To get started, enter your license key in the <a href="<?php echo $settings_url; ?>">Dashify Pro settings</a>.</p>
		</div>
		<?php
	}

	/**
	 * Checks if the license key is valid.
	 */
	public static function is_valid(): bool {
		if ( self::is_dashify_local_development() ) {
			return true;
		}

		$should_validate = self::should_validate_license();

		if ( $should_validate ) {
			return self::validate_license();
		} else {
			// We have a cached valid license.
			return true;
		}
	}

	/**
	 * Determines if we need to validate the license because valid licenses
	 * can be cached.
	 */
	private static function should_validate_license(): bool {
		$license_status = get_transient( 'dashify_pro_license_status' );

		// Always validate if no transient or license is invalid.
		if ( false === $license_status || 'invalid' === $license_status ) {
			return true;
		}

		// License is valid and cached, no need to validate.
		return false;
	}

	/**
	 * Performs remote license validation and caches a valid license response.
	 *
	 * @return bool true if license is valid, false otherwise.
	 */
	private static function validate_license(): bool {
		$key      = get_option( 'dashify_pro_license_key' );
		$site     = get_home_url();
		$response = wp_remote_get( self::get_api_url() . "/license/validate?key=$key&site=$site" );

		if ( $response instanceof WP_Error || wp_remote_retrieve_response_code( $response ) > 403 ) {
			// If there is a problem with the license server, we’ll pretend the
			// license is valid to not disrupt usage of Dashify Pro while we
			// resolve the problem.
			return true;
		}

		$is_valid = wp_remote_retrieve_response_code( $response ) < 400;
		$status   = $is_valid ? 'valid' : 'invalid';

		if ( $is_valid ) {
			set_transient( 'dashify_pro_license_status', $status, 4 * HOUR_IN_SECONDS );
		} else {
			delete_transient( 'dashify_pro_license_status' );
		}

		return $is_valid;
	}

	/**
	 * Returns the URL of the license server, either for the Dashify
	 * team’s local development environment or for a production site.
	 */
	private static function get_api_url(): string {
		return self::is_dashify_local_development() ? self::LOCAL_API_URL : self::PRODUCTION_API_URL;
	}

	/**
	 * Checks if we’re in the Dashify team’s local development environment.
	 */
	private static function is_dashify_local_development(): bool {
		return home_url() === 'http://localhost:8888';
	}

	/**
	 * Displays a notice about an invalid or expired license.
	 */
	public static function show_invalid_license_notice() {
		$login_url = home_url() === 'http://localhost:8888' ? self::LOCAL_LOGIN_URL : self::PRODUCTION_LOGIN_URL;
		?>
		<div class="notice notice-warning">
			<p>Your Dashify Pro subscription has expired. To keep using Dashify Pro, you’ll need to <a href="<?php echo $login_url; ?>">log in</a> and resume the subscription.</p>
		</div>
		<?php
	}
}
