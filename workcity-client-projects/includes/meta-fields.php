<?php
function workcity_add_project_meta_boxes() {
    add_meta_box(
        'workcity_project_details',
        'Project Details',
        'workcity_project_details_callback',
        'client_project',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'workcity_add_project_meta_boxes' );

function workcity_project_details_callback( $post ) {
    $client_name = get_post_meta( $post->ID, '_client_name', true );
    $status = get_post_meta( $post->ID, '_status', true );
    $deadline = get_post_meta( $post->ID, '_deadline', true );

    wp_nonce_field( 'workcity_save_project_details', 'workcity_project_nonce' );
    ?>
    <p>
        <label>Client Name:</label><br/>
        <input type="text" name="client_name" value="<?php echo esc_attr( $client_name ); ?>" style="width:100%;"/>
    </p>
    <p>
        <label>Status:</label><br/>
        <select name="status">
            <option value="pending" <?php selected( $status, 'pending' ); ?>>Pending</option>
            <option value="in-progress" <?php selected( $status, 'in-progress' ); ?>>In Progress</option>
            <option value="completed" <?php selected( $status, 'completed' ); ?>>Completed</option>
        </select>
    </p>
    <p>
        <label>Deadline:</label><br/>
        <input type="date" name="deadline" value="<?php echo esc_attr( $deadline ); ?>"/>
    </p>
    <?php
}

function workcity_save_project_details( $post_id ) {
    if ( ! isset( $_POST['workcity_project_nonce'] ) || ! wp_verify_nonce( $_POST['workcity_project_nonce'], 'workcity_save_project_details' ) ) {
        return;
    }

    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;

    if ( isset( $_POST['client_name'] ) ) {
        update_post_meta( $post_id, '_client_name', sanitize_text_field( $_POST['client_name'] ) );
    }
    if ( isset( $_POST['status'] ) ) {
        update_post_meta( $post_id, '_status', sanitize_text_field( $_POST['status'] ) );
    }
    if ( isset( $_POST['deadline'] ) ) {
        update_post_meta( $post_id, '_deadline', sanitize_text_field( $_POST['deadline'] ) );
    }
}
add_action( 'save_post', 'workcity_save_project_details' );
