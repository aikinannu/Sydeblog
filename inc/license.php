<?php

function sydeblog_check_license() {
    $license = get_option('sydeblog_license_key');

    if (!$license) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p>Please activate your theme license.</p></div>';
        });
    }
}
add_action('admin_init', 'sydeblog_check_license');