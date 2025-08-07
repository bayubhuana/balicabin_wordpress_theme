<?php



add_action('wp_enqueue_scripts', 'bc_solution_style');

function bc_solution_style()
{
    wp_enqueue_style(
        'bc-theme-style',
        get_stylesheet_uri(),
        array(), // Dependencies
        time() // Add timestamp as version
    );

    wp_enqueue_style(
        'bc-theme-parent-style',
        get_parent_theme_file_uri('style.css'),
        array(), // Dependencies
        time() // Add timestamp as version
    );

    wp_enqueue_style(
        'pace-style',
        'https://cdn.jsdelivr.net/npm/pace-js@latest/themes/blue/pace-theme-flash.css',
        array(), // Dependencies
        time() // Add timestamp as version
    );
    wp_enqueue_style(
        'pace-minimal-css',
        'https://cdn.jsdelivr.net/npm/pace-js@latest/themes/blue/pace-theme-minimal.css',
        [],
        null
      );
    
}
function my_child_theme_scripts()
{
    if (!wp_script_is('slick-js', 'enqueued')) {
        // Enqueue Slick Slider JS (from the Slick CDN)
        wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);
    }

    if (!wp_script_is('pace-js', 'enqueued')) {
        // Enqueue Slick Slider JS (from the Slick CDN)
        wp_enqueue_script('pace-js', 'https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js', array('jquery'), null, true);
    }
    // Enqueue custom JavaScript file
    wp_enqueue_script(
        'my-custom-script', // Handle for the script
        get_stylesheet_directory_uri() . '/child_script.js', // Path to the JS file
        array(), // Dependencies (e.g., jQuery if needed)
        null, // Version (leave as null for no version)
        true // Load the script in the footer (recommended)
    );

   
}
add_action('wp_enqueue_scripts', 'my_child_theme_scripts');

// require_once get_theme_file_path( 'inc/functions-helpers.php' );


function my_theme_setup()
{
    // Add theme support for menus
    add_theme_support('menus');

    // Register multiple menus (optional)
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'your-textdomain'),
        'footer' => __('Footer Menu', 'your-textdomain'),
    ));
}
add_action('after_setup_theme', 'my_theme_setup');

function enqueue_google_fonts_theme()
{
    wp_enqueue_style(
        'google-font-jost', // Handle for the font
        'https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Outfit:wght@100..900&display=swap&display=swap', // Google Fonts URL
        array(), // Dependencies (if any)
        null // Version
    );
    wp_enqueue_style(
        'google-font-raleway', // Handle for the font
        'https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap', // Google Fonts URL
        array(), // Dependencies (if any)
        null // Version
    );
    wp_enqueue_style(
        'google-font-inter', // Handle for the font
        'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet', // Google Fonts URL
        array(), // Dependencies (if any)
        null // Version
    );






}
add_action('wp_enqueue_scripts', 'enqueue_google_fonts_theme');

function add_social_media_settings_page()
{
    add_menu_page(
        'BC Settings', // Page title
        'BC Settings',       // Menu title
        'manage_options',     // Capability
        'social-media-links', // Menu slug
        'social_links_page_content', // Callback function
        'dashicons-share',    // Icon
        20                    // Position
    );

}
add_action('admin_menu', 'add_social_media_settings_page');


// if ( file_exists(get_stylesheet_directory() . '/translation_setup.php')) {
//     include_once( get_stylesheet_directory()  . '/translation_setup.php' );
// }
if (file_exists(get_stylesheet_directory() . '/cmb2_registration.php')) {

    include_once(get_stylesheet_directory() . '/cmb2_registration.php');
}
function child_theme_setup()
{
    // Add support for static front page
    add_theme_support('static-front-page');
}
add_action('after_setup_theme', 'child_theme_setup');

function social_links_page_content()
{
    // Check user permissions
    if (!current_user_can('manage_options')) {
        return;
    }

    // Save settings
    if (isset($_POST['submit'])) {
        update_option('whatsapp_link', sanitize_text_field($_POST['whatsapp_link']));
        update_option('instagram_link', sanitize_text_field($_POST['instagram_link']));
        update_option('email_link', sanitize_text_field($_POST['email_link']));
        update_option('consultation_link', sanitize_text_field($_POST['consultation_link']));
        update_option('footer_content', wp_kses_post($_POST['footer_content']));
        echo '<div class="updated"><p>Links updated successfully!</p></div>';
    }

    // Get saved options
    $whatsapp = get_option('whatsapp_link', '');
    $instagram = get_option('instagram_link', '');
    $email = get_option('email_link', '');
    $consultation_link = get_option('consultation_link', '');
    $description = get_option('footer_content', '');

    // Form
    ?>
    <div class="wrap">
        <h1>Social Media Links</h1>
        <form method="POST">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="facebook_link">Whatsapp Link</label></th>
                    <td><input name="whatsapp_link" type="url" id="whatsapp_link" value="<?php echo esc_attr($whatsapp); ?>"
                            class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="twitter_link">Instagram Link</label></th>
                    <td><input name="instagram_link" type="url" id="instagram_link"
                            value="<?php echo esc_attr($instagram); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="instagram_link">Email Link</label></th>
                    <td><input name="email_link" type="text" id="email_link" value="<?php echo esc_attr($email); ?>"
                            class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="instagram_link">Consultation Link</label></th>
                    <td><input name="consultation_link" type="text" id="consultation_link"
                            value="<?php echo esc_attr($consultation_link); ?>" class="regular-text"></td>
                </tr>
            </table>

            <!-- WYSIWYG Editor for Description -->
            <h2>Footer Content</h2>
            <?php
            // Display the WYSIWYG editor
            wp_editor(
                $description, // Default content
                'footer_content', // Field name
                array(
                    'textarea_name' => 'footer_content', // Input name
                    'editor_height' => 200, // Height of the editor
                    'media_buttons' => true, // Show media buttons (image, etc.)
                    'teeny' => false, // Use the full editor
                )
            );
            ?>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

function custom_homepage_template($template)
{
    // Check if the current page is the homepage
    if (is_front_page() && is_page()) {
        // Get the path to your custom template in the child theme
        $custom_template = locate_template('homepage-template.php');

        // If the custom template exists, use it
        if ($custom_template) {
            return $custom_template;
        }
    }

    // Return the original template if conditions are not met
    return $template;
}
add_filter('template_include', 'custom_homepage_template');

function load_custom_taxonomy_template($template)
{
    // Check if the current page is for the 'property_category' taxonomy
    if (is_tax('property_category')) {
        // Get the current queried term object
        $term = get_queried_object();

        // Define the custom template directory (change 'templates' if needed)
        $custom_template_dir = get_stylesheet_directory() . '/templates/';

        // Look for a specific category template first (e.g., taxonomy-property_category-villa.php)
        if (file_exists($custom_template_dir . "taxonomy-property_category-{$term->slug}.php")) {
            return $custom_template_dir . "taxonomy-property_category-{$term->slug}.php";
        }

        // If a specific template is not found, fall back to a generic taxonomy template
        if (file_exists($custom_template_dir . 'taxonomy-property_category.php')) {
            return $custom_template_dir . 'taxonomy-property_category.php';
        }
    }

    return $template; // Return the default template if no custom template is found
}

add_filter('template_include', 'load_custom_taxonomy_template');

function remove_default_categories_metabox()
{
    remove_meta_box('categorydiv', 'property', 'side'); // 'categorydiv' is the ID of the Categories metabox
}
add_action('admin_menu', 'remove_default_categories_metabox');


function load_properties_ajax() {
    $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
    $region = isset($_POST['region']) ? sanitize_text_field($_POST['region']) : '';
    $args = array(
        'post_type' => 'property',
        'posts_per_page' => 4,
        'paged' => $paged,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    if (!empty($region)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'property_region',
                'field' => 'slug',
                'terms' => $region,
            ),
        );
    }
    $property_query = new WP_Query($args);

    if ($property_query->have_posts()):
        while ($property_query->have_posts()):
            $property_query->the_post();
            $latitude = get_post_meta(get_the_ID(), 'latitude_address', true);
            $longitude = get_post_meta(get_the_ID(), 'longitude_address', true);
            $name = get_the_title();
            $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full');
            ?>

            <div class="each_prop" latitude="<?php echo esc_attr($latitude); ?>" longitude="<?php echo esc_attr($longitude); ?>">
                <img src="<?php echo esc_url($thumbnail ? $thumbnail : plugins_url('balicabin/assets/img/default.png')); ?>"
                    alt="<?php echo esc_attr($name); ?>" />
                <div class="nandb">
                    <p class="propname"><?php echo esc_html($name); ?></p>
                    <a href="<?php echo get_permalink(); ?>"><button class="view_detail_prop">View Detail</button></a>
                </div>
            </div>

            <?php
        endwhile;
        ?>
        <div class="pagination">
            <?php if ($paged > 1): ?>
                <button id="prev-page" data-page="<?php echo max(1, $paged - 1); ?>">«</button>
            <?php endif; ?>

            <?php if ($paged < $property_query->max_num_pages): ?>
                <button id="next-page" data-page="<?php echo min($property_query->max_num_pages, $paged + 1); ?>">»</button>
            <?php endif; ?>
        </div>
        <?php
    else:
        echo "<p>No properties found.</p>";
    endif;

    wp_die();
}

add_action('wp_ajax_load_properties', 'load_properties_ajax');
add_action('wp_ajax_nopriv_load_properties', 'load_properties_ajax'); // Allow non-logged-in users


add_action('wp_ajax_filter_properties', 'filter_properties_callback'); // For logged-in users
add_action('wp_ajax_nopriv_filter_properties', 'filter_properties_callback'); // For non-logged-in users

function filter_properties_callback() {
    // Get categories and amenities from AJAX request
    $categories = isset($_GET['categories']) ? $_GET['categories'] : [];
    $amneties = isset($_GET['amneties']) ? $_GET['amneties'] : [];
    $region = isset($_GET['region']) ? $_GET['region'] : [];
    // Set up WP_Query arguments
    $args = array(
        'post_type' => 'property',
        'posts_per_page' => -1, // Show all properties or set a limit
        'tax_query'      => [],
        'meta_query'     => [],
    );
    
    if (!empty($region)) {
        $args['tax_query'][] = array(
            array(
                'taxonomy' => 'property_region', // The taxonomy you're filtering by
                'field'    => 'term_id',
                'terms'    => $region,
                'operator' => 'IN',
            ),
        );
    }
    // Filter by categories (taxonomy)
    if (!empty($categories)) {
        $args['tax_query'][] = array(
            array(
                'taxonomy' => 'property_category', // The taxonomy you're filtering by
                'field'    => 'term_id',
                'terms'    => $categories,
                'operator' => 'IN',
            ),
        );
    }

    if (!empty($amneties)) {
        foreach ($amneties as $amenity) {
            $args['meta_query'][] = array(
                'key'     => 'property_amneties',
                'value'   => $amenity,
                'compare' => 'LIKE', // works with array or comma-separated string
            );
        }
        $args['meta_query']['relation'] = 'AND'; // or 'OR'
    }
    // Run the query
    $query = new WP_Query($args);

    // Check if any posts were found
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full') ? get_the_post_thumbnail_url(get_the_ID(), 'full') : get_stylesheet_directory_uri() . "/assets/img/default.png";
            $excerpt = get_the_excerpt();
            $link = get_permalink(get_the_ID());
            $limited_excerpt = wp_trim_words($excerpt, 100, '...');
            $terms = get_the_terms(get_the_ID(), 'property_region');
            $regionhtml = "";
            if (!is_wp_error($terms) && !empty($terms)) {
                foreach ($terms as $term) {
                    $regionhtml = "<div class='regionbox'>" . $term->name . "</div>";
                }
            }

            // Output the property HTML
            echo '<div class="each_prop"> 
                    <a href="' . $link . '">
                    ' . $regionhtml . '
                    <img class="thumb" src="' . $featured_image . '"/>
                    <p class="P_title">' . get_the_title() . '</p>
                    <p class="desc_prop">' . $limited_excerpt . '</p>
                    <a class="linkprop" href="' . $link . '">' . pll__("Learn More") . ' ></a>
                    </a>
                  </div>';
        }
        wp_reset_postdata(); // Reset the query
    } else {
        echo 'No properties found.';
    }

    die(); // End AJAX request
}

?>