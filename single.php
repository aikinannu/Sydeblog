<?php get_header(); ?>

<main id="main-content" class="container">
    <div class="layout">
        <div class="content">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>

                        <header class="post-header post-header--stacked">
                            <div class="post-header-top">
                                <?php
                                $cats = get_the_category();
                                if ( ! empty( $cats ) ) {
                                    $first_cat = $cats[0];
                                    echo '<a class="post-category-badge" href="' . esc_url( get_category_link( $first_cat->term_id ) ) . '">' . esc_html( $first_cat->name ) . '</a>';
                                }
                                ?>
                                <h1><?php echo esc_html( get_the_title() ); ?></h1>
                            </div>
                            <div class="post-meta">
                                <span class="author">By <?php the_author_posts_link(); ?></span>
                                <span class="date"><?php the_time('F j, Y'); ?></span>
                                <span class="reading-time"><?php echo esc_html( sydeblog_read_time( get_the_content() ) ); ?></span>
                                <span class="views"><?php echo esc_html( intval( get_post_meta( get_the_ID(), 'post_views', true ) ?: 0 ) ); ?> <?php esc_html_e( 'views', 'sydeblog' ); ?></span>
                            </div>
                            <?php if ( has_excerpt() ) : ?>
                                <div class="post-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                            <?php endif; ?>
                        </header>

                    <?php else : ?>

                        <header class="post-header">
                            <div class="post-header-top">
                                <?php
                                $cats = get_the_category();
                                if ( ! empty( $cats ) ) {
                                    $first_cat = $cats[0];
                                    echo '<a class="post-category-badge" href="' . esc_url( get_category_link( $first_cat->term_id ) ) . '">' . esc_html( $first_cat->name ) . '</a>';
                                }
                                ?>
                                <h1><?php echo esc_html( get_the_title() ); ?></h1>
                            </div>
                            <div class="post-meta">
                                <span class="author">By <?php the_author_posts_link(); ?></span>
                                <span class="date"><?php the_time('F j, Y'); ?></span>
                                <span class="reading-time"><?php echo esc_html( sydeblog_read_time( get_the_content() ) ); ?></span>
                                <span class="views"><?php echo esc_html( intval( get_post_meta( get_the_ID(), 'post_views', true ) ?: 0 ) ); ?> <?php esc_html_e( 'views', 'sydeblog' ); ?></span>
                            </div>
                            <?php if ( has_excerpt() ) : ?>
                                <div class="post-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                            <?php endif; ?>
                        </header>

                    <?php endif; ?>

                    <div class="post-content">
                        <div class="post-content-inner">
                            <?php the_content(); ?>
                        </div>
                    </div>

                    <footer class="post-footer">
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
                            <?php foreach ( $related as $post ) : setup_postdata( $post ); ?>
                                <div class="card">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <a href="<?php echo esc_url( get_permalink() ); ?>">
                                            <?php the_post_thumbnail( 'medium' ); ?>
                                        </a>
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h4><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h4>
                                        <span class="post-meta"><?php echo esc_html( get_the_date() ); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; wp_reset_postdata(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ( get_theme_mod( 'enable_comments', false ) ) : ?>
                    <?php comments_template(); ?>
                <?php endif; ?>
            <?php endwhile; ?>
        </div>

        <?php get_sidebar(); ?>
        </div>
    </main>

<?php get_footer(); ?>