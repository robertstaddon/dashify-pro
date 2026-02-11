<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashify_Pro_Sortable_Menu_Order {
	public function __construct() {
		if ( get_option( 'dashify_line_item_menu_order_column_enabled', 'false' ) === 'false' ) {
			return;
		}
		$this->add_actions();
	}

	private function add_actions() {
		add_action(
			'woocommerce_admin_order_item_headers',
			array( $this, 'action_dashify_admin_order_item_menu_order_header' )
		);
		add_action(
			'woocommerce_admin_order_item_values',
			array( $this, 'action_dashify_admin_order_item_menu_order_values' ),
			10,
			3
		);
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_script' ) );
	}

	public function action_dashify_admin_order_item_menu_order_header() {
		if ( ! $this->should_load() ) {
			return;
		}

		$column_name = __( 'Menu order', 'woocommerce' );

		echo '<th
			id="dashify_line_item_menu_order_column_th"
			class="sortable"
			data-sort="int"
		>' . $column_name . '</th>';
	}

	public function action_dashify_admin_order_item_menu_order_values( $product, $item, $item_id ) {
		if ( ! $this->should_load() ) {
			return;
		}

		if ( $item->get_type() === 'shop_order_refund' ) {
			$menu_order = '-';
		} else {
			$item = new WC_Order_Item_Product( $item_id );
			if ( ! $item->is_type( 'line_item' ) ) {
				return;
			}
			$product    = $item->get_product();
			$menu_order = $product ? $product->get_menu_order() : '-';
		}

		if ( $menu_order ) {
			echo "<td data-sort-value='$menu_order'>$menu_order</td>";
		} else {
			echo '<td>-</td>';
		}
	}

	public function enqueue_script() {
		if ( ! $this->should_load() ) {
			return;
		}

		wp_enqueue_script(
			'dashify_sortable_menu_order_script',
			plugins_url( 'sortable-menu-order.js', __FILE__ ),
			array( 'dashify_screen_options_script' ),
			filemtime( plugin_dir_path( __FILE__ ) . 'sortable-menu-order.js' )
		);
	}

	private function should_load() {
		// Wondering why we’re not checking if the feature is on here? It’s because
		// that happens in `init()`. These are separate because Dashify_Base is
		// not available yet at the beginning of `init()`, which is also why *this*
		// check is made at the beginning of each action function.
		$current_page     = Dashify_Base::dashify_current_page( get_current_screen()->id );
		$pages_to_load_on = array(
			'order_summary',
			'subscription_edit',
		);
		if ( ! in_array( $current_page, $pages_to_load_on ) ) {
			return false;
		}
		return true;
	}
}
