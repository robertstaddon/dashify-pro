<?php

class Dashify_Pro_Settings {
	const LOCAL_API_URL      = 'http://host.docker.internal';
	const PRODUCTION_API_URL = 'https://account.getdashify.com';

	private static $instance = null;

	private function __construct() {}

	public static function get_instance() {
		if ( self::$instance == null ) {
			self::$instance = new Dashify_Pro_Settings();
		}
		return self::$instance;
	}

	public function init() {
		add_filter(
			'woocommerce_settings_tabs_array',
			array( $this, 'add_settings_tab' ),
			99
		);
		add_action(
			'woocommerce_settings_dashify-pro',
			array( $this, 'render_settings' )
		);
		add_action(
			'woocommerce_settings_save_dashify-pro',
			array( $this, 'save_settings' )
		);
	}

	function add_settings_tab( $settings_tabs ) {
		$settings_tabs['dashify-pro'] = __( 'Dashify Pro', 'dashify-pro' );
		return $settings_tabs;
	}

	function render_settings() {
		WC_Admin_Settings::output_fields( $this->get_settings_fields() );
	}

	function save_settings() {
		// We cache valid licenses for 4 hours to avoid making HTTP calls every
		// page load. When saving the settings, we’ll clear it every time to
		// ensure any desired license changes take effect.
		delete_transient( 'dashify_pro_license_status' );

		if (
			isset( $_POST['dashify_pro_license_key'] )
			&& ! get_option( 'dashify_pro_license_key' )
		) {
			// The license key is being set for the first time or is being set
			// after having been removed.
			$response = $this->activate( $_POST['dashify_pro_license_key'], get_home_url() );
		}

		if (
			isset( $_POST['dashify_pro_license_key'] )
			&& '' === $_POST['dashify_pro_license_key']
		) {
			// The license key is being removed from this site.
			$response = $this->deactivate( get_option( 'dashify_pro_license_key' ), get_home_url() );
		}

		if (
			isset( $_POST['dashify_pro_license_key'] )
			&& '' !== $_POST['dashify_pro_license_key']
			&& get_option( 'dashify_pro_license_key' )
		) {
			// They are replacing a current, active license key with
			// another one (or they are hitting save again) so we will
			// deactivate the current license and activate the new one (even if
			// that new one is the same one).
			$response = $this->deactivate( get_option( 'dashify_pro_license_key' ), get_home_url() );
			$result   = $this->get_response_result( $response );
			// To prevent confusion, we only show a success admin notice for the
			// activation step (if they’re switching licenses).
			if ( $result['is_error'] ) {
				add_action(
					'admin_notices',
					function () use ( $result ) {
						$this->show_notice(
							$result['message'],
							$result['is_error']
						);
					}
				);
				return;
			}

			$response = $this->activate( $_POST['dashify_pro_license_key'], get_home_url() );
		}

		$result = $this->get_response_result( $response );

		add_action(
			'admin_notices',
			function () use ( $result ) {
				$this->show_notice(
					$result['message'],
					$result['is_error']
				);
			}
		);

		if ( $result['is_error'] ) {
			return;
		}

		WC_Admin_Settings::save_fields( $this->get_settings_fields() );
	}

	private function activate( $key, $site ) {
		return wp_remote_post(
			$this->get_api_url() . '/license/activate',
			array(
				'method'  => 'PUT',
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'key'  => $key,
						'site' => $site,
					)
				),
			)
		);
	}

	private function deactivate( $key, $site ) {
		return wp_remote_post(
			$this->get_api_url() . '/license/deactivate',
			array(
				'method'  => 'PUT',
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'key'  => $key,
						'site' => $site,
					)
				),
			)
		);
	}

	private function get_api_url() {
		return home_url() === 'http://localhost:8888' ? $this::LOCAL_API_URL : $this::PRODUCTION_API_URL;
	}

	private function get_response_result( $response ) {
		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );

		if ( is_wp_error( $response ) || $response_code >= 500 ) {
			$message  = 'Something went wrong. Please try again or contact Dashify Support by emailing <a href="mailto:john@getdashify.com">john@getdashify.com</a> or submitting a <a href="https://forms.gle/pRezSbdUcZmvZdX27">help desk ticket</a>. Error message: ' . ( $response_body ? $response_body : 'No error message.' );
			$is_error = true;
		} else {
			$message  = $response_body;
			$is_error = $response_code >= 400;
		}
		return array(
			'message'  => $message,
			'is_error' => $is_error,
		);
	}

	public function show_notice( $message, $is_error ) {
		?>
		<div class="notice notice-<?php echo $is_error ? 'error' : 'success'; ?> is-dismissible">
			<p><b>Dashify</b>: <?php echo $message; ?></p>
		</div>
		<?php
	}

	private function get_settings_fields() {
		$login_url = ( home_url() === 'http://localhost:8888' ? 'http://localhost' : $this::PRODUCTION_API_URL ) . '/login';
		return array(
			array(
				'title' => 'Dashify Pro',
				'type'  => 'title',
				'desc'  => "Welcome! You can find your Dashify license keys and manage your subscription at <a href=\"$login_url\" target=\"_blank\">account.getdashify.com</a>.",
			),
			array(
				'name'        => 'License key',
				'type'        => 'text',
				'id'          => 'dashify_pro_license_key',
				'default'     => '',
				'placeholder' => '00000000-0000-0000-0000-000000000000',
				'desc'        => 'You can find your Dashify Pro license key at account.getdashify.com/login',
				'desc_tip'    => true,
				'autoload'    => false,
			),
			array(
				'type' => 'sectionend',
			),
		);
	}
}
