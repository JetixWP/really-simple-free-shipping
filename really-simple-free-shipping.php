<?php
/**
 * Plugin Name: Really Simple Free Shipping
 * Plugin URI:  https://github.com/JetixWP/really-simple-free-shipping
 * Description: Set up free shipping for multiple or specific products in WooCommerce.
 * Version:     1.0.0
 * Author:      JetixWP Plugins
 * Author URI:  https://jetixwp.com
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: really-simple-free-shipping
 * Domain Path: /languages/
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Requires Plugins: woocommerce
 *
 * @package ReallySimpleFreeShipping
 */

defined( 'ABSPATH' ) || exit;

define( 'RS_FREE_SHIPPING_VERSION', '1.0.0' );
define( 'RS_FREE_SHIPPING_PLUGIN_FILE', __FILE__ );
define( 'RS_FREE_SHIPPING_PLUGIN_URL', plugin_dir_url( RS_FREE_SHIPPING_PLUGIN_FILE ) );
define( 'RS_FREE_SHIPPING_PLUGIN_DIR', plugin_dir_path( RS_FREE_SHIPPING_PLUGIN_FILE ) );
define( 'RS_FREE_SHIPPING_PLUGIN_BASE', plugin_basename( RS_FREE_SHIPPING_PLUGIN_FILE ) );
define( 'RS_FREE_SHIPPING_PLUGIN_PRO_URL', '' );

/**
 * Shows notice when Woo failed to load.
 */
function rs_fsfw_woo_fail_load() {
	$screen = get_current_screen();
	if ( isset( $screen->parent_file ) && 'plugins.php' === $screen->parent_file && 'update' === $screen->id ) {
		return;
	}

	$plugin = 'woocommerce/woocommerce.php';

	// Shows notice when Woo failed to load.
	if ( _is_woocommerce_installed() ) {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$activation_url = wp_nonce_url( 'plugins.php?action=activate&amp;plugin=' . $plugin . '&amp;plugin_status=all&amp;paged=1&amp;s', 'activate-plugin_' . $plugin );

		$message  = '<p>' . __( 'Free Shipping for WooCommerce is not working because you need to activate the WooCommerce plugin.', 'really-simple-free-shipping' ) . '</p>';
		$message .= '<p>' . sprintf( '<a href="%s" class="button-primary">%s</a>', $activation_url, __( 'Activate WooCommerce Now', 'really-simple-free-shipping' ) ) . '</p>';
	} else {
		if ( ! current_user_can( 'install_plugins' ) ) {
			return;
		}

		$install_url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=woocommerce' ), 'install-plugin_woocommerce' );

		$message  = '<p>' . __( 'Free Shipping for WooCommerce is not working because you need to install the WooCommerce plugin.', 'really-simple-free-shipping' ) . '</p>';
		$message .= '<p>' . sprintf( '<a href="%s" class="button-primary">%s</a>', $install_url, __( 'Install WooCommerce Now', 'really-simple-free-shipping' ) ) . '</p>';
	}

	echo '<div class="error"><p>' . wp_kses_post( $message ) . '</p></div>';
}


/**
 * Fire up plugin instance.
 */
add_action(
	'plugins_loaded',
	static function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', 'rs_fsfw_woo_fail_load' );
			return;
		}

		require_once RS_FREE_SHIPPING_PLUGIN_DIR . 'includes/class-plugin.php';

		// Main instance.
		\RS_Free_Shipping\Plugin::get_instance();
	}
);


if ( ! function_exists( '_is_woocommerce_installed' ) ) {
	/**
	 * Check if WooCommerce is installed.
	 *
	 * @return bool
	 */
	function _is_woocommerce_installed() {
		$installed_plugins = get_plugins();

		return isset( $installed_plugins['woocommerce/woocommerce.php'] );
	}
}
