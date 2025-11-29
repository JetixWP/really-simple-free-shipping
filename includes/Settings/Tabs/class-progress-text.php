<?php
/**
 * Free Shipping Progress Text Settings
 *
 * @package ReallySimpleFreeShipping
 */

namespace RS_Free_Shipping\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * ProgressText.
 */
class ProgressText extends Settings_Page {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id    = 'progress-text';
		$this->label = __( 'Progress Text', 'really-simple-free-shipping' );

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
				'title' => esc_html__( 'Progress Text', 'really-simple-free-shipping' ),
			),
			array(
				'type' => 'checkbox',
				'id' => 'progress_text_enabled',
				'title' => esc_html__( 'Enable Progress Text', 'really-simple-free-shipping' ),
				'desc' => esc_html__( 'Enable progress text for free shipping.', 'really-simple-free-shipping' ),
			),
			array(
				'type' => 'code',
				'id'   => 'progress_text_shortcode',
				'title' => esc_html__( 'Shortcode', 'really-simple-free-shipping' ),
				'value' => '[rs_free_shipping_progress_text]',
				'has_copy' => true,
				'disabled' => true,
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type' => 'title',
				'title' => esc_html__( 'Notice Content', 'really-simple-free-shipping' ),
				'desc'  => 'Placeholders available in all of the fields below: <br> 
				{goal_counter} - Shows the amount left to reach the free shipping goal.<br>
				{goal_counter_percentage} - Shows the percentage reached of the free shipping goal.<br>
				{goal_total} - Shows the total goal for free shipping.<br>
				{progress_bar} - Shows the progress bar.
				',
			),
			array(
				'title'   => esc_html__( 'Goal Counter Content', 'really-simple-free-shipping' ),
				'id'      => 'progress_text_goal_counter_content',
				'type'    => 'textarea',
				'default' => __( '{goal_counter} left for free-shipping goal!', 'really-simple-free-shipping' ),
			),
			array(
				'title'   => esc_html__( 'Free Shipping Available Content', 'really-simple-free-shipping' ),
				'id'      => 'progress_text_free_shipping_available_content',
				'type'    => 'textarea',
				'default' => __( 'Yayy! Free Shipping is now available!', 'really-simple-free-shipping' ),
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type'    => 'title',
				'title'   => esc_html__( 'Toggles', 'really-simple-free-shipping' ),
			),
			array(
				'type'    => 'checkbox',
				'id'      => 'progress_text_show_if_empty_cart',
				'title'   => esc_html__( 'Show when Cart is Empty', 'really-simple-free-shipping' ),
				'desc'    => esc_html__( 'Show progress text even if cart is empty.', 'really-simple-free-shipping' ),
				'default' => true,
			),
			array(
				'type'    => 'checkbox',
				'id'      => 'progress_text_show_when_goal_reached',
				'title'   => esc_html__( 'Show when Goal is Reached', 'really-simple-free-shipping' ),
				'desc'    => esc_html__( 'Show progress text even after free shipping is available.', 'really-simple-free-shipping' ),
				'default' => true,
			),
			array(
				'type' => 'sectionend',
			),
		);

		$settings = apply_filters(
			'rs_free_shipping_general_settings',
			$settings
		);

		return apply_filters( 'rs_free_shipping_get_settings_' . $this->id, $settings );
	}

	/**
	 * Save settings.
	 */
	public function save() {
		global $current_section;

		$settings = $this->get_settings( $current_section );

		Admin_Settings::save_fields( $settings );
		if ( $current_section ) {
			do_action( 'rs_free_shipping_update_options_' . $this->id . '_' . $current_section );
		}
	}
}

return new ProgressText();
