/*
$(document).ready(function() {

    $(".popup_image").fancybox();

    (function($) {
        $(function() {

            $('ul.tabs__caption').on('click', 'li:not(.active)', function() {
                $(this)
                    .addClass('active').siblings().removeClass('active')
                    .closest('div.tabs').find('div.tabs__content').removeClass('active').eq($(this).index()).addClass('active');
            });

        });
    })(jQuery);


    var mySwiperAdvante = new Swiper('.swiper-container', {
        pagination: {
            el: '.swiper-pagination',
        },
        breakpoints: {
            1200: {
                slidesPerView: 2,
                spaceBetween: 50,
            },
        }
    })

    var mySwiperMain = new Swiper('.swiper-container-main')

});

var jsMain = {
    'init': function () {

    },
    'dropBlock': function (el) {
        $(el).closest('.drop-block').find('.drop-block-text').slideToggle('fast');
        $(el).closest('.drop-block').find('.drop-block-title-close').slideToggle('fast');
        $(el).closest('.drop-block').find('.drop-block-button-more').slideToggle('fast');
    },
    'dropBlockImage': function (el) {
        $(el).closest('.drop-block-image').find('.drop-block-image-text').slideToggle('fast');
        $(el).closest('.drop-block-image').find('.drop-block-image-title-close').slideToggle('fast');
        $(el).closest('.drop-block-image').find('.drop-block-image-button-more').slideToggle('fast');
    }
}*/
