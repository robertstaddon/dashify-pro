<?php
add_action(
	'admin_enqueue_scripts',
	'dashify_product_list_restyle'
);

function dashify_product_list_restyle() {
	if ( ! Dashify_Base::dashify_on() ) {
		return;
	}

	if ( dashify_is_product_list_page() ) {
		wp_enqueue_script(
			'dashify_table_script',
			plugins_url( '/admin/js/dashify-table-script.js', DASHIFY_BASE_FILE ),
			array( 'dashify_product_table_script' ),
			filemtime( plugin_dir_path( DASHIFY_BASE_FILE ) . '/admin/js/dashify-table-script.js' )
		);

		// Returning the false and true as strings is needed for them to appear
		// as booleans in JavaScript.
		$open_search_and_filter_by_default = get_option( 'dashify_list_table_open_search_and_filter_by_default', 'no' ) === 'yes' ? 'true' : 'false';
		wp_add_inline_script(
			'dashify_table_script',
			"
				const isDashifySubscriptionList = false;
				const dashifyAnalyticsData = null;
				const openSearchAndFilterByDefault = $open_search_and_filter_by_default;
			",
			'before'
		);

		wp_enqueue_script(
			'dashify_product_table_script',
			plugins_url( '/modules/product-table/dashify-product-table-script.js', DASHIFY_PRO_FILE ),
			array(),
			filemtime( plugin_dir_path( DASHIFY_PRO_FILE ) . '/modules/product-table/dashify-product-table-script.js' )
		);
		wp_enqueue_style(
			'dashify_table_styles',
			plugins_url( '/admin/css/dashify-table-styles.css', DASHIFY_BASE_FILE ),
			array(),
			filemtime( plugin_dir_path( DASHIFY_BASE_FILE ) . '/admin/css/dashify-table-styles.css' )
		);

		wp_enqueue_style(
			'dashify_pro_product_list_wpml_header',
			plugins_url( '/modules/product-table/product-list-wpml-header.css', DASHIFY_PRO_FILE ),
			array( 'dashify_table_styles' ),
			filemtime( plugin_dir_path( DASHIFY_PRO_FILE ) . '/modules/product-table/product-list-wpml-header.css' )
		);
	}
}

function dashify_is_product_list_page() {
	return get_current_screen()->id === 'edit-product';
}
