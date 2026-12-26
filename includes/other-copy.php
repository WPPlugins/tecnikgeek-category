<?php
/**
 * Warns when the copy of this plugin downloaded from the TecnikGeek site is active too.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the other copy is active on this site or on the whole network.
 *
 * @return bool
 */
function tkgeek_cg_other_copy_active() {
	if ( in_array( 'tk-category/tk-category.php', (array) get_option( 'active_plugins', array() ), true ) ) {
		return true;
	}
	return is_multisite() && array_key_exists( 'tk-category/tk-category.php', (array) get_site_option( 'active_sitewide_plugins', array() ) );
}

/**
 * Shows the notice in the Plugins page and in the pages of this plugin.
 */
function tkgeek_cg_other_copy_notice() {
	$screen = get_current_screen();
	if ( ! $screen || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	if ( 0 !== strpos( $screen->id, 'plugins' ) && false === strpos( $screen->id, 'tecnikgeek-category' ) ) {
		return;
	}
	// Only shows a message after the redirect.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['tkgeek_cg_copy_off'] ) && ! tkgeek_cg_other_copy_active() ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Done: the other copy has been deactivated.', 'tecnikgeek-category' ) . '</p></div>';
		return;
	}
	if ( ! tkgeek_cg_other_copy_active() ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=tkgeek_cg_copy_off' ), 'tkgeek_cg_copy_off' );
	?>
	<div class="notice notice-warning">
		<p><strong>
			<?php
			/* translators: %s: plugin name. */
			echo esc_html( sprintf( __( '%s is active twice', 'tecnikgeek-category' ), 'Category Grid' ) );
			?>
		</strong></p>
		<p>
			<?php
			/* translators: %s: folder of the other copy of the plugin. */
			echo esc_html( sprintf( __( 'This site is also using the copy downloaded from the TecnikGeek site (%s). Only one is needed.', 'tecnikgeek-category' ), 'tk-category' ) );
			echo ' ';
			esc_html_e( 'Each copy has its own settings: check the ones of this copy before you deactivate the other.', 'tecnikgeek-category' );
			?>
		</p>
		<p><a class="button button-primary" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Deactivate the other copy', 'tecnikgeek-category' ); ?></a></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'tkgeek_cg_other_copy_notice' );
add_action( 'network_admin_notices', 'tkgeek_cg_other_copy_notice' );

/**
 * Deactivates the other copy, only after the click of the administrator.
 */
function tkgeek_cg_other_copy_off() {
	check_admin_referer( 'tkgeek_cg_copy_off' );
	$network = is_multisite() && array_key_exists( 'tk-category/tk-category.php', (array) get_site_option( 'active_sitewide_plugins', array() ) );
	if ( ! current_user_can( $network ? 'manage_network_plugins' : 'activate_plugins' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'tecnikgeek-category' ) );
	}
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	deactivate_plugins( 'tk-category/tk-category.php' );
	wp_safe_redirect( add_query_arg( 'tkgeek_cg_copy_off', 1, self_admin_url( 'plugins.php' ) ) );
	exit;
}
add_action( 'admin_post_tkgeek_cg_copy_off', 'tkgeek_cg_other_copy_off' );
