<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <?php
            $footer_content = get_option('footer_content', '#');
            echo ($footer_content);
            ?>
            <div class="footersocialmedia">
                <?php
                $whatsapp = get_option('whatsapp_link', '#');
                $email = get_option('email_link', '#');
                $instagram = get_option('instagram_link', '#');

                if ($whatsapp) {
                    echo "<div class='whatsapp-icon'><a href='$whatsapp'></a></div>";
                }
                if ($instagram) {
                    echo "<div class='instagram-icon'><a href='$instagram'></a></div>";
                }
                if ($email) {
                    echo "<div class='email-icon'><a href='$email'></a></div>";
                }
                ?>
            </div>
            <div class="copyright">
                Copyright <?php echo date("Y"); ?>. Bali Cabin <br>
                Built by BC Solutions
            </div>
        </div>
        <div class="map-content-footer" id="map-content-footer"></div>
    </div>
</footer>

<!-- Custom Loader -->
<div id="custom-loader">
    <div class="loader-inner">
        <?php if (has_custom_logo()) {
            the_custom_logo(); // Display the custom logo
        } ?>
    </div>
</div>

<!-- Loader Styles -->
<style>
    #custom-loader {
        position: fixed;
        z-index: 999999;
        top: 0; left: 0; right: 0; bottom: 0;
        background: #000000f2;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: transform 0.6s ease, opacity 0.6s ease;
    }

    #custom-loader.slide-up {
        transform: translateY(-100%);
        opacity: 0;
    }

    .loader-inner {
        text-align: center;
    }

    .loader-inner img {
        width: 150px;
        height: 150px;
        object-fit: contain;
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #ddd;
        border-top-color: #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 10px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<!-- Loader Script -->
<script>
    Pace.on('done', function () {
        const loader = document.getElementById('custom-loader');
        loader.classList.add('slide-up');
        setTimeout(() => {
            loader.style.display = 'none';
        }, 700);
    });
</script>

<?php wp_footer(); ?>
</body>
</html>
