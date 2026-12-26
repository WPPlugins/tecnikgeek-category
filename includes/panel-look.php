<?php
/**
 * Look of the plugin pages: own stylesheet and script, nothing is loaded elsewhere.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the page being shown belongs to this plugin.
 *
 * @return bool
 */
function tkgeek_cg_is_panel() {
	// Only reads which admin page is open.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
	return 0 === strpos( $page, 'tecnikgeek-category' );
}

/**
 * Adds the classes used by panel.css to the body of the plugin pages.
 *
 * @param string $classes Classes of the admin body.
 * @return string
 */
function tkgeek_cg_panel_body_class( $classes ) {
	return tkgeek_cg_is_panel() ? $classes . ' tkgeek-ui tkgeek-ui-id tkgeek-ui-testata tkgeek-ui-mov-inclina tkgeek-ui-sfondo-su' : $classes;
}
add_filter( 'admin_body_class', 'tkgeek_cg_panel_body_class' );

/**
 * Loads the look of the panel after the stylesheet of the plugin.
 */
function tkgeek_cg_panel_assets() {
	if ( ! tkgeek_cg_is_panel() ) {
		return;
	}
	$url = plugin_dir_url( __DIR__ );
	wp_enqueue_style( 'tecnikgeek-category-panel', $url . 'assets/css/panel.css', array( 'dashicons' ), '1.3.3' );
	wp_enqueue_script( 'tecnikgeek-category-panel', $url . 'assets/js/panel.js', array(), '1.3.3', true );
}
add_action( 'admin_enqueue_scripts', 'tkgeek_cg_panel_assets', 99 );
