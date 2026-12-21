<?php
/**
 * ACF Pro: Site Settings page and a notice when the plugin is missing.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( function_exists( 'acf_add_options_page' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p>' . esc_html__( 'The BLBB Advisors theme needs Advanced Custom Fields PRO. Install and activate it to edit page sections, team members and Site Settings.', 'blbb' ) . '</p></div>';
} );

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( array(
		'page_title' => __( 'Site Settings', 'blbb' ),
		'menu_title' => __( 'Site Settings', 'blbb' ),
		'menu_slug'  => 'blbb-settings',
		'capability' => 'edit_theme_options',
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 59,
		'redirect'   => false,
	) );
} );
