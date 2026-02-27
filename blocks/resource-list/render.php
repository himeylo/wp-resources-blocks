<?php
/**
 * Resource List Block — Server-side render.
 *
 * Outputs format-grouped resource cards with accordion headers.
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

$columns        = isset( $attributes['columns'] ) ? absint( $attributes['columns'] ) : 0;
$item_min_width = isset( $attributes['itemMinWidth'] ) ? esc_attr( $attributes['itemMinWidth'] ) : '200px';
$item_gap       = isset( $attributes['itemGap'] ) ? esc_attr( $attributes['itemGap'] ) : '20px';
$group_by_format = isset( $attributes['groupByFormat'] ) ? (bool) $attributes['groupByFormat'] : true;
$show_other      = isset( $attributes['showOtherGroup'] ) ? (bool) $attributes['showOtherGroup'] : true;
$show_toggle     = isset( $attributes['showToggleAll'] ) ? (bool) $attributes['showToggleAll'] : true;
$show_reset      = isset( $attributes['showResetFilters'] ) ? (bool) $attributes['showResetFilters'] : true;
$start_collapsed = isset( $attributes['startCollapsed'] ) ? (bool) $attributes['startCollapsed'] : false;

// Item-level styling attributes.
$item_bg           = ! empty( $attributes['itemBackground'] ) ? esc_attr( $attributes['itemBackground'] ) : '';
$item_color        = ! empty( $attributes['itemTextColor'] ) ? esc_attr( $attributes['itemTextColor'] ) : '';
$item_border_color = ! empty( $attributes['itemBorderColor'] ) ? esc_attr( $attributes['itemBorderColor'] ) : '';
$item_border_width = isset( $attributes['itemBorderWidth'] ) ? esc_attr( $attributes['itemBorderWidth'] ) : '0px';
$item_border_radius = isset( $attributes['itemBorderRadius'] ) ? esc_attr( $attributes['itemBorderRadius'] ) : '4px';
$item_padding      = isset( $attributes['itemPadding'] ) ? esc_attr( $attributes['itemPadding'] ) : '16px';
$item_font_size    = ! empty( $attributes['itemFontSize'] ) ? esc_attr( $attributes['itemFontSize'] ) : '';
$header_bg         = ! empty( $attributes['headerBackground'] ) ? esc_attr( $attributes['headerBackground'] ) : '';
$header_color      = ! empty( $attributes['headerTextColor'] ) ? esc_attr( $attributes['headerTextColor'] ) : '';
$header_font_size  = ! empty( $attributes['headerFontSize'] ) ? esc_attr( $attributes['headerFontSize'] ) : '';

// Build CSS custom properties.
$style = '--tti-list-columns: ' . ( $columns > 0 ? $columns : 'auto-fill' ) . ';'
	. ' --tti-list-item-min: ' . $item_min_width . ';'
	. ' --tti-list-gap: ' . $item_gap . ';';

if ( $item_bg ) $style .= ' --tti-item-bg: ' . $item_bg . ';';
if ( $item_color ) $style .= ' --tti-item-color: ' . $item_color . ';';
if ( $item_border_color ) $style .= ' --tti-item-border-color: ' . $item_border_color . ';';
if ( $item_border_width && '0px' !== $item_border_width ) $style .= ' --tti-item-border-width: ' . $item_border_width . ';';
$style .= ' --tti-item-border-radius: ' . $item_border_radius . ';';
$style .= ' --tti-item-padding: ' . $item_padding . ';';
if ( $item_font_size ) $style .= ' --tti-item-font-size: ' . $item_font_size . ';';
if ( $header_bg ) $style .= ' --tti-header-bg: ' . $header_bg . ';';
if ( $header_color ) $style .= ' --tti-header-color: ' . $header_color . ';';
if ( $header_font_size ) $style .= ' --tti-header-font-size: ' . $header_font_size . ';';

$wrapper_attributes = get_block_wrapper_attributes( array(
	'data-tti-resource-list' => '',
	'data-start-collapsed'   => $start_collapsed ? 'true' : 'false',
	'data-show-toggle-all'   => $show_toggle ? 'true' : 'false',
	'data-show-reset-filters' => $show_reset ? 'true' : 'false',
	'style'                  => $style,
) );

$display_headers = false;

if ( $group_by_format ) :
	// Query format terms.
	$formats = get_terms( array(
		'taxonomy' => 'resource_format',
		'orderby'  => 'name',
		'order'    => 'ASC',
	) );

	$has_formats  = ! empty( $formats ) && ! is_wp_error( $formats );
	$format_count = $has_formats ? count( $formats ) : 0;

	// Get all resource IDs that have a format assigned.
	$resources_with_format = get_posts( array(
		'post_type'      => 'resource',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'tax_query'      => array(
			array(
				'taxonomy' => 'resource_format',
				'operator' => 'EXISTS',
			),
		),
	) );

	// Query for unassigned resources.
	$unassigned_args = array(
		'post_type'      => 'resource',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);
	if ( ! empty( $resources_with_format ) ) {
		$unassigned_args['post__not_in'] = $resources_with_format;
	}
	$unassigned_query = new WP_Query( $unassigned_args );
	$has_unassigned   = $unassigned_query->have_posts();

	// Determine if we should show headers.
	$display_headers = ( $format_count > 1 ) || ( $format_count === 1 && $has_unassigned );
else :
	// Flat mode: query all resources.
	$flat_query = new WP_Query( array(
		'post_type'      => 'resource',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	) );
endif;
?>
<div <?php echo $wrapper_attributes; ?>>
	<?php if ( $show_toggle || $show_reset ) : ?>
		<div class="tti-resource-list-controls">
			<?php if ( $show_toggle ) : ?>
				<button type="button" class="tti-toggle-all-btn" aria-pressed="false">
					<span class="tti-toggle-label"><?php esc_html_e( 'Collapse all', 'tti-resources' ); ?></span>
					<span class="tti-toggle-icon" aria-hidden="true"></span>
				</button>
			<?php endif; ?>
			<?php if ( $show_reset ) : ?>
				<button type="button" class="tti-clear-state"><?php esc_html_e( 'Reset filters', 'tti-resources' ); ?></button>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $group_by_format ) : ?>
		<?php if ( $has_formats ) : ?>
			<?php foreach ( $formats as $format ) :
				$format_slug = $format->slug;
				$args = array(
					'post_type'      => 'resource',
					'tax_query'      => array(
						array(
							'taxonomy' => 'resource_format',
							'field'    => 'slug',
							'terms'    => $format_slug,
						),
					),
					'posts_per_page' => -1,
					'orderby'        => 'title',
					'order'          => 'ASC',
				);
				$query = new WP_Query( $args );

				if ( $query->have_posts() ) :
					if ( $display_headers ) : ?>
						<h3 class="<?php echo esc_attr( $format_slug ); ?> format-group-header" data-label="<?php echo esc_attr( $format->name ); ?>">
							<button type="button" aria-expanded="<?php echo $start_collapsed ? 'false' : 'true'; ?>" aria-controls="group-<?php echo esc_attr( $format_slug ); ?>">
								<?php echo esc_html( $format->name ); ?>
							</button>
						</h3>
					<?php endif; ?>
					<div class="format-group <?php echo esc_attr( $format_slug ); ?>" id="group-<?php echo esc_attr( $format_slug ); ?>" role="region" aria-label="<?php echo esc_attr( $format->name ); ?>">
						<?php
						while ( $query->have_posts() ) :
							$query->the_post();
							tti_resources_render_block_item( $format_slug );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php if ( $has_unassigned && $show_other ) : ?>
			<?php if ( $display_headers ) : ?>
				<h3 class="other format-group-header" data-label="<?php esc_attr_e( 'Other', 'tti-resources' ); ?>">
					<button type="button" aria-expanded="<?php echo $start_collapsed ? 'false' : 'true'; ?>" aria-controls="group-other">
						<?php esc_html_e( 'Other', 'tti-resources' ); ?>
					</button>
				</h3>
			<?php endif; ?>
			<div class="format-group other" id="group-other" role="region" aria-label="<?php esc_attr_e( 'Other', 'tti-resources' ); ?>">
				<?php
				while ( $unassigned_query->have_posts() ) :
					$unassigned_query->the_post();
					tti_resources_render_block_item();
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<?php if ( $flat_query->have_posts() ) : ?>
			<div class="format-group all" role="region" aria-label="<?php esc_attr_e( 'All resources', 'tti-resources' ); ?>">
				<?php
				while ( $flat_query->have_posts() ) :
					$flat_query->the_post();
					tti_resources_render_block_item();
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
