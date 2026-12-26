<?php
/**
 * Header bar and tabs.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tkgeek_cg_tabs = array(
	'grid'     => array( __( 'Grid', 'tecnikgeek-category' ), 'category', 'tecnikgeek-category' ),
	'faq'      => array( __( 'FAQ', 'tecnikgeek-category' ), 'editor-help', 'tecnikgeek-category-faq' ),
	'overview' => array( __( 'Overview', 'tecnikgeek-category' ), 'info', 'tecnikgeek-category-overview' ),
);
?>
<div class="wrap tecnikgeek-category-wrap">
	<h1 class="tecnikgeek-category-notice-anchor"></h1>
	<div class="tecnikgeek-category-header-bar">
		<div class="tecnikgeek-category-header-left">
			<div class="tecnikgeek-category-header-icon"><span class="dashicons dashicons-category"></span></div>
			<div>
				<h1>Category Grid <span class="tk-version">v<?php echo esc_html( TKGEEK_CG_VER ); ?></span></h1>
				<div class="tk-subtitle"><?php esc_html_e( 'Category grid to place anywhere with a shortcode', 'tecnikgeek-category' ); ?></div>
			</div>
		</div>
		<span class="tk-plan-pill tk-pill-free">FREE</span>
	</div>
	<div class="tecnikgeek-category-toolbar">
		<?php foreach ( $tkgeek_cg_tabs as $tkgeek_cg_tab_key => $tkgeek_cg_tab ) : ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $tkgeek_cg_tab[2] ) ); ?>" class="tecnikgeek-category-tab <?php echo ( $tkgeek_cg_tab_key === $tkgeek_cg_current_tab ) ? 'tecnikgeek-category-tab--active' : 'tecnikgeek-category-tab--inactive'; ?>">
				<span class="dashicons dashicons-<?php echo esc_attr( $tkgeek_cg_tab[1] ); ?>"></span> <?php echo esc_html( $tkgeek_cg_tab[0] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="tecnikgeek-category-layout">
		<div class="tecnikgeek-category-main">
