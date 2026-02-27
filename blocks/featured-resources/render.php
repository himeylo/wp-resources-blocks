<?php
/**
 * Featured Resources Block — Server-side render.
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

$columns      = isset( $attributes['columns'] ) ? absint( $attributes['columns'] ) : 3;
$gap          = isset( $attributes['gap'] ) ? esc_attr( $attributes['gap'] ) : '25px';
$tag_slug     = isset( $attributes['tagSlug'] ) ? sanitize_title( $attributes['tagSlug'] ) : 'featured';
$max          = isset( $attributes['maxItems'] ) ? intval( $attributes['maxItems'] ) : -1;
$heading      = isset( $attributes['heading'] ) ? $attributes['heading'] : __( 'Featured Resources', 'tti-resources' );
$show_heading = isset( $attributes['showHeading'] ) ? (bool) $attributes['showHeading'] : true;

// Item-level styling.
$item_bg           = ! empty( $attributes['itemBackground'] ) ? esc_attr( $attributes['itemBackground'] ) : '';
$item_border_color = ! empty( $attributes['itemBorderColor'] ) ? esc_attr( $attributes['itemBorderColor'] ) : '';
$item_border_width = isset( $attributes['itemBorderWidth'] ) ? esc_attr( $attributes['itemBorderWidth'] ) : '0px';
$item_border_radius = isset( $attributes['itemBorderRadius'] ) ? esc_attr( $attributes['itemBorderRadius'] ) : '4px';
$item_padding      = isset( $attributes['itemPadding'] ) ? esc_attr( $attributes['itemPadding'] ) : '0px';

$args = array(
	'post_type'      => 'resource',
	'tax_query'      => array(
		array(
			'taxonomy' => 'post_tag',
			'field'    => 'slug',
			'terms'    => $tag_slug,
		),
	),
	'posts_per_page' => $max,
	'orderby'        => 'title',
	'order'          => 'ASC',
);

$query = new WP_Query( $args );

$wrapper_attributes = get_block_wrapper_attributes();
?>
<div <?php echo $wrapper_attributes; ?>>
	<?php if ( $show_heading && $heading ) : ?>
		<h2 class="tti-featured-heading"><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>
	<?php if ( $query->have_posts() ) : ?>
		<?php
		$grid_style = '--tti-featured-columns: ' . $columns . '; --tti-featured-gap: ' . $gap . ';';
		if ( $item_bg ) $grid_style .= ' --tti-fi-bg: ' . $item_bg . ';';
		if ( $item_border_color ) $grid_style .= ' --tti-fi-border-color: ' . $item_border_color . ';';
		if ( $item_border_width && '0px' !== $item_border_width ) $grid_style .= ' --tti-fi-border-width: ' . $item_border_width . ';';
		$grid_style .= ' --tti-fi-border-radius: ' . $item_border_radius . ';';
		$grid_style .= ' --tti-fi-padding: ' . $item_padding . ';';
		?>
		<section
			class="tti-featured-grid"
			style="<?php echo esc_attr( $grid_style ); ?>"
			aria-label="<?php esc_attr_e( 'Featured Resources', 'tti-resources' ); ?>"
		>
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$link = function_exists( 'get_field' )
					? get_field( 'link' )
					: get_post_meta( get_the_ID(), 'link', true );
				?>
				<a class="tti-featured-item" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'full' ); ?>
						<span class="tti-featured-excerpt"><?php echo wp_kses_post( get_the_excerpt() ); ?></span>
						<p class="tti-featured-title"><?php echo esc_html( get_the_title() ); ?></p>
					<?php else : ?>
						<p class="tti-featured-title"><?php echo esc_html( get_the_title() ); ?></p>
					<?php endif; ?>
					<svg class="external-link-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
					<span class="sr-only"><?php esc_html_e( '(opens in new tab)', 'tti-resources' ); ?></span>
				</a>
			<?php endwhile; ?>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php else : ?>
		<?php
		$tag_term = get_term_by( 'slug', $tag_slug, 'post_tag' );
		$tag_name = $tag_term ? $tag_term->name : str_replace( '-', ' ', $tag_slug );
		?>
		<p class="tti-featured-empty">
			<?php
			printf(
				/* translators: %s: tag name used to identify featured resources */
				esc_html__( 'No %s resources found.', 'tti-resources' ),
				esc_html( $tag_name )
			);
			?>
		</p>
	<?php endif; ?>
</div>
