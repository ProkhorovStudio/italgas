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
    <div class="block-news-element">
        <div class="block-news-element_date"><?=$item["DISPLAY_ACTIVE_FROM"]?></div>
        <div class="block-news-element_content">
            <div class="block-news-element_content_left">
                <img src="<?=$item["PREVIEW_PICTURE"]["SRC"]?>" alt="">
            </div>
            <div class="block-news-element_content_right">
                <div class="block-news-element_title"><a href="<?=$item["DETAIL_PAGE_URL"]?>"><?=$item["NAME"]?></a></div>
                <div class="block-news-element_text"><?=$item["PREVIEW_TEXT"]?></div>
            </div>

        </div>
    </div>
<?endforeach;?>


<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<br /><?=$arResult["NAV_STRING"]?>
<?endif;?>

