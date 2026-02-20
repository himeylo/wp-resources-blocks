<?php

/**
 * Fired during plugin activation
 *
 * @link       https://tti.tamu.edu/communications
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 * @author     TTI Communications <webadmin@tti.tamu.edu>
 */
class TTI_Resources_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {

        /**
         * Custom Post Types
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-tti-resources-post_types.php';
        $plugin_post_types = new TTI_Resources_Post_Types();

        /**
         * The problem with the initial activation code is that when the activation hook runs, it's after the init hook has run,
         * so hooking into init from the activation hook won't do anything.
         * You don't need to register the CPT within the activation function unless you need rewrite rules to be added
         * via flush_rewrite_rules() on activation. In that case, you'll want to register the CPT normally, via the
         * loader on the init hook, and also re-register it within the activation function and
         * call flush_rewrite_rules() to add the CPT rewrite rules.
         *
         * @link https://github.com/DevinVinson/WordPress-Plugin-Boilerplate/issues/261
         */
        $plugin_post_types->create_custom_post_type();

        /**
         * This is only required if the custom post type has rewrite!
         *
         * Remove rewrite rules and then recreate rewrite rules.
         *
         * This function is useful when used with custom post types as it allows for automatic flushing of the WordPress
         * rewrite rules (usually needs to be done manually for new custom post types).
         * However, this is an expensive operation so it should only be used when absolutely necessary.
         * See Usage section for more details.
         *
         * Flushing the rewrite rules is an expensive operation, there are tutorials and examples that suggest
         * executing it on the 'init' hook. This is bad practice. It should be executed either
         * on the 'shutdown' hook, or on plugin/theme (de)activation.
         *
         * @link https://codex.wordpress.org/Function_Reference/flush_rewrite_rules
         */
        flush_rewrite_rules();

        /**
         * Create default taxonomy terms
         */
        self::create_default_terms();

	}

	/**
	 * Create default taxonomy terms needed by the plugin.
	 *
	 * @since 2.0.0
	 */
	private static function create_default_terms() {
		// Create "Featured" term in resource_type taxonomy if it doesn't exist
		if ( ! term_exists( 'featured', 'resource_type' ) ) {
			wp_insert_term(
				'Featured',
				'resource_type',
				array(
					'slug'        => 'featured',
					'description' => 'Resources assigned to this type will appear in the Featured section at the top of the Resources archive. Add a featured image and excerpt to each featured resource for best display.',
				)
			);
		}
	}

}
