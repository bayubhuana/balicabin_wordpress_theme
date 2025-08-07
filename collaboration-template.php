<?php
/*
Template Name: Collaboration Template
*/
get_header();
$featured_image = get_stylesheet_directory_uri() . "/assets/img/villa_header_image_property.png";
$post = get_post(get_the_ID());
$post_id = get_the_ID();
if ($thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full')) {
    $featured_image = $thumbnail;
}
$bookdemo = get_post_meta(get_the_ID(), 'demo_link', true) ? get_post_meta(get_the_ID(), 'demo_link', true) : "";
$consultation_link = get_option('consultation_link', '');

$secondtitle = get_post_meta(get_the_ID(), '2nd_section_title', true) ? get_post_meta(get_the_ID(), '2nd_section_title', true) : "";
$secondtdescription = get_post_meta(get_the_ID(), '2nd_section_description', true) ? get_post_meta(get_the_ID(), '2nd_section_description', true) : "";

$thirdtitle = get_post_meta(get_the_ID(), '3rd_section_title', true) ? get_post_meta(get_the_ID(), '3rd_section_title', true) : "";
$thirdtdescription = get_post_meta(get_the_ID(), '3rd_section_description', true) ? get_post_meta(get_the_ID(), '3rd_section_description', true) : "";

$fourthtitle = get_post_meta(get_the_ID(), '4th_section_title', true) ? get_post_meta(get_the_ID(), '4th_section_title', true) : "Our Products";
$fourthdescription = get_post_meta(get_the_ID(), '4th_section_description', true) ? get_post_meta(get_the_ID(), '4th_section_description', true) : "";

?>
<section class="sec_h_cp collaboration">
    <div class="overlay"></div>
    <img class="bg_image" src="<?php echo $featured_image ?>" />
    <div class="text_h_promo">
        <div class="promosheading">
            <?php
            echo $post->post_content;
            ?>
            <h5><?php
            echo pll__("HOSPITALITY MANAGEMENT");
            ?></h5>
            <p> Inspiring Collaboration, Unforgettable Service </p>
            <div class="cntainer_button">
                <a href="<?php echo $consultation_link ?>"><button
                        class="console"><?php echo pll__("Free Consultation"); ?></button></a>
                <a href="<?php echo $bookdemo ?>"><button
                        class="demobtn"><?php echo pll__("Book a demo"); ?></button></a>
            </div>
        </div>
    </div>
</section>
<?php if ($secondtitle): ?>
    <section class="sec_2 collabs">
        <h3><?php echo ($secondtitle) ?></h3>
        <?php echo ($secondtdescription) ?>
    </section>
<?php endif; ?>
<section class="contact_collabs">
    <div class="cont_1">

    </div>
    <div class="cont_2">

    </div>
</section>
<section class="contact_section">
    <div class="div_contact_section">
        <div class="d_1">
            <h2><?php echo $thirdtitle ?></h2>
            <?php echo $thirdtdescription ?>
            <p><?php echo pll__("Contact us for a free consultation?"); ?></p>
            <div class="button_box">
                <button class="b_consult"><?php echo pll__("Free Consultation"); ?></button>
                <div class="c_consult">
                    <p>
                        <storng>Email Support</storng>
                    </p>
                    <a>balicabinforyou@gmail.com</a>
                </div>
            </div>
        </div>
        <div class="d_2">
            <label class="name">Name
                <input type="text"></input>
            </label>
            <label class="half">Email
                <input type="text"></input>
            </label>
            <label class="half">Whatsapp Number
                <input type="text"></input>
            </label>
            <label>Property
                <textarea></textarea>
            </label>
            <label>Message
                <textarea></textarea>
            </label>
            <div class="div_column">
                <p><?php echo pll__("Make sure the data you fill in is correct/appropriate before sending") ?></p>
                <button><?php echo pll__("Send") ?></button>
            </div>

        </div>
    </div>
</section>
<?php
$query = new WP_Query(array(
    'post_type' => 'property', // Custom post type
    'posts_per_page' => 10, // Number of posts to show
));
if ($query->have_posts()): ?>
    <section class="another_product">
        <div class="div_sec_ap">
            <div class="d_headline">
                <h3><?php echo $fourthtitle ?></h3>
                <p><?php echo $fourthdescription ?></p>
            </div>
            <div class="slider_an_op">
                <?php   while ($query->have_posts()) : 
                    $query->the_post(); 
                    $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    $default_image = plugins_url('balicabin/assets/img/default.png');

                    $terms = get_the_terms(get_the_ID(), 'property_region');
                ?>
                <div class="each_prop">
                    <?php if (!empty($terms) && !is_wp_error($terms)) {
                        foreach ($terms as $term) { ?>
                    <div class="regionbox"><?php echo $term->name ?></div>
                    <?php } } ?>
                    <img class="thumb" src="<?php echo !empty($thumbnail) ? $thumbnail : $default_image; ?>">
                    <p class="P_title"><?php the_title(); ?></p>
                    <p class="desc_prop"><?php echo strip_tags(get_the_excerpt()); ?></p>
                    <a class="linkprop" href="<?php the_permalink(); ?>">Learn More</a>
                </div>
              <?php endwhile; ?>
            </div>
        </div>
    </section>

    <?php
endif;
?>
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