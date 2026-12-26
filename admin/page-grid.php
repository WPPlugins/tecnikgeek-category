<?php
/**
 * Grid editor.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tkgeek_cg_child_tag' ) ) {
	/**
	 * A chosen sub-category link.
	 *
	 * @param int    $i       Block index.
	 * @param int    $cidx    Link index.
	 * @param int    $term_id Term ID.
	 * @param string $name    Term name.
	 */
	function tkgeek_cg_child_tag( $i, $cidx, $term_id, $name ) {
		?>
		<span class="tecnikgeek-category-tag" data-term-id="<?php echo (int) $term_id; ?>">
			<?php echo esc_html( $name ); ?> <button type="button" class="tecnikgeek-category-tag-x" aria-label="<?php esc_attr_e( 'Remove', 'tecnikgeek-category' ); ?>">&times;</button>
			<input type="hidden" name="<?php echo esc_attr( TKGEEK_CG_Grid::OPT_KEY ); ?>[items][<?php echo (int) $i; ?>][children][<?php echo (int) $cidx; ?>][term_id]" value="<?php echo (int) $term_id; ?>">
		</span>
		<?php
	}
}

if ( ! function_exists( 'tkgeek_cg_item_row' ) ) {
	/**
	 * One block of the grid in the editor.
	 *
	 * @param array $item Saved block.
	 * @param int   $i    Block index.
	 */
	function tkgeek_cg_item_row( $item, $i ) {
		$key          = TKGEEK_CG_Grid::OPT_KEY;
		$taxonomy     = isset( $item['taxonomy'] ) ? $item['taxonomy'] : TKGEEK_CG_Grid::default_taxonomy();
		$term_id      = isset( $item['term_id'] ) ? (int) $item['term_id'] : 0;
		$title        = isset( $item['title'] ) ? $item['title'] : '';
		$img_id       = isset( $item['img_id'] ) ? (int) $item['img_id'] : 0;
		$img_url      = isset( $item['img_url'] ) ? $item['img_url'] : '';
		$use_children = ! empty( $item['use_children'] );
		$children     = isset( $item['children'] ) && is_array( $item['children'] ) ? array_map( 'intval', $item['children'] ) : array();

		$term_label = '';
		if ( $term_id && taxonomy_exists( $taxonomy ) ) {
			$t = get_term( $term_id, $taxonomy );
			if ( $t instanceof WP_Term ) {
				$term_label = $t->name . ' (ID ' . $t->term_id . ')';
			}
		}

		$taxonomies = array(
			'product_cat' => __( 'WooCommerce: product categories', 'tecnikgeek-category' ),
			'category'    => __( 'Posts: categories', 'tecnikgeek-category' ),
			'post_tag'    => __( 'Posts: tags', 'tecnikgeek-category' ),
		);
		$name = $key . '[items][' . (int) $i . ']';
		?>
		<div class="tecnikgeek-category-item" data-index="<?php echo (int) $i; ?>">
			<div class="tecnikgeek-category-item-head">
				<span class="tecnikgeek-category-handle" title="<?php esc_attr_e( 'Drag to reorder', 'tecnikgeek-category' ); ?>"><span class="dashicons dashicons-move"></span></span>
				<strong class="tecnikgeek-category-item-title"><?php echo $term_label ? esc_html( $term_label ) : esc_html__( 'New block', 'tecnikgeek-category' ); ?></strong>
				<button type="button" class="button-link-delete tecnikgeek-category-remove"><?php esc_html_e( 'Remove', 'tecnikgeek-category' ); ?></button>
			</div>

			<div class="tecnikgeek-category-item-body">
				<div class="tecnikgeek-category-row">
					<div class="tecnikgeek-category-col">
						<label class="tecnikgeek-category-label"><?php esc_html_e( 'Taxonomy', 'tecnikgeek-category' ); ?></label>
						<select name="<?php echo esc_attr( $name . '[taxonomy]' ); ?>" class="tecnikgeek-category-tax">
							<?php foreach ( $taxonomies as $k => $lab ) : ?>
								<?php if ( taxonomy_exists( $k ) ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $taxonomy, $k ); ?>><?php echo esc_html( $lab ); ?></option>
								<?php endif; ?>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="tecnikgeek-category-col tecnikgeek-category-grow">
						<label class="tecnikgeek-category-label"><?php esc_html_e( 'Category', 'tecnikgeek-category' ); ?></label>
						<div class="tecnikgeek-category-term-picker">
							<input type="text" class="tecnikgeek-category-term-search" placeholder="<?php esc_attr_e( 'Type to search…', 'tecnikgeek-category' ); ?>">
							<input type="hidden" class="tecnikgeek-category-term-id" name="<?php echo esc_attr( $name . '[term_id]' ); ?>" value="<?php echo (int) $term_id; ?>">
							<div class="tecnikgeek-category-term-results"></div>
							<div class="tecnikgeek-category-term-selected"><?php echo $term_label ? esc_html( $term_label ) : esc_html__( 'None selected', 'tecnikgeek-category' ); ?></div>
						</div>
					</div>
				</div>

				<div class="tecnikgeek-category-row">
					<div class="tecnikgeek-category-col tecnikgeek-category-grow">
						<label class="tecnikgeek-category-label"><?php esc_html_e( 'Title (optional)', 'tecnikgeek-category' ); ?></label>
						<input type="text" name="<?php echo esc_attr( $name . '[title]' ); ?>" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php esc_attr_e( 'If empty, the category name is used', 'tecnikgeek-category' ); ?>">
					</div>
				</div>

				<div class="tecnikgeek-category-row">
					<div class="tecnikgeek-category-col">
						<label class="tecnikgeek-category-label"><?php esc_html_e( 'Image', 'tecnikgeek-category' ); ?></label>
						<input type="hidden" class="tecnikgeek-category-img-id" name="<?php echo esc_attr( $name . '[img_id]' ); ?>" value="<?php echo (int) $img_id; ?>">
						<input type="text" class="tecnikgeek-category-img-url" name="<?php echo esc_attr( $name . '[img_url]' ); ?>" value="<?php echo esc_attr( $img_url ); ?>" placeholder="<?php esc_attr_e( 'https://… (optional)', 'tecnikgeek-category' ); ?>">
						<div class="tecnikgeek-category-img-actions">
							<button type="button" class="button tecnikgeek-category-upload"><?php esc_html_e( 'Choose from Media', 'tecnikgeek-category' ); ?></button>
							<button type="button" class="button tecnikgeek-category-clear"><?php esc_html_e( 'Clear', 'tecnikgeek-category' ); ?></button>
						</div>
					</div>

					<div class="tecnikgeek-category-col">
						<label class="tecnikgeek-category-label"><?php esc_html_e( 'Links under the block', 'tecnikgeek-category' ); ?></label>
						<label class="tecnikgeek-category-inline">
							<input type="checkbox" class="tecnikgeek-category-use-children" name="<?php echo esc_attr( $name . '[use_children]' ); ?>" value="1" <?php checked( $use_children ); ?>>
							<?php esc_html_e( 'Use the sub-categories automatically (up to 6)', 'tecnikgeek-category' ); ?>
						</label>

						<div class="tecnikgeek-category-children<?php echo $use_children ? ' tecnikgeek-category-hidden' : ''; ?>">
							<div class="tecnikgeek-category-children-head"><?php esc_html_e( 'Or choose the links by hand:', 'tecnikgeek-category' ); ?></div>
							<div class="tecnikgeek-category-child-picker">
								<input type="text" class="tecnikgeek-category-child-search" placeholder="<?php esc_attr_e( 'Search a sub-category…', 'tecnikgeek-category' ); ?>">
								<div class="tecnikgeek-category-child-results"></div>
							</div>
							<div class="tecnikgeek-category-child-tags">
								<?php
								$cidx = 0;
								foreach ( $children as $cid ) {
									$ct = taxonomy_exists( $taxonomy ) ? get_term( $cid, $taxonomy ) : null;
									if ( $ct instanceof WP_Term ) {
										tkgeek_cg_child_tag( $i, $cidx, $ct->term_id, $ct->name );
										++$cidx;
									}
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

$tkgeek_cg_current_tab = 'grid';
$tkgeek_cg_opts        = TKGEEK_CG_Grid::get_options();
$tkgeek_cg_key         = TKGEEK_CG_Grid::OPT_KEY;
$tkgeek_cg_fields      = array(
	'gap'      => array( __( 'Gap (px)', 'tecnikgeek-category' ), 0, null ),
	'thumb'    => array( __( 'Image size (px)', 'tecnikgeek-category' ), 20, null ),
	'block_w'  => array( __( 'Block width (px)', 'tecnikgeek-category' ), 80, null ),
	'block_h'  => array( __( 'Block height (px)', 'tecnikgeek-category' ), 120, null ),
	'font'     => array( __( 'Link font size (px)', 'tecnikgeek-category' ), 10, null ),
	'mobile_w' => array( __( 'Width on mobile (%)', 'tecnikgeek-category' ), 20, 100 ),
);

include TKGEEK_CG_DIR . 'admin/header.php';
?>

<div class="tk-card">
	<h2><span class="dashicons dashicons-shortcode"></span> <?php esc_html_e( 'Shortcode', 'tecnikgeek-category' ); ?></h2>
	<p class="tecnikgeek-category-help">
		<?php esc_html_e( 'Add the blocks (categories) and their links (sub-categories), then place the grid wherever you want with:', 'tecnikgeek-category' ); ?><br>
		<code>[tecnikgeek_category_grid]</code> &nbsp;
		<?php
		/* translators: %s: example of the optional class attribute. */
		printf( esc_html__( '(optional: %s)', 'tecnikgeek-category' ), '<code>class="my-class"</code>' );
		?>
	</p>
</div>

<form method="post" action="options.php">
	<?php settings_fields( TKGEEK_CG_Grid::GROUP ); ?>

	<div class="tk-card">
		<h2><span class="dashicons dashicons-admin-appearance"></span> <?php esc_html_e( 'Look', 'tecnikgeek-category' ); ?></h2>
		<div class="tecnikgeek-category-fields">
			<?php foreach ( $tkgeek_cg_fields as $tkgeek_cg_field => $tkgeek_cg_def ) : ?>
				<label><?php echo esc_html( $tkgeek_cg_def[0] ); ?>
					<input type="number" name="<?php echo esc_attr( $tkgeek_cg_key . '[' . $tkgeek_cg_field . ']' ); ?>" value="<?php echo esc_attr( $tkgeek_cg_opts[ $tkgeek_cg_field ] ); ?>" min="<?php echo (int) $tkgeek_cg_def[1]; ?>"<?php echo null !== $tkgeek_cg_def[2] ? ' max="' . (int) $tkgeek_cg_def[2] . '"' : ''; ?>>
				</label>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="tk-card">
		<h2><span class="dashicons dashicons-screenoptions"></span> <?php esc_html_e( 'Category blocks', 'tecnikgeek-category' ); ?></h2>

		<div id="tecnikgeek-category-items" class="tecnikgeek-category-items">
			<?php
			$tkgeek_cg_i = 0;
			foreach ( $tkgeek_cg_opts['items'] as $tkgeek_cg_item ) {
				tkgeek_cg_item_row( $tkgeek_cg_item, $tkgeek_cg_i );
				++$tkgeek_cg_i;
			}
			?>
		</div>

		<button type="button" class="button button-secondary" id="tecnikgeek-category-add"><span class="dashicons dashicons-plus-alt2"></span> <?php esc_html_e( 'Add block', 'tecnikgeek-category' ); ?></button>

		<p class="tecnikgeek-category-note">
			<?php esc_html_e( 'With WooCommerce, choose the product categories. If a block has no image, the grid uses the image of the WooCommerce category.', 'tecnikgeek-category' ); ?>
		</p>
	</div>

	<?php submit_button( __( 'Save', 'tecnikgeek-category' ) ); ?>
</form>

<template id="tecnikgeek-category-item-template">
	<?php
	tkgeek_cg_item_row(
		array(
			'taxonomy'     => TKGEEK_CG_Grid::default_taxonomy(),
			'term_id'      => 0,
			'title'        => '',
			'img_id'       => 0,
			'img_url'      => '',
			'use_children' => 0,
			'children'     => array(),
		),
		9999
	);
	?>
</template>

<template id="tecnikgeek-category-child-template">
	<span class="tecnikgeek-category-tag" data-term-id="__ID__">
		__NAME__ <button type="button" class="tecnikgeek-category-tag-x" aria-label="<?php esc_attr_e( 'Remove', 'tecnikgeek-category' ); ?>">&times;</button>
		<input type="hidden" name="<?php echo esc_attr( $tkgeek_cg_key ); ?>[items][__I__][children][__C__][term_id]" value="__ID__">
	</span>
</template>

<?php
include TKGEEK_CG_DIR . 'admin/footer.php';
