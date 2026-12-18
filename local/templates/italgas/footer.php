<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>
<?
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use \Prokhorov\Develop\Parser;
?>
</div>
</div>
<?@include_once($_SERVER["DOCUMENT_ROOT"]."/includes/footer_feedback.php")?>


<?/*if($USER->IsAdmin()):?>

    <?$APPLICATION->IncludeComponent(
        "prohorov:calc.form",
        "",
        Array(
            "CACHE_TIME" => "3600000",
            "CACHE_TYPE" => "A",
            "IBLOCK_ID" => "26",
        )
    );
    ?>

<?endif*/?>




<?


/*
<section class="m-hidden">
    <div class="content">
        <div class="footer-feedback">
            <div class="g-row">
                <div class="g-col g-col_33">
                    <script data-b24-form="click/64/itkue2" data-skip-moving="true"> (function(w,d,u){ var
                            s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
                            h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
                        (window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_64_itkue2.js');
                    </script>
                    <a href="#" class="feedback" data-aos="zoom-in" data-aos-easing="ease-out" data-aos-duration="400">
								<span class="feedback__content">
									<span class="feedback__title">Звонок менеджера</span>
									<span class="feedback__text">Постоянное изучение и применение передовых технологий</span>
								</span>
                        <span class="feedback__icon">
									<svg>
										<use xlink:href="#icon-phone"></use>
									</svg>
								</span>
                    </a>
                </div>

                <div class="g-col g-col_33">
                    <script data-b24-form="click/58/8345wy" data-skip-moving="true"> (function(w,d,u){ var
                            s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
                            h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
                        (window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_58_8345wy.js');
                    </script>
                    <a href="#" class="feedback" data-aos="zoom-in" data-aos-easing="ease-out" data-aos-delay="300"
                       data-aos-duration="400">
								<span class="feedback__content">
									<span class="feedback__title">Запись на установку</span>
									<span class="feedback__text">Сегодня группа компаний ИТАЛГАЗ работает в нескольких направлениях</span>
								</span>
                        <span class="feedback__icon">
									<svg>
										<use xlink:href="#icon-installation"></use>
									</svg>
								</span>
                    </a>
                </div>

                <div class="g-col g-col_33">
                    <script data-b24-form="click/65/kz9ra6" data-skip-moving="true"> (function(w,d,u){ var
                            s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
                            h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
                        (window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_65_kz9ra6.js');
                    </script>
                    <a href="#" class="feedback" data-aos="zoom-in" data-aos-easing="ease-out" data-aos-delay="600"
                       data-aos-duration="400">
								<span class="feedback__content">
									<span class="feedback__title">Стать партнером</span>
									<span class="feedback__text">Постоянное изучение и применение передовых технологий</span>
								</span>
                        <span class="feedback__icon">
									<svg>
										<use xlink:href="#icon-group"></use>
									</svg>
								</span>
                    </a>
                </div>
            </div>
        </div><!-- /footer-contacts -->
    </div>
</section>
*/?>
<footer class="footer">
    <div class="footer__top">
        <div class="content">
            <div class="g-row g-row_between g-row_d-wrap g-row_reverse">
                <div class="g-col g-col_d-100 g-col_full m-hidden">
                    <div class="footer__list">
                        <div class="g-row g-row_between">
                            <?$APPLICATION->IncludeComponent("bitrix:menu", "footer_menu", Array(
                                "ALLOW_MULTI_SELECT" => "N",
                                "CHILD_MENU_TYPE" => "",
                                "COMPONENT_TEMPLATE" => "footer_menu",
                                "DELAY" => "N",
                                "MAX_LEVEL" => "1",
                                "MENU_CACHE_GET_VARS" => "",
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_TYPE" => "N",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "ROOT_MENU_TYPE" => "footer_gbo",
                                "USE_EXT" => "N",
                                ),
                                false
                            );?>
                            <?$APPLICATION->IncludeComponent("bitrix:menu", "footer_menu", Array(
                                "ALLOW_MULTI_SELECT" => "N",
                                "CHILD_MENU_TYPE" => "",
                                "COMPONENT_TEMPLATE" => "footer_gbo_set",
                                "DELAY" => "N",
                                "MAX_LEVEL" => "1",
                                "MENU_CACHE_GET_VARS" => "",
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_TYPE" => "N",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "ROOT_MENU_TYPE" => "footer_gbo_set",
                                "USE_EXT" => "N",
                            ),
                                false
                            );?>
                            <?$APPLICATION->IncludeComponent("bitrix:menu", "footer_menu", Array(
                                "ALLOW_MULTI_SELECT" => "N",
                                "CHILD_MENU_TYPE" => "",
                                "COMPONENT_TEMPLATE" => "footer_ingine",
                                "DELAY" => "N",
                                "MAX_LEVEL" => "1",
                                "MENU_CACHE_GET_VARS" => "",
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_TYPE" => "N",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "ROOT_MENU_TYPE" => "footer_ingine",
                                "USE_EXT" => "N",
                            ),
                                false
                            );?>
                            <?$APPLICATION->IncludeComponent("bitrix:menu", "footer_menu", Array(
                                "ALLOW_MULTI_SELECT" => "N",
                                "CHILD_MENU_TYPE" => "",
                                "COMPONENT_TEMPLATE" => "footer_consalt",
                                "DELAY" => "N",
                                "MAX_LEVEL" => "1",
                                "MENU_CACHE_GET_VARS" => "",
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_TYPE" => "N",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "ROOT_MENU_TYPE" => "footer_consalt",
                                "USE_EXT" => "N",
                            ),
                                false
                            );?>
                            <?$APPLICATION->IncludeComponent(
                                "bitrix:menu",
                                "footer_end_menu",
                                array(
                                    "ALLOW_MULTI_SELECT" => "N",
                                    "CHILD_MENU_TYPE" => "",
                                    "COMPONENT_TEMPLATE" => "footer_menu",
                                    "DELAY" => "N",
                                    "MAX_LEVEL" => "1",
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
                        </div>
                    </div>
                </div>
                <div class="g-col g-col_d-100 g-col_25">
                    <div class="footer__info">
                        <div class="g-row g-row_column g-row_d-row">
                            <div class="g-col m-hidden">
                                <div class="footer__title">
                                    <div class="footer__logo">
                                        <a href="<?=SITE_DIR?>" class="logo">
                                            <img src="<?=SITE_TEMPLATE_PATH?>/img/logo_new.jpg" alt="logo">
                                        </a>
                                    </div>
                                </div><!-- /footer__title -->
                            </div>
                            <div class="g-col g-col_d-full m-hidden">
                                <div class="footer__contacts">
                                    <div class="footer__adress">
                                        <? $APPLICATION->IncludeComponent("bitrix:main.include", ".default", array(
                                            "AREA_FILE_SHOW" => "file",
                                            "PATH" => "/includes/footer_adress.php",
                                            "EDIT_TEMPLATE" => ""
                                        ), false
                                        ); ?>
                                    </div>
                                    <div class="footer__tel">
                                        <a href="mailto:office@italgasgroup.com" class="footer__link">office@italgasgroup.com</a>
                                    </div>
                                </div>
                            </div>
                            <div class="g-col g-col_m-100">
                                <div class="footer__soc">
                                    <div class="soc">
                                        <div class="soc__item">
                                            <a href="https://t.me/italgasgroup" class="soc__link" target="_blank">
                                                <svg>
                                                    <use xlink:href="#icon-telegram-soc"></use>
                                                </svg>
                                            </a>
                                        </div><?/*
                                        <div class="soc__item">
                                            <a href="https://www.instagram.com/italgasgroup/" class="soc__link" target="_blank">
                                                <svg>
                                                    <use xlink:href="#icon-instagram"></use>
                                                </svg>
                                            </a>
                                        </div>*/?>

                                        <div class="soc__item">
                                            <a href="https://vk.com/italgasgroup" class="soc__link" target="_blank">
                                                <svg>
                                                    <use xlink:href="#icon-vk"></use>
                                                </svg>
                                            </a>
                                        </div>

                                        <div class="soc__item">
                                            <a href="https://rutube.ru/channel/24620803/" class="soc__link" target="_blank">
                                                <svg width="132" height="132" viewBox="0 0 132 132" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_519_1984)">
                                                        <rect width="132" height="132" fill="white"/>
                                                        <path d="M132 66.0001C168.451 66.0001 198 36.4508 198 3.05176e-05C198 -36.4508 168.451 -66 132 -66C95.5492 -66 66 -36.4508 66 3.05176e-05C66 36.4508 95.5492 66.0001 132 66.0001Z" fill="#ED143B"/>
                                                        <path d="M81.5361 62.9865H42.5386V47.5547H81.5361C83.814 47.5547 85.3979 47.9518 86.1928 48.6451C86.9877 49.3385 87.4801 50.6245 87.4801 52.5031V58.0441C87.4801 60.0234 86.9877 61.3094 86.1928 62.0028C85.3979 62.6961 83.814 62.9925 81.5361 62.9925V62.9865ZM84.2115 33.0059H26V99H42.5386V77.5294H73.0177L87.4801 99H106L90.0546 77.4287C95.9333 76.5575 98.573 74.756 100.75 71.7869C102.927 68.8179 104.019 64.071 104.019 57.7359V52.7876C104.019 49.0303 103.621 46.0613 102.927 43.7857C102.233 41.51 101.047 39.5307 99.362 37.7528C97.5824 36.0698 95.6011 34.8845 93.2223 34.0904C90.8435 33.3971 87.8716 33 84.2115 33V33.0059Z" fill="#100943"/>
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_519_1984">
                                                            <rect width="132" height="132" rx="66" fill="white"/>
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="soc__item">
                                            <a href="https://max.ru/id5047179754_biz" class="soc__link" target="_blank">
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

                                        <?/*<div class="soc__item">
                                            <a href="https://www.facebook.com/gkitalgas/" class="soc__link" target="_blank">
                                                <svg>
                                                    <use xlink:href="#icon-facebook"></use>
                                                </svg>
                                            </a>
                                        </div>*/?>
                                    </div>
                                    <!-- /soc -->
                                </div><!-- /footer__soc -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /footer__top -->

    <div class="footer__bottom-developers">
        <div class="content">
            <a class="footer-developer" target="_blank" href="https://prokhorov.studio/">Разработка сайта Prokhorov.studio</a>
        </div>
    </div><!-- /footer__top -->
    <div class="footer__bottom">
        <div class="content">
            <div class="g-row g-row_between g-row_middle mobile-d">
                <div class="g-col">
                    <div class="g-row">
                       <div class="g-col g-col_m-100">
                           <a href="/politika-cookie/" class="footer__link">Политика обработки файлов cookie</a>
                           <a href="/politika-pd/" class="footer__link">Политика в отношении обработки персональных данных</a>
                           <a href="/soglasie-na-obrabotku-pd/" class="footer__link">Согласие посетителя сайта на обработку персональных данных</a>
                        </div>
                    </div>
                </div>

                <div class="g-col g-col_m-100 copyright">
                    <?=date('Y');?> <a class="copfooter" href="https://italgas.ru/">italgas.ru</a>. Все права защищены
                </div>

            </div>
        </div>
    </div><!-- /footer__top -->
    <div class="footer__bottom bottom">
        <div class="content">
            <div class="g-col g-col_m-100 footer-bottom">
                <p style="text-align: center">Сайт носит исключительно информационный характер. Опубликованная информация ни при каких условиях не является публичной офертой, определяемой положениями пункта 2 статьи 437 ГК РФ</p>
            </div>
        </div>
    </div>
</footer>
</div>
<div class="popup js-popup-map" data-map="1">
    <div class="popup-bg js-popup-bg"></div>
    <div class="popup-map">
        <div class="popup-close js-close-map">
            <svg>
                <use xlink:href="#icon-close"></use>
            </svg>
        </div>
        <div class="map" id="mapSingle"></div>
    </div>
</div>


<div class="popup js-popup" data-popup="places">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="universal">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        "",
                        array(
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "inc",
                            "EDIT_TEMPLATE" => "",
                            "PATH" => "/includes/calendar/variable_home.php"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="popup js-popup" data-popup="step1">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="universal">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        "",
                        array(
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "inc",
                            "EDIT_TEMPLATE" => "",
                            "PATH" => "/includes/consulting/registration-gbo/step1.php"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="popup js-popup" data-popup="step2">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="universal">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        "",
                        array(
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "inc",
                            "EDIT_TEMPLATE" => "",
                            "PATH" => "/includes/consulting/registration-gbo/step2.php"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="popup js-popup" data-popup="step3">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="universal">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        "",
                        array(
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "inc",
                            "EDIT_TEMPLATE" => "",
                            "PATH" => "/includes/consulting/registration-gbo/step3.php"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="popup js-popup" data-popup="step4">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="universal">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        "",
                        array(
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "inc",
                            "EDIT_TEMPLATE" => "",
                            "PATH" => "/includes/consulting/registration-gbo/step4.php"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="popup js-popup" data-popup="step5">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="universal">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        "",
                        array(
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "inc",
                            "EDIT_TEMPLATE" => "",
                            "PATH" => "/includes/consulting/registration-gbo/step5.php"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="popup js-popup" data-popup="text">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="universal">
                    <h4>Lorem</h4>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                    </p>
                    <p>
                        Deserunt amet repellendus animi ea assumenda in, quia ab excepturi tempora odit possimus minus sunt a qui,
                        reprehenderit
                        veritatis aspernatur quae nostrum.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!--<div class="popup js-popup" data-popup="event1">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content popup__content_small">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="event">
                    <div class="event__image">
                        <img src="<?=SITE_TEMPLATE_PATH?>/images/author.png" alt="author">
                    </div>
                    <div class="event__content">
                        <div class="event__author">Константин Константинопольский</div>
                        <div class="event__info">Ведущий курса</div>
                        <div class="event__title">2 Недельный курс.</div>
                        <div class="event__text">Базовый объем газа в штатных баллонах, общий / полезный: 236/188,8 (куб.м.)
                            (баллоны 8 шт. х 118 л.)</div>
                        <a href="#" class="button button_primary">Подробнее</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>-->

<div class="popup js-popup" data-popup="event2">
    <div class="popup__wrapper">
        <div class="popup__scroll">
            <div class="popup-bg js-popup-bg"></div>
            <div class="popup__content popup__content_small">
                <div class="popup-close js-close-popup">
                    <svg>
                        <use xlink:href="#icon-close"></use>
                    </svg>
                </div>
                <div class="event">
                    <div class="event__image">
                        <img src="<?=SITE_TEMPLATE_PATH?>/images/author.png" alt="author">
                    </div>
                    <div class="event__content">
                        <div class="event__author">Алексей Дементьев</div>
                        <div class="event__info">Ведущий курса</div>
                        <div class="event__title">Недельный курс.</div>
                        <div class="event__text">Базовый объем газа в штатных баллонах, общий / полезный: 236/188,8 (куб.м.)
                            (баллоны 8 шт. х 118 л.)</div>
                        <a href="#" class="button button_primary">Подробнее</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function(w,d,u){
        var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/60000|0);
        var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
    })(window,document,'https://bitrix.italgas.ru/upload/crm/site_button/loader_7_rzc23s.js');
</script>

</body>

</html>