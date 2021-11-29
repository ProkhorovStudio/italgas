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

<div class="brand-detail">
    <div class="brand-detail-header-block">
        <div class="brand-detail-title"><?=$arResult["NAME"]?></div>
        <div class="brand-detail-preview"><?=$arResult["PREVIEW_TEXT"]?></div>
    </div>
    <div class="press-center-detail_detail-text">
        <?echo $arResult["DETAIL_TEXT"];?>
    </div>
</div>

