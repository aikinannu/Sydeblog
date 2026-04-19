<div class="sidebar">

    <?php if ( $sidebar_ad = get_theme_mod('sidebar_ad') ) : ?>
        <div class="ad-box">
            <?php echo wp_kses_post( $sidebar_ad ); ?>
        </div>
    <?php endif; ?>
    <!-- AD / PROMO -->
    <?php if (is_active_sidebar('ad-area')) : ?>
        <div class="widget ad-area-widget">
            <?php dynamic_sidebar('ad-area'); ?>
        </div>
    <?php endif; ?>

<!-- 🔥 FEATURED POSTS (STABLE VERSION) -->
<div class="widget featured-posts">

    <h3>Featured</h3>

    <?php
    $featured = new WP_Query([
        'posts_per_page' => 3
    ]);

    if ($featured->have_posts()) :
        while ($featured->have_posts()) : $featured->the_post(); ?>

            <div class="featured-card">
                <a href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php else : ?>
                        <img src="https://via.placeholder.com/260x180/1a1a1a/d4af37?text=Featured+Post" alt="Featured post placeholder">
                    <?php endif; ?>
                </a>

                <h4>
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <?php echo esc_html( get_the_title() ); ?>
                    </a>
                </h4>
            </div>

    <?php endwhile; wp_reset_postdata(); else : ?>

        <div class="featured-card">
            <a href="#" aria-label="<?php esc_attr_e('Featured post', 'sydeblog'); ?>">
                <img src="https://via.placeholder.com/260x180/1a1a1a/d4af37?text=Featured+Post" alt="Featured post placeholder">
            </a>
            <h4>
                <a href="#"><?php esc_html_e('Refined editorial curation for your homepage', 'sydeblog'); ?></a>
            </h4>
        </div>
        <div class="featured-card">
            <a href="#" aria-label="<?php esc_attr_e('Featured post', 'sydeblog'); ?>">
                <img src="https://via.placeholder.com/260x180/1a1a1a/d4af37?text=Featured+Post" alt="Featured post placeholder">
            </a>
            <h4>
                <a href="#"><?php esc_html_e('Fresh perspectives on lifestyle, travel, and culture', 'sydeblog'); ?></a>
            </h4>
        </div>
        <div class="featured-card">
            <a href="#" aria-label="<?php esc_attr_e('Featured post', 'sydeblog'); ?>">
                <img src="https://via.placeholder.com/260x180/1a1a1a/d4af37?text=Featured+Post" alt="Featured post placeholder">
            </a>
            <h4>
                <a href="#"><?php esc_html_e('Discover premium content that stands apart', 'sydeblog'); ?></a>
            </h4>
        </div>

    <?php endif; ?>

</div>


<!-- 🔥 TRENDING POSTS (PREMIUM LIST) -->
<div class="widget trending-posts">

    <h3>Trending</h3>

    <?php
    $trending = new WP_Query([
        'posts_per_page' => 5,
        'meta_key' => 'post_views',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    ]);

    if ($trending->have_posts()) :
        while ($trending->have_posts()) : $trending->the_post(); ?>
            
            <div class="trend-row">
                <div class="trend-thumb">
                    <a href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('thumbnail'); ?>
                        <?php else : ?>
                            <img src="https://via.placeholder.com/80x80/1a1a1a/d4af37?text=Trend" alt="Trending post placeholder">
                        <?php endif; ?>
                    </a>
                </div>

                <div class="trend-info">
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <?php echo esc_html( get_the_title() ); ?>
                    </a>
                </div>
            </div>

    <?php endwhile; wp_reset_postdata(); else : ?>

        <?php for ($i = 0; $i < 4; $i++) : ?>
            <div class="trend-row">
                <div class="trend-thumb">
                    <a href="#" aria-label="<?php esc_attr_e('Trending post', 'sydeblog'); ?>">
                        <img src="https://via.placeholder.com/80x80/1a1a1a/d4af37?text=Trend" alt="Trending placeholder">
                    </a>
                </div>
                <div class="trend-info">
                    <a href="#"><?php esc_html_e('Premium trends for modern storytelling', 'sydeblog'); ?></a>
                </div>
            </div>
        <?php endfor; ?>

    <?php endif; wp_reset_postdata(); ?>

</div>

    <!-- RECENT POSTS -->
    <div class="widget recent-posts">
        <h3>Latest Articles</h3>
        <ul>
        <?php
        $recent = new WP_Query(['posts_per_page' => 5]);
        if ($recent->have_posts()) :
            while ($recent->have_posts()) : $recent->the_post(); ?>
                <li>
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <?php echo esc_html( get_the_title() ); ?>
                    </a>
                </li>
        <?php endwhile; else : ?>
                <li><a href="#"><?php esc_html_e('A guide to premium blog storytelling', 'sydeblog'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Why editorial design matters today', 'sydeblog'); ?></a></li>
                <li><a href="#"><?php esc_html_e('How to build a modern writer’s portfolio', 'sydeblog'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Creative direction for lifestyle publishing', 'sydeblog'); ?></a></li>
                <li><a href="#"><?php esc_html_e('Weekend reads for curious minds', 'sydeblog'); ?></a></li>
        <?php endif; wp_reset_postdata(); ?>
        </ul>
    </div>

    <!-- CATEGORIES -->
    <div class="widget categories-widget">
        <h3>Explore Topics</h3>
        <ul>
        <?php wp_list_categories([
            'title_li' => '',
            'number' => 6,
            'orderby' => 'count',
            'order' => 'DESC'
        ]); ?>
        </ul>
    </div>

</div>