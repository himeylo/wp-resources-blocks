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
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/tti-resources-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		// No admin JavaScript currently needed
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

	/**
	 * Register term meta for topic icons.
	 *
	 * @since 2.1.0
	 */
	public function register_term_meta() {
		$taxonomies = array( 'focus-area', 'post_tag' );
		foreach ( $taxonomies as $taxonomy ) {
			register_meta( 'term', '_tti_topic_icon', array(
				'type'              => 'integer',
				'description'       => 'Attachment ID for topic icon',
				'single'            => true,
				'sanitize_callback' => 'absint',
				'show_in_rest'      => true,
				'object_subtype'    => $taxonomy,
			) );
		}
	}

	/**
	 * Enqueue media uploader on term edit screens.
	 *
	 * @since 2.1.0
	 * @param string $hook_suffix Admin page hook suffix.
	 */
	public function enqueue_term_icon_scripts( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'edit-tags.php', 'term.php' ), true ) ) {
			return;
		}

		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->taxonomy, array( 'focus-area', 'post_tag' ), true ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script(
			'tti-term-icon-uploader',
			plugin_dir_url( __FILE__ ) . 'js/term-icon-uploader.js',
			array( 'jquery' ),
			$this->version,
			true
		);
	}

	/**
	 * Add icon field to "Add New Term" form.
	 *
	 * @since 2.1.0
	 */
	public function term_icon_add_form_field() {
		?>
		<div class="form-field">
			<label><?php esc_html_e( 'Topic Icon', 'tti-resources' ); ?></label>
			<div class="tti-term-icon-wrap">
				<div class="tti-term-icon-preview"></div>
				<input type="hidden" name="tti_topic_icon" class="tti-term-icon-id" value="" />
				<button type="button" class="button tti-term-icon-upload"><?php esc_html_e( 'Upload Icon', 'tti-resources' ); ?></button>
				<button type="button" class="button tti-term-icon-remove" style="display:none;"><?php esc_html_e( 'Remove Icon', 'tti-resources' ); ?></button>
			</div>
			<p class="description"><?php esc_html_e( 'Small icon displayed next to this topic in the resources archive.', 'tti-resources' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Add icon field to "Edit Term" form.
	 *
	 * @since 2.1.0
	 * @param WP_Term $term Current term object.
	 */
	public function term_icon_edit_form_field( $term ) {
		$icon_id  = get_term_meta( $term->term_id, '_tti_topic_icon', true );
		$icon_url = $icon_id ? wp_get_attachment_image_url( $icon_id, 'thumbnail' ) : '';
		?>
		<tr class="form-field">
			<th scope="row"><label><?php esc_html_e( 'Topic Icon', 'tti-resources' ); ?></label></th>
			<td>
				<div class="tti-term-icon-wrap">
					<div class="tti-term-icon-preview">
						<?php if ( $icon_url ) : ?>
							<img src="<?php echo esc_url( $icon_url ); ?>" style="max-width:60px;height:auto;" />
						<?php endif; ?>
					</div>
					<input type="hidden" name="tti_topic_icon" class="tti-term-icon-id" value="<?php echo esc_attr( $icon_id ); ?>" />
					<button type="button" class="button tti-term-icon-upload"><?php echo $icon_id ? esc_html__( 'Change Icon', 'tti-resources' ) : esc_html__( 'Upload Icon', 'tti-resources' ); ?></button>
					<button type="button" class="button tti-term-icon-remove" <?php echo $icon_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Remove Icon', 'tti-resources' ); ?></button>
				</div>
				<p class="description"><?php esc_html_e( 'Small icon displayed next to this topic in the resources archive.', 'tti-resources' ); ?></p>
			</td>
		</tr>
		<?php
	}

	/**
	 * Save term icon meta on term create/edit.
	 *
	 * @since 2.1.0
	 * @param int $term_id Term ID.
	 */
	public function save_term_icon( $term_id ) {
		if ( ! current_user_can( 'edit_term', $term_id ) ) {
			return;
		}

		// Defense-in-depth nonce check (WP core already verifies before firing this hook).
		$nonce_valid = wp_verify_nonce( $_POST['_wpnonce'] ?? '', 'update-tag_' . $term_id )
		            || wp_verify_nonce( $_POST['_wpnonce_add-tag'] ?? '', 'add-tag' );

		if ( ! $nonce_valid ) {
			return;
		}

		if ( ! isset( $_POST['tti_topic_icon'] ) ) {
			return;
		}

		$icon_id = absint( $_POST['tti_topic_icon'] );
		if ( $icon_id ) {
			update_term_meta( $term_id, '_tti_topic_icon', $icon_id );
		} else {
			delete_term_meta( $term_id, '_tti_topic_icon' );
		}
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
	 * Add settings page to admin menu.
	 *
	 * @since 2.0.0
	 */
	public function add_settings_page() {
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
			'disable_archive',
			__( 'Disable Archive Page', 'tti-resources' ),
			array( $this, 'render_checkbox_field' ),
			'tti-resources-settings',
			'tti_resources_display_section',
			array(
				'id'          => 'disable_archive',
				'description' => __( 'Disable the default archive at /resources/ so a block page can be used instead. Individual resources remain at /resources/slug/.', 'tti-resources' ),
				'default'     => false,
			)
		);

		add_settings_field(
			'show_featured',
			__( 'Show Featured Section', 'tti-resources' ),
			array( $this, 'render_checkbox_field' ),
			'tti-resources-settings',
			'tti_resources_display_section',
			array(
				'id'          => 'show_featured',
				'description' => __( 'Display featured resources at the top of the archive. To feature a resource, assign it the "Featured" tag.', 'tti-resources' ),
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

		$checkboxes = array( 'disable_archive', 'show_featured', 'show_sidebar', 'show_year_filter' );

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
		$default = isset( $args['default'] ) ? $args['default'] : true;
		$checked = isset( $options[ $id ] ) ? $options[ $id ] : $default;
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

	/**
	 * Reorder Resources submenu items.
	 *
	 * Places Resource Formats and Focus Areas before Tags,
	 * with Categories last.
	 *
	 * @since 2.0.0
	 */
	public function reorder_resources_submenu() {
		global $submenu;
		$parent = 'edit.php?post_type=resource';
		if ( empty( $submenu[ $parent ] ) ) {
			return;
		}

		$items      = $submenu[ $parent ];
		$top        = array();
		$custom     = array();
		$tags       = array();
		$categories = array();
		$other      = array();

		foreach ( $items as $key => $item ) {
			$url = $item[2];
			if ( strpos( $url, 'taxonomy=resource_format' ) !== false || strpos( $url, 'taxonomy=focus-area' ) !== false ) {
				$custom[ $key ] = $item;
			} elseif ( strpos( $url, 'taxonomy=post_tag' ) !== false ) {
				$tags[ $key ] = $item;
			} elseif ( strpos( $url, 'taxonomy=category' ) !== false ) {
				$categories[ $key ] = $item;
			} elseif ( $url === 'edit.php?post_type=resource' || $url === 'post-new.php?post_type=resource' ) {
				$top[ $key ] = $item;
			} else {
				$other[ $key ] = $item;
			}
		}

		$submenu[ $parent ] = array_values( array_merge( $top, $custom, $tags, $other, $categories ) );
	}

}
