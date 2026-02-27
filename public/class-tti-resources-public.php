<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://tti.tamu.edu/communications
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/public
 * @author     TTI Communications <webadmin@tti.tamu.edu>
 */
class TTI_Resources_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Add body class for resources archive
	 *
	 * This is hooked to body_class filter early (via define_public_hooks)
	 * so it runs before the body tag is output.
	 *
	 * @since 2.0.0
	 * @param array $classes Body classes.
	 * @return array Modified body classes.
	 */
	public function add_resources_body_class( $classes ) {
		if ( is_post_type_archive( 'resource' ) ) {
			$classes[] = 'resources';
			$classes[] = 'archive';
		}
		return $classes;
	}

}
