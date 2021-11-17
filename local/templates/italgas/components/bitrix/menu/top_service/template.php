<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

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
