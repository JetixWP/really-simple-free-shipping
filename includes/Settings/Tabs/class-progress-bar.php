<?php
/**
 * ProgressBar Settings
 *
 * @package FSFW
 */

namespace FSFW\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * ProgressBar.
 */
class ProgressBar extends Settings_Page {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id    = 'progress-bar';
		$this->label = __( 'Progress Bar', 'rs-free-shipping-for-woo-premium' );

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

		$settings = array(
			array(
				'type' => 'title',
				'title' => esc_html__( 'Progress Bar', 'rs-free-shipping-for-woo-premium' ),
			),
			array(
				'type' => 'checkbox',
				'id' => 'progress_bar_enabled',
				'title' => esc_html__( 'Enable Progress Bar', 'rs-free-shipping-for-woo-premium' ),
				'desc' => esc_html__( 'Enable progress bar for free shipping.', 'rs-free-shipping-for-woo-premium' ),
			),
			array(
				'type' => 'code',
				'id'   => 'progress_bar_shortcode',
				'title' => esc_html__( 'Shortcode', 'rs-free-shipping-for-woo-premium' ),
				'value' => '[fsfw_progress_bar]',
				'has_copy' => true,
				'disabled' => true,
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type' => 'title',
				'title' => esc_html__( 'Design', 'rs-free-shipping-for-woo-premium' ),
				'desc' => 'Set the style of the progress bar as per your theme/brand.',
			),
			array(
				'title' => esc_html__( 'Bar Background Color', 'rs-free-shipping-for-woo-premium' ),
				'id'    => 'progress_bar_background_color',
				'type'  => 'color',
				'default' => '#f0f0f0',
			),
			array(
				'title' => esc_html__( 'Bar Progress Color', 'rs-free-shipping-for-woo-premium' ),
				'id'    => 'progress_bar_progress_color',
				'type'  => 'color',
				'default' => '#000000',
			),
			array(
				'title' => esc_html__( 'Text/Content Color', 'rs-free-shipping-for-woo-premium' ),
				'id'    => 'progress_bar_content_color',
				'type'  => 'color',
				'default' => '#000000',
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type' => 'title',
				'title' => esc_html__( 'Progress Bar Content', 'rs-free-shipping-for-woo-premium' ),
				'desc'  => 'Placeholders available in all of the fields below: <br> 
				{goal_counter} - Shows the amount left to reach the free shipping goal.<br>
				{goal_counter_percentage} - Shows the percentage reached of the free shipping goal.<br>
				{goal_total} - Shows the total goal for free shipping.
				',
			),
			array(
				'title'   => esc_html__( 'Goal Counter Content', 'rs-free-shipping-for-woo-premium' ),
				'id'      => 'progress_bar_goal_counter_content',
				'type'    => 'textarea',
				'default' => __( '{goal_counter} left for free-shipping goal!', 'rs-free-shipping-for-woo-premium' ),
			),
			array(
				'title'   => esc_html__( 'Free Shipping Available Content', 'rs-free-shipping-for-woo-premium' ),
				'id'      => 'progress_bar_free_shipping_available_content',
				'type'    => 'textarea',
				'default' => __( 'Yayy! Free Shipping is now available!', 'rs-free-shipping-for-woo-premium' ),
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type' => 'title',
				'title' => esc_html__( 'Toggles', 'rs-free-shipping-for-woo-premium' ),
			),
			array(
				'type' => 'checkbox',
				'id' => 'progress_bar_show_globally',
				'title' => esc_html__( 'Show Sticky Progress Bar', 'rs-free-shipping-for-woo-premium' ),
				'desc' => esc_html__( 'Show the sticky progress bar globally.', 'rs-free-shipping-for-woo-premium' ),
				'default' => true,
			),
			array(
				'type' => 'checkbox',
				'id' => 'progress_bar_show_if_empty_cart',
				'title' => esc_html__( 'Show Bar When Cart is Empty', 'rs-free-shipping-for-woo-premium' ),
				'desc' => esc_html__( 'Show progress bar when cart is empty.', 'rs-free-shipping-for-woo-premium' ),
				'default' => false,
			),
			array(
				'type' => 'checkbox',
				'id' => 'progress_bar_show_when_goal_reached',
				'title' => esc_html__( 'Show Bar When Goal is Reached', 'rs-free-shipping-for-woo-premium' ),
				'desc' => esc_html__( 'Show progress bar when goal is reached.', 'rs-free-shipping-for-woo-premium' ),
				'default' => true,
			),
			array(
				'type' => 'checkbox',
				'id' => 'progress_bar_show_text',
				'title' => esc_html__( 'Show Text at Progress Bar', 'rs-free-shipping-for-woo-premium' ),
				'desc' => esc_html__( 'Show text at progress bar.', 'rs-free-shipping-for-woo-premium' ),
				'default' => true,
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

return new ProgressBar();
