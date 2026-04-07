<?php get_header(); ?>

<main id="main-content" class="container">
    <div class="layout">
        <div class="content">
            <?php if (have_posts()) : ?>
                <div class="posts-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="card">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            <?php endif; ?>

                            <div class="card-body">
                                <span class="post-meta"><?php the_time('M j, Y'); ?> · <?php echo sydeblog_read_time(get_the_content()); ?></span>
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?></p>
                                <a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e('Read More', 'sydeblog'); ?></a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <div class="pagination">
                    <?php
                    the_posts_pagination([
                        'mid_size'  => 2,
                        'prev_text' => __('« Previous', 'sydeblog'),
                        'next_text' => __('Next »', 'sydeblog'),
                    ]);
                    ?>
                </div>
            <?php else : ?>
                <div class="empty-state">
                    <h2><?php esc_html_e('No posts found', 'sydeblog'); ?></h2>
                    <p><?php esc_html_e('It looks like nothing was found at this location. Maybe try a search?', 'sydeblog'); ?></p>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        </div>

        <?php get_sidebar(); ?>
        </div>
    </main>

<?php get_footer(); ?>