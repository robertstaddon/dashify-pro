<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashify_Pro_Custom_Fields {
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_files' ) );
		add_action( 'admin_footer', array( $this, 'render_hidden_configuration_window' ) );
		add_action( 'wp_ajax_dashify_save_custom_fields_configuration', array( $this, 'save_custom_fields_configuration' ) );
	}

	public function enqueue_files() {
		if ( ! current_user_can( 'edit_shop_orders' ) ) {
			return;
		}

		$page = Dashify_Base::dashify_current_page( get_current_screen()->id );
		if ( $page !== 'order_summary' && $page !== 'subscription_edit' ) {
			return;
		}

		wp_enqueue_style(
			'dashify_custom_fields_styles',
			plugins_url( 'custom-fields.css', __FILE__ ),
			array(),
			filemtime( plugin_dir_path( __FILE__ ) . 'custom-fields.css' )
		);

		wp_enqueue_script(
			'dashify_custom_fields_script',
			plugins_url( 'custom-fields.js', __FILE__ ),
			array(),
			filemtime( plugin_dir_path( __FILE__ ) . 'custom-fields.js' )
		);

		$nonce         = wp_create_nonce( 'dashify_custom_fields_configuration_nonce' );
		$hidden_fields = json_encode( array_values( get_option( 'dashify_pro_hidden_custom_fields', array() ) ) );
		wp_add_inline_script(
			'dashify_custom_fields_script',
			"const dashifyProCustomFieldsData = {
				nonce: '$nonce',
				hiddenFields: $hidden_fields,
			}",
			'before'
		);
	}

	public function render_hidden_configuration_window() {
		$page = Dashify_Base::dashify_current_page( get_current_screen()->id );
		if ( $page !== 'order_summary' && $page !== 'subscription_edit' ) {
			return;
		}

		if ( ! isset( $_GET['id'] ) && ! isset( $_GET['post'] ) ) {
			return;
		}

		$order_id       = $_GET['id'] ?? $_GET['post'];
		$meta           = $this->get_formatted_order_meta_data( wc_get_order( $order_id ) );
		$meta_list_html = $this->get_meta_list_html( $meta );

		echo <<<HTML
			<div class="dashify-custom-fields-configuration-overlay hidden">
				<div class="dashify-custom-fields-configuration-modal">
					<div class="header">
						<h2>Configure custom fields</h2>
						<button aria-label="Close">
							<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M19 5L4.99998 19M5.00001 5L19 19" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</button>
					</div>
					<div class="body">
						<p>
							You can choose to show or hide certain custom fields in the order view. Only custom fields from this order are listed here, but the visibility settings will apply across all orders.
						</p>
						$meta_list_html
						<div class="buttons">
							<button id="dashify-cancel-configure-custom-fields" class="button">Cancel</button>
							<button id="dashify-save-custom-fields-configuration" class="button button-primary">Save</button>
						</div>
					</div>
				</div>
			</div>
HTML;
	}

	private function get_formatted_order_meta_data( \WC_Order $order ) {
		$metadata         = $order->get_meta_data();
		$metadata_to_list = array();
		foreach ( $metadata as $meta ) {
			$data = $meta->get_data();
			if ( is_protected_meta( $data['key'], 'order' ) ) {
				continue;
			}
			$metadata_to_list[] = array(
				'meta_id'    => $data['id'],
				'meta_key'   => $data['key'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- False positive, not a meta query.
				'meta_value' => maybe_serialize( $data['value'] ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- False positive, not a meta query.
			);
		}
		return $metadata_to_list;
	}

	private function get_meta_list_html( $meta ) {
		$list_items_html = '';
		$hidden_fields   = get_option( 'dashify_pro_hidden_custom_fields', array() );

		foreach ( $meta as $item ) {
			$key = $item['meta_key'];

			$is_hidden         = in_array( $key, $hidden_fields );
			$opacity_class     = $is_hidden ? 'opacity-50' : '';
			$checked_attribute = $is_hidden ? '' : 'checked';
			$label             = $is_hidden ? 'Not visible' : 'Visible';
			$title             = $is_hidden ? 'Click to show' : 'Click to hide';

			$list_items_html .= <<<HTML
				<li class="$opacity_class">
					$key
					<label>
						<input
							type="checkbox"
							class="dashify-visibility-checkbox"
							data-meta-key="$key"
							$checked_attribute
						>
						<span
							class="dashify-visibility-icon"
							aria-label="$label"
							title="$title"
						>
						</span>
					</label>
				</li>
HTML;
		}

		return <<<HTML
			<ul>
				$list_items_html
			</ul>
HTML;
	}

	public function save_custom_fields_configuration() {
		if ( ! isset( $_POST['meta_keys_to_hide'] ) || ! isset( $_POST['meta_keys_to_unhide'] ) ) {
			return;
		}

		check_ajax_referer( 'dashify_custom_fields_configuration_nonce' );

		// Get keys that have already been hidden.
		$hidden_fields = get_option( 'dashify_pro_hidden_custom_fields', array() );

		// Add new keys to be hidden, if they are not already hidden.
		$meta_keys_to_hide = explode( ',', $_POST['meta_keys_to_hide'] );
		foreach ( $meta_keys_to_hide as $key ) {
			if ( ! in_array( $key, $hidden_fields ) ) {
				$hidden_fields[] = $key;
			}
		}

		// Remove keys from the hidden list that are to be made visible.
		$meta_keys_to_unhide = explode( ',', $_POST['meta_keys_to_unhide'] );
		$hidden_fields       = array_diff( $hidden_fields, $meta_keys_to_unhide );

		update_option( 'dashify_pro_hidden_custom_fields', $hidden_fields );

		wp_send_json_success( array_values( get_option( 'dashify_pro_hidden_custom_fields', array() ) ) );
	}
}
