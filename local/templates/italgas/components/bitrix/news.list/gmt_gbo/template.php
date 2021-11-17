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

<?foreach ($arResult["ITEMS"] as $item):?>
    <?=$item["PREVIEW_TEXT"]?>
    <?/*<div class="drop-block-image">
        <div class="drop-block-image-wrap-image">
            <img alt="" src="<?=$item["PREVIEW_PICTURE"]["SRC"]?>">
        </div>
        <div class="drop-block-image-wrap">
            <div class="drop-block-image-title">
                <?=$item["NAME"]?>
                <div class="drop-block-image-title-close" onclick="jsMain.dropBlockImage(this)">Закрыть</div>
            </div>
            <div class="drop-block-preview">
                <?=$item["PREVIEW_TEXT"]?>
            </div>
            <div class="drop-block-image-button-more" onclick="jsMain.dropBlockImage(this)">Подробнее ></div>
            <div class="drop-block-image-text">
                <div class="drop-block-image-text-wrap">
                    <div class="drop-block-image-content">
                        <?=$item["DETAIL_TEXT"]?>
                    </div>
                    <div class="drop-block-image-img-slider">
                        <?foreach ($item['PROPERTIES']['IMAGES']['VALUE'] as $image):?>
                            <a href="<?=CFile::GetPath($image)?>" data-fancybox="gallery<?=$item["ID"]?>">
                                <div class="drop-block-image-img-slider-wrap">
                                    <img src="<?=CFile::GetPath($image)?>" alt="">
                                </div>
                            </a>
                        <?endforeach;?>
                    </div>
                </div>
            </div>
        </div>
    </div>*/?>

<?endforeach;?>