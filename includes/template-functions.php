<?php
/**
 * Template Functions
 *
 * Shared template rendering functions for the resources archive.
 * These functions are used by both the Kadence hook-based approach
 * and the fallback template for non-Kadence themes.
 *
 * @link       https://github.com/ttitamu/tti-resources-plugin
 * @since      2.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if Kadence theme (or child theme) is active
 *
 * @since 2.0.0
 * @return bool
 */
if ( ! function_exists( 'tti_resources_is_kadence_theme' ) ) :
function tti_resources_is_kadence_theme() {
	$theme = wp_get_theme();
	return ( 'kadence' === $theme->get_template() );
}
endif;

/**
 * Get container class based on active theme
 *
 * @since 2.0.0
 * @return string
 */
if ( ! function_exists( 'tti_resources_container_class' ) ) :
function tti_resources_container_class() {
	return tti_resources_is_kadence_theme()
		? 'site-container'
		: 'tti-resources-container';
}
endif;

/**
 * Get plugin display option
 *
 * @since 2.0.0
 * @param string $key     Option key
 * @param mixed  $default Default value
 * @return mixed
 */
if ( ! function_exists( 'tti_resources_get_option' ) ) :
function tti_resources_get_option( $key, $default = true ) {
	$options = get_option( 'tti_resources_settings', array() );
	return isset( $options[ $key ] ) ? $options[ $key ] : $default;
}
endif;

/**
 * Check if year filter should be displayed
 *
 * Returns true only if there are multiple unique publication years.
 *
 * @since 2.0.0
 * @return bool
 */
if ( ! function_exists( 'tti_resources_has_year_range' ) ) :
function tti_resources_has_year_range() {
	$resources = get_posts( array(
		'post_type'      => 'resource',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );

	if ( empty( $resources ) ) {
		return false;
	}

	$years = array();
	foreach ( $resources as $resource_id ) {
		$date = function_exists( 'get_field' )
			? get_field( 'resource_date', $resource_id )
			: get_post_meta( $resource_id, 'resource_date', true );

		if ( $date ) {
			// Extract year (handle various date formats)
			if ( preg_match( '/\b(19|20)\d{2}\b/', $date, $matches ) ) {
				$years[ $matches[0] ] = true;
			}
		}
	}

	// Only show filter if there are 2+ unique years
	return count( $years ) > 1;
}
endif;

/**
 * Render featured resources section
 *
 * @since 2.0.0
 */
if ( ! function_exists( 'tti_resources_render_featured_resources' ) ) :
function tti_resources_render_featured_resources() {
	$args = array(
		'post_type'      => 'resource',
		'tax_query'      => array(
			array(
				'taxonomy' => 'post_tag',
				'field'    => 'slug',
				'terms'    => 'featured',
			),
		),
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);
	$query = new WP_Query( $args );

	if ( $query->have_posts() ) :
		?>
		<section class="tti-resources-featured featured-box" aria-label="<?php esc_attr_e( 'Featured Resources', 'tti-resources' ); ?>">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$link = function_exists( 'get_field' ) ? get_field( 'link' ) : get_post_meta( get_the_ID(), 'link', true );
				?>
				<a class="featured-item" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer">
					<?php
					if ( has_post_thumbnail() ) :
						the_post_thumbnail( 'full' );
						the_excerpt();
						?>
						<p class="with-thumbnail"><?php the_title(); ?></p>
					<?php else : ?>
						<p><?php the_title(); ?></p>
					<?php endif; ?>
					<svg class="external-link-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
					<span class="sr-only"><?php esc_html_e( '(opens in new tab)', 'tti-resources' ); ?></span>
				</a>
				<?php
			endwhile;
			?>
		</section>
		<?php
		wp_reset_postdata();
	endif;
}
endif;

/**
 * Render sidebar with filters
 *
 * @since 2.0.0
 */
if ( ! function_exists( 'tti_resources_render_sidebar' ) ) :
function tti_resources_render_sidebar() {
	$show_year_filter = tti_resources_get_option( 'show_year_filter', true );
	$has_year_range   = $show_year_filter && tti_resources_has_year_range();
	?>
	<?php if ( $has_year_range ) : ?>
		<div class="dates">
			<div class="topics-header">
				<h2 style="border-bottom: none;"><?php esc_html_e( 'Publication Years', 'tti-resources' ); ?></h2>
			</div>
			<input type="text" id="year" readonly style="font-weight: bold;" aria-label="<?php esc_attr_e( 'Publication year range', 'tti-resources' ); ?>">
			<div id="slider-range"></div>
		</div>
	<?php endif; ?>

	<?php
	$topics_list = get_terms( 'focus-area', array(
		'orderby' => 'name',
		'order'   => 'ASC',
	) );

	// Ensure $topics_list is an array before merging
	if ( is_wp_error( $topics_list ) || empty( $topics_list ) ) {
		$topics_list = array();
	}

	// Include "sponsored-project" tag at top of topics list for sites that use it (e.g. CTS).
	// Harmless on sites without this tag — get_term_by() returns false and the merge is skipped.
	$cts_sponsored = get_term_by( 'slug', 'sponsored-project', 'post_tag' );
	$topics        = $cts_sponsored ? array_merge( array( $cts_sponsored ), $topics_list ) : $topics_list;

	if ( ! empty( $topics ) && ! is_wp_error( $topics ) ) :
		?>
		<div class="topics">
			<div class="topics-header">
				<span class="filterby"><?php esc_html_e( 'Filter by', 'tti-resources' ); ?></span>
				<h2>
					<?php esc_html_e( 'Topics', 'tti-resources' ); ?>
					<button type="button" class="select-all"><?php esc_html_e( 'Select All', 'tti-resources' ); ?></button>
					<button type="button" class="deselect-all"><?php esc_html_e( 'Deselect All', 'tti-resources' ); ?></button>
				</h2>
			</div>
			<div class="topic-filters" role="group" aria-label="<?php esc_attr_e( 'Topic filters', 'tti-resources' ); ?>">
				<?php
				// Prime term meta cache for all topics in one query
				update_termmeta_cache( wp_list_pluck( $topics, 'term_id' ) );
				?>
				<?php foreach ( $topics as $topic ) : ?>
					<button type="button" class="<?php echo esc_attr( $topic->slug ); ?>" aria-pressed="false">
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
		<?php
	endif;
}
endif;

/**
 * Render a single resource item
 *
 * @since 2.0.0
 * @param string|null $format_slug Optional format slug for website link display
 */
if ( ! function_exists( 'tti_resources_render_item' ) ) :
function tti_resources_render_item( $format_slug = null ) {
	global $post;

	// ACF fields - with fallback if ACF not active
	$link      = function_exists( 'get_field' ) ? get_field( 'link' ) : get_post_meta( get_the_ID(), 'link', true );
	$date      = function_exists( 'get_field' ) ? get_field( 'resource_date' ) : get_post_meta( get_the_ID(), 'resource_date', true );
	$date_attr = $date ? ' data-year="' . esc_attr( $date ) . '"' : '';
	?>
	<div class="item"<?php echo $date_attr; ?>>
		<?php
		$topics    = get_field( 'focus' );
		// Merge post_tag terms (e.g. "sponsored-project") with focus-area topics for icon display.
		// Supports sites using tags with uploaded icons alongside focus-area terms.
		$sponsored = get_the_terms( $post->ID, 'post_tag' );
		if ( $sponsored && ! is_wp_error( $sponsored ) && $topics ) {
			$topics = array_merge( $sponsored, $topics );
		} elseif ( $sponsored && ! is_wp_error( $sponsored ) ) {
			$topics = $sponsored;
		}
		?>
		<div class="topics" aria-hidden="true">
			<?php if ( $topics && ! is_wp_error( $topics ) ) : ?>
				<?php foreach ( $topics as $topic ) : ?>
					<span class="<?php echo esc_attr( $topic->slug ); ?>">
						<?php
						$icon_id = get_term_meta( $topic->term_id, '_tti_topic_icon', true );
						if ( $icon_id ) {
							echo wp_get_attachment_image( $icon_id, array( 16, 16 ), false, array(
								'class'   => 'topic-icon',
								'loading' => 'lazy',
							) );
						}
						?>
					</span>
				<?php endforeach; ?>
			<?php else : ?>
				<span class="untagged"></span>
			<?php endif; ?>
		</div>

		<a href="<?php echo esc_url( $link ); ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full' ); ?>
				<p class="with-thumbnail"><?php the_title(); ?></p>
			<?php else : ?>
				<p><?php the_title(); ?></p>
			<?php endif; ?>

			<?php if ( 'websites' === $format_slug ) : ?>
				<?php
				$domain         = wp_parse_url( $link, PHP_URL_HOST );
				$shorter_domain = $domain ? preg_replace( '/^www\./', '', $domain ) : '';
				?>
				<p class="link-text">
					<span><?php echo esc_html( $shorter_domain ); ?></span>
					<svg class="external-link-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
					<span class="sr-only"><?php esc_html_e( '(opens in new tab)', 'tti-resources' ); ?></span>
				</p>
			<?php endif; ?>
		</a>

		<?php if ( $date ) : ?>
			<span class="date"><?php echo esc_html( $date ); ?></span>
		<?php endif; ?>
	</div>
	<?php
}
endif;

/**
 * Render resource archive loop grouped by format
 *
 * @since 2.0.0
 */
if ( ! function_exists( 'tti_resources_render_resource_loop' ) ) :
function tti_resources_render_resource_loop() {
	$formats = get_terms( 'resource_format', array(
		'orderby' => 'name',
		'order'   => 'ASC',
	) );

	// Check if we have valid formats
	$has_formats = ! empty( $formats ) && ! is_wp_error( $formats );
	$format_count = $has_formats ? count( $formats ) : 0;

	// Get all resource IDs that have a format assigned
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

	// Query for unassigned resources (exclude those with formats)
	$unassigned_args = array(
		'post_type'      => 'resource',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);

	// Only add exclusion if there are resources with formats
	if ( ! empty( $resources_with_format ) ) {
		$unassigned_args['post__not_in'] = $resources_with_format;
	}

	$unassigned_query = new WP_Query( $unassigned_args );
	$has_unassigned   = $unassigned_query->have_posts();

	// Determine if we should show headers
	// Hide headers if: only one format group OR no formats but has unassigned
	$show_headers = ( $format_count > 1 ) || ( $format_count === 1 && $has_unassigned );

	// Render format groups
	if ( $has_formats ) :
		foreach ( $formats as $format ) :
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
				if ( $show_headers ) :
					?>
					<h3 class="<?php echo esc_attr( $format_slug ); ?> format-group-header" id="<?php echo esc_attr( $format_slug ); ?>">
						<?php echo esc_html( $format->name ); ?>
					</h3>
					<?php
				endif;
				?>
				<div class="format-group <?php echo esc_attr( $format_slug ); ?>" role="region" aria-label="<?php echo esc_attr( $format->name ); ?>">
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();
						tti_resources_render_item( $format_slug );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php
			endif;
		endforeach;
	endif;

	// Render unassigned resources (no header)
	if ( $has_unassigned ) :
		?>
		<div class="format-group unassigned">
			<?php
			while ( $unassigned_query->have_posts() ) :
				$unassigned_query->the_post();
				tti_resources_render_item();
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<?php
	endif;
}
endif;

/**
 * Render the complete archive content for Kadence hook
 *
 * Mimics Kadence's archive.php structure but substitutes the loop
 * with our custom featured/sidebar/resource content.
 *
 * @since 2.0.0
 */
if ( ! function_exists( 'tti_resources_render_archive_content' ) ) :
function tti_resources_render_archive_content() {
	// 1. Trigger hero header (handles "Above Content" title layout)
	do_action( 'kadence_hero_header' );

	$show_featured = tti_resources_get_option( 'show_featured', true );
	$show_sidebar  = tti_resources_get_option( 'show_sidebar', true );
	?>
	<div id="primary" class="content-area">
		<div class="content-container site-container">
			<main id="main" class="site-main">
				<?php
				// 2. Fire Kadence's before main content hook
				do_action( 'kadence_before_main_content' );

				// 3. Render archive title if "In Content" layout
				if ( function_exists( 'Kadence\kadence' ) && Kadence\kadence()->show_in_content_title() ) {
					get_template_part( 'template-parts/content/archive_header' );
				}
				?>

				<?php if ( $show_featured ) : ?>
					<?php tti_resources_render_featured_resources(); ?>
				<?php endif; ?>

				<div class="tti-resources-content-wrap">
					<?php if ( $show_sidebar ) : ?>
						<nav class="tti-resources-sidebar sidebar" aria-label="<?php esc_attr_e( 'Resource filters', 'tti-resources' ); ?>">
							<?php tti_resources_render_sidebar(); ?>
						</nav>
					<?php endif; ?>

					<div class="tti-resources-main">
						<?php tti_resources_render_resource_loop(); ?>
					</div>
				</div>

				<?php
				// 4. Fire Kadence's after main content hook
				do_action( 'kadence_after_main_content' );
				?>
			</main>
		</div>
	</div>
	<?php
}
endif;
