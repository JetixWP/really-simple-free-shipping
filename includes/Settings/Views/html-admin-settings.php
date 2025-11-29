<?php
/**
 * Admin View: Settings
 *
 * @package ReallySimpleFreeShipping
 */

namespace RS_Free_Shipping\Settings\Views;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tab_exists        = isset( $tabs[ $current_tab ] ) || has_action( 'rs_free_shipping_sections_' . $current_tab ) || has_action( 'rs_free_shipping_settings_' . $current_tab ) || has_action( 'rs_free_shipping_settings_tabs_' . $current_tab );
$current_tab_label = isset( $tabs[ $current_tab ] ) ? $tabs[ $current_tab ] : '';

if ( ! $tab_exists ) {
	wp_safe_redirect( admin_url( 'admin.php?page=rs-free-shipping-settings' ) );
	exit;
}
?>
<div class="wrap rs_free_shipping <?php echo esc_attr( $current_tab ); ?>">
	<div class="plugin-header">
		<div class="plugin-header-wrap">
			<div class="plugin-info">
				<h1 class="menu-title"><?php esc_html_e( 'Really Simple Free Shipping for WooCommerce', 'really-simple-free-shipping' ); ?></h1>
				<?php do_action( 'rs_free_shipping_extend_plugin_header' ); ?>
				<div class="plugin-version">
					<span>v<?php echo esc_html( RS_FREE_SHIPPING_VERSION ); ?></span>
				</div>
			</div>

			<div class="brand-info">
				<a href="https://jetixwp.com?utm_campaign=settings-header&utm_source=rs_free_shipping-plugin" target="_blank"><img class="brand-logo" src="<?php echo esc_url( RS_FREE_SHIPPING_PLUGIN_URL . 'assets/images/jwp-icon-dark.svg' ); ?>" alt="ReallySimpleFreeShipping"></a>
			</div>
		</div>
	</div>
	<div class="rs_free_shipping-wrapper">
		<form method="<?php echo esc_attr( apply_filters( 'rs_free_shipping_settings_form_method_tab_' . $current_tab, 'post' ) ); ?>" id="mainform" action="" enctype="multipart/form-data">

			<div class="nav-content">
				<nav class="nav-tab-wrapper rs_free_shipping-nav-tab-wrapper">
					<?php

					foreach ( $tabs as $slug => $label ) {
						echo '<a href="' . esc_html( admin_url( 'admin.php?page=rs-free-shipping-settings&tab=' . esc_attr( $slug ) ) ) . '" class="nav-tab ' . ( $current_tab === $slug ? 'nav-tab-active' : '' ) . '">' . esc_html( $label ) . '</a>';
					}

					do_action( 'rs_free_shipping_settings_tabs' );

					?>
				</nav>
			</div>
			<div class="tab-content">
				<div class="content">
					<h1 class="screen-reader-text"><?php echo esc_html( $current_tab_label ); ?></h1>
					<?php
					do_action( 'rs_free_shipping_sections_' . $current_tab );

					self::show_messages();

					do_action( 'rs_free_shipping_settings_' . $current_tab );
					?>
					<p class="submit">
						<?php if ( empty( $GLOBALS['hide_save_button'] ) ) : ?>
							<button name="save" class="button-primary rs_free_shipping-save-button" type="submit" value="<?php esc_attr_e( 'Save changes', 'really-simple-free-shipping' ); ?>"><?php esc_html_e( 'Save changes', 'really-simple-free-shipping' ); ?></button>
						<?php endif; ?>
						<?php wp_nonce_field( 'rs-free-shipping-settings' ); ?>
					</p>
				</div>

				<div class="sidebar">
					<div class="help-box">
						<div>
							<h3>👋 Thank you for using our plugin!</h3>
							<p class="desc">We are currently looking for user feedback to improve it further for most use cases. If you have something to suggest, please feel free to drop your request at - <a href="mailto:hello@jetixwp.com" target="_blank">hello@jetixwp.com</a>.</p>
						</div>

						<div>
							<p class="desc">If you like this plugin, you will absolutely love our other plugins.</p>
						</div>
						<div>
							<a class="button button-primary" href="https://jetixwp.com/plugins?utm_campaign=settings-sidebar&utm_source=rs_free_shipping-plugin" target="_blank">✨ View all Plugins</a>
						</div>
						<div>
							<p><em>Thank you for using our Free Shipping addon for WooCommerce again, you are not just any supporter but truly the founders of our small but mighty product agency.</em></p>
							<p><strong>Krishna</strong>, Founder and Lead Developer at JetixWP</p>
						</div>
					</div>

					<?php do_action( 'rs_free_shipping_extend_settings_sidebar' ); ?>
				</div>
			</div>
		</form>
	</div>
</div>
