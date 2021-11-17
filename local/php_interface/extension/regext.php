<?php
//CJSCore::Init();
//Плагин PopUp окон
CJSCore::RegisterExt('fancybox', [
    'js' => '/local/php_interface/extension/js/fancybox/jquery.fancybox.min.js',
    'css' => '/local/php_interface/extension/js/fancybox/jquery.fancybox.min.css',
    'rel' => 'jquery3'
]);

//Плагин Swiper слайдра https://swiperjs.com/get-started/
CJSCore::RegisterExt('swiper', [
    'js' => '/local/php_interface/extension/js/swiper/swiper-bundle.min.js',
    'css' => '/local/php_interface/extension/js/swiper/swiper-bundle.min.css',
]);