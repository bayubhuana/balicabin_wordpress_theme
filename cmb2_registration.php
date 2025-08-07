<?php
function show_metabox_for_specific_pages($cmb)
{
    // Get the current post ID
    $post_id = $cmb->object_id;

    // Return false if no post ID is available
    if (!$post_id) {
        return false;
    }

    // Check the page template
    $template = get_page_template_slug($post_id);
    return $template === 'homepage-template.php'; // Replace with your template file name
}

function show_metabox_for_specific_ourteam($cmb)
{
    // Get the current post ID
    $post_id = $cmb->object_id;

    // Return false if no post ID is available
    if (!$post_id) {
        return false;
    }

    // Check the page template
    $template = get_page_template_slug($post_id);
    return $template === 'our-team-page-template.php'; // Replace with your template file name
}
function show_metabox_for_specific_collaboration($cmb)
{
    // Get the current post ID
    $post_id = $cmb->object_id;

    // Return false if no post ID is available
    if (!$post_id) {
        return false;
    }

    // Check the page template
    $template = get_page_template_slug($post_id);
    return $template === 'collaboration-template.php'; // Replace with your template file name
}
function show_metabox_for_promos($cmb)
{
    // Get the current post ID
    $post_id = $cmb->object_id;

    // Return false if no post ID is available
    if (!$post_id) {
        return false;
    }

    // Check the page template
    $template = get_page_template_slug($post_id);
    return $template === 'promos-page-template.php'; // Replace with your template file name
}

function show_metabox_for_services($cmb)
{
    // Get the current post ID
    $post_id = $cmb->object_id;

    // Return false if no post ID is available
    if (!$post_id) {
        return false;
    }

    // Check the page template
    $template = get_page_template_slug($post_id);
    return $template === 'our-services-page-template.php'; // Replace with your template file name
}

function register_homepage_metabox()
{
    $prefix = '_homepage_'; // Prefix for custom fields

    $cmb = new_cmb2_box(array(
        'id' => 'homepage_metabox',
        'title' => __('Homepage Settings', 'textdomain'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_specific_pages', // Custom callback
    ));

    // Add the Repeater Field
    $cmb->add_field(array(
        'name' => __('Slider Hero', 'homepage-post'),
        'desc' => __('Add slider at the hero', 'homepage-post'),
        'id' => 'slider_home_gallery',
        'type' => 'group', // Group field type for repeater
        'options' => array(
            'group_title' => __('Image Slider {#}', 'homepage-post'), // Label for each group
            'add_button' => __('Add Another image', 'homepage-post'),
            'remove_button' => __('Remove image', 'homepage-post'),
            'sortable' => false, // Allow sorting of rules
            'closed' => true,
        ),
    ));

    // Add subfields inside the repeater
    $cmb->add_group_field('slider_home_gallery', array(
        'name' => __('image', 'homepage-post'),
        'id' => 'image_gallery',
        'type' => 'file_list', // File list is the closest to a gallery in CMB2
        'preview_size' => array(100, 100), // Thumbnail preview size
        'text' => array(
            'add_upload_files_text' => __('Add or Upload Images', 'homepage-post'), // Text for the button
            'remove_image_text' => __('Remove Image', 'homepage-post'),
            'file_text' => __('File:', 'homepage-post'),
            'file_download_text' => __('Download', 'homepage-post'),
            'remove_text' => __('Remove', 'homepage-post'),
        ),
        'query_args' => array(
            'type' => array('image/jpeg', 'image/png', 'image/gif'), // Allowed file types
        ),
    ));

    $cmb->add_field(array(
        'name' => __('Slider Content', 'homepage-post'),
        'desc' => __('Put text infront of slider', 'homepage-post'),
        'id' => 'slider_text',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 200, // Optional: set the editor's height
        ),
    ));

    // $cmb = new_cmb2_box(array(
    //     'id' => 'visi_abou_home_box',
    //     'title' => __('About and Visi', 'homepage-post'),
    //     'object_types' => array('page'), // This applies to the 'property' post type
    //     'context' => 'normal',
    //     'priority' => 'high',
    //     'show_on_cb' =>  'show_metabox_for_specific_pages', 
    //     'show_names' => true,
    // ));
    // $cmb->add_field(array(
    //     'name' => __('About Us Content', 'homepage-post'),
    //     'desc' => __('About Us Conten', 'homepage-post'),
    //     'id' => 'aboutus_text',
    //     'type' => 'textarea', // Group field type for repeater
    // ));
    // $cmb->add_field(array(
    //     'name' => __('Visi Content', 'homepage-post'),
    //     'desc' => __('Visi Conten', 'homepage-post'),
    //     'id' => 'visi_text',
    //     'type' => 'textarea', // Group field type for repeater
    // ));

    $cmb = new_cmb2_box(array(
        'id' => 'services_box',
        'title' => __('Our Services', 'homepage-post'),
        'object_types' => array('page'), // This applies to the 'property' post type
        'context' => 'normal',
        'priority' => 'high',
        'show_on_cb' => 'show_metabox_for_specific_pages',
        'show_names' => true,
    ));
    // Add subfields inside the services repeater
    $group_field_id = $cmb->add_field(array(
        'name' => __('Our Services', 'homepage-post'),
        'desc' => __('Our Services title , illustraion and description', 'homepage-post'),
        'id' => 'services_repeater',
        'type' => 'group', // Group field type for repeater
        'options' => array(
            'group_title' => __('Services {#}', 'homepage-post'), // Label for each group
            'add_button' => __('Add Another point', 'homepage-post'),
            'remove_button' => __('Remove point', 'homepage-post'),
            'sortable' => false, // Allow sorting of rules
            'closed' => true,
        ),
    ));

    $cmb->add_group_field($group_field_id, array(
        'name' => __('Service Title', 'homepage-post'),
        'desc' => __('Services Title', 'homepage-post'),
        'id' => 'service_title',
        'type' => 'text', // Group field type for repeater
    ));
    $cmb->add_group_field($group_field_id, array(
        'name' => __('Upload an Image', 'textdomain'),
        'desc' => __('Upload or select an image.', 'textdomain'),
        'id' => 'services_image',
        'type' => 'file',
        'options' => array(
            'url' => false, // Hide the URL field
        ),
        'text' => array(
            'add_upload_file_text' => __('Add Image', 'textdomain'), // Customize the button text
        ),
        'preview_size' => array(100, 100), // Image preview size
    ));

    $cmb->add_group_field($group_field_id,array(
        'name' => __('Services description', 'service-page'),
        'desc' => __('Put description', 'service-page'),
        'id' => 'description_services',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 45, // Optional: set the editor's height
        ),
    ));

    $cmb = new_cmb2_box(array(
        'id' => 'elevate_metabox',
        'title' => __('CTA Box Settings', 'textdomain'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_specific_pages', // Custom callback
    ));
    $cmb->add_field(array(
        'name' => __('CTA Title', 'homepage-post'),
        'desc' => __('put title on CTA section', 'homepage-post'),
        'id' => 'CTA_heading',
        'type' => 'text', // Group field type for repeater
    ));
    $cmb->add_field(array(
        'name' => __('CTA Desc', 'service-page'),
        'desc' => __('Put desc on CTA box', 'service-page'),
        'id' => 'cta_desc',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 75, // Optional: set the editor's height
        ),
    ));
    $cmb = new_cmb2_box(array(
        'id' => 'why_metabox',
        'title' => __('Why section', 'homepage-post'),
        'object_types' => array('page'), // This applies to the 'property' post type
        'context' => 'normal',
        'priority' => 'high',
        'show_on_cb' => 'show_metabox_for_specific_pages',
        'show_names' => true,
    ));
    $cmb->add_field(array(
        'name' => __('Why Section Title', 'homepage-post'),
        'desc' => __('put title on why section', 'homepage-post'),
        'id' => 'why_heading',
        'type' => 'text', // Group field type for repeater
    ));

    // Add subfields inside the repeater
    $group_field_id = $cmb->add_field(array(
        'name' => __('Why Us Content', 'homepage-post'),
        'desc' => __('Why Us Content', 'homepage-post'),
        'id' => 'why_us_content',
        'type' => 'group', // Group field type for repeater
        'options' => array(
            'group_title' => __('Why Us {#}', 'homepage-post'), // Label for each group
            'add_button' => __('Add Another point', 'homepage-post'),
            'remove_button' => __('Remove point', 'homepage-post'),
            'sortable' => false, // Allow sorting of rules
            'closed' => true,
        ),
    ));

    $cmb->add_group_field($group_field_id, array(
        'name' => __('Why Section Desctiption point', 'homepage-post'),
        'desc' => __('Why Section Desctiption point', 'homepage-post'),
        'id' => 'why_description',
        'type' => 'text', // Group field type for repeater
    ));
    $cmb->add_group_field($group_field_id, array(
        'name' => __('Upload an Image', 'textdomain'),
        'desc' => __('Upload or select an image.', 'textdomain'),
        'id' => 'why_image',
        'type' => 'file',
        'options' => array(
            'url' => false, // Hide the URL field
        ),
        'text' => array(
            'add_upload_file_text' => __('Add Image', 'textdomain'), // Customize the button text
        ),
        'preview_size' => array(100, 100), // Image preview size
    ));


    // Add subfields inside the repeater
    $group_field_portofolio = $cmb->add_field(array(
        'name' => __('Portodolio Content', 'homepage-post'),
        'desc' => __('Portodolio Content', 'homepage-post'),
        'id' => 'portofolio_content',
        'type' => 'group', // Group field type for repeater
        'options' => array(
            'group_title' => __('Portofolio {#}', 'homepage-post'), // Label for each group
            'add_button' => __('Add Another Portofolio', 'homepage-post'),
            'remove_button' => __('Remove Portofolio', 'homepage-post'),
            'sortable' => false, // Allow sorting of rules
            'closed' => true,
        ),
    ));

    $cmb->add_group_field($group_field_portofolio, array(
        'name' => __('Link Portofolio', 'homepage-post'),
        'desc' => __('Link Portofolio', 'homepage-post'),
        'id' => 'Link_portofolio',
        'type' => 'text', // Group field type for repeater
    ));
    $cmb->add_group_field($group_field_portofolio, array(
        'name' => __('Upload an Image', 'textdomain'),
        'desc' => __('Upload or select an image.', 'textdomain'),
        'id' => 'Image_portofolio',
        'type' => 'file',
        'options' => array(
            'url' => false, // Hide the URL field
        ),
        'text' => array(
            'add_upload_file_text' => __('Add Image', 'textdomain'), // Customize the button text
        ),
        'preview_size' => array(100, 100), // Image preview size
    ));
}

add_action('cmb2_admin_init', 'register_homepage_metabox');


function register_ourteam_metabox(){
    $cmb = new_cmb2_box(array(
        'id' => 'Team_metabox',
        'title' => __('Team Metabox', 'promos-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_specific_ourteam', // Custom callback
    ));

      // Add subfields inside the repeater
      $group_field_id = $cmb->add_field(array(
        'name' => __('Team Detail', 'homepage-post'),
        'desc' => __('Team Detail', 'homepage-post'),
        'id' => 'team_repeater',
        'type' => 'group', // Group field type for repeater
        'options' => array(
            'group_title' => __('Team {#}', 'homepage-post'), // Label for each group
            'add_button' => __('Add Another team', 'homepage-post'),
            'remove_button' => __('Remove team', 'homepage-post'),
            'sortable' => false, // Allow sorting of rules
            'closed' => true,
        ),
    ));

    $cmb->add_group_field($group_field_id, array(
        'name' => __('Name', 'homepage-post'),
        'desc' => __('Team Name', 'homepage-post'),
        'id' => 'name',
        'type' => 'text', // Group field type for repeater
    ));
    $cmb->add_group_field($group_field_id, array(
        'name' => __('Position', 'homepage-post'),
        'desc' => __('Team Position', 'homepage-post'),
        'id' => 'position',
        'type' => 'text', // Group field type for repeater
    ));
    $cmb->add_group_field($group_field_id, array(
        'name' => __('Upload an Image', 'textdomain'),
        'desc' => __('Upload or select an image.', 'textdomain'),
        'id' => 'ppicture',
        'type' => 'file',
        'options' => array(
            'url' => false, // Hide the URL field
        ),
        'text' => array(
            'add_upload_file_text' => __('Add Image', 'textdomain'), // Customize the button text
        ),
        'preview_size' => array(100, 100), // Image preview size
    ));

   

}

add_action('cmb2_admin_init', 'register_ourteam_metabox');


function register_collaboration_metabox(){
    $cmb = new_cmb2_box(array(
        'id' => 'Collaboration_metabox',
        'title' => __('Collaboration Metabox', 'promos-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_specific_collaboration', // Custom callback
    ));

    $cmb->add_field(array(
        'name' => __('Book a demo link', 'homepage-post'),
        'desc' => __('put link for book a demo', 'homepage-post'),
        'id' => 'demo_link',
        'type' => 'text', // Group field type for repeater
    ));

    $cmb = new_cmb2_box(array(
        'id' => 'section_collab_2_metabox',
        'title' => __('Collaboration Section 2', 'promos-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_specific_collaboration', // Custom callback
    ));

    $cmb->add_field(array(
        'name' => __('Section 2 title', 'homepage-post'),
        'desc' => __('put title for 2nd section', 'homepage-post'),
        'id' => '2nd_section_title',
        'type' => 'text', // Group field type for repeater
    ));
   
    $cmb->add_field(array(
        'name' => __('Section 2 Description', 'homepage-post'),
        'desc' => __('put description for 2nd section', 'homepage-post'),
        'id' => '2nd_section_description',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 200, // Optional: set the editor's height
        ),
    ));

    $cmb = new_cmb2_box(array(
        'id' => 'section_collab_3_metabox',
        'title' => __('Collaboration Section 3', 'promos-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_specific_collaboration', // Custom callback
    ));
    $cmb->add_field(array(
        'name' => __('Section 3 title', 'homepage-post'),
        'desc' => __('put title for 3rd section', 'homepage-post'),
        'id' => '3rd_section_title',
        'type' => 'text', // Group field type for repeater
    ));
   
    $cmb->add_field(array(
        'name' => __('Section 3 Description', 'homepage-post'),
        'desc' => __('put description for 3rd section', 'homepage-post'),
        'id' => '3rd_section_description',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 200, // Optional: set the editor's height
        ),
    ));

    $cmb = new_cmb2_box(array(
        'id' => 'section_collab_4_metabox',
        'title' => __('Collaboration Section 4', 'promos-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_specific_collaboration', // Custom callback
    ));
    $cmb->add_field(array(
        'name' => __('Section 4 title', 'homepage-post'),
        'desc' => __('put title for 4th section', 'homepage-post'),
        'id' => '4th_section_title',
        'type' => 'text', // Group field type for repeater
    ));
   
    $cmb->add_field(array(
        'name' => __('Section 4 Description', 'homepage-post'),
        'desc' => __('put description for 4th section', 'homepage-post'),
        'id' => '4th_section_description',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 200, // Optional: set the editor's height
        ),
    ));

}

add_action('cmb2_admin_init', 'register_collaboration_metabox');


add_action('cmb2_admin_init', 'register_product_property_metabox');
function register_product_property_metabox()
{
    // Check if we are in the admin area and editing a page
    if (!is_admin()) {
        return;
    }

    $post_id = isset($_GET['post']) ? absint($_GET['post']) : 0;
    $post_type = isset($_GET['post_type']) ? sanitize_text_field($_GET['post_type']) : '';

    // Ensure this is a page and a valid post ID
    if ($post_id && ($post_type === 'page' || get_post_type($post_id) === 'page')) {
        // Check the page template
        if (get_page_template_slug($post_id) === 'products-template.php') {
            $cmb = new_cmb2_box(array(
                'id' => 'product_property_metabox',
                'title' => __('Product Property Details', 'your-textdomain'),
                'object_types' => array('page'), // Post type
            ));

            // Add fields
            $cmb->add_field(array(
                'name' => __('Property Name', 'your-textdomain'),
                'id' => 'property_name',
                'type' => 'text',
            ));

            $cmb->add_field(array(
                'name' => __('Property Value', 'your-textdomain'),
                'id' => 'property_value',
                'type' => 'text',
            ));
        }
    }
}


function register_promos_page_metabox()
{
    $cmb = new_cmb2_box(array(
        'id' => 'promos_metabox',
        'title' => __('Promos Flash Deal Setting', 'promos-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_promos', // Custom callback
    ));

    $cmb->add_field(array(
        'name' => __('Period Text', 'promos-page'),
        'id' => 'flashdeal_period_text',
        'type' => 'text',
    ));

    $cmb->add_field(array(
        'name' => __('Promos Flash Deal Offers', 'property-post'),
        'desc' => __('Select the offers for flash deal.', 'promos-page'),
        'id' => 'flashdeal_collection', // The field ID
        'type' => 'post_search_text', // Type of field: post search
        'post_type' => 'offer', // The post type to link to
        'select_type' => 'checkbox', // Allow multiple selections
    ));

    $cmb = new_cmb2_box(array(
        'id' => 'festive_metabox',
        'title' => __('Festive Season Setting', 'promos-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_promos', // Custom callback
    ));

    $cmb->add_field(array(
        'name' => __('Period Text', 'promos-page'),
        'id' => 'festive_period_text',
        'type' => 'text',
    ));

    $cmb->add_field(array(
        'name' => __('Festive Season Offers', 'property-post'),
        'desc' => __('Select the offers for Festive Season.', 'promos-page'),
        'id' => 'festive_collection', // The field ID
        'type' => 'post_search_text', // Type of field: post search
        'post_type' => 'offer', // The post type to link to
        'select_type' => 'checkbox', // Allow multiple selections
    ));

}
add_action('cmb2_admin_init', 'register_promos_page_metabox');


function register_services_metabox()
{
    $cmb = new_cmb2_box(array(
        'id' => 'box_sec_1',
        'title' => __('Section 1', 'service-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_services', // Custom callback
    ));
    $cmb->add_field(array(
        'name' => __('Section 1 Content A', 'service-page'),
        'desc' => __('Put text on side A', 'service-page'),
        'id' => 'content_A_1',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 75, // Optional: set the editor's height
        ),
    ));
    $cmb->add_field(array(
        'name' => __('Section 1 Content B', 'service-page'),
        'desc' => __('Put text on side B', 'service-page'),
        'id' => 'content_B_1',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 200, // Optional: set the editor's height
        ),
    ));

    $cmb = new_cmb2_box(array(
        'id' => 'box_sec_2',
        'title' => __('Section 2', 'service-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_services', // Custom callback
    ));


    // Add subfields inside the repeater
    $group_field_id = $cmb->add_field(array(
        'name' => __('Our Services Slider', 'service-page'),
        'desc' => __('Our Services Slider', 'service-page'),
        'id' => 'our_services_slider',
        'type' => 'group', // Group field type for repeater
        'options' => array(
            'group_title' => __('Our Services {#}', 'service-page'), // Label for each group
            'add_button' => __('Add Another point', 'service-page'),
            'remove_button' => __('Remove point', 'service-page'),
            'sortable' => false, // Allow sorting of rules
            'closed' => true,
        ),
    ));

    $cmb->add_group_field($group_field_id, array(
        'name' => __('Services Title', 'service-page'),
        'desc' => __('Services Title', 'service-page'),
        'id' => 'services_title',
        'type' => 'text', // Group field type for repeater
    ));
    $cmb->add_group_field($group_field_id, array(
        'name' => __('Services Description', 'service-page'),
        'desc' => __('Services Description', 'service-page'),
        'id' => 'services_Description',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 200, // Optional: set the editor's height
        ),
    ));

    $cmb->add_group_field($group_field_id, array(
        'name' => __('Upload an Image', 'textdomain'),
        'desc' => __('Upload or select an image.', 'textdomain'),
        'id' => 'why_image',
        'type' => 'file',
        'options' => array(
            'url' => false, // Hide the URL field
        ),
        'text' => array(
            'add_upload_file_text' => __('Add Image', 'textdomain'), // Customize the button text
        ),
        'preview_size' => array(100, 100), // Image preview size
    ));

    $cmb = new_cmb2_box(array(
        'id' => 'box_sec_3',
        'title' => __('Section 3', 'service-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_services', // Custom callback
    ));


    // Add subfields inside the repeater
    $group_field_id = $cmb->add_field(array(
        'name' => __('How it Works', 'service-page'),
        'desc' => __('How it Works', 'service-page'),
        'id' => 'how_it_work_slider',
        'type' => 'group', // Group field type for repeater
        'options' => array(
            'group_title' => __('How {#}', 'service-page'), // Label for each group
            'add_button' => __('Add Another point', 'service-page'),
            'remove_button' => __('Remove point', 'service-page'),
            'sortable' => false, // Allow sorting of rules
            'closed' => true,
        ),
    ));

    $cmb->add_group_field($group_field_id, array(
        'name' => __('How Title', 'service-page'),
        'desc' => __('How Title', 'service-page'),
        'id' => 'how_title',
        'type' => 'text',
    ));
    $cmb->add_group_field($group_field_id, array(
        'name' => __('How Description', 'service-page'),
        'desc' => __('How Description', 'service-page'),
        'id' => 'how_Description',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 200, // Optional: set the editor's height
        ),
    ));


    $cmb = new_cmb2_box(array(
        'id' => 'box_sec_4',
        'title' => __('CTA Sectoion', 'service-page'),
        'object_types' => array('page'),
        'show_on_cb' => 'show_metabox_for_services', // Custom callback
    ));


    $cmb->add_field(array(
        'name' => __('CTA Titile', 'service-page'),
        'desc' => __('CTA Titile', 'service-page'),
        'id' => 'title_d',
        'type' => 'text',
    ));

    $cmb->add_field(array(
        'name' => __('CTA Description', 'service-page'),
        'desc' => __('CTA Description', 'service-page'),
        'id' => 'description_d',
        'type' => 'wysiwyg', // Group field type for repeater
        'options' => array(
            'textarea_rows' => 10, // Optional: define number of rows for textarea
            'wpautop' => true, // Optional: whether to automatically add <p> and <br> tags
            'editor_height' => 75, // Optional: set the editor's height
        ),
    ));

    $cmb->add_field(array(
        'name' => __('Link CTA', 'service-page'),
        'desc' => __('Link CTA', 'service-page'),
        'id' => 'link_d',
        'type' => 'text',
    ));
}

add_action('cmb2_admin_init', 'register_services_metabox');
?>