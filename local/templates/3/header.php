<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
//IncludeTemplateLangFile(__FILE__);
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Localization\Loc;
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width">
    <!--    <meta name="viewport" content="width=640, initial-scale=0.5, minimal-ui">-->
    <?$APPLICATION->ShowHead();?>
    <title><?$APPLICATION->ShowTitle()?></title>


	<?/*<link rel="icon" href="/local/templates/3/img/favicon.ico" />
	<link rel="apple-touch-icon" href="/local/templates/3/img/favicons/apple-touch-icon.png" />
	<link rel="apple-touch-icon" href="/local/templates/3/img/favicons/apple-touch-icon-76x76.png" sizes="76x76" />
	<link rel="apple-touch-icon" href="/local/templates/3/img/favicons/apple-touch-icon-120x120.png" sizes="120x120" />
	<link rel="apple-touch-icon" href="/local/templates/3/img/favicons/apple-touch-icon-152x152.png" sizes="152x152" />
*/?>


    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://api-maps.yandex.ru/2.1/?apikey=84691fab-0e6d-4a82-aeb8-8b731d60669d&lang=ru_RU"
            type="text/javascript"></script>
    <!-- Yandex.Metrika counter --> 
    <script type="text/javascript"> (function (d, w, c) { (w[c] = w[c] || []).push(function() { try { w.yaCounter31667446 = new Ya.Metrika({ id:31667446, clickmap:true, trackLinks:true, accurateTrackBounce:true, webvisor:true }); } catch(e) { } }); var n = d.getElementsByTagName("script")[0], s = d.createElement("script"), f = function () { n.parentNode.insertBefore(s, n); }; s.type = "text/javascript"; s.async = true; s.src = "https://mc.yandex.ru/metrika/watch.js"; if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); } })(document, window, "yandex_metrika_callbacks"); </script> <noscript><div><img src="https://mc.yandex.ru/watch/31667446" style="position:absolute; left:-9999px;" alt="" /></div></noscript> <!-- /Yandex.Metrika counter -->

    <!-- VK Pixel -->
    <script type="text/javascript">!function(){var t=document.createElement("script");t.type="text/javascript",t.async=!0,t.src="https://vk.com/js/api/openapi.js?169",t.onload=function(){VK.Retargeting.Init("VK-RTRG-1149093-fnROh"),VK.Retargeting.Hit()},document.head.appendChild(t)}();</script><noscript><img src="https://vk.com/rtrg?p=VK-RTRG-1149093-fnROh" style="position:fixed; left:-999px;" alt=""/></noscript>
    <!-- VK Pixel -->
    
    <!-- Rating Mail.ru counter -->
    <script type="text/javascript">
    var _tmr = window._tmr || (window._tmr = []);
    _tmr.push({id: "3247494", type: "pageView", start: (new Date()).getTime(), pid: "USER_ID"});
    (function (d, w, id) {
      if (d.getElementById(id)) return;
      var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id;
      ts.src = "https://top-fwz1.mail.ru/js/code.js";
      var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);};
      if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); }
    })(document, window, "topmailru-code");
    </script><noscript><div>
    <img src="https://top-fwz1.mail.ru/counter?id=3247494;js=na" style="border:0;position:absolute;left:-9999px;" alt="Top.Mail.Ru" />
    </div></noscript>
    <!-- //Rating Mail.ru counter -->
            
    <?

    //CJSCore::Init('jquery3');
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/vendor/select2.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/vendor/slick.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/vendor/jquery.fancybox.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/vendor/aos.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/fonts.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/style.css");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/vendor/jquery-3.5.1.min.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/vendor/select2.min.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/vendor/slick.min.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/vendor/jquery.fancybox.min.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/vendor/aos.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/vendor/plugin.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/vendor/sly.min.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/script.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/map.js");
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/single-map.js");
    ?>
    <script>
        window.addEventListener('onBitrixLiveChat', function(event){
            var widget = event.detail.widget;
            widget.setOption('checkSameDomain', false);
        });
    </script>
</head>
    <body>



    <div class="hidden">
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
            <symbol id="icon-arrow-long" viewBox="0 0 48 26">
                <rect y="11" width="45" height="4" rx="2" fill="currentColor" />
                <path d="M35 24L46 13L35 2" stroke="currentColor" stroke-width="4" stroke-linecap="round"
                      stroke-linejoin="round" fill="transparent" />
            </symbol>
            <symbol id="icon-arrow" viewBox="0 0 10 6">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      fill="transparent" />
            </symbol>
            <symbol id="icon-burger" viewBox="0 0 20 15">
                <path d="M1 7.5H19M1 1.5H19M1 13.5H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" fill="transparent" />
            </symbol>
            <symbol id="icon-chat" viewBox="0 0 21 21">
                <path
                        d="M19.7354 13.7747C19.7354 14.3052 19.5246 14.8139 19.1496 15.1889C18.7745 15.564 18.2658 15.7747 17.7354 15.7747H5.73535L1.73535 19.7747V3.77472C1.73535 3.24429 1.94607 2.73558 2.32114 2.36051C2.69621 1.98543 3.20492 1.77472 3.73535 1.77472H17.7354C18.2658 1.77472 18.7745 1.98543 19.1496 2.36051C19.5246 2.73558 19.7354 3.24429 19.7354 3.77472V13.7747Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="currentColor" />
            </symbol>
            <symbol id="icon-check" viewBox="0 0 11 9">
                <path d="M10 1L3.8125 8L1 4.81818" fill="transparent" stroke="currentColor" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-close" viewBox="0 0 15 15">
                <path d="M13.5562 1.8112L1.55615 13.8112M1.55615 1.8112L13.5562 13.8112" stroke="currentColor"
                      fill="transparent" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-doc" viewBox="0 0 19 23">
                <path
                        d="M11.5137 1.05908H3.51367C2.98324 1.05908 2.47453 1.2698 2.09946 1.64487C1.72439 2.01994 1.51367 2.52865 1.51367 3.05908V19.0591C1.51367 19.5895 1.72439 20.0982 2.09946 20.4733C2.47453 20.8484 2.98324 21.0591 3.51367 21.0591H15.5137C16.0441 21.0591 16.5528 20.8484 16.9279 20.4733C17.303 20.0982 17.5137 19.5895 17.5137 19.0591V7.05908M11.5137 1.05908L17.5137 7.05908M11.5137 1.05908V7.05908H17.5137M13.5137 12.0591H5.51367M13.5137 16.0591H5.51367M7.51367 8.05908H5.51367"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="transparent" />
            </symbol>
            <symbol id="icon-facebook" viewBox="0 0 12 24">
                <path d="M3 8H0V12H3V24H8V12H11.642L12 8H8V6.333C8 5.378 8.192 5 9.115 5H12V0H8.192C4.596 0 3 1.583 3 4.615V8Z"
                      fill="currentColor" />
            </symbol>
            <symbol id="icon-gift" viewBox="0 0 37 37">
                <path
                        d="M31.7 18.5V32C31.7 33.6569 30.3569 35 28.7 35H8.3C6.64314 35 5.3 33.6569 5.3 32V18.5M18.5 35V10.25M18.5 10.25H11.075C9.98098 10.25 8.93177 9.8154 8.15818 9.04182C7.3846 8.26823 6.95 7.21902 6.95 6.125C6.95 5.03098 7.3846 3.98177 8.15818 3.20818C8.93177 2.4346 9.98098 2 11.075 2C16.85 2 18.5 10.25 18.5 10.25ZM18.5 10.25H25.925C27.019 10.25 28.0682 9.8154 28.8418 9.04182C29.6154 8.26823 30.05 7.21902 30.05 6.125C30.05 5.03098 29.6154 3.98177 28.8418 3.20818C28.0682 2.4346 27.019 2 25.925 2C20.15 2 18.5 10.25 18.5 10.25ZM5 18.5H32C33.6569 18.5 35 17.1569 35 15.5V13.25C35 11.5931 33.6569 10.25 32 10.25H5C3.34315 10.25 2 11.5931 2 13.25V15.5C2 17.1569 3.34314 18.5 5 18.5Z"
                        stroke="currentColor" fill="transparent" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-group" viewBox="0 0 38 31">
                <path
                        d="M27.1818 30V26.7778C27.1818 25.0686 26.4922 23.4294 25.2647 22.2209C24.0372 21.0123 22.3723 20.3333 20.6364 20.3333H7.54545C5.80949 20.3333 4.14463 21.0123 2.91712 22.2209C1.68961 23.4294 1 25.0686 1 26.7778V30M37 30V26.7778C36.9989 25.3499 36.5162 23.9628 35.6277 22.8343C34.7392 21.7058 33.4951 20.8997 32.0909 20.5428M25.5455 1.20944C26.9534 1.56437 28.2013 2.37057 29.0925 3.50094C29.9837 4.63132 30.4674 6.02156 30.4674 7.4525C30.4674 8.88344 29.9837 10.2737 29.0925 11.4041C28.2013 12.5344 26.9534 13.3406 25.5455 13.6956M20.6364 7.44444C20.6364 11.0036 17.7059 13.8889 14.0909 13.8889C10.476 13.8889 7.54545 11.0036 7.54545 7.44444C7.54545 3.88528 10.476 1 14.0909 1C17.7059 1 20.6364 3.88528 20.6364 7.44444Z"
                        stroke="currentColor" fill="transparent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-house" viewBox="0 0 34 36">
                <path
                        d="M12 34V20.5C12 18.8431 13.3431 17.5 15 17.5H19C20.6569 17.5 22 18.8431 22 20.5V34M32 30.7V14.0263C32 13.0954 31.5679 12.2173 30.8303 11.6493L18.8303 2.40932C17.7515 1.57863 16.2485 1.57863 15.1697 2.40932L3.16972 11.6493C2.43214 12.2173 2 13.0954 2 14.0263V30.7C2 31.5752 2.35119 32.4146 2.97631 33.0335C3.60143 33.6523 4.44928 34 5.33333 34H28.6667C29.5507 34 30.3986 33.6523 31.0237 33.0335C31.6488 32.4146 32 31.5752 32 30.7Z"
                        stroke="currentColor" fill="transparent" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-instagram" viewBox="0 0 22 23">
                <path
                        d="M10.9655 2.89011C13.8933 2.89011 14.2406 2.90107 15.3974 2.95407C18.3691 3.08932 19.7571 4.4993 19.8924 7.44902C19.9454 8.60497 19.9554 8.95221 19.9554 11.88C19.9554 14.8087 19.9444 15.155 19.8924 16.311C19.7562 19.258 18.3718 20.6707 15.3974 20.8059C14.2406 20.8589 13.8951 20.8699 10.9655 20.8699C8.03772 20.8699 7.69048 20.8589 6.53453 20.8059C3.55557 20.6698 2.17483 19.2534 2.03959 16.3101C1.98659 15.1541 1.97562 14.8078 1.97562 11.8791C1.97562 8.9513 1.9875 8.60497 2.03959 7.44811C2.17574 4.4993 3.56014 3.0884 6.53453 2.95316C7.6914 2.90107 8.03772 2.89011 10.9655 2.89011ZM10.9655 0.913574C7.98747 0.913574 7.61464 0.926367 6.44498 0.979367C2.46267 1.16213 0.249466 3.37168 0.0667069 7.35764C0.0127931 8.52821 0 8.90104 0 11.8791C0 14.8571 0.0127931 15.2309 0.0657931 16.4005C0.248552 20.3828 2.4581 22.5961 6.44407 22.7788C7.61464 22.8318 7.98747 22.8446 10.9655 22.8446C13.9436 22.8446 14.3173 22.8318 15.487 22.7788C19.4656 22.5961 21.6843 20.3865 21.8643 16.4005C21.9182 15.2309 21.931 14.8571 21.931 11.8791C21.931 8.90104 21.9182 8.52821 21.8652 7.35856C21.6861 3.3799 19.4738 1.16304 15.4879 0.980281C14.3173 0.926367 13.9436 0.913574 10.9655 0.913574V0.913574ZM10.9655 6.2483C7.85588 6.2483 5.33472 8.76945 5.33472 11.8791C5.33472 14.9887 7.85588 17.5108 10.9655 17.5108C14.0752 17.5108 16.5963 14.9896 16.5963 11.8791C16.5963 8.76945 14.0752 6.2483 10.9655 6.2483ZM10.9655 15.5343C8.94695 15.5343 7.31034 13.8986 7.31034 11.8791C7.31034 9.86052 8.94695 8.22392 10.9655 8.22392C12.9841 8.22392 14.6207 9.86052 14.6207 11.8791C14.6207 13.8986 12.9841 15.5343 10.9655 15.5343ZM16.8193 4.71038C16.0919 4.71038 15.5025 5.29978 15.5025 6.02625C15.5025 6.75271 16.0919 7.34211 16.8193 7.34211C17.5457 7.34211 18.1342 6.75271 18.1342 6.02625C18.1342 5.29978 17.5457 4.71038 16.8193 4.71038Z"
                        fill="currentColor" />
            </symbol>
            <symbol id="icon-installation" viewBox="0 0 33 33">
                <path
                        d="M20.0866 8.0199C19.7878 8.32481 19.6204 8.73475 19.6204 9.16171C19.6204 9.58866 19.7878 9.9986 20.0866 10.3035L22.6965 12.9134C23.0014 13.2122 23.4113 13.3796 23.8383 13.3796C24.2653 13.3796 24.6752 13.2122 24.9801 12.9134L31.1295 6.76391C31.9497 8.57643 32.1981 10.5959 31.8415 12.5531C31.4849 14.5103 30.5402 16.3124 29.1335 17.7192C27.7267 19.126 25.9246 20.0706 23.9674 20.4272C22.0102 20.7838 19.9907 20.5355 18.1782 19.7153L6.90693 30.9865C6.25801 31.6354 5.3779 32 4.4602 32C3.5425 32 2.66238 31.6354 2.01347 30.9865C1.36456 30.3376 1 29.4575 1 28.5398C1 27.6221 1.36456 26.742 2.01347 26.0931L13.2847 14.8218C12.4645 13.0093 12.2162 10.9898 12.5728 9.03261C12.9294 7.07537 13.874 5.27329 15.2808 3.86653C16.6876 2.45977 18.4897 1.51514 20.4469 1.15852C22.4041 0.801909 24.4236 1.05025 26.2361 1.87045L20.103 8.00359L20.0866 8.0199Z"
                        stroke="currentColor" fill="transparent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-lang" viewBox="0 0 23 23">
                <path
                        d="M21.5792 11.5078C21.5792 17.0307 17.1021 21.5078 11.5792 21.5078M21.5792 11.5078C21.5792 5.985 17.1021 1.50784 11.5792 1.50784M21.5792 11.5078H1.57922M11.5792 21.5078C6.05638 21.5078 1.57922 17.0307 1.57922 11.5078M11.5792 21.5078C14.0805 18.7695 15.502 15.2158 15.5792 11.5078C15.502 7.79988 14.0805 4.2462 11.5792 1.50784M11.5792 21.5078C9.07794 18.7695 7.65647 15.2158 7.57922 11.5078C7.65647 7.79988 9.07794 4.2462 11.5792 1.50784M1.57922 11.5078C1.57922 5.985 6.05638 1.50784 11.5792 1.50784"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="transparent" />
            </symbol>
            <symbol id="icon-letter" viewBox="0 0 34 28">
                <path
                        d="M33 4.25C33 2.4625 31.56 1 29.8 1H4.2C2.44 1 1 2.4625 1 4.25M33 4.25V23.75C33 25.5375 31.56 27 29.8 27H4.2C2.44 27 1 25.5375 1 23.75V4.25M33 4.25L17 15.625L1 4.25"
                        stroke="currentColor" fill="transparent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-lines" viewBox="0 0 20 15">
                <path d="M1 7.5H19M1 1.5H19M1 13.5H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" fill="transparent" />
            </symbol>
            <symbol id="icon-map" viewBox="0 0 16 19">
                <path
                        d="M15 7.95455C15 13.3636 8 18 8 18C8 18 1 13.3636 1 7.95455C1 6.11009 1.7375 4.34117 3.05025 3.03694C4.36301 1.73271 6.14348 1 8 1C9.85652 1 11.637 1.73271 12.9497 3.03694C14.2625 4.34117 15 6.11009 15 7.95455Z"
                        fill="transparent" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path
                        d="M8 10.2727C9.28866 10.2727 10.3333 9.23484 10.3333 7.95455C10.3333 6.67425 9.28866 5.63636 8 5.63636C6.71134 5.63636 5.66667 6.67425 5.66667 7.95455C5.66667 9.23484 6.71134 10.2727 8 10.2727Z"
                        stroke="currentColor" fill="transparent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-percent" viewBox="0 0 30 31">
                <path
                        d="M26.375 3.6875L3.625 27.3125M10.125 6.21875C10.125 8.5487 8.30616 10.4375 6.0625 10.4375C3.81884 10.4375 2 8.5487 2 6.21875C2 3.8888 3.81884 2 6.0625 2C8.30616 2 10.125 3.8888 10.125 6.21875ZM28 24.7812C28 27.1112 26.1812 29 23.9375 29C21.6938 29 19.875 27.1112 19.875 24.7812C19.875 22.4513 21.6938 20.5625 23.9375 20.5625C26.1812 20.5625 28 22.4513 28 24.7812Z"
                        stroke="currentColor" fill="transparent" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-phone" viewBox="0 0 24 24">
                <path
                        d="M22.0827 17.5996V20.7439C22.0839 21.0358 22.024 21.3247 21.9068 21.5922C21.7897 21.8596 21.6178 22.0997 21.4023 22.297C21.1868 22.4944 20.9323 22.6446 20.6553 22.7381C20.3782 22.8316 20.0846 22.8663 19.7934 22.8401C16.5618 22.4896 13.4576 21.3876 10.7303 19.6224C8.19293 18.0132 6.04165 15.8662 4.42928 13.3338C2.65446 10.5996 1.54995 7.48652 1.20524 4.24686C1.179 3.95703 1.21351 3.66492 1.30658 3.38913C1.39966 3.11334 1.54925 2.85991 1.74584 2.64498C1.94242 2.43005 2.1817 2.25832 2.44843 2.14074C2.71516 2.02316 3.0035 1.96229 3.29509 1.96202H6.44562C6.95528 1.95701 7.44937 2.13713 7.8358 2.4688C8.22223 2.80048 8.47464 3.26107 8.54597 3.76474C8.67895 4.77098 8.92556 5.75898 9.28109 6.70989C9.42239 7.08503 9.45297 7.49272 9.36921 7.88468C9.28545 8.27663 9.09087 8.6364 8.80851 8.92137L7.47479 10.2524C8.96977 12.8764 11.1467 15.049 13.7758 16.541L15.1096 15.2099C15.3951 14.9281 15.7556 14.7339 16.1483 14.6504C16.541 14.5668 16.9496 14.5973 17.3254 14.7383C18.2782 15.0931 19.2682 15.3393 20.2764 15.472C20.7866 15.5438 21.2525 15.8002 21.5855 16.1925C21.9186 16.5848 22.0955 17.0856 22.0827 17.5996Z"
                        stroke="currentColor" fill="transparent" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-question" viewBox="0 0 28 28">
                <path
                        d="M14 27C21.1797 27 27 21.1797 27 14C27 6.8203 21.1797 1 14 1C6.8203 1 1 6.8203 1 14C1 21.1797 6.8203 27 14 27Z"
                        fill="currentColor" />
                <path
                        d="M10.217 10.1C10.5226 9.23117 11.1259 8.49854 11.9199 8.03187C12.714 7.56521 13.6476 7.39462 14.5553 7.55033C15.4631 7.70603 16.2865 8.17798 16.8796 8.88259C17.4727 9.58719 17.7974 10.479 17.796 11.4C17.796 14 13.896 15.3 13.896 15.3"
                        fill="currentColor" />
                <path
                        d="M10.217 10.1C10.5226 9.23117 11.1259 8.49854 11.9199 8.03187C12.714 7.56521 13.6476 7.39462 14.5553 7.55033C15.4631 7.70603 16.2865 8.17798 16.8796 8.88259C17.4727 9.58719 17.7974 10.479 17.796 11.4C17.796 14 13.896 15.3 13.896 15.3M14 20.5H14.013M27 14C27 21.1797 21.1797 27 14 27C6.8203 27 1 21.1797 1 14C1 6.8203 6.8203 1 14 1C21.1797 1 27 6.8203 27 14Z"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-slider-arrow" viewBox="0 0 13 22">
                <path d="M11 2L2 11L11 20" stroke="currentColor" fill="transparent" stroke-width="3" stroke-linecap="round"
                      stroke-linejoin="round" />
            </symbol>
            <symbol id="icon-telegram-soc" viewBox="0 0 24 20">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M18.3844 19.7791C18.7064 20.0071 19.1214 20.0641 19.4914 19.9241C19.8614 19.7831 20.1334 19.4671 20.2154 19.0841C21.0844 15.0001 23.1924 4.66315 23.9834 0.948148C24.0434 0.668148 23.9434 0.377148 23.7234 0.190148C23.5034 0.00314829 23.1984 -0.0508518 22.9264 0.0501482C18.7334 1.60215 5.8204 6.44715 0.542398 8.40015C0.207398 8.52415 -0.0106021 8.84615 0.000397854 9.19915C0.0123979 9.55315 0.250398 9.86015 0.593398 9.96315C2.9604 10.6711 6.0674 11.6561 6.0674 11.6561C6.0674 11.6561 7.5194 16.0411 8.2764 18.2711C8.3714 18.5511 8.5904 18.7711 8.8794 18.8471C9.1674 18.9221 9.4754 18.8431 9.6904 18.6401C10.9064 17.4921 12.7864 15.7171 12.7864 15.7171C12.7864 15.7171 16.3584 18.3361 18.3844 19.7791ZM7.3744 11.1021L9.0534 16.6401L9.4264 13.1331C9.4264 13.1331 15.9134 7.28215 19.6114 3.94715C19.7194 3.84915 19.7344 3.68515 19.6444 3.57015C19.5554 3.45515 19.3914 3.42815 19.2684 3.50615C14.9824 6.24315 7.3744 11.1021 7.3744 11.1021Z"
                      fill="currentColor" />
            </symbol>
            <symbol id="icon-telegram" viewBox="0 0 24 24">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M19 24H5C2.239 24 0 21.761 0 19V5C0 2.239 2.239 0 5 0H19C21.762 0 24 2.239 24 5V19C24 21.761 21.762 24 19 24ZM16.256 18.852C16.471 19.005 16.747 19.043 16.994 18.949C17.24 18.856 17.422 18.645 17.477 18.389C18.056 15.667 19.462 8.775 19.989 6.299C20.028 6.112 19.962 5.918 19.816 5.793C19.669 5.669 19.465 5.633 19.284 5.7C16.489 6.734 7.88 9.964 4.361 11.267C4.138 11.349 3.993 11.564 4 11.8C4.008 12.035 4.167 12.24 4.395 12.309C5.973 12.78 8.045 13.437 8.045 13.437C8.045 13.437 9.012 16.361 9.517 17.847C9.58 18.034 9.727 18.181 9.919 18.231C10.112 18.281 10.316 18.229 10.46 18.093C11.271 17.328 12.524 16.145 12.524 16.145C12.524 16.145 14.905 17.891 16.256 18.852ZM8.916 13.068L10.035 16.76L10.284 14.422C10.284 14.422 14.608 10.522 17.074 8.298C17.146 8.233 17.156 8.124 17.096 8.047C17.036 7.97 16.927 7.952 16.845 8.004C13.988 9.829 8.916 13.068 8.916 13.068Z"
                      fill="currentColor" />
            </symbol>
            <symbol id="icon-vk" viewBox="0 0 24 14">
                <path
                        d="M13.162 13.994C13.771 13.994 14.02 13.588 14.013 13.079C13.982 11.162 14.727 10.13 16.072 11.475C17.56 12.963 17.868 13.994 19.675 13.994H22.875C23.683 13.994 24.001 13.734 24.001 13.326C24.001 12.463 22.58 10.94 21.376 9.822C19.69 8.257 19.611 8.22 21.063 6.336C22.864 3.997 25.22 1 23.136 1H19.155C18.383 1 18.327 1.435 18.052 2.083C17.057 4.43 15.166 7.47 14.448 7.005C13.697 6.52 14.041 4.599 14.098 1.744C14.113 0.99 14.109 0.473 12.957 0.205C12.328 0.0599999 11.716 0 11.148 0C8.875 0 7.307 0.953 8.198 1.119C9.769 1.412 9.618 4.811 9.252 6.279C8.614 8.835 6.216 4.255 5.217 1.974C4.976 1.426 4.902 1 4.042 1H0.787C0.295 1 0 1.16 0 1.516C0 2.118 2.96 8.236 5.786 11.286C8.542 14.261 11.266 13.994 13.162 13.994Z"
                        fill="currentColor" />
            </symbol>
            <symbol id="icon-whatsapp" viewBox="0 0 24 24">
                <path
                        d="M12.036 5.339C8.401 5.339 5.445 8.295 5.443 11.928C5.442 13.411 5.877 14.522 6.607 15.684L5.941 18.116L8.435 17.462C9.552 18.125 10.619 18.523 12.03 18.523C15.662 18.523 18.621 15.567 18.622 11.933C18.625 8.292 15.68 5.34 12.036 5.339ZM15.912 14.762C15.747 15.225 14.955 15.647 14.575 15.704C14.234 15.755 13.802 15.776 13.327 15.626C13.039 15.535 12.67 15.413 12.198 15.209C10.211 14.351 8.913 12.35 8.814 12.218C8.715 12.086 8.005 11.144 8.005 10.169C8.005 9.194 8.517 8.715 8.698 8.516C8.88 8.316 9.094 8.266 9.226 8.266L9.606 8.273C9.728 8.279 9.891 8.227 10.052 8.613C10.217 9.01 10.613 9.985 10.663 10.084C10.712 10.183 10.746 10.299 10.679 10.431C10.613 10.563 10.58 10.646 10.481 10.761L10.184 11.108C10.085 11.207 9.982 11.314 10.097 11.512C10.213 11.71 10.61 12.359 11.199 12.884C11.956 13.559 12.594 13.768 12.792 13.867C12.99 13.966 13.106 13.95 13.221 13.817C13.337 13.685 13.716 13.239 13.848 13.04C13.98 12.841 14.112 12.875 14.294 12.941C14.476 13.007 15.45 13.486 15.648 13.586C15.846 13.685 15.978 13.735 16.028 13.817C16.077 13.902 16.077 14.299 15.912 14.762ZM19 0H5C2.239 0 0 2.239 0 5V19C0 21.761 2.239 24 5 24H19C21.762 24 24 21.761 24 19V5C24 2.239 21.762 0 19 0ZM12.033 19.862C10.706 19.862 9.399 19.529 8.241 18.897L4.038 20L5.163 15.892C4.469 14.69 4.104 13.326 4.105 11.928C4.107 7.556 7.663 4 12.033 4C14.154 4.001 16.145 4.827 17.642 6.325C19.139 7.823 19.963 9.816 19.962 11.934C19.96 16.306 16.403 19.862 12.033 19.862Z"
                        fill="currentColor" />
            </symbol>
            <symbol id="icon-youtube" viewBox="0 0 24 18">
                <path
                        d="M19.615 0.184125C16.011 -0.0618748 7.984 -0.0608748 4.385 0.184125C0.488 0.450125 0.029 2.80412 0 9.00012C0.029 15.1851 0.484 17.5491 4.385 17.8161C7.985 18.0611 16.011 18.0621 19.615 17.8161C23.512 17.5501 23.971 15.1961 24 9.00012C23.971 2.81512 23.516 0.451125 19.615 0.184125ZM9 13.0001V5.00013L17 8.99312L9 13.0001Z"
                        fill="currentColor" />
            </symbol>
            <symbol id="ok" viewBox="0 0 17 28">
                <g fill-rule="evenodd" fill="currentColor">
                    <path d="M6.828 19.662c-2.109-.228-4.01-.766-5.638-2.086-.202-.164-.41-.323-.595-.506-.712-.71-.784-1.522-.22-2.36.482-.716 1.292-.908 2.133-.496.163.08.318.18.467.286 3.034 2.161 7.201 2.22 10.246.097.302-.24.624-.435.998-.535.727-.194 1.405.083 1.795.743.445.752.44 1.487-.11 2.072-.842.896-1.854 1.544-2.98 1.997-1.063.427-2.229.643-3.383.786.174.196.256.293.365.406 1.567 1.632 3.14 3.257 4.7 4.893.533.558.644 1.25.351 1.898-.32.709-1.037 1.175-1.74 1.125-.445-.032-.792-.261-1.1-.584-1.183-1.233-2.387-2.443-3.545-3.7-.337-.365-.5-.296-.797.021a240.439 240.439 0 0 1-3.613 3.762c-.545.558-1.195.658-1.828.34-.673-.339-1.101-1.051-1.068-1.767.023-.484.252-.854.573-1.185 1.55-1.605 3.096-3.214 4.642-4.821.102-.107.198-.22.347-.386"/>
                    <path d="M11.596 6.994a3.412 3.412 0 0 0-3.424-3.419 3.417 3.417 0 0 0-3.433 3.46 3.412 3.412 0 0 0 3.45 3.392 3.404 3.404 0 0 0 3.407-3.433M8.116 14c-3.83-.013-6.972-3.184-6.95-7.015A7.016 7.016 0 0 1 8.2 0c3.876.01 6.987 3.177 6.968 7.09-.02 3.824-3.183 6.923-7.052 6.91"/>
                </g>
            </symbol>
        </svg>
    </div>
<?$APPLICATION->ShowPanel()?>

<div class="wrap-all <?=defined('ERROR_404')===true ? 'error-page' : '';?>">
    <div class="wrap-content">
        <header class="header js-header">
            <div class="g-row g-row_middle g-row_between">
                <div class="g-col">
                    <a href="<?=SITE_DIR?>" class="logo">
                        <img src="<?=SITE_TEMPLATE_PATH?>/img/logo_new.jpg" alt="logo">
                    </a>
                </div>

                <div class="g-col header__menu js-menu">
                    <div class="menu-wrapper">
                        <div class="l-show menu-close js-menu-close">
                            <svg>
                                <use xlink:href="#icon-close"></use>
                            </svg>
                        </div>
                        <div class="m-show">
                            <ul class="menu">
                                <li class="menu__item">
                                    <a href="#" class="lang">
											<span class="lang__icon">
												<svg>
													<use xlink:href="#icon-lang"></use>
												</svg>
											</span>
                                        <span class="lang__text">En</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <?$APPLICATION->IncludeComponent(
                            "bitrix:menu",
                            "top_main",
                            array(
                                "ALLOW_MULTI_SELECT" => "N",
                                "CHILD_MENU_TYPE" => "newsub",
                                "COMPONENT_TEMPLATE" => "top_main",
                                "DELAY" => "N",
                                "MAX_LEVEL" => "2",
                                "MENU_CACHE_GET_VARS" => array(
                                ),
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_TYPE" => "N",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "ROOT_MENU_TYPE" => "top",
                                "USE_EXT" => "N"
                            ),
                            false
                        );?>
                        <div class="m-show">
                            <div class="feedback-list">
                                <div class="feedback-list__item">
                                    <a href="#" class="feedback">
											<span class="feedback__content">
												<span class="feedback__title">Звонок менеджера</span>
											</span>
                                        <span class="feedback__icon">
												<svg>
													<use xlink:href="#icon-phone"></use>
												</svg>
											</span>
                                    </a>
                                </div>

                                <div class="feedback-list__item">
                                    <a href="#" class="feedback">
											<span class="feedback__content">
												<span class="feedback__title">Запись на установку</span>
											</span>
                                        <span class="feedback__icon">
												<svg>
													<use xlink:href="#icon-installation"></use>
												</svg>
											</span>
                                    </a>
                                </div>

                                <div class="feedback-list__item">
                                    <a href="#" class="feedback">
											<span class="feedback__content">
												<span class="feedback__title">Стать партнером</span>
											</span>
                                        <span class="feedback__icon">
												<svg>
													<use xlink:href="#icon-group"></use>
												</svg>
											</span>
                                    </a>
                                </div>
                            </div>
                            <div class="menu-bottom">
                                <ul class="menu">
                                    <li class="menu__item">
                                        <a href="#" class="menu__link">
                                            Условия использования
                                        </a>
                                    </li>
                                    <li class="menu__item">
                                        <a href="#" class="menu__link">
                                            Cookie Policy
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="g-col">
                    <ul class="menu">
                        <li class="menu__item">
                            <div class="connects">
                                <?
                                $phone = file_get_contents($_SERVER['DOCUMENT_ROOT'].'/includes/header_phone.php');
                                $phone = preg_replace('/(?<!^)\+|[( )-]/', '', $phone);
                                ?>
                                <a href="tel:<?=$phone?>" class="connects__phone">
                                    <? $APPLICATION->IncludeFile(
                                        SITE_DIR . "includes/header_phone.php",
                                        array(),
                                        array("MODE" => "text")
                                    ); ?>
                                </a>
                                <a href="https://t.me/italgasgroup_bot" class="connects__icon connects__icon_telegram">
                                    <svg>
                                        <use xlink:href="#icon-telegram"></use>
                                    </svg>
                                </a>
                                <a href="https://max.ru/id5047179754_bot" class="connects__icon connects__icon_whatsapp">
                                    <svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" viewBox="0 0 1000 1000">
<defs>
    <linearGradient id="b">
        <stop offset="0" stop-color="#00f"/>
        <stop offset="1" stop-opacity="0"/>
        <stop offset="1" stop-opacity="0"/>
    </linearGradient>
    <linearGradient id="a">
        <stop offset="0" stop-color="#4cf"/>
        <stop offset=".662" stop-color="#53e"/>
        <stop offset="1" stop-color="#93d"/>
    </linearGradient>
    <linearGradient id="c" x1="117.847" x2="1000" y1="760.536" y2="500" gradientUnits="userSpaceOnUse" href="#a"/>
    <radialGradient id="d" cx="-87.392" cy="1166.116" r="500" fx="-87.392" fy="1166.116" gradientTransform="rotate(51.356 1551.478 559.3)scale(2.42703433 1)" gradientUnits="userSpaceOnUse" href="#b"/>
</defs>
                                        <rect width="1000" height="1000" fill="url(#c)" ry="249.681"/>
                                        <rect width="1000" height="1000" fill="url(#d)" ry="249.681"/>
                                        <path fill="#fff" fill-rule="evenodd" d="M508.211 878.328c-75.007 0-109.864-10.95-170.453-54.75-38.325 49.275-159.686 87.783-164.979 21.9 0-49.456-10.95-91.248-23.36-136.873-14.782-56.21-31.572-118.807-31.572-209.508 0-216.626 177.754-379.597 388.357-379.597 210.785 0 375.947 171.001 375.947 381.604.707 207.346-166.595 376.118-373.94 377.224m3.103-571.585c-102.564-5.292-182.499 65.7-200.201 177.024-14.6 92.162 11.315 204.398 33.397 210.238 10.585 2.555 37.23-18.98 53.837-35.587a189.8 189.8 0 0 0 92.71 33.032c106.273 5.112 197.08-75.794 204.215-181.95 4.154-106.382-77.67-196.486-183.958-202.574Z" clip-rule="evenodd"/>
</svg>
                                </a>
                            </div>
                        </li>
                        <li class="menu__item m-hidden">
                            <a href="/contacts/" class="menu__link">КОНТАКТЫ</a>
                        </li>
                        <li class="menu__item m-hidden">
                            <a href="#" class="lang">
									<span class="lang__icon">
										<svg>
											<use xlink:href="#icon-lang"></use>
										</svg>
									</span>
                                <span class="lang__text">En</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="g-col l-show">
                    <div class="burger js-menu-open">
                        <div class="burger__icon">
                            <svg>
                                <use xlink:href="#icon-burger"></use>
                            </svg>
                        </div><!-- /burger__icon -->
                        <div class="burger__text">Меню</div>
                    </div><!-- /burger -->
                </div>
            </div>
            <div class="l-show menu-bg js-menu-bg"></div>
        </header>
        <div class="main-page">
            <section class="banner">

                    <? $APPLICATION->IncludeComponent(
                        "bitrix:news.list",
                        "main_banner",
                        array(
                            "ACTIVE_DATE_FORMAT" => "d.m.Y",
                            "ADD_SECTIONS_CHAIN" => "N",
                            "AJAX_MODE" => "N",
                            "AJAX_OPTION_ADDITIONAL" => "",
                            "AJAX_OPTION_HISTORY" => "N",
                            "AJAX_OPTION_JUMP" => "N",
                            "AJAX_OPTION_STYLE" => "Y",
                            "CACHE_FILTER" => "N",
                            "CACHE_GROUPS" => "Y",
                            "CACHE_TIME" => "36000000",
                            "CACHE_TYPE" => "A",
                            "CHECK_DATES" => "Y",
                            "COMPONENT_TEMPLATE" => "teachers-list",
                            "DETAIL_URL" => "",
                            "DISPLAY_BOTTOM_PAGER" => "N",
                            "DISPLAY_DATE" => "Y",
                            "DISPLAY_NAME" => "Y",
                            "DISPLAY_PICTURE" => "Y",
                            "DISPLAY_PREVIEW_TEXT" => "Y",
                            "DISPLAY_TOP_PAGER" => "N",
                            "FIELD_CODE" => array(
                                0 => "",
                                1 => "",
                            ),
                            "FILTER_NAME" => "",
                            "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                            "IBLOCK_ID" => "9",
                            "IBLOCK_TYPE" => "info",
                            "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                            "INCLUDE_SUBSECTIONS" => "Y",
                            "MESSAGE_404" => "",
                            "NEWS_COUNT" => "6",
                            "PAGER_BASE_LINK_ENABLE" => "N",
                            "PAGER_DESC_NUMBERING" => "N",
                            "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                            "PAGER_SHOW_ALL" => "N",
                            "PAGER_SHOW_ALWAYS" => "N",
                            "PAGER_TEMPLATE" => ".default",
                            "PAGER_TITLE" => "Новости",
                            "PARENT_SECTION" => "",
                            "PARENT_SECTION_CODE" => "",
                            "PREVIEW_TRUNCATE_LEN" => "",
                            "PROPERTY_CODE" => array(
                                0 => "",
                                1 => "",
                            ),
                            "SET_BROWSER_TITLE" => "N",
                            "SET_LAST_MODIFIED" => "N",
                            "SET_META_DESCRIPTION" => "N",
                            "SET_META_KEYWORDS" => "N",
                            "SET_STATUS_404" => "N",
                            "SET_TITLE" => "N",
                            "SHOW_404" => "N",
                            "SORT_BY1" => "ACTIVE_FROM",
                            "SORT_BY2" => "SORT",
                            "SORT_ORDER1" => "DESC",
                            "SORT_ORDER2" => "ASC",
                            "STRICT_SECTION_CHECK" => "N"
                        ),
                        false
                    ); ?>
            </section><!-- /banner -->