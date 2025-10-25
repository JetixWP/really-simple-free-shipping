<?php
/**
 * Plugin Name: Really Simple Free Shipping for WooCommerce
 * Plugin URI:  https://jetixwp.com/plugins/rs-free-shipping-for-woocommerce
 * Description: Set up free shipping for multiple or specific products in WooCommerce.
 * Version:     0.2.0
 * Author:      JetixWP Plugins
 * Author URI:  https://jetixwp.com
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: rs-free-shipping-for-woo-premium
 * Domain Path: /languages/
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Requires Plugins: woocommerce
 *
 * @package FSFW
 */

defined( 'ABSPATH' ) || exit;

define( 'FSFW_VERSION', '0.2.0' );
define( 'FSFW_PLUGIN_FILE', __FILE__ );
define( 'FSFW_PLUGIN_URL', plugin_dir_url( FSFW_PLUGIN_FILE ) );
define( 'FSFW_PLUGIN_DIR', plugin_dir_path( FSFW_PLUGIN_FILE ) );
define( 'FSFW_PLUGIN_BASE', plugin_basename( FSFW_PLUGIN_FILE ) );
define( 'FSFW_PLUGIN_PRO_URL', '' );

// Load dependencies.
$vendor_file = __DIR__ . '/vendor/autoload.php';

if ( is_readable( $vendor_file ) ) {
	require_once $vendor_file;
}

if ( ! function_exists( 'rs_fsfw_fs' ) ) {
	// Create a helper function for easy SDK access.
	function rs_fsfw_fs() {
		global $rs_fsfw_fs;

		if ( ! isset( $rs_fsfw_fs ) ) {
			// Include Freemius SDK.
			// SDK is auto-loaded through composer
			$fsfw_fs = fs_dynamic_init(
				array(
					'id'               => '18642',
					'slug'             => 'rs-free-shipping-for-woocommerce',
					'premium_slug'     => 'rs-free-shipping-for-woocommerce-premium',
					'type'             => 'plugin',
					'public_key'       => 'pk_56e5e0b8447887e50c1c46911d8e5',
					'is_premium'       => true,
					'is_premium_only'  => true,
					'has_addons'       => false,
					'has_paid_plans'   => true,
					'is_org_compliant' => false,
					'menu'             => array(
						'slug'    => 'rs-fsfw-settings',
						'support' => false,
						'contact' => false,
						'account' => false,
						'pricing'   => false,
						'parent'  => array(
							'slug' => 'jetixwp',
						),
					),
				),
			);
		}

		return $rs_fsfw_fs;
	}

	// Init Freemius.
	rs_fsfw_fs();
	// Signal that SDK was initiated.
	do_action( 'rs_fsfw_fs_loaded' );
}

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

		$message  = '<p>' . __( 'Free Shipping for WooCommerce is not working because you need to activate the WooCommerce plugin.', 'rs-free-shipping-for-woo-premium' ) . '</p>';
		$message .= '<p>' . sprintf( '<a href="%s" class="button-primary">%s</a>', $activation_url, __( 'Activate WooCommerce Now', 'rs-free-shipping-for-woo-premium' ) ) . '</p>';
	} else {
		if ( ! current_user_can( 'install_plugins' ) ) {
			return;
		}

		$install_url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=woocommerce' ), 'install-plugin_woocommerce' );

		$message  = '<p>' . __( 'Free Shipping for WooCommerce is not working because you need to install the WooCommerce plugin.', 'rs-free-shipping-for-woo-premium' ) . '</p>';
		$message .= '<p>' . sprintf( '<a href="%s" class="button-primary">%s</a>', $install_url, __( 'Install WooCommerce Now', 'rs-free-shipping-for-woo-premium' ) ) . '</p>';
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

		require_once FSFW_PLUGIN_DIR . 'includes/class-plugin.php';

		// Main instance.
		\FSFW\Plugin::get_instance();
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
