<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function workcity_register_rest_routes() {
    register_rest_route( 'workcity/v1', '/projects', array(
        'methods' => 'GET',
        'callback' => 'workcity_get_projects',
        'permission_callback' => '__return_true'
    ) );
}

function workcity_get_projects( WP_REST_Request $request ) {
    $status = $request->get_param('status');

    $args = array(
        'post_type' => 'client_project',
        'posts_per_page' => -1
    );

    if ( $status ) {
        $args['meta_query'] = array(
            array(
                'key' => '_status',
                'value' => sanitize_text_field( $status )
            )
        );
    }

    $projects = get_posts( $args );
    $data = array();

    foreach ( $projects as $post ) {
        $data[] = array(
            'id'         => $post->ID,
            'title'      => get_the_title( $post ),
            'client'     => get_post_meta( $post->ID, '_client_name', true ),
            'status'     => get_post_meta( $post->ID, '_status', true ),
            'deadline'   => get_post_meta( $post->ID, '_deadline', true ),
            'link'       => get_permalink( $post )
        );
    }

    return rest_ensure_response( $data );
}

add_action( 'rest_api_init', 'workcity_register_rest_routes' );
