<?php
/**
 * Keep Dashify's order edit columns in place for each view.
 *
 * WooCommerce registers the customer card in the main column and order notes
 * in the sidebar. Dashify writes a per-user metabox order only on activation,
 * when that user turns Dashify on, or during a one-time migration. WordPress
 * reapplies that saved order in do_meta_boxes(), so place these boxes while
 * the screen is built and drop them from the order WordPress is already reading.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashify_Pro_Order_Timeline {
	/**
	 * Order and subscription edit screens, legacy and HPOS.
	 *
	 * @var string[]
	 */
	const SCREEN_IDS = array(
		'shop_order',
		'woocommerce_page_wc-orders',
		'shop_subscription',
		'woocommerce_page_wc-orders--shop_subscription',
	);

	/**
	 * "high" renders before a saved order, so the customer card stays at the
	 * top of the sidebar. "low" in "advanced" renders after the main column.
	 * Subscription data is prepended after order data, so it sits above it
	 * when both boxes exist.
	 *
	 * @var array<string, array{context: string, priority: string, position: string}>
	 */
	const PLACEMENTS = array(
		'woocommerce-order-notes'       => array(
			'context'  => 'advanced',
			'priority' => 'low',
			'position' => 'append',
		),
		'woocommerce-order-data'        => array(
			'context'  => 'side',
			'priority' => 'high',
			'position' => 'prepend',
		),
		'woocommerce-subscription-data' => array(
			'context'  => 'side',
			'priority' => 'high',
			'position' => 'prepend',
		),
	);

	public function __construct() {
		if ( ! is_admin() ) {
			return;
		}

		if ( ! class_exists( 'Dashify_Base' ) || ! Dashify_Base::dashify_on() ) {
			return;
		}

		if ( ! self::is_administrator_or_shop_manager() ) {
			return;
		}

		foreach ( self::SCREEN_IDS as $screen_id ) {
			add_action(
				'add_meta_boxes_' . $screen_id,
				array( $this, 'place_order_meta_boxes' ),
				1000
			);
			add_filter(
				'get_user_option_meta-box-order_' . $screen_id,
				array( $this, 'omit_placed_boxes_from_saved_columns' )
			);
		}
	}

	/**
	 * Administrators and shop managers are the roles that edit orders.
	 */
	private static function is_administrator_or_shop_manager() {
		return (bool) array_intersect(
			array( 'administrator', 'shop_manager' ),
			(array) wp_get_current_user()->roles
		);
	}

	/**
	 * Move the customer card to the top of the sidebar and the Timeline to the bottom of the main column.
	 */
	public function place_order_meta_boxes() {
		$screen_id = substr( (string) current_filter(), strlen( 'add_meta_boxes_' ) );

		global $wp_meta_boxes;

		if ( empty( $wp_meta_boxes[ $screen_id ] ) || ! is_array( $wp_meta_boxes[ $screen_id ] ) ) {
			return;
		}

		$found = array();

		foreach ( $wp_meta_boxes[ $screen_id ] as $context => $priorities ) {
			if ( ! is_array( $priorities ) ) {
				continue;
			}

			foreach ( $priorities as $priority => $boxes ) {
				if ( ! is_array( $boxes ) ) {
					continue;
				}

				foreach ( array_keys( self::PLACEMENTS ) as $box_id ) {
					if ( empty( $boxes[ $box_id ] ) || ! is_array( $boxes[ $box_id ] ) ) {
						continue;
					}

					$found[ $box_id ] = $boxes[ $box_id ];
					unset( $wp_meta_boxes[ $screen_id ][ $context ][ $priority ][ $box_id ] );
				}
			}
		}

		foreach ( self::PLACEMENTS as $box_id => $placement ) {
			if ( empty( $found[ $box_id ] ) ) {
				continue;
			}

			$this->place_box( $screen_id, $box_id, $found[ $box_id ], $placement );
		}
	}

	/**
	 * Stop do_meta_boxes() from moving these boxes back to a saved column.
	 *
	 * @param mixed $layout Saved metabox order for this screen.
	 * @return mixed
	 */
	public function omit_placed_boxes_from_saved_columns( $layout ) {
		if ( ! is_array( $layout ) ) {
			return $layout;
		}

		$box_ids = array_keys( self::PLACEMENTS );

		foreach ( $layout as $context => $ids ) {
			if ( ! is_string( $ids ) ) {
				continue;
			}

			$layout[ $context ] = $this->remove_box_ids( $ids, $box_ids );
		}

		return $layout;
	}

	/**
	 * @param string $screen_id Screen id.
	 * @param string $box_id    Metabox id.
	 * @param array  $box       Metabox args.
	 * @param array  $placement Context, priority, and position.
	 */
	private function place_box( $screen_id, $box_id, $box, $placement ) {
		global $wp_meta_boxes;

		$context  = $placement['context'];
		$priority = $placement['priority'];
		$slot     = array();

		if ( isset( $wp_meta_boxes[ $screen_id ][ $context ][ $priority ] ) && is_array( $wp_meta_boxes[ $screen_id ][ $context ][ $priority ] ) ) {
			$slot = $wp_meta_boxes[ $screen_id ][ $context ][ $priority ];
		}

		if ( 'prepend' === $placement['position'] ) {
			$slot = array( $box_id => $box ) + $slot;
		} else {
			$slot[ $box_id ] = $box;
		}

		$wp_meta_boxes[ $screen_id ][ $context ][ $priority ] = $slot;
	}

	/**
	 * @param string   $ids     Comma-separated metabox ids.
	 * @param string[] $box_ids Ids to remove.
	 * @return string
	 */
	private function remove_box_ids( $ids, $box_ids ) {
		$kept = array();

		foreach ( explode( ',', $ids ) as $id ) {
			$id = trim( $id );

			if ( '' === $id || in_array( $id, $box_ids, true ) ) {
				continue;
			}

			$kept[] = $id;
		}

		return implode( ',', $kept );
	}
}
