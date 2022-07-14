<?php
/**
 * The file that registers a shortcode
 *
 * A class definition that includes functions and filters which register a shortcode
 * Defines the [resources] shortcode
 *
 * @link       https://github.com/ttitamu/tti-resources/blob/main/includes/class-tti-resources-shortcode.php
 * @since      1.2.0
 * @package    tti-resources
 * @subpackage tti-resources/inc
 */

namespace TTI_Resources;

/**
 * The Shortcode Initialization 
 *
 * @since 1.2.0
 * @return void
 */
class RenderResourcesPicker
{

	/**
	 * Template file folder path
	 *
	 * @var output
	 */
	public $output;

	/**
	 * Initialize page templates
	 *
	 * @since 1.2.0
	 * @return void
	 */
	public function __construct($atts = null)
	{
		add_shortcode('resources', array($this, 'show_resources_list'));
	}

	/**
	 * Display the list of formatted resources from the resource CPT with taxonomy filter options
	 *
	 * @since 1.2.0
	 * @param string $template Template.
	 * @return string
	 */
	public function show_resources_list()
	{

		// Get global post.
		global $post;

		ob_start();
		
		echo '<div class="content-sidebar-wrap">';
		$this->tti_do_resources_filters();
		$this->tti_do_resources();
		echo '</div>';

		$this->output = ob_get_contents();
		ob_clean();

		return $this->output;
	}

	/**
	 * Displays Resource filters (terms) sidebar
	 *
	 * @since 1.2.0
	 * @return string
	 */
	private function tti_do_resources_filters()
	{

		$topics = $this->tti_get_resource_topics();

		if ( ! empty( $topics ) && ! is_wp_error( $topics ) ) {
			echo '<div class="topics">'
			echo '<div class="topics-header"><span class="filterby">Filter by </span><h2>Topics&nbsp; <span class="select-all">Select All</span><span class="deselect-all">Deselect All</span></h2></div>';
			echo '<ul>';

			foreach ($topics as $topic) :
				$this_slug = $topic->slug;
				echo '<li class="' . $this_slug . '">' . $topic->name . '</li>';
			endforeach;

			echo '</ul></div><!-- end .topicsmenu -->';
		}
	}

	/**
	 * Returns an array of Resource taxonomy objects (Filter groups)
	 *
	 * @since 1.2.0
	 * @return string
	 */
	// private function tti_get_resource_taxonomies()
	// {
	// 	$resource_filter_groups = get_object_taxonomies('resource', 'objects');
	// 	return $resource_filter_groups;
	// }

	/**
	 * Returns an array of Resource 'topic' terms (Filter options)
	 *
	 * @since 1.2.0
	 * @return string
	 */
	private function tti_get_resource_topics()
	{
		$query = $this-> tti_get_resources();
		$resource_filter_topics = get_terms( 
			array( 
				'post_type' => 'resource',
				'taxonomy' => 'topic',
				'orderby'=>'name', 
				'order'=>'ASC', 
				'hide_empty' => true 
				) 
			);
		return $resource_filter_topics;
	}

	/**
	 * Displays Resources entries grouped by format (term)
	 *
	 * @since 1.2.0
	 * @return string
	 */
	private function tti_do_resources()
	{

		$query = $this->tti_get_resources();
		$formats = tti_get_resource_formats();

		if ( ! empty( $formats ) && ! is_wp_error( $formats ) ) {
			foreach( $formats as $format ) {
				$this_slug = $format->slug;
				echo '<h3 class="' . $this_slug . '" id="' . $this_slug . '">' . $format->name . '</h3>';
				echo '<div class="format-group ' . $this_slug . '">';

				if 


		while ($query->have_posts()) : $query->the_post();
			global $post;
			$resource_link = get_the_permalink();
			$groups = "";
			$getgroups =  get_the_terms(get_the_ID(), 'category');

			if ($getgroups) :

				foreach ($getgroups as $group) :
					$resource_color = get_field('resource_color', 'term_' . $group->term_id);
					$resource_color = $this->tti_get_resource_color($resource_color);
					$groups .= sprintf("group-%d %s %s", $group->term_id, $group->slug, 'resource-' . $resource_color) . ' ';
				endforeach;

			endif;

			$groups = trim($groups, ' '); // remove trailing space

			echo '<a href="' . $resource_link . '" class="resource ' . $groups . '">' . get_the_title() . '</a>';
		endwhile;

		echo '</div>';
		wp_reset_postdata();
	}

	/**
	 * return corresponding resource color
	 *
	 * @since 1.2.0
	 * @param string $resource_color
	 * @return string
	 */
	private function tti_get_resource_color($resource_color)
	{
		switch ($resource_color) {
			case '#e1af21':
				return 'yellow';
				break;
			case '#003c71':
				return 'blue';
				break;
			case '#5b6236':
				return 'green';
				break;
			case '#4c8992':
				return 'teal';
				break;
			case '#939598':
				return 'grey';
				break;
			case '#500000':
				return 'maroon';
				break;
			default:
				return 'maroon';
		}
	}

	/**
	 * Get resource_format terms associated with Resource posts
	 *
	 * @since 1.2.0
	 * @return string
	 */
	private function tti_get_resource_formats()
	{

		$query = $this->tti_get_resources();
		$resource_formats = [];

		while ($query->have_posts()) : $query->the_post();
			$formats = get_terms('resource_format', array('hide_empty' => true));

			if ($formats) :

				foreach ($formats as $format) :
					if (!in_array($format, $resource_formats)) :
						array_push($resource_formats, $format);
					endif;
				endforeach;

			endif;

		endwhile;
		wp_reset_postdata();

		return $resource_formats;
	}

	/**
	 * Query posts for Resource post type
	 *
	 * @since 1.2.0
	 * @return string
	 */
	private function tti_get_resources()
	{

		// $tax_query = array(
		// 	array(
		// 		'taxonomy' => 'type',
		// 		'field' => 'slug',
		// 		'terms' => $atts['type'],
		// 		'operator' => 'IN'
		// 	)
		// );

		$args = array(
			'post_type' => 'resource',
			'posts_per_page' => -1,
			'orderby' => 'menu_order title',
			'order' => 'ASC',
			'tax_query' => array(
				array(
					'taxonomy'  => $taxonomy,
					'field'     => 'slug',
					'terms'     => $terms
					) 
				)
			);

		$query = new \WP_Query($args);

		return $query;
	}
}