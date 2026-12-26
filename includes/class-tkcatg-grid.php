<?php
/**
 * Settings, shortcode and term search of the category grid.
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The category grid.
 */
class TKGEEK_CG_Grid {

	/** Option that stores the grid. */
	const OPT_KEY = 'tkgeek_cg_items';

	/** Settings group. */
	const GROUP = 'tkgeek_cg_group';

	/** Taxonomies offered in the editor. */
	const TAXONOMIES = array( 'product_cat', 'category', 'post_tag' );

	/**
	 * Single instance.
	 *
	 * @var TKGEEK_CG_Grid|null
	 */
	private static $instance = null;

	/**
	 * Returns the single instance.
	 *
	 * @return TKGEEK_CG_Grid
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_front_assets' ) );
		add_shortcode( 'tecnikgeek_category_grid', array( $this, 'shortcode' ) );
		add_action( 'wp_ajax_tkgeek_cg_terms', array( $this, 'ajax_terms' ) );
	}

	/**
	 * Default values of the grid.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'items'    => array(),
			'gap'      => 20,
			'thumb'    => 100,
			'block_w'  => 150,
			'block_h'  => 180,
			'font'     => 13,
			'mobile_w' => 45,
		);
	}

	/**
	 * Saved options merged with the defaults.
	 *
	 * @return array
	 */
	public static function get_options() {
		$opts = get_option( self::OPT_KEY, array() );
		return wp_parse_args( is_array( $opts ) ? $opts : array(), self::defaults() );
	}

	/**
	 * Product categories when WooCommerce is active, post categories otherwise.
	 *
	 * @return string
	 */
	public static function default_taxonomy() {
		return taxonomy_exists( 'product_cat' ) ? 'product_cat' : 'category';
	}

	/**
	 * Registers the option.
	 */
	public function register_settings() {
		register_setting(
			self::GROUP,
			self::OPT_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_options' ),
				'default'           => self::defaults(),
			)
		);
	}

	/**
	 * Cleans the submitted values.
	 *
	 * @param mixed $opts Submitted values.
	 * @return array
	 */
	public function sanitize_options( $opts ) {
		$opts = is_array( $opts ) ? $opts : array();
		$out  = array(
			'items'    => array(),
			'gap'      => isset( $opts['gap'] ) ? max( 0, intval( $opts['gap'] ) ) : 20,
			'thumb'    => isset( $opts['thumb'] ) ? max( 20, intval( $opts['thumb'] ) ) : 100,
			'block_w'  => isset( $opts['block_w'] ) ? max( 80, intval( $opts['block_w'] ) ) : 150,
			'block_h'  => isset( $opts['block_h'] ) ? max( 120, intval( $opts['block_h'] ) ) : 180,
			'font'     => isset( $opts['font'] ) ? max( 10, intval( $opts['font'] ) ) : 13,
			'mobile_w' => isset( $opts['mobile_w'] ) ? min( 100, max( 20, intval( $opts['mobile_w'] ) ) ) : 45,
		);

		if ( empty( $opts['items'] ) || ! is_array( $opts['items'] ) ) {
			return $out;
		}

		foreach ( $opts['items'] as $item ) {
			$term_id  = isset( $item['term_id'] ) ? intval( $item['term_id'] ) : 0;
			$taxonomy = isset( $item['taxonomy'] ) ? sanitize_key( $item['taxonomy'] ) : self::default_taxonomy();
			if ( $term_id <= 0 || ! in_array( $taxonomy, self::TAXONOMIES, true ) || ! taxonomy_exists( $taxonomy ) ) {
				continue;
			}

			$children = array();
			if ( ! empty( $item['children'] ) && is_array( $item['children'] ) ) {
				foreach ( $item['children'] as $child ) {
					$child_id = isset( $child['term_id'] ) ? intval( $child['term_id'] ) : 0;
					if ( $child_id > 0 ) {
						$children[] = $child_id;
					}
				}
			}

			$out['items'][] = array(
				'taxonomy'     => $taxonomy,
				'term_id'      => $term_id,
				'title'        => isset( $item['title'] ) ? sanitize_text_field( $item['title'] ) : '',
				'img_id'       => isset( $item['img_id'] ) ? intval( $item['img_id'] ) : 0,
				'img_url'      => isset( $item['img_url'] ) ? esc_url_raw( $item['img_url'] ) : '',
				'use_children' => ! empty( $item['use_children'] ) ? 1 : 0,
				'children'     => array_values( array_unique( $children ) ),
			);
		}

		return $out;
	}

	/**
	 * Registers the front-end style; it is loaded only where the shortcode is used.
	 */
	public function register_front_assets() {
		wp_register_style( 'tecnikgeek-category-front', TKGEEK_CG_URL . 'assets/css/front.css', array(), TKGEEK_CG_VER );
	}

	/**
	 * Term search for the editor.
	 */
	public function ajax_terms() {
		check_ajax_referer( 'tkgeek_cg_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'tecnikgeek-category' ) ), 403 );
		}

		$tax = isset( $_GET['tax'] ) ? sanitize_key( wp_unslash( $_GET['tax'] ) ) : self::default_taxonomy();
		$q   = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';

		if ( ! in_array( $tax, self::TAXONOMIES, true ) || ! taxonomy_exists( $tax ) ) {
			wp_send_json_success( array( 'terms' => array() ) );
		}

		$terms = get_terms(
			array(
				'taxonomy'   => $tax,
				'hide_empty' => false,
				'number'     => 20,
				'orderby'    => 'name',
				'order'      => 'ASC',
				'name__like' => $q,
			)
		);
		if ( is_wp_error( $terms ) ) {
			wp_send_json_error( array( 'message' => $terms->get_error_message() ), 500 );
		}

		$out = array();
		foreach ( $terms as $t ) {
			$out[] = array(
				'id'   => $t->term_id,
				'name' => $t->name,
			);
		}
		wp_send_json_success( array( 'terms' => $out ) );
	}

	/**
	 * Image of a block: the chosen one, otherwise the WooCommerce category image.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @param int    $term_id  Term ID.
	 * @param array  $item     Saved block.
	 * @return string
	 */
	private function image_url( $taxonomy, $term_id, $item ) {
		if ( ! empty( $item['img_id'] ) ) {
			$src = wp_get_attachment_image_url( (int) $item['img_id'], 'medium' );
			if ( $src ) {
				return $src;
			}
		}
		if ( ! empty( $item['img_url'] ) ) {
			return $item['img_url'];
		}
		if ( 'product_cat' === $taxonomy ) {
			$thumb_id = (int) get_term_meta( $term_id, 'thumbnail_id', true );
			if ( $thumb_id ) {
				$src = wp_get_attachment_image_url( $thumb_id, 'medium' );
				if ( $src ) {
					return $src;
				}
			}
		}
		return '';
	}

	/**
	 * Link of a term, empty on error.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @param int    $term_id  Term ID.
	 * @return string
	 */
	private function term_link( $taxonomy, $term_id ) {
		$link = get_term_link( (int) $term_id, $taxonomy );
		return is_wp_error( $link ) ? '' : $link;
	}

	/**
	 * Links shown under a block.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @param int    $term_id  Term ID.
	 * @param array  $item     Saved block.
	 * @return WP_Term[]
	 */
	private function menu_terms( $taxonomy, $term_id, $item ) {
		if ( ! empty( $item['use_children'] ) ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
					'parent'     => $term_id,
					'number'     => 6,
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);
			return is_wp_error( $terms ) ? array() : $terms;
		}
		$terms = array();
		if ( ! empty( $item['children'] ) && is_array( $item['children'] ) ) {
			foreach ( $item['children'] as $cid ) {
				$ct = get_term( (int) $cid, $taxonomy );
				if ( $ct instanceof WP_Term ) {
					$terms[] = $ct;
				}
			}
		}
		return $terms;
	}

	/**
	 * The [tecnikgeek_category_grid] shortcode.
	 *
	 * @param array|string $atts Attributes.
	 * @return string
	 */
	public function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'class' => '' ), $atts, 'tecnikgeek_category_grid' );
		$opts = self::get_options();
		if ( empty( $opts['items'] ) ) {
			return '';
		}

		wp_enqueue_style( 'tecnikgeek-category-front' );

		$style = sprintf(
			'--tk-gap:%dpx;--tk-thumb:%dpx;--tk-block-w:%dpx;--tk-block-h:%dpx;--tk-font:%dpx;--tk-mobile-w:%d%%;',
			(int) $opts['gap'],
			(int) $opts['thumb'],
			(int) $opts['block_w'],
			(int) $opts['block_h'],
			(int) $opts['font'],
			(int) $opts['mobile_w']
		);

		ob_start();
		?>
		<div class="tkcg-container tecnikgeek-category-grid <?php echo esc_attr( $atts['class'] ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<?php
			foreach ( $opts['items'] as $item ) :
				$taxonomy = isset( $item['taxonomy'] ) ? $item['taxonomy'] : self::default_taxonomy();
				if ( ! taxonomy_exists( $taxonomy ) ) {
					continue;
				}
				$term_id = (int) $item['term_id'];
				$term    = get_term( $term_id, $taxonomy );
				if ( ! $term instanceof WP_Term ) {
					continue;
				}
				$title      = ! empty( $item['title'] ) ? $item['title'] : $term->name;
				$img        = $this->image_url( $taxonomy, $term_id, $item );
				$link       = $this->term_link( $taxonomy, $term_id );
				$menu_terms = $this->menu_terms( $taxonomy, $term_id, $item );
				?>
				<div class="tkcg-block">
					<div class="tkcg-content">
						<a class="tkcg-thumb" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
							<?php if ( $img ) : ?>
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
							<?php else : ?>
								<span class="tecnikgeek-category-thumb-fallback" aria-hidden="true"></span>
							<?php endif; ?>
						</a>
						<a class="tkcg-title" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>
					</div>
					<div class="tkcg-menu">
						<ul>
							<?php if ( $menu_terms ) : ?>
								<?php foreach ( $menu_terms as $mt ) : ?>
									<li><a href="<?php echo esc_url( $this->term_link( $taxonomy, $mt->term_id ) ); ?>"><?php echo esc_html( $mt->name ); ?></a></li>
								<?php endforeach; ?>
							<?php else : ?>
								<li class="tecnikgeek-category-empty">&mdash;</li>
							<?php endif; ?>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		return ob_get_clean();
	}
}
