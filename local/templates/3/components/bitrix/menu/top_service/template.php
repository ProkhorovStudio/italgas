<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?foreach ($arResult as $item):?>
    <section class="ptb-xxl <?if(!empty($item["PARAMS"]["bckg"])){?> bg-grey <? } ?>">
        <div class="content glue-img">
            <div class="page-group">
                <div class="g-row g-row_wrap g-row_between g-row_middle <?if(!empty($item["PARAMS"]["revers"])){?>g-row_reverse<? } ?>">
                    <div class="g-col g-col_45 g-col_t-50 g-col_m-100">
                        <div class="page-group__image" <?/*data-aos="<?=$item["PARAMS"]["img_data_aos"]?>" data-aos-duration="1200" data-aos-delay="500"
                             data-aos-easing="ease"*/?>>
                            <img src="<?=SITE_TEMPLATE_PATH?><?=$item["PARAMS"]["img"]?>" alt="main">
                        </div>
                    </div>
                    <div class="g-col g-col_50 g-col_m-100">
                        <div class="page-group__content" data-aos="<?=$item["PARAMS"]["cont_data_aos"]?>" data-aos-easing="ease-in">
                            <div class="page-group__title h1"><?echo $item["TEXT"]?></div>
                            <div class="page-group__text">
                                <p><?=$item["PARAMS"]["desc"]?></p>
                            </div>
                            <?if(!empty($item["CHILD"])):?>
                            <div class="main-page-list">
                                <?foreach ($item["CHILD"] as $subItem):?>
                                <div class="main-page-list__item">
                                    <a href="<?echo $subItem["LINK"]?>" class="link-underline"><?echo $subItem["TEXT"]?></a>
                                </div>
                                <?endforeach;?>
                            </div>
                            <?endif;?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?endforeach;?>

<?php /*
    <div class="services">
        <?foreach ($arResult as $item):?>

            <div class="services__element__link">
                <a  href="<?echo $item["LINK"]?>" >
                    <div class="services__element-title h4"><?echo $item["TEXT"]?></div>
                    <?if(!empty($item["PARAMS"]["desc"]) && $arParams["HAS_DESC"] == "Y"):?>
                        <div class="services__element-text text-small"><?=$item["PARAMS"]["desc"]?></div>
                    <?endif;?>
                </a>
                <?if(!empty($item["CHILD"])):?>
                    <div class="services-submenu">
                        <?foreach ($item["CHILD"] as $subItem):?>
                            <div class="services-sub-item">
                                <a class="h5" href="<?echo $subItem["LINK"]?>"><?echo $subItem["TEXT"]?></a>

                                <?if(!empty($subItem["CHILD"])):?>
                                    <?foreach ($subItem["CHILD"] as $subSubItem):?>
                                        <div class="services-sub-sub-item">
                                            <a class="h6" href="<?echo $subSubItem["LINK"]?>"><?echo $subSubItem["TEXT"]?></a>
                                        </div>
                                    <?endforeach;?>
                                <?endif;?>
                            </div>
                        <?endforeach;?>
                    </div>
                <?endif;?>
            </div>


        <?endforeach;?>
    </div>
*/?>