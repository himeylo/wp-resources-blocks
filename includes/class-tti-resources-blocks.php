<?php
/**
 * Block Registration
 *
 * Registers all Gutenberg blocks and the block category
 * for the TTI Resources plugin.
 *
 * @link       https://github.com/ttitamu/tti-resources-plugin
 * @since      2.1.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TTI_Resources_Blocks {

	/**
	 * Plugin directory path.
	 *
	 * @var string
	 */
	private $plugin_dir;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->plugin_dir = plugin_dir_path( dirname( __FILE__ ) );
	}

	/**
	 * Register all blocks.
	 *
	 * Each block's metadata is read from its block.json inside build/.
	 *
	 * @since 2.1.0
	 */
	public function register_blocks() {
		// Register the shared view script FIRST — block.json references it
		// by handle, and WordPress resolves handles during register_block_type().
		$view_asset_file = $this->plugin_dir . 'build/shared/view.asset.php';
		$view_asset      = file_exists( $view_asset_file )
			? require $view_asset_file
			: array(
				'dependencies' => array(),
				'version'      => TTI_RESOURCES_VERSION,
			);

		wp_register_script(
			'tti-resources-shared-view',
			plugins_url( 'build/shared/view.js', dirname( __FILE__ ) ),
			$view_asset['dependencies'],
			$view_asset['version'],
			true
		);

		// Now register each block (their block.json can safely reference the handle above).
		$blocks = array(
			'resource-list',
			'featured-resources',
			'resource-filters',
		);

		foreach ( $blocks as $block ) {
			$block_dir = $this->plugin_dir . 'build/' . $block;

			if ( file_exists( $block_dir . '/block.json' ) ) {
				register_block_type( $block_dir );
			}
		}
	}

	/**
	 * Register block category.
	 *
	 * Adds a "TTI Resources" category to the block inserter.
	 *
	 * @since 2.1.0
	 * @param array $categories Existing block categories.
	 * @return array Modified categories.
	 */
	public function register_block_category( $categories ) {
		return array_merge(
			array(
				array(
					'slug'  => 'tti-resources',
					'title' => __( 'TTI Resources', 'tti-resources' ),
					'icon'  => 'category',
				),
			),
			$categories
		);
	}
}
