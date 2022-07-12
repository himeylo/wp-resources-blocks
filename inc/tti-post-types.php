<?php

function ttiresources_post_types() {

  $labels = array(
    'name'                => _x( 'Resources', 'Post Type General Name', 'ttiresources' ),
    'singular_name'       => _x( 'Resource', 'Post Type Singular Name', 'ttiresources' ),
    'menu_name'           => __( 'Resources', 'ttiresources' ),
    'parent_item_colon'   => __( 'Parent Resource:', 'ttiresources' ),
    'all_items'           => __( 'All Resources', 'ttiresources' ),
    'view_item'           => __( 'View Resource', 'ttiresources' ),
    'add_new_item'        => __( 'Add New Resource', 'ttiresources' ),
    'add_new'             => __( 'Add New', 'ttiresources' ),
    'edit_item'           => __( 'Edit Resource', 'ttiresources' ),
    'update_item'         => __( 'Update Resource', 'ttiresources' ),
    'search_items'        => __( 'Search Resources', 'ttiresources' ),
    'not_found'           => __( 'No Resources found', 'ttiresources' ),
    'not_found_in_trash'  => __( 'No Resources found in Trash', 'ttiresources' ),
  );
  $args = array(
    'label'               => __( 'Resources', 'ttiresources' ),
    'description'         => __( 'Resources', 'ttiresources' ),
    'labels'              => $labels,
    'supports'            => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'revisions', ),
    'hierarchical'        => false,
    'public'              => true,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'show_in_nav_menus'   => true,
    'show_in_admin_bar'   => true,
    'menu_position'       => 35,
    'menu_icon'       => 'dashicons-id-alt',
    'can_export'          => true,
    'has_archive'         => true,
    'exclude_from_search' => false,
    'publicly_queryable'  => true,
    'capability_type'     => 'post',
    'taxonomies' => array('post_tag'),
  );
  register_post_type( 'resource', $args );

}