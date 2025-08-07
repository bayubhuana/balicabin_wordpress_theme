
window.paceOptions = {
    ajax: true, // Monitor AJAX requests
    document: true, // Monitor document loading
    eventLag: true, // Monitor event loop lag
    elements: {
      selectors: ['.my-page']
    },
    restartOnPushState: true,
    restartOnRequestAfter: true
  };

  Pace.on('start', function() {
    console.log('Loading started');
});

Pace.on('done', function() {
    console.log('Loading done');
});

jQuery(document).ready(function($) {
    if ($('.slider_h_s').length > 0) {
        var sliderpropimage = jQuery('.slider_h_s').slick({
            infinite: true,
            autoplay:true,
        });
    }
    if ($('.slider_an_op').length > 0) {
        var sliderpropimage = jQuery('.slider_an_op').slick({
            infinite: true,
            autoplay:true,
            variableWidth: true,
        });
    }
    if ($('.slider_ourservices').length > 0) {
        var slider_ourservices = jQuery('.slider_ourservices').slick({
            infinite: true,
            autoplay:true,
            dots:true,
            variableWidth: true,
            autoplaySpeed: 8000,
        });
    }
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", function () {
            checkMobile();
        });
    } else {
        checkMobile();
    }
})

function checkMobile(){
    let sliderActivated = false;
    let sliderActivated_cpoint = false;
    let sliderActivated_p_div = false;

    function toggleSlick() {
        
        if (window.innerWidth <= 1100) {
            jQuery(".collc_fd").slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                dots:true,
                variableWidth:true,
                autoplay: false,
                autoplaySpeed: 3000,
                centerMode: false, 
                cssEase: 'linear',
            });
            jQuery(".how_it_work").slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                dots:true,
                variableWidth:true,
                autoplay: false,
                autoplaySpeed: 3000,
                centerMode: false, 
                cssEase: 'linear',
            });
            if (!sliderActivated) {
                jQuery(".s_box").slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots:true,
                    variableWidth:true,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    centerMode: true, 
                    cssEase: 'linear',
                });
                sliderActivated = true;
            }
            if (!sliderActivated_cpoint) {
                jQuery(".c_point").slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots:true,
                    variableWidth:true,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    centerMode: true, 
                    cssEase: 'linear',
                });
                sliderActivated_cpoint = true;
            }
            if (!sliderActivated_p_div) {
                jQuery(".p_div").slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots:false,
                    variableWidth:true,
                    autoplay: true,
                    autoplaySpeed: 0,
                    speed: 6000, 
                    centerMode: true, 
                    cssEase: 'linear',
                });
                sliderActivated_p_div = true;
            }
        } 
        
        
        else {
            // if (sliderActivated) {
            //     jQuery(".s_box").slick("unslick");
            //     sliderActivated = false;
            // }
            // if (sliderActivated_cpoint) {
            //     jQuery(".c_point").slick("unslick");
            //     sliderActivated_cpoint = false;
            // }
            // if (sliderActivated_p_div) {
            //     jQuery(".p_div").slick("unslick");
            //     sliderActivated_p_div = false;
            // }
        }
    }

    // Run on load
    toggleSlick();

    // Run on resize
    window.addEventListener("resize", toggleSlick);
}
// document.addEventListener("DOMContentLoaded", function () {
//     let sliderActivated = false;
//     let sliderActivated_cpoint = false;
//     let sliderActivated_p_div = false;

//     function toggleSlick() {
        
//         if (window.innerWidth <= 768) {
            
//             if (!sliderActivated) {
//                 jQuery(".s_box").slick({
//                     slidesToShow: 1,
//                     slidesToScroll: 1,
//                     dots:true,
//                     variableWidth:true,
//                     autoplay: true,
//                     autoplaySpeed: 3000,
//                     centerMode: true, 
//                     cssEase: 'linear',
//                 });
//                 sliderActivated = true;
//             }
//             if (!sliderActivated_cpoint) {
//                 jQuery(".c_point").slick({
//                     slidesToShow: 1,
//                     slidesToScroll: 1,
//                     dots:true,
//                     variableWidth:true,
//                     autoplay: true,
//                     autoplaySpeed: 3000,
//                     centerMode: true, 
//                     cssEase: 'linear',
//                 });
//                 sliderActivated_cpoint = true;
//             }
//             if (!sliderActivated_p_div) {
//                 jQuery(".p_div").slick({
//                     slidesToShow: 1,
//                     slidesToScroll: 1,
//                     dots:false,
//                     variableWidth:true,
//                     autoplay: true,
//                     autoplaySpeed: 0,
//                     speed: 6000, 
//                     centerMode: true, 
//                     cssEase: 'linear',
//                 });
//                 sliderActivated_p_div = true;
//             }
//         } 
        
        
//         else {
//             // if (sliderActivated) {
//             //     jQuery(".s_box").slick("unslick");
//             //     sliderActivated = false;
//             // }
//             // if (sliderActivated_cpoint) {
//             //     jQuery(".c_point").slick("unslick");
//             //     sliderActivated_cpoint = false;
//             // }
//             // if (sliderActivated_p_div) {
//             //     jQuery(".p_div").slick("unslick");
//             //     sliderActivated_p_div = false;
//             // }
//         }
//     }

//     // Run on load
//     toggleSlick();

//     // Run on resize
//     window.addEventListener("resize", toggleSlick);
// });

