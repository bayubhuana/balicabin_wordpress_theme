<?php
/*
Template Name: Our Products Template
*/
get_header();
$featured_image = get_stylesheet_directory_uri() . "/assets/img/villa_header_image_property.png";
$args = array(
    'post_type' => 'property', // Custom post type for properties
    'posts_per_page' => 1, // Get only the first property
    // 'tax_query' => array(
    //     array(
    //         'taxonomy' => 'property_category', // The custom taxonomy for properties
    //         'field'    => 'slug', // You can use 'term_id' or 'slug'
    //         'terms'    => 'apartement', // The slug of the "Villa" category
    //         'operator' => 'IN', // 'IN' will get posts in the "Villa" category
    //     ),
    // ),
);
$query = new WP_Query($args);

if ($query->have_posts()):
    $query->the_post();
    // Output the first property's featured image
    if (has_post_thumbnail()) {
        $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
    }
    wp_reset_postdata(); // Reset the global post object after the custom query
endif;
?>
<section class="sec_h_cp">
    <div class="overlay"></div>
    <img class="bg_image" src="<?php echo $featured_image ?>" />
       <h1>Our Products</h1>
</section>
<section class="sec_prop">
    <div class="div_filter">
        <div class="popup">
            <div class="d1">
                <h4>Property Type</h4>
                <?php
                 $p_categories = get_terms(array(
                    'taxonomy' => 'property_category',  // Your custom taxonomy slug
                    'hide_empty' => false,
                ));
                if (!empty($p_categories) && !is_wp_error($p_categories)) {
                    foreach ($p_categories as $p_category) {
                        echo '<div class="checkbox-container"> <input class="checkbox_categories" id = "'.esc_attr($p_category->term_id).'" type="checkbox" name="categories" value="' . esc_attr($p_category->term_id) . '"> <label for="'.esc_attr($p_category->term_id).'">' . esc_html($p_category->name) . '</label></div>';
                    }
                }
                ?>
            </div>
            <div class="d1">
                <h4>Amneties</h4>
                <?php
                $amenities = list_amneties();
                
                if (!empty($amenities) && !is_wp_error($amenities)) {
                    foreach ($amenities as $key => $amenity) {
                        echo '<div class="checkbox-container"> <input class="checkbox_categories" id = "'.esc_html($amenity).'" type="checkbox" name="amneties" value="' . esc_html($key) . '"> <label for="'.esc_html($amenity).'">' . esc_html($amenity) . '</label></div>';
                    }
                }
                ?>
            </div>
            <button class="ex_filter">Search</button>
        </div>
        <div class="dropdown">
            <select name="location" id="location" class="location">
                <option value="">Select Region</option>
                <?php
                 $regions = get_terms(array(
                    'taxonomy' => 'property_region',  // Your custom taxonomy slug
                    'hide_empty' => false,
                ));
                echo '<pre>';
                print_r($regions);
                if (!empty($regions) && !is_wp_error($regions)) {
                    foreach ($regions as $region) {
                        echo '<option value="' . esc_attr($region->term_id) . '">' . esc_html($region->name) . '</option>';
                    }
                }
                ?>
            </select>
            <a href="https://bookandlink.com/booking/booking-group.php?id=65505" class="booking_gorup"><?php
                echo pll__("Booking");
                ?></a>
        </div>
        <div class="filter_button"><img src = "<?php echo get_stylesheet_directory_uri()?>/assets/img/filter-icon.png" /></div>
        <div class="div_tags"></div>
    </div>
    <div class="prop_coll">
        <?php
        $args = array(
            'post_type' => 'property', // Custom post type for properties
            'posts_per_page' => -1, // Get all properties, or set a limit like 10
            // 'tax_query' => array(
            //     array(
            //         'taxonomy' => 'property_category', // The custom taxonomy for properties
            //         'field'    => 'slug', // You can use 'term_id' or 'slug'
            //         'terms'    => 'apartement', // The slug of the "Villa" category
            //         'operator' => 'IN', // 'IN' will get posts in the "Villa" category
            //     ),
            // ),
        );

        $query = new WP_Query($args);
        $query = new WP_Query($args);

        if ($query->have_posts()):
            while ($query->have_posts()):
                $query->the_post();
                $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full') ? get_the_post_thumbnail_url(get_the_ID(), 'full') : get_stylesheet_directory_uri() . "/assets/img/default.png";
                $excerpt = get_the_excerpt();
                $link = get_permalink(get_the_ID());
                $limited_excerpt = wp_trim_words($excerpt, 100, '...');
                $taxonomy = 'property_region'; // Replace with your taxonomy name (e.g., 'category', 'post_tag', or a custom taxonomy)
        
                // Get terms
                $terms = get_the_terms($post_id, $taxonomy);
                $regionhtml = "";
                if (!is_wp_error($terms) && !empty($terms)) {
                    foreach ($terms as $term) {
                        $regionhtml = "<div class='regionbox'>" . $term->name . "</div>";
                    }

                }


                echo '<div class="each_prop"> 
                <a  href="' . $link . '">
                ' . $regionhtml . '
                <img class="thumb" src="' . $featured_image . '"/>
                <p class="P_title">' . get_the_title() . '</p>
                <p class="desc_prop">' . $limited_excerpt . '</p>
                <a class="linkprop" href="' . $link . '">' . pll__("Learn More") . ' ></a>
                </a>
                </div>';
            endwhile;
            wp_reset_postdata(); // Reset the global post object after the custom query
        
        endif;
        ?>
    </div>
</section>
<section class="portofolio_sec">

    <div class="portofolio_cntnt">
        <h3><?php
        echo "Portofolio";
        ?>
        </h3>
        <div class="p_div">
            <?php
            if ($portofolio_content = get_post_meta('67', 'portofolio_content', true)) {
                foreach ($portofolio_content as $pc) {
                    $link = !empty($pc["Link_portofolio"]) ? $pc["Link_portofolio"] : "";
                    echo "<a class='each_portofolio' href='" . $link . "'>
                    <img src='" . $pc["Image_portofolio"] . "'/>
                </a>";
                }
            }
            ?>
        </div>
    </div>
</section>
<?php
get_footer();
?>
<script type="text/javascript">
    function filterproperty() {
        let region = jQuery("#location").val();
        let categories = [];
        let amneties = [];

        jQuery('input[name="categories"]:checked').each(function () {
            categories.push(jQuery(this).val());
        });

        jQuery('input[name="amneties"]:checked').each(function () {
            amneties.push(jQuery(this).val());
        });

        // Clear old tags
        jQuery('.div_tags').empty();

        // Add new tags from categories
        jQuery('input[name="categories"]:checked').each(function () {
            let label = jQuery(this).next('label').text();
            let id = jQuery(this).attr('id');
            jQuery('.div_tags').append(
                `<div class="tag" data-id="${id}" data-group="categories">${label}<span class="remove-tag">❌</span></div>`
            );
        });

        // Add new tags from amneties
        jQuery('input[name="amneties"]:checked').each(function () {
            
            let label = jQuery(this).next('label').text();
            let id = jQuery(this).attr('id');
            jQuery('.div_tags').append(
                `<div class="tag" data-id="${id}" data-group="amneties">${label}<span class="remove-tag">❌</span></div>`
            );
        });

        jQuery.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'GET',
            data: {
                action: 'filter_properties',
                categories: categories,
                amneties: amneties,
                region: region
            },
            success: function (response) {
                jQuery('.prop_coll').html(response);
            },
            error: function () {
                alert('There was an error processing your filter.');
            }
        });
    }


    jQuery(".filter_button").on('click', function() {
        jQuery(".popup").toggleClass("active");
    });
    jQuery('.ex_filter').on('click', function() {
        jQuery(".popup").toggleClass("active");
        filterproperty();
    });
    jQuery('.location').on('change', function() {
        filterproperty();
    });

    // Remove tag and uncheck checkbox
    jQuery(document).on('click', '.remove-tag', function () {
    const tag = jQuery(this).closest('.tag');
    const id = tag.data('id');
    const group = tag.data('group');

    // Uncheck the checkbox safely
    jQuery(`input[name="${group}"][id="${id}"]`).prop('checked', false);

    // Remove the tag
    tag.remove();

    // Re-run filter
    filterproperty();
});
</script>