<?php
/**
 * General Settings
 *
 * @package FSFW
 */

namespace FSFW\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * General.
 */
class General extends Settings_Page {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id    = 'general';
		$this->label = __( 'Selected Products', 'free-shipping-for-woocommerce' );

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

		// Assuming wc_get_products is available and working.
		$products_full = wc_get_products(
			array(
				'limit' => -1, // Get all products.
			)
		);

		$products_simple = array();

		if ( ! empty( $products_full ) ) {
			foreach ( $products_full as $product ) {
				if ( is_a( $product, 'WC_Product' ) ) {
					$products_simple[ $product->get_id() ] = '(type:' . esc_html( $product->get_type() ) . ') [id:' . esc_html( $product->get_id() ) . '] ' . esc_html( $product->get_name() );
				}
			}
		}

		$settings = array(
			array(
				'type' => 'title',
			),
			array(
				'title' => esc_html__( 'Products', 'free-shipping-for-woocommerce' ),
				'id'    => 'products',
				'type'  => 'multiselect',
				'options' => $products_simple,
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type' => 'title',
			),
			array(
				'title' => esc_html__( 'Free Shipping Label at Cart/Checkout', 'free-shipping-for-woocommerce' ),
				'id'    => 'free_shipping_label',
				'type'  => 'textarea',
				'default' => __( 'Free Shipping (Promo Item in Cart)', 'free-shipping-for-woocommerce' ),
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
}

return new General();
