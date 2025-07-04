<?php
/**
 * Advanced Text Settings
 *
 * @package FSFW
 */

namespace FSFW\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Advanced.
 */
class Advanced extends Settings_Page {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id    = 'calculation';
		$this->label = __( 'Calculation & More', 'free-shipping-for-woocommerce' );

		parent::__construct();
	}

	/**
	 * Get settings array.
	 *
	 * @param string $current_section Current section ID.
	 *
	 * @return array
	 */
	public function get_settings( $current_section = '' ) {

		$shipping_methods = $this->wc_get_all_shipping_methods();

		$settings = array(
			array(
				'type' => 'title',
				'title' => esc_html__( 'Calculation', 'free-shipping-for-woocommerce' ),
			),
			array(
				'title' => esc_html__( 'Cart total method', 'free-shipping-for-woocommerce' ),
				'id'    => 'calculation_cart_total_method',
				'type'  => 'select',
				'default' => 'cart_subtotal',
				'options' => array(
					'cart_total' => esc_html__( 'Cart total', 'free-shipping-for-woocommerce' ),
					'cart_subtotal' => esc_html__( 'Cart displayed subtotal', 'free-shipping-for-woocommerce' ),
					'cart_contents_total' => esc_html__( 'Cart contents total', 'free-shipping-for-woocommerce' ),
				),
			),
			array(
				'type' => 'checkbox',
				'id' => 'calculation_exclude_shipping',
				'title' => esc_html__( 'Exclude Shipping', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Exclude shipping cost at cart total calculation.', 'free-shipping-for-woocommerce' ),
				'default' => false,
			),
			array(
				'type' => 'checkbox',
				'id' => 'calculation_exclude_shipping_taxes',
				'title' => esc_html__( 'Exclude Shipping Taxes', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Exclude shipping tax cost at cart total calculation.', 'free-shipping-for-woocommerce' ),
				'default' => false,
			),
			array(
				'type' => 'checkbox',
				'id' => 'calculation_exclude_discounts',
				'title' => esc_html__( 'Exclude Discounts', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Exclude any discounts at cart total calculation.', 'free-shipping-for-woocommerce' ),
				'default' => true,
			),
			array(
				'type' => 'checkbox',
				'id' => 'calculation_manual_min_cart_value_enabled',
				'title' => esc_html__( 'Override Min Cart Value', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Manually set the minimum cart value for free shipping and progress bars.', 'free-shipping-for-woocommerce' ),
				'default' => false,
			),
			array(
				'type' => 'number',
				'id' => 'calculation_manual_min_cart_value',
				'title' => esc_html__( 'Manual Min Cart Value', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Manually set the minimum cart value for free shipping and progress bars.', 'free-shipping-for-woocommerce' ),
				'default' => 0,
			),
			array(
				'type' => 'checkbox',
				'id' => 'calculation_check_free_shipping',
				'title' => esc_html__( 'Check Other Free Shipping Methods', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Checks for other available free shipping methods and uses them if available.', 'free-shipping-for-woocommerce' ),
				'default' => false,
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type' => 'title',
				'title' => esc_html__( 'Hide Other Shipping Methods', 'free-shipping-for-woocommerce' ),
			),
			array(
				'type' => 'checkbox',
				'id' => 'calculation_hide_other_shipping_methods',
				'title' => esc_html__( 'Hide Other Shipping Methods', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Hide other shipping methods when free shipping is reached.', 'free-shipping-for-woocommerce' ),
				'default' => true,
			),
			array(
				'type' => 'multiselect',
				'id' => 'calculation_show_shipping_methods',
				'title' => esc_html__( 'Show Only these Shipping Methods', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Select the shipping methods to show when free shipping is reached. Works when "Hide Other Shipping Methods" is enabled.', 'free-shipping-for-woocommerce' ),
				'default' => array(
					'free_shipping',
					'fsfw_free_selected_products',
				),
				// These options should come from Woo Shipping methods dynamically.
				'options' => is_array( $shipping_methods ) ? $shipping_methods : array(),
			),
			array(
				'type' => 'sectionend',
			),
		);

		$settings = apply_filters(
			'fsfw_general_settings',
			$settings
		);

		return apply_filters( 'fsfw_get_settings_' . $this->id, $settings );
	}

	/**
	 * Save settings.
	 */
	public function save() {
		global $current_section;

		$settings = $this->get_settings( $current_section );

		Admin_Settings::save_fields( $settings );
		if ( $current_section ) {
			do_action( 'fsfw_update_options_' . $this->id . '_' . $current_section );
		}
	}

	/**
	 * Return all registered WooCommerce shipping methods as an array of ID => Title.
	 *
	 * @return array
	 */
	public function wc_get_all_shipping_methods() {
		// Make sure WC is loaded.
		if ( ! class_exists( 'WC_Shipping' ) || ! WC()->shipping ) {
			return array();
		}

		// Load all shipping methods.
		return wp_list_pluck( WC()->shipping->get_shipping_methods(), 'method_title', 'id' );
	}
}

return new Advanced();
