=== TecnikGeek Category Grid ===
Contributors: tecnikgeek
Donate link: https://pietrodefilippis.it/donazione/
Tags: categories, category grid, shortcode, woocommerce, sub-categories
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A grid of categories with round images and sub-category links, set up once and placed anywhere with a shortcode.

== Description ==

Category Grid builds a grid of categories. Each block shows a round image and a title, with the links to its sub-categories under it. You set the grid up once in the admin and show it anywhere with the `[tecnikgeek_category_grid]` shortcode: change an image tomorrow and it changes everywhere.

= Features =

* Blocks for WooCommerce product categories, post categories or tags.
* Links under each block: chosen by hand, or the sub-categories picked automatically (up to six).
* Image from the Media Library, from an address, or the image of the WooCommerce category when left empty.
* Optional title for each block, without changing the real category name.
* Blocks reordered by drag and drop.
* Gap, image size, block width and height, link font size and width on mobile you can set.
* The front-end style is loaded only on the pages that show the grid.
* Works with any theme and with page builders that run shortcodes.
* No external requests, no tracking, no premium version: every feature is included.
* Italian, French, Spanish, Russian and Chinese included.

== Installation ==

1. Upload the `tecnikgeek-category` folder to `/wp-content/plugins/`, or install the plugin from the Plugins screen.
2. Activate it.
3. Open **Category Grid** in the admin menu and add your blocks.
4. Save, then put `[tecnikgeek_category_grid]` in a page, a post or a widget.

== Frequently Asked Questions ==

= Does it work without WooCommerce? =

Yes. Without WooCommerce it uses the post categories and tags.

= Can I add my own class for styling? =

Yes: `[tecnikgeek_category_grid class="my-class"]`.

= Where does the image of a block come from? =

From the image you choose for the block. If you leave it empty and the block is a WooCommerce product category, the grid uses the image of that category.

= Does the block title change the category name? =

No, it is only the label shown in the grid.

= What happens to my grid when I delete the plugin? =

Deleting the plugin from the Plugins screen removes its settings. Deactivating it keeps them.

== Screenshots ==

1. The grid on the site: round images, titles and sub-category links.
2. The editor: taxonomy, category, title, image and links of each block.
3. The sizes of the grid.

== Changelog ==

= 1.3.3 =
* First release on WordPress.org.
