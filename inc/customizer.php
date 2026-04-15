<?php

function sydeblog_sanitize_hex_color($color) {
    if ( '' === $color ) {
        return '';
    }
    return sanitize_hex_color($color);
}

/**
 * Sanitize page layout values.
 */
function sydeblog_sanitize_layout( $value ) {
    $valid = array( 'boxed', 'wide' );
    if ( in_array( $value, $valid, true ) ) {
        return $value;
    }
    return 'boxed';
}

/**
 * Sanitize content alignment values.
 */
function sydeblog_sanitize_alignment( $value ) {
    $valid = array( 'left', 'center', 'justify' );
    if ( in_array( $value, $valid, true ) ) {
        return $value;
    }
    return 'left';
}

/**
 * Sanitize width choices for content areas.
 */
function sydeblog_sanitize_width( $value ) {
    $valid = array( 'narrow', 'wide', 'full' );
    return in_array( $value, $valid, true ) ? $value : 'wide';
}

function sydeblog_sanitize_positive_int( $value ) {
    $val = intval( $value );
    return $val > 0 ? $val : 0;
}

function sydeblog_sanitize_number( $value ) {
    return floatval( $value );
}

function sydeblog_sanitize_font_choice( $value ) {
    $valid = array( 'playfair', 'inter', 'system' );
    return in_array( $value, $valid, true ) ? $value : 'playfair';
}

/**
 * Sanitize image fit option for object-fit.
 */
function sydeblog_sanitize_image_fit( $value ) {
    $valid = array( 'cover', 'contain' );
    return in_array( $value, $valid, true ) ? $value : 'cover';
}

function sydeblog_sanitize_logo_shape( $value ) {
    $valid = array( 'square', 'round' );
    return in_array( $value, $valid, true ) ? $value : 'square';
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
        'transport'         => 'postMessage',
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
        'transport'         => 'postMessage',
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
        'transport'         => 'postMessage',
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
        'transport'         => 'postMessage',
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

    /* Logo size & shape */
    $wp_customize->add_setting('logo_size', [
        'default'           => 64,
        'sanitize_callback' => 'sydeblog_sanitize_positive_int',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('logo_size', [
        'label'    => __('Logo Size (px)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [ 'min' => 24, 'max' => 200, 'step' => 1 ],
    ]);

    $wp_customize->add_setting('logo_shape', [
        'default'           => 'square',
        'sanitize_callback' => 'sydeblog_sanitize_logo_shape',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('logo_shape', [
        'label'    => __('Logo Shape', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'radio',
        'choices'  => [ 'square' => __('Square', 'sydeblog'), 'round' => __('Round (circular)', 'sydeblog') ],
    ]);

    /* Site title size */
    $wp_customize->add_setting('site_title_size', [
        'default'           => 28,
        'sanitize_callback' => 'sydeblog_sanitize_positive_int',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('site_title_size', [
        'label'    => __('Site Title Size (px)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [ 'min' => 12, 'max' => 72, 'step' => 1 ],
    ]);

    $wp_customize->add_setting('breaking_bg_color', [
        'default'           => '#000000',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
        'transport'         => 'postMessage',
    ]);

    /* Footer colors */
    $wp_customize->add_setting('footer_bg_color', [
        'default'           => '#111111',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'footer_bg_color',
        [
            'label'    => __('Footer Background Color', 'sydeblog'),
            'section'  => 'sydeblog_options',
            'settings' => 'footer_bg_color',
        ]
    ));

    $wp_customize->add_setting('footer_text_color', [
        'default'           => '#ffffff',
        'sanitize_callback' => 'sydeblog_sanitize_hex_color',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'footer_text_color',
        [
            'label'    => __('Footer Text Color', 'sydeblog'),
            'section'  => 'sydeblog_options',
            'settings' => 'footer_text_color',
        ]
    ));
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

    // Enable or disable comments site-wide (premium layout may disable by default)
    $wp_customize->add_setting('enable_comments', [
        'default'           => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ]);
    $wp_customize->add_control('enable_comments', [
        'label'    => __('Enable Comments', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'checkbox',
    ]);

    // Copyright text for the footer and theme metadata
    $wp_customize->add_setting('copyright_text', [
        'default'           => '',
        'sanitize_callback' => 'wp_strip_all_tags',
    ]);
    $wp_customize->add_control('copyright_text', [
        'label'    => __('Copyright Text', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'text',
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

    /* Page layout: boxed or wide */
    $wp_customize->add_setting('page_layout', [
        'default'           => 'boxed',
        'sanitize_callback' => 'sydeblog_sanitize_layout',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('page_layout', [
        'label'    => __('Page Layout', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'radio',
        'choices'  => [
            'boxed' => __('Boxed (aligned to content container)', 'sydeblog'),
            'wide'  => __('Wide (full content width)', 'sydeblog'),
        ],
    ]);

    /* Content alignment: left, center, or justify */
    $wp_customize->add_setting('content_alignment', [
        'default'           => 'left',
        'sanitize_callback' => 'sydeblog_sanitize_alignment',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('content_alignment', [
        'label'    => __('Content Alignment', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'radio',
        'choices'  => [
            'left'    => __('Left (default)', 'sydeblog'),
            'center'  => __('Center', 'sydeblog'),
            'justify' => __('Justify', 'sydeblog'),
        ],
    ]);

    /* Container max width */
    $wp_customize->add_setting('container_max_width', [
        'default'           => 1500,
        'sanitize_callback' => 'sydeblog_sanitize_positive_int',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('container_max_width', [
        'label'    => __('Container Max Width', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'select',
        'choices'  => [
            '1100' => '1100px',
            '1200' => '1200px',
            '1300' => '1300px',
            '1400' => '1400px',
            '1500' => '1500px',
            '1600' => '1600px',
        ],
    ]);

    /* Typography: base size and line-height */
    $wp_customize->add_setting('base_font_size', [
        'default'           => 14,
        'sanitize_callback' => 'sydeblog_sanitize_positive_int',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('base_font_size', [
        'label'    => __('Base Font Size (px)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [ 'min' => 12, 'max' => 22, 'step' => 1 ],
    ]);

    $wp_customize->add_setting('body_line_height', [
        'default'           => 1.6,
        'sanitize_callback' => 'sydeblog_sanitize_number',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('body_line_height', [
        'label'    => __('Body Line Height', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [ 'min' => 1.1, 'max' => 2, 'step' => 0.05 ],
    ]);

    /* Heading sizes */
    $wp_customize->add_setting('h1_size', [ 'default' => 32, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('h1_size', [ 'label' => __('H1 Size (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 20, 'max' => 80, 'step' => 1 ] ]);

    $wp_customize->add_setting('h2_size', [ 'default' => 24, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('h2_size', [ 'label' => __('H2 Size (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 16, 'max' => 64, 'step' => 1 ] ]);

    $wp_customize->add_setting('h3_size', [ 'default' => 20, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('h3_size', [ 'label' => __('H3 Size (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 14, 'max' => 48, 'step' => 1 ] ]);

    /* Spacing */
    $wp_customize->add_setting('block_gap', [ 'default' => 24, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('block_gap', [ 'label' => __('Global Block Gap (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 8, 'max' => 72, 'step' => 1 ] ]);

    $wp_customize->add_setting('card_padding', [ 'default' => 24, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('card_padding', [ 'label' => __('Card & Block Padding (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 4, 'max' => 64, 'step' => 1 ] ]);

    /* Colors for headings and body */
    $wp_customize->add_setting('heading_color', [ 'default' => '#111111', 'sanitize_callback' => 'sydeblog_sanitize_hex_color', 'transport' => 'postMessage' ]);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'heading_color', [ 'label' => __('Heading Color', 'sydeblog'), 'section' => 'sydeblog_options', 'settings' => 'heading_color' ]));

    $wp_customize->add_setting('body_text_color', [ 'default' => '#1a1a1a', 'sanitize_callback' => 'sydeblog_sanitize_hex_color', 'transport' => 'postMessage' ]);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'body_text_color', [ 'label' => __('Body Text Color', 'sydeblog'), 'section' => 'sydeblog_options', 'settings' => 'body_text_color' ]));

    /* Heading font family */
    $wp_customize->add_setting('heading_font', [ 'default' => 'playfair', 'sanitize_callback' => 'sydeblog_sanitize_font_choice', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('heading_font', [ 'label' => __('Heading Font', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'playfair' => __('Playfair Display', 'sydeblog'), 'inter' => __('Inter', 'sydeblog'), 'system' => __('System', 'sydeblog') ] ]);

    /* Constrain hero content inside the container when using full-bleed hero */
    $wp_customize->add_setting('hero_constrain', [ 'default' => true, 'sanitize_callback' => 'wp_validate_boolean', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('hero_constrain', [ 'label' => __('Constrain Hero Content', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'checkbox' ]);

    /* Vertical offset for the post hero overlay (pixels from bottom on desktop) */
    $wp_customize->add_setting('post_hero_overlay_bottom', [
        'default'           => 36,
        'sanitize_callback' => 'sydeblog_sanitize_positive_int',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('post_hero_overlay_bottom', [
        'label'    => __('Post hero overlay vertical offset (px)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [ 'min' => 0, 'max' => 600, 'step' => 1 ],
    ]);

     /* -----------------------------
         Context-specific content width & alignment
         ----------------------------- */
     $wp_customize->add_setting('post_content_width', [ 'default' => 'wide', 'sanitize_callback' => 'sydeblog_sanitize_width', 'transport' => 'postMessage' ]);
     $wp_customize->add_control('post_content_width', [ 'label' => __('Post Content Width', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'narrow' => __('Narrow', 'sydeblog'), 'wide' => __('Wide', 'sydeblog'), 'full' => __('Full Width', 'sydeblog') ] ]);

     $wp_customize->add_setting('post_content_alignment', [ 'default' => 'left', 'sanitize_callback' => 'sydeblog_sanitize_alignment', 'transport' => 'postMessage' ]);
     $wp_customize->add_control('post_content_alignment', [ 'label' => __('Post Content Alignment', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'left' => __('Left', 'sydeblog'), 'center' => __('Center', 'sydeblog'), 'justify' => __('Justify', 'sydeblog') ] ]);

     $wp_customize->add_setting('homepage_content_width', [ 'default' => 'wide', 'sanitize_callback' => 'sydeblog_sanitize_width', 'transport' => 'postMessage' ]);
     $wp_customize->add_control('homepage_content_width', [ 'label' => __('Homepage Content Width', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'narrow' => __('Narrow', 'sydeblog'), 'wide' => __('Wide', 'sydeblog'), 'full' => __('Full Width', 'sydeblog') ] ]);

     $wp_customize->add_setting('homepage_content_alignment', [ 'default' => 'left', 'sanitize_callback' => 'sydeblog_sanitize_alignment', 'transport' => 'postMessage' ]);
     $wp_customize->add_control('homepage_content_alignment', [ 'label' => __('Homepage Content Alignment', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'left' => __('Left', 'sydeblog'), 'center' => __('Center', 'sydeblog'), 'justify' => __('Justify', 'sydeblog') ] ]);
        /* Homepage spacing controls: inner padding and grid gap for frontpage sections */
        $wp_customize->add_setting('homepage_inner_padding', [ 'default' => 24, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
        $wp_customize->add_control('homepage_inner_padding', [ 'label' => __('Homepage inner padding (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 0, 'max' => 200, 'step' => 1 ] ]);

        $wp_customize->add_setting('homepage_grid_gap', [ 'default' => 18, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
        $wp_customize->add_control('homepage_grid_gap', [ 'label' => __('Homepage grid gap (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 0, 'max' => 120, 'step' => 1 ] ]);

     $wp_customize->add_setting('sidebar_content_width', [ 'default' => 'wide', 'sanitize_callback' => 'sydeblog_sanitize_width', 'transport' => 'postMessage' ]);
     $wp_customize->add_control('sidebar_content_width', [ 'label' => __('Sidebar Width', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'narrow' => __('Narrow', 'sydeblog'), 'wide' => __('Wide', 'sydeblog'), 'full' => __('Full (wider)', 'sydeblog') ] ]);

     $wp_customize->add_setting('sidebar_content_alignment', [ 'default' => 'left', 'sanitize_callback' => 'sydeblog_sanitize_alignment', 'transport' => 'postMessage' ]);
     $wp_customize->add_control('sidebar_content_alignment', [ 'label' => __('Sidebar Content Alignment', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'left' => __('Left', 'sydeblog'), 'center' => __('Center', 'sydeblog'), 'justify' => __('Justify', 'sydeblog') ] ]);

    // Sidebar controls consolidated below (single registration block)

    /* ========================
       Sidebar controls
    ========================= */
    $wp_customize->add_setting('sidebar_show_featured', [
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ]);
    $wp_customize->add_control('sidebar_show_featured', [
        'label'    => __('Show Featured Posts (sidebar)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'checkbox',
    ]);

    $wp_customize->add_setting('sidebar_featured_count', [
        'default'           => 3,
        'sanitize_callback' => 'sydeblog_sanitize_positive_int',
        'transport'         => 'refresh',
    ]);
    $wp_customize->add_control('sidebar_featured_count', [
        'label'    => __('Featured posts count (sidebar)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [ 'min' => 1, 'max' => 10 ],
    ]);

    $wp_customize->add_setting('sidebar_trending_count', [
        'default'           => 5,
        'sanitize_callback' => 'sydeblog_sanitize_positive_int',
        'transport'         => 'refresh',
    ]);
    $wp_customize->add_control('sidebar_trending_count', [
        'label'    => __('Trending posts count (sidebar)', 'sydeblog'),
        'section'  => 'sydeblog_options',
        'type'     => 'number',
        'input_attrs' => [ 'min' => 1, 'max' => 12 ],
    ]);

    /* Sidebar image sizing and spacing */
    $wp_customize->add_setting('sidebar_featured_image_width', [ 'default' => 130, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('sidebar_featured_image_width', [ 'label' => __('Sidebar featured image width (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 40, 'max' => 600 ] ]);

    $wp_customize->add_setting('sidebar_featured_image_height', [ 'default' => 92, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('sidebar_featured_image_height', [ 'label' => __('Sidebar featured image height (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 40, 'max' => 600 ] ]);

    $wp_customize->add_setting('sidebar_trend_image_size', [ 'default' => 80, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('sidebar_trend_image_size', [ 'label' => __('Sidebar trending image size (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 24, 'max' => 200 ] ]);

    $wp_customize->add_setting('sidebar_title_size', [ 'default' => 16, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('sidebar_title_size', [ 'label' => __('Sidebar title size (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 12, 'max' => 28 ] ]);

    $wp_customize->add_setting('sidebar_card_gap', [ 'default' => 12, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('sidebar_card_gap', [ 'label' => __('Sidebar card gap (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 0, 'max' => 48 ] ]);

    // Additional sidebar controls: padding inside widgets and image fit option
    $wp_customize->add_setting('sidebar_card_padding', [ 'default' => 12, 'sanitize_callback' => 'sydeblog_sanitize_positive_int', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('sidebar_card_padding', [ 'label' => __('Sidebar Widget Padding (px)', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'number', 'input_attrs' => [ 'min' => 0, 'max' => 48, 'step' => 1 ] ]);

    $wp_customize->add_setting('sidebar_image_fit', [ 'default' => 'cover', 'sanitize_callback' => 'sydeblog_sanitize_image_fit', 'transport' => 'postMessage' ]);
    $wp_customize->add_control('sidebar_image_fit', [ 'label' => __('Sidebar Image Fit', 'sydeblog'), 'section' => 'sydeblog_options', 'type' => 'radio', 'choices' => [ 'cover' => __('Cover', 'sydeblog'), 'contain' => __('Contain', 'sydeblog') ] ]);
}

add_action('customize_register', 'sydeblog_customize');
