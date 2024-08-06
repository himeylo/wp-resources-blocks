<?php

/**
 * This file adds the Resources template to SHSP.
 *
 * Template Name: Resources
 *
 * @link       https://github.com/ttitamu/tti-resources-plugin
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/templates
 */

// Force sidebar-content layout setting
add_filter( 'genesis_pre_get_option_site_layout', '__genesis_return_sidebar_content' );

// Adds `resources` body class
function tti_resources_resources_body_class( $classes ) {
  $classes[] = 'resources';
  return $classes;
}
add_filter( 'body_class', 'tti_resources_resources_body_class' );

// Move breadcrumbs
remove_action( 'genesis_before_loop', 'genesis_do_breadcrumbs' );
add_action( 'genesis_after_header', 'genesis_do_breadcrumbs', 7 );

remove_action( 'genesis_after_endwhile', 'genesis_posts_nav' );
remove_action( 'genesis_sidebar', 'genesis_do_sidebar' );

// Do 'Resources' page title
function tti_resources_do_resources_header_area() {
  echo '<header class="entry-header wrap">'; ?>
  <h1 class="entry-title"><?php post_type_archive_title(); ?></h1>
  <?php

  // echo '<p class="intro">Explore our list of resources</p>';
  echo '</header>';
}
add_action( 'genesis_after_header', 'tti_resources_do_resources_header_area', 8 );

/*
 * Do Featured Resources section
 *
 */
function tti_resources_do_featured_resources() {
  $types = get_terms( 'resource_type', array( 'order'=>'ASC' ) ); // 'orderby'=>'name',
  if ( ! empty( $types ) && ! is_wp_error( $types ) ) {
    foreach( $types as $type ) {
      $this_slug = $type->slug;
      echo '<div class="' . $this_slug . '-box wrap">';

      $args = array(
        'post_type'   => 'resource',
        'tax_query'   => array(
          array(
            'taxonomy'  => 'resource_type',
            'field'   => 'slug',
            'terms'   =>  'featured' ) ),
        'posts_per_page'  => -1,
        'orderby' => 'title',
        'order' => 'ASC'
      );
      $query = new WP_Query( $args );

      if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
          $query->the_post();

          $link = get_field('link');
          $separate_download = get_field('use_a_separate_download_link');
          echo '<a class="featured-item" href="' . $link . '" target="_blank">';

          $thumbnail = get_the_post_thumbnail();
          if ( $thumbnail ) {
            echo the_post_thumbnail( 'full' );
            echo the_excerpt();
            echo '<h4 class="with-thumbnail">' . get_the_title() . '</h4>';
          } else {
            echo '<h4>' . get_the_title() . '</h4>';
          }
          echo '</a>';
        }
      }
      echo '</div>';
    }
  }
}
add_action('genesis_after_header', 'tti_resources_do_featured_resources', 10);

/*
 * Do Resources sidebar
 *
 */
function tti_resources_do_sidebar() {
  // $taxonomies = get_object_taxonomies( 'resource', 'objects' );
  // // print_r($taxonomies);

  // if ($taxonomies) :
  //   foreach ( $taxonomies as $taxonomy ):
  //     if ('resource_format' == $taxonomy->name || true === $taxonomy->_builtin ) continue;
  //     // var_dump($taxonomy);
  //     $terms = get_terms( $taxonomy->name, array(
  //   'orderby'=>'name',
  //   'order'=>'ASC'
  // ));

  //     if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
  //   echo '<div class="topics">';
  //       echo '<div class="topics-header"><span class="filterby">Filter by </span><h2>' . $taxonomy->label . '&nbsp; <span class="select-all">Select All</span><span class="deselect-all">Deselect All</span></h2></div>';
  //   echo '<ul>';

  //       foreach( $terms as $term ) {
  //         $this_slug = $term->slug;
  //         echo '<li class="' . $this_slug . '">' . $term->name . '</li>';
  //   }

  //   echo '</ul></div><!-- end .topicsmenu -->';
  // }
  //   endforeach;
  // endif;

    echo '<div class="dates">';


    echo '<p>';
    echo '<label for="year" class="topics-header"><h2 style="display: inline; border-bottom: none;">Publication Years: </h2></label>';
    echo '<input type="text" id="year" readonly="" style="font-weight: bold;">';
    echo '</p>';
    echo '<div id="slider-range"></div>';

    echo '</div><!-- end .dates -->';


  $topics = get_terms( 'focus-area', array(
    'orderby'=>'name',
    'order'=>'ASC'
  ));

  if ( ! empty( $topics ) && ! is_wp_error( $topics ) ) {
    echo '<div class="topics">';
    echo '<div class="topics-header"><span class="filterby">Filter by </span><h2>Topics &nbsp; <span class="select-all">Select All</span><span class="deselect-all">Deselect All</span></h2></div>';
    echo '<ul>';

    foreach( $topics as $topics ) {
      $this_slug = $topics->slug;
      echo '<li class="' . $this_slug . '">' . $topics->name . '</li>';
    }

    echo '</ul></div><!-- end .topicsmenu -->';
  }

}
// Replaces primary sidebar with resources sidebar
remove_action( 'genesis_after_content', 'genesis_get_sidebar' );
add_action( 'genesis_before_content', 'genesis_get_sidebar' );
remove_action( 'genesis_sidebar', 'ss_do_sidebar' );
add_action( 'genesis_sidebar', 'tti_resources_do_sidebar' );


// /*
//  * Loops through resources within each format
//  *
//  */
function tti_resources_do_resource_archive_loop() {
  $formats = get_terms( 'resource_format', array(
    'orderby'=>'name',
    'order'=>'ASC'
  ));

  if ( ! empty( $formats ) && ! is_wp_error( $formats ) ) {
    foreach( $formats as $format ) {
      $this_slug = $format->slug;
      echo '<h3 class="' . $this_slug . '" id="' . $this_slug . '">' . $format->name . '</h3>';
      echo '<div class="format-group ' . $this_slug . '">';

      $args = array(
        'post_type'   => 'resource',
        'tax_query'   => array(
          array(
            'taxonomy'=> 'resource_format',
            'field'   => 'slug',
            'terms'   =>  $this_slug ) ),
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
      );
      $query = new WP_Query( $args );

      if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
          $query->the_post();
          global $post;

          $link = get_field('link');
          $date = get_field('resource_date');
          echo '<div class="item" data-year="' . $date . '">';
          echo '<a href="' . $link . '">';

          $thumbnail = get_the_post_thumbnail();
          if ( $thumbnail ) {
            echo the_post_thumbnail( 'full' );
            echo '<p class="with-thumbnail">' . get_the_title() . '</p>';
          } else {
            echo '<p>' . get_the_title() . '</p>';
          }
          if ( 'websites' === $format->slug ):
            $domain = parse_url($link, PHP_URL_HOST);
            $shorterdomain = preg_replace('/^www\./', '', $domain);
            echo '<p class="link-text"><span>' . $shorterdomain . '</span><i class="fas fa-external-link-alt"></i></p>';
          endif;

          echo '</a>';

          $topics = get_field('focus');
          if ( $topics ) {
            echo '<div class="topics">';
            echo '<h4>Topics</h4>';
            foreach( $topics as $topics ) {
              // var_dump($topics);
              $this_slug = $topics->slug;
              echo '<span class="' . $this_slug . '">' . $topics->name . '</span> &nbsp; ';
            }
            echo '</div><!-- end .topic -->';
          }

          echo '</div><!-- end .item -->';
        }
      }
      echo '</div><!-- end .' . $this_slug . ' -->';
    }
  }
}
add_action( 'genesis_loop', 'tti_resources_do_resource_archive_loop', 15 );

genesis();
