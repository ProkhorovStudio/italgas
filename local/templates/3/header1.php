<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
//IncludeTemplateLangFile(__FILE__);
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Localization\Loc;
?>
<html>
<head>
    <meta name="viewport" content="width=device-width">
<!--    <meta name="viewport" content="width=640, initial-scale=0.5, minimal-ui">-->
<?$APPLICATION->ShowHead();?>
<title><?$APPLICATION->ShowTitle()?></title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://api-maps.yandex.ru/2.1/?apikey=84691fab-0e6d-4a82-aeb8-8b731d60669d&lang=ru_RU"
            type="text/javascript"></script>
<?

CJSCore::Init('jquery3');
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

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/script.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/asset/fancybox/jquery.fancybox.min.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/asset/fancybox/jquery.fancybox.min.css");

Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/asset/swiper/swiper-bundle.min.js");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/asset/swiper/swiper-bundle.min.css");
?>

</head>

<body>

<?$APPLICATION->ShowPanel()?>
<?if(CSite::InDir('/index.php')):?>
    <div class="header_bg_main"></div>
<?else:?>
    <div class="header_bg"></div>
<?endif;?>
<div class="all_content">


<div class="header">
    <div class="header__blocks">
        <div class="header__blocks-top">
            <a href="/"><div class="header__blocks-logo logo"></div></a>
            <div class="header__blocks-info">
                <div class="header__blocks-block">
                    <div class="header__blocks-phone">
                        <div class="header__blocks-phone-text standart-text h4"><?= Loc::getMessage("ITALGAS_TEMPLATE_HOT_LINE");?></div>
                        <div class="header__blocks-phone-link">
                            <?$APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                Array(
                                    "AREA_FILE_SHOW" => "file",
                                    "AREA_FILE_SUFFIX" => "inc",
                                    "EDIT_TEMPLATE" => "",
                                    "PATH" => "/includes/phone_top.php"
                                )
                            );?>
                        </div>
                    </div>
                    <div class="header__block-menu">
                        <?$APPLICATION->IncludeComponent("bitrix:menu", "top_main", Array(
                            "ALLOW_MULTI_SELECT" => "N",
                            "CHILD_MENU_TYPE" => "",
                            "COMPONENT_TEMPLATE" => "top_main",
                            "DELAY" => "N",
                            "MAX_LEVEL" => "1",
                            "MENU_CACHE_GET_VARS" => "",
                            "MENU_CACHE_TIME" => "3600",
                            "MENU_CACHE_TYPE" => "N",
                            "MENU_CACHE_USE_GROUPS" => "Y",
                            "ROOT_MENU_TYPE" => "top",
                            "USE_EXT" => "N",
                        ),
                            false
                        );?>
                        <?$APPLICATION->IncludeComponent("bitrix:menu", "top_main_mobile", array(
                            "ALLOW_MULTI_SELECT" => "N",
                                "CHILD_MENU_TYPE" => "left",
                                "COMPONENT_TEMPLATE" => "top_main_mobile",
                                "DELAY" => "N",
                                "MAX_LEVEL" => "2",
                                "MENU_CACHE_GET_VARS" => "",
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_TYPE" => "N",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "ROOT_MENU_TYPE" => "top",
                                "USE_EXT" => "N"
                            ),
                            false,
                            array(
                            "ACTIVE_COMPONENT" => "N"
                            )
                        );?>
                    </div>
                </div>
            </div>
        </div>
        <? if (!CSite::InDir('/index.php')): ?>
            <? $APPLICATION->IncludeComponent(
                "bitrix:menu",
                "top_service",
                array(
                    "ALLOW_MULTI_SELECT" => "N",
                    "CHILD_MENU_TYPE" => "left",
                    "COMPONENT_TEMPLATE" => "top_service",
                    "DELAY" => "N",
                    "MAX_LEVEL" => "3",
                    "MENU_CACHE_GET_VARS" => array(),
                    "MENU_CACHE_TIME" => "3600",
                    "MENU_CACHE_TYPE" => "N",
                    "MENU_CACHE_USE_GROUPS" => "Y",
                    "ROOT_MENU_TYPE" => "service",
                    "USE_EXT" => "N",
                ),
                false
            ); ?>
            <? $APPLICATION->IncludeComponent("bitrix:breadcrumb", "brtemp", Array(
                "PATH" => "",
                "SITE_ID" => "s1",
                "START_FROM" => "0",
            ),
                false
            ); ?>
        <h1 style="margin: auto;"><?$APPLICATION->ShowTitle(false)?></h1>
        <? endif; ?>



    </div>
</div>
<?if(CSite::InDir('/index.php')):?>
    <div class="content_main">
        <div class="standart-flex-block">
            <?$APPLICATION->IncludeComponent(
                "neti:serv.calculator",
                ".default",
                Array(
                    "CACHE_TIME" => "3600000",
                    "CACHE_TYPE" => "A",
                    "COMPONENT_TEMPLATE" => ".default",
                    "IBLOCKS" => "6",
                    "IBLOCK_TYPE" => "info"
                )
            );?>
            <?/*$APPLICATION->IncludeComponent(
                "ghost:gt.vueslider",
                ".default",
                array(
                    "COMPONENT_TEMPLATE" => ".default",
                    "IBLOCKS" => "",
                    "IBLOCK_TYPE" => "",
                    "TEMP_PARAM_1_CHECK" => "N",
                    "TEMP_PARAM_1_LIST" => "Название_1",
                    "TEMP_PARAM_1_STRING" => "Тестовое значение строковое",
                    "BREAKPOINT_DATA" => "[{\"size\":\"1800\",\"count\":\"1\",\"space\":\"0\",\"group\":\"1\"}]",
                    "BREAKPOINT_DATA_THUMB" => "[{\"size\":\"320\",\"count\":\"3\",\"space\":\"20\",\"group\":\"3\"},{\"size\":\"440\",\"count\":\"6\",\"space\":\"20\",\"group\":\"3\"}]",
                    "SLIDER_WIDTH" => "100%",
                    "SLIDER_HEIGHT" => "100%",
                    "SLIDE_WIDTH" => "100%",
                    "SLIDE_HEIGHT" => "100%",
                    "SLIDER_SPEED" => "500",
                    "SLIDER_AUTOPLAY" => "N",
                    "SLIDER_AUTOPLAY_DELAY" => "5000",
                    "SLIDER_LOOP" => "N",
                    "SLIDER_DIRECTION" => "horizontal",
                    "SLIDER_LAZY" => "N",
                    "SLIDER_EFFECT" => "slide",
                    "SLIDER_GRAB_CURSOR" => "N",
                    "SLIDER_COLOR" => "#00AEEF",
                    "SLIDER_THUMB" => "N",
                    "SLIDER_NAVIGATION" => "N",
                    "SLIDER_PAGINATION" => "N",
                    "SLIDER_SCROLLBAR" => "N",
                    "SLIDER_NAVIGATION_NAME_LEFT" => "arrowBackIos",
                    "SLIDER_NAVIGATION_NAME_RIGHT" => "arrowForwardIos",
                    "SLIDER_NAVIGATION_SIZE" => "50",
                    "SLIDER_PAGINATION_TYPE" => "bullets",
                    "SLIDER_SCROLLBAR_HIDE" => "Y",
                    "SLIDER_SCROLLBAR_DRAGGABLE" => "Y",
                    "SLIDER_PAGINATION_CLICKABLE" => "Y",
                    "SLIDER_PAGINATION_SIZE" => "25",
                    "SLIDER_PAGINATION_NAME" => "pagBullet",
                    "SLIDER_THUMB_WIDTH" => "100%",
                    "SLIDER_THUMB_HEIGHT" => "200px",
                    "SLIDE_THUMB_WIDTH" => "100px",
                    "SLIDE_THUMB_HEIGHT" => "100px",
                    "SLIDER_THUMB_GRAB_CURSOR" => "N",
                    "SLIDER_THUMB_CENTRED" => "Y",
                    "SLIDER_BLOCK_TEXT" => "Y",
                    "SLIDER_BLOCK_TEXT_DATA" => "{\"boxWrapper\":{\"justifyContent\":\"center\"},\"box\":{\"width\":\"100%\",\"height\":\"100%\",\"backgroundColor\":\"#FFFFFF00\",\"padding\":\"20px\",\"marginRight\":\"10px\",\"marginLeft\":\"10px\"},\"header\":{\"fontSize\":\"130px\",\"textAlign\":\"right\",\"color\":\"#184F9AFF\",\"fontWeight\":\"normal\"},\"text\":{\"fontSize\":\"14px\",\"color\":\"black\",\"textAlign\":\"right\",\"fontWeight\":\"normal\"},\"button\":{\"justifyContent\":\"flex-end\"},\"buttonLink\":{\"borderRadius\":\"5px\",\"paddingLeft\":\"10px\",\"paddingBottom\":\"5px\",\"paddingTop\":\"5px\",\"paddingRight\":\"10px\",\"backgroundColor\":\"white\",\"color\":\"black\",\"fontSize\":\"18px\",\"fontWeight\":\"normal\"},\"buttonName\":\"Подробнее\",\"buttonActive\":false}",
                    "SLIDER_MOUSEWHEEL" => "N",
                    "SLIDER_ID" => "348"
                ),
                false
            );*/?>
            <?$APPLICATION->IncludeComponent(
                "bitrix:news.list",
                "main_slider",
                Array(
                    "ACTIVE_DATE_FORMAT" => "d.m.Y",
                    "ADD_SECTIONS_CHAIN" => "Y",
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
                    "DETAIL_URL" => "",
                    "DISPLAY_BOTTOM_PAGER" => "Y",
                    "DISPLAY_DATE" => "Y",
                    "DISPLAY_NAME" => "Y",
                    "DISPLAY_PICTURE" => "Y",
                    "DISPLAY_PREVIEW_TEXT" => "Y",
                    "DISPLAY_TOP_PAGER" => "N",
                    "FIELD_CODE" => array("",""),
                    "FILTER_NAME" => "",
                    "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                    "IBLOCK_ID" => "9",
                    "IBLOCK_TYPE" => "info",
                    "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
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
                    "PROPERTY_CODE" => array("",""),
                    "SET_BROWSER_TITLE" => "Y",
                    "SET_LAST_MODIFIED" => "N",
                    "SET_META_DESCRIPTION" => "Y",
                    "SET_META_KEYWORDS" => "Y",
                    "SET_STATUS_404" => "N",
                    "SET_TITLE" => "Y",
                    "SHOW_404" => "N",
                    "SORT_BY1" => "ACTIVE_FROM",
                    "SORT_BY2" => "SORT",
                    "SORT_ORDER1" => "DESC",
                    "SORT_ORDER2" => "ASC",
                    "STRICT_SECTION_CHECK" => "N"
                )
            );?>
        </div>
    </div>
<?endif;?>
<div class="content">
<?$APPLICATION->IncludeComponent(
    "bitrix:main.include",
    "",
    Array(
        "AREA_FILE_SHOW" => "page",
        "AREA_FILE_SUFFIX" => "content_menu",
        "EDIT_TEMPLATE" => ""
    )
);?>
