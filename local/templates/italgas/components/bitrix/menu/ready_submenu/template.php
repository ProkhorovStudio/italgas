<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>


<? if (!empty($arResult)): ?>

    <?
    if (count($arResult) <= 3) {
        $colElem = 'big-elem';
    } else {
        $colElem = 'small-elem';
    }
    ?>
    <?
    $previousLevel = 0;
    foreach ($arResult as $arItem):?>
        <div class="g-col g-col_33 g-col_t-50 g-col_m-100">
            <a href="<?= $arItem["LINK"] ?>" class="category" data-aos="fade-up"
               data-aos-easing="ease-in" <? if (!empty($arItem["PARAMS"]["image"])) { ?> data-aos-delay="500" <? } ?>>
            <span class="category__wrapper">
                <span class="category__image">
<!--                    <img src="images/category2.png" alt="category">-->
                     <img src="<?=SITE_TEMPLATE_PATH?><?= $arItem["PARAMS"]["image"] ?>" alt="category">
                </span>
                <span class="category__content">
                    <span class="h2 category__title mb-m"><?= $arItem["TEXT"] ?></span>
                    <span class="category__text">
                        <?= $arItem["PARAMS"]["text"] ?>
                    </span>
                </span>
            </span>
            </a>
        </div>
    <? endforeach ?>

    <? if ($previousLevel > 1)://close last item tags?>
        <?= str_repeat("</ul></li>", ($previousLevel - 1)); ?>
    <? endif ?>
<? endif ?>