<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Type\DateTime;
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

<div class="news">
    <div class="news__title h2">Новости</div>
    <div class="news__list">
        <?foreach($arResult["ITEMS"] as $arItem):?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>

            <div class="news__element" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>">
                    <div class="news__element-date">
                        <?
                        $datePub = new DateTime($arItem["PROPERTIES"]["DATE"]["VALUE"], "d.m.Y");
                        echo CIBlockFormatProperties::DateFormat("d F Y", $datePub->getTimestamp())
                        ?>
                    </div>
                    <div class="news__element-img">
                        <?if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arItem["PREVIEW_PICTURE"])):?>
                            <img
                                    border="0"
                                    src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>"
                                    width="<?=$arItem["PREVIEW_PICTURE"]["WIDTH"]?>"
                                    height="<?=$arItem["PREVIEW_PICTURE"]["HEIGHT"]?>"
                                    alt="<?=$arItem["PREVIEW_PICTURE"]["ALT"]?>"
                                    title="<?=$arItem["PREVIEW_PICTURE"]["TITLE"]?>"
                            />
                        <?endif?>
                    </div>
                    <div class="news__element-title h4"><?echo $arItem["NAME"]?></div>
                    <div class="news__element-text"><?=$arItem["PREVIEW_TEXT"]?></div>
                </a>
            </div>
        <?endforeach;?>
    </div>
</div>
