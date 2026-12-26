<?php
/**
 * Overview page.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tkgeek_cg_current_tab = 'overview';

$tkgeek_cg_features = array(
	__( 'Grid of categories with image and title', 'tecnikgeek-category' ),
	__( 'Sub-category links under each block', 'tecnikgeek-category' ),
	__( 'Links chosen by hand or automatically', 'tecnikgeek-category' ),
	__( 'WooCommerce product categories, post categories and tags', 'tecnikgeek-category' ),
	__( 'Image from the Media Library or the WooCommerce category', 'tecnikgeek-category' ),
	__( 'Blocks reordered by drag and drop', 'tecnikgeek-category' ),
	__( 'Sizes and spacing you can set', 'tecnikgeek-category' ),
	__( 'Width on mobile you can set', 'tecnikgeek-category' ),
	__( 'One shortcode, usable anywhere', 'tecnikgeek-category' ),
	__( 'Style loaded only where the grid is shown', 'tecnikgeek-category' ),
);

include TKGEEK_CG_DIR . 'admin/header.php';
?>

<div class="tk-card tk-card-accent">
	<h2><span class="dashicons dashicons-category"></span> <?php esc_html_e( 'What is Category Grid?', 'tecnikgeek-category' ); ?></h2>
	<p class="tecnikgeek-category-text"><?php echo wp_kses_post( __( '<strong>Category Grid</strong> builds a grid of categories, each with a round image, a title and the links to its sub-categories. You set it up once on the Grid page and show it anywhere with the <code>[tecnikgeek_category_grid]</code> shortcode.', 'tecnikgeek-category' ) ); ?></p>
	<p class="tecnikgeek-category-text"><?php echo wp_kses_post( __( 'The plugin is completely <strong>free</strong>: every feature is included.', 'tecnikgeek-category' ) ); ?></p>
</div>

<div class="tk-card">
	<h2><span class="dashicons dashicons-flag"></span> <?php esc_html_e( 'How to start', 'tecnikgeek-category' ); ?></h2>
	<ol class="tecnikgeek-category-steps">
		<li><?php esc_html_e( 'Open the Grid page and click "Add block".', 'tecnikgeek-category' ); ?></li>
		<li><?php esc_html_e( 'Choose the taxonomy, search the category and, if you like, pick an image and a title.', 'tecnikgeek-category' ); ?></li>
		<li><?php esc_html_e( 'Choose the links under the block, or tick the box to use the sub-categories automatically.', 'tecnikgeek-category' ); ?></li>
		<li><?php esc_html_e( 'Save, then put [tecnikgeek_category_grid] where you want the grid to appear.', 'tecnikgeek-category' ); ?></li>
	</ol>
</div>

<div class="tk-card">
	<h2><span class="dashicons dashicons-yes-alt"></span> <?php esc_html_e( 'Features', 'tecnikgeek-category' ); ?></h2>
	<div class="tecnikgeek-category-features">
		<?php foreach ( $tkgeek_cg_features as $tkgeek_cg_feature ) : ?>
			<div><span class="dashicons dashicons-yes-alt"></span> <?php echo esc_html( $tkgeek_cg_feature ); ?></div>
		<?php endforeach; ?>
	</div>
</div>

<?php if ( ! ( function_exists( 'tk_pro_ha' ) && tk_pro_ha( 'tecnikgeek-category' ) ) ) : // Only the free version asks for a donation. ?>
<div class="tk-card tecnikgeek-category-coffee-card">
	<div class="tecnikgeek-category-coffee-cup" aria-hidden="true"><i></i><i></i><i></i><span class="dashicons dashicons-coffee"></span></div>
	<h2><?php esc_html_e( 'Do you like this plugin?', 'tecnikgeek-category' ); ?></h2>
	<p class="tecnikgeek-category-coffee-text"><?php esc_html_e( 'If Category Grid is useful to you, a small donation helps keep it free and up to date.', 'tecnikgeek-category' ); ?></p>
	<a href="<?php echo esc_url( TKGEEK_CG_DONATION_URL ); ?>" target="_blank" rel="noopener" class="tecnikgeek-category-coffee-btn"><span class="dashicons dashicons-heart"></span> <?php esc_html_e( 'Make a donation', 'tecnikgeek-category' ); ?></a>
</div>
<?php endif; ?>

<?php
include TKGEEK_CG_DIR . 'admin/footer.php';
