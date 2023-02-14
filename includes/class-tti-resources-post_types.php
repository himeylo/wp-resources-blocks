<?php

/**
 * Register custom post type
 *
 * @link       https://github.com/ttitamu/tti-resources-plugin
 * @since      1.0.0
 *
 * @package    TTI_Resources
 * @subpackage TTI_Resources/includes
 */
class TTI_Resources_Post_Types {

    /**
     * Register custom post type
     *
     * @link https://codex.wordpress.org/Function_Reference/register_post_type
     */
    private function register_single_post_type( $fields ) {

        /**
		 * Labels used when displaying the posts in the admin and sometimes on the front end.  These
		 * labels do not cover post updated, error, and related messages.  You'll need to filter the
		 * 'post_updated_messages' hook to customize those.
		 */
        $labels = array(
            'name'                  => $fields['plural'],
            'singular_name'         => $fields['singular'],
            'menu_name'             => $fields['menu_name'],
            'new_item'              => sprintf( __( 'New %s', 'tti-resources' ), $fields['singular'] ),
            'add_new_item'          => sprintf( __( 'Add new %s', 'tti-resources' ), $fields['singular'] ),
            'edit_item'             => sprintf( __( 'Edit %s', 'tti-resources' ), $fields['singular'] ),
            'view_item'             => sprintf( __( 'View %s', 'tti-resources' ), $fields['singular'] ),
            'view_items'            => sprintf( __( 'View %s', 'tti-resources' ), $fields['plural'] ),
            'search_items'          => sprintf( __( 'Search %s', 'tti-resources' ), $fields['plural'] ),
            'not_found'             => sprintf( __( 'No %s found', 'tti-resources' ), strtolower( $fields['plural'] ) ),
            'not_found_in_trash'    => sprintf( __( 'No %s found in trash', 'tti-resources' ), strtolower( $fields['plural'] ) ),
            'all_items'             => sprintf( __( 'All %s', 'tti-resources' ), $fields['plural'] ),
            'archives'              => sprintf( __( '%s Archives', 'tti-resources' ), $fields['singular'] ),
            'attributes'            => sprintf( __( '%s Attributes', 'tti-resources' ), $fields['singular'] ),
            'insert_into_item'      => sprintf( __( 'Insert into %s', 'tti-resources' ), strtolower( $fields['singular'] ) ),
            'uploaded_to_this_item' => sprintf( __( 'Uploaded to this %s', 'tti-resources' ), strtolower( $fields['singular'] ) ),

            /* Labels for hierarchical post types only. */
            'parent_item'           => sprintf( __( 'Parent %s', 'tti-resources' ), $fields['singular'] ),
            'parent_item_colon'     => sprintf( __( 'Parent %s:', 'tti-resources' ), $fields['singular'] ),

            /* Custom archive label.  Must filter 'post_type_archive_title' to use. */
            'archive_title'        => $fields['plural'],
        );

        $args = array(
            'labels'             => $labels,
            'description'        => ( isset( $fields['description'] ) ) ? $fields['description'] : '',
            'public'             => ( isset( $fields['public'] ) ) ? $fields['public'] : true,
            'publicly_queryable' => ( isset( $fields['publicly_queryable'] ) ) ? $fields['publicly_queryable'] : true,
            'exclude_from_search'=> ( isset( $fields['exclude_from_search'] ) ) ? $fields['exclude_from_search'] : false,
            'show_ui'            => ( isset( $fields['show_ui'] ) ) ? $fields['show_ui'] : true,
            'show_in_menu'       => ( isset( $fields['show_in_menu'] ) ) ? $fields['show_in_menu'] : true,
            'query_var'          => ( isset( $fields['query_var'] ) ) ? $fields['query_var'] : true,
            'show_in_admin_bar'  => ( isset( $fields['show_in_admin_bar'] ) ) ? $fields['show_in_admin_bar'] : true,
            'capability_type'    => ( isset( $fields['capability_type'] ) ) ? $fields['capability_type'] : 'post',
            'has_archive'        => ( isset( $fields['has_archive'] ) ) ? $fields['has_archive'] : true,
            'hierarchical'       => ( isset( $fields['hierarchical'] ) ) ? $fields['hierarchical'] : false,
            'supports'           => ( isset( $fields['supports'] ) ) ? $fields['supports'] : array(
                    'title',
                    'editor',
                    'excerpt',
                    'author',
                    'thumbnail',
                    'comments',
                    'trackbacks',
                    'custom-fields',
                    // 'revisions',
                    // 'genesis-layouts',
                    // 'genesis-cpt-archives-settings',
                    'page-attributes',
                    'post-formats',
            ),
            'menu_position'      => ( isset( $fields['menu_position'] ) ) ? $fields['menu_position'] : 5,
            'menu_icon'          => ( isset( $fields['menu_icon'] ) ) ? $fields['menu_icon']: 'dashicons-admin-generic',
            'show_in_nav_menus'  => ( isset( $fields['show_in_nav_menus'] ) ) ? $fields['show_in_nav_menus'] : true,
            'show_in_rest'       => ( isset( $fields['show_in_rest'] ) ) ? $fields['show_in_rest'] : true,
        );

        if ( isset( $fields['rewrite'] ) ) {

            /**
             *  Add $this->plugin_name as translatable in the permalink structure,
             *  to avoid conflicts with other plugins which may use customers as well.
             */
            $args['rewrite'] = $fields['rewrite'];
        }

        if ( $fields['custom_caps'] ) {

            /**
             * Provides more precise control over the capabilities than the defaults.  By default, WordPress
             * will use the 'capability_type' argument to build these capabilities.  More often than not,
             * this results in many extra capabilities that you probably don't need.  The following is how
             * I set up capabilities for many post types, which only uses three basic capabilities you need
             * to assign to roles: 'manage_examples', 'edit_examples', 'create_examples'.  Each post type
             * is unique though, so you'll want to adjust it to fit your needs.
             *
             * @link https://gist.github.com/creativembers/6577149
             * @link http://justintadlock.com/archives/2010/07/10/meta-capabilities-for-custom-post-types
             */
            $args['capabilities'] = array(

                // Meta capabilities
                'edit_post'                 => 'edit_' . strtolower( $fields['singular'] ),
                'read_post'                 => 'read_' . strtolower( $fields['singular'] ),
                'delete_post'               => 'delete_' . strtolower( $fields['singular'] ),

                // Primitive capabilities used outside of map_meta_cap():
                'edit_posts'                => 'edit_' . strtolower( $fields['plural'] ),
                'edit_others_posts'         => 'edit_others_' . strtolower( $fields['plural'] ),
                'publish_posts'             => 'publish_' . strtolower( $fields['plural'] ),
                'read_private_posts'        => 'read_private_' . strtolower( $fields['plural'] ),

                // Primitive capabilities used within map_meta_cap():
                'delete_posts'              => 'delete_' . strtolower( $fields['plural'] ),
                'delete_private_posts'      => 'delete_private_' . strtolower( $fields['plural'] ),
                'delete_published_posts'    => 'delete_published_' . strtolower( $fields['plural'] ),
                'delete_others_posts'       => 'delete_others_' . strtolower( $fields['plural'] ),
                'edit_private_posts'        => 'edit_private_' . strtolower( $fields['plural'] ),
                'edit_published_posts'      => 'edit_published_' . strtolower( $fields['plural'] ),
                'create_posts'              => 'edit_' . strtolower( $fields['plural'] )

            );

            /**
             * Adding map_meta_cap will map the meta correctly.
             * @link https://wordpress.stackexchange.com/questions/108338/capabilities-and-custom-post-types/108375#108375
             */
            $args['map_meta_cap'] = true;

            /**
             * Assign capabilities to users
             * Without this, users - also admins - can not see post type.
             */
            $this->assign_capabilities( $args['capabilities'], $fields['custom_caps_users'] );
        }

        register_post_type( $fields['slug'], $args );


        /**
         * Register Taxnonmies if any
         * @link https://codex.wordpress.org/Function_Reference/register_taxonomy
         */
        if ( isset( $fields['taxonomies'] ) && is_array( $fields['taxonomies'] ) ) {

            foreach ( $fields['taxonomies'] as $taxonomy ) {
              
              if ( ! taxonomy_exists( $taxonomy ) ) {

                $this->register_single_post_type_taxnonomy( $taxonomy );

              }

            }

        // 2. Add existing taxonomies to post type
        // add_action( 'init', 'tti_resources_add_taxonomies_to_resources' );
        // function tti_resources_add_taxonomies_to_resources() {
          // if ( taxonomy_exists( 'focus-area' ) ) {
          //   register_taxonomy_for_object_type( $fields['slug'] );
          // }
          // if ( taxonomy_exists( 'organizational-area' ) ) {
          //   register_taxonomy_for_object_type( $fields['slug'] );
          // }
          // if ( taxonomy_exists( 'what-we-do' ) ) {
          //   register_taxonomy_for_object_type( $fields['slug'] );
          // }
          // register_taxonomy_for_object_type( 'focus-area', 'resource' );
          // register_taxonomy_for_object_type( 'organizational-area', 'resource' );
          // register_taxonomy_for_object_type( 'what-we-do', 'resource' );
        }

    }

    private function register_single_post_type_taxnonomy( $tax_fields ) {

        $labels = array(
            'name'                       => $tax_fields['plural'],
            'singular_name'              => $tax_fields['single'],
            'menu_name'                  => $tax_fields['plural'],
            'all_items'                  => sprintf( __( 'All %s' , 'tti-resources' ), $tax_fields['plural'] ),
            'edit_item'                  => sprintf( __( 'Edit %s' , 'tti-resources' ), $tax_fields['single'] ),
            'view_item'                  => sprintf( __( 'View %s' , 'tti-resources' ), $tax_fields['single'] ),
            'update_item'                => sprintf( __( 'Update %s' , 'tti-resources' ), $tax_fields['single'] ),
            'add_new_item'               => sprintf( __( 'Add New %s' , 'tti-resources' ), $tax_fields['single'] ),
            'new_item_name'              => sprintf( __( 'New %s Name' , 'tti-resources' ), $tax_fields['single'] ),
            'parent_item'                => sprintf( __( 'Parent %s' , 'tti-resources' ), $tax_fields['single'] ),
            'parent_item_colon'          => sprintf( __( 'Parent %s:' , 'tti-resources' ), $tax_fields['single'] ),
            'search_items'               => sprintf( __( 'Search %s' , 'tti-resources' ), $tax_fields['plural'] ),
            'popular_items'              => sprintf( __( 'Popular %s' , 'tti-resources' ), $tax_fields['plural'] ),
            'separate_items_with_commas' => sprintf( __( 'Separate %s with commas' , 'tti-resources' ), $tax_fields['plural'] ),
            'add_or_remove_items'        => sprintf( __( 'Add or remove %s' , 'tti-resources' ), $tax_fields['plural'] ),
            'choose_from_most_used'      => sprintf( __( 'Choose from the most used %s' , 'tti-resources' ), $tax_fields['plural'] ),
            'not_found'                  => sprintf( __( 'No %s found' , 'tti-resources' ), $tax_fields['plural'] ),
        );

        $args = array(
        	'label'                 => $tax_fields['plural'],
        	'labels'                => $labels,
        	'hierarchical'          => ( isset( $tax_fields['hierarchical'] ) )          ? $tax_fields['hierarchical']          : true,
        	'public'                => ( isset( $tax_fields['public'] ) )                ? $tax_fields['public']                : true,
        	'show_ui'               => ( isset( $tax_fields['show_ui'] ) )               ? $tax_fields['show_ui']               : true,
        	'show_in_nav_menus'     => ( isset( $tax_fields['show_in_nav_menus'] ) )     ? $tax_fields['show_in_nav_menus']     : true,
        	'show_tagcloud'         => ( isset( $tax_fields['show_tagcloud'] ) )         ? $tax_fields['show_tagcloud']         : true,
        	'meta_box_cb'           => ( isset( $tax_fields['meta_box_cb'] ) )           ? $tax_fields['meta_box_cb']           : null,
        	'show_admin_column'     => ( isset( $tax_fields['show_admin_column'] ) )     ? $tax_fields['show_admin_column']     : true,
        	'show_in_quick_edit'    => ( isset( $tax_fields['show_in_quick_edit'] ) )    ? $tax_fields['show_in_quick_edit']    : true,
        	'update_count_callback' => ( isset( $tax_fields['update_count_callback'] ) ) ? $tax_fields['update_count_callback'] : '',
        	'show_in_rest'          => ( isset( $tax_fields['show_in_rest'] ) )          ? $tax_fields['show_in_rest']          : true,
        	'rest_base'             => $tax_fields['taxonomy'],
        	'rest_controller_class' => ( isset( $tax_fields['rest_controller_class'] ) ) ? $tax_fields['rest_controller_class'] : 'WP_REST_Terms_Controller',
        	'query_var'             => $tax_fields['taxonomy'],
        	'rewrite'               => ( isset( $tax_fields['rewrite'] ) )               ? $tax_fields['rewrite']               : true,
        	'sort'                  => ( isset( $tax_fields['sort'] ) )                  ? $tax_fields['sort']                  : '',
        );

        $args = apply_filters( $tax_fields['taxonomy'] . '_args', $args );

        register_taxonomy( $tax_fields['taxonomy'], $tax_fields['post_types'], $args );

    }

    /**
     * Assign capabilities to users
     *
     * @link https://codex.wordpress.org/Function_Reference/register_post_type
     * @link https://typerocket.com/ultimate-guide-to-custom-post-types-in-wordpress/
     */
    public function assign_capabilities( $caps_map, $users  ) {

        foreach ( $users as $user ) {

            $user_role = get_role( $user );

            foreach ( $caps_map as $cap_map_key => $capability ) {

                $user_role->add_cap( $capability );

            }

        }

    }


    /**
     * Create post types
     */
    public function create_custom_post_type() {

        /**
         * This is not all the fields, only what I find important. Feel free to change this function ;)
         *
         * @link https://codex.wordpress.org/Function_Reference/register_post_type
         */
        $post_types_fields = array(

            array(
                'slug'                  => 'resource',
                'singular'              => 'Resource',
                'plural'                => 'Resources',
                'menu_name'             => 'Resources',
                'description'           => 'Resources',
                'has_archive'           => true,
                'hierarchical'          => false,
                'menu_icon'             => 'dashicons-id-alt',
                'rewrite' => array(
                    'slug'                  => 'resources',
                    'with_front'            => true,
                    'pages'                 => true,
                    'feeds'                 => true,
                    // 'ep_mask'               => EP_PERMALINK,
                ),
                'menu_position'         => 6,
                'public'                => true,
                'publicly_queryable'    => true,
                'exclude_from_search'   => false,
                'show_ui'               => true,
                'show_in_menu'          => true,
                'query_var'             => true,
                'show_in_admin_bar'     => true,
                'show_in_nav_menus'     => true,
                'supports'              => array(
                    'title',
                    'editor',
                    // 'excerpt',
                    // 'author',
                    'thumbnail',
                    // 'comments',
                    // 'trackbacks',
                    'custom-fields',
                    // 'revisions',
                    // 'genesis-layouts',
                    // 'genesis-cpt-archives-settings',
                    'page-attributes',
                    'post-formats',
                ),
                // 'capability_type'       => 'post',
                'custom_caps'           => true,
                'custom_caps_users'     => array(
                    'administrator',
                ),
                'taxonomies'            => array(
                    array(
                        'taxonomy'          => 'resource_format',
                        'plural'            => 'Resource Formats',
                        'single'            => 'Resource Format',
                        'post_types'        => array( 'resource' ),
                        'hierarchical'      => false
                    ),
                    array(
                        'taxonomy'          => 'resource_type',
                        'plural'            => 'Resource Types',
                        'single'            => 'Resource Type',
                        'post_types'        => array( 'resource' ),
                        'hierarchical'      => false
                    )
                )
            )
        );

        foreach ( $post_types_fields as $fields ) {

            $this->register_single_post_type( $fields );

        }

        register_taxonomy_for_object_type('focus-area', 'resource');
        register_taxonomy_for_object_type('organizational-area', 'resource');
        // register_taxonomy_for_object_type('what-we-do', $fields['slug']);

        /**
         * OLD post type declarations '/inc/tti-post-types.php'
         */

        /*function ttiresources_post_types() {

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

        }*/

    }

    /**
     * Create custom taxonomies
     */
/*    public function create_custom_taxonomy() {

        $taxonomy_fields = array(

            array(
                'taxonomy'          => 'resource_format',
                'plural'            => 'Resource Formats',
                'single'            => 'Resource Format',
                'post_types'        => array( 'post', 'page', 'attachment', 'resource', 'tribe_event' ),
            ),
            array(
                'taxonomy'          => 'topic',
                'plural'            => 'Topics',
                'single'            => 'Topic',
                'post_types'        => array( 'post', 'page', 'attachment', 'resource', 'tribe_event' ),
                'hierarchical'      => false
            ),
            array(
                'taxonomy'          => 'type',
                'plural'            => 'Resource Types',
                'single'            => 'Resource Type',
                'post_types'        => array( 'post', 'page', 'attachment', 'resource', 'tribe_event' ),
                'hierarchical'      => false
            ),
            array(
                'taxonomy'          => 'post_tag',
                'plural'            => 'Tags',
                'single'            => 'Tag',
                'post_types'        => array( 'post', 'page', 'attachment', 'resource', 'tribe_event' )
            )

        );

        foreach ( $taxonomy_fields as $fields ) {

            $this->register_single_post_type_taxnonomy( $fields );

        }
    }*/


    /**
     * OLD taxonomy file '/inc/tti-taxonomies.php' below...
     */

    // hide taxonomy metaboxes for fields that are shown in ACF
    /*add_action( 'admin_menu', 'ttiresources_remove_tax_metaboxes' );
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

    }*/

}

// endif;
