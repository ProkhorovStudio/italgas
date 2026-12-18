<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
?>

<? $i = 0;
$delay = 400;
$countElement = count($arResult["ITEMS"]);
foreach ($arResult["ITEMS"] as $arItem):

    $coordinate = explode(',', $arItem["PROPERTIES"]["MAP_LOCATION"]["VALUE"]);

    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>

    <div class="g-col g-col_50 g-col_m-100">
        <div class="contact" data-aos="fade-up" data-aos-easing="ease-in"
             <? if (false && $i != 0) { ?>data-aos-delay="<?= $delay = $delay + 400; ?>"<? } ?>>
            <div class="contact__title"><?= $arItem["NAME"]; ?></div>
            <p><?= $arItem["PROPERTIES"]["ADDRESS"]["VALUE"]; ?></p>
            <p>
                <?= $arItem["PROPERTIES"]["PHONE"]["VALUE"]; ?>
                <a href="#" class="link-underline link-underline_light js-show-map"
                   data-longitude="<?= $coordinate[0] ?>"
                   data-latitude="<?= $coordinate[1] ?>">На карте</a>
            </p>
        </div><!-- /contact -->
    </div>
    <? $i++; ?>


    <? /* <div class="block-contacts-map">


        $APPLICATION->IncludeComponent(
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
                );
    </div>
 */?>

<? endforeach; ?>






