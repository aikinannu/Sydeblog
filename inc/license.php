<?php

function sydeblog_check_license() {
    $license = get_option('sydeblog_license_key');

    if (!$license) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p>' . esc_html__( 'Please activate your theme license.', 'sydeblog' ) . '</p></div>';
        });
    }
}
add_action('admin_init', 'sydeblog_check_license');