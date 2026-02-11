<?php

add_action(
	'woocommerce_admin_order_item_headers',
	'action_dashify_pro_admin_order_item_sku_header'
);

add_action(
	'woocommerce_admin_order_item_values',
	'action_dashify_pro_admin_order_item_sku_values',
	10,
	3
);

add_action(
	'admin_head',
	'action_dashify_pro_admin_order_item_hide_original_sku'
);

function action_dashify_pro_admin_order_item_sku_header( $order ) {
	$column_name = __( 'SKU', 'woocommerce' );
	echo '<th class="sortable" data-sort="string-ins">' . $column_name . '</th>';
}

function action_dashify_pro_admin_order_item_sku_values( $product, $item, $item_id ) {
	if ( $item->get_type() === 'shop_order_refund' ) {
		$sku = '-';
	} else {
		$item = new WC_Order_Item_Product( $item_id );
		if ( ! $item->is_type( 'line_item' ) ) {
			return;
		}
		$product = $item->get_product();
		$sku     = $product ? $product->get_sku() : '-';
	}

	if ( $sku ) {
		// There is a space on either side of the value in `data-sort-value` because
		// of a strange bug that appeared where it suddenly started treating numbers
		// passed in there as actual numbers, whereas it previously treated them as
		// strings. This caused the sorting to break since we’ve defined `data-sort`
		// to be `string` above. The only other options are `int` and `float`, but we want
		// to be able to sort sometimes numbers, sometimes strings, and sometimes a
		// mix of both. By adding a space, we can force it to be a string. Since all
		// strings get the space space before and after, it shouldn’t affect their sorting.
		echo '<td class="dashify_pro_sku" data-sort-value=" ' . $sku . ' ">' . $sku . '</td>';
	} else {
		echo '<td class="dashify_pro_sku">-</td>';
	}
}

function action_dashify_pro_admin_order_item_hide_original_sku() {
	?>
		<style>
			.wc-order-item-sku {
				display: none !important;
			}
		</style>
	<?php
}
