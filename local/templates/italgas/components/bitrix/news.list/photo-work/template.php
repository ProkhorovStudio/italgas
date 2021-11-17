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
$this->setFrameMode(true); ?>

<div class="g-row g-row_wrap">
    <?foreach ($arResult["ITEMS"] as $item):?>
        <div class="g-col g-col_25 g-col_l-33 g-col_m-50 g-col_s-100">
            <div class="news">
                <a href="<?=$item["DETAIL_PAGE_URL"]?>" class="news__image"
                   style="background-image: url(
                   <?=CFile::ResizeImageGet($item["PREVIEW_PICTURE"],array('width'=> 370, 'height'=>270),BX_RESIZE_IMAGE_PROPORTIONAL)['src']?>)">
                    <!--<img  src="<?=$item["PREVIEW_PICTURE"]["SRC"]?>" alt="main" style="height: 250px">-->
                </a>
                <div class="news__content">
                    <div class="news__text">
                        <a href="<?=$item["DETAIL_PAGE_URL"]?>" class="news__link">
                            <?=$item["NAME"]?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?endforeach;?>
</div>

