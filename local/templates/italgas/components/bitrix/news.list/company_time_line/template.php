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


        <?$right = false;
        $iYearLastValue = 0;
        ?>
        <?foreach($arResult["ITEMS"] as $arItem):?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            if ($arItem['PREVIEW_PICTURE']['ID'])
            {
                $src = CFile::GetPath($arItem["PREVIEW_PICTURE"]['ID']);
            }else{
                $src = false;
            }
            ?>
            <div class="step__item">
                <?if ($iYearLastValue != $arItem['PROPERTIES']['YEAR']['VALUE']):?>
                <div class="step__number"><?=$arItem['PROPERTIES']['YEAR']['VALUE'];?></div>
                <?endif;?>
                <div class="step__text">
                    <div class="h3 step__title">
                        <?=$arItem['NAME'];?>
                    </div>
                    <p>
                        <?=$arItem['PREVIEW_TEXT'];?>
                    </p>
                </div>
            </div>
        <?
            $iYearLastValue = $arItem['PROPERTIES']['YEAR']['VALUE'];
            endforeach;
        ?>




