<?php get_header(); ?>

<div class="full-width-top">
    <div class="breaking-news" role="region" aria-label="<?php esc_attr_e('Breaking news', 'sydeblog'); ?>">
        <span><?php esc_html_e('Breaking', 'sydeblog'); ?></span>
        <div class="breaking-scroll" role="region" aria-live="polite">
            <?php
            $breaking = new WP_Query([ 'posts_per_page' => 5 ]);
            if ($breaking->have_posts()) :
                while ($breaking->have_posts()) : $breaking->the_post(); ?>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <?php endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </div>

    <section class="hero-carousel" aria-label="<?php esc_attr_e('Featured stories', 'sydeblog'); ?>">
        <?php
        $hero = new WP_Query([ 'posts_per_page' => 4 ]);
        if ($hero->have_posts()) : $count = 0;
            while ($hero->have_posts()) : $hero->the_post(); ?>
                <article class="hero-slide <?php echo $count === 0 ? 'active' : ''; ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php else : ?>
                        <img src="https://via.placeholder.com/1600x900/1a1a1a/d4af37?text=Featured+Story" alt="Featured story placeholder">
                    <?php endif; ?>
                    <div class="hero-overlay">
                        <span class="hero-label"><?php esc_html_e('Featured Story', 'sydeblog'); ?></span>
                        <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                        <p><?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 24, '...'); ?></p>
                    </div>
                </article>
            <?php $count++; endwhile;
        else : ?>
            <article class="hero-slide active">
                <img src="https://via.placeholder.com/1600x900/1a1a1a/d4af37?text=Premium+Editorial+Stories" alt="Premium editorial stories">
                <div class="hero-overlay">
                    <span class="hero-label"><?php esc_html_e('Featured Story', 'sydeblog'); ?></span>
                    <h1><?php esc_html_e('Premium stories curated for modern readers', 'sydeblog'); ?></h1>
                    <p><?php esc_html_e('Discover editorial essays, travel features, and cultural commentary designed to elevate your blog experience.', 'sydeblog'); ?></p>
                </div>
            </article>
        <?php endif;
        wp_reset_postdata();
        ?>
    </section>

    <section class="featured-block" aria-label="<?php esc_attr_e('Featured highlights', 'sydeblog'); ?>">
        <?php
        $featured = new WP_Query([
            'posts_per_page' => 3,
            'offset'         => 4,
        ]);
        if ($featured->have_posts()) :
            $featured_index = 0;
            while ($featured->have_posts()) : $featured->the_post();
                if ($featured_index === 0) : ?>
                    <article class="featured-main">
                        <div class="featured-media">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else : ?>
                                <img src="https://via.placeholder.com/1200x720/1a1a1a/d4af37?text=Editor%27s+Pick" alt="Editor’s Pick placeholder">
                            <?php endif; ?>
                        </div>
                        <div class="featured-content">
                            <span class="hero-label"><?php esc_html_e('Editor’s Pick', 'sydeblog'); ?></span>
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <span class="post-meta"><?php echo get_the_date(); ?> · <?php echo sydeblog_read_time(get_the_content()); ?></span>
                        </div>
                    </article>
                    <div class="featured-side">
                <?php else : ?>
                    <article class="featured-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php else : ?>
                            <img src="https://via.placeholder.com/300x220/1a1a1a/d4af37?text=Story+Highlight" alt="Story highlight placeholder">
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="post-meta"><?php echo get_the_date(); ?></span>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        </div>
                    </article>
                <?php endif;
                $featured_index++;
            endwhile;
            if ($featured_index > 1) : ?>
                </div>
            <?php endif;
        else : ?>
            <article class="featured-main">
                <div class="featured-media">
                    <img src="https://via.placeholder.com/1200x720/1a1a1a/d4af37?text=Editor%27s+Pick" alt="Editor’s Pick placeholder">
                </div>
                <div class="featured-content">
                    <span class="hero-label"><?php esc_html_e('Editor’s Pick', 'sydeblog'); ?></span>
                    <h2><?php esc_html_e('Curated reads to inspire your next great idea', 'sydeblog'); ?></h2>
                    <span class="post-meta"><?php echo date_i18n(get_option('date_format')); ?> · 4 min read</span>
                </div>
            </article>
            <div class="featured-side">
                <article class="featured-card">
                    <img src="https://via.placeholder.com/300x220/1a1a1a/d4af37?text=Story+Highlight" alt="Story highlight">
                    <div class="card-body">
                        <span class="post-meta"><?php esc_html_e('Lifestyle', 'sydeblog'); ?></span>
                        <h3><a href="#"><?php esc_html_e('How to shape a premium blog experience', 'sydeblog'); ?></a></h3>
                    </div>
                </article>
                <article class="featured-card">
                    <img src="https://via.placeholder.com/300x220/1a1a1a/d4af37?text=Story+Highlight" alt="Story highlight">
                    <div class="card-body">
                        <span class="post-meta"><?php esc_html_e('Travel', 'sydeblog'); ?></span>
                        <h3><a href="#"><?php esc_html_e('The art of elegant storytelling in 2026', 'sydeblog'); ?></a></h3>
                    </div>
                </article>
            </div>
        <?php endif;
        wp_reset_postdata();
        ?>
    </section>
</div>

<main id="main-content" class="container main-grid">
    <section class="content-panel">
        <div class="panel-heading">
            <h2><?php esc_html_e('Explore Categories', 'sydeblog'); ?></h2>
        </div>
        <div class="category-tabs">
            <?php
            $cats = get_categories([ 'number' => 4 ]);
            foreach ($cats as $index => $cat) : ?>
                <button class="tab-btn <?php echo $index === 0 ? 'active' : ''; ?>" data-cat="<?php echo esc_attr($cat->term_id); ?>"><?php echo esc_html($cat->name); ?></button>
            <?php endforeach; ?>
        </div>
        <div id="tab-content" class="grid tab-grid"></div>

        <div class="panel-heading">
            <h2><?php esc_html_e('Trending Now', 'sydeblog'); ?></h2>
        </div>
        <div class="grid trending-grid">
            <?php
            $trending = new WP_Query([
                'posts_per_page' => 6,
                'meta_key'       => 'post_views',
                'orderby'        => 'meta_value_num',
                'order'          => 'DESC',
            ]);
            if ($trending->have_posts()) :
                while ($trending->have_posts()) : $trending->the_post(); ?>
                    <article class="card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>"><?php the_post_thumbnail('medium'); ?></a>
                        <?php else : ?>
                            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                                <img src="https://via.placeholder.com/800x520/1a1a1a/d4af37?text=Trending+Story" alt="Trending story placeholder">
                            </a>
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="post-meta"><?php echo get_the_date(); ?> · <?php echo sydeblog_read_time(get_the_content()); ?></span>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        </div>
                    </article>
                <?php endwhile;
            else : ?>
                <?php for ($i = 0; $i < 3; $i++) : ?>
                    <article class="card">
                        <img src="https://via.placeholder.com/800x520/1a1a1a/d4af37?text=Trending+Now" alt="Trending placeholder">
                        <div class="card-body">
                            <span class="post-meta"><?php esc_html_e('Editorial · 2026', 'sydeblog'); ?></span>
                            <h3><?php esc_html_e('Curated trends shaping thoughtful lifestyle writing', 'sydeblog'); ?></h3>
                        </div>
                    </article>
                <?php endfor; ?>
            <?php endif;
            wp_reset_postdata();
            ?>
        </div>

        <div class="panel-heading">
            <h2><?php esc_html_e('Latest Stories', 'sydeblog'); ?></h2>
        </div>
        <div id="post-container" class="grid latest-grid">
            <?php
            $latest = new WP_Query([
                'posts_per_page' => 6,
                'paged'          => 1,
            ]);
            if ($latest->have_posts()) :
                while ($latest->have_posts()) : $latest->the_post(); ?>
                    <article class="card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>"><?php the_post_thumbnail('medium'); ?></a>
                        <?php else : ?>
                            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                                <img src="https://via.placeholder.com/800x520/1a1a1a/d4af37?text=Latest+Article" alt="Latest article placeholder">
                            </a>
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="post-meta"><?php echo get_the_date(); ?> · <?php echo sydeblog_read_time(get_the_content()); ?></span>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt() ?: get_the_content(), 22, '...'); ?></p>
                        </div>
                    </article>
                <?php endwhile;
            else : ?>
                <?php for ($i = 0; $i < 4; $i++) : ?>
                    <article class="card">
                        <img src="https://via.placeholder.com/800x520/1a1a1a/d4af37?text=Story+Preview" alt="Story preview placeholder">
                        <div class="card-body">
                            <span class="post-meta"><?php esc_html_e('Published · Today', 'sydeblog'); ?></span>
                            <h3><?php esc_html_e('A refined reading experience with premium design', 'sydeblog'); ?></h3>
                            <p><?php esc_html_e('Stay inspired with expertly curated content, thoughtful editorial direction, and modern storytelling.', 'sydeblog'); ?></p>
                        </div>
                    </article>
                <?php endfor; ?>
            <?php endif;
            wp_reset_postdata();
            ?>
        </div>

        <div class="load-more-wrap">
            <button id="loadMore" class="btn" data-page="2"><?php esc_html_e('Load More', 'sydeblog'); ?></button>
        </div>
    </section>

    <?php get_sidebar(); ?>
</main>

<?php get_footer(); ?>
