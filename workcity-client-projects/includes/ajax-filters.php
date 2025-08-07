<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function workcity_enqueue_ajax_scripts() {
    wp_enqueue_script( 'workcity-ajax', plugin_dir_url( __FILE__ ) . '../js/workcity-ajax.js', array('jquery'), '1.0', true );

    wp_localize_script( 'workcity-ajax', 'workcity_ajax_obj', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'workcity_ajax_nonce' )
    ) );
}
add_action( 'wp_enqueue_scripts', 'workcity_enqueue_ajax_scripts' );

function workcity_ajax_filter_projects() {
    check_ajax_referer( 'workcity_ajax_nonce', 'nonce' );

    $status = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : '';

    $args = array(
        'post_type' => 'client_project',
        'posts_per_page' => -1
    );

    if ( $status ) {
        $args['meta_query'] = array(
            array(
                'key' => '_status',
                'value' => $status
            )
        );
    }

    $projects = get_posts( $args );

    ob_start();
    if ( $projects ) {
        echo '<table style="width:100%; border-collapse: collapse;" border="1">';
        echo '<tr><th>Title</th><th>Client</th><th>Status</th><th>Deadline</th></tr>';
        foreach ( $projects as $post ) {
            echo '<tr>';
            echo '<td>' . esc_html( get_the_title( $post ) ) . '</td>';
            echo '<td>' . esc_html( get_post_meta( $post->ID, '_client_name', true ) ) . '</td>';
            echo '<td>' . esc_html( ucfirst( get_post_meta( $post->ID, '_status', true ) ) ) . '</td>';
            echo '<td>' . esc_html( get_post_meta( $post->ID, '_deadline', true ) ) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>No projects found.</p>';
    }

    $html = ob_get_clean();
    wp_send_json_success( $html );
}

add_action( 'wp_ajax_workcity_filter_projects', 'workcity_ajax_filter_projects' );
add_action( 'wp_ajax_nopriv_workcity_filter_projects', 'workcity_ajax_filter_projects' );
