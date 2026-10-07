<?php
/**
 * Keep the order Timeline at the bottom of the main column.
 *
 * WooCommerce registers order notes in the side column. Dashify stores a
 * per-user metabox order and removes the Timeline drag handle, so a user whose
 * saved order still lists that box in the sidebar cannot drag it back.
 * WordPress reapplies that saved order inside do_meta_boxes(), which would
 * undo a one-time move. Adjust the box while the order screen is built, and
 * drop it from the saved order WordPress is already reading. No extra queries.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashify_Pro_Order_Timeline {
	const BOX_ID = 'woocommerce-order-notes';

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
				array( $this, 'move_timeline_meta_box' ),
				1000
			);
			add_filter(
				'get_user_option_meta-box-order_' . $screen_id,
				array( $this, 'keep_timeline_out_of_saved_columns' )
			);
		}
	}

	/**
	 * Administrators and shop managers are the roles that edit orders.
	 */
	private static function is_administrator_or_shop_manager() {
		$user = wp_get_current_user();

		if ( ! $user instanceof WP_User ) {
			return false;
		}

		return (bool) array_intersect(
			array( 'administrator', 'shop_manager' ),
			(array) $user->roles
		);
	}

	/**
	 * Park the Timeline at the bottom of the main column.
	 *
	 * That column renders the "normal" context, then "advanced". Lowest priority
	 * in "advanced" is after order items and after any other advanced boxes.
	 */
	public function move_timeline_meta_box() {
		$screen_id = substr( (string) current_filter(), strlen( 'add_meta_boxes_' ) );

		if ( ! in_array( $screen_id, self::SCREEN_IDS, true ) ) {
			return;
		}

		global $wp_meta_boxes;

		if ( empty( $wp_meta_boxes[ $screen_id ] ) || ! is_array( $wp_meta_boxes[ $screen_id ] ) ) {
			return;
		}

		$box = null;

		foreach ( $wp_meta_boxes[ $screen_id ] as $context => $priorities ) {
			if ( ! is_array( $priorities ) ) {
				continue;
			}

			foreach ( $priorities as $priority => $boxes ) {
				if ( ! is_array( $boxes ) || ! isset( $boxes[ self::BOX_ID ] ) || ! is_array( $boxes[ self::BOX_ID ] ) ) {
					continue;
				}

				$box = $boxes[ self::BOX_ID ];
				unset( $wp_meta_boxes[ $screen_id ][ $context ][ $priority ][ self::BOX_ID ] );
				break 2;
			}
		}

		if ( ! is_array( $box ) ) {
			return;
		}

		$wp_meta_boxes[ $screen_id ]['advanced']['low'][ self::BOX_ID ] = $box;
	}

	/**
	 * Stop do_meta_boxes() from moving the Timeline back to a saved column.
	 *
	 * @param mixed $layout Saved metabox order for this screen.
	 * @return mixed
	 */
	public function keep_timeline_out_of_saved_columns( $layout ) {
		if ( ! is_array( $layout ) ) {
			return $layout;
		}

		foreach ( $layout as $context => $ids ) {
			if ( ! is_string( $ids ) || false === strpos( $ids, self::BOX_ID ) ) {
				continue;
			}

			$layout[ $context ] = $this->remove_box_id( $ids );
		}

		return $layout;
	}

	/**
	 * @param string $ids Comma-separated metabox ids.
	 * @return string
	 */
	private function remove_box_id( $ids ) {
		$kept = array();

		foreach ( explode( ',', $ids ) as $id ) {
			$id = trim( $id );

			if ( '' === $id || self::BOX_ID === $id ) {
				continue;
			}

			$kept[] = $id;
		}

		return implode( ',', $kept );
	}
}
