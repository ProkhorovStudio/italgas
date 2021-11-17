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
        <div class="tabs js-tabs">
            <div class="tabs-menu">
                <? $APPLICATION->IncludeComponent(
                    "neti:filter.news",
                    "",
                    array(
                        "CACHE_TIME" => "3600000",
                        "CACHE_TYPE" => "A",
                        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"]
                    ), $this->__component
                ); ?>
            </div>

            <div class="tabs-block  ">
                <div class="g-row g-row_wrap ajax_reload_area news-list">
                    <? if ($request->isAjaxRequest()) {
                        $APPLICATION->RestartBuffer();
                        $requests = $request->get("filter");
                        $newFilter = [];
                        if ($requests['SECTION_ID'] != ''){
                            $newFilter['SECTION_ID'] = $requests['SECTION_ID'];
                        } else {

                        }
                        if (!empty($requests[">PROPERTY_DATE"])){
                            if ($requests[">PROPERTY_DATE"] == '0001-11-01'){
                                $newFilter[">PROPERTY_DATE"] = '';
                            }
                        }
                        //$GLOBALS['FILTER_NEWS'] = $request->get("filter");
                        $GLOBALS['FILTER_NEWS'] = $newFilter;
                    } ?>

                    <? $APPLICATION->IncludeComponent(
                        "neti:pagen.news",
                        "pagen",
                        array(
                            "CACHE_TIME" => "3600000",
                            "CACHE_TYPE" => "A",
                            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                            "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                            "FILTER" => $GLOBALS['FILTER_NEWS'],
                            "DATE_PERIOD" => $GLOBALS['FILTER_NEWS']["DATE_PERIOD"]
                        ), $this->__component
                    ); ?>
                    <?
                    $arParams["FILTER_NAME"] = 'FILTER_NEWS';
                    if (!empty($GLOBALS['FILTER_NEWS']['SECTION_ID'])){
                        $GLOBALS['FILTER_NEWS'][] = $arResult["PAGEN"]["FILTER_NAV"];
                    }
                    ?>
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:news.list",
                        "press-centr",
                        array(
                            "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                            "NEWS_COUNT" => $arParams["NEWS_COUNT"],
                            "SORT_BY1" => $arParams["SORT_BY1"],
                            "SORT_ORDER1" => $arParams["SORT_ORDER1"],
                            "SORT_BY2" => $arParams["SORT_BY2"],
                            "SORT_ORDER2" => $arParams["SORT_ORDER2"],
                            "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
                            "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
                            "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["detail"],
                            "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
                            "IBLOCK_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["news"],
                            "DISPLAY_PANEL" => $arParams["DISPLAY_PANEL"],
                            "SET_TITLE" => $arParams["SET_TITLE"],
                            "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                            "MESSAGE_404" => $arParams["MESSAGE_404"],
                            "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                            "SHOW_404" => $arParams["SHOW_404"],
                            "FILE_404" => $arParams["FILE_404"],
                            "INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
                            "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                            "CACHE_TIME" => $arParams["CACHE_TIME"],
                            "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                            "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                            "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
                            "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
                            "PAGER_TITLE" => $arParams["PAGER_TITLE"],
                            "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
                            "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
                            "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
                            "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                            "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                            "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
                            "PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
                            "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                            "DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
                            "DISPLAY_NAME" => "Y",
                            "DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
                            "DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
                            "PREVIEW_TRUNCATE_LEN" => $arParams["PREVIEW_TRUNCATE_LEN"],
                            "ACTIVE_DATE_FORMAT" => $arParams["LIST_ACTIVE_DATE_FORMAT"],
                            "USE_PERMISSIONS" => $arParams["USE_PERMISSIONS"],
                            "GROUP_PERMISSIONS" => $arParams["GROUP_PERMISSIONS"],
                            "FILTER_NAME" => $arParams["FILTER_NAME"],
                            "HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],
                            "CHECK_DATES" => $arParams["CHECK_DATES"],
                        ),
                        $component
                    ); ?>

                    <?/*<div class="block-news-pagenation mb-20">

                        <div class="block-news-pagenation-month">

                            <? if(!empty($arResult["PAGEN"]["PREV_BUTTON"])): ?>
                            <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<?=$arResult["PAGEN"]["PREV_BUTTON"]["START"]; ?>')"><<</div>
                            <? endif; ?>

                            <? foreach ($arResult["PAGEN"]["PREV"] as $monthPrev): ?>
                            <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<?=$monthPrev["START"] ?>');"><?=$monthPrev["FORMAT_DATE"] ?></div>
                            <? endforeach; ?>

                            <div class="block-news-pagenation-month__link active"><?=$arResult["PAGEN"]['NOW']["FORMAT_DATE"] ?></div>

                            <? foreach ($arResult["PAGEN"]["NEXT"] as $monthNext): ?>
                            <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<?=$monthNext["START"] ?>');"><?=$monthNext["FORMAT_DATE"] ?></div>
                            <? endforeach; ?>

                            <? if(!empty($arResult["PAGEN"]["NEXT_BUTTON"])): ?>
                            <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<?=$arResult["PAGEN"]["NEXT_BUTTON"]["START"]; ?>');">>></div>
                            <? endif; ?>

                        </div>

                        <div class="block-news-pagenation-year">

                            <? foreach ($arResult["PAGEN"]["YEAR"] as $year): ?>
                                <div class="block-news-pagenation-month__year <? if($year["ACTIVE"]){echo 'active';} ?>" onclick="jsFilterCase.setPeriod('<?=$year["VALUE"] ?>');"><?=$year["NAME"] ?></div>
                            <? endforeach; ?>

                        </div>

                    </div>*/?>
                    <? if ($request->isAjaxRequest()) {
                        die();
                    } ?>
                </div>

            </div>
        </div>
    </div>
    <? /*
            <div class="block-news-right">

		<div class="block-news-filter">

            <? $APPLICATION->IncludeComponent(
                "neti:filter.news",
                "",
                Array(
                    "CACHE_TIME" => "3600000",
                    "CACHE_TYPE" => "A",
                    "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                    "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"]
                ),$this->__component
            ); ?>

        </div>

		<div class="block-news-search">

            <? $APPLICATION->IncludeComponent(
                "neti:filter.news",
                "search",
                Array(
                    "CACHE_TIME" => "3600000",
                    "CACHE_TYPE" => "A",
                    "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                    "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"]
                )
            ); ?>
		</div>



        <div class="ajax_reload_area">
            <? if($request->isAjaxRequest()){
                $APPLICATION->RestartBuffer();
                $GLOBALS['FILTER_NEWS'] =  $request->get("filter");
            } ?>

            <? $APPLICATION->IncludeComponent(
                "neti:pagen.news",
                "pagen",
                Array(
                    "CACHE_TIME" => "3600000",
                    "CACHE_TYPE" => "A",
                    "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                    "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                    "FILTER" => $GLOBALS['FILTER_NEWS'],
                    "DATE_PERIOD" => $GLOBALS['FILTER_NEWS']["DATE_PERIOD"]
                ),$this->__component
            ); ?>

            <? 
            $arParams["FILTER_NAME"] = 'FILTER_NEWS';
            $GLOBALS['FILTER_NEWS'][] = $arResult["PAGEN"]["FILTER_NAV"];
             ?>

            <div class="block-news-elements">

                <? $APPLICATION->IncludeComponent(
                    "bitrix:news.list",
                    "press-centr",
                    Array(
                        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                        "NEWS_COUNT" => $arParams["NEWS_COUNT"],
                        "SORT_BY1" => $arParams["SORT_BY1"],
                        "SORT_ORDER1" => $arParams["SORT_ORDER1"],
                        "SORT_BY2" => $arParams["SORT_BY2"],
                        "SORT_ORDER2" => $arParams["SORT_ORDER2"],
                        "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
                        "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
                        "DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["detail"],
                        "SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
                        "IBLOCK_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["news"],
                        "DISPLAY_PANEL" => $arParams["DISPLAY_PANEL"],
                        "SET_TITLE" => $arParams["SET_TITLE"],
                        "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                        "MESSAGE_404" => $arParams["MESSAGE_404"],
                        "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                        "SHOW_404" => $arParams["SHOW_404"],
                        "FILE_404" => $arParams["FILE_404"],
                        "INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
                        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                        "CACHE_TIME" => $arParams["CACHE_TIME"],
                        "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                        "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
                        "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
                        "PAGER_TITLE" => $arParams["PAGER_TITLE"],
                        "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
                        "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
                        "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
                        "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                        "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                        "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
                        "PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
                        "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                        "DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
                        "DISPLAY_NAME" => "Y",
                        "DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
                        "DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
                        "PREVIEW_TRUNCATE_LEN" => $arParams["PREVIEW_TRUNCATE_LEN"],
                        "ACTIVE_DATE_FORMAT" => $arParams["LIST_ACTIVE_DATE_FORMAT"],
                        "USE_PERMISSIONS" => $arParams["USE_PERMISSIONS"],
                        "GROUP_PERMISSIONS" => $arParams["GROUP_PERMISSIONS"],
                        "FILTER_NAME" => $arParams["FILTER_NAME"],
                        "HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],
                        "CHECK_DATES" => $arParams["CHECK_DATES"],
                    ),
                    $component
                ); ?>



            </div>

            <div class="block-news-pagenation mb-20">

                <div class="block-news-pagenation-month">

                    <? if(!empty($arResult["PAGEN"]["PREV_BUTTON"])): ?>
                        <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<? =$arResult["PAGEN"]["PREV_BUTTON"]["START"]; ?>')"><<</div>
                    <? endif; ?>

                    <? foreach ($arResult["PAGEN"]["PREV"] as $monthPrev): ?>
                        <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<? =$monthPrev["START"] ?>');"><? =$monthPrev["FORMAT_DATE"] ?></div>
                    <? endforeach; ?>

                    <div class="block-news-pagenation-month__link active"><? =$arResult["PAGEN"]['NOW']["FORMAT_DATE"] ?></div>

                    <? foreach ($arResult["PAGEN"]["NEXT"] as $monthNext): ?>
                            <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<? =$monthNext["START"] ?>');"><? =$monthNext["FORMAT_DATE"] ?></div>
                    <? endforeach; ?>

                    <? if(!empty($arResult["PAGEN"]["NEXT_BUTTON"])): ?>
                        <div class="block-news-pagenation-month__link" onclick="jsFilterCase.setPeriod('<? =$arResult["PAGEN"]["NEXT_BUTTON"]["START"]; ?>');">>></div>
                    <? endif; ?>

                </div>
                
                <div class="block-news-pagenation-year">

                    <? foreach ($arResult["PAGEN"]["YEAR"] as $year): ?>
                        <div class="block-news-pagenation-month__year <? if($year["ACTIVE"]){echo 'active';} ?>" onclick="jsFilterCase.setPeriod('<? =$year["VALUE"] ?>');"><? =$year["NAME"] ?></div>
                    <? endforeach; ?>

                </div>

            </div>

            <? if($request->isAjaxRequest()){
                die();
            } ?>

        </div>


    </div>

    <div class="block-news-left mt-30">
        <? $APPLICATION->IncludeComponent(
            "bitrix:main.include",
            ".default",
            array(
                "AREA_FILE_SHOW" => "file",
                "AREA_FILE_SUFFIX" => "inc",
                "EDIT_TEMPLATE" => "",
                "COMPONENT_TEMPLATE" => ".default",
                "PATH" => "/includes/press-tsentr/contact.php"
            ),
            false
        ); ?>
    </div>*/ ?>

</div>