<?php
/**
 * Shortcodes register class.
 *
 * @package FSFW
 */

namespace FSFW\Shortcodes;

use FSFW\Options;

/**
 * Class Register_Shortcodes.
 */
class Register_Shortcodes {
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
		$this->register_includes();
	}

	/**
	 * Register includes.
	 */
	public function register_includes() {

		// Get options.
		$options = Options::get_instance();

		// Get progress text enabled.
		$progress_text_enabled = $options->get( 'progress_text_enabled', false );
		if ( $progress_text_enabled ) {
			require_once FSFW_PLUGIN_DIR . 'includes/Shortcodes/class-progress-text-shortcode.php';
		}

		// Get progress bar enabled.
		$progress_bar_enabled = $options->get( 'progress_bar_enabled', false );
		if ( $progress_bar_enabled ) {
			require_once FSFW_PLUGIN_DIR . 'includes/Shortcodes/class-progress-bar-shortcode.php';
		}
	}
}
