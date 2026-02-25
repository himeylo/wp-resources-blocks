<?php
/**
 * Kadence Customizer Integration
 *
 * Adds TTI Resources options to Kadence's existing Customizer sections.
 *
 * @link       https://github.com/ttitamu/tti-resources-plugin
 * @since      2.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/admin
 */

/**
 * Define custom control classes when customizer loads.
 *
 * Hooked at priority 5 to ensure classes exist before main registration at priority 10.
 */
add_action( 'customize_register', 'tti_resources_define_customizer_controls', 5 );

function tti_resources_define_customizer_controls() {
	// Header Control - displays a styled section title (matches Kadence title controls)
	if ( ! class_exists( 'TTI_Resources_Customizer_Header_Control' ) ) {
		class TTI_Resources_Customizer_Header_Control extends WP_Customize_Control {
			public $type = 'kadence_title_control';

			public function render_content() {
				?>
				<div class="kadence-control-field kadence-title-control">
					<span class="customize-control-title">
						<?php echo esc_html( $this->label ); ?>
					</span>
				</div>
				<?php
			}
		}
	}

	// Toggle Control - displays a toggle switch
	if ( ! class_exists( 'TTI_Resources_Customizer_Toggle_Control' ) ) {
		class TTI_Resources_Customizer_Toggle_Control extends WP_Customize_Control {
			public $type = 'tti_resources_toggle';

			public function render_content() {
				$input_id = '_customize-input-' . $this->id;
				?>
				<div class="tti-toggle-control">
					<div class="tti-toggle-wrap" style="display: flex; align-items: center; justify-content: space-between;">
						<label for="<?php echo esc_attr( $input_id ); ?>" class="customize-control-title" style="flex: 1;">
							<?php echo esc_html( $this->label ); ?>
						</label>
						<label class="tti-toggle-switch" style="position: relative; display: inline-block; width: 36px; height: 20px; flex-shrink: 0;">
							<input
								id="<?php echo esc_attr( $input_id ); ?>"
								type="checkbox"
								value="<?php echo esc_attr( $this->value() ); ?>"
								<?php $this->link(); ?>
								<?php checked( $this->value() ); ?>
								style="opacity: 0; width: 0; height: 0;"
							/>
							<span class="tti-toggle-slider" style="
								position: absolute;
								cursor: pointer;
								top: 0;
								left: 0;
								right: 0;
								bottom: 0;
								background-color: <?php echo $this->value() ? '#2271b1' : '#ccc'; ?>;
								transition: .3s;
								border-radius: 20px;
							"></span>
							<span class="tti-toggle-knob" style="
								position: absolute;
								content: '';
								height: 14px;
								width: 14px;
								left: <?php echo $this->value() ? '19px' : '3px'; ?>;
								bottom: 3px;
								background-color: white;
								transition: .3s;
								border-radius: 50%;
							"></span>
						</label>
					</div>
					<?php if ( ! empty( $this->description ) ) : ?>
						<span class="description customize-control-description" style="margin-top: 5px; display: block;">
							<?php echo esc_html( $this->description ); ?>
						</span>
					<?php endif; ?>
				</div>
				<script>
					(function() {
						var input = document.getElementById('<?php echo esc_js( $input_id ); ?>');
						if (input) {
							input.addEventListener('change', function() {
								var slider = this.parentElement.querySelector('.tti-toggle-slider');
								var knob = this.parentElement.querySelector('.tti-toggle-knob');
								if (this.checked) {
									slider.style.backgroundColor = '#2271b1';
									knob.style.left = '19px';
								} else {
									slider.style.backgroundColor = '#ccc';
									knob.style.left = '3px';
								}
							});
						}
					})();
				</script>
				<?php
			}
		}
	}
}

/**
 * Class TTI_Resources_Customizer
 *
 * Handles integration with Kadence Theme's customizer.
 * Adds plugin controls directly to Kadence's existing resource_archive section.
 */
class TTI_Resources_Customizer {

	/**
	 * The section ID where Kadence puts CPT archive settings.
	 * Kadence uses pattern: kadence_customizer_{post_type_name}_archive
	 *
	 * @var string
	 */
	private $kadence_section = 'kadence_customizer_resource_archive';

	/**
	 * Register customizer settings and controls
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	public function register( $wp_customize ) {
		// Only add to Kadence's customizer if Kadence is active
		if ( ! $this->is_kadence_active() ) {
			return;
		}

		// Register our settings
		$this->register_settings( $wp_customize );

		// Add controls directly to Kadence's existing section
		$this->add_controls( $wp_customize );
	}

	/**
	 * Check if Kadence theme is active
	 *
	 * @return bool
	 */
	private function is_kadence_active() {
		$theme = wp_get_theme();
		return ( 'kadence' === $theme->get_template() );
	}

	/**
	 * Register settings
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function register_settings( $wp_customize ) {
		// Note: show_breadcrumbs removed - now controlled by Kadence's Archive Title section
		$settings = array(
			'show_featured',
			'show_sidebar',
			'show_year_filter',
		);

		foreach ( $settings as $setting ) {
			$wp_customize->add_setting(
				'tti_resources_settings[' . $setting . ']',
				array(
					'type'              => 'option',
					'default'           => true,
					'sanitize_callback' => array( $this, 'sanitize_checkbox' ),
					'transport'         => 'refresh',
				)
			);
		}
	}

	/**
	 * Add controls to Kadence's existing resource_archive section
	 *
	 * Uses high priority numbers (90+) so our controls appear after
	 * Kadence's built-in controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	private function add_controls( $wp_customize ) {
		// Add header for plugin options
		$wp_customize->add_setting(
			'tti_resources_header',
			array(
				'sanitize_callback' => '__return_empty_string',
			)
		);
		$wp_customize->add_control(
			new TTI_Resources_Customizer_Header_Control(
				$wp_customize,
				'tti_resources_header',
				array(
					'label'    => __( 'TTI Resources Plugin', 'tti-resources' ),
					'section'  => $this->kadence_section,
					'priority' => 90,
				)
			)
		);

		// Show Featured Section
		$wp_customize->add_control(
			new TTI_Resources_Customizer_Toggle_Control(
				$wp_customize,
				'tti_resources_show_featured',
				array(
					'label'       => __( 'Show Featured Section', 'tti-resources' ),
					'description' => __( 'Display featured resources at the top of the archive. To feature a resource, assign it the "Featured" tag (Resources → Tags).', 'tti-resources' ),
					'section'     => $this->kadence_section,
					'settings'    => 'tti_resources_settings[show_featured]',
					'priority'    => 91,
				)
			)
		);

		// Show Sidebar
		$wp_customize->add_control(
			new TTI_Resources_Customizer_Toggle_Control(
				$wp_customize,
				'tti_resources_show_sidebar',
				array(
					'label'       => __( 'Show Filter Sidebar', 'tti-resources' ),
					'description' => __( 'Display the topic/year filtering sidebar', 'tti-resources' ),
					'section'     => $this->kadence_section,
					'settings'    => 'tti_resources_settings[show_sidebar]',
					'priority'    => 92,
				)
			)
		);

		// Show Year Filter
		$wp_customize->add_control(
			new TTI_Resources_Customizer_Toggle_Control(
				$wp_customize,
				'tti_resources_show_year_filter',
				array(
					'label'       => __( 'Show Year Filter', 'tti-resources' ),
					'description' => __( 'Display the publication year range slider in the sidebar', 'tti-resources' ),
					'section'     => $this->kadence_section,
					'settings'    => 'tti_resources_settings[show_year_filter]',
					'priority'    => 93,
				)
			)
		);
	}

	/**
	 * Sanitize checkbox value
	 *
	 * @param mixed $value Value to sanitize.
	 * @return bool
	 */
	public function sanitize_checkbox( $value ) {
		return (bool) $value;
	}
}
