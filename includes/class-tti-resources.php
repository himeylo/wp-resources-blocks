<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://tti.tamu.edu/communications
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 * @author     TTI Communications <webadmin@tti.tamu.edu>
 */
class TTI_Resources {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      TTI_Resources_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'TTI_RESOURCES_VERSION' ) ) {
			$this->version = TTI_RESOURCES_VERSION;
		} else {
			$this->version = '2.3.0';
		}
		$this->plugin_name = 'tti-resources';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_block_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - TTI_Resources_Loader. Orchestrates the hooks of the plugin.
	 * - TTI_Resources_i18n. Defines internationalization functionality.
	 * - TTI_Resources_Admin. Defines all hooks for the admin area.
	 * - TTI_Resources_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-tti-resources-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-tti-resources-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-tti-resources-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-tti-resources-public.php';

    /**
     * The class responsible for registering custom post types
     */
    require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-tti-resources-post_types.php';

		/**
		 * Template functions used by both Kadence hook and fallback template.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/template-functions.php';

		/**
		 * The class responsible for registering Gutenberg blocks.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-tti-resources-blocks.php';

		$this->loader = new TTI_Resources_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the TTI_Resources_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new TTI_Resources_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new TTI_Resources_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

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
    $this->loader->add_action( 'init', $plugin_post_types, 'create_custom_post_type', 999 );

		// Ensure default taxonomy terms exist (runs after CPT/taxonomy registration)
		$this->loader->add_action( 'init', $this, 'ensure_default_terms', 1000 );

		// Save acf field groups
    $this->loader->add_filter('acf/settings/save_json/key=group_5be47231c4ef2', $plugin_admin, 'ttiresources_acf_json_save_point'); // Resources
    $this->loader->add_filter('acf/settings/load_json', $plugin_admin, 'ttiresources_acf_json_load_point');

		// Term icon meta and admin UI
		$this->loader->add_action( 'init', $plugin_admin, 'register_term_meta' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_term_icon_scripts' );

		$icon_taxonomies = array( 'focus-area', 'post_tag' );
		foreach ( $icon_taxonomies as $taxonomy ) {
			$this->loader->add_action( $taxonomy . '_add_form_fields', $plugin_admin, 'term_icon_add_form_field' );
			$this->loader->add_action( $taxonomy . '_edit_form_fields', $plugin_admin, 'term_icon_edit_form_field' );
			$this->loader->add_action( 'created_' . $taxonomy, $plugin_admin, 'save_term_icon' );
			$this->loader->add_action( 'edited_' . $taxonomy, $plugin_admin, 'save_term_icon' );
		}

		// Settings page (under Resources menu)
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_settings_page' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );

		// Reorder Resources submenu (runs late so all items are registered)
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'reorder_resources_submenu', 999 );

		// ACF dependency notice
		$this->loader->add_action( 'admin_notices', $plugin_admin, 'acf_dependency_notice' );

		// Flush rewrite rules when archive setting changes
		$this->loader->add_action( 'update_option_tti_resources_settings', $this, 'flush_rewrite_on_setting_change', 10, 0 );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new TTI_Resources_Public( $this->get_plugin_name(), $this->get_version() );

		// Add body class for resources archive (must be registered early, before body tag is output)
		$this->loader->add_filter( 'body_class', $plugin_public, 'add_resources_body_class' );

	}

	/**
	 * Register all of the hooks related to Gutenberg blocks.
	 *
	 * @since    2.1.0
	 * @access   private
	 */
	private function define_block_hooks() {

		$plugin_blocks = new TTI_Resources_Blocks();

		$this->loader->add_action( 'init', $plugin_blocks, 'register_blocks' );
		$this->loader->add_filter( 'block_categories_all', $plugin_blocks, 'register_block_category' );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->maybe_migrate_resource_type();
		$this->loader->run();
	}

	/**
	 * Migrate resource_type taxonomy terms to post_tag (runs once).
	 *
	 * Moves all resource_type term assignments to equivalent post_tag terms
	 * so the resource_type taxonomy can be retired.
	 *
	 * @since 2.1.0
	 */
	private function maybe_migrate_resource_type() {
		if ( get_option( 'tti_resources_db_version' ) === '2.1.0' ) {
			return;
		}

		// Only run in admin or WP-CLI to avoid frontend performance impact.
		if ( ! is_admin() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return;
		}

		// Ensure taxonomies are registered before migration
		if ( ! taxonomy_exists( 'resource_type' ) ) {
			return;
		}

		$terms = get_terms( array(
			'taxonomy'   => 'resource_type',
			'hide_empty' => false,
		) );

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			update_option( 'tti_resources_db_version', '2.1.0' );
			return;
		}

		foreach ( $terms as $term ) {
			// Create matching post_tag if it doesn't exist
			if ( ! term_exists( $term->slug, 'post_tag' ) ) {
				wp_insert_term( $term->name, 'post_tag', array(
					'slug'        => $term->slug,
					'description' => $term->description,
				) );
			}

			// Find all resources with this resource_type term
			$posts = get_posts( array(
				'post_type'      => 'resource',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'tax_query'      => array(
					array(
						'taxonomy' => 'resource_type',
						'field'    => 'slug',
						'terms'    => $term->slug,
					),
				),
			) );

			// Assign the equivalent post_tag to each resource (append mode)
			foreach ( $posts as $post_id ) {
				wp_set_object_terms( $post_id, $term->slug, 'post_tag', true );
			}
		}

		update_option( 'tti_resources_db_version', '2.1.0' );
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    TTI_Resources_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

	/**
	 * Flush rewrite rules when the archive setting changes.
	 *
	 * @since 2.2.0
	 */
	public function flush_rewrite_on_setting_change() {
		// Schedule flush for next page load (after CPT is re-registered with new args).
		delete_option( 'rewrite_rules' );
	}

	/**
	 * Ensure default taxonomy terms exist.
	 *
	 * Creates required terms if they don't exist. This runs on init
	 * to handle existing installations that weren't activated fresh.
	 *
	 * @since 2.0.0
	 */
	public function ensure_default_terms() {
		// Only run once per request, and only in admin
		static $done = false;
		if ( $done || ! is_admin() ) {
			return;
		}
		$done = true;

		// Create "Featured" term in post_tag taxonomy if it doesn't exist
		if ( ! term_exists( 'featured', 'post_tag' ) ) {
			wp_insert_term(
				'Featured',
				'post_tag',
				array(
					'slug'        => 'featured',
					'description' => 'Resources assigned this tag will appear in the Featured section at the top of the Resources archive. Add a featured image and excerpt to each featured resource for best display.',
				)
			);
		}
	}

}
