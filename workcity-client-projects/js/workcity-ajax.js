jQuery(document).ready(function($) {
    $('#project-status-filter').on('change', function() {
        var status = $(this).val();

        $.ajax({
            url: workcity_ajax_obj.ajax_url,
            type: 'POST',
            data: {
                action: 'workcity_filter_projects',
                status: status,
                nonce: workcity_ajax_obj.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#workcity-projects-table').html(response.data);
                }
            }
        });
    });
});
