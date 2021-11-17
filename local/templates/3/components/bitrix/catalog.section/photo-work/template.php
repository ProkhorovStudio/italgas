<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;
$this->setFrameMode(true);?>



<div class="work-photos-detail">
    <div class="work-photos-detail-deck">
        <?=$arResult["DESCRIPTION"];?>
    </div>

    <?foreach ($arResult['ITEMS'] as $item):?>

        <div class="work-photos-detail-item">
            <h2><?=$item['NAME'];?></h2>
            <div class="work-photos-detail-item-desc"><?=$item['DETAIL_TEXT'];?></div>
            <div class="work-photos-detail-item-images">
                <?foreach ($item['PROPERTIES']['IMAGES']['VALUE'] as $image):?>
                    <a href="<?=CFile::GetPath($image)?>" data-fancybox="gallery<?=$item["ID"]?>">
                        <div class="work-photos-detail-item-images-wrap">
                            <img src="<?=CFile::GetPath($image)?>" alt="">
                        </div>
                    </a>
                <?endforeach;?>
            </div>


        </div>
    <?endforeach;?>
</div>

