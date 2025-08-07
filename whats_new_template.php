<?php
/*
Template Name: Whats New Template
*/
get_header();
?>


<div class="post-collection">

    <?php
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 10, // Change as needed
    );

    $query = new WP_Query($args);

    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: 'https://via.placeholder.com/200x130?text=No+Image';
            $excerpt = wp_trim_words(get_the_excerpt(), 25);
            ?>
            <div class="post-card">
                <img src="<?php echo esc_url($featured_image); ?>" alt="<?php the_title_attribute(); ?>">
                <div class="post-details">
                    <h2><?php the_title(); ?></h2>
                    <p><?php echo $excerpt; ?></p>
                    <a class="read-more" href="<?php the_permalink(); ?>">Read More</a>
                </div>
            </div>
            <?php
        endwhile;
        wp_reset_postdata();
    else:
        echo '<p>No posts found.</p>';
    endif;
    ?>
</div>

<?php get_footer(); ?>