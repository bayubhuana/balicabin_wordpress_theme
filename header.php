<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <?php wp_head(); // Essential WordPress hook for loading styles, scripts, etc. ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); // Ensures compatibility with modern themes ?>

<header class="site-header">
    <div class="container">
        <div class="logo">
        <a href="https://balicabin.com/" class="custom-logo-link" rel="home" aria-current="page"><img width="504" height="276" src="https://balicabin.com/wp-content/uploads/2025/04/logo-03-1.png" sizes="(max-width: 504px) 100vw, 504px"></a>
        </div>

        <!-- Hamburger Menu Button -->
        <button class="menu-toggle" aria-label="Toggle Menu">&#9776;</button>

        <!-- Navigation Menu -->
        <nav class="main-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary', // Register this menu in functions.php
                'menu_class'     => 'menu',
                'container'      => 'div',
                'container_class' => 'menu-main-menu-container',
            ));
            ?>
        </nav>

        <!-- Social Media Icons -->
        <div class="socialmedia">.
        <a href="https://bookingku.bookandlink.com/booking-group.php?id=65505" class="booking_gorup">Book Now</a>
            <!-- <?php
            $whatsapp = get_option('whatsapp_link', '#');
            $email = get_option('email_link', '#');
            $instagram = get_option('instagram_link', '#');
            
            if($whatsapp){
                echo "<div class='whatsapp-icon'><a href='{$whatsapp}' target='_blank'></a></div>";
            }
            if($instagram){
                echo "<div class='instagram-icon'><a href='{$instagram}' target='_blank'></a></div>";
            }
            if($email){
                echo "<div class='email-icon'><a href='mailto:{$email}'></a></div>";
            }
            ?>
            -->
        </div>
    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.querySelector(".menu-toggle");
    const menuContainer = document.querySelector(".menu-main-menu-container");

    menuToggle.addEventListener("click", function () {
        menuContainer.classList.toggle("active");
    });
});
</script>
<script>
    var themeUrl = "<?php echo get_stylesheet_directory_uri(); ?>";
    console.log(themeUrl);
</script>
<?php wp_footer(); ?>
</body>
</html>
