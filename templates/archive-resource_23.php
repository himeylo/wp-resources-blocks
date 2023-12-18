// <?php

// /**
//  * This file adds a Resources template.
//  *
//  * Template Name: Resources
//  *
//  * @link       https://github.com/ttitamu/tti-resources-plugin
//  * @since      1.0.0
//  * 
//  * @package    TTI_Resources
//  * @subpackage TTI_Resources/templates
//  */


// //* Enqueue scripts
// function tshsp_enqueue_resources_scripts()
// {
//   wp_enqueue_script('tshsp', get_stylesheet_directory_uri() . '/js/tshsp-resources.js', array('jquery'), CHILD_THEME_VERSION);
// }
// add_action('wp_enqueue_scripts', 'tshsp_enqueue_resources_scripts');

// //* Force sidebar-content layout setting
// add_filter('genesis_pre_get_option_site_layout', '__genesis_return_sidebar_content');

// //* Adds `resources` body class
// function tshsp_resources_body_class($classes)
// {

//   $classes[] = 'resources';
//   return $classes;
// }
// add_filter('body_class', 'tshsp_resources_body_class');


// //* Move breadscrumbs
// // remove_action( 'genesis_before_loop', 'genesis_do_breadcrumbs' );
// // add_action( 'genesis_after_header', 'genesis_do_breadcrumbs' );


// //* Do 'Resources' page title
// function tshsp_do_resources_header_area()
// {
//   echo '<header class="entry-header">';
//   echo '<a name="top" id="top"></a>';
//   echo '<h1 class="entry-title">Resources</h1>';
//   echo '</header>';
// }
// // remove_action( 'genesis_entry_header', 'genesis_do_entry_header' );
// add_action('genesis_before_content', 'tshsp_do_resources_header_area', 10);

// remove_action('genesis_loop', 'genesis_do_loop');

// //* Featured Resources
// function tshsp_do_featured_resources()
// {
//   $types = get_terms('type', array('order' => 'ASC')); // 'orderby'=>'name',


//   $args = array(
//     'post_type'   => 'resource',
//     'tax_query'   => array(
//       array(
//         'taxonomy'  => 'type',
//         'field'   => 'slug',
//         'terms'   =>  'featured'
//       )
//     ),
//     'posts_per_page'  => -1,
//     'orderby' => 'title',
//     'order' => 'ASC'
//   );
//   $query = new WP_Query($args);

//   if ($query->have_posts()) {
//     while ($query->have_posts()) {
//       $query->the_post();

//       $link = get_field('link');
//       $separate_download = get_field('use_a_separate_download_link');

//       echo '<a class="featured-item" href="' . $link . '" target="_blank">';

//       $thumbnail = get_the_post_thumbnail();
//       if ($thumbnail) {
//         echo the_post_thumbnail('full');
//         echo the_excerpt();
//         echo '<h4 class="with-thumbnail">' . get_the_title() . '</h4>';
//       } else {
//         echo '<h4>' . get_the_title() . '</h4>';
//       }
//       echo '</a>';
//     }
//   }
// }
// // echo '<h1 class="entry-title hidden">Resources</h1>';
// // add_action('genesis_after_header', 'tshsp_do_featured_resources', 10); // place after breadcrumbs



// // Do Resources sidebar
// function tshsp_do_resources_sidebar()
// {
//   $taxonomies = array(
//     'application-type-i' => 'Application Type I',
//     'application-type-ii' => 'Application Type II',
//     'associated-groups' => 'Associated Groups',
//     'data-aggregation' => 'Data Aggregation',
//     'data-science-skill' => 'Data Science Skill',
//     'data-source' => 'Data Source',
//     'data-type' => 'Data Type',
//     'data-vendor' => 'Data Vendor',
//     'geography' => 'Geographies',
//     'resource-levels' => 'Resource Levels',

//   );

//   foreach ($taxonomies as $taxonomy => $label) {
//     $topics = get_terms($taxonomy, array('orderby' => 'name', 'order' => 'ASC'));

//     if (!empty($topics) && !is_wp_error($topics)) {
//       echo '<div class="topics">';
//       echo '<div class="topics-header"><span class="filterby">Filter by </span><h2>' . $label . '&nbsp; 
      

      
//       </h2></div>';
//       echo '<ul>';
//       foreach ($topics as $topic) {
//         $classes = '';
//         $this_slug = $topic->slug;
//         $class = $topic->slug;
//         $classes .= $taxonomy . "_" . $class . ' ';
//         echo '<li class="' . $classes . ' ">' . $topic->slug . '</li>';
//         // echo $topic;
//         // echo '<div class="hidden"><span class="' . $classes . '"></span></div> ';
//       }
//       echo '</ul></div><!-- end .topicsmenu -->';
//     }
//   }
// }

// remove_action('genesis_after_content', 'genesis_get_sidebar');
// add_action('genesis_before_content', 'genesis_get_sidebar');
// remove_action('genesis_sidebar', 'ss_do_sidebar');
// add_action('genesis_sidebar', 'tshsp_do_resources_sidebar', 15);




// function tshsp_do_resource_archive_loop()
// {
//   // echo '<article class="page type-page entry" >';
//   // echo '<div class="entry-content" itemprop="text">';



//   echo '<div class="format-group">';

//   $args = array(
//     'post_type'   => 'resource',
//     'posts_per_page'  => -1,
//     'orderby' => 'title',
//     'order' => 'ASC'
//   );
//   $query = new WP_Query($args);

//   if ($query->have_posts()) {
//     while ($query->have_posts()) {
//       $query->the_post();

//       $link = get_field('link');
//       // $separate_download = get_field('use_a_separate_download_link');
//       // $separate_download = true;

//       echo '<div class="item">';
//       echo '<a href="' . $link . '">';

//       $thumbnail = get_the_post_thumbnail();
//       if ($thumbnail) {
//         echo the_post_thumbnail('full');
//         echo '<p class="with-thumbnail">' . get_the_title() . '</p>';
//       } else {
//         echo '<p>' . get_the_title() . '</p>';
//       }
//       echo '</a>';
//       $post_id = get_the_ID();
//       $taxonomies = array(
//         'geography',
//         'application-type-i',
//         'application-type-ii',
//         'associated-group',
//         'data-aggregation',
//         'data-science-skill',
//         'data-source',
//         'data-vendor',
//         // 'resource-levels',
//       );
//       $classes = '';
//       foreach ($taxonomies as $tax) {
//         $topics = get_the_terms($post_id, $tax);
//         if ($topics) {
//           $class = $topics[0]->slug;
//           $classes .= $tax . "_" . $class . ' ';
//         }
//       }
//       if ($topics) {
//         echo '<div class="topics">';
//         foreach ($topics as $topics) {
//           echo '<span class="' . $classes . '"></span> &nbsp; ';
//         }
//         echo '</div><!-- end .topic -->';
//       }
//       echo '</div><!-- end .item -->';
//     }
//   }
//   echo '</div><!-- end . -->';
// }
// // echo '</div><!-- end .entry-content -->';
// add_action('genesis_loop', 'tshsp_do_resource_archive_loop', 15);

// genesis();
