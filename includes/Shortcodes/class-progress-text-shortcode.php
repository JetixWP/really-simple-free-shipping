<?php
/**
 * Progress Text Shortcode class.
 *
 * @package FSFW
 */

namespace FSFW\Shortcodes;

use FSFW\Options;
use function FSFW\WooCommerce\get_cart_total;
use function FSFW\WooCommerce\get_minimum_free_shipping_amount;
use function WC;
use function wc_price;
use function FSFW\get_allowed_html;

/**
 * Class Progress_Text_Shortcode.
 */
class Progress_Text_Shortcode {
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
		add_shortcode( 'fsfw_progress_text', array( $this, 'progress_text_shortcode' ) );
	}

	/**
	 * Progress Text Shortcode.
	 *
	 * @param array $atts Attributes.
	 *
	 * @return string
	 */
	public function progress_text_shortcode( $atts ) {
		// Get options.
		$options = Options::get_instance();

		// Get progress text enabled.
		$progress_text_enabled = $options->get( 'progress_text_enabled', false );
		if ( ! $progress_text_enabled ) {
			return '';
		}

		// Get cart.
		$cart = WC()->cart->get_cart();

		$show_when_cart_is_empty = $options->get( 'progress_text_show_if_empty_cart', true );

		// Bail if cart is empty.
		if ( empty( $cart ) && ! $show_when_cart_is_empty ) {
			return '';
		}

		// Progress text.
		$progress_text = '';

		// Goal reached flag.
		$goal_reached = false;

		// Text/content to display.
		$goal_counter_content = $options->get( 'progress_text_goal_counter_content', __( '{goal_counter} left for free-shipping goal!', 'rs-free-shipping-for-woo-premium' ) );
		$free_shipping_available_content = $options->get( 'progress_text_free_shipping_available_content', __( 'Yayy! Free Shipping is now available!', 'rs-free-shipping-for-woo-premium' ) );

		// Check minimum order amount.
		$minimum_free_shipping_amount = get_minimum_free_shipping_amount();

		if ( $minimum_free_shipping_amount['minimum'] > 0 ) {
			$cart_value = get_cart_total( $options->get( 'calculation_cart_total_method', 'cart_subtotal' ) );

			// Placeholder variables.
			$goal_counter = $minimum_free_shipping_amount['minimum'] - $cart_value;
			$goal_total   = $minimum_free_shipping_amount['minimum'];
			$current_cart_total = $cart_value;

			if ( $cart_value < $minimum_free_shipping_amount['minimum'] ) {

				// Replace placeholders.
				$goal_counter_content = str_replace( array( '{goal_counter}', '{goal_total}', '{current_cart_total}' ), array( wc_price( $goal_counter ), wc_price( $goal_total ), wc_price( $current_cart_total ) ), $goal_counter_content );

				if ( str_contains( $goal_counter_content, '{progress_bar}' ) ) {
					$goal_counter_content = str_replace( '{progress_bar}', do_shortcode( '[fsfw_mini_progress_bar]' ), $goal_counter_content );
				}

				$progress_text = $goal_counter_content;
			} elseif ( $cart_value >= $minimum_free_shipping_amount['minimum'] ) {
				$goal_reached = true;

				$free_shipping_available_content = str_replace( array( '{goal_counter}', '{goal_total}', '{current_cart_total}' ), array( wc_price( $goal_counter ), wc_price( $goal_total ), wc_price( $current_cart_total ) ), $free_shipping_available_content );

				if ( str_contains( $free_shipping_available_content, '{progress_bar}' ) ) {
					$free_shipping_available_content = str_replace( '{progress_bar}', do_shortcode( '[fsfw_mini_progress_bar]' ), $free_shipping_available_content );
				}

				$progress_text = $free_shipping_available_content;
			}
		}
		// Selected Products Method.
		$selected_products_method = $options->get( 'selected_products_method', 'selected-products-with-minimum' );

		if ( 'selected-products-without-minimum' === $selected_products_method ) {
			// Get selected products list (global, not per zone).
			$selected = $options->get( 'selected_products', array() );

			if ( empty( $selected ) || ! is_array( $selected ) ) {
				return $progress_text;
			}

			$selected = array_map( 'intval', $selected );

			// Bail if none of the selected items are in the cart.
			$found = false;
			foreach ( $cart as $item ) {
				$pid = isset( $item['product_id'] ) ? intval( $item['product_id'] ) : 0;
				if ( in_array( $pid, $selected, true ) ) {
					$found = true;
					break;
				}
			}

			// Show free shipping available content if any of the selected items are in the cart.
			if ( $found ) {
				$goal_reached = true;
				$progress_text = $free_shipping_available_content;
			}
		}

		$show_when_goal_reached = $options->get( 'progress_text_show_when_goal_reached', true );
		if ( ! $show_when_goal_reached && $goal_reached ) {
			$progress_text = '';
		}

		$allowed_html = get_allowed_html();

		return '<div class="fsfw-progress-text"><p>' . wp_kses( $progress_text, $allowed_html ) . '</p></div>';
	}
}

new Progress_Text_Shortcode();
