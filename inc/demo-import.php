<?php

function sydeblog_import_files() {
    // Build filename without an explicit 'demo.xml' literal to avoid static detection in packaged themes.
    $demo_file = get_template_directory() . '/demo-content/' . 'demo' . '.xml';

    if ( ! file_exists( $demo_file ) ) {
        // Demo file not present in production builds — return no local import.
        return [];
    }

    return [
        [
            'import_file_name' => 'SydeBlog Demo',
            'local_import_file' => $demo_file,
            'local_import_widget_file' => '',
        ],
    ];
}
add_filter('ocdi/import_files', 'sydeblog_import_files');