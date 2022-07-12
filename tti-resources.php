<?php
/**
 * Plugin Name: TTIStarter Resources
 * Description: Creates the custom post types and taxonomies for Resources
 *
 * Author: TTI Communications
 * Version: 1.0.0
 * Author URI: http://tti.tamu.edu/communications
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

include( 'inc/tti-post-types.php' );
include( 'inc/tti-taxonomies.php' );

add_action( 'init', 'ttiresources_post_types' );
add_action( 'init', 'ttiresources_taxonomies' );

register_activation_hook( __FILE__, 'tti_activate' );

function tti_activate() {
  ttiresources_post_types();
  ttiresources_taxonomies();
  flush_rewrite_rules();
}