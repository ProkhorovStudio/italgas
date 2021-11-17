<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<? if (!empty($arResult)): ?>
    <div class="g-col">

        <ul class="footer-menu footer-menu_col">
            <?
            unset($arResult[0]);
            foreach ($arResult as $arItem):
                if ($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1)
                    continue;
                ?>
                <li class="footer-menu__item">
                    <a href="<?= $arItem["LINK"] ?>" class="footer__link footer__link_main"><?= $arItem["TEXT"] ?></a>
                </li>
            <? endforeach ?>
        </ul>
    </div>
<? endif ?>