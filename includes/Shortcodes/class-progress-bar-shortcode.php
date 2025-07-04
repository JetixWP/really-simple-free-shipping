<?php
/**
 * Progress Bar Shortcode class.
 *
 * @package FSFW
 */

namespace FSFW\Shortcodes;

use FSFW\Options;
use function FSFW\WooCommerce\get_cart_total;
use function FSFW\WooCommerce\get_minimum_free_shipping_amount;
use function WC;
use function wc_price;

/**
 * Class Progress_Bar_Shortcode.
 */
class Progress_Bar_Shortcode {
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

		$this->setup_hooks();
	}

	/**
	 * Setup hooks.
	 */
	public function setup_hooks() {
		add_shortcode( 'fsfw_progress_bar', array( $this, 'progress_bar_shortcode' ) );
	}

	/**
	 * Progress Bar Shortcode.
	 *
	 * @param array $atts Attributes.
	 *
	 * @return string
	 */
	public function progress_bar_shortcode( $atts ) {
		// Get options.
		$options = Options::get_instance();

		return '<div class="fsfw-progress-bar"><p>' . wp_kses_post( $options->get( 'progress_bar_content', __( 'Free Shipping', 'free-shipping-for-woocommerce' ) ) ) . '</p></div>';
	}
}

new Progress_Bar_Shortcode();
