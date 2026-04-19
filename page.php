<?php get_header(); ?>

<main id="main-content" class="container">
    <div class="layout">
        <div class="content">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('page-post'); ?>>
                    <header class="page-header">
                        <h1><?php echo esc_html( get_the_title() ); ?></h1>
                        <?php if (has_excerpt()) : ?>
                            <div class="page-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                        <?php endif; ?>
                    </header>

                    <div class="post-content">
                        <div class="post-content-inner">
                            <?php the_content(); ?>
                        </div>
                    </div>

                    <?php wp_link_pages([
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'sydeblog'),
                        'after'  => '</div>',
                    ]); ?>

                    <?php /* comments disabled for premium layout */ ?>
                </article>
            <?php endwhile; ?>
        </div>

        <?php get_sidebar(); ?>
        </div>
    </main>

<?php get_footer(); ?>