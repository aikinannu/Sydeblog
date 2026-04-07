<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <style id="critical-css">
    /* Critical CSS: compact header + hero (minimal, above-the-fold) */
    header.site-header{background:var(--gold);position:sticky;top:0;z-index:900;border-bottom:1px solid rgba(212,175,55,0.2);backdrop-filter:blur(12px)}
    .header-flex{display:flex;align-items:center;gap:18px;padding:12px 0}
    .logo img,.site-title{max-height:48px;font-size:1.9rem}
    .header-actions{display:flex;gap:10px;align-items:center}
    .primary-menu-wrapper{max-width:960px}
    .hero-carousel{position:relative;height:560px;margin-top:36px;overflow:hidden}
    .hero-slide{position:absolute;inset:0;opacity:0;transition:opacity .8s}
    .hero-slide.active{opacity:1}
    .hero-slide img{width:100%;height:100%;object-fit:cover}
    .hero-overlay{position:absolute;left:clamp(12px,4vw,32px);bottom:clamp(16px,4vw,40px);max-width:min(720px,calc(100% - 48px));color:#fff}
    @media(max-width:768px){.header-flex{padding:8px 12px}.logo img,.site-title{max-height:40px;font-size:1.2rem}.hero-carousel{height:420px;margin-top:24px}.primary-menu-wrapper{display:none}}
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
