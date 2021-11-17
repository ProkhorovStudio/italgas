<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

array (

)

?>

<? $i = 0;
$delay = 400;
$countElement = count($arResult["ITEMS"]);
foreach($arResult["ITEMS"] as $arItem):

    $coordinate = explode(',',$arItem["PROPERTIES"]["MAP_LOCATION"]["VALUE"]);

    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>

    <div class="g-col g-col_50 g-col_m-100">
        <div class="contact" data-aos="fade-up" data-aos-easing="ease-in" <?if ($i != 0) { ?>data-aos-delay="<?=$delay = $delay+400;?>"<? } ?>>
            <div class="contact__title"><?=$arItem["NAME"];?></div>
            <p><?=$arItem["PROPERTIES"]["ADDRESS"]["VALUE"];?></p>
            <p>
                <?=$arItem["PROPERTIES"]["PHONE"]["VALUE"];?>
                <a href="#" class="link-underline link-underline_light js-show-map" data-longitude="<?=$coordinate[1]?>"
                   data-latitude="<?=$coordinate[0]?>">На карте</a>
            </p>
        </div><!-- /contact -->
    </div>
<?$i++; ?>

    <!--<div class="block-contacts">
        <div class="block-contacts-data">
            <div class="block-contacts-data-title h2"><?/*=$arItem["NAME"]*/?></div>
            <?/*if(!empty($arItem["PROPERTIES"]["ADDRESS"]["VALUE"])):*/?>
                <div class="block-contacts-data-item">
                    <div class="block-contacts-data-icon"><img src="/local/templates/italgas/img/icon/place_marker.svg" alt=""></div>
                    <div class="block-contacts-data-wrap">
                        <div class="block-contacts-data-name">Адрес</div>
                        <div class="block-contacts-data-text"><?/*=$arItem["PROPERTIES"]["ADDRESS"]["VALUE"];*/?></div>
                    </div>
                </div>
            <?/*endif;*/?>
            <?/*if(!empty($arItem["PROPERTIES"]["ADDRESS"]["VALUE"])):*/?>
                <div class="block-contacts-data-item">
                    <div class="block-contacts-data-icon"><img src="/local/templates/italgas/img/icon/phone.svg" alt=""></div>
                    <div class="block-contacts-data-wrap">
                        <div class="block-contacts-data-name">Телефон</div>
                        <div class="block-contacts-data-text"><a href="tel:<?/*=$arItem["PROPERTIES"]["PHONE"]["VALUE"]*/?>"><?/*=$arItem["PROPERTIES"]["PHONE"]["VALUE"]*/?></a></div>
                    </div>
                </div>
            <?/*endif;*/?>
            <?/*if(!empty($arItem["PROPERTIES"]["ADDRESS"]["VALUE"])):*/?>
                <div class="block-contacts-data-item">
                    <div class="block-contacts-data-icon"><img src="/local/templates/italgas/img/icon/email.svg" alt=""></div>
                    <div class="block-contacts-data-wrap">
                        <div class="block-contacts-data-name">Эл. почта</div>
                        <div class="block-contacts-data-text"><a href="mailto:<?/*=$arItem["PROPERTIES"]["MAIL"]["VALUE"]*/?>"><?/*=$arItem["PROPERTIES"]["MAIL"]["VALUE"]*/?></a></div>
                    </div>
                </div>
            <?/*endif;*/?>
        </div>

        <?/*if(!empty($arItem["PROPERTIES"]["MAP_LOCATION"]["VALUE"])):*/?>
            <div class="block-contacts-map">


                <?/*
                $coordinate = explode(',',$arItem["PROPERTIES"]["MAP_LOCATION"]["VALUE"]);



                $mapProp = [
                    'yandex_lat' => $coordinate[0],
                    'yandex_lon' => $coordinate[1],
                    'yandex_scale' => 10,
                    'PLACEMARKS' => [
                        [
                            'LON' => $coordinate[1],
                            'LAT' => $coordinate[0],
                            'TEXT' => $arItem["NAME"],
                        ],
                    ],
                    'POLYLINES' =>[],
                ];
                $strProp = serialize($mapProp);
                */?>

                <?/*$APPLICATION->IncludeComponent(
                    "bitrix:map.yandex.view",
                    ".default",
                    array(
                        "API_KEY" => "",
                        "CONTROLS" => array(
                            0 => "ZOOM",
                            1 => "MINIMAP",
                            2 => "TYPECONTROL",
                            3 => "SCALELINE",
                        ),
                        "INIT_MAP_TYPE" => "MAP",
                        "MAP_DATA" => $strProp,
                        "MAP_HEIGHT" => "500",
                        "MAP_ID" => "",
                        "MAP_WIDTH" => "",
                        "OPTIONS" => array(
                            0 => "ENABLE_SCROLL_ZOOM",
                            1 => "ENABLE_DBLCLICK_ZOOM",
                            2 => "ENABLE_DRAGGING",
                        ),
                        "COMPONENT_TEMPLATE" => ".default"
                    ),
                    false
                );*/?>
            </div>
        <?/*endif;*/?>
    </div>-->
<?endforeach;?>






