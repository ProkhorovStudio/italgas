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
    <div class="mb-m slider js-photo-slider">
        <?foreach ($arResult["ITEMS"] as $item):?>
            <div class="slider__item">
                <a href="<?= $item['PREVIEW_PICTURE']['SRC'] ?>" data-fancybox="gallery" class="project-link">
                    <img src="<?= CFile::ResizeImageGet($item['PREVIEW_PICTURE'], array('width'=>200, 'height'=>160), BX_RESIZE_IMAGE_EXACT, true)['src'];?>" alt="">
                    <span class="project-link__name"><?=$item['NAME']?></span>
                </a>
            </div>
        <? endforeach; ?>
    </div>