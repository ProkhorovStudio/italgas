<?
@define("CONTACTS_UNDER","Y");
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->AddViewContent('header-dynamic-button', 'Стать партнером');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/64/itkue2' data-skip-moving='true'> (function(w,d,u){ var
s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_64_itkue2.js'); </script>");
$APPLICATION->SetTitle("КОНТАКТЫ");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/contact.php"
    ),
    false
);
?>

    <div class="ptb-x pb-m0 bg-grey-d">
        <div class="content">
            <div class="page-up mb-l">
                <h2 class="mb-s">Адреса и филиалы</h2>
                <div class="mb-l text-grey h6 m-hidden">
                    Вы можете выбрать филиал и посмотреть информацию о нем на карте
                </div>
                <div class="g-row g-row_wrap">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:news.list",
                        "contact-list",
                        array(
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
                            "FIELD_CODE" => array(
                                0 => "",
                                1 => "",
                            ),
                            "FILTER_NAME" => "",
                            "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                            "IBLOCK_ID" => "21",
                            "IBLOCK_TYPE" => "contacts",
                            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
                            "INCLUDE_SUBSECTIONS" => "Y",
                            "MESSAGE_404" => "",
                            "NEWS_COUNT" => "20",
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
                                0 => "MAIL",
                                1 => "ADDRESS",
                                2 => "MAP_LOCATION",
                                3 => "PHONE",
                                4 => "",
                            ),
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
                            "STRICT_SECTION_CHECK" => "N",
                            "COMPONENT_TEMPLATE" => "contact-list"
                        ),
                        false
                    ); ?>
                </div>
            </div>
            <div class="ptb-x pb-m0 contact-feedback">
                <div class="g-row g-row_between g-row_middle g-row_m-wrap">
                    <div class="g-col g-col_m-100">
                        <div class="contact-feedback__wrapper">
                            <div class="contact-feedback__icon">
                                <svg>
                                    <use xlink:href="#icon-letter"></use>
                                </svg>
                            </div>
                            <div class="contact-feedback__text">
                                <h3>Обратная связь</h3>
                                <p>Вы можете написать нам сообщение. Мы любим получать письма.</p>
                            </div>
                        </div>
                    </div>

                    <div class="g-col g-col_m-100">
                        <div class="contact-feedback__button">
                            <a href="#" class="button button_primary">Написать нам</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>