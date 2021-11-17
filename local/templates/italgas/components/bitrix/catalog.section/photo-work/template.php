<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$this->setFrameMode(true);
$arResult['PICTURE'] = CFile::ResizeImageGet($arResult['PICTURE'], array('width'=>800, 'height'=>600), BX_RESIZE_IMAGE_EXACT, true)
?>

<div class="mb-xxl">
    <!--<div class = "work-photos__banner" style="background-image: url(<?=$arResult['PICTURE']['src']?>)"></div>-->
        <!--<img src="<?=$arResult['PICTURE']['src']?>"><br>-->
    <p><?=$arResult['DESCRIPTION'];?></p>
</div>

<div class="mb-xxl">
    <? foreach ($arResult['ITEMS'] as $item): ?>
        <div class="work-photos-detail-item">
            <h2 class="mb-l"><?= $item['NAME']; ?></h2>
            <div class="mb-m">
                <div class="g-row g-row_wrap">
                    <div class="g-row g-row_wrap">

                        <?if (isset($item['PROPERTIES']['FEATURES'])):?>
                            <?foreach ($item['PROPERTIES']['FEATURES']['VALUE'] as $feature):?>
                                <div class="g-col g-col_33 g-col_m-100">
                                    <div class="point">
                                        <div class="point__icon">
                                            <img src="<?=SITE_TEMPLATE_PATH?>/css/img/point.svg" alt="point">
                                        </div>
                                        <div class="point__text">
                                            <?=$feature?>
                                        </div>
                                    </div>
                                </div>
                            <?endforeach;?>
                        <?endif;?>

                    </div>
                </div>
            </div>
            <div class="mb-m slider js-photo-slider">
                <? foreach ($item['PROPERTIES']['IMAGES']['VALUE'] as $image): ?>
                <div class="slider__item">
                    <a href="<?= CFile::GetPath($image) ?>" data-fancybox="gallery">
                        <img src="<?= CFile::ResizeImageGet($image, array('width'=>200, 'height'=>160), BX_RESIZE_IMAGE_EXACT, true)['src'];?>" alt="">
                    </a>
                </div>
                <? endforeach; ?>
            </div>
            <? //<div class="m-hidden">?>
            <div class = "mb-m">
                <?= $item['DETAIL_TEXT']; ?>
            </div>

        </div>
    <? endforeach; ?>
</div>

