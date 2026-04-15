<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e('Skip to content', 'sydeblog'); ?></a>

<?php if ( get_theme_mod('enable_progress_bar', true) ) : ?>
    <div id="readingProgress" aria-hidden="true"></div>
<?php endif; ?>

<header class="site-header full-bleed" role="banner">
    <div class="container header-flex">

        <!-- ================= LOGO / BRAND ================= -->
        <div class="branding-area">
            <div class="logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php endif; ?>
            </div>

            <div class="brand-text">
                <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
                </a>
                <?php if ( get_bloginfo( 'description' ) ) : ?>
                    <p class="site-tagline"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= NAVIGATION (right side) ================= -->
        <div class="header-right">
            <nav class="nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'sydeblog' ); ?>">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'primary-menu',
                    'fallback_cb'    => false,
                ] );
            }
            ?>
            </nav>

            <div class="header-controls">
                <button id="mobileMenuToggle" class="mobile-menu-toggle header-controls-toggle" aria-expanded="false" aria-controls="mobileMenuOverlay" aria-label="<?php echo esc_attr_x( 'Open menu', 'aria label', 'sydeblog' ); ?>">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
        </div>

    </div>

</header>
<!-- Mobile menu overlay (fullscreen on narrow viewports) -->
<div id="mobileMenuOverlay" class="mobile-overlay" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="mobile-menu" role="document">
        <button id="mobileMenuClose" class="mobile-menu-close" aria-label="<?php echo esc_attr_x( 'Close menu', 'aria label', 'sydeblog' ); ?>">&times;</button>
        <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'mobile-primary-menu',
                    'fallback_cb'    => false,
                ] );
            }
        ?>
    </div>
</div>
<script>
(function(){
    function setHeaderHeight(){
        var header = document.querySelector('.site-header');
        if(!header) return;
        var h = header.offsetHeight || 64;
        document.documentElement.style.setProperty('--site-header-height', h + 'px');
    }
    // run on load and resize/orientation changes so mobile/tablet header sizes are accurate
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setHeaderHeight);
    } else {
        setHeaderHeight();
    }
    window.addEventListener('resize', setHeaderHeight);
    window.addEventListener('orientationchange', setHeaderHeight);
})();
</script>