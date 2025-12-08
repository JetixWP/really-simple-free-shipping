<?php
/**
 * Progress Bar class.
 *
 * @package ReallySimpleFreeShipping
 */

namespace RS_Free_Shipping\WooCommerce\Front;

use RS_Free_Shipping\Options;
use function RS_Free_Shipping\get_allowed_html;
use function RS_Free_Shipping\get_asset_version;

/**
 * Class Progress_Bar.
 */
class Progress_Bar {

	/**
	 * Plugin constructor.
	 */
	public function __construct() {
		$this->setup_hooks();
	}

	/**
	 * Setup hooks.
	 */
	public function setup_hooks() {
		$options = Options::get_instance();

		if ( ! $options->get( 'progress_bar_enabled', false ) ) {
			return;
		}

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 20 );

		if ( ! $options->get( 'progress_bar_show_globally', true ) ) {
			return;
		}

		add_action( 'wp_footer', array( $this, 'render' ) );

		// Custom AJAX.
		add_action( 'wp_ajax_rs_free_shipping_get_progress_bar', array( $this, 'rs_free_shipping_get_progress_bar' ) );
		add_action( 'wp_ajax_nopriv_rs_free_shipping_get_progress_bar', array( $this, 'rs_free_shipping_get_progress_bar' ) );

		// Fragments.
		add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'rs_free_shipping_progress_bar_fragments' ) );
	}

	/**
	 * Add our progress bar wrapper to the list of cart fragments to refresh.
	 *
	 * @param  array $fragments Existing fragments.
	 * @return array            Modified fragments.
	 */
	public function rs_free_shipping_progress_bar_fragments( $fragments ) {
		// Output the exact HTML container you have on your pages
		// wrapping the [rs_free_shipping_progress_bar] shortcode.
		ob_start();
		?>
		<div class="rs_free_shipping-full-progress-bar-container">
				<?php echo do_shortcode( '[rs_free_shipping_progress_bar additional_classes="global"]' ); ?>
		</div>
		<?php
		$fragments['div.rs_free_shipping-full-progress-bar-container'] = ob_get_clean();
		return $fragments;
	}

	/**
	 * Get progress bar.
	 */
	public function rs_free_shipping_get_progress_bar() {
		// Verify nonce for CSRF protection. Works for both logged-in and non-logged-in users.
		if ( ! isset( $_POST['_ajax_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_ajax_nonce'] ) ), 'rs_free_shipping_progress_bar' ) ) {
			wp_die( esc_html__( 'Security check failed', 'really-simple-free-shipping' ), 400 );
		}

		ob_start();
		?>
		<div class="rs_free_shipping-full-progress-bar-container">
			<?php echo do_shortcode( '[rs_free_shipping_progress_bar additional_classes="global"]' ); ?>
		</div>
		<?php
		$output = ob_get_clean();

		$allowed_html = get_allowed_html();

		echo wp_kses( $output, $allowed_html );
		wp_die();
	}

	/**
	 * Render progress bar.
	 */
	public function render() {
		?>
		<div class="rs_free_shipping-full-progress-bar-container">
			<?php echo do_shortcode( '[rs_free_shipping_progress_bar additional_classes="global"]' ); ?>
		</div>
		<?php
	}

	/**
	 * Enqueue styles.
	 */
	public function enqueue_styles() {
		$options = Options::get_instance();

		// Styles.
		wp_register_style( 'rs_free_shipping-progress-bar', false, array(), RS_FREE_SHIPPING_VERSION );

		wp_enqueue_style( 'rs_free_shipping-progress-bar' );

		wp_add_inline_style( 'rs_free_shipping-progress-bar', wp_kses_post( $this->get_front_styles() ) );

		if ( ! $options->get( 'progress_bar_show_globally', true ) ) {
			return;
		}

		// Scripts.
		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_script( 'wc-cart-fragments' );
		}

		wp_enqueue_script(
			'rs_free_shipping-progress-bar-updater',
			RS_FREE_SHIPPING_PLUGIN_URL . 'assets/js/progress-bar-updater.js',
			array( 'jquery' ),
			get_asset_version( RS_FREE_SHIPPING_PLUGIN_DIR . 'assets/js/progress-bar-updater.js' ),
			true
		);
		wp_localize_script(
			'rs_free_shipping-progress-bar-updater',
			'rs_free_shipping_pb',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'rs_free_shipping_progress_bar' ),
			)
		);
	}

	/**
	 * Get front styles.
	 *
	 * @return string
	 */
	public function get_front_styles() {
		// Get options.
		$options = Options::get_instance();

		// Get progress bar enabled.
		$progress_bar_enabled = $options->get( 'progress_bar_enabled', false );
		if ( ! $progress_bar_enabled ) {
			return '';
		}

		$bar_background_color = $options->get( 'progress_bar_background_color', '#f0f0f0' );
		$bar_progress_color   = $options->get( 'progress_bar_progress_color', '#000000' );
		$bar_content_color    = $options->get( 'progress_bar_content_color', '#000000' );

		$styles = '';

		// Global.
		$styles .= '.rs_free_shipping-full-progress-bar.global, .rs_free_shipping-mini-progress-bar.global { 
									position: fixed;
									bottom: 0;
									left: 0;
									right: 0;
									width: 100%;
									background-color: #fff;
									border-top: 1px solid #ccc;
									z-index: 9999;
								}';

		$styles .= '.rs_free_shipping-full-progress-bar.global .rs_free_shipping-progress-bar-wrapper, 
								.rs_free_shipping-mini-progress-bar.global .rs_free_shipping-progress-bar-wrapper {
									padding: 20px;
								}';

		// Inline.
		$styles .= '.rs_free_shipping-full-progress-bar, .rs_free_shipping-mini-progress-bar { 
									width: 100%;
								}';

		$styles .= '.rs_free_shipping-full-progress-bar .rs_free_shipping-progress-bar, 
								.rs_free_shipping-mini-progress-bar .rs_free_shipping-progress-bar { 
									background-color: ' . esc_html( $bar_background_color ) . ';
									width: 100%;
									height: 20px;
								}';

		$styles .= '.rs_free_shipping-full-progress-bar .rs_free_shipping-progress-bar-inner, 
								.rs_free_shipping-mini-progress-bar .rs_free_shipping-progress-bar-inner { 
									background-color: ' . esc_html( $bar_progress_color ) . ';
									height: 20px;
								}';

		$styles .= '.rs_free_shipping-full-progress-bar .rs_free_shipping-progress-text, 
								.rs_free_shipping-mini-progress-bar .rs_free_shipping-progress-text { 
									color: ' . esc_html( $bar_content_color ) . '; 
								}';

		$styles .= '.rs_free_shipping-full-progress-bar .rs_free_shipping-progress-text .amount, 
									.rs_free_shipping-mini-progress-bar .rs_free_shipping-progress-text .amount { 
									font-weight: 500;
								}';

		return $styles;
	}

	/**
	 * Add our progress bar wrapper to the list of cart fragments to refresh.
	 *
	 * @param  array $fragments Existing fragments.
	 * @return array            Modified fragments.
	 */
	public function rs_free_shipping_full_progress_bar_fragments( $fragments ) {
		return $fragments;
	}
}

new Progress_Bar();
