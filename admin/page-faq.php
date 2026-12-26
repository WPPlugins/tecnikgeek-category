<?php
/**
 * FAQ page.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tkgeek_cg_current_tab = 'faq';

$tkgeek_cg_groups = array(
	array(
		'title' => __( 'How it works', 'tecnikgeek-category' ),
		'icon'  => 'lightbulb',
		'items' => array(
			array(
				__( 'What is this plugin for?', 'tecnikgeek-category' ),
				__( 'It builds a <strong>grid of categories</strong>, each with an image, a title and some links under it, to place anywhere on the site. You set it up once here and show it with a shortcode: if you change an image tomorrow, it changes everywhere you used the grid.', 'tecnikgeek-category' ),
			),
			array(
				__( 'How do I put it in a page?', 'tecnikgeek-category' ),
				__( 'With the <code>[tecnikgeek_category_grid]</code> shortcode, in a page, a post or a widget. In the block editor use the <em>Shortcode</em> block; page builders have a shortcode element too. You can add your own class for styling: <code>[tecnikgeek_category_grid class="my-class"]</code>.', 'tecnikgeek-category' ),
			),
			array(
				__( 'Does it work without WooCommerce?', 'tecnikgeek-category' ),
				__( 'Yes. With WooCommerce the plugin offers the product categories; without it, it uses the post categories and tags.', 'tecnikgeek-category' ),
			),
		),
	),
	array(
		'title' => __( 'Content and images', 'tecnikgeek-category' ),
		'icon'  => 'format-image',
		'items' => array(
			array(
				__( 'Where does the image of a block come from?', 'tecnikgeek-category' ),
				__( 'From the one you choose here, in the block row. If you leave it empty and the block is a WooCommerce product category, the grid uses the image of that category.', 'tecnikgeek-category' ),
			),
			array(
				__( 'What is the difference between a block and its links?', 'tecnikgeek-category' ),
				__( 'The <strong>block</strong> is the box with the image; the <strong>links</strong> are listed under it, usually the sub-categories. You can choose the links by hand or tick "Use the sub-categories automatically" and let the plugin pick up to six.', 'tecnikgeek-category' ),
			),
			array(
				__( 'Does the title I write here change the category name?', 'tecnikgeek-category' ),
				__( 'No: it is only the label shown in the grid. The real category stays as it is.', 'tecnikgeek-category' ),
			),
			array(
				__( 'In which order do the blocks appear?', 'tecnikgeek-category' ),
				__( 'In the order they have on this page: drag them by the handle to reorder them, then save.', 'tecnikgeek-category' ),
			),
		),
	),
	array(
		'title' => __( 'Sizes and look', 'tecnikgeek-category' ),
		'icon'  => 'admin-appearance',
		'items' => array(
			array(
				__( 'What do the sizes at the top change?', 'tecnikgeek-category' ),
				__( '<em>Gap</em> is the space between the boxes, <em>image size</em> the size of the round image, <em>block width</em> and <em>block height</em> the box, <em>link font size</em> the size of the links. <em>Width on mobile</em> is the share of the screen each box takes on a phone: 45% means two per row, 100% one per row.', 'tecnikgeek-category' ),
			),
			array(
				__( 'The images look stretched or uneven.', 'tecnikgeek-category' ),
				__( 'The images are shown in a circle and cropped to fill it. Square images with the subject in the middle give the best result.', 'tecnikgeek-category' ),
			),
			array(
				__( 'Can I change the colours?', 'tecnikgeek-category' ),
				__( 'With a few lines of additional CSS, using the class you pass in the shortcode. First check whether your theme settings already give the same result.', 'tecnikgeek-category' ),
			),
		),
	),
	array(
		'title' => __( 'It does not seem to work', 'tecnikgeek-category' ),
		'icon'  => 'warning',
		'items' => array(
			array(
				__( 'The page shows the shortcode text instead of the grid.', 'tecnikgeek-category' ),
				__( 'The plugin is not active, or the shortcode is inside a block that does not run shortcodes (for example a Custom HTML block). Put it in a <em>Shortcode</em> block.', 'tecnikgeek-category' ),
			),
			array(
				__( 'The page shows nothing at all.', 'tecnikgeek-category' ),
				__( 'The grid has no blocks yet, or the chosen categories have been deleted. Add at least one block on the Grid page and save.', 'tecnikgeek-category' ),
			),
			array(
				__( 'I changed the grid but the site still shows the old one.', 'tecnikgeek-category' ),
				__( 'It is the cache. Clear the cache of your site or hosting and reload the page with <code>Ctrl+F5</code>.', 'tecnikgeek-category' ),
			),
		),
	),
);

include TKGEEK_CG_DIR . 'admin/header.php';
?>

<div class="tk-card">
	<div class="tk-card-testa">
		<span class="tk-card-icona"><span class="dashicons dashicons-editor-help"></span></span>
		<h2><?php esc_html_e( 'Frequently asked questions', 'tecnikgeek-category' ); ?></h2>
	</div>
	<p class="description"><?php esc_html_e( 'How the plugin works and answers to the most common questions. Click a question to open it.', 'tecnikgeek-category' ); ?></p>
</div>

<?php foreach ( $tkgeek_cg_groups as $tkgeek_cg_group ) : ?>
	<div class="tk-card">
		<div class="tk-card-testa">
			<span class="tk-card-icona"><span class="dashicons dashicons-<?php echo esc_attr( $tkgeek_cg_group['icon'] ); ?>"></span></span>
			<h2><?php echo esc_html( $tkgeek_cg_group['title'] ); ?></h2>
		</div>
		<?php foreach ( $tkgeek_cg_group['items'] as $tkgeek_cg_faq ) : ?>
			<details class="tk-faq">
				<summary><?php echo esc_html( $tkgeek_cg_faq[0] ); ?></summary>
				<div class="tk-faq-risposta"><?php echo wp_kses_post( wpautop( $tkgeek_cg_faq[1] ) ); ?></div>
			</details>
		<?php endforeach; ?>
	</div>
<?php endforeach; ?>

<?php
include TKGEEK_CG_DIR . 'admin/footer.php';
