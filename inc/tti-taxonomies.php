<?php

// hide taxonomy metaboxes for fields that are shown in ACF
add_action( 'admin_menu', 'ttiresources_remove_tax_metaboxes' );
function ttiresources_remove_tax_metaboxes() {
  remove_meta_box( 'resource_formatdiv', 'resource', 'side' );
  remove_meta_box( 'tagsdiv-focus', 'resource', 'side' );
  remove_meta_box( 'tagsdiv-geography', 'resource', 'side' );
  remove_meta_box( 'tagsdiv-topic', 'resource', 'side' );
  remove_meta_box( 'tagsdiv-type', 'resource', 'side' );
  remove_meta_box( 'tagsdiv-field', 'resource', 'side' );
  remove_meta_box( 'tagsdiv-organization', 'resource', 'side' );
}

function ttiresources_taxonomies() {
  $labels = array(
    'name'                       => _x( 'Resource Formats', 'Taxonomy General Name', 'ttiresources' ),
    'singular_name'              => _x( 'Resource Format', 'Taxonomy Singular Name', 'ttiresources' ),
    'menu_name'                  => __( 'Resource Formats', 'ttiresources' ),
    'all_items'                  => __( 'All Resource Formats', 'ttiresources' ),
    'parent_item'                => __( 'Parent Resource Format', 'ttiresources' ),
    'parent_item_colon'          => __( 'Parent Resource Format:', 'ttiresources' ),
    'new_item_name'              => __( 'New Resource Format', 'ttiresources' ),
    'add_new_item'               => __( 'Add New Resource Format', 'ttiresources' ),
    'edit_item'                  => __( 'Edit Resource Format', 'ttiresources' ),
    'update_item'                => __( 'Update Resource Format', 'ttiresources' ),
    'separate_items_with_commas' => __( 'Separate resources with commas', 'ttiresources' ),
    'search_items'               => __( 'Search resources', 'ttiresources' ),
    'add_or_remove_items'        => __( 'Add or remove resources', 'ttiresources' ),
    'choose_from_most_used'      => __( 'Choose from the most used resources', 'ttiresources' ),
    'not_found'                  => __( 'No Resource Formats Found', 'ttiresources' ),
  );
  $args = array(
    'labels'                     => $labels,
    'hierarchical'               => true,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => false,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
  );
  register_taxonomy( 'resource_format', array( 'resource' ), $args );


  $labels = array(
    'name'                       => _x( 'Focuses', 'Taxonomy General Name', 'ttiresources' ),
    'singular_name'              => _x( 'Focus', 'Taxonomy Singular Name', 'ttiresources' ),
    'menu_name'                  => __( 'Focuses', 'ttiresources' ),
    'all_items'                  => __( 'All Focuses', 'ttiresources' ),
    'new_item_name'              => __( 'New Focus', 'ttiresources' ),
    'add_new_item'               => __( 'Add New Focus', 'ttiresources' ),
    'edit_item'                  => __( 'Edit Focus', 'ttiresources' ),
    'update_item'                => __( 'Update Focus', 'ttiresources' ),
    'separate_items_with_commas' => __( 'Separate focuses with commas', 'ttiresources' ),
    'search_items'               => __( 'Search focuses', 'ttiresources' ),
    'add_or_remove_items'        => __( 'Add or remove focuses', 'ttiresources' ),
    'choose_from_most_used'      => __( 'Choose from the most used focuses', 'ttiresources' ),
    'not_found'                  => __( 'No Focuses Found', 'ttiresources' ),
  );
  $args = array(
    'labels'                     => $labels,
    'hierarchical'               => false,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => false,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
  );
  // register_taxonomy( 'focus', array( 'resource' ), $args );


  $labels = array(
    'name'                       => _x( 'Geographic Areas', 'Taxonomy General Name', 'ttiresources' ),
    'singular_name'              => _x( 'Geographic Area', 'Taxonomy Singular Name', 'ttiresources' ),
    'menu_name'                  => __( 'Geographic Areas', 'ttiresources' ),
    'all_items'                  => __( 'All Geographic Areas', 'ttiresources' ),
    'new_item_name'              => __( 'New Geographic Area', 'ttiresources' ),
    'add_new_item'               => __( 'Add New Geographic Area', 'ttiresources' ),
    'edit_item'                  => __( 'Edit Geographic Area', 'ttiresources' ),
    'update_item'                => __( 'Update Geographic Area', 'ttiresources' ),
    'separate_items_with_commas' => __( 'Separate geographic areas with commas', 'ttiresources' ),
    'search_items'               => __( 'Search geographic areas', 'ttiresources' ),
    'add_or_remove_items'        => __( 'Add or remove geographic areas', 'ttiresources' ),
    'choose_from_most_used'      => __( 'Choose from the most used geographic areas', 'ttiresources' ),
    'not_found'                  => __( 'No Geographic Areas Found', 'ttiresources' ),
  );
  $args = array(
    'labels'                     => $labels,
    'hierarchical'               => false,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => false,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
  );
  // register_taxonomy( 'geography', array( 'resource' ), $args );


  $labels = array(
    'name'                       => _x( 'Topics', 'Taxonomy General Name', 'ttiresources' ),
    'singular_name'              => _x( 'Topic', 'Taxonomy Singular Name', 'ttiresources' ),
    'menu_name'                  => __( 'Topics', 'ttiresources' ),
    'all_items'                  => __( 'All Topics', 'ttiresources' ),
    'new_item_name'              => __( 'New Topic', 'ttiresources' ),
    'add_new_item'               => __( 'Add New Topic', 'ttiresources' ),
    'edit_item'                  => __( 'Edit Topic', 'ttiresources' ),
    'update_item'                => __( 'Update Topic', 'ttiresources' ),
    'separate_items_with_commas' => __( 'Separate topics with commas', 'ttiresources' ),
    'search_items'               => __( 'Search topics', 'ttiresources' ),
    'add_or_remove_items'        => __( 'Add or remove topics', 'ttiresources' ),
    'choose_from_most_used'      => __( 'Choose from the most used topics', 'ttiresources' ),
    'not_found'                  => __( 'No Topics Found', 'ttiresources' ),
  );
  $args = array(
    'labels'                     => $labels,
    'hierarchical'               => false,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => false,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
  );
  register_taxonomy( 'topic', array( 'resource' ), $args );


  $labels = array(
    'name'                       => _x( 'Types', 'Taxonomy General Name', 'ttiresources' ),
    'singular_name'              => _x( 'Type', 'Taxonomy Singular Name', 'ttiresources' ),
    'menu_name'                  => __( 'Types', 'ttiresources' ),
    'all_items'                  => __( 'All Types', 'ttiresources' ),
    'new_item_name'              => __( 'New Type', 'ttiresources' ),
    'add_new_item'               => __( 'Add New Type', 'ttiresources' ),
    'edit_item'                  => __( 'Edit Type', 'ttiresources' ),
    'update_item'                => __( 'Update Type', 'ttiresources' ),
    'separate_items_with_commas' => __( 'Separate types with commas', 'ttiresources' ),
    'search_items'               => __( 'Search types', 'ttiresources' ),
    'add_or_remove_items'        => __( 'Add or remove types', 'ttiresources' ),
    'choose_from_most_used'      => __( 'Choose from the most used types', 'ttiresources' ),
    'not_found'                  => __( 'No Types Found', 'ttiresources' ),
  );
  $args = array(
    'labels'                     => $labels,
    'hierarchical'               => false,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => false,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
  );
  register_taxonomy( 'type', array( 'resource' ), $args );


  $labels = array(
    'name'                       => _x( 'Fields/Backgrounds', 'Taxonomy General Name', 'ttiresources' ),
    'singular_name'              => _x( 'Field/Background', 'Taxonomy Singular Name', 'ttiresources' ),
    'menu_name'                  => __( 'Fields/Backgrounds', 'ttiresources' ),
    'all_items'                  => __( 'All Fields/Backgrounds', 'ttiresources' ),
    'new_item_name'              => __( 'New Field/Background', 'ttiresources' ),
    'add_new_item'               => __( 'Add New Field/Background', 'ttiresources' ),
    'edit_item'                  => __( 'Edit Field/Background', 'ttiresources' ),
    'update_item'                => __( 'Update Field/Background', 'ttiresources' ),
    'separate_items_with_commas' => __( 'Separate Fields/Backgrounds with commas', 'ttiresources' ),
    'search_items'               => __( 'Search Fields/Backgrounds', 'ttiresources' ),
    'add_or_remove_items'        => __( 'Add or remove Fields/Backgrounds', 'ttiresources' ),
    'choose_from_most_used'      => __( 'Choose from the most used Fields/Backgrounds', 'ttiresources' ),
    'not_found'                  => __( 'No Fields/Backgrounds Found', 'ttiresources' ),
  );
  $args = array(
    'labels'                     => $labels,
    'hierarchical'               => false,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => false,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
  );
  // register_taxonomy( 'field', array( 'resource' ), $args );


  $labels = array(
    'name'                       => _x( 'Organizations', 'Taxonomy General Name', 'ttiresources' ),
    'singular_name'              => _x( 'Organization', 'Taxonomy Singular Name', 'ttiresources' ),
    'menu_name'                  => __( 'Organizations', 'ttiresources' ),
    'all_items'                  => __( 'All Organizations', 'ttiresources' ),
    'new_item_name'              => __( 'New Organization', 'ttiresources' ),
    'add_new_item'               => __( 'Add New Organization', 'ttiresources' ),
    'edit_item'                  => __( 'Edit Organization', 'ttiresources' ),
    'update_item'                => __( 'Update Organization', 'ttiresources' ),
    'separate_items_with_commas' => __( 'Separate Organizations with commas', 'ttiresources' ),
    'search_items'               => __( 'Search Organizations', 'ttiresources' ),
    'add_or_remove_items'        => __( 'Add or remove Organizations', 'ttiresources' ),
    'choose_from_most_used'      => __( 'Choose from the most used Organizations', 'ttiresources' ),
    'not_found'                  => __( 'No Organizations Found', 'ttiresources' ),
  );
  $args = array(
    'labels'                     => $labels,
    'hierarchical'               => false,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => false,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
  );
  // register_taxonomy( 'organization', array( 'resource' ), $args );

}