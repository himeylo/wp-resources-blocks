<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://tti.tamu.edu/communications
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/admin
 * @author     TTI Communications <webadmin@tti.tamu.edu>
 */
class TTI_Resources_Admin {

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
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in TTI_Resources_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The TTI_Resources_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/tti-resources-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in TTI_Resources_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The TTI_Resources_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/tti-resources-admin.js', array( 'jquery' ), $this->version, false );

	}


	public function ttiresources_acf_json_filename( $filename, $post, $load_path) {

		$parts = explode('_', $post['key']);
		$type = $parts[0];
		$filename = str_replace(
			array(' ','_'),
			array('-','-'),
			$post['title']
		);

		$filename = $type . '_' . strtolower( $filename ) . '.json';

		return $filename;
	}

	public function ttiresources_acf_json_save_point($path)
	{

		$path =  plugin_dir_path( __FILE__ ) . 'acf';

		return $path;
	}

	// Load acf field groups
	public function ttiresources_acf_json_load_point($paths)
	{

		// remove original path (optional)
		// unset($paths[0]);
		$paths[] =  plugin_dir_path( __FILE__ ) . 'acf';

		return $paths;
	}

	public function ttiresources_acf_fields_taxonomy_query( $args, $field, $post_id ) {

		$args['orderby'] = 'count';
		$args['hide_empty'] = true;

		// $args['tax_query'] = array(
		// 	// 'relation' => 'OR',
		// 	array(
		// 		'taxonomy' => 'post_tag',
		// 		'field' => 'slug',
		// 		'terms' => array( 'sponsored-project', 'featured' ),
		// 		'operator' => 'EXISTS',
		// 	),
		// );

		return $args;
}

public function ttiresources_acf_fields_taxonomy_result( $text, $term, $field, $post_id ) {

	if ( $term->slug == 'sponsored-project' ) {
		$text = $term->slug;
	} else {
		$text = null;
	}

	return $text;

}


}
