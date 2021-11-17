<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>


<?if (!empty($arResult)):?>

    <?
    if(count($arResult) <= 3){
        $colElem = 'big-elem';
    }else{
        $colElem = 'small-elem';
    }
    ?>

    <div class="universal-menu mt-20">
        <ul class="no-list <?=$colElem?>">
        <?
        $previousLevel = 0;
        foreach($arResult as $arItem):?>

            <?if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
                <?=str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));?>
            <?endif?>

            <?if ($arItem["IS_PARENT"]):?>

                <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                    <li>
                        <a href="<?=$arItem["LINK"]?>" class="<?if ($arItem["SELECTED"]):?>root-item-selected<?else:?>root-item<?endif?>">
                            <img src="<?=$arItem["PARAMS"]["image"]?>" alt="">
                            <div class="universal-menu-title h4"><?=$arItem["TEXT"]?></div>
                            <div class="universal-menu-text"><?=$arItem["PARAMS"]["text"]?></div>
                        </a>
                        <ul>
                <?else:?>
                    <li<?if ($arItem["SELECTED"]):?> class="item-selected"<?endif?>><a href="<?=$arItem["LINK"]?>" class="parent"><?=$arItem["TEXT"]?></a>
                        <ul>
                <?endif?>

            <?else:?>

                <?if ($arItem["PERMISSION"] > "D"):?>

                    <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                        <li>
                            <a href="<?=$arItem["LINK"]?>" class="<?if ($arItem["SELECTED"]):?>root-item-selected<?else:?>root-item<?endif?>">
                                <img src="<?=$arItem["PARAMS"]["image"]?>" alt="">
                                <div class="universal-menu-title h4"><?=$arItem["TEXT"]?></div>
                                <div class="universal-menu-text"><?=$arItem["PARAMS"]["text"]?></div>
                            </a>
                        </li>
                    <?else:?>
                        <li<?if ($arItem["SELECTED"]):?> class="item-selected"<?endif?>><a href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a></li>
                    <?endif?>

                <?else:?>

                    <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                        <li>
                            <a href="" class="<?if ($arItem["SELECTED"]):?>root-item-selected<?else:?>root-item<?endif?>" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>">
                                <img src="<?=$arItem["PARAMS"]["image"]?>" alt="">
                                <div class="universal-menu-title h4"><?=$arItem["TEXT"]?></div>
                                <div class="universal-menu-text"><?=$arItem["PARAMS"]["text"]?></div>
                            </a>
                        </li>
                    <?else:?>
                        <li>
                            <a href="" class="denied" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>">
                                <img src="<?=$arItem["PARAMS"]["image"]?>" alt="">
                                <div class="universal-menu-title h4"><?=$arItem["TEXT"]?></div>
                                <div class="universal-menu-text"><?=$arItem["PARAMS"]["text"]?></div>
                            </a>
                        </li>
                    <?endif?>

                <?endif?>

            <?endif?>

            <?$previousLevel = $arItem["DEPTH_LEVEL"];?>

        <?endforeach?>

        <?if ($previousLevel > 1)://close last item tags?>
            <?=str_repeat("</ul></li>", ($previousLevel-1) );?>
        <?endif?>

        </ul>
    </div>

<?endif?>