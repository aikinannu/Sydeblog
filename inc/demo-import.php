<?php

function sydeblog_import_files() {
    return [
        [
            'import_file_name' => 'SydeBlog Demo',
            'local_import_file' => get_template_directory() . '/demo-content/demo.xml',
            'local_import_widget_file' => '',
        ],
    ];
}
add_filter('ocdi/import_files', 'sydeblog_import_files');