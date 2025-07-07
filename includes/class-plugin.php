<?php
/**
 * Main plugin class.
 *
 * @package FSFW
 */

namespace FSFW;

use FSFW\Settings\Register_Settings;
use FSFW\Shortcodes\Register_Shortcodes;
use FSFW\WooCommerce\Init_Woo;

/**
 * Class FSFW\Plugin.
 */
final class Plugin {
	/**
	 * Class instance.
	 *
	 * @var $instance
	 */
	protected static $instance;

	/**
	 * Options manager.
	 *
	 * @var Options
	 */
	public $options_manager;

	/**
	 * Settings Manager.
	 *
	 * @var Register_Settings;
	 */
	public $settings_manager;

	/**
	 * Shortcodes Manager.
	 *
	 * @var Register_Shortcodes;
	 */
	public $shortcodes_manager;

	/**
	 * WooCommerce Manager.
	 *
	 * @var Init_Woo;
	 */
	public $woocommerce_manager;

	/**
	 * Plugin constructor.
	 */
	public function __construct() {
		$this->includes();
		$this->register();
	}

	/**
	 * Get a class instance.
	 *
	 * @return Plugin
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
			/**
			 * FSFW loaded.
			 *
			 * Fires when FSFW is fully loaded and instantiated.
			 *
			 * @since 0.1.0
			 */
			do_action( 'fsfw_loaded' );
		}

		return self::$instance;
	}

	/**
	 * Registers plugin classes & translation.
	 *
	 * @return void
	 */
	public function register() {
		// Load translation.
		$this->load_plugin_textdomain();

		// Register Settings.
		$this->settings_manager = new Register_Settings();

		// Register WooCommerce.
		$this->woocommerce_manager = new Init_Woo();

		// Register Shortcodes.
		$this->shortcodes_manager = new Register_Shortcodes();

		// Register action links.
		add_filter( 'network_admin_plugin_action_links_' . FSFW_PLUGIN_BASE, array( $this, 'filter_plugin_action_links' ) );
		add_filter( 'plugin_action_links_' . FSFW_PLUGIN_BASE, array( $this, 'filter_plugin_action_links' ) );
	}

	/**
	 *
	 * Load translation domain & files.
	 *
	 * @return void
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain( 'rs-free-shipping-for-woo-premium', false, dirname( FSFW_PLUGIN_BASE ) . '/languages/' );
	}

	/**
	 * Include plugin files.
	 *
	 * @return void
	 */
	public function includes() {
		require_once FSFW_PLUGIN_DIR . 'includes/helpers.php';
		require_once FSFW_PLUGIN_DIR . 'includes/class-options.php';
		require_once FSFW_PLUGIN_DIR . 'includes/Settings/class-register-settings.php';
		require_once FSFW_PLUGIN_DIR . 'includes/WooCommerce/class-init-woo.php';
		require_once FSFW_PLUGIN_DIR . 'includes/Shortcodes/class-register-shortcodes.php';
	}

	/**
	 * Add settings link at plugins page action links.
	 *
	 * @param array $actions Action links.
	 *
	 * @return array
	 */
	public function filter_plugin_action_links( array $actions ) {
		$settings_url = admin_url( 'admin.php?page=rs-fsfw-settings' );

		return array_merge(
			array(
				'settings' => "<a href='{$settings_url}'>" . esc_html__( 'Settings', 'rs-free-shipping-for-woo-premium' ) . '</a>',
			),
			$actions
		);
	}
}
