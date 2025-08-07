<?php
function workcity_register_client_project_cpt() {
    $labels = array(
        'name'               => 'Client Projects',
        'singular_name'      => 'Client Project',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Project',
        'edit_item'          => 'Edit Project',
        'new_item'           => 'New Project',
        'view_item'          => 'View Project',
        'search_items'       => 'Search Projects',
        'not_found'          => 'No projects found',
        'not_found_in_trash' => 'No projects found in Trash',
        'menu_name'          => 'Client Projects',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'supports'           => array( 'title', 'editor' ),
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-portfolio',
    );

    register_post_type( 'client_project', $args );
}
add_action( 'init', 'workcity_register_client_project_cpt' );
