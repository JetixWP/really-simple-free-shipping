<?php
/**
 * Main plugin class.
 *
 * @package FSFW
 */

namespace FSFW\WooCommerce;

use FSFW\Options;

/**
 * Class Shipping_Rate_Filter.
 */
class Shipping_Rate_Filter {
	/**
	 * Class instance.
	 *
	 * @var $instance
	 */
	protected static $instance;

	/**
	 * Plugin constructor.
	 */
	public function __construct() {
		add_filter( 'woocommerce_package_rates', array( $this, 'filter_shipping_rates' ), 20, 2 );
	}

	/**
	 * Zero-out every shipping rate if the cart contains *any* product from our “free‐shipping” list.
	 *
	 * @param array $rates Shipping rates.
	 * @param  array $package Package data including 'contents'.
	 * @return array          Modified rate objects.
	 */
	public function filter_shipping_rates( $rates, $package ) {
		$options = Options::get_instance();

		// Get saved list of product IDs.
		$selected = $options->get( 'products', array() );

		if ( empty( $selected ) || ! is_array( $selected ) ) {
			return $rates;
		}

		// Force integer IDs.
		$selected = array_map( 'intval', $selected );

		// Scan cart for any match
		$found = false;
		foreach ( $package['contents'] as $cart_item ) {
			// $cart_item is an array. We can get the product ID in one of two ways:
			//  a) Use the direct key:
			$product_id = isset( $cart_item['product_id'] )
				? $cart_item['product_id']
				: 0;

			//  b) (Safer) grab from the product object:
			if ( isset( $cart_item['data'] ) && is_a( $cart_item['data'], 'WC_Product' ) ) {
				$product_id = $cart_item['data']->get_id();
			}

			if ( in_array( $product_id, $selected, true ) ) {
				$found = true;
				break;
			}
		}

		// If no selected product found, do nothing.
		if ( ! $found ) {
			return $rates;
		}

		$free_shipping_label = $options->get( 'free_shipping_label', __( 'Free Shipping (Promo Item in Cart)', 'free-shipping-for-woocommerce' ) );

		// Zero out each shipping rate.
		foreach ( $rates as $rate_key => $rate ) {
			$rates[ $rate_key ]->cost  = 0;
			$rates[ $rate_key ]->label = esc_html( $free_shipping_label );
			if ( isset( $rates[ $rate_key ]->taxes ) && is_array( $rates[ $rate_key ]->taxes ) ) {
				$rates[ $rate_key ]->taxes = array_fill_keys(
					array_keys( $rates[ $rate_key ]->taxes ),
					0
				);
			}
		}

		return $rates;
	}
}

new Shipping_Rate_Filter();