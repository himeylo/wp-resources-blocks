<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://tti.tamu.edu/communications
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 * @author     TTI Communications <webadmin@tti.tamu.edu>
 */
class TTI_Resources_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {

    /**
     * This only required if custom post type has rewrite!
     */
    flush_rewrite_rules(); // so probably not required

	}

}
