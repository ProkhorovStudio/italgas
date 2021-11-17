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
<?if (empty($arResult['ITEMS'])) return;?>
<div class="mb-xxl">
    <h2 class="mb-m">Текущие акции</h2>
<div class="slider js-actions-slider">
<?foreach ($arResult["ITEMS"] as $item):?>

    <div class="slider__item">
        <a href="<?=$item["DETAIL_PAGE_URL"]?>"
           style="background-image: url(
           <?=CFile::ResizeImageGet($item["PREVIEW_PICTURE"],array('width'=> 380, 'height'=>450),BX_RESIZE_IMAGE_PROPORTIONAL)['src']?>)"
           class="action">
<!--            <img src="--><?//=$item["PREVIEW_PICTURE"]["SRC"]?><!--" alt="action">-->
            <span class="action__name h2"><?=$item["NAME"]?></span>
        </a>
    </div>

<?endforeach;?>
</div>
</div>

