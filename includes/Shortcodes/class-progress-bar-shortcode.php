<?php
/**
 * Progress Bar Shortcode class.
 *
 * @package ReallySimpleFreeShipping
 */

namespace RS_Free_Shipping\Shortcodes;

use RS_Free_Shipping\Options;
use function RS_Free_Shipping\WooCommerce\get_cart_total;
use function RS_Free_Shipping\WooCommerce\get_minimum_free_shipping_amount;
use function RS_Free_Shipping\WooCommerce\has_selected_products_in_cart_contents;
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
		add_shortcode( 'rs_free_shipping_progress_bar', array( $this, 'progress_bar_shortcode' ) );
		add_shortcode( 'rs_free_shipping_mini_progress_bar', array( $this, 'mini_progress_bar_shortcode' ) );
	}

	/**
	 * Check if any of the selected products are in the cart.
	 *
	 * @return bool
	 */
	public function has_selected_products_in_cart() {
		// Get options.
		$options = Options::get_instance();

		// Get cart.
		$cart = WC()->cart->get_cart();

		// Get selected products list (global, not per zone).
		$selected = $options->get( 'selected_products', array() );

		// Use helper function to check if selected products are in cart.
		return has_selected_products_in_cart_contents( $cart, $selected );
	}

	/**
	 * Render a progress bar.
	 *
	 * @param float $current_amount Amount in the cart so far.
	 * @param float $target_amount  Amount required to qualify for free shipping.
	 * @param bool  $force_target_reached Force target reached.
	 * @return string HTML for the progress bar, or empty string on invalid input.
	 */
	public static function render_progress_bar( $current_amount, $target_amount, $force_target_reached = false ) {
		// Nothing to do if the target is zero or negative.
		if ( $target_amount <= 0 ) {
			return '';
		}

		// Calculate percent complete, then clamp between 0 and 100.
		$percent = round( ( $current_amount / $target_amount ) * 100 );
		$percent = max( 0, min( 100, $percent ) );

		// Prepare attribute-safe values.
		$bar_class  = 'rs_free_shipping-progress-bar';
		if ( $percent >= 100 || $force_target_reached ) {
			$bar_class .= ' is-complete';
			$percent    = 100;
		}

		$width_attr = $percent . '%';

		// Build the markup.
		return sprintf(
			'<div class="%1$s"><div class="rs_free_shipping-progress-bar-inner" style="width:%2$s;"></div></div>',
			esc_attr( $bar_class ),
			esc_attr( $width_attr )
		);
	}

	/**
	 * Mini Progress Bar Shortcode.
	 *
	 * @param array $atts Attributes.
	 *
	 * @return string
	 */
	public function mini_progress_bar_shortcode( $atts ) {
		// Get options.
		$options = Options::get_instance();

		// Get progress bar enabled.
		$progress_bar_enabled = $options->get( 'progress_bar_enabled', false );
		if ( ! $progress_bar_enabled ) {
			return '';
		}

		// Get attributes.
		$atts = shortcode_atts(
			array(
				'additional_classes' => '',
			),
			$atts,
			'rs_free_shipping_mini_progress_bar'
		);

		// Get cart.
		$cart = WC()->cart->get_cart();

		$show_when_cart_is_empty = $options->get( 'progress_bar_show_if_empty_cart', true );

		// Bail if cart is empty.
		if ( empty( $cart ) && ! $show_when_cart_is_empty ) {
			return '';
		}

		// Progress bar.
		$progress_bar = '';

		// Goal reached flag.
		$goal_reached = false;

		// Check minimum order amount.
		$minimum_free_shipping_amount = get_minimum_free_shipping_amount();

		if ( $minimum_free_shipping_amount['minimum'] > 0 ) {
			$cart_value = get_cart_total( $options->get( 'calculation_cart_total_method', 'cart_subtotal' ) );

			// Placeholder variables.
			$goal_counter = $minimum_free_shipping_amount['minimum'] - $cart_value;
			$goal_total   = $minimum_free_shipping_amount['minimum'];
			$current_cart_total = $cart_value;

			if ( $cart_value >= $minimum_free_shipping_amount['minimum'] ) {
				$goal_reached = true;
			}
		}

		// Selected Products Method.
		$selected_products_method = $options->get( 'selected_products_method', 'selected-products-with-minimum' );

		if ( 'selected-products-without-minimum' === $selected_products_method ) {
			$goal_reached = $this->has_selected_products_in_cart();
		}

		$show_when_goal_reached = $options->get( 'progress_bar_show_when_goal_reached', true );

		if ( ! $show_when_goal_reached && $goal_reached ) {
			return '';
		}

		$progress_bar = '<div class="rs_free_shipping-mini-progress-bar ' . esc_attr( $atts['additional_classes'] ) . '"><div class="rs_free_shipping-progress-bar-wrapper">' . self::render_progress_bar( $current_cart_total, $goal_total, $goal_reached ) . '</div></div>';

		return $progress_bar;
	}

	/**
	 * Full Progress Bar Shortcode.
	 *
	 * @param array $atts Attributes.
	 *
	 * @return string
	 */
	public function progress_bar_shortcode( $atts ) {
		// Get options.
		$options = Options::get_instance();

		// Get progress bar enabled.
		$progress_bar_enabled = $options->get( 'progress_bar_enabled', false );
		if ( ! $progress_bar_enabled ) {
			return '';
		}

		// Get attributes.
		$atts = shortcode_atts(
			array(
				'additional_classes' => '',
			),
			$atts,
			'rs_free_shipping_progress_bar'
		);

		// Get cart.
		$cart = WC()->cart->get_cart();

		$show_when_cart_is_empty = $options->get( 'progress_bar_show_if_empty_cart', true );

		// Bail if cart is empty.
		if ( empty( $cart ) && ! $show_when_cart_is_empty ) {
			return '';
		}

		// Progress text.
		$progress_text = '';

		// Goal reached flag.
		$goal_reached = false;

		// Text/content to display.
		$goal_counter_content = $options->get( 'progress_bar_goal_counter_content', __( '{goal_counter} left for free-shipping goal!', 'really-simple-free-shipping' ) );
		$free_shipping_available_content = $options->get( 'progress_bar_free_shipping_available_content', __( 'Yayy! Free Shipping is now available!', 'really-simple-free-shipping' ) );

		// Check minimum order amount.
		$minimum_free_shipping_amount = get_minimum_free_shipping_amount();

		$goal_counter = 0;
		$current_cart_total = 0;
		$goal_total   = $minimum_free_shipping_amount['minimum'];

		if ( $minimum_free_shipping_amount['minimum'] > 0 ) {
			$cart_value = get_cart_total( $options->get( 'calculation_cart_total_method', 'cart_subtotal' ) );

			// Placeholder variables.
			$goal_counter = $minimum_free_shipping_amount['minimum'] - $cart_value;
			$goal_total   = $minimum_free_shipping_amount['minimum'];
			$current_cart_total = $cart_value;

			if ( $cart_value < $minimum_free_shipping_amount['minimum'] ) {

				// Replace placeholders.
				$goal_counter_content = str_replace( array( '{goal_counter}', '{goal_total}', '{current_cart_total}' ), array( wc_price( $goal_counter ), wc_price( $goal_total ), wc_price( $current_cart_total ) ), $goal_counter_content );

				$progress_text = $goal_counter_content;
			} elseif ( $cart_value >= $minimum_free_shipping_amount['minimum'] ) {
				$goal_reached = true;

				$free_shipping_available_content = str_replace( array( '{goal_counter}', '{goal_total}', '{current_cart_total}' ), array( wc_price( $goal_counter ), wc_price( $goal_total ), wc_price( $current_cart_total ) ), $free_shipping_available_content );

				$progress_text = $free_shipping_available_content;
			}
		}
		// Selected Products Method.
		$selected_products_method = $options->get( 'selected_products_method', 'selected-products-with-minimum' );

		if ( 'selected-products-without-minimum' === $selected_products_method ) {
			$goal_reached = $this->has_selected_products_in_cart();

			if ( $goal_reached ) {
				$progress_text = $free_shipping_available_content;
			}
		}

		$show_text = $options->get( 'progress_bar_show_text', true );

		if ( ! $show_text ) {
			$progress_text = '';
		}

		// Progress bar.
		$progress_bar = '<div class="rs_free_shipping-full-progress-bar ' . esc_attr( $atts['additional_classes'] ) . '"> <div class="rs_free_shipping-progress-bar-wrapper">';

		if ( ! empty( $progress_text ) ) {
			$progress_bar .= '<p class="rs_free_shipping-progress-text">' . $progress_text . '</p>';
		}

		$progress_bar .= self::render_progress_bar( $current_cart_total, $goal_total, $goal_reached ) . '</div></div>';

		$show_bar_when_goal_reached = $options->get( 'progress_bar_show_when_goal_reached', true );

		if ( ! $show_bar_when_goal_reached && $goal_reached ) {
			$progress_bar = '';
		}

		return $progress_bar;
	}
}

new Progress_Bar_Shortcode();
