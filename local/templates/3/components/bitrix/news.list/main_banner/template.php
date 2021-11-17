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



<? foreach ($arResult["ITEMS"] as $arItem): ?>
    <div class="banner__image">
        <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        ?>
        <picture>
            <source srcset="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>">
            <img src="<?= SITE_TEMPLATE_PATH ?>/images/banner-mobile.png" alt="banner">
        </picture>
    </div>
    <div class="banner__text text-center" data-aos-delay="800" data-aos="zoom-in">
        <div class="content">
            <h1 class="banner__title"><?=$arItem["NAME"]?></h1>
        </div>
    </div>
<? endforeach; ?>
