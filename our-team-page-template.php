<?php
/*
Template Name: Our Team Template
*/
get_header();
$featured_image  = get_stylesheet_directory_uri()."/assets/img/villa_header_image_property.png";
$post = get_post( get_the_ID() );
$post_id = get_the_ID();
if($thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full')){
    $featured_image = $thumbnail;
}
?>
<?php
        if ($teamcontent = get_post_meta(get_the_ID(), 'team_repeater', true)){

                ?>
                <section class="sec_h_cp promos">
    <div class="overlay"></div>
    <img class= "bg_image" src="<?php echo  $featured_image?>"/>
    <div class="text_h_promo">
        <h1><?php
                echo pll__("MEET OUR TEAM");
                ?></h1>
    </div>
</section>
<section class="team_sec">
    <div class="team_div">
        <?php foreach ($teamcontent as $team) {
            $name = $team["name"];
            $position = $team ["position"];
            $image = $team["ppicture"];
            ?>
        <div class="each_team">
            <p class="name"><?php echo ($name)?></p>
            <img src="<?php echo ($image)?>" class="ppictre"/>
            <p class="position"><?php echo ($position)?></p>
        </div>
        
        <?php } ?>
    </div>
</section>
<?php } ?>
<?php
get_footer();
?>