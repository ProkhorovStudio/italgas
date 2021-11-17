<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Context;

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

$context = Context::getCurrent();
$request = $context->getRequest();
?>

<div class="pt-xx">
    <div class="content">
        <div class="mb-l">
            <? $APPLICATION->IncludeComponent(
                "bitrix:menu",
                "top_standart",
                array(
                    "ALLOW_MULTI_SELECT" => "N",
                    "CHILD_MENU_TYPE" => "",
                    "COMPONENT_TEMPLATE" => "top_standart",
                    "DELAY" => "N",
                    "MAX_LEVEL" => "1",
                    "MENU_CACHE_GET_VARS" => "",
                    "MENU_CACHE_TIME" => "3600",
                    "MENU_CACHE_TYPE" => "N",
                    "MENU_CACHE_USE_GROUPS" => "Y",
                    "ROOT_MENU_TYPE" => "left",
                    "USE_EXT" => "N"
                )
            ); ?>
        </div>
<?
$APPLICATION->IncludeComponent(
    "bitrix:news.detail",
    "press-centr-detail",
    array(
        "DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
        "DISPLAY_NAME" => $arParams["DISPLAY_NAME"],
        "DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
        "DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
        "FIELD_CODE" => $arParams["DETAIL_FIELD_CODE"],
        "PROPERTY_CODE" => $arParams["DETAIL_PROPERTY_CODE"],
        "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["detail"],
        "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
        "META_KEYWORDS" => $arParams["META_KEYWORDS"],
        "META_DESCRIPTION" => $arParams["META_DESCRIPTION"],
        "BROWSER_TITLE" => $arParams["BROWSER_TITLE"],
        "SET_CANONICAL_URL" => $arParams["DETAIL_SET_CANONICAL_URL"],
        "DISPLAY_PANEL" => $arParams["DISPLAY_PANEL"],
        "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
        "SET_TITLE" => $arParams["SET_TITLE"],
        "MESSAGE_404" => $arParams["MESSAGE_404"],
        "SET_STATUS_404" => $arParams["SET_STATUS_404"],
        "SHOW_404" => $arParams["SHOW_404"],
        "FILE_404" => $arParams["FILE_404"],
        "INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
        "ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
        "ACTIVE_DATE_FORMAT" => $arParams["DETAIL_ACTIVE_DATE_FORMAT"],
        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
        "CACHE_TIME" => $arParams["CACHE_TIME"],
        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
        "USE_PERMISSIONS" => $arParams["USE_PERMISSIONS"],
        "GROUP_PERMISSIONS" => $arParams["GROUP_PERMISSIONS"],
        "DISPLAY_TOP_PAGER" => $arParams["DETAIL_DISPLAY_TOP_PAGER"],
        "DISPLAY_BOTTOM_PAGER" => $arParams["DETAIL_DISPLAY_BOTTOM_PAGER"],
        "PAGER_TITLE" => $arParams["DETAIL_PAGER_TITLE"],
        "PAGER_SHOW_ALWAYS" => "N",
        "PAGER_TEMPLATE" => $arParams["DETAIL_PAGER_TEMPLATE"],
        "PAGER_SHOW_ALL" => $arParams["DETAIL_PAGER_SHOW_ALL"],
        "CHECK_DATES" => $arParams["CHECK_DATES"],
        "ELEMENT_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
        "ELEMENT_CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"],
        "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
        "SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
        "IBLOCK_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["news"],
        "USE_SHARE" => $arParams["USE_SHARE"],
        "SHARE_HIDE" => $arParams["SHARE_HIDE"],
        "SHARE_TEMPLATE" => $arParams["SHARE_TEMPLATE"],
        "SHARE_HANDLERS" => $arParams["SHARE_HANDLERS"],
        "SHARE_SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
        "SHARE_SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
        "ADD_ELEMENT_CHAIN" => (isset($arParams["ADD_ELEMENT_CHAIN"]) ? $arParams["ADD_ELEMENT_CHAIN"] : ''),
        'STRICT_SECTION_CHECK' => (isset($arParams['STRICT_SECTION_CHECK']) ? $arParams['STRICT_SECTION_CHECK'] : ''),
    ),
    $component
);
?>
        <div class="mb-xxl page-banner" data-aos="fade-up" data-aos-easing="ease-out">
            <img src="<?= SITE_TEMPLATE_PATH ?>/images/banner.png" alt="banner">
        </div>

        <div class="mb-l brief">
            <div class="g-row g-row_between g-row_m-wrap">
                <div class="g-col g-col_m-100">
                    <div class="brief__item">
                        <div class="brief__data">90%</div>
                        <div class="brief__text">клиентов приезжают по рекомендации</div>
                    </div>
                </div>
                <div class="g-col g-col_m-100">
                    <div class="brief__item">
                        <div class="brief__data">12 лет</div>
                        <div class="brief__text">опыт работы компании</div>
                    </div>
                </div>
                <div class="g-col g-col_m-100">
                    <div class="brief__item">
                        <div class="brief__data">5 лет</div>
                        <div class="brief__text">гарантии на все виды работ</div>
                    </div>
                </div>
            </div>
        </div><!-- /brief -->

        <div class="mb-m h2">
            Особенная роль в системе ГБО принадлежит редуктору - конструкции, которого помогает поддерживать рабочее
            газовое
            давление в размещенном спецоборудовании, формируя порцию топлива для впрыскивания в мотор. На
            сегодняшний
            день можно
            приобрести различные модели редукторов ГБО.
        </div>
        <div class="h6 mb-l">Фирменный установочный центр «ИТАЛГАЗ ИНЖИНИРИНГ» устанавливает и обслуживает
            автомобильное
            газобаллонное оборудование с
            2004 года. В техцентре работают высококлассные опытные специалисты, прошедшие обучение у итальянских
            производителей
            ГБО.
        </div>
        <div class="mb-xxl">
            <div class="g-row g-row_wrap">
                <div class="g-col mb-s">
                    <a href="#" class="button button_secondary">Записаться на установку</a>
                </div>
                <div class="g-col">
                    <a href="#" class="button button_third">Записаться на установку</a>
                </div>
            </div>
        </div>
        <div class="mb-xxl">
            <h2 class="mb-m">Текущие акции</h2>

            <?
            $GLOBALS['arrFilter'] = array("SECTION_ID" => 5);
            $APPLICATION->IncludeComponent(
                "bitrix:news.list",
                "special_offers",
                array(
                    "DISPLAY_DATE" => "Y",
                    "DISPLAY_NAME" => "Y",
                    "DISPLAY_PICTURE" => "Y",
                    "DISPLAY_PREVIEW_TEXT" => "Y",
                    "AJAX_MODE" => "Y",
                    "IBLOCK_TYPE" => "-",
                    "IBLOCK_ID" => "11",
                    "NEWS_COUNT" => "10",
                    "SORT_BY1" => "ACTIVE_FROM",
                    "SORT_ORDER1" => "DESC",
                    "SORT_BY2" => "SORT",
                    "SORT_ORDER2" => "ASC",
                    "FILTER_NAME" => "arrFilter",
                    "FIELD_CODE" => array(
                        0 => "ID",
                        1 => "",
                    ),
                    "PROPERTY_CODE" => array(
                        0 => "",
                        1 => "DESCRIPTION",
                        2 => "",
                    ),
                    "CHECK_DATES" => "Y",
                    "DETAIL_URL" => "",
                    "PREVIEW_TRUNCATE_LEN" => "",
                    "ACTIVE_DATE_FORMAT" => "d.m.Y",
                    "SET_TITLE" => "N",
                    "SET_BROWSER_TITLE" => "N",
                    "SET_META_KEYWORDS" => "N",
                    "SET_META_DESCRIPTION" => "N",
                    "SET_LAST_MODIFIED" => "N",
                    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                    "ADD_SECTIONS_CHAIN" => "N",
                    "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                    "PARENT_SECTION" => "",
                    "PARENT_SECTION_CODE" => "",
                    "INCLUDE_SUBSECTIONS" => "Y",
                    "CACHE_TYPE" => "A",
                    "CACHE_TIME" => "3600",
                    "CACHE_FILTER" => "Y",
                    "CACHE_GROUPS" => "Y",
                    "DISPLAY_TOP_PAGER" => "N",
                    "DISPLAY_BOTTOM_PAGER" => "N",
                    "PAGER_TITLE" => "Новости",
                    "PAGER_SHOW_ALWAYS" => "N",
                    "PAGER_TEMPLATE" => "",
                    "PAGER_DESC_NUMBERING" => "N",
                    "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                    "PAGER_SHOW_ALL" => "N",
                    "PAGER_BASE_LINK_ENABLE" => "Y",
                    "SET_STATUS_404" => "Y",
                    "SHOW_404" => "Y",
                    "MESSAGE_404" => "",
                    "PAGER_BASE_LINK" => "",
                    "PAGER_PARAMS_NAME" => "arrPager",
                    "AJAX_OPTION_JUMP" => "N",
                    "AJAX_OPTION_STYLE" => "Y",
                    "AJAX_OPTION_HISTORY" => "N",
                    "AJAX_OPTION_ADDITIONAL" => "",
                    "COMPONENT_TEMPLATE" => "special_offers",
                    "STRICT_SECTION_CHECK" => "N",
                    "FILE_404" => ""
                ),
                false
            ); ?>
        </div>

        <div class="mb-xxl">
            <h2 class="mb-l">Цены</h2>
            <div class="tabs js-tabs">
                <div class="tabs-menu">
                    <div class="tabs-menu__link js-tabs-link is-active" data-href='1'>Пропан</div>
                    <div class="tabs-menu__link js-tabs-link" data-href='2'>Метан</div>
                    <div class="tabs-menu__link js-tabs-link" data-href='3'>ГДС</div>
                </div>
                <div class="tabs-block js-tabs-block" data-block='1'>
                    <h3 class="mb-s">Популярные услуги и цены Italgas 77</h3>
                    <div class="mb-m scroll-block">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Наименование</th>
                                <th>4 цилиндра</th>
                                <th>6 цилиндров</th>
                                <th>8 цилиндров</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>OMVL</td>
                                <td class="table__data">35000 руб</td>
                                <td class="table__data">55000 руб</td>
                                <td class="table__data">45000 руб</td>
                            </tr>
                            <tr>
                                <td>Saver</td>
                                <td class="table__data">35000 руб</td>
                                <td class="table__data">55000 руб</td>
                                <td class="table__data">45000 руб</td>
                            </tr>
                            </tbody>
                        </table>
                    </div><!-- /scroll-block -->

                    <h3 class="mb-s">Фиксированные цены на модели</h3>
                    <div class="mb-m scroll-block">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Наименование</th>
                                <th>6 цилиндров</th>
                                <th>8 цилиндров</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Toyota LC100, Lexus GX470</td>
                                <td class="table__data">55000 руб</td>
                                <td class="table__data">45000 руб</td>
                            </tr>
                            <tr>
                                <td>Toyota LC200, Lexus LX570, Cadillac Escalade; тор. 95 л; 2 редуктора</td>
                                <td class="table__data">55000 руб</td>
                                <td class="table__data">45000 руб</td>
                            </tr>
                            </tbody>
                        </table>
                    </div><!-- /scroll-block -->

                    <h3 class="mb-s">Дополнительные услуги</h3>
                    <div class="mb-l scroll-block">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Наименование</th>
                                <th>Стоимость</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>Установка фильтра газа с сепаратором конденсата и сменным картриджем из
                                    полиэстра
                                </td>
                                <td class="table__data">500 руб</td>
                            </tr>
                            <tr>
                                <td>Установка ГБО со снятием впускного коллектора</td>
                                <td class="table__data">2000-4000 руб</td>
                            </tr>
                            </tbody>
                        </table>
                    </div><!-- /scroll-block -->
                </div>
                <div class="tabs-block js-tabs-block hidden" data-block='2'>2</div>
                <div class="tabs-block js-tabs-block hidden" data-block='3'>3</div>
            </div>
        </div>

        <h2 class="mb-m">Редукторы OMVL</h2>
    </div><!-- /content -->

</div>