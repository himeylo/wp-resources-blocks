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

	public function ttiresources_acf_fields_taxonomy_result( $text, $term, $field, $post_id ) {

		if ( $term->slug == 'sponsored-project' ) {
			$text = $term->slug;
		} else {
			$text = null;
		}

		return $text;

	}

	/**
	 * Display admin notice if ACF is not active
	 *
	 * @since 2.0.0
	 */
	public function acf_dependency_notice() {
		// Only show to users who can install plugins
		if ( ! current_user_can( 'install_plugins' ) ) {
			return;
		}

		// Don't show if ACF is active
		if ( class_exists( 'ACF' ) ) {
			return;
		}

		// Check if notice was dismissed
		if ( get_option( 'tti_resources_acf_notice_dismissed' ) ) {
			return;
		}

		$install_url = wp_nonce_url(
			admin_url( 'plugin-install.php?s=advanced+custom+fields&tab=search&type=term' ),
			'install-plugin_advanced-custom-fields'
		);
		?>
		<div class="notice notice-warning is-dismissible" data-notice="tti-resources-acf">
			<p>
				<strong><?php esc_html_e( 'TTI Resources requires Advanced Custom Fields.', 'tti-resources' ); ?></strong>
				<?php
				printf(
					/* translators: %s: Link to install ACF */
					esc_html__( 'Please %s for full functionality.', 'tti-resources' ),
					'<a href="' . esc_url( $install_url ) . '">' . esc_html__( 'install and activate the ACF plugin', 'tti-resources' ) . '</a>'
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Check if Kadence theme is active
	 *
	 * @since 2.0.0
	 * @return bool
	 */
	private function is_kadence_active() {
		$theme = wp_get_theme();
		return ( 'kadence' === $theme->get_template() );
	}

	/**
	 * Add settings page to admin menu
	 *
	 * When Kadence is active, settings are in the Customizer.
	 * Otherwise, add settings under Resources menu.
	 *
	 * @since 2.0.0
	 */
	public function add_settings_page() {
		// Skip if Kadence is active (settings are in Customizer)
		if ( $this->is_kadence_active() ) {
			return;
		}

		// Add settings under Resources menu
		add_submenu_page(
			'edit.php?post_type=resource',
			__( 'Resources Settings', 'tti-resources' ),
			__( 'Settings', 'tti-resources' ),
			'manage_options',
			'tti-resources-settings',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register plugin settings
	 *
	 * @since 2.0.0
	 */
	public function register_settings() {
		register_setting(
			'tti_resources_options',
			'tti_resources_settings',
			array( $this, 'sanitize_settings' )
		);

		add_settings_section(
			'tti_resources_display_section',
			__( 'Display Options', 'tti-resources' ),
			array( $this, 'render_display_section' ),
			'tti-resources-settings'
		);

		add_settings_field(
			'show_featured',
			__( 'Show Featured Section', 'tti-resources' ),
			array( $this, 'render_checkbox_field' ),
			'tti-resources-settings',
			'tti_resources_display_section',
			array(
				'id'          => 'show_featured',
				'description' => __( 'Display featured resources at the top of the archive. To feature a resource, assign it to the "Featured" resource type (Resources → Resource Types).', 'tti-resources' ),
			)
		);

		add_settings_field(
			'show_sidebar',
			__( 'Show Sidebar', 'tti-resources' ),
			array( $this, 'render_checkbox_field' ),
			'tti-resources-settings',
			'tti_resources_display_section',
			array(
				'id'          => 'show_sidebar',
				'description' => __( 'Display the filtering sidebar', 'tti-resources' ),
			)
		);

		add_settings_field(
			'show_year_filter',
			__( 'Show Year Filter', 'tti-resources' ),
			array( $this, 'render_checkbox_field' ),
			'tti-resources-settings',
			'tti_resources_display_section',
			array(
				'id'          => 'show_year_filter',
				'description' => __( 'Display the publication year range slider in the sidebar', 'tti-resources' ),
			)
		);
	}

	/**
	 * Sanitize settings before saving
	 *
	 * @since 2.0.0
	 * @param array $input Raw input values
	 * @return array Sanitized values
	 */
	public function sanitize_settings( $input ) {
		$sanitized = array();

		$checkboxes = array( 'show_featured', 'show_sidebar', 'show_year_filter' );

		foreach ( $checkboxes as $key ) {
			$sanitized[ $key ] = isset( $input[ $key ] ) && $input[ $key ] ? true : false;
		}

		return $sanitized;
	}

	/**
	 * Render the display section description
	 *
	 * @since 2.0.0
	 */
	public function render_display_section() {
		echo '<p>' . esc_html__( 'Configure which elements are displayed on the Resources archive page.', 'tti-resources' ) . '</p>';
	}

	/**
	 * Render a checkbox field
	 *
	 * @since 2.0.0
	 * @param array $args Field arguments
	 */
	public function render_checkbox_field( $args ) {
		$options = get_option( 'tti_resources_settings', array() );
		$id      = $args['id'];
		$checked = isset( $options[ $id ] ) ? $options[ $id ] : true; // Default to true
		?>
		<label for="tti_resources_<?php echo esc_attr( $id ); ?>">
			<input
				type="checkbox"
				id="tti_resources_<?php echo esc_attr( $id ); ?>"
				name="tti_resources_settings[<?php echo esc_attr( $id ); ?>]"
				value="1"
				<?php checked( $checked, true ); ?>
			/>
			<?php echo esc_html( $args['description'] ); ?>
		</label>
		<?php
	}

	/**
	 * Render the settings page
	 *
	 * @since 2.0.0
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Show success message if settings were saved
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error(
				'tti_resources_messages',
				'tti_resources_message',
				__( 'Settings saved.', 'tti-resources' ),
				'updated'
			);
		}

		settings_errors( 'tti_resources_messages' );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'tti_resources_options' );
				do_settings_sections( 'tti-resources-settings' );
				submit_button( __( 'Save Settings', 'tti-resources' ) );
				?>
			</form>
		</div>
		<?php
	}

}
