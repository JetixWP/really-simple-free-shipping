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
		$this->label = __( 'Progress Bar', 'free-shipping-for-woocommerce' );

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
				'title' => esc_html__( 'Progress Bar', 'free-shipping-for-woocommerce' ),
			),
			array(
				'type' => 'checkbox',
				'id' => 'progress_bar_enabled',
				'title' => esc_html__( 'Enable Progress Bar', 'free-shipping-for-woocommerce' ),
				'desc' => esc_html__( 'Enable progress bar for free shipping.', 'free-shipping-for-woocommerce' ),
			),
			array(
				'type' => 'sectionend',
			),
			array(
				'type' => 'title',
				'title' => esc_html__( 'Design', 'free-shipping-for-woocommerce' ),
				'desc' => 'Set the style of the progress bar as per your theme/brand.',
			),
			array(
				'title' => esc_html__( 'Bar Background Color', 'free-shipping-for-woocommerce' ),
				'id'    => 'progress_bar_background_color',
				'type'  => 'color',
				'default' => '#f0f0f0',
			),
			array(
				'title' => esc_html__( 'Bar Progress Color', 'free-shipping-for-woocommerce' ),
				'id'    => 'progress_bar_progress_color',
				'type'  => 'color',
				'default' => '#000000',
			),
			array(
				'title' => esc_html__( 'Text/Content Color', 'free-shipping-for-woocommerce' ),
				'id'    => 'progress_bar_content_color',
				'type'  => 'color',
				'default' => '#000000',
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
