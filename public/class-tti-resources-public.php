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
		wp_enqueue_style( 'jquery-ui-css', 'https://code.jquery.com/ui/1.14.0/themes/blitzer/jquery-ui.css' );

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
		wp_enqueue_script( 'jquery-ui', 'https://code.jquery.com/ui/1.14.0/jquery-ui.min.js' );

	}

	/**
	 * Add custom post type template (non-Kadence themes only)
	 *
	 * When Kadence is active, we hook into kadence_archive instead.
	 * This fallback template is only used for non-Kadence themes.
	 *
	 * @since    1.0.1
	 * @since    2.0.0 Only applies to non-Kadence themes
	 */
	public function get_custom_post_type_template( $archive_template ) {
		// Only override template for non-Kadence themes
		// Kadence themes use the kadence_archive hook instead
		if ( is_post_type_archive( 'resource' ) && ! tti_resources_is_kadence_theme() ) {
			$archive_template = dirname( __FILE__ ) . '/archive-resource.php';
		}
		return $archive_template;
	}

	/**
	 * Render custom archive content for Kadence themes
	 *
	 * Hooks into kadence_archive to provide custom resource archive content
	 * while letting Kadence handle the page structure (header, footer, title).
	 *
	 * @since 2.0.0
	 */
	public function render_kadence_archive() {
		// Only handle resource archives
		if ( ! is_post_type_archive( 'resource' ) ) {
			return;
		}

		// Remove Kadence's default archive rendering
		remove_action( 'kadence_archive', 'Kadence\archive_markup', 10 );

		// Render our custom archive content
		tti_resources_render_archive_content();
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
