<?php
/**
 * Resources Archive Template (Non-Kadence Fallback)
 *
 * This template is only used for themes that are NOT Kadence.
 * When Kadence is active, the plugin hooks into kadence_archive instead.
 *
 * @link       https://github.com/ttitamu/tti-resources-plugin
 * @since      1.0.0
 * @since      2.0.0 Simplified to non-Kadence fallback only
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/templates
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Add body class for resources archive
add_filter( 'body_class', function( $classes ) {
	$classes[] = 'resources';
	$classes[] = 'archive';
	return $classes;
} );

// Strip "Archives:" prefix from archive title
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

// Get container class
$container_class = tti_resources_container_class();

// Get display options
$show_featured = tti_resources_get_option( 'show_featured', true );
$show_sidebar  = tti_resources_get_option( 'show_sidebar', true );

get_header();
?>

<div class="tti-resources-archive <?php echo esc_attr( $container_class ); ?>">

	<header class="entry-header">
		<?php the_archive_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header>

	<?php if ( $show_featured ) : ?>
		<?php tti_resources_render_featured_resources(); ?>
	<?php endif; ?>

	<div class="tti-resources-content-wrap">

		<?php if ( $show_sidebar ) : ?>
			<nav class="tti-resources-sidebar sidebar" aria-label="<?php esc_attr_e( 'Resource filters', 'tti-resources' ); ?>">
				<?php tti_resources_render_sidebar(); ?>
			</nav>
		<?php endif; ?>

		<main class="tti-resources-main">
			<?php tti_resources_render_resource_loop(); ?>
		</main>

	</div>

</div>

<?php
get_footer();
