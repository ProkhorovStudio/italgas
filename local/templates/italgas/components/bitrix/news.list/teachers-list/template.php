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
?>


            <?foreach($arResult["ITEMS"] as $arItem):?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>
                <div class="g-col g-col_20 g-col_d-25 g-col_t-33 g-col_s-50">
                    <div class="person" data-aos="fade-up" data-aos-easing="ease-in" data-aos-delay="200">
                        <?//if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arItem["PREVIEW_PICTURE"])):?>
                        <div class="person__image">
                            <div class="sub_block" style="background-image: url(<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>)"></div>
<!--                            <img src="--><?//=$arItem["PREVIEW_PICTURE"]["SRC"]?><!--" alt="person">-->
                        </div>
                        <?//endif;?>
                        <div class="person__name h5"><?echo $arItem["NAME"]?></div>
                        <p><?=$arItem["PREVIEW_TEXT"]?></p>
                    </div>
                </div>
            <?endforeach;?>

