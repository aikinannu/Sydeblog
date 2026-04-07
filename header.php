<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e('Skip to content', 'sydeblog'); ?></a>

<?php if ( get_theme_mod('enable_progress_bar', true) ) : ?>
    <div id="readingProgress"></div>
<?php endif; ?>

<header class="site-header">
    <div class="desktop-header container header-flex">
        <div class="branding-area">
            <div class="logo">
                <?php if ( function_exists('the_custom_logo') && has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php elseif ( $logo = get_theme_mod('site_logo') ) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?php echo esc_url($logo); ?>" alt="<?php bloginfo('name'); ?>">
                    </a>
                <?php else : ?>
                    <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
                <?php endif; ?>
            </div>
            <p class="site-tagline"><?php bloginfo('description'); ?></p>
        </div>

            <!-- Mobile header removed to avoid duplicate branding and icon; primary menu is horizontally scrollable on small screens -->
            <div class="primary-menu-wrapper">
                <nav id="primaryMenu" class="primary-nav" aria-label="<?php esc_attr_e('Primary navigation', 'sydeblog'); ?>">
                    <?php if (has_nav_menu('primary')) : ?>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'container' => false,
                            'menu_class' => 'primary-menu'
                        ));
                        ?>
                    <?php else : ?>
                        <ul class="primary-menu">
                            <li><a href="#">Real Estate</a></li>
                            <li><a href="#">Architecture</a></li>
                            <li><a href="#">Fashion Design</a></li>
                            <li><a href="#">Graphic Design</a></li>
                            <li><a href="#">Trading</a></li>
                            <li><a href="#">Marketing &amp; Commercial</a></li>
                        </ul>
                    <?php endif; ?>
                </nav>
            </div>
    </div>
</header>
