<footer class="site-footer full-bleed">
    <div class="container">
        <div class="footer-premium">
            <div class="footer-branding">
                <h2><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
                <p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
                <div class="social-links">
                    <?php if ($facebook = get_theme_mod('facebook_url')) : ?>
                        <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'Facebook', 'sydeblog' ); ?>">📘</a>
                    <?php endif; ?>
                    <?php if ($instagram = get_theme_mod('instagram_url')) : ?>
                        <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'Instagram', 'sydeblog' ); ?>">📷</a>
                    <?php endif; ?>
                    <?php if ($twitter = get_theme_mod('twitter_url')) : ?>
                        <a href="<?php echo esc_url( $twitter ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'X (Twitter)', 'sydeblog' ); ?>">🐦</a>
                    <?php endif; ?>
                    <?php if ($tiktok = get_theme_mod('tiktok_url')) : ?>
                        <a href="<?php echo esc_url( $tiktok ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'TikTok', 'sydeblog' ); ?>">🎵</a>
                    <?php endif; ?>
                    <?php if ($linkedin = get_theme_mod('linkedin_url')) : ?>
                        <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr__( 'LinkedIn', 'sydeblog' ); ?>">💼</a>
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
                        <label class="screen-reader-text" for="newsletter_email"><?php esc_html_e('Email address', 'sydeblog'); ?></label>
                        <input id="newsletter_email" type="email" name="newsletter_email" placeholder="<?php echo esc_attr_x('Enter your email', 'placeholder', 'sydeblog'); ?>" required>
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
            <?php $copyright = get_theme_mod( 'copyright_text', '' ); ?>
            <?php if ( $copyright ) : ?>
                <p><?php echo wp_kses_post( $copyright ); ?></p>
            <?php else : ?>
                <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e('All rights reserved.', 'sydeblog'); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <button id="backToTop" class="back-to-top" aria-label="<?php echo esc_attr__( 'Back to top', 'sydeblog' ); ?>">↑</button>
</footer>

    <?php wp_footer(); ?>

    </body>
    </html>