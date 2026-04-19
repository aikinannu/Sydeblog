<?php

require_once get_template_directory() . '/inc/class-tgm-plugin-activation.php';

add_action('tgmpa_register', 'sydeblog_register_plugins');

function sydeblog_register_plugins() {

    $plugins = [
        [
            'name' => 'Elementor',
            'slug' => 'elementor',
            'required' => false,
            'recommended' => true,
        ],
        [
            'name' => 'One Click Demo Import',
            'slug' => 'one-click-demo-import',
            'required' => false,
            'recommended' => true,
        ]
    ];

    tgmpa($plugins);
}