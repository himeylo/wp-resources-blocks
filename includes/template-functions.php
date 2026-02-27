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
