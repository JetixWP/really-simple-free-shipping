<?php
/**
 * Woo Shipping Zone for Free Shipping - Selected Products  class.
 *
 * @package FSFW
 */

namespace FSFW\WooCommerce\Shipping;

use WC_Shipping_Method;
use FSFW\Options;
use function FSFW\WooCommerce\get_cart_total;

/**
 * WC_Free_Shipping_Selected_Products class.
 */
class WC_Free_Shipping_Selected_Products extends WC_Shipping_Method {

		const ID = 'fsfw_free_selected_products';

		/**
		 * Plugin constructor.
		 *
		 * @param int $instance_id Instance ID (passed by WooCommerce).
		 */
	public function __construct( $instance_id = 0 ) {
		 $this->id                 = self::ID;
		 $this->instance_id        = absint( $instance_id );
		 $this->method_title       = __( '(JetixWP) Free Shipping – Selected Items', 'rs-free-shipping-for-woo-premium' );
		 $this->method_description = __( 'Free shipping when any selected product is in the cart, which can be set at JetixWP > Free Shipping for Woo.', 'rs-free-shipping-for-woo-premium' );
		 $this->supports           = array(
			 'shipping-zones',
			 'instance-settings',
			 'instance-settings-modal',
		 );

		 // Define zone-instance settings fields.
		 $this->instance_form_fields = array(
			 'title' => array(
				 'title'       => __( 'Method Title', 'rs-free-shipping-for-woo-premium' ),
				 'type'        => 'text',
				 'description' => __( 'Displayed during checkout', 'rs-free-shipping-for-woo-premium' ),
				 'default'     => __( 'Free Shipping (Selected Items)', 'rs-free-shipping-for-woo-premium' ),
			 ),
			 'min_order_amount' => array(
				 'title'       => __( 'Minimum Order Amount', 'rs-free-shipping-for-woo-premium' ),
				 'type'        => 'text',
				 'class'       => 'wc-shipping-modal-price',
				 'description' => __( 'Amount required for this method to be available. This option is used with "Selected Products with Minimum Cart Value" Setting at JetixWP > Free Shipping for Woo.', 'rs-free-shipping-for-woo-premium' ),
				 'default'     => '0',
				 'desc_tip'    => true,
				 'sanitize_callback' => 'fsfw_settings_sanitize_cost',
			 ),
		 );

		 // Load instance settings!
		 $this->title            = $this->get_option( 'title', $this->method_title );
		 $this->min_order_amount = $this->get_option( 'min_order_amount', 0 );
	}

		/**
		 * Calculate shipping.
		 *
		 * @param array $package Package.
		 */
	public function calculate_shipping( $package = array() ) {
		// Get selected products list (global, not per zone).
		$options  = Options::get_instance();
		$selected = $options->get( 'selected_products', array() );

		if ( empty( $selected ) || ! is_array( $selected ) ) {
				return;
		}

		$selected = array_map( 'intval', $selected );

		// Bail if none of the selected items are in the cart.
		$found = false;
		foreach ( $package['contents'] as $item ) {
					 $pid = isset( $item['product_id'] ) ? intval( $item['product_id'] ) : 0;
			if ( in_array( $pid, $selected, true ) ) {
				$found = true;
				break;
			}
		}
		if ( ! $found ) {
				 return;
		}

		$method = $options->get( 'selected_products_method', 'selected-products-with-minimum' );

		if ( 'selected-products-with-minimum' === $method ) {

			// Check minimum order amount.
			$min = floatval( $this->min_order_amount );

			$override_min_cart_value_enabled = $options->get( 'calculation_manual_min_cart_value_enabled', false );
			$override_min_cart_value = $options->get( 'calculation_manual_min_cart_value', 0 );

			if ( $override_min_cart_value_enabled ) {
				$min = floatval( $override_min_cart_value );
			}

			if ( $min > 0 ) {
				$cart_value = get_cart_total( $options->get( 'calculation_cart_total_method', 'cart_subtotal' ) );

				if ( $cart_value < $min ) {
					return;
				}
			}
		}

		// Add a zero-cost rate for free shipping!
		$this->add_rate(
			array(
				'id'    => $this->get_rate_id(),
				'label' => $this->title,
				'cost'  => 0,
				'taxes' => array(),
			)
		);
	}
}
