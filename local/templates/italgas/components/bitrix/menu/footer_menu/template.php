<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
    <div class="g-col">
        <div class="footer__title">
            <a href="<?=$arResult[0]['LINK']?>" class="footer__link footer__link_main">
                <?=$arResult[0]['TEXT']?>
            </a>
        </div>
        <ul class="footer-menu">

                <?
                unset($arResult[0]);
                foreach($arResult as $arItem):
                    if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1)
                        continue;
                ?>
            <li class="footer-menu__item">
                <a href="<?=$arItem["LINK"]?>" class="footer__link"><?=$arItem["TEXT"]?></a>
            </li>
                    <?/*if($arItem["SELECTED"]):*/?><!--
                        <div class="footer__menu_block-item selected"><a href="<?/*=$arItem["LINK"]*/?>"><?/*=$arItem["TEXT"]*/?></a></div>
                    <?/*else:*/?>
                        <div class="footer__menu_block-item"><a href="<?/*=$arItem["LINK"]*/?>"><?/*=$arItem["TEXT"]*/?></a></div>
                    --><?/*endif*/?>

                <?endforeach?>


        </ul>
    </div>
<?endif?>