<?php
/*
Template Name: Homepage Template
*/
get_header();
?>
<?php
$post_title = get_the_title(get_the_ID());
$hide = "hide";
if ($home_gallery = get_post_meta(get_the_ID(), 'slider_home_gallery', true)) {
    $hide = "";

    ?>
    <section class="home_heading <?php echo $hide ?>">
        <div class="slider_h_s">
            <?php
            if ($home_gallery = get_post_meta(get_the_ID(), 'slider_home_gallery', true))
                foreach ($home_gallery as $photo) {
                    foreach ($photo['image_gallery'] as $image_id => $image_url) {
                        echo "  <div class='slide_h_s'>
                                <img src = '" . esc_url($image_url) . "'/>
                            </div>";
                    }

                }
            ?>
        </div>
        <div class="slider_cntn">
            <?php
            if ($slidertext = get_post_meta(get_the_ID(), 'slider_text', true))
                echo ($slidertext)
                    ?>
            </div>
        </section>
<?php } ?>
<section class="sec_services">
    <div class="div_services">
        <h3><?php echo pll__("Our Services") ?></h3>
        <div class="s_box">
            <?php
            if ($services_content = get_post_meta(get_the_ID(), 'services_repeater', true)) {
                foreach ($services_content as $services) {
                    $title = $services["service_title"];
                    $desc = $services["description_services"];
                    $img = $services["services_image"];
                    ?>
                    <div class="each_serviceses">
                        <img src="<?php echo $img ?>" class="elemnts_services" />
                        <h4 class="t_services"><?php echo ($title) ?></h4>
                        <div class="desc_services"><?php echo ($desc) ?></div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>
<?php
$post_title = get_the_title(get_the_ID());
$hide = "hide";
if ($ctacontent = get_post_meta(get_the_ID(), 'CTA_heading', true)) {
    $hide = "";
    $heading = get_post_meta(get_the_ID(), 'CTA_heading', true) != "" ? get_post_meta(get_the_ID(), 'CTA_heading', true) : "";
    $desc = get_post_meta(get_the_ID(), 'cta_desc', true) != "" ? get_post_meta(get_the_ID(), 'CTA_heading', true) : "";

    ?>
    <section class="cta_sec <?php echo esc_url($hide) ?>">
        <div class="cntn_cta">
            <h2><?php echo ($heading) ?></h2>
            <p><?php echo ($desc) ?></p>
            <a href="<?php echo esc_attr(get_option('whatsapp_link')); ?>"
                class="cta_link"><?php echo pll__("Free Consultation") ?></a>
        </div>

    </section>
<?php } ?>
<section class="why_bc">
    <div class="why_bc_content">
        <h3><?php
        if ($why_heading = get_post_meta(get_the_ID(), 'why_heading', true)) {
            echo $why_heading;
        } ?>
        </h3>
        <div class="c_point">
            <?php
            if ($why_us_content = get_post_meta(get_the_ID(), 'why_us_content', true)) {
                foreach ($why_us_content as $why) {
                    echo "<div class='why_each'> <img src='" . $why["why_image"] . "'/>
                <p>" . $why["why_description"] . "</p>
                </div>";
                }
            }
            ?>
        </div>
    </div>
</section>
<section class="map_sec">
    <div class="cntn_map_search">
        <h4>Find our property near you</h4>
        <div class="map_master" id="map_master"></div>
        <div class="search_box">
            <select name="region" class="region">
                <option value="">All Regions</option>
                <?php
                $regions = get_terms(array(
                    'taxonomy' => 'property_region',  // Your custom taxonomy slug
                    'hide_empty' => false,
                ));
                if (!empty($regions) && !is_wp_error($regions)) { // Ensure $regions is valid
                    foreach ($regions as $region) {
                        if (is_object($region)) { // Ensure $region is an object before accessing properties
                            echo '<option value="' . esc_attr($region->slug) . '">' . esc_html($region->name) . '</option>';
                        }
                    }
                }
                ?>
            </select>

            <div class="coll_property">
                <?php
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $args = array(
                    'post_type' => 'property',  // Custom post type
                    'posts_per_page' => 4,         // Get all properties
                    'orderby' => 'date',      // Order by latest
                    'order' => 'DESC',
                    'paged' => $paged,        // Descending order
                );

                $property_query = new WP_Query($args);

                if ($property_query->have_posts()):
                    while ($property_query->have_posts()):
                        $property_query->the_post();
                        $latitude = get_post_meta(get_the_ID(), 'latitude_address', true);
                        $longitude = get_post_meta(get_the_ID(), 'longitude_address', true);
                        $name = get_the_title();
                        $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full');
                        ?>
                        <div link="<?php echo get_permalink(); ?>" class="each_prop" latitude="<?php echo esc_attr($latitude) ?>"
                            longitude="<?php echo esc_attr($longitude) ?>">
                            <img
                                src="<?php echo esc_url($thumbnail ? $thumbnail : plugins_url('balicabin/assets/img/default.png')); ?>" />
                            <div class="nandb">
                                <p class="propname"><?php echo esc_attr($name) ?></p>
                                <a href="<?php echo get_permalink(); ?>"><button class="view_detail_prop">View
                                        Detail</button></a>
                            </div>
                        </div>
                        <?php
                    endwhile;

                    ?>
                    <?php
                    $prev_link = get_previous_posts_link('Previous', $property_query->max_num_pages);
                    $next_link = get_next_posts_link('Next', $property_query->max_num_pages);
                    ?>
                    <div class="pagination">
                        <?php if ($paged > 1): ?>
                            <button id="prev-page" data-page="<?php echo max(1, $paged - 1); ?>">«</button>
                        <?php else: ?>
                            <button id="prev-page" class="hide">
                                « </button>
                        <?php endif; ?>

                        <?php if ($paged < $property_query->max_num_pages): ?>
                            <button id="next-page" data-page="<?php echo min($property_query->max_num_pages, $paged + 1); ?>">
                                »</button>
                        <?php else: ?>
                            <button id="next-page" class="hide">»</button>
                        <?php endif; ?>
                    </div>
                    <?php
                    wp_reset_postdata(); // Reset global post data
                else:
                    echo "<p>No properties found.</p>";
                endif;
                ?>
            </div>
        </div>
    </div>
</section>
<?php
$args = array(
    'post_type' => 'post',  // Specify the custom post type
    'posts_per_page' => -1,       // Retrieve all posts
    'post_status' => 'publish' // Optional: Ensure only published posts are returned
);
$query = new WP_Query($args);
if ($query->have_posts()) {

    ?>

    <section class="master_newoffers ">
        <div class="sec_offers">
            <h2>
                <?php
                echo pll__("What's New");
                ?>
            </h2>
            <div class="s_off">
                <?php
                while ($query->have_posts()):
                    $query->the_post();
                    $post_id = get_the_ID();

                    $roomtitle = get_the_title($post_id);
                    $post_url = get_permalink(get_the_ID());
                    $offer_price = get_post_meta(get_the_ID(), 'offer_link', true) ? get_post_meta(get_the_ID(), 'offer_price', true) : "TBA";

                    $thumbnail_url = get_the_post_thumbnail_url($post_id, 'full') != "" ? get_the_post_thumbnail_url($post_id, 'full') : plugins_url('balicabin/assets/img/default.png');
                    echo "<div class='e_s_off'>
                                <a href='" . $post_url . "'>
                                <img src='" . $thumbnail_url . "'/>
                                <div class='titlenews'>".$roomtitle."</div>
                                </a>
                              </div>";
                endwhile;
                wp_reset_postdata();
}
?>

        </div>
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
            if ($portofolio_content = get_post_meta(get_the_ID(), 'portofolio_content', true)) {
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
<script>

    jQuery(document).ready(function ($) {
        if ($('.cntn_map_search').length > 0) {

            multiplemap("map_master");

            document.querySelectorAll(".each_prop").forEach((prop) => {
                console.log("Name:", prop.querySelector(".propname").textContent);
                console.log("Lat:", prop.getAttribute("latitude"));
                console.log("Lng:", prop.getAttribute("longitude"));
            });

        }
        $(document).on('click', '.pagination button', function () {
            var page = $(this).data('page');
            var selectedRegion = $('.region').val();
            loadProperties(selectedRegion, page);
        });

        $(document).on('change', '.region', function () {
            var selectedRegion = $(this).val();
            loadProperties(selectedRegion, 1);
        });

        function loadProperties(region = '', page = 1) {
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'load_properties',
                    paged: page,
                    region: region
                },
                beforeSend: function () {
                    $('.coll_property').css('opacity', '0.5'); // Fade effect while loading
                },
                success: function (response) {
                    $('.coll_property').html(response).css('opacity', '1');
                    multiplemap("map_master");
                }
            });
        }
    });

    function multiplemap(iddiv) {
        // Initialize the map centered at an average location (Bali as default)
        var map = new google.maps.Map(document.getElementById(iddiv), {
            center: { lat: -8.409518, lng: 115.188919 }, // Default center (adjust if needed)
            zoom: 10, // Adjust zoom level,
            // gestureHandling: "auto", // Enables scroll zoom (options: "auto", "greedy", "cooperative", "none")
            scrollwheel: true // Ensures scroll zooming is enabled
        });
    
        // Get all property elements
        var properties = document.querySelectorAll(".each_prop");
    
        // Loop through each property to place markers
        properties.forEach((property) => {
            var getlat = parseFloat(property.getAttribute("latitude"));
            var getlong = parseFloat(property.getAttribute("longitude"));
            var getlink = property.getAttribute("link");
            var getname = property.querySelector(".propname").textContent;
            var icon = {
                url: themeUrl+ "/assets/img/fix_pin.svg", // Replace with the correct URL of your logo
                scaledSize: new google.maps.Size(40, 40), // Adjust the size
                origin: new google.maps.Point(0, 0),
                anchor: new google.maps.Point(20, 40) // Adjust anchor to center the icon
            };
            // Add marker for each property
            var marker = new google.maps.Marker({
                position: { lat: getlat, lng: getlong },
                map: map,
                title: getname,
                icon:icon
                
            });
            const infoContent = '<div style="text-align: center;">'+
                    '<p style = "margin: 5px 0;">'+ getname +'</p>'+
                    '<a href="'+ getlink + '" target="_blank" style="text-decoration: none; color: white;">'+
                        '<button style="background: #0E8B69; font-size:8px; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; color: white;">View Detail</button>'+
                    '</a>'+
                '</div>';
            // Add info window for each marker
            var infoWindow = new google.maps.InfoWindow({
                content: `<p>${getname}</p>`
            });
    
            // // Show info window when clicking the marker
            // marker.addListener("click", () => {
            //     window.location.href(getlink);
            // });
            // hovereffect
            marker.addListener("click", () => {
                infoWindow.setContent(infoContent);
                infoWindow.open(map, marker);
            });
        });
    }
</script>