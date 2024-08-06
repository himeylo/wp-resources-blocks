<?php
/**
* The public-facing functionality of the plugin.
*
* Defines the plugin name, version, and two examples hooks for how to
* enqueue the public-facing stylesheet and JavaScript.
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
	* Register the stylesheets for the public-facing side of the site.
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

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/tti-resources-public.css', array(), $this->version, 'all' );
		wp_enqueue_style("jquery-ui-css", "https://code.jquery.com/ui/1.14.0/themes/blitzer/jquery-ui.css");


	}

	/**
	* Register the JavaScript for the public-facing side of the site.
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

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/tti-resources-public.min.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( "jquery-ui", 'https://code.jquery.com/ui/1.14.0/jquery-ui.min.js');


	}

	/**
	 * Add custom post type template
	 *
	 * @since    1.0.1
	 */
	function get_custom_post_type_template( $archive_template ) {
		global $post;

		if ( is_post_type_archive ( 'resource' ) ) {
			$archive_template = dirname( __FILE__ ) . '/archive-resource.php';
		}
		return $archive_template;
	}

}
