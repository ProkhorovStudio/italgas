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
<?foreach ($arResult["ITEMS"] as $item):?>
    <?
    $name = $item["NAME"];
    if ($arParams['CUT_NEWS']) {
        if (mb_strlen($name) > $len) {
            $name = mb_substr($name, 0, $len).'...';
        }
    }
    ?>
    <div class="g-col g-col_33 g-col_m-50 g-col_s-100 block-news-element news-item">
        <div class="news news_list">
            <?if(!empty($item["PREVIEW_PICTURE"])):?>
                <a href="<?=$item["DETAIL_PAGE_URL"]?>" class="news__image" style="background-image: url(<?=$item["PREVIEW_PICTURE"]["SRC"]?>);"></a>
            <?endif;?>
            <div class="news__content">
                <div class="news__info">
                    <div class="news__date"><?=$item["DISPLAY_ACTIVE_FROM"]?></div>
                    <div class="news__theme"><?=$item['PARENT_SECT_NAME'];?></div>
                </div>
                <div class="news__text">
                    <a href="<?=$item["DETAIL_PAGE_URL"]?>" class="news__link h5">
                        <?=$name?>
                    </a>
                    <? if (!$arParams['CUT_NEWS']) { ?>
                        <div class="news__describe">
                            <?=$item["PREVIEW_TEXT"]?>
                        </div>
                    <? } ?>
                </div>
            </div>
        </div>
    </div>

<?endforeach;?>


<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<br /><?=$arResult["NAV_STRING"]?>
<?endif;?>

