<?php
/*
Template Name: Promos Page Template
*/
get_header();
$featured_image = get_stylesheet_directory_uri() . "/assets/img/villa_header_image_property.png";
$post = get_post(get_the_ID());
$post_id = get_the_ID();
if ($thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full')) {
    $featured_image = $thumbnail;
}
?>
<section class="sec_h_cp promos">
    <div class="overlay"></div>
    <img class="bg_image" src="<?php echo $featured_image ?>" />
    <div class="text_h_promo">
        <h1>PROMOS</h1>
        <div class="promosheading">
            <?php
            echo $post->post_content;
            ?>
            <h5><?php
            echo pll__("Direct Book Only!");
            ?></h5>
        </div>
    </div>
</section>
<?php
$class = "hide";
$period = "";
$flashdeals = get_post_meta(get_the_ID(), 'flashdeal_collection', true);
if (!empty($flashdeals)) {
    $class = "";
    $period = get_post_meta($post_id, 'flashdeal_period_text', true);
}

?>
<section class="flash_deal_sec hide <?php echo $class ?>">
    <div class="fd_box">
        <div class="t_div">
            <h3 class="fdheading"><?php
            echo pll__("FLASH DEAL");
            ?></h3>
            <p>
                <?php echo ($period); ?>
            </p>
        </div>
        <div class="collc_fd">

            <?php if (!empty($flashdeals)) {
                $flashdeals = explode(",", $flashdeals);
                foreach ($flashdeals as $offer) {
                    $offertitle = get_the_title($offer);
                    $post_url = get_permalink($offer);
                    $thumbnail_url = get_the_post_thumbnail_url($offer, 'full') != "" ? get_the_post_thumbnail_url($offer, 'full') : plugins_url('balicabin/assets/img/default.png');
                    $link_promo = get_post_meta($offer, 'offer_link', true) ? get_post_meta($offer, 'offer_link', true) : "";

                    $html = "";
                    $html .= "<div class='eachfd'>
               <img src ='" . $thumbnail_url . "' /> 
               <p class='fdname'>" . $offertitle . "</p>
               <p class='fdprice'>IDR 600.000/Night</p>
               <p class='tandc'>" . pll__("*Syarat dan ketentuan berlaku") . "</p>
               <a  href='" . $link_promo . "'><button class='fdbook'>" . pll__("Book Now") . "</button></a>
               </div>";

                    echo ($html);
                }
            }

            ?>
        </div>
    </div>
</section>
<?php
$args = array(
    'post_type' => 'offer',  // Specify the custom post type
    'posts_per_page' => -1,       // Retrieve all posts
    'post_status' => 'publish' // Optional: Ensure only published posts are returned
);
$query = new WP_Query($args);
if ($query->have_posts()) {
    ?>
    <section class="flash_deal_sec <?php echo $class ?>">
        <div class="fd_box">
            <div class="t_div">
                <h3 class="fdheading"><?php
                echo pll__("FESTIVE SEASON");
                ?></h3>
                <p>
                    <?php echo ($period); ?>
                </p>
            </div>
            <div class="collc_fd">
                <?php
                while ($query->have_posts()):
                    $query->the_post();
                    $post_id = get_the_ID();

                    $offertitle = get_the_title($post_id);
                    $post_url = get_post_meta(get_the_ID(), 'offer_link', true) ? get_post_meta(get_the_ID(), 'offer_link', true) : "";
                    $thumbnail_url = get_the_post_thumbnail_url($post_id, 'full') != "" ? get_the_post_thumbnail_url($post_id, 'full') : plugins_url('balicabin/assets/img/default.png');
                    $offer_price = get_post_meta(get_the_ID(), 'offer_link', true) ? get_post_meta(get_the_ID(), 'offer_price', true) : "TBA";
                    echo "<div class='eachfd'>
                        <img src ='" . $thumbnail_url . "' /> 
                        <p class='fdname'>" . $offertitle . "</p>
                        <p class='fdprice'>".$offer_price."</p>
                        <p class='tandc'>" . pll__("*Syarat dan ketentuan berlaku") . "</p>
                        <a href='".$post_url."' ><button class='fdbook'>" . pll__("Book Now") . "</button></a>
                        </div>";
                endwhile;
                wp_reset_postdata();
}
?>
        </div>
    </div>
</section>
<?php
get_footer();
?>