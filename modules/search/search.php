<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashify_Pro_Search {
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_files' ) );
		// We also enqueue the scripts for the public side of WordPress because
		// for logged in admins, the admin bar shows at the top there too.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_files' ) );
		add_action( 'admin_bar_menu', array( $this, 'add_search_to_admin_bar' ), 999 );
		add_action( 'admin_footer', array( $this, 'echo_search_html' ) );
		add_action( 'wp_ajax_dashify_search', array( $this, 'handle_search_query' ) );
	}

	public function enqueue_files() {
		if ( ! current_user_can( 'edit_shop_orders' ) ) {
			return;
		}

		wp_enqueue_style(
			'dashify_search_styles',
			plugins_url( 'search.css', __FILE__ ),
			array(),
			filemtime( plugin_dir_path( __FILE__ ) . 'search.css' )
		);

		wp_enqueue_script(
			'dashify_search_script',
			plugins_url( 'search.js', __FILE__ ),
			array(),
			filemtime( plugin_dir_path( __FILE__ ) . 'search.js' )
		);

		// For use on the WP frontend only because the global `ajaxurl` is not
		// defined there like it is on the admin side.
		$ajaxurl = admin_url( 'admin-ajax.php' );
		wp_add_inline_script(
			'dashify_search_script',
			"const dashify_ajaxurl = '$ajaxurl'"
		);
	}

	public function add_search_to_admin_bar( WP_Admin_Bar $admin_bar ) {
		$admin_bar->add_menu(
			array(
				'id'    => 'dashify-search',
				'title' => '
					<div class="dashify-search-menu-item-mobile ab-icon">
					</div>
					<div class="dashify-search-menu-item">
						<span class="ab-icon"></span>
						<span class="placeholder">Search orders</span>
						<span class="shortcut">
							<span id="shortcut-key"></span>
						</span>
					</div>
				',
			)
		);
	}

	public function echo_search_html() {
		$search_icon_url    = plugins_url( 'search.svg', __FILE__ );
		$initial_order_list = $this->generate_initial_order_list_html();

		echo <<<HTML
			<div class="dashify-search-overlay hidden">
				<div class="dashify-search-modal">
					<div class="input-container">
						<img src="$search_icon_url" class="icon">
						<input placeholder="Search orders">
					</div>
					<div class="results">
						<section>
							<div class="heading">Orders</div>
							<div class="result-list">
								<p class="hint-text">You can search orders by customer name, email, phone, order ID, or product SKUs within an order.</p>
							</div>
						</section>
						<hr class="section-divider">
						<section>
							<div class="heading">Recent orders</div>
							$initial_order_list
						</section>
					</div>
				</div>
			</div>
HTML;
	}

	private function generate_initial_order_list_html() {
		$orders = $this->query_recent_orders( 3 );
		return $this->generate_order_results_html( $orders );
	}

	private function query_recent_orders( $limit ) {
		$query = new WC_Order_Query(
			array(
				'type'  => 'shop_order',
				'limit' => $limit,
			)
		);
		return $query->get_orders();
	}

	private function generate_order_status_badge_html( $status ) {
		$background = '#e5e5e5';
		switch ( $status ) {
			case 'Processing':
				$background = '#c6e1c6';
				break;
			case 'On hold':
				$background = '#f8dda7';
				break;
			case 'Completed':
				$background = '#c8d7e1';
				break;
			case 'Failed':
				$background = '#eba3a3';
				break;
		}
		return <<<HTML
			<span class="status-badge text-sm" style="background: $background;">
				$status
			</span>
HTML;
	}

	public function handle_search_query() {
		$query                 = $_GET['query'];
		$no_results_found_html = '<p class="hint-text">No results found</p>';

		$orders = array();

		if ( is_numeric( $query ) ) {
			$order = wc_get_order( intval( $query ) );
			if ( $order && ! $order instanceof WC_Order_Refund ) {
				$orders[] = $order;
			}
		}

		$orders = array_unique(
			array_merge(
				$orders,
				wc_get_orders(
					array(
						'meta_key'   => '_order_number',
						'meta_value' => $query,
					)
				),
				wc_get_orders(
					array(
						// Email or customer ID
						'customer' => $query,
					)
				),
				wc_get_orders(
					array(
						'billing_phone' => $query,
					)
				),
				wc_get_orders(
					array(
						'billing_first_name' => $query,
					)
				),
				wc_get_orders(
					array(
						'billing_last_name' => $query,
					)
				),
				wc_get_orders(
					array(
						'shipping_first_name' => $query,
					)
				),
				wc_get_orders(
					array(
						'shipping_last_name' => $query,
					)
				)
			)
		);

		if ( count( explode( ' ', $query ) ) === 2 ) {
			$parts  = explode( ' ', $query );
			$orders = array_unique(
				array_merge(
					$orders,
					wc_get_orders(
						array(
							'billing_first_name' => $parts[0],
							'billing_last_name'  => $parts[1],
						)
					),
					wc_get_orders(
						array(
							'shipping_first_name' => $parts[0],
							'shipping_last_name'  => $parts[1],
						)
					),
					wc_get_orders(
						array(
							'billing_last_name'  => $parts[0],
							'billing_first_name' => $parts[1],
						)
					),
					wc_get_orders(
						array(
							'shipping_last_name'  => $parts[0],
							'shipping_first_name' => $parts[1],
						)
					)
				)
			);
		}

		$orders = array_merge(
			$orders,
			$this->get_orders_by_product_sku( $query )
		);

		if ( empty( $orders ) ) {
			echo $no_results_found_html;
			wp_die();
		}

		echo $this->generate_order_results_html( $orders );
		wp_die();
	}

	/**
	 * Get WooCommerce orders by product SKU using SQL, excluding refunds and including product info.
	 *
	 * @param string $sku - The product SKU to search for.
	 * @return array - An array of arrays, each containing a WC_Order object, the matching WC_Product, and a flag indicating it was found by SKU.
	 */
	private function get_orders_by_product_sku( $sku ) {
		global $wpdb;

		$is_hpos = 'yes' === get_option( 'woocommerce_custom_orders_table_enabled' );

		$select = 'SELECT DISTINCT orders.ID as order_id, COALESCE(variations.ID, products.ID) as product_id';
		$where  = $wpdb->prepare(
			'WHERE (product_meta.meta_value = %s OR variation_meta.meta_value = %s)',
			$sku,
			$sku
		);

		if ( $is_hpos ) {
			$from   = "FROM {$wpdb->prefix}wc_orders AS orders";
			$where .= " AND orders.type = 'shop_order'"; // Exclude refunds in HPOS.
		} else {
			$from   = "FROM {$wpdb->posts} AS orders";
			$where .= " AND orders.post_type = 'shop_order'"; // Exclude refunds in non-HPOS.
		}

		$join = "
			JOIN {$wpdb->prefix}woocommerce_order_items AS order_items
				ON orders.id = order_items.order_id
			JOIN {$wpdb->prefix}woocommerce_order_itemmeta AS order_item_meta_product
				ON order_items.order_item_id = order_item_meta_product.order_item_id
				AND order_item_meta_product.meta_key = '_product_id'
			LEFT JOIN {$wpdb->prefix}woocommerce_order_itemmeta AS order_item_meta_variation
				ON order_items.order_item_id = order_item_meta_variation.order_item_id
				AND order_item_meta_variation.meta_key = '_variation_id'
			JOIN {$wpdb->posts} AS products
				ON order_item_meta_product.meta_value = products.ID
			LEFT JOIN {$wpdb->posts} AS variations
				ON order_item_meta_variation.meta_value = variations.ID
				AND variations.post_type = 'product_variation'
			LEFT JOIN {$wpdb->postmeta} AS product_meta
				ON products.ID = product_meta.post_id
				AND product_meta.meta_key = '_sku'
			LEFT JOIN {$wpdb->postmeta} AS variation_meta
				ON variations.ID = variation_meta.post_id
				AND variation_meta.meta_key = '_sku'
		";

		$query   = "$select $from $join $where";
		$results = $wpdb->get_results( $query );

		if ( empty( $results ) ) {
			return array();
		}

		$orders_with_products = array();

		foreach ( $results as $result ) {
			$order   = wc_get_order( $result->order_id );
			$product = wc_get_product( $result->product_id );

			// Double check for refunds as a safeguard against potential changes
			// in WooCommerce’s order storage or querying mechanism.
			if ( $order && ! is_a( $order, 'WC_Order_Refund' ) && $product ) {
				$orders_with_products[] = array(
					'order'            => $order,
					'matching_product' => $product,
					'found_by_sku'     => true,
				);
			}
		}

		return $orders_with_products;
	}

	private function generate_order_results_html( $orders ) {
		$li = '';
		foreach ( $orders as $order_data ) {
			if ( is_array( $order_data ) && isset( $order_data['found_by_sku'] ) ) {
				$order            = $order_data['order'];
				$matching_product = $order_data['matching_product'];
			} else {
				$order = $order_data;
			}

			$edit_url = $order->get_edit_order_url();

			$number = $order->get_order_number();
			$status = $this->generate_order_status_badge_html( ucfirst( str_replace( '-', ' ', $order->get_status() ) ) );

			$first_name = $order->get_shipping_first_name() ?: $order->get_billing_first_name();
			$last_name  = $order->get_shipping_last_name() ?: $order->get_billing_last_name();
			$name       = $first_name . ' ' . $last_name;

			$divider = $name === ' ' ? '' : '<span class="text-sm"> • </span>';

			$date_format            = get_option( 'date_format', 'F j' );
			$time_format            = get_option( 'time_format', 'g:i a' );
			$format                 = "$date_format \a\\t $time_format";
			$date_created           = $order->get_date_created();
			$date_created_formatted = null !== $order->get_date_created() ? $order->get_date_created()->date_i18n( $format ) : '';

			$product_html = '';
			if ( isset( $matching_product ) ) {
				$product_title = $matching_product->get_formatted_name();
				$product_html  = <<<HTML
					<div class="text-sm matching-order-product">
						$product_title
					</div>
HTML;
			}

			$li .= <<<HTML
				<li>
					<a href="$edit_url">
						<div>
							<span>#$number</span>
							$status
						</div>
						<div class="order-info">
							<span class="text-sm">$name</span>
							$divider
							<span class="text-sm">
								Placed on <time class="order-date text-sm" datetime="$date_created">$date_created_formatted</time>
							</span>
							$product_html
						</div>
					</a>
				</li>
HTML;
		}
		return <<<HTML
			<ul>
				$li
			</ul>
HTML;
	}
}
