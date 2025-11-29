<?php
/**
 * Shortcodes register class.
 *
 * @package ReallySimpleFreeShipping
 */

namespace RS_Free_Shipping\Shortcodes;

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
		require_once RS_FREE_SHIPPING_PLUGIN_DIR . 'includes/Shortcodes/class-progress-text-shortcode.php';
		require_once RS_FREE_SHIPPING_PLUGIN_DIR . 'includes/Shortcodes/class-progress-bar-shortcode.php';
	}
}
