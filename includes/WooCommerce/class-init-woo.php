<?php
/**
 * WooCommerce init class.
 *
 * @package ReallySimpleFreeShipping
 */

namespace RS_Free_Shipping\WooCommerce;

use RS_Free_Shipping\Options;
use RS_Free_Shipping\WooCommerce\Shipping\WC_Free_Shipping_Selected_Products;

/**
 * Class Init_Woo.
 */
class Init_Woo {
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
		// WooCommerce compatibility.
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		$this->register_includes();

		$this->setup_hooks();
	}

	/**
	 * Register includes.
	 */
	public function register_includes() {
		// Helper functions.
		require_once RS_FREE_SHIPPING_PLUGIN_DIR . 'includes/WooCommerce/helper-functions.php';

		// Front-end classes.
		require_once RS_FREE_SHIPPING_PLUGIN_DIR . 'includes/WooCommerce/Front/class-progress-bar.php';
	}

	/**
	 * Setup hooks.
	 */
	public function setup_hooks() {
		add_action( 'woocommerce_shipping_init', array( $this, 'add_shipping_method' ) );
		add_filter( 'woocommerce_shipping_methods', array( $this, 'register_shipping_method' ) );

		// Filter shipping rates.
		add_filter( 'woocommerce_package_rates', array( $this, 'only_show_filtered_rates' ), 100, 2 );

		// Invalidate product cache when products are modified.
		add_action( 'save_post_product', array( $this, 'invalidate_products_cache' ) );
		add_action( 'delete_post', array( $this, 'invalidate_products_cache' ) );
		add_action( 'woocommerce_product_set_stock', array( $this, 'invalidate_products_cache' ) );
	}

	/**
	 * Invalidate products cache when products are modified.
	 *
	 * @return void
	 */
	public function invalidate_products_cache() {
		delete_transient( 'rs_free_shipping_products_cache_full' );
	}

	/**
	 * Register shipping method.
	 *
	 * @param array $methods Methods.
	 *
	 * @return array
	 */
	public function register_shipping_method( $methods ) {
		$methods[ WC_Free_Shipping_Selected_Products::ID ] = WC_Free_Shipping_Selected_Products::class;
		return $methods;
	}

	/**
	 * Add shipping method.
	 */
	public function add_shipping_method() {
		require_once RS_FREE_SHIPPING_PLUGIN_DIR . 'includes/WooCommerce/Shipping/class-wc-free-shipping-selected-products.php';
	}

	/**
	 * If our free shipping method returns a rate, drop every other rate except allowed.
	 *
	 * @param  array $rates   Array of WC_Shipping_Rate objects, keyed by rate ID.
	 * @param  array $package Package data.
	 * @return array          Filtered rates.
	 */
	public function only_show_filtered_rates( $rates, $package ) {
		$options = Options::get_instance();

		if ( $options->has( 'calculation_hide_other_shipping_methods' ) && ! $options->get( 'calculation_hide_other_shipping_methods' ) ) {
			return $rates;
		}

		$show_methods = $options->get( 'calculation_show_shipping_methods', array( 'free_shipping', 'rs_free_shipping_free_selected_products' ) );

		$allowed_rates  = array();

		// Find any rates belonging to allowed list of methods.
		foreach ( $rates as $rate_id => $rate ) {
			// Check if the rate belongs to our method.
			if ( isset( $rate->method_id ) && in_array( $rate->method_id, $show_methods, true ) ) {
				$allowed_rates[ $rate_id ] = $rate;
			}
		}

		// Even if we found at least one free rate, return that.
		if ( ! empty( $allowed_rates ) ) {
			return $allowed_rates;
		}

		// Otherwise, leave all rates intact.
		return $rates;
	}
}
