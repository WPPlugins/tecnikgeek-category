<?php
/**
 * Removes the plugin data when it is deleted from the Plugins page.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tkgeek_cg_items' );
