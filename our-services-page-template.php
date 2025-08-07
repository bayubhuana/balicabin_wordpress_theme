<?php
/*
Template Name: Our Services Page Template
*/
get_header();
$featured_image = get_stylesheet_directory_uri() . "/assets/img/villa_header_image_property.png";
$post = get_post(get_the_ID());
$post_id = get_the_ID();
if ($thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full')) {
    $featured_image = $thumbnail;
}
?>
<section class="sec_h_cp services">
    <div class="overlay"></div>
    <img class="bg_image" src="<?php echo $featured_image ?>" />
    <div class="text_h_promo">
        <div class="promosheading">
            <?php
            echo $post->post_content;
            ?>
            <h5><?php
            echo pll__("OUR SERVICES");
            ?></h5>
        </div>
    </div>
</section>
<section class="sec_1 ourservices">
    <div class="c_sec_1">
        <div class="a1">
            <?php echo wpautop(get_post_meta(get_the_ID(), 'content_A_1', true)) ?>
        </div>
        <div class="b1">
            <?php echo wpautop(get_post_meta(get_the_ID(), 'content_B_1', true)) ?>
        </div>
    </div>

</section>
<?php
if ($services_collection = get_post_meta(get_the_ID(), 'our_services_slider', true)):
    ?>
    <section class="sec_2 ourservices">
        <h5><?php
        echo pll__("OUR SERVICES");
        ?></h5>

        <div class="slider_ourservices">
            <?php
            foreach ($services_collection as $service) { ?>
                <div class="slide_ourservices">
                    <div class="image_ill">
                        <img src=<?php echo $service["why_image"] ?> />
                    </div>
                    <div class="cntnt_slider">
                        <div class="tittle_servics">
                            <?php echo $service["services_title"] ?>
                        </div>
                        <div class="desc_servics">
                            <?php  echo$service["services_Description"] ?>
                        </div>
                    </div>
                </div>
            <?php }
            ?>
        </div>
    </section>
    <?php
endif;
?>

<?php
if ($how_it_work_slider = get_post_meta(get_the_ID(), 'how_it_work_slider', true)):
    ?>
    <section class="sec_3 ourservices">
        <h5><?php
        echo pll__("How it works");
        ?></h5>

        <div class="how_it_work">
            <?php
            $index = 0;
            foreach ($how_it_work_slider as $item) { 
                $index = $index + 1;
                ?>
                <div class="cntner_hiw">
                    <div class="desc_hiw">
                        <p class="t_hiw"><?php echo($item["how_title"])?></p>
                        <div class="d_hiw"><?php echo($item["how_Description"])?></div>
                    </div>
                    <div class="number_hiw">
                        <?php echo $index 
                    ?>
                    </div>
                </div>
            <?php }
            ?>
        </div>
    </section>
    <?php
endif;
?>
<?php
if ($CTA_heading = get_post_meta(get_the_ID(), 'title_d', true)):
    $CTA_desc = get_post_meta(get_the_ID(), 'description_d', true) != ""? get_post_meta(get_the_ID(), 'description_d', true) : "";
    $link_d = get_post_meta(get_the_ID(), 'link_d', true) != ""? get_post_meta(get_the_ID(), 'link_d', true) : "";
    ?>
<section class="cta_sec">
    <div class="cntn_cta">
    <h2><?php echo $CTA_heading ?></h2>
            <p><?php echo $CTA_desc?></p>
            <a href="<?php echo $link_d?>" class="cta_link noicon"><?php echo  pll__("Learn More");?></a>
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