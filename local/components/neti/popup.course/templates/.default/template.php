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
if (isset($arResult['FORMAT_PROPERTIES']['TEACHERS'][0])) {
    $arResult['TEACHER'] = $arResult['FORMAT_PROPERTIES']['TEACHERS'][0];
    $arResult['TEACHER']['PREVIEW_PICTURE'] = CFile::ResizeImageGet(
        $arResult['TEACHER']['PREVIEW_PICTURE'],
        array('width'=>150, 'height'=>150),
        BX_RESIZE_IMAGE_PROPORTIONAL,
        true
    );
}
?>
<div class="event">
    <div class="event__image">
        <img src="<?=$arResult['TEACHER']['PREVIEW_PICTURE']['src']?>" alt="author">
    </div>
    <div class="event__content">
        <div class="event__author"><?=$arResult['TEACHER']['PREVIEW_TEXT']?></div>
        <div class="event__info">Ведущий курса</div>
        <div class="event__title"><?=$arResult['NAME']?></div>
        <div class="event__text"><?=$arResult['PREVIEW_TEXT']?></div>
        <a href="<?=$arResult['DETAIL_PAGE_URL']?>" class="button button_primary">Подробнее</a>
    </div>
</div>
