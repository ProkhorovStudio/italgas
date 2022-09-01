<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
if (!empty($arResult)):?>
    <ul class="menu menu_aside">


            <?
            $previousLevel = 0;
            foreach($arResult as $arItem):
                if (isset($arItem['PARAMS']['REMOVE_LINK']) && ($arItem['PARAMS']['REMOVE_LINK'] == 'Y'))
                    $arItem['LINK'] = 'javascript:void(0);';
                $hideClass = (isset($arItem['PARAMS']['L_HIDE']) && ($arItem['PARAMS']['L_HIDE'] == 'Y')) ? ' l_hide' : '';
                ?>

                <?if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
                    <?=str_repeat("</ul></div></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));?>
                <?endif?>

                <?if ($arItem["IS_PARENT"]):?>

                    <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                        <li class="menu__item<?=$hideClass?>">
                        <a href="<?=$arItem["LINK"]?>" class="menu__link js-submenu-link">
                            <?=$arItem["TEXT"]?>
                            <span class="menu__icon">
                                <span class="icon icon-chevron-down"></span>
                            </span>
                        </a>
                        <div class="sub-menu js-submenu">
                        <ul class="sub-menu__list">
                        <!--<li><a href="<?/*=$arItem["LINK"]*/?>" class="h5<?/*if ($arItem["SELECTED"]):*/?>root-item-selected<?/*else:*/?>root-item<?/*endif*/?>"><?/*=$arItem["TEXT"]*/?></a>
                            <ul class="no-list">-->
                    <?else:?>
                        <li<?if ($arItem["SELECTED"]):?> class="item-selected"<?endif?>><a href="<?=$arItem["LINK"]?>" class="parent"><?=$arItem["TEXT"]?></a>
                            <ul>
                    <?endif?>

                <?else:?>

                    <?if ($arItem["PERMISSION"] > "D"):?>

                        <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                            <li class="menu__item<?=$hideClass?>">
                                <a href="<?=$arItem["LINK"]?>" class="menu__link"><?=$arItem["TEXT"]?></a>
                            <!--<li><a href="<?/*=$arItem["LINK"]*/?>" class="dd h5 <?/*if ($arItem["SELECTED"]):*/?>root-item-selected<?/*else:*/?>root-item<?/*endif*/?>"><?/*=$arItem["TEXT"]*/?></a></li>-->
                        <?else:?>
                            <li class="sub-menu__item<?=$hideClass?>">
                                <a href="<?=$arItem["LINK"]?>" class="sub-menu__link"><?=$arItem["TEXT"]?></a>
                            <!--<li<?/*if ($arItem["SELECTED"]):*/?> class="item-selected"<?/*endif*/?>><a href="<?/*=$arItem["LINK"]*/?>" class="h5"><?/*=$arItem["TEXT"]*/?></a></li>-->
                        <?endif?>

                    <?else:?>

                        <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                            <li class="menu__item<?=$hideClass?>">
                                <a href="" class="h5 <?if ($arItem["SELECTED"]):?>root-item-selected<?else:?>root-item<?endif?>" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><?=$arItem["TEXT"]?></a></li>
                        <?else:?>
                            <li class="menu__item<?=$hideClass?>">
                                <a href="" class="h5 denied" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><?=$arItem["TEXT"]?></a></li>
                        <?endif?>

                    <?endif?>

                <?endif?>

                <?$previousLevel = $arItem["DEPTH_LEVEL"];?>

            <?endforeach?>

            <?if ($previousLevel > 1)://close last item tags?>
                <?=str_repeat("</ul></div></li>", ($previousLevel-1) );?>
            <?endif?>


    </ul>

<?endif?>


<?/*

if (!empty($arResult)):*/?><!--
    <div class="top-menu">
        <ul class="no-list">

        <?/*
        $previousLevel = 0;
        foreach($arResult as $arItem):*/?>

            <?/*if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):*/?>
                <?/*=str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));*/?>
            <?/*endif*/?>

            <?/*if ($arItem["IS_PARENT"]):*/?>

                <?/*if ($arItem["DEPTH_LEVEL"] == 1):*/?>
                    <li><a href="<?/*=$arItem["LINK"]*/?>" class="h5<?/*if ($arItem["SELECTED"]):*/?>root-item-selected<?/*else:*/?>root-item<?/*endif*/?>"><?/*=$arItem["TEXT"]*/?></a>
                        <ul class="no-list">
                <?/*else:*/?>
                    <li<?/*if ($arItem["SELECTED"]):*/?> class="item-selected"<?/*endif*/?>><a href="<?/*=$arItem["LINK"]*/?>" class="parent"><?/*=$arItem["TEXT"]*/?></a>
                        <ul>
                <?/*endif*/?>

            <?/*else:*/?>

                <?/*if ($arItem["PERMISSION"] > "D"):*/?>

                    <?/*if ($arItem["DEPTH_LEVEL"] == 1):*/?>
                        <li><a href="<?/*=$arItem["LINK"]*/?>" class="h5 <?/*if ($arItem["SELECTED"]):*/?>root-item-selected<?/*else:*/?>root-item<?/*endif*/?>"><?/*=$arItem["TEXT"]*/?></a></li>
                    <?/*else:*/?>
                        <li<?/*if ($arItem["SELECTED"]):*/?> class="item-selected"<?/*endif*/?>><a href="<?/*=$arItem["LINK"]*/?>" class="h5"><?/*=$arItem["TEXT"]*/?></a></li>
                    <?/*endif*/?>

                <?/*else:*/?>

                    <?/*if ($arItem["DEPTH_LEVEL"] == 1):*/?>
                        <li><a href="" class="h5 <?/*if ($arItem["SELECTED"]):*/?>root-item-selected<?/*else:*/?>root-item<?/*endif*/?>" title="<?/*=GetMessage("MENU_ITEM_ACCESS_DENIED")*/?>"><?/*=$arItem["TEXT"]*/?></a></li>
                    <?/*else:*/?>
                        <li><a href="" class="h5 denied" title="<?/*=GetMessage("MENU_ITEM_ACCESS_DENIED")*/?>"><?/*=$arItem["TEXT"]*/?></a></li>
                    <?/*endif*/?>

                <?/*endif*/?>

            <?/*endif*/?>

            <?/*$previousLevel = $arItem["DEPTH_LEVEL"];*/?>

        <?/*endforeach*/?>

        <?/*if ($previousLevel > 1)://close last item tags*/?>
            <?/*=str_repeat("</ul></li>", ($previousLevel-1) );*/?>
        <?/*endif*/?>

        </ul>
    </div>

--><?/*endif*/?>