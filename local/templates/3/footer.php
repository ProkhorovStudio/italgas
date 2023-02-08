<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>
<?
use Bitrix\Main\Localization\Loc;
?>
</div>
</div>
<?@include_once($_SERVER["DOCUMENT_ROOT"]."/includes/footer_feedback.php")?>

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
                                            <img src="<?=SITE_TEMPLATE_PATH?>/img/logo_20_years.png" alt="logo">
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
                                            <a href="https://t.me/italgas" class="soc__link" target="_blank">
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
                                            <a href="https://www.youtube.com/channel/UC58eaRwCPTbph2tkQTxNvqQ" class="soc__link" target="_blank">
                                                <svg>
                                                    <use xlink:href="#icon-youtube"></use>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="soc__item">
                                            <a href="https://ok.ru/group/61548134072397" class="soc__link" target="_blank">
                                                <svg>
                                                    <use xlink:href="#ok"></use>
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

    <div class="footer__bottom">
        <div class="content">
            <div class="g-row g-row_between g-row_middle">
                <div class="g-col m-hidden">
                    <div class="g-row">
                        <div class="g-col">
                            <a href="/privacy-policy/" class="footer__link">Политика конфиденциальности</a>
                        </div>
                        <div class="g-col">
                            <a href="#" class="footer__link" onclick="return false;">Cookie Policy</a>
                        </div>
                    </div>
                </div>

                <div class="g-col g-col_m-100">
                    ©Copyright <?=date('Y');?> Italgas. All Rights Reserved.
                </div>
            </div>
        </div>
    </div><!-- /footer__top -->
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
                    <div class="mb-m">
                        <h4>Варианты проживания в г. Долгопрудный:</h4>
                        <h5>Гостиница "Дом учёных".</h5>
                        <p>
                            Адрес: МО, г. Долгопрудный, Первомайская улица д.18
                        </p>
                        <p>
                            Телефон: +7 (495) 408-80-51.
                        </p>
                        <p>
                            Сайт: <a href="http://dolgoprudnyi.nethotel.ru/"
                                     class="link-underline">http://dolgoprudnyi.nethotel.ru/</a>
                        </p>
                    </div>
                    <div class="mb-m">
                        <h5>Парусный клуб "Водник".</h5>
                        <p>
                            Адрес: МО, г. Долгопрудный, ул. Набережная 24.
                        </p>
                        <p>
                            Телефон: +7 (495) 576-33-87.
                        </p>
                        <p>
                            Сайт: <a href="http://club-vodnik.ru/dlya-gostej-kluba/gostinicy/"
                                     class="link-underline">http://club-vodnik.ru/dlya-gostej-kluba/gostinicy/</a>
                        </p>
                    </div>
                    <div class="mb-m">
                        <h5>Hotel City</h5>
                        <p>
                            Адрес: МО, г. Долгопрудный, Лихачевское шоссе, 13А.
                        </p>
                        <p>
                            Телефон: +7 (926) 813-10-62.
                        </p>
                        <p>
                            Сайт: <a href="https://hotel-city.net/dolgoprydnii"
                                     class="link-underline">https://hotel-city.net/dolgoprydnii</a>
                        </p>
                    </div>
                    <div class="mb-m">
                        <h4>Варианты проживания в г. Люберцы:</h4>
                        <h5>Хостел</h5>
                        <p>
                            Адрес: МО, г. Люберцы, поселок Калинина 6.
                        </p>
                        <p>
                            Телефон: +7 (963) 668-97-25.
                        </p>
                    </div>
                    <div class="mb-m">
                        <h5>Гостиница</h5>
                        <p>
                            Адрес: МО, г. Люберцы, Октябрьский проспект д.112.
                        </p>
                        <p>
                            Телефон: +7 (925) 038-54-06.
                        </p>
                    </div>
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

<div class="popup js-popup" data-popup="event1">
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
</div>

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