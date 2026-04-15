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

        <!-- ================= NAVIGATION ================= -->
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

    </div>

</header>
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