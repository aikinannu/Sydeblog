<?php get_header(); ?>

<div class="full-width-top">

    <!-- ========================
    🔴 BREAKING NEWS
    ========================= -->
    <section class="breaking-news full-bleed" aria-label="<?php esc_attr_e('Breaking news', 'sydeblog'); ?>">
        <span class="breaking-label"><?php esc_html_e('Breaking', 'sydeblog'); ?></span>

        <div class="breaking-scroll" aria-live="polite">
            <?php
            $breaking_query = new WP_Query([
                'posts_per_page'      => 5,
                'ignore_sticky_posts' => true,
            ]);

            if ($breaking_query->have_posts()) :
                while ($breaking_query->have_posts()) : $breaking_query->the_post(); ?>
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <?php echo esc_html(get_the_title()); ?>
                    </a>
                <?php endwhile;
            else : ?>
                <span><?php esc_html_e('No breaking news available.', 'sydeblog'); ?></span>
            <?php endif;
            wp_reset_postdata();
            ?>
        </div>
    </section>


    <!-- ========================
    🎯 HERO SECTION
    ========================= -->
    <section class="hero-carousel full-bleed" aria-label="<?php esc_attr_e('Featured stories', 'sydeblog'); ?>">

        <?php
        $hero_query = new WP_Query([
            'posts_per_page'      => 4,
            'ignore_sticky_posts' => true,
        ]);

        if ($hero_query->have_posts()) :
            $count = 0;

            while ($hero_query->have_posts()) : $hero_query->the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'hero-slide ' . ( $count === 0 ? 'active' : '' ) ); ?>>

                    <a href="<?php echo esc_url( get_permalink() ); ?>" class="hero-media">
                        <?php if (has_post_thumbnail()) :
                            the_post_thumbnail('large', ['loading' => 'lazy']);
                        else : ?>
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/placeholder-hero.jpg'); ?>" alt="<?php echo esc_attr__( 'Hero placeholder', 'sydeblog' ); ?>">
                        <?php endif; ?>
                    </a>

                    <div class="hero-overlay">
                        <span class="hero-label"><?php esc_html_e('Featured Story', 'sydeblog'); ?></span>

                        <h1 class="hero-title">
                            <a href="<?php echo esc_url( get_permalink() ); ?>">
                                <?php echo esc_html(get_the_title()); ?>
                            </a>
                        </h1>

                        <p class="hero-excerpt">
                            <?php echo esc_html(wp_trim_words(get_the_excerpt() ?: get_the_content(), 22)); ?>
                        </p>
                    </div>

                </article>

            <?php $count++; endwhile;

        else : ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class( 'hero-slide active' ); ?>>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/placeholder-hero.jpg'); ?>" alt="<?php echo esc_attr__( 'Hero placeholder', 'sydeblog' ); ?>">
                <div class="hero-overlay">
                    <h1><?php esc_html_e('No featured content yet', 'sydeblog'); ?></h1>
                </div>
            </article>

        <?php endif;
        wp_reset_postdata();
        ?>
    </section>

</div>


<!-- ========================
📚 MAIN CONTENT
========================= -->
<main id="main-content" class="container main-grid">

    <section class="content-panel">

        <!-- CATEGORY TABS -->
        <header class="panel-heading">
            <h2><?php esc_html_e('Explore Categories', 'sydeblog'); ?></h2>
        </header>

        <div class="category-tabs">
            <?php
            $categories = get_categories(['number' => 4]);

            foreach ($categories as $index => $cat) : ?>
                <button class="tab-btn <?php echo $index === 0 ? 'active' : ''; ?>"
                        data-cat="<?php echo esc_attr($cat->term_id); ?>">
                    <?php echo esc_html($cat->name); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div id="tab-content" class="grid tab-grid"></div>


        <!-- TRENDING -->
        <header class="panel-heading">
            <h2><?php esc_html_e('Trending Now', 'sydeblog'); ?></h2>
        </header>

        <div class="grid trending-grid">

            <?php
            $trending_query = new WP_Query([
                'posts_per_page' => 6,
                'meta_key'       => 'post_views',
                'orderby'        => 'meta_value_num',
                'order'          => 'DESC',
            ]);

            if ($trending_query->have_posts()) :
                while ($trending_query->have_posts()) : $trending_query->the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
                        <a href="<?php echo esc_url( get_permalink() ); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>

                        <div class="card-body">
                            <h3>
                                <a href="<?php echo esc_url( get_permalink() ); ?>">
                                    <?php echo esc_html(get_the_title()); ?>
                                </a>
                            </h3>
                            <p class="card-excerpt">
                                <?php echo esc_html( wp_trim_words( get_the_excerpt() ?: get_the_content(), 18 ) ); ?>
                            </p>
                        </div>
                    </article>

                <?php endwhile;
            endif;

            wp_reset_postdata();
            ?>
        </div>


        <!-- LATEST POSTS -->
        <header class="panel-heading">
            <h2><?php esc_html_e('Latest Stories', 'sydeblog'); ?></h2>
        </header>

        <div id="post-container" class="grid latest-grid">

            <?php
            $latest_query = new WP_Query([
                'posts_per_page' => 6,
                'paged'          => 1,
            ]);

            if ($latest_query->have_posts()) :
                while ($latest_query->have_posts()) : $latest_query->the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>

                        <div class="card-body">
                            <h3>
                                <a href="<?php the_permalink(); ?>">
                                    <?php echo esc_html(get_the_title()); ?>
                                </a>
                            </h3>

                            <p>
                                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?>
                            </p>
                        </div>
                    </article>

                <?php endwhile;
            endif;

            wp_reset_postdata();
            ?>
        </div>

        <!-- LOAD MORE -->
        <div class="load-more-wrap">
            <button id="loadMore" class="btn" data-page="2">
                <?php esc_html_e('Load More', 'sydeblog'); ?>
            </button>
        </div>

    </section>

    <?php get_sidebar(); ?>

</main>

<?php get_footer(); ?>
