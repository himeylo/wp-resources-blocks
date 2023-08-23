<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://tti.tamu.edu/communications
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 * @author     TTI Communications <webadmin@tti.tamu.edu>
 */
class TTI_Resources_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'tti-resources',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
