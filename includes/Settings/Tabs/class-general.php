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
		$this->label = __( 'Selected Products', 'rs-free-shipping-for-woo-premium' );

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

		// Use transient cache for products list (expires in 6 hours).
		// This prevents excessive database queries on every settings page load.
		$cache_key = 'fsfw_products_cache_full';
		$cache_time = 6 * HOUR_IN_SECONDS;

		$products_simple = get_transient( $cache_key );

		if ( false === $products_simple ) {
			// Fetch all products for the multiselect field.
			// Note: On sites with 100k+ products, this will still load into memory,
			// but caching reduces the frequency from every page load to once per cache period.
			$products_full = wc_get_products(
				array(
					'limit' => -1,
					'orderby' => 'title',
					'order' => 'ASC',
				)
			);

			$products_simple = array();

			if ( ! empty( $products_full ) ) {
				foreach ( $products_full as $product ) {
					if ( is_a( $product, 'WC_Product' ) ) {
						$products_simple[ $product->get_id() ] = '(type:' . esc_html( $product->get_type() ) . ') [id:' . esc_html( $product->get_id() ) . '] ' . wp_kses( $product->get_name(), array() );
					}
				}
			}

			// Cache results for 6 hours to reduce database load.
			set_transient( $cache_key, $products_simple, $cache_time );
		}

		$settings = array(
			array(
				'type' => 'title',
				'title' => esc_html__( 'Selected Products', 'rs-free-shipping-for-woo-premium' ),
				'desc' => 'Selected Products requires "Free Shipping - Selected Products" shipping method to be added in your WooCommerce > Shipping > Shipping Zones.',
			),
			array(
				'title'   => esc_html__( 'Method', 'rs-free-shipping-for-woo-premium' ),
				'id'      => 'selected_products_method',
				'type'    => 'radio',
				'default' => 'selected-products-with-minimum',
				'desc'    => esc_html__(
					'Minimum cart value can bet set via two places either the "Free Shipping - Selected Products" shipping method inside Shipping Zones or here via "Calculation" tab > "Override Min Cart Value".',
					'rs-free-shipping-for-woo-premium'
				),
				'options' => array(
					'selected-products-with-minimum' => esc_html__(
						'Selected Products with Minimum Cart Value',
						'rs-free-shipping-for-woo-premium'
					),
					'selected-products-without-minimum' => esc_html__(
						'Selected Products without Minimum Cart Value',
						'rs-free-shipping-for-woo-premium'
					),
				),
			),
			array(
				'title' => esc_html__( 'Products', 'rs-free-shipping-for-woo-premium' ),
				'id'    => 'selected_products',
				'type'  => 'multiselect',
				'options' => $products_simple,
				'class' => 'selected-products',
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
