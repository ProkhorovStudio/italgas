<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
    <div class="g-row g-row_s-narrow">

        <?
        $previousLevel = 0;
        foreach($arResult as $arItem):?>
            <div class="g-col g-col_33 g-col_s-full">
                <a href="<?=$arItem["LINK"]?>" class="link-button <?if ($arItem["SELECTED"]):?> is-active <?endif?>"><?=$arItem["TEXT"]?></a>
            </div>
        <?endforeach?>

        <?if ($previousLevel > 1)://close last item tags?>
            <?=str_repeat("</ul></li>", ($previousLevel-1) );?>
        <?endif?>

    </div>

<?endif?>