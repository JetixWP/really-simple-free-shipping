<?php
/**
 * Helper functions for WooCommerce.
 *
 * @package RS_Free_Shipping\WooCommerce
 */

namespace RS_Free_Shipping\WooCommerce;

use RS_Free_Shipping\Options;
use WC_Shipping_Free_Shipping;
use WC_Shipping_Zones;
use function WC;

/**
 * Get the cart total based on the calculation method.
 *
 * @param string $calculation_method Calculation method.
 *
 * @return float
 */
function get_cart_total( $calculation_method = 'cart_total' ) {

	// Get options.
	$options = Options::get_instance();

	// Bail early if WooCommerce cart is not available.
	if ( ! function_exists( 'WC' ) || empty( WC()->cart ) ) {
		return 0.0;
	}

	$cart = WC()->cart;

	// Fetch the base total.
	switch ( $calculation_method ) {
		case 'cart_subtotal':
			$total = (float) $cart->get_displayed_subtotal();
			break;
		case 'cart_contents_total':
			$total = (float) $cart->get_cart_contents_total();
			break;
		default:
			$total = (float) $cart->get_total( 'raw' );
			break;
	}

	// Maybe Subtract discounts?
	$exclude_discounts = $options->get( 'calculation_exclude_discounts', true );
	if ( $exclude_discounts ) {
		$discount = (float) $cart->get_discount_total();

		// If prices include tax, also remove the discount tax.
		if ( $cart->display_prices_including_tax() ) {
			$discount += (float) $cart->get_discount_tax();
		}

		$total -= $discount;
		$total = round( $total, wc_get_price_decimals() );
	}

	// Maybe Subtract shipping (and optionally shipping tax)?
	$exclude_shipping = $options->get( 'calculation_exclude_shipping', false );
	if ( $exclude_shipping ) {
		$shipping = (float) $cart->get_shipping_total();

		if ( $options->get( 'calculation_exclude_shipping_taxes', false ) ) {
			$shipping += (float) $cart->get_shipping_tax();
		}

		$total -= $shipping;
		$total = round( $total, wc_get_price_decimals() );
	}

	return $total;
}


/**
 * Get the minimum free shipping amount.
 *
 * @return float
 */
function get_minimum_free_shipping_amount() {
	// Default result.
	$result = array(
		'minimum' => 0,
		'is_available' => false,
	);

	// Get options.
	$options = Options::get_instance();

	// Get override min cart value.
	$override_min_cart_value_enabled = $options->get( 'calculation_manual_min_cart_value_enabled', false );
	$override_min_cart_value = $options->get( 'calculation_manual_min_cart_value', 0 );

	// If override min cart value is enabled, return it.
	if ( $override_min_cart_value_enabled ) {
		$result['minimum'] = floatval( $override_min_cart_value );
		$result['is_available'] = true;
		return $result;
	}

	// Set shipping country automatically, if empty.
	$shipping_country = WC()->customer->get_shipping_country();
	$delivery_zones = WC_Shipping_Zones::get_zones();

	if ( ( empty( $shipping_country ) || 'default' === $shipping_country ) && ! empty( $delivery_zones ) ) {
		$initial_zone      = reset( $delivery_zones );
		$initial_zone_code = $initial_zone['zone_locations'][0]->code;
		WC()->customer->set_shipping_country( $initial_zone_code );
	}

	// Check the global Free Shipping settings (core WC_Shipping_Free_Shipping).
	if ( class_exists( 'WC_Shipping_Free_Shipping' ) ) {
		$core_free_shipping    = new WC_Shipping_Free_Shipping();
		$valid_reqs = array( 'min_amount', 'either', 'both' );

		if ( $core_free_shipping->is_enabled() && in_array( $core_free_shipping->requires, $valid_reqs, true ) ) {
			$result['minimum'] = floatval( $core_free_shipping->min_amount );
		}
	}

	// @maybe Do we still need to scan the cart packages?
	$check_other_free_shipping_methods = $options->get( 'calculation_check_free_shipping', false );

	// If nothing from core and WC is loaded, dig into each shipping method in the first package.
	if ( 0.0 === floatval( $result['minimum'] ) && function_exists( 'WC' ) ) {
		$shipping_svc = WC()->shipping;
		$cart        = WC()->cart;

		if ( ! $shipping_svc->enabled ) {
			return $result;
		}

		$packages = $cart->get_shipping_packages();

		if ( empty( $packages[0] ) || ! is_array( $packages[0] ) ) {
			return $result;
		}

		// Load methods for the first package.
		$methods = $shipping_svc->load_shipping_methods( $packages[0] );

		foreach ( $methods as $method ) {
			// Skip anything that isn't Free Shipping or isn’t turned on.
			if ( ! $method instanceof WC_Shipping_Free_Shipping
					|| 'yes' !== $method->enabled
					|| 0 === (int) $method->instance_id
				) {
					continue;
			}

			$req = $method->requires;

			// If it’s the “min amount” style free shipping.
			if ( in_array( $req, $valid_reqs, true ) ) {
				if ( $method->is_available( $packages[0] ) ) {
						$result['is_available'] = true;
				}
				$result['minimum'] = floatval( $method->min_amount );

				// If we don’t need to keep checking after the first match, stop looping.
				if ( ! $check_other_free_shipping_methods ) {
						break;
				}

				// Otherwise, if the method is “no amount required but must be available”.
			} elseif ( $check_other_free_shipping_methods ) {
					$result['is_available'] = true;
					$result['minimum']      = 0.0;
					break;
			}
		}
	}

	return $result;
}

/**
 * Check if any of the selected products are in the cart contents.
 *
 * @param array $cart_contents Cart contents array.
 * @param array $selected_product_ids Array of selected product IDs.
 *
 * @return bool True if any selected product is in cart, false otherwise.
 */
function has_selected_products_in_cart_contents( $cart_contents, $selected_product_ids ) {
	// Validate inputs.
	if ( empty( $selected_product_ids ) || ! is_array( $selected_product_ids ) ) {
		return false;
	}

	if ( empty( $cart_contents ) || ! is_array( $cart_contents ) ) {
		return false;
	}

	// Ensure all selected IDs are integers for strict comparison.
	$selected_product_ids = array_map( 'intval', $selected_product_ids );

	// Check if any of the selected items are in the cart.
	foreach ( $cart_contents as $item ) {
		$pid = isset( $item['product_id'] ) ? intval( $item['product_id'] ) : 0;
		if ( in_array( $pid, $selected_product_ids, true ) ) {
			return true;
		}
	}

	return false;
}
