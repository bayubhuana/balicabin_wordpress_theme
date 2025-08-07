<?php get_header(); ?>

<div class="container single-post-layout">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <div class="post-card">
            <?php if (has_post_thumbnail()): ?>
                <div class="post-image">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="post-content">
                <h1 class="post-title"><?php the_title(); ?></h1>
                <div class="post-excerpt">
                    <?php the_excerpt(); ?>
                </div>
                <div class="post-full-content">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>