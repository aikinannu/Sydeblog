<?php get_header(); ?>

<main id="main-content" class="container">
    <div class="layout">
        <div class="content">
            <?php while (have_posts()) : the_post(); ?>
                <article class="single-post">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <header class="post-header">
                        <h1><?php the_title(); ?></h1>
                        <div class="post-meta">
                            <span class="author">By <?php the_author_posts_link(); ?></span>
                            <span class="date"><?php the_time('F j, Y'); ?></span>
                            <span class="reading-time"><?php echo sydeblog_read_time(get_the_content()); ?></span>
                            <span class="views"><?php echo get_post_meta(get_the_ID(), 'post_views', true) ?: 0; ?> views</span>
                        </div>
                        <?php if (has_excerpt()) : ?>
                            <div class="post-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                        <?php endif; ?>
                    </header>

                    <div class="post-content">
                        <div class="post-content-inner">
                            <?php the_content(); ?>
                        </div>
                    </div>

                    <footer class="post-footer">
                        <div class="post-categories">
                            <?php the_category(', '); ?>
                        </div>
                        <div class="post-tags">
                            <?php the_tags('', ', '); ?>
                        </div>
                    </footer>
                </article>

                <?php
                // Related posts
                $related = get_posts([
                    'category__in' => wp_get_post_categories($post->ID),
                    'numberposts' => 3,
                    'post__not_in' => [$post->ID]
                ]);
                if ($related) : ?>
                    <div class="related-posts">
                        <h3><?php esc_html_e('Related Posts', 'sydeblog'); ?></h3>
                        <div class="grid related-grid">
                            <?php foreach ($related as $post) : setup_postdata($post); ?>
                                <div class="card">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium'); ?>
                                        </a>
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                        <span class="post-meta"><?php the_time('M j, Y'); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; wp_reset_postdata(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php /* comments disabled for premium layout */ ?>
            <?php endwhile; ?>
        </div>

        <?php get_sidebar(); ?>
        </div>
    </main>

<?php get_footer(); ?>