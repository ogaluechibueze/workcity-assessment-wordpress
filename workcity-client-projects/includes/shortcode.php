<?php
function workcity_projects_shortcode() {
    ob_start();
    ?>
    <label>Filter by Status:</label>
    <select id="project-status-filter">
        <option value="">All</option>
        <option value="pending">Pending</option>
        <option value="in-progress">In Progress</option>
        <option value="completed">Completed</option>
    </select>
    <div id="workcity-projects-table">
        <?php echo workcity_render_projects_table(); ?>
    </div>
    <?php
    return ob_get_clean();
}

function workcity_render_projects_table( $status = '' ) {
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
    return ob_get_clean();
}
