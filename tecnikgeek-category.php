<?php
/**
 * Plugin Name:       TecnikGeek Category Grid
 * Plugin URI:        https://pietrodefilippis.it/plugin/tk-category/
 * Description:       Builds a grid of categories with image, title and sub-category links, set up once in the admin and placed anywhere with the [tecnikgeek_category_grid] shortcode.
 * Version:           1.3.3
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            TecnikGeek
 * Author URI:        https://pietrodefilippis.it
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tecnikgeek-category
 * Domain Path:       /languages
 * Category:          Aspetto
 * Category Emoji:    🗂️
 *
 * @package tecnikgeek-category
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/other-copy.php';
require_once __DIR__ . '/includes/panel-look.php';

if ( ! defined( 'TKGEEK_CG_VER' ) ) {
	define( 'TKGEEK_CG_VER', '1.3.3' );
}
define( 'TKGEEK_CG_FILE', __FILE__ );
define( 'TKGEEK_CG_DIR', plugin_dir_path( __FILE__ ) );
define( 'TKGEEK_CG_URL', plugin_dir_url( __FILE__ ) );

/* Fixed links: no call to external servers. */
define( 'TKGEEK_CG_SUPPORT_URL', 'https://pietrodefilippis.it/contatti/' );
define( 'TKGEEK_CG_DONATION_URL', 'https://pietrodefilippis.it/donazione/' );

require_once TKGEEK_CG_DIR . 'includes/class-tkcatg-grid.php';
require_once TKGEEK_CG_DIR . 'includes/admin-menu.php';


TKGEEK_CG_Grid::instance();
