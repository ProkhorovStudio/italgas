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

$year = false;
?>

<div class="achievements block-max-800">
    <h1><?=$arParams["PAGER_TITLE"]??$APPLICATION->ShowTitle(false)?></h1>
    <?foreach($arResult["ITEMS"] as $arItem):?>
        <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        ?>

        <?if($year === false):?>
                <div class="drop-block-subtitle"><?= $arItem['PROPERTIES']['YEAR']['VALUE'];?></div>
                <?$year = $arItem['PROPERTIES']['YEAR']['VALUE'];?>
        <?elseif ($year !== $arItem['PROPERTIES']['YEAR']['VALUE']):?>
                <div class="drop-block-subtitle"><?= $arItem['PROPERTIES']['YEAR']['VALUE'];?></div>
        <?endif;?>

        <div class="drop-block" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <div class="drop-block-title">
                <?echo $arItem["NAME"]?>
                <div class="drop-block-title-close" onclick="jsMain.dropBlock(this)">Закрыть</div>
            </div>
            <div class="drop-block-button-more" onclick="jsMain.dropBlock(this)">Подробнее ></div>
            <div class="drop-block-text">
                <div class="drop-block-text-wrap">
                    <div class="drop-block-img">
                        <img src="<?echo $arItem["PREVIEW_PICTURE"]["SRC"]?>" alt="">
                    </div>
                    <div class="drop-block-content">
                        <?echo $arItem["PREVIEW_TEXT"]?>
                    </div>

                </div>
            </div>
        </div>
    <?endforeach;?>
</div>