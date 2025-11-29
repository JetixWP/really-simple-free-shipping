<?php
/**
 * Woo Shipping Zone for Free Shipping - Selected Products  class.
 *
 * @package ReallySimpleFreeShipping
 */

namespace RS_Free_Shipping\WooCommerce\Shipping;

use WC_Shipping_Method;
use RS_Free_Shipping\Options;
use function RS_Free_Shipping\WooCommerce\get_cart_total;
use function RS_Free_Shipping\WooCommerce\has_selected_products_in_cart_contents;

/**
 * WC_Free_Shipping_Selected_Products class.
 */
class WC_Free_Shipping_Selected_Products extends WC_Shipping_Method {

		const ID = 'rs_free_shipping_free_selected_products';

		/**
		 * Minimum order amount.
		 *
		 * @var string
		 */
		public $min_order_amount;

		/**
		 * Plugin constructor.
		 *
		 * @param int $instance_id Instance ID (passed by WooCommerce).
		 */
	public function __construct( $instance_id = 0 ) {
		 $this->id                 = self::ID;
		 $this->instance_id        = absint( $instance_id );
		 $this->method_title       = __( '(JetixWP) Free Shipping – Selected Items', 'really-simple-free-shipping' );
		 $this->method_description = __( 'Free shipping when any selected product is in the cart, which can be set at JetixWP > Free Shipping for Woo.', 'really-simple-free-shipping' );
		 $this->supports           = array(
			 'shipping-zones',
			 'instance-settings',
			 'instance-settings-modal',
		 );

		 // Define zone-instance settings fields.
		 $this->instance_form_fields = array(
			 'title' => array(
				 'title'       => __( 'Method Title', 'really-simple-free-shipping' ),
				 'type'        => 'text',
				 'description' => __( 'Displayed during checkout', 'really-simple-free-shipping' ),
				 'default'     => __( 'Free Shipping (Selected Items)', 'really-simple-free-shipping' ),
			 ),
			 'min_order_amount' => array(
				 'title'       => __( 'Minimum Order Amount', 'really-simple-free-shipping' ),
				 'type'        => 'text',
				 'class'       => 'wc-shipping-modal-price',
				 'description' => __( 'Amount required for this method to be available. This option is used with "Selected Products with Minimum Cart Value" Setting at JetixWP > Free Shipping for Woo.', 'really-simple-free-shipping' ),
				 'default'     => '0',
				 'desc_tip'    => true,
				 'sanitize_callback' => 'rs_free_shipping_settings_sanitize_cost',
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

		// Use helper function to check if selected products are in cart.
		if ( ! has_selected_products_in_cart_contents( $package['contents'], $selected ) ) {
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
