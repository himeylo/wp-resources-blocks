<?php
/**
 * Template Functions
 *
 * Shared utility functions used by blocks and plugin infrastructure.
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
 * Get the year range for published resources.
 *
 * Returns an array with 'min' and 'max' keys when 2+ unique years exist,
 * or false when there is no valid range. Result is cached per request
 * via a static variable so multiple callers share one query.
 *
 * @since 2.3.0
 * @return array|false Array with 'min' and 'max' year, or false.
 */
if ( ! function_exists( 'tti_resources_get_year_range' ) ) :
function tti_resources_get_year_range() {
	static $result = null;
	if ( null !== $result ) {
		return $result;
	}

	$resources = get_posts( array(
		'post_type'      => 'resource',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );

	if ( empty( $resources ) ) {
		$result = false;
		return $result;
	}

	$years = array();
	foreach ( $resources as $resource_id ) {
		$date = function_exists( 'get_field' )
			? get_field( 'resource_date', $resource_id )
			: get_post_meta( $resource_id, 'resource_date', true );

		if ( $date && preg_match( '/\b(19|20)\d{2}\b/', $date, $matches ) ) {
			$years[ $matches[0] ] = true;
		}
	}

	$year_keys = array_keys( $years );
	if ( count( $year_keys ) < 2 ) {
		$result = false;
		return $result;
	}

	$result = array(
		'min' => min( $year_keys ),
		'max' => max( $year_keys ),
	);
	return $result;
}
endif;

/**
 * Check if year filter should be displayed.
 *
 * @since 2.0.0
 * @return bool
 */
if ( ! function_exists( 'tti_resources_has_year_range' ) ) :
function tti_resources_has_year_range() {
	return (bool) tti_resources_get_year_range();
}
endif;

/**
 * Render a single resource item for blocks.
 *
 * Self-contained block-scoped rendering function.
 *
 * @since 2.1.0
 * @param string|null $format_slug Optional format slug for website link display.
 */
if ( ! function_exists( 'tti_resources_render_block_item' ) ) :
function tti_resources_render_block_item( $format_slug = null ) {
	global $post;

	$link      = function_exists( 'get_field' ) ? get_field( 'link' ) : get_post_meta( get_the_ID(), 'link', true );
	$date      = function_exists( 'get_field' ) ? get_field( 'resource_date' ) : get_post_meta( get_the_ID(), 'resource_date', true );
	$date_attr = $date ? ' data-year="' . esc_attr( $date ) . '"' : '';
	?>
	<div class="item"<?php echo $date_attr; ?>>
		<?php
		$topics    = function_exists( 'get_field' ) ? get_field( 'focus' ) : null;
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
					<span class="<?php echo esc_attr( $topic->slug ); ?>" data-slug="<?php echo esc_attr( $topic->slug ); ?>">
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

		<a href="<?php echo esc_url( $link ); ?>"<?php if ( 'websites' === $format_slug ) echo ' target="_blank" rel="noopener noreferrer"'; ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full' ); ?>
				<p class="with-thumbnail"><?php echo esc_html( get_the_title() ); ?></p>
			<?php else : ?>
				<p><?php echo esc_html( get_the_title() ); ?></p>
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
