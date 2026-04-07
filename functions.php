<?php
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/demo-import.php';
require get_template_directory() . '/inc/license.php';

function sydeblog_setup() {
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

    $primary_color = get_theme_mod('primary_color', '#0055ff');
    $button_color = get_theme_mod('button_color', '#FFD700');
    $footer_bg = get_theme_mod('footer_bg_color', '#111111');
    $footer_text = get_theme_mod('footer_text_color', '#ffffff');
    $accent_color = get_theme_mod('accent_color', '#00c6ff');
    $header_bg = get_theme_mod('header_bg_color', '#FFD700');
    $breaking_bg = get_theme_mod('breaking_bg_color', '#000000');
    $custom_css = ":root { --primary-color: {$primary_color}; --button-color: {$button_color}; --accent-color: {$accent_color}; --footer-bg: {$footer_bg}; --footer-text: {$footer_text}; --header-bg: {$header_bg}; --breaking-bg: {$breaking_bg}; }";
    wp_add_inline_style('main-style', $custom_css);

    // Scripts: prefer minified versions when available
    $theme_js_file = 'assets/js/theme' . $min_suffix . '.js';
    $progress_js_file = 'assets/js/progress' . $min_suffix . '.js';

    $theme_js_path = get_template_directory() . '/' . $theme_js_file;
    if (file_exists($theme_js_path)) {
        wp_enqueue_script('theme-js', get_template_directory_uri() . '/' . $theme_js_file, [], filemtime($theme_js_path), true);
    } else {
        $fallback_theme = get_template_directory() . '/assets/js/theme.js';
        wp_enqueue_script('theme-js', get_template_directory_uri() . '/assets/js/theme.js', [], filemtime($fallback_theme), true);
    }

    $progress_js_path = get_template_directory() . '/' . $progress_js_file;
    if (file_exists($progress_js_path)) {
        wp_enqueue_script('progress-js', get_template_directory_uri() . '/' . $progress_js_file, [], filemtime($progress_js_path), true);
    } else {
        $fallback_progress = get_template_directory() . '/assets/js/progress.js';
        wp_enqueue_script('progress-js', get_template_directory_uri() . '/assets/js/progress.js', [], filemtime($fallback_progress), true);
    }

    wp_localize_script('theme-js', 'theme_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('load_more_posts'),
        'signup_nonce' => wp_create_nonce('signup_nonce'),
    ]);
}
add_action('wp_enqueue_scripts', 'sydeblog_scripts');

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

    if ( $attachment_id && isset( $sydeblog_hero_image_id ) && $attachment_id === $sydeblog_hero_image_id ) {
        $attr['loading'] = 'eager';
        $attr['decoding'] = 'async';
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
    $defer_handles = array('theme-js', 'progress-js');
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

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post(); ?>
            <div class="card">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                <?php endif; ?>

                <div class="card-body">
                    <span class="post-meta"><?php echo get_the_date(); ?> · <?php echo sydeblog_read_time(get_the_content()); ?></span>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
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

