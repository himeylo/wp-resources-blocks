<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://tti.tamu.edu/communications
 * @since             1.0.0
 * @package           TTI_Resources
 *
 * @wordpress-plugin
 * Plugin Name:       TTI Resources plugin
 * Plugin URI:        https://github.com/ttitamu/tti-resources
 * Description:       Creates the custom post types, taxonomies, and templates for Resources
 * Version:           1.0.0
 * Author:            TTI Communications
 * Author URI:        https://tti.tamu.edu/communications
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tti-resources
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/*define( 'TTI_RESOURCES_NAME', 'tti-resources' );
// define( 'PLUGIN_NAME_VERSION', '1.0.0' );
// define( 'PLUGIN_NAME_URL', plugin_dir_url( __FILE__ ) );
define( 'TTI_RESOURCES_PATH', plugin_dir_path( __FILE__ ) );*/


/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'TTI_RESOURCES_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-tti-resources-activator.php
 */
function activate_tti_resources() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-tti-resources-activator.php';
	TTI_Resources_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-tti-resources-deactivator.php
 */
function deactivate_tti_resources() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-tti-resources-deactivator.php';
	TTI_Resources_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_tti_resources' );
register_deactivation_hook( __FILE__, 'deactivate_tti_resources' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-tti-resources.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_tti_resources() {

	$plugin = new TTI_Resources();
	$plugin->run();

}
run_tti_resources();
