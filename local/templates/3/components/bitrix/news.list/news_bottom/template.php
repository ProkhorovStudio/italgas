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
$len = COption::GetOptionString( "askaron.settings", "UF_LEN_PRESS");
?>
<div class="g-row g-row_wrap">
    <?foreach ($arResult["ITEMS"] as $item):?>
        <? $item['PREVIEW_PICTURE'] = CFile::ResizeImageGet(
            $item['PREVIEW_PICTURE'],
            array('width' => 315, 'height' => 230),
            BX_RESIZE_IMAGE_EXACT,
            true
        );?>
        <? $name = $item["NAME"];
        if (mb_strlen($item["NAME"]) > $len) {
            $name = mb_substr($item["NAME"], 0, $len).'...';
        }?>
        <div class="g-col g-col_25 g-col_l-33 g-col_m-50 g-col_s-100">
            <div class="news">
                <a href="<?=$item["DETAIL_PAGE_URL"]?>" class="news__image">
                    <img width="<?=$item["PREVIEW_PICTURE"]["width"]?>" height="<?=$item["PREVIEW_PICTURE"]["height"]?>" src="<?=$item["PREVIEW_PICTURE"]["src"]?>" alt="main">
                </a>
                <div class="news__content">
                    <div class="news__info">
                        <div class="news__date"><?=$item["DISPLAY_ACTIVE_FROM"]?></div>
                        <div class="news__theme"><?=$item['PARENT_SECT_NAME'];?></div>
                    </div>
                    <div class="news__text">
                        <a href="<?=$item["DETAIL_PAGE_URL"]?>" class="news__link">
                            <?=$name?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?endforeach;?>
</div>

