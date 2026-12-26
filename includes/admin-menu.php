<?php
/**
 * Admin menu, assets and links in the Plugins page.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remembers the hook names of the plugin pages (the first one is the Grid page).
 *
 * @param string[]|null $set Hook names to store, or null to read them.
 * @return string[]
 */
function tkgeek_cg_page_hooks( $set = null ) {
	static $hooks = array();
	if ( null !== $set ) {
		$hooks = array_filter( $set );
	}
	return $hooks;
}

/**
 * Registers the menu and its pages.
 */
function tkgeek_cg_admin_menu() {
	$hooks   = array();
	$hooks[] = add_menu_page( 'Category Grid', 'Category Grid', 'manage_options', 'tecnikgeek-category', 'tkgeek_cg_render_grid', 'dashicons-category', 56 );
	add_submenu_page( 'tecnikgeek-category', 'Category Grid', __( 'Grid', 'tecnikgeek-category' ), 'manage_options', 'tecnikgeek-category', 'tkgeek_cg_render_grid' );
	$hooks[] = add_submenu_page( 'tecnikgeek-category', 'Category Grid', __( 'FAQ', 'tecnikgeek-category' ), 'manage_options', 'tecnikgeek-category-faq', 'tkgeek_cg_render_faq' );
	$hooks[] = add_submenu_page( 'tecnikgeek-category', 'Category Grid', __( 'Overview', 'tecnikgeek-category' ), 'manage_options', 'tecnikgeek-category-overview', 'tkgeek_cg_render_overview' );
	tkgeek_cg_page_hooks( $hooks );
}
add_action( 'admin_menu', 'tkgeek_cg_admin_menu', 10 );

/**
 * Optional: shows the plugin card in the TecnikGeek menu, when that menu is installed.
 */
function tkgeek_cg_register_in_tk_menu() {
	if ( function_exists( 'tk_register_plugin' ) ) {
		tk_register_plugin( 'tecnikgeek-category', 'Category Grid', '🗂️' );
	}
}
add_action( 'plugins_loaded', 'tkgeek_cg_register_in_tk_menu', 99 );

/**
 * Renders the Grid page.
 */
function tkgeek_cg_render_grid() {
	include TKGEEK_CG_DIR . 'admin/page-grid.php';
}

/**
 * Renders the FAQ page.
 */
function tkgeek_cg_render_faq() {
	include TKGEEK_CG_DIR . 'admin/page-faq.php';
}

/**
 * Renders the Overview page.
 */
function tkgeek_cg_render_overview() {
	include TKGEEK_CG_DIR . 'admin/page-overview.php';
}

/**
 * Loads CSS and JS only on the plugin pages.
 *
 * @param string $hook Current admin page.
 */
function tkgeek_cg_enqueue( $hook ) {
	$pages = tkgeek_cg_page_hooks();
	if ( ! in_array( $hook, $pages, true ) ) {
		return;
	}

	wp_enqueue_style( 'tecnikgeek-category-tk-admin', TKGEEK_CG_URL . 'assets/css/tk-admin.css', array(), TKGEEK_CG_VER );
	wp_enqueue_style( 'tecnikgeek-category-admin', TKGEEK_CG_URL . 'assets/css/admin.css', array( 'tecnikgeek-category-tk-admin' ), TKGEEK_CG_VER );

	if ( $pages[0] !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script( 'tecnikgeek-category-admin', TKGEEK_CG_URL . 'assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable' ), TKGEEK_CG_VER, true );
	wp_localize_script(
		'tecnikgeek-category-admin',
		'tkgeekCgData',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'tkgeek_cg_nonce' ),
			'defaultTax' => TKGEEK_CG_Grid::default_taxonomy(),
			'i18n'       => array(
				'notFound'    => __( 'No results', 'tecnikgeek-category' ),
				'selectImage' => __( 'Select an image', 'tecnikgeek-category' ),
				'useImage'    => __( 'Use this image', 'tecnikgeek-category' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'tkgeek_cg_enqueue' );

/**
 * Links next to "Deactivate" in the Plugins page.
 *
 * @param string[] $links Existing links.
 * @return string[]
 */
function tkgeek_cg_action_links( $links ) {
	$grid    = '<a href="' . esc_url( admin_url( 'admin.php?page=tecnikgeek-category' ) ) . '">' . esc_html__( 'Settings', 'tecnikgeek-category' ) . '</a>';
	$donate  = '<a href="' . esc_url( TKGEEK_CG_DONATION_URL ) . '" target="_blank" rel="noopener" style="color:#d97706;font-weight:700;">' . esc_html__( 'Make a donation', 'tecnikgeek-category' ) . '</a>';
	array_unshift( $links, $grid );
	if ( ! ( function_exists( 'tk_pro_ha' ) && tk_pro_ha( 'tecnikgeek-category' ) ) ) { // Only the free version asks for a donation.
		$links[] = $donate;
	}
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( TKGEEK_CG_FILE ), 'tkgeek_cg_action_links' );
