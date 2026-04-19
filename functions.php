<?php
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/demo-import.php';
require get_template_directory() . '/inc/license.php';

function sydeblog_setup() {
    /* Make theme available for translation */
    load_theme_textdomain('sydeblog', get_template_directory() . '/languages');

    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 100,
        'width'       => 400,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'navigation-widgets']);
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    // Enable classic editor styles to match frontend
    add_editor_style( 'style.css' );

        // Recommended supports for premium themes
        add_theme_support( 'custom-header', array(
            'width'         => 1600,
            'height'        => 600,
            'flex-width'    => true,
            'flex-height'   => true,
            'header-text'   => false,
        ) );

        add_theme_support( 'custom-background', array(
            'default-color' => 'faf9f6',
        ) );

    register_nav_menus([
        'primary' => __('Primary Menu', 'sydeblog'),
        'footer'  => __('Footer Menu', 'sydeblog'),
    ]);
}
add_action('after_setup_theme', 'sydeblog_setup');

function sydeblog_scripts() {
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;700&display=swap', [], null);

    // Prefer minified assets in production (when WP_DEBUG is false)
    $min_suffix = (defined('WP_DEBUG') && WP_DEBUG) ? '' : '.min';

    // Stylesheet: prefer style.min.css if present
    $style_file = 'style' . $min_suffix . '.css';
    $style_path = get_stylesheet_directory() . '/' . $style_file;
    if (file_exists($style_path)) {
        wp_enqueue_style('main-style', get_stylesheet_directory_uri() . '/' . $style_file, [], filemtime($style_path));
    } else {
        $fallback_path = get_stylesheet_directory() . '/style.css';
        wp_enqueue_style('main-style', get_stylesheet_uri(), [], filemtime($fallback_path));
    }

    // Sanitize color settings (fall back to safe defaults)
    $primary_color = sanitize_hex_color( get_theme_mod('primary_color', '#0055ff') ) ?: '#0055ff';
    $button_color  = sanitize_hex_color( get_theme_mod('button_color', '#FFD700') ) ?: '#FFD700';
    $footer_bg     = sanitize_hex_color( get_theme_mod('footer_bg_color', '#111111') ) ?: '#111111';
    $footer_text   = sanitize_hex_color( get_theme_mod('footer_text_color', '#ffffff') ) ?: '#ffffff';
    $accent_color  = sanitize_hex_color( get_theme_mod('accent_color', '#00c6ff') ) ?: '#00c6ff';
    $header_bg     = sanitize_hex_color( get_theme_mod('header_bg_color', '#FFD700') ) ?: '#FFD700';
    $breaking_bg   = sanitize_hex_color( get_theme_mod('breaking_bg_color', '#000000') ) ?: '#000000';

    // Additional layout and typography settings from Customizer
    $container_max   = intval( get_theme_mod( 'container_max_width', 1500 ) ) . 'px';
    $base_font_size  = floatval( get_theme_mod( 'base_font_size', 14 ) ) . 'px';
    $body_line_h     = floatval( get_theme_mod( 'body_line_height', 1.6 ) );
    $h1_size         = intval( get_theme_mod( 'h1_size', 32 ) ) . 'px';
    $h2_size         = intval( get_theme_mod( 'h2_size', 24 ) ) . 'px';
    $h3_size         = intval( get_theme_mod( 'h3_size', 20 ) ) . 'px';
    $block_gap       = intval( get_theme_mod( 'block_gap', 24 ) ) . 'px';
    $card_padding    = intval( get_theme_mod( 'card_padding', 24 ) ) . 'px';
    $heading_color   = sanitize_hex_color( get_theme_mod( 'heading_color', '#111111' ) ) ?: '#111111';
    $body_color      = sanitize_hex_color( get_theme_mod( 'body_text_color', '#1a1a1a' ) ) ?: '#1a1a1a';
    $heading_font_opt = get_theme_mod( 'heading_font', 'playfair' );
    switch ( $heading_font_opt ) {
        case 'inter':
            $heading_font_family = "'Inter', sans-serif";
            break;
        case 'system':
            $heading_font_family = "system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif";
            break;
        case 'playfair':
        default:
            $heading_font_family = "'Playfair Display', serif";
            break;
    }

    $hero_constrain = get_theme_mod( 'hero_constrain', true ) ? '1' : '0';

    // Sidebar sizing from Customizer (include newer controls added for block spacing, padding and image-fit)
    $sidebar_featured_w       = intval( get_theme_mod( 'sidebar_featured_image_width', 130 ) ) . 'px';
    $sidebar_featured_h       = intval( get_theme_mod( 'sidebar_featured_image_height', 92 ) ) . 'px';
    $sidebar_trend_size       = intval( get_theme_mod( 'sidebar_trend_image_size', 80 ) ) . 'px';
    $sidebar_title_size       = intval( get_theme_mod( 'sidebar_title_size', 16 ) ) . 'px';
    $sidebar_card_gap         = intval( get_theme_mod( 'sidebar_card_gap', 12 ) ) . 'px';
    $sidebar_card_padding     = intval( get_theme_mod( 'sidebar_card_padding', 12 ) ) . 'px';
    // support both possible trend/thumb keys and prefer explicit thumb size when present
    $sidebar_trend_thumb_size = intval( get_theme_mod( 'sidebar_trend_thumb_size', get_theme_mod( 'sidebar_trend_image_size', 80 ) ) ) . 'px';
    // image fit option (cover|contain)
    $sidebar_image_fit        = in_array( get_theme_mod( 'sidebar_image_fit', 'cover' ), array( 'cover', 'contain' ), true ) ? get_theme_mod( 'sidebar_image_fit', 'cover' ) : 'cover';

    // Vertical offset (px) for post hero overlay on desktop
    $post_hero_overlay_bottom = intval( get_theme_mod( 'post_hero_overlay_bottom', 36 ) ) . 'px';

    // Homepage spacing variables
    $homepage_inner_padding = intval( get_theme_mod( 'homepage_inner_padding', 24 ) ) . 'px';
    $homepage_grid_gap = intval( get_theme_mod( 'homepage_grid_gap', 18 ) ) . 'px';

    // Logo controls (size in px, and shape => border-radius)
    $logo_size = intval( get_theme_mod( 'logo_size', 64 ) ) . 'px';
    // Site title size (px)
    $site_title_size = intval( get_theme_mod( 'site_title_size', 28 ) ) . 'px';
    $logo_shape_opt = in_array( get_theme_mod( 'logo_shape', 'square' ), array( 'square', 'round' ), true ) ? get_theme_mod( 'logo_shape', 'square' ) : 'square';
    $logo_border_radius = ( 'round' === $logo_shape_opt ) ? '50%' : '0%';

    $custom_css = sprintf(
        ":root { --primary: %s; --primary-color: %s; --button-color: %s; --accent: %s; --accent-color: %s; --footer-bg: %s; --footer-text: %s; --header-bg: %s; --breaking-bg: %s; --container-max-width: %s; --base-font-size: %s; --body-line-height: %s; --h1-size: %s; --h2-size: %s; --h3-size: %s; --block-gap: %s; --card-padding: %s; --heading-color: %s; --body-color: %s; --heading-font-family: %s; --heading-font: %s; --hero-constrain: %s; --sidebar-featured-image-width: %s; --sidebar-featured-image-height: %s; --sidebar-trend-image-size: %s; --sidebar-trend-thumb-size: %s; --sidebar-title-size: %s; --sidebar-card-gap: %s; --sidebar-card-padding: %s; --sidebar-image-fit: %s; --post-hero-overlay-bottom: %s; --homepage-inner-padding: %s; --homepage-grid-gap: %s; --site-title-size: %s; --logo-size: %s; --logo-border-radius: %s; }",
        esc_attr( $primary_color ),
        esc_attr( $primary_color ),
        esc_attr( $button_color ),
        esc_attr( $accent_color ),
        esc_attr( $accent_color ),
        esc_attr( $footer_bg ),
        esc_attr( $footer_text ),
        esc_attr( $header_bg ),
        esc_attr( $breaking_bg ),
        esc_attr( $container_max ),
        esc_attr( $base_font_size ),
        esc_attr( $body_line_h ),
        esc_attr( $h1_size ),
        esc_attr( $h2_size ),
        esc_attr( $h3_size ),
        esc_attr( $block_gap ),
        esc_attr( $card_padding ),
        esc_attr( $heading_color ),
        esc_attr( $body_color ),
        $heading_font_family,
        $heading_font_family,
        esc_attr( $hero_constrain ),
        esc_attr( $sidebar_featured_w ),
        esc_attr( $sidebar_featured_h ),
        esc_attr( $sidebar_trend_size ),
        esc_attr( $sidebar_trend_thumb_size ),
        esc_attr( $sidebar_title_size ),
        esc_attr( $sidebar_card_gap ),
        esc_attr( $sidebar_card_padding ),
        esc_attr( $sidebar_image_fit ),
        esc_attr( $post_hero_overlay_bottom ),
        esc_attr( $homepage_inner_padding ),
        esc_attr( $homepage_grid_gap ),
        esc_attr( $site_title_size ),
        esc_attr( $logo_size ),
        esc_attr( $logo_border_radius )
    );
    wp_add_inline_style( 'main-style', $custom_css );

    // Scripts: prefer minified versions when available, but load non-minified if it's newer (helps development without rebuilding)
    $theme_js_min_path = get_stylesheet_directory() . '/assets/js/theme.min.js';
    $theme_js_src_path = get_stylesheet_directory() . '/assets/js/theme.js';

    if ( file_exists( $theme_js_min_path ) && file_exists( $theme_js_src_path ) ) {
        // prefer the non-minified source when it's newer than the minified build
        if ( filemtime( $theme_js_src_path ) > filemtime( $theme_js_min_path ) ) {
            $chosen_uri = get_stylesheet_directory_uri() . '/assets/js/theme.js';
            $chosen_path = $theme_js_src_path;
        } else {
            $chosen_uri = get_stylesheet_directory_uri() . '/assets/js/theme.min.js';
            $chosen_path = $theme_js_min_path;
        }
    } elseif ( file_exists( $theme_js_min_path ) ) {
        $chosen_uri = get_stylesheet_directory_uri() . '/assets/js/theme.min.js';
        $chosen_path = $theme_js_min_path;
    } elseif ( file_exists( $theme_js_src_path ) ) {
        $chosen_uri = get_stylesheet_directory_uri() . '/assets/js/theme.js';
        $chosen_path = $theme_js_src_path;
    } else {
        $chosen_uri = '';
        $chosen_path = '';
    }

    if ( $chosen_uri ) {
        wp_enqueue_script( 'theme-js', $chosen_uri, [], file_exists( $chosen_path ) ? filemtime( $chosen_path ) : null, true );
    }

    wp_localize_script('theme-js', 'theme_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('load_more_posts'),
        'signup_nonce' => wp_create_nonce('signup_nonce'),
    ]);

        // Enqueue comment-reply when needed for threaded comments
        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
            wp_enqueue_script( 'comment-reply' );
        }
}
add_action('wp_enqueue_scripts', 'sydeblog_scripts');

/**
 * Add saved layout and alignment as body classes so CSS can target them.
 */
function sydeblog_body_layout_classes( $classes ) {
    $layout = get_theme_mod( 'page_layout', 'boxed' );
    $align  = get_theme_mod( 'content_alignment', 'left' );
    $classes[] = 'layout-' . sanitize_html_class( $layout );
    $classes[] = 'content-align-' . sanitize_html_class( $align );
    // Context-specific width & alignment classes
    $post_width = get_theme_mod( 'post_content_width', 'wide' );
    $post_align = get_theme_mod( 'post_content_alignment', 'left' );
    $home_width = get_theme_mod( 'homepage_content_width', 'wide' );
    $home_align = get_theme_mod( 'homepage_content_alignment', 'left' );
    $sidebar_width = get_theme_mod( 'sidebar_content_width', 'wide' );
    $sidebar_align = get_theme_mod( 'sidebar_content_alignment', 'left' );

    if ( is_singular( 'post' ) || is_single() ) {
        $classes[] = 'post-width-' . sanitize_html_class( $post_width );
        $classes[] = 'post-content-align-' . sanitize_html_class( $post_align );
    }

    if ( is_front_page() || is_home() ) {
        $classes[] = 'home-width-' . sanitize_html_class( $home_width );
        $classes[] = 'home-content-align-' . sanitize_html_class( $home_align );
    }

    // Sidebar controls apply globally so templates and CSS can target them
    $classes[] = 'sidebar-width-' . sanitize_html_class( $sidebar_width );
    $classes[] = 'sidebar-content-align-' . sanitize_html_class( $sidebar_align );
    return $classes;
}
add_filter( 'body_class', 'sydeblog_body_layout_classes' );

/**
 * Enqueue Customizer preview JavaScript for live updates.
 */
function sydeblog_customizer_preview() {
    $handle = 'sydeblog-customizer';
    $src = get_stylesheet_directory_uri() . '/assets/js/customizer.js';
    $path = get_stylesheet_directory() . '/assets/js/customizer.js';
    if ( file_exists( $path ) ) {
        wp_enqueue_script( $handle, $src, array( 'customize-preview' ), filemtime( $path ), true );
    }
}
add_action( 'customize_preview_init', 'sydeblog_customizer_preview' );
/**
 * Conditionally disable comments site-wide depending on the Customizer setting.
 */
function sydeblog_comments_setup() {
    $enabled = get_theme_mod( 'enable_comments', false );
    if ( ! $enabled ) {
        add_filter('comments_open', '__return_false', 20, 2);
        add_filter('pings_open', '__return_false', 20, 2);
        add_filter('get_comments_number', 'sydeblog_disable_comments_number', 20, 2);
        add_filter('comments_array', '__return_empty_array', 10, 2);
    }
}
add_action( 'after_setup_theme', 'sydeblog_comments_setup' );

/**
 * Register light block styles and patterns for a premium experience.
 */
function sydeblog_register_block_assets() {
    // Block styles
    if ( function_exists( 'register_block_style' ) ) {
        register_block_style( 'core/button', array(
            'name'         => 'sydeblog-squared',
            'label'        => __( 'Squared', 'sydeblog' ),
            'inline_style' => '.wp-block-button.is-style-sydeblog-squared .wp-block-button__link{border-radius:6px;padding:12px 22px;background:var(--button-color);color:#111;font-weight:600}',
        ) );
    }

    // Block patterns
    if ( function_exists( 'register_block_pattern' ) ) {
        register_block_pattern( 'sydeblog/hero', array(
            'title'       => __( 'Hero: Featured Story', 'sydeblog' ),
            'categories'  => array( 'cover' ),
            'content'     => '<!-- wp:group {"align":"full","className":"sydeblog-hero-pattern"} --><div class="wp-block-group sydeblog-hero-pattern"><!-- wp:heading --><h2>Featured Story</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Write a brief summary here.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
        ) );

        register_block_pattern( 'sydeblog/featured-grid', array(
            'title'       => __( 'Featured Grid', 'sydeblog' ),
            'categories'  => array( 'columns' ),
            'content'     => '<!-- wp:columns --><!-- wp:column --><!-- /wp:column --><!-- wp:column --><!-- /wp:column --><!-- /wp:columns -->',
        ) );
    }
}
add_action( 'init', 'sydeblog_register_block_assets' );

/**
 * Output resource hints for external font providers.
 */
function sydeblog_resource_hints() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action('wp_head', 'sydeblog_resource_hints', 1);

/**
 * Preload the front-page hero image and expose its attachment ID for lazy-loading controls.
 */
function sydeblog_preload_hero_image() {
    if ( ! is_front_page() ) {
        return;
    }
    // Preload a single hero image if present (avoid running through multiple posts)
    $hero = new WP_Query( array( 'posts_per_page' => 1 ) );
    if ( $hero->have_posts() ) {
        $hero->the_post();
        $thumb_id = get_post_thumbnail_id();
        if ( $thumb_id ) {
            $src = wp_get_attachment_image_url( $thumb_id, 'large' );
            if ( $src ) {
                global $sydeblog_hero_image_id;
                $sydeblog_hero_image_id = intval( $thumb_id );
                echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '">' . "\n";
            }
        }
        wp_reset_postdata();
    }
}
add_action( 'wp_head', 'sydeblog_preload_hero_image', 2 );

/**
 * Add native lazy-loading by default, but keep the preloaded hero image eager.
 */
function sydeblog_image_attributes( $attr, $attachment, $size ) {
    if ( is_admin() ) {
        return $attr;
    }
    global $sydeblog_hero_image_id;
    $attachment_id = 0;
    if ( is_object( $attachment ) && isset( $attachment->ID ) ) {
        $attachment_id = intval( $attachment->ID );
    } elseif ( is_array( $attachment ) && isset( $attachment['ID'] ) ) {
        $attachment_id = intval( $attachment['ID'] );
    } elseif ( is_int( $attachment ) ) {
        $attachment_id = intval( $attachment );
    }
    // Ensure width/height attributes are present (helps avoid layout shift)
    if ( $attachment_id ) {
        $img_src = wp_get_attachment_image_src( $attachment_id, $size );
        if ( $img_src ) {
            if ( empty( $attr['width'] ) ) {
                $attr['width'] = $img_src[1];
            }
            if ( empty( $attr['height'] ) ) {
                $attr['height'] = $img_src[2];
            }
        }

        // Populate alt from attachment meta when not provided
        if ( empty( $attr['alt'] ) ) {
            $alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
            if ( $alt ) {
                $attr['alt'] = $alt;
            }
        }
    }

    // Keep the preloaded hero image eager and mark it high priority for browsers
    if ( $attachment_id && isset( $sydeblog_hero_image_id ) && $attachment_id === $sydeblog_hero_image_id ) {
        $attr['loading'] = 'eager';
        $attr['decoding'] = 'async';
        $attr['fetchpriority'] = 'high';
    } else {
        if ( empty( $attr['loading'] ) ) {
            $attr['loading'] = 'lazy';
        }
        if ( empty( $attr['decoding'] ) ) {
            $attr['decoding'] = 'async';
        }
    }

    return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'sydeblog_image_attributes', 10, 3 );

/**
 * Add `defer` attribute to selected front-end scripts for performance.
 */
function sydeblog_add_defer_attribute($tag, $handle, $src) {
    if (is_admin()) {
        return $tag;
    }
    $defer_handles = array('theme-js');
    if (in_array($handle, $defer_handles, true)) {
        return '<script src="' . esc_url($src) . '" defer></script>' . "\n";
    }
    return $tag;
}
add_filter('script_loader_tag', 'sydeblog_add_defer_attribute', 10, 3);

function sydeblog_widgets() {
    register_sidebar([
        'name'          => __('Main Sidebar', 'sydeblog'),
        'id'            => 'sidebar-1',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ]);

    register_sidebar([
        'name'          => __('Ad Area', 'sydeblog'),
        'id'            => 'ad-area',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ]);

    register_sidebar([
        'name'          => __('Footer Column 1', 'sydeblog'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Footer Column 2', 'sydeblog'),
        'id'            => 'footer-2',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Footer Column 3', 'sydeblog'),
        'id'            => 'footer-3',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'sydeblog_widgets');

function sydeblog_load_more() {
    if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'load_more_posts' ) ) {
        wp_die();
    }

    $paged = isset($_POST['page']) ? max(1, intval($_POST['page'])) : 1;

    $query = new WP_Query([
        'posts_per_page' => 6,
        'paged'          => $paged,
    ]);

    if ( $query->have_posts() ) :
        while ( $query->have_posts() ) : $query->the_post(); ?>
            <div class="card">
                <?php if ( has_post_thumbnail() ) :
                    $thumb_id = get_post_thumbnail_id();
                    echo '<a href="' . esc_url( get_permalink() ) . '">';
                    echo wp_get_attachment_image( $thumb_id, 'medium', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
                    echo '</a>';
                endif; ?>

                <div class="card-body">
                    <span class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( sydeblog_read_time( get_the_content() ) ); ?></span>
                    <h3><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
                </div>
            </div>
        <?php endwhile;
    endif;

    wp_reset_postdata();
    wp_die();
}
add_action('wp_ajax_load_more', 'sydeblog_load_more');
add_action('wp_ajax_nopriv_load_more', 'sydeblog_load_more');

function sydeblog_insert_ads($content) {
    if (is_single() && !is_admin()) {
        $ad_code = get_theme_mod('ad_code', '');
        $ad_after = get_theme_mod('ad_after_paragraph', 3);
        if (!empty($ad_code)) {
            $content = preg_replace('/<\/p>/', '</p>' . $ad_code, $content, $ad_after);
        }
    }
    return $content;
}
add_filter('the_content', 'sydeblog_insert_ads');

function set_post_views($postID) {
    $count = get_post_meta($postID, 'post_views', true);
    if ($count == '') {
        $count = 0;
        add_post_meta($postID, 'post_views', '0');
    } else {
        $count++;
        update_post_meta($postID, 'post_views', $count);
    }
}
add_action('wp_head', function() {
    if (is_single()) {
        global $post;
        set_post_views($post->ID);
    }
});

function sydeblog_signup() {
    if (!wp_verify_nonce($_POST['nonce'], 'signup_nonce')) {
        wp_die('Security check failed');
    }

    $user_login = sanitize_user($_POST['user_login']);
    $user_email = sanitize_email($_POST['user_email']);

    if (username_exists($user_login) || email_exists($user_email)) {
        wp_die('User already exists');
    }

    $user_id = wp_create_user($user_login, wp_generate_password(), $user_email);
    if (is_wp_error($user_id)) {
        wp_die('Registration failed');
    }

    wp_die('Registration successful');
}
add_action('wp_ajax_signup', 'sydeblog_signup');
add_action('wp_ajax_nopriv_signup', 'sydeblog_signup');

function sydeblog_read_time($content = '') {
    $word_count = str_word_count(strip_tags($content));
    $minutes = max(1, ceil($word_count / 200));
    return sprintf(_n('%s min read', '%s mins read', $minutes, 'sydeblog'), $minutes);
}

/*
 * Disable comments site-wide for premium layout: hide forms and counts.
 */
function sydeblog_disable_comments_number($count) {
    return 0;
}
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);
add_filter('get_comments_number', 'sydeblog_disable_comments_number', 20, 2);
add_filter('comments_array', '__return_empty_array', 10, 2);

/**
 * Prefer the GD image editor where available to avoid cropping errors
 * seen on some environments (notably certain Imagick builds on Windows/XAMPP).
 *
 * WP will try editors in the order returned by this filter.
 */
function sydeblog_prefer_gd_image_editor( $editors ) {
    $preferred = array();
    if ( in_array( 'WP_Image_Editor_GD', $editors, true ) ) {
        $preferred[] = 'WP_Image_Editor_GD';
    }
    if ( in_array( 'WP_Image_Editor_Imagick', $editors, true ) ) {
        $preferred[] = 'WP_Image_Editor_Imagick';
    }
    // Append any remaining editors to preserve fallback order
    foreach ( $editors as $ed ) {
        if ( ! in_array( $ed, $preferred, true ) ) {
            $preferred[] = $ed;
        }
    }
    return $preferred;
}
add_filter( 'wp_image_editors', 'sydeblog_prefer_gd_image_editor' );

/**
 * Admin notice to surface image-editor availability and quick fixes when cropping fails.
 */
function sydeblog_image_editor_health_check_admin_notice() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // Only show on Customize and Media pages to avoid noise
    $screen = get_current_screen();
    if ( ! $screen ) {
        return;
    }
    $show_on = array( 'customize', 'upload' );
    $short = $screen->base;
    if ( ! in_array( $short, $show_on, true ) && ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $has_gd = extension_loaded( 'gd' ) || function_exists( 'gd_info' );
    $has_imagick = extension_loaded( 'imagick' ) || class_exists( 'Imagick' );
    $upload_dir = wp_upload_dir();
    $upload_basedir = ! empty( $upload_dir['basedir'] ) ? $upload_dir['basedir'] : '';
    $writable_uploads = $upload_basedir && is_writable( $upload_basedir );

    $editors = apply_filters( 'wp_image_editors', array( 'WP_Image_Editor_Imagick', 'WP_Image_Editor_GD' ) );

    $problems = array();
    if ( ! $has_gd && ! $has_imagick ) {
        $problems[] = __( 'No supported PHP image editor extension was detected (GD or Imagick).', 'sydeblog' );
    } else {
        if ( ! $has_gd ) {
            $problems[] = __( 'PHP GD extension is not available. GD is recommended for local XAMPP/Windows setups.', 'sydeblog' );
        }
        if ( ! $has_imagick ) {
            $problems[] = __( 'PHP Imagick extension is not available. Imagick is optional but useful on some servers.', 'sydeblog' );
        }
    }
    if ( $upload_basedir && ! $writable_uploads ) {
        $problems[] = sprintf( __( 'The uploads directory is not writable: %s', 'sydeblog' ), esc_html( $upload_basedir ) );
    }

    if ( empty( $problems ) ) {
        return; // nothing to show
    }

    $nonce = wp_create_nonce( 'sydeblog_test' );

    echo '<div class="notice notice-error is-dismissible">';
    echo '<p><strong>' . esc_html__( 'Image editor health check', 'sydeblog' ) . '</strong></p>';
    echo '<ul>';
    foreach ( $problems as $p ) {
        echo '<li>' . esc_html( $p ) . '</li>';
    }
    echo '</ul>';
    echo '<p>' . esc_html__( 'Recommended actions:', 'sydeblog' ) . '</p>';
    echo '<ol>';
    echo '<li>' . esc_html__( 'If you run the site locally with XAMPP, enable GD in php.ini (uncomment or add extension=gd or extension=php_gd2.dll) then restart Apache.', 'sydeblog' ) . '</li>';
    echo '<li>' . esc_html__( 'Ensure the folder wp-content/uploads is writable by the webserver.', 'sydeblog' ) . '</li>';
    echo '<li>' . esc_html__( 'Use Tools → Site Health for more diagnostics.', 'sydeblog' ) . '</li>';
    echo '</ol>';

    // Quick test button (AJAX) to attempt a programmatic crop using the available image editor
    echo '<p><a href="#" id="sydeblog-run-image-test" class="button">' . esc_html__( 'Run image-editor test', 'sydeblog' ) . '</a> ';
    echo '<a class="button" href="' . esc_url( admin_url( 'customize.php' ) ) . '">' . esc_html__( 'Retry cropping in Customizer', 'sydeblog' ) . '</a> ';
    echo '<a class="button" href="' . esc_url( admin_url( 'site-health.php' ) ) . '">' . esc_html__( 'Open Site Health', 'sydeblog' ) . '</a></p>';

    // Inline JS to call the AJAX test (localized strings)
    $img_test_run_text = esc_js( __( 'Run image-editor test', 'sydeblog' ) );
    $img_test_running_text = esc_js( __( 'Running test…', 'sydeblog' ) );
    $img_test_passed_text = esc_js( __( 'Image editor test passed: ', 'sydeblog' ) );
    $img_test_unknown_text = esc_js( __( 'unknown', 'sydeblog' ) );
    $img_test_failed_text = esc_js( __( 'Test failed: ', 'sydeblog' ) );
    $img_test_request_failed_text = esc_js( __( 'Request failed: ', 'sydeblog' ) );

    echo '<script>document.addEventListener("DOMContentLoaded",function(){var btn=document.getElementById("sydeblog-run-image-test");if(!btn)return;btn.addEventListener("click",function(e){e.preventDefault();btn.textContent="' . $img_test_running_text . '";btn.disabled=true;fetch("' . esc_url( admin_url( 'admin-ajax.php' ) ) . '?action=sydeblog_test_image_editor",{method:"POST",headers:{"Content-Type":"application/x-www-form-urlencoded"},body:"nonce=' . esc_js( $nonce ) . '"}).then(function(r){return r.json()}).then(function(data){if(data.success){alert("' . $img_test_passed_text . '" + (data.data.editor || "' . $img_test_unknown_text . '"));}else{alert("' . $img_test_failed_text . '" + (data.data && data.data.message ? data.data.message : JSON.stringify(data)));}btn.textContent="' . $img_test_run_text . '";btn.disabled=false}).catch(function(err){alert("' . $img_test_request_failed_text . '" + err);btn.textContent="' . $img_test_run_text . '";btn.disabled=false});});});</script>';

    echo '</div>';
}
add_action( 'admin_notices', 'sydeblog_image_editor_health_check_admin_notice' );

/**
 * AJAX handler to programmatically test the configured image editor by creating
 * a tiny image and attempting a resize/save. Returns JSON.
 */
function sydeblog_test_image_editor() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => 'permission' ) );
    }
    check_ajax_referer( 'sydeblog_test', 'nonce' );

    $upload = wp_upload_dir();
    $basedir = isset( $upload['basedir'] ) ? $upload['basedir'] : sys_get_temp_dir();
    $tmpdir = trailingslashit( $basedir ) . 'sydeblog-tests';
    if ( ! wp_mkdir_p( $tmpdir ) ) {
        $tmpdir = sys_get_temp_dir();
    }

    $src = $tmpdir . DIRECTORY_SEPARATOR . 'sydeblog-test-' . time() . '.jpg';
    $cropped = $tmpdir . DIRECTORY_SEPARATOR . 'sydeblog-test-cropped-' . time() . '.jpg';

    // Create a tiny test image using GD if available
    if ( function_exists( 'imagecreatetruecolor' ) && function_exists( 'imagejpeg' ) ) {
        $img = imagecreatetruecolor( 80, 80 );
        $bg = imagecolorallocate( $img, 200, 120, 60 );
        imagefill( $img, 0, 0, $bg );
        imagejpeg( $img, $src, 85 );
        imagedestroy( $img );
    } else {
        wp_send_json_error( array( 'message' => 'GD functions are not available to create a test image.' ) );
    }

    if ( ! file_exists( $src ) ) {
        wp_send_json_error( array( 'message' => 'Could not write test image to disk.' ) );
    }

    $editor = wp_get_image_editor( $src );
    if ( is_wp_error( $editor ) ) {
        wp_send_json_error( array( 'message' => 'wp_get_image_editor failed: ' . $editor->get_error_message() ) );
    }

    $res = $editor->resize( 32, 32, true );
    if ( is_wp_error( $res ) ) {
        wp_send_json_error( array( 'message' => 'Resize failed: ' . $res->get_error_message() ) );
    }

    $save = $editor->save( $cropped );
    if ( is_wp_error( $save ) ) {
        wp_send_json_error( array( 'message' => 'Save failed: ' . $save->get_error_message() ) );
    }

    // Cleanup generated files (best-effort)
    @unlink( $src );
    @unlink( $cropped );

    wp_send_json_success( array( 'message' => 'ok', 'editor' => get_class( $editor ) ) );
}
add_action( 'wp_ajax_sydeblog_test_image_editor', 'sydeblog_test_image_editor' );

