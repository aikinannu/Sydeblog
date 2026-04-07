<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <style>
    /* Inline overrides to ensure updated accessibility/layout fixes load after enqueued styles */
    header.site-header, .site-footer { position: relative; left: 50%; right: 50%; margin-left: -50vw; margin-right: -50vw; width: 100vw; box-sizing: border-box; padding-left: 24px; padding-right: 24px; }
    .hero-overlay .hero-label, .featured-content > .hero-label { background-color: rgba(0,0,0,0.98) !important; color: #ffffff !important; mix-blend-mode: normal !important; position: relative !important; z-index: 60 !important; display: inline-block !important; }
    #mobileLoginBtn { background-color: #0b0b0b !important; background-image: none !important; color: #ffffff !important; border: none !important; position: relative !important; z-index: 1200 !important; }
    @media (max-width: 900px) { .main-grid { grid-template-columns: 1fr !important; margin: 24px 0 !important; gap: 24px !important; } .sidebar { position: static !important; top: auto !important; max-width: none !important; width: 100% !important; margin: 0 !important; } .container { padding-left: 12px !important; padding-right: 12px !important; } }
    .widget.featured-posts .featured-card { display: flex !important; gap: 12px !important; align-items: flex-start !important; min-height: auto !important; padding: 10px 0 !important; border-bottom: 1px solid rgba(31,41,55,0.06) !important; background: transparent !important; }
    .widget.featured-posts .featured-card a img, .widget.featured-posts .featured-card img { width: 88px !important; height: 88px !important; object-fit: cover !important; border-radius: 8px !important; min-width: 88px !important; }
    .widget.featured-posts .featured-card h4 { margin: 0 !important; font-size: 1rem !important; line-height: 1.2 !important; font-weight: 600 !important; }
    </style>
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
                <div class="primary-menu-wrapper nav">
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

                <div class="header-actions">
                    <button id="mobileMenuToggle" class="icon-btn" aria-label="<?php esc_attr_e('Open menu', 'sydeblog'); ?>" aria-expanded="false">
                        <svg width="20" height="14" viewBox="0 0 20 14" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="20" height="2" y="0" rx="1"/><rect width="20" height="2" y="6" rx="1"/><rect width="20" height="2" y="12" rx="1"/></svg>
                    </button>

                    <button id="mobileSearchToggle" class="icon-btn" aria-label="<?php esc_attr_e('Open search', 'sydeblog'); ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="11" cy="11" r="6" stroke-width="2" fill="none"/><path d="M21 21l-4.35-4.35" stroke-width="2" fill="none"/></svg>
                    </button>

                    <button id="mobileUserToggle" class="icon-btn" aria-label="<?php esc_attr_e('Account', 'sydeblog'); ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6" fill="none" stroke-width="1.2"/></svg>
                    </button>

                    <button id="mobileLoginBtn" class="login-btn mobile-only" aria-label="<?php esc_attr_e('Login', 'sydeblog'); ?>"><?php esc_html_e('Login', 'sydeblog'); ?></button>
                    <button id="mobileSignupBtn" class="signup-btn mobile-only" aria-label="<?php esc_attr_e('Sign up', 'sydeblog'); ?>"><?php esc_html_e('Sign up', 'sydeblog'); ?></button>

                    <button id="loginBtn" class="login-btn desktop-only" aria-label="<?php esc_attr_e('Login', 'sydeblog'); ?>"><?php esc_html_e('Login', 'sydeblog'); ?></button>
                    <button id="signupBtn" class="signup-btn desktop-only" aria-label="<?php esc_attr_e('Sign up', 'sydeblog'); ?>"><?php esc_html_e('Sign up', 'sydeblog'); ?></button>
                </div>

    <!-- Mobile overlays used by JS: menu, search, and user/account -->
    <div id="mobileMenuOverlay" class="mobile-overlay" aria-hidden="true">
        <div class="mobile-overlay-inner">
            <button id="mobileMenuClose" class="overlay-close" aria-label="<?php esc_attr_e('Close menu', 'sydeblog'); ?>">&times;</button>
            <?php if (has_nav_menu('primary')) : ?>
                <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'menu_class' => 'mobile-menu-items')); ?>
            <?php else : ?>
                <ul class="mobile-menu-items">
                    <li><a href="#">Real Estate</a></li>
                    <li><a href="#">Architecture</a></li>
                    <li><a href="#">Fashion Design</a></li>
                    <li><a href="#">Graphic Design</a></li>
                    <li><a href="#">Trading</a></li>
                    <li><a href="#">Marketing &amp; Commercial</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div id="mobileSearchOverlay" class="mobile-overlay search-overlay" aria-hidden="true">
        <div class="mobile-overlay-inner">
            <button id="mobileSearchClose" class="overlay-close" aria-label="<?php esc_attr_e('Close search', 'sydeblog'); ?>">&times;</button>
            <div class="search-form-container">
                <div class="search-bar">
                    <?php get_search_form(); ?>
                </div>
            </div>
        </div>
    </div>

    <div id="mobileUserOverlay" class="mobile-overlay user-overlay" aria-hidden="true">
        <div class="mobile-overlay-inner">
            <button id="mobileUserClose" class="overlay-close" aria-label="<?php esc_attr_e('Close account', 'sydeblog'); ?>">&times;</button>
            <div class="mobile-user-actions">
                <button id="mobileLoginBtnInner" class="btn" onclick="document.getElementById('loginBtn').click();"><?php esc_html_e('Login', 'sydeblog'); ?></button>
                <a href="<?php echo esc_url(wp_registration_url()); ?>" class="btn" style="margin-left:12px"><?php esc_html_e('Sign up', 'sydeblog'); ?></a>
            </div>
        </div>
    </div>
    </div>
</header>
