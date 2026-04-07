<?php

function sydeblog_sanitize_hex_color($color) {
    if ( '' === $color ) {
        return '';
    }
    return sanitize_hex_color($color);
}

function sydeblog_customize($wp_customize) {

    $wp_customize->add_section('sydeblog_options', [
        'title'       => __('Theme Options', 'sydeblog'),
        'priority'    => 30,
        'description' => __('Customize colors, footer text, and display settings for the premium blog experience.', 'sydeblog'),
    ]);

    $wp_customize->add_setting('primary_color', [
        'default'           => '#0055ff',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'primary_color',
        [
            'label'    => __('Primary Color', 'sydeblog'),
            'section'  => 'sydeblog_options',
            'settings' => 'primary_color',
        ]
    ));

    $wp_customize->add_setting('accent_color', [
        'default'           => '#00c6ff',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'accent_color',
        [
            'label'    => __('Accent Color', 'sydeblog'),
            'section'  => 'sydeblog_options',
            'settings' => 'accent_color',
        ]
    ));

    $wp_customize->add_setting('button_color', [
        'default'           => '#FFD700',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'button_color',
        [
            'label'    => __('Button Color', 'sydeblog'),
            'section'  => 'sydeblog_options',
            'settings' => 'button_color',
        ]
    ));

    $wp_customize->add_setting('header_bg_color', [
        'default'           => '#FFD700',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'header_bg_color',
        [
            'label'    => __('Header Background Color', 'sydeblog'),
            'section'  => 'sydeblog_options',
            'settings' => 'header_bg_color',
        ]
    ));

    $wp_customize->add_setting('breaking_bg_color', [
        'default'           => '#000000',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'breaking_bg_color',
        [
            'label'    => __('Breaking News Background Color', 'sydeblog'),
            'section'  => 'sydeblog_options',
            'settings' => 'breaking_bg_color',
        ]
    ));

    $wp_customize->add_setting('ad_after_paragraph', [
        'default'           => '3',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('ad_after_paragraph', [
        'label'    => __('Insert Ad After Paragraph', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [
            'min' => 1,
            'max' => 10,
        ],
    ]);

    $wp_customize->add_setting('ad_code', [
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('ad_code', [
        'label'    => __('Ad Code (HTML)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'textarea',
    ]);

    $wp_customize->add_setting('enable_login_modal', [
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ]);
    $wp_customize->add_control('enable_login_modal', [
        'label'    => __('Enable Login/Signup Modal', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'checkbox',
    ]);

    $wp_customize->add_setting('enable_progress_bar', [
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ]);
    $wp_customize->add_control('enable_progress_bar', [
        'label'    => __('Enable Reading Progress Bar', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'checkbox',
    ]);

    $wp_customize->add_setting('facebook_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('facebook_url', [
        'label'    => __('Facebook URL', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'url',
    ]);

    $wp_customize->add_setting('instagram_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('instagram_url', [
        'label'    => __('Instagram URL', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'url',
    ]);

    $wp_customize->add_setting('twitter_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('twitter_url', [
        'label'    => __('X (Twitter) URL', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'url',
    ]);

    $wp_customize->add_setting('tiktok_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('tiktok_url', [
        'label'    => __('TikTok URL', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'url',
    ]);

    $wp_customize->add_setting('linkedin_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('linkedin_url', [
        'label'    => __('LinkedIn URL', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'url',
    ]);
}

add_action('customize_register', 'sydeblog_customize');
