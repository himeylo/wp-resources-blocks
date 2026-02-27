<?php
/**
 * Resource Filters Block — Server-side render.
 *
 * Outputs topic filter buttons and year range slider.
 *
 * @since 2.1.0
 * @package TTI_Resources
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$show_topics     = isset( $attributes['showTopicFilters'] ) ? (bool) $attributes['showTopicFilters'] : true;
$show_year       = isset( $attributes['showYearFilter'] ) ? (bool) $attributes['showYearFilter'] : true;
$show_select_all = isset( $attributes['showSelectAll'] ) ? (bool) $attributes['showSelectAll'] : true;
$topic_heading   = isset( $attributes['topicHeading'] ) ? $attributes['topicHeading'] : __( 'Topics', 'tti-resources' );
$year_heading    = isset( $attributes['yearHeading'] ) ? $attributes['yearHeading'] : __( 'Publication Years', 'tti-resources' );
$orientation     = isset( $attributes['orientation'] ) ? esc_attr( $attributes['orientation'] ) : 'vertical';
$section_gap     = isset( $attributes['sectionGap'] ) ? esc_attr( $attributes['sectionGap'] ) : '1.5em';

// Button styling attributes.
$btn_bg            = ! empty( $attributes['buttonBackground'] ) ? esc_attr( $attributes['buttonBackground'] ) : '';
$btn_color         = ! empty( $attributes['buttonTextColor'] ) ? esc_attr( $attributes['buttonTextColor'] ) : '';
$btn_border_color  = ! empty( $attributes['buttonBorderColor'] ) ? esc_attr( $attributes['buttonBorderColor'] ) : '';
$btn_border_width  = isset( $attributes['buttonBorderWidth'] ) ? esc_attr( $attributes['buttonBorderWidth'] ) : '0px';
$btn_border_radius = isset( $attributes['buttonBorderRadius'] ) ? esc_attr( $attributes['buttonBorderRadius'] ) : '4px';
$btn_selected_bg   = ! empty( $attributes['buttonSelectedBackground'] ) ? esc_attr( $attributes['buttonSelectedBackground'] ) : '';
$btn_selected_color = ! empty( $attributes['buttonSelectedTextColor'] ) ? esc_attr( $attributes['buttonSelectedTextColor'] ) : '';

// Heading border attributes.
$heading_bb_color = ! empty( $attributes['headingBorderBottomColor'] ) ? esc_attr( $attributes['headingBorderBottomColor'] ) : '';
$heading_bb_width = ! empty( $attributes['headingBorderBottomWidth'] ) ? esc_attr( $attributes['headingBorderBottomWidth'] ) : '';
$heading_bb_style = ! empty( $attributes['headingBorderBottomStyle'] ) ? esc_attr( $attributes['headingBorderBottomStyle'] ) : '';
// BorderControl may omit style — default to solid when width is set.
if ( $heading_bb_width && ! $heading_bb_style ) {
	$heading_bb_style = 'solid';
}

// Build inline CSS custom properties.
$inline_style = '--tti-filter-section-gap: ' . $section_gap . ';';
if ( $heading_bb_color ) $inline_style .= ' --tti-filter-heading-bb-color: ' . $heading_bb_color . ';';
if ( $heading_bb_width ) $inline_style .= ' --tti-filter-heading-bb-width: ' . $heading_bb_width . ';';
if ( $heading_bb_style ) $inline_style .= ' --tti-filter-heading-bb-style: ' . $heading_bb_style . ';';
if ( $btn_bg ) $inline_style .= ' --tti-btn-bg: ' . $btn_bg . ';';
if ( $btn_color ) $inline_style .= ' --tti-btn-color: ' . $btn_color . ';';
if ( $btn_border_color ) $inline_style .= ' --tti-btn-border-color: ' . $btn_border_color . ';';
if ( $btn_border_width && '0px' !== $btn_border_width ) $inline_style .= ' --tti-btn-border-width: ' . $btn_border_width . ';';
if ( $btn_border_radius && '0px' !== $btn_border_radius ) $inline_style .= ' --tti-btn-border-radius: ' . $btn_border_radius . ';';
if ( $btn_selected_bg ) $inline_style .= ' --tti-btn-selected-bg: ' . $btn_selected_bg . ';';
if ( $btn_selected_color ) $inline_style .= ' --tti-btn-selected-color: ' . $btn_selected_color . ';';

$wrapper_attributes = get_block_wrapper_attributes( array(
	'data-tti-resource-filters' => '',
	'data-orientation'          => $orientation,
	'style'                     => $inline_style,
) );
?>
<div <?php echo $wrapper_attributes; ?>>
	<?php
	// ── Year filter ────────────────────────────────────────────────
	if ( $show_year && function_exists( 'tti_resources_has_year_range' ) && tti_resources_has_year_range() ) :
		// Calculate min/max years.
		$resources = get_posts( array(
			'post_type'      => 'resource',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		) );
		$years = array();
		foreach ( $resources as $rid ) {
			$date = function_exists( 'get_field' )
				? get_field( 'resource_date', $rid )
				: get_post_meta( $rid, 'resource_date', true );
			if ( $date && preg_match( '/\b(19|20)\d{2}\b/', $date, $m ) ) {
				$years[ $m[0] ] = true;
			}
		}
		$year_keys = array_keys( $years );
		if ( ! empty( $year_keys ) ) :
		$min_year  = min( $year_keys );
		$max_year  = max( $year_keys );
		?>
		<div class="tti-year-slider">
			<h2><?php echo esc_html( $year_heading ); ?></h2>
			<span class="tti-year-display" aria-live="polite" aria-atomic="true"><?php esc_html_e( 'All years', 'tti-resources' ); ?></span>

			<div class="tti-year-slider-inputs">
				<div class="tti-year-track-bg"></div>
				<div class="tti-year-track" style="left: 0%; right: 0%;"></div>
				<input
					type="range"
					class="tti-year-min"
					min="<?php echo esc_attr( $min_year ); ?>"
					max="<?php echo esc_attr( $max_year ); ?>"
					value="<?php echo esc_attr( $min_year ); ?>"
					aria-label="<?php esc_attr_e( 'Minimum year', 'tti-resources' ); ?>"
				>
				<input
					type="range"
					class="tti-year-max"
					min="<?php echo esc_attr( $min_year ); ?>"
					max="<?php echo esc_attr( $max_year ); ?>"
					value="<?php echo esc_attr( $max_year ); ?>"
					aria-label="<?php esc_attr_e( 'Maximum year', 'tti-resources' ); ?>"
				>
			</div>

			<button type="button" class="tti-year-define"><?php esc_html_e( 'Select year(s)', 'tti-resources' ); ?></button>
			<button type="button" class="tti-year-reset" style="display:none;"><?php esc_html_e( 'Reset dates', 'tti-resources' ); ?></button>
			<label class="tti-undated-toggle" style="display:none;">
				<input type="checkbox" class="tti-undated-checkbox" checked>
				<?php esc_html_e( 'Show resources without a date', 'tti-resources' ); ?>
			</label>
		</div>
	<?php endif; // ! empty( $year_keys ) ?>
	<?php endif; ?>

	<?php
	// ── Topic filters ──────────────────────────────────────────────
	if ( $show_topics ) :
		$topics_list = get_terms( array(
			'taxonomy' => 'focus-area',
			'orderby'  => 'name',
			'order'    => 'ASC',
		) );

		if ( is_wp_error( $topics_list ) || empty( $topics_list ) ) {
			$topics_list = array();
		}

		// Include "sponsored-project" tag if it exists.
		$cts_sponsored = get_term_by( 'slug', 'sponsored-project', 'post_tag' );
		$topics        = $cts_sponsored ? array_merge( array( $cts_sponsored ), $topics_list ) : $topics_list;

		if ( ! empty( $topics ) && ! is_wp_error( $topics ) ) :
			// Prime term meta cache.
			update_termmeta_cache( wp_list_pluck( $topics, 'term_id' ) );
			?>
			<div class="tti-topics-section">
				<div class="tti-topics-header">
					<h2><?php echo esc_html( $topic_heading ); ?></h2>
					<?php if ( $show_select_all ) : ?>
						<button type="button" class="tti-select-all"><?php esc_html_e( 'Select All', 'tti-resources' ); ?></button>
						<button type="button" class="tti-deselect-all" style="display:none;"><?php esc_html_e( 'Deselect All', 'tti-resources' ); ?></button>
					<?php endif; ?>
				</div>
				<div class="tti-topic-filters" role="group" aria-label="<?php esc_attr_e( 'Topic filters', 'tti-resources' ); ?>">
					<?php foreach ( $topics as $topic ) : ?>
						<button type="button" class="<?php echo esc_attr( $topic->slug ); ?> tti-topic-btn" aria-pressed="false">
							<?php
							$icon_id = get_term_meta( $topic->term_id, '_tti_topic_icon', true );
							if ( $icon_id ) {
								echo wp_get_attachment_image( $icon_id, array( 20, 20 ), false, array(
									'class'   => 'topic-icon',
									'loading' => 'lazy',
								) );
							}
							?>
							<?php echo esc_html( $topic->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
