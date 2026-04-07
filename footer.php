<footer class="site-footer">
    <div class="container">
        <div class="footer-premium">
            <div class="footer-branding">
                <h2><?php bloginfo('name'); ?></h2>
                <p><?php echo esc_html(get_bloginfo('description')); ?></p>
                <div class="social-links">
                    <?php if ($facebook = get_theme_mod('facebook_url')) : ?>
                        <a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">📘</a>
                    <?php endif; ?>
                    <?php if ($instagram = get_theme_mod('instagram_url')) : ?>
                        <a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">📷</a>
                    <?php endif; ?>
                    <?php if ($twitter = get_theme_mod('twitter_url')) : ?>
                        <a href="<?php echo esc_url($twitter); ?>" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)">🐦</a>
                    <?php endif; ?>
                    <?php if ($tiktok = get_theme_mod('tiktok_url')) : ?>
                        <a href="<?php echo esc_url($tiktok); ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">🎵</a>
                    <?php endif; ?>
                    <?php if ($linkedin = get_theme_mod('linkedin_url')) : ?>
                        <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">💼</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-content">
                <div class="footer-widgets">
                    <?php for ($i = 1; $i <= 3; $i++) : ?>
                        <div class="footer-column">
                            <?php if (is_active_sidebar('footer-' . $i)) : ?>
                                <?php dynamic_sidebar('footer-' . $i); ?>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="footer-newsletter">
                    <h3><?php esc_html_e('Stay Updated', 'sydeblog'); ?></h3>
                    <p><?php esc_html_e('Get the latest posts delivered to your inbox.', 'sydeblog'); ?></p>
                    <form class="newsletter-form" action="#" method="post">
                        <input type="email" name="newsletter_email" placeholder="Enter your email" required>
                        <button type="submit"><?php esc_html_e('Subscribe', 'sydeblog'); ?></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="site-info">
            <div class="footer-menu">
                <?php if (has_nav_menu('footer')) : ?>
                    <?php wp_nav_menu([
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'footer-links',
                    ]); ?>
                <?php endif; ?>
            </div>
            <p>&copy; <?php echo date('Y'); ?> SydeBlog. All rights reserved.</p>
        </div>
    </div>

    <button id="backToTop" class="back-to-top" aria-label="Back to top">↑</button>
</footer>
</footer>

<!-- Login / Signup modal (used by theme JS) -->
<div id="loginModal" class="modal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal-content">
        <span class="close-modal" aria-label="<?php esc_attr_e('Close', 'sydeblog'); ?>">&times;</span>

        <div class="modal-tabs">
            <button class="tab-link active" data-tab="login"><?php esc_html_e('Login', 'sydeblog'); ?></button>
            <button class="tab-link" data-tab="signup"><?php esc_html_e('Sign up', 'sydeblog'); ?></button>
        </div>

        <div id="login-tab" class="tab-content active">
            <form id="loginform">
                <p>
                    <label><?php esc_html_e('Username or Email', 'sydeblog'); ?>
                        <input type="text" name="log" required>
                    </label>
                </p>
                <p>
                    <label><?php esc_html_e('Password', 'sydeblog'); ?>
                        <input type="password" name="pwd" required>
                    </label>
                </p>
                <p>
                    <button type="submit" class="btn"><?php esc_html_e('Login', 'sydeblog'); ?></button>
                </p>
            </form>
        </div>

        <div id="signup-tab" class="tab-content">
            <form id="signupForm">
                <p>
                    <label><?php esc_html_e('Username', 'sydeblog'); ?>
                        <input type="text" name="user_login" required>
                    </label>
                </p>
                <p>
                    <label><?php esc_html_e('Email', 'sydeblog'); ?>
                        <input type="email" name="user_email" required>
                    </label>
                </p>
                <p>
                    <button type="submit" class="btn"><?php esc_html_e('Sign up', 'sydeblog'); ?></button>
                </p>
            </form>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>